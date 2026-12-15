<?php

namespace App\Http\Controllers;

use App\Models\Character;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\ValidationException;

/** Phase 2: additive diary API. The existing Party editor is not switched yet. */
class CharacterDiaryController extends Controller
{
    private function authorizeCharacter(Character $character): void
    {
        Gate::authorize('update', $character);
    }

    private function diary(Character $character, int $diaryId): object
    {
        $diary = DB::table('character_diaries')
            ->where('character_id', $character->id)->where('id', $diaryId)->first();
        abort_unless($diary, 404);
        return $diary;
    }

    private function campaignFor(Character $character, int $campaignId): void
    {
        abort_unless($campaignId > 0 && DB::table('campaign_characters')
            ->where('character_id', $character->id)
            ->where('campaign_id', $campaignId)
            ->where('is_active', true)
            ->exists(), 403);
    }

    /** Um único Diário ativo por personagem. Cópias migradas adicionais ficam preservadas. */
    public function index(Character $character): JsonResponse
    {
        $this->authorizeCharacter($character);
        $primary = DB::table('character_diaries')
            ->where('character_id', $character->id)
            ->orderByRaw("CASE WHEN title = 'Diário do Personagem' AND kind = 'personal' THEN 0 WHEN kind = 'personal' THEN 1 ELSE 2 END")
            ->orderBy('id')->first(['id', 'title', 'kind', 'updated_at']);
        return response()->json([
            'diaries' => $primary ? [$primary] : [],
            'campaign_selections' => [],
        ]);
    }

    public function show(Character $character, int $diaryId): JsonResponse
    {
        $this->authorizeCharacter($character);
        $diary = $this->diary($character, $diaryId);
        $pages = DB::table('character_diary_pages')
            ->where('character_diary_id', $diary->id)
            ->orderBy('sort_order')->orderBy('id')
            ->get(['id', 'page_key', 'title', 'content', 'sort_order', 'revision', 'updated_at']);
        return response()->json(['diary' => $diary, 'pages' => $pages]);
    }

    /** Reutiliza o Diário existente; nunca cria duplicatas para o personagem. */
    public function store(Request $request, Character $character): JsonResponse
    {
        $this->authorizeCharacter($character);
        $data = $request->validate([
            'title' => ['required', 'string', 'max:160'],
            'kind' => ['required', 'in:personal,campaign'],
        ]);
        $result = DB::transaction(function () use ($character, $data): array {
            // Serializa solicitações de criação (inclusive duas abas simultâneas).
            DB::table('characters')->where('id', $character->id)->lockForUpdate()->first();
            $existing = DB::table('character_diaries')
                ->where('character_id', $character->id)
                ->orderByRaw("CASE WHEN title = 'Diário do Personagem' AND kind = 'personal' THEN 0 WHEN kind = 'personal' THEN 1 ELSE 2 END")
                ->orderBy('id')->first();
            if ($existing) return ['id' => (int) $existing->id, 'created' => false];
            $now = now();
            $id = DB::table('character_diaries')->insertGetId([
                'character_id' => $character->id,
                'title' => $data['title'], 'kind' => 'personal',
                'created_at' => $now, 'updated_at' => $now,
            ]);
            DB::table('character_diary_pages')->insert([
                'character_diary_id' => $id, 'page_key' => 'page-1',
                'title' => 'Página 1', 'content' => '',
                'sort_order' => 0, 'revision' => 0,
                'created_at' => $now, 'updated_at' => $now,
            ]);
            return ['id' => (int) $id, 'created' => true];
        });
        return response()->json(['id' => $result['id']], $result['created'] ? 201 : 200);
    }

    public function select(Request $request, Character $character): JsonResponse
    {
        $this->authorizeCharacter($character);
        $data = $request->validate([
            'campaign_id' => ['required', 'integer', 'min:1'],
            'diary_id' => ['required', 'integer', 'min:1'],
        ]);
        $this->campaignFor($character, (int) $data['campaign_id']);
        $this->diary($character, (int) $data['diary_id']);
        DB::transaction(function () use ($character, $data): void {
            $key = ['character_id' => $character->id, 'campaign_id' => (int) $data['campaign_id']];
            $existing = DB::table('character_campaign_diaries')->where($key)->lockForUpdate()->first();
            if ($existing) {
                DB::table('character_campaign_diaries')->where('id', $existing->id)->update([
                    'character_diary_id' => (int) $data['diary_id'], 'updated_at' => now(),
                ]);
            } else {
                DB::table('character_campaign_diaries')->insert($key + [
                    'character_diary_id' => (int) $data['diary_id'],
                    'created_at' => now(), 'updated_at' => now(),
                ]);
            }
        });
        return response()->json(['success' => true]);
    }

