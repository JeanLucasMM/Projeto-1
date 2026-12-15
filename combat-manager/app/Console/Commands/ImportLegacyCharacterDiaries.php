<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Throwable;

/**
 * Non-destructive, repeatable import of character_party_notes.notes.
 * No legacy records are changed or deleted.
 */
class ImportLegacyCharacterDiaries extends Command
{
    protected $signature = 'diaries:import-legacy
        {--apply : Actually copy data (default is dry-run)}
        {--verify : Verify previously imported records against the legacy source}
        {--character= : Restrict to one character ID}';

    protected $description = 'Audit, import or verify legacy campaign diaries without changing old Party records';

    public function handle(): int
    {
        if ($this->option('apply') && $this->option('verify')) {
            $this->error('Use --apply OR --verify, not both.');
            return self::FAILURE;
        }

        if (!Schema::hasTable('character_party_notes')) {
            $this->error('Missing source table character_party_notes.');
            return self::FAILURE;
        }

        if (($this->option('apply') || $this->option('verify')) &&
            (!Schema::hasTable('character_diaries') ||
             !Schema::hasTable('character_diary_pages') ||
             !Schema::hasTable('character_campaign_diaries') ||
             !Schema::hasTable('character_diary_imports'))) {
            $this->error('Run php artisan migrate after backing up the database.');
            return self::FAILURE;
        }

        $characterId = $this->option('character');
        if ($characterId !== null && (!ctype_digit((string) $characterId) || (int) $characterId < 1)) {
            $this->error('--character must be a positive integer.');
            return self::FAILURE;
        }

        $verify = (bool) $this->option('verify');
        $apply = (bool) $this->option('apply');
        $mode = $verify ? 'VERIFY' : ($apply ? 'APPLY' : 'DRY RUN');
        $this->info("Legacy diary migration: {$mode}. Source records are never modified.");
        $counts = ['eligible' => 0, 'empty' => 0, 'imported' => 0, 'existing' => 0, 'changed' => 0, 'failed' => 0];

        $query = DB::table('character_party_notes')->orderBy('id');
        if ($characterId !== null) {
            $query->where('character_id', (int) $characterId);
        }

        $query->chunkById(100, function ($notes) use ($apply, $verify, &$counts): void {
            foreach ($notes as $note) {
                $raw = (string) ($note->notes ?? '');
                if (trim($raw) === '') {
                    $counts['empty']++;
                    continue;
                }

                $counts['eligible']++;
                $hash = hash('sha256', $raw);
                $pages = $this->parseLegacyPages($raw);

                if (!$apply && !$verify) {
                    continue;
                }

                try {
                    $existing = DB::table('character_diary_imports')
                        ->where('legacy_party_note_id', $note->id)->first();
                    if ($existing !== null) {
                        $ok = $this->verifyImport($existing, $note, $hash, $pages);
                        if ($ok) {
                            $counts['existing']++;
                        } else {
                            $counts['changed']++;
                            $this->warn("Source #{$note->id}: imported copy differs from source; review manually.");
                        }
                        continue;
                    }

                    if ($verify) {
                        $counts['failed']++;
                        $this->warn("Source #{$note->id}: no import record.");
                        continue;
                    }

                    DB::transaction(function () use ($note, $pages, $hash): void {
                        $now = now();
                        $diaryId = DB::table('character_diaries')->insertGetId([
                            'character_id' => $note->character_id,
                            'title' => 'Diário importado — Campanha #' . $note->campaign_id,
                            'kind' => 'campaign',
                            'created_at' => $note->created_at ?? $now,
                            'updated_at' => $now,
                        ]);

                        foreach ($pages as $index => $page) {
                            DB::table('character_diary_pages')->insert([
                                'character_diary_id' => $diaryId,
                                'page_key' => mb_substr((string) $page['id'], 0, 120),
                                'title' => mb_substr((string) $page['title'], 0, 255),
                                'content' => (string) $page['content'],
                                'sort_order' => $index,
                                'revision' => 0,
                                'created_at' => $note->created_at ?? $now,
                                'updated_at' => $now,
                            ]);
                        }

                        // Do not replace a player's existing campaign selection.
                        DB::table('character_campaign_diaries')->insertOrIgnore([
                            'character_id' => $note->character_id,
                            'campaign_id' => $note->campaign_id,
                            'character_diary_id' => $diaryId,
                            'created_at' => $now,
                            'updated_at' => $now,
                        ]);

                        DB::table('character_diary_imports')->insert([
                            'legacy_party_note_id' => $note->id,
                            'character_diary_id' => $diaryId,
                            'source_sha256' => $hash,
                            'page_count' => count($pages),
                            'status' => 'imported',
                            'created_at' => $now,
                            'updated_at' => $now,
                        ]);
                    });
                    $counts['imported']++;
                } catch (Throwable $e) {
                    $counts['failed']++;
                    $this->error("Source #{$note->id}: {$e->getMessage()}");
                }
            }
        });

        $this->table(['Metric', 'Count'], array_map(
            fn (string $key, int $count): array => [$key, $count],
            array_keys($counts), array_values($counts)
        ));
        if (!$apply && !$verify) {
            $this->line('Dry run only. Back up MySQL, migrate, then run with --apply.');
        }
        return ($counts['failed'] || $counts['changed']) ? self::FAILURE : self::SUCCESS;
    }

    /** @return array<int, array{id: string, title: string, content: string}> */
    private function parseLegacyPages(string $raw): array
    {
        $decoded = json_decode($raw, true);
        if (is_array($decoded) && (int) ($decoded['version'] ?? 0) === 2 &&
            is_array($decoded['pages'] ?? null)) {
            $pages = [];
            foreach ($decoded['pages'] as $index => $page) {
                if (!is_array($page)) {
                    continue;
                }
                $pages[] = [
                    'id' => trim((string) ($page['id'] ?? '')) ?: ('legacy-page-' . $index),
                    'title' => (string) ($page['title'] ?? ('Página ' . ($index + 1))),
                    'content' => (string) ($page['content'] ?? ''),
                ];
            }
            if ($pages !== []) {
                return $pages;
            }
        }

        // Original controller treats any other nonempty string as a legacy single page.
        return [['id' => 'legacy-page-1', 'title' => 'Página 1', 'content' => $raw]];
    }

    /** Confirm both the copy's provenance and every imported page's content. */
    private function verifyImport(object $import, object $note, string $hash, array $pages): bool
    {
        if ($import->source_sha256 !== $hash ||
            (int) $import->page_count !== count($pages) ||
            $import->character_diary_id === null) {
            return false;
        }

        $diary = DB::table('character_diaries')->where('id', $import->character_diary_id)->first();
        if (!$diary || (int) $diary->character_id !== (int) $note->character_id) {
            return false;
        }

        $actual = DB::table('character_diary_pages')
            ->where('character_diary_id', $diary->id)
            ->orderBy('sort_order')->orderBy('id')->get();
        if ($actual->count() !== count($pages)) {
            return false;
        }
        foreach ($pages as $i => $page) {
            $copied = $actual[$i];
            if ((int) $copied->sort_order !== $i ||
                $copied->page_key !== mb_substr($page['id'], 0, 120) ||
                $copied->title !== mb_substr($page['title'], 0, 255) ||
                (string) ($copied->content ?? '') !== $page['content']) {
                return false;
            }
        }
        return true;
    }
}