    /** Compare-and-swap: a stale tab cannot overwrite a newer saved page. */
    public function updatePage(Request $request, Character $character, int $diaryId, int $pageId): JsonResponse
    {
        $this->authorizeCharacter($character);
        $this->diary($character, $diaryId);
        $data = $request->validate([
            'expected_revision' => ['required', 'integer', 'min:0'],
            'title' => ['required', 'string', 'max:255'],
            'content' => ['present', 'nullable', 'string', 'max:20000'],
        ]);
        $result = DB::transaction(function () use ($data, $diaryId, $pageId) {
            $page = DB::table('character_diary_pages')
                ->where('id', $pageId)->where('character_diary_id', $diaryId)
                ->lockForUpdate()->first();
            abort_unless($page, 404);
            if ((int) $page->revision !== (int) $data['expected_revision']) {
                return ['conflict' => true, 'revision' => (int) $page->revision,
                    'title' => $page->title, 'content' => $page->content];
            }
            $newRevision = (int) $page->revision + 1;
            DB::table('character_diary_pages')->where('id', $pageId)->update([
                'title' => $data['title'], 'content' => $data['content'] ?? '',
                'revision' => $newRevision, 'updated_at' => now(),
            ]);
            DB::table('character_diaries')->where('id', $diaryId)->update(['updated_at' => now()]);
            return ['conflict' => false, 'revision' => $newRevision];
        });
        return response()->json($result, $result['conflict'] ? 409 : 200);
    }

    public function createPage(Request $request, Character $character, int $diaryId): JsonResponse
    {
        $this->authorizeCharacter($character);
        $this->diary($character, $diaryId);
        $data = $request->validate([
            'page_key' => ['required', 'string', 'max:120'],
            'title' => ['required', 'string', 'max:255'],
            'content' => ['nullable', 'string', 'max:20000'],
        ]);
        $id = DB::transaction(function () use ($diaryId, $data) {
            $this->lockDiary($diaryId);
            $count = DB::table('character_diary_pages')->where('character_diary_id', $diaryId)->count();
            $keyExists = DB::table('character_diary_pages')
                ->where('character_diary_id', $diaryId)->where('page_key', $data['page_key'])->exists();
            if ($keyExists) {
                throw ValidationException::withMessages(['page_key' => 'Esta página já existe no Diário.']);
            }
            if ($count >= 50) {
                throw ValidationException::withMessages(['pages' => 'Limite de 50 páginas.']);
            }
            $now = now();
            return DB::table('character_diary_pages')->insertGetId([
                'character_diary_id' => $diaryId, 'page_key' => $data['page_key'],
                'title' => $data['title'], 'content' => $data['content'] ?? '',
                'sort_order' => $count, 'revision' => 0,
                'created_at' => $now, 'updated_at' => $now,
            ]);
        });
        return response()->json(['id' => $id, 'revision' => 0], 201);
    }
    private function lockDiary(int $diaryId): void
    {
        abort_unless(DB::table('character_diaries')->where('id', $diaryId)
            ->lockForUpdate()->first(), 404);
    }

    /** Soft removal is not supported by the current schema. Require a matching revision and preserve last page. */
    public function deletePage(Request $request, Character $character, int $diaryId, int $pageId): JsonResponse
    {
        $this->authorizeCharacter($character);
        $this->diary($character, $diaryId);
        $data = $request->validate(['expected_revision' => ['required', 'integer', 'min:0']]);
        $result = DB::transaction(function () use ($diaryId, $pageId, $data): array {
            $this->lockDiary($diaryId);
            $page = DB::table('character_diary_pages')->where('character_diary_id', $diaryId)
                ->where('id', $pageId)->lockForUpdate()->first();
            abort_unless($page, 404);
            if ((int) $page->revision !== (int) $data['expected_revision']) {
                return ['conflict' => true, 'revision' => (int) $page->revision];
            }
            if (DB::table('character_diary_pages')->where('character_diary_id', $diaryId)->count() <= 1) {
                throw ValidationException::withMessages(['page' => 'O Diário precisa manter pelo menos uma página.']);
            }
            DB::table('character_diary_pages')->where('id', $pageId)->delete();
            DB::table('character_diaries')->where('id', $diaryId)->update(['updated_at' => now()]);
            return ['conflict' => false, 'success' => true];
        });
        return response()->json($result, $result['conflict'] ? 409 : 200);
    }

    /** Explicit expected order prevents an old browser tab from silently rearranging pages. */
    public function reorderPages(Request $request, Character $character, int $diaryId): JsonResponse
    {
        $this->authorizeCharacter($character);
        $this->diary($character, $diaryId);
        $data = $request->validate([
            'page_ids' => ['required', 'array', 'min:1', 'max:50'],
            'page_ids.*' => ['required', 'integer', 'distinct'],
            'expected_page_ids' => ['required', 'array', 'min:1', 'max:50'],
            'expected_page_ids.*' => ['required', 'integer', 'distinct'],
        ]);
        $result = DB::transaction(function () use ($diaryId, $data): array {
            $this->lockDiary($diaryId);
            $current = DB::table('character_diary_pages')->where('character_diary_id', $diaryId)
                ->orderBy('sort_order')->orderBy('id')->pluck('id')->map(fn ($id) => (int) $id)->all();
            $expected = array_map('intval', $data['expected_page_ids']);
            $requested = array_map('intval', $data['page_ids']);
            if ($expected !== $current) {
                return ['conflict' => true, 'page_ids' => $current];
            }
            $a = $requested; $b = $current; sort($a); sort($b);
            if ($a !== $b) {
                throw ValidationException::withMessages(['page_ids' => 'A lista precisa conter exatamente as páginas do Diário.']);
            }
            foreach ($requested as $order => $id) {
                DB::table('character_diary_pages')->where('character_diary_id', $diaryId)
                    ->where('id', $id)->update(['sort_order' => $order]);
            }
            DB::table('character_diaries')->where('id', $diaryId)->update(['updated_at' => now()]);
            return ['conflict' => false, 'page_ids' => $requested];
        });
        return response()->json($result, $result['conflict'] ? 409 : 200);
    }

}
