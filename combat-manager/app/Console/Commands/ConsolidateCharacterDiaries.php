<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Throwable;

/** Copy additional imported diaries into one character diary without deleting the sources. */
class ConsolidateCharacterDiaries extends Command
{
    protected $signature = 'diaries:consolidate {--apply : Copy pages and designate a single primary diary} {--character= : Character ID}';
    protected $description = 'Unify the character diary; preserves the original imported diaries as backups';

    public function handle(): int
    {
        $apply = (bool) $this->option('apply');
        $character = $this->option('character');
        if ($character !== null && (!ctype_digit((string) $character) || (int) $character < 1)) {
            $this->error('--character deve ser um ID positivo.');
            return self::FAILURE;
        }
        $ids = DB::table('character_diaries')->when($character !== null,
            fn ($q) => $q->where('character_id', (int) $character))
            ->distinct()->orderBy('character_id')->pluck('character_id');
        $counts = ['characters' => 0, 'extra_diaries' => 0, 'pages_to_copy' => 0,
            'pages_copied' => 0, 'already_copied' => 0, 'blocked' => 0];
        $failed = false;
        foreach ($ids as $characterId) {
            try {
                $outcome = DB::transaction(function () use ($characterId, $apply): array {
                    DB::table('characters')->where('id', $characterId)->lockForUpdate()->first();
                    $diaries = DB::table('character_diaries')->where('character_id', $characterId)
                        ->orderBy('id')->lockForUpdate()->get();
                    if ($diaries->isEmpty()) return [0, 0, 0, 0, false];
                    if ($diaries->count() === 1) return [0, 0, 0, 0, false];

                    // A migrated source must remain untouched for diaries:import-legacy --verify.
                    // We create a new canonical copy unless a previous consolidation exists.
                    $primary = $diaries->first(fn ($d) => $d->title === 'Diário do Personagem' && $d->kind === 'personal'
                        && !DB::table('character_diary_imports')->where('character_diary_id', $d->id)->exists());
                    $sources = $primary ? $diaries->filter(fn ($d) => (int) $d->id !== (int) $primary->id) : $diaries;
                    $existing = $primary ? DB::table('character_diary_pages')
                        ->where('character_diary_id', $primary->id)->get() : collect();
                    $keys = array_fill_keys($existing->pluck('page_key')->all(), true);
                    $incoming = [];
                    $skipped = 0;
                    foreach ($sources as $source) {
                        $pages = DB::table('character_diary_pages')->where('character_diary_id', $source->id)
                            ->orderBy('sort_order')->orderBy('id')->get();
                        foreach ($pages as $page) {
                            $key = 'merged-'.$source->id.'-'.$page->id;
                            if (isset($keys[$key])) { $skipped++; continue; }
                            $keys[$key] = true;
                            $incoming[] = ['key' => $key, 'page' => $page];
                        }
                    }
                    if ($existing->count() + count($incoming) > 50) {
                        $this->warn("Personagem #{$characterId}: mais de 50 páginas. Necessária revisão manual, sem alterações.");
                        return [$sources->count(), count($incoming), 0, $skipped, true];
                    }
                    if ($apply && count($incoming) > 0) {
                        $now = now();
                        if (!$primary) {
                            $primaryId = DB::table('character_diaries')->insertGetId([
                                'character_id' => $characterId, 'title' => 'Diário do Personagem',
                                'kind' => 'personal', 'created_at' => $now, 'updated_at' => $now,
                            ]);
                        } else $primaryId = $primary->id;
                        $order = $existing->count();
                        foreach ($incoming as $entry) {
                            $page = $entry['page'];
                            DB::table('character_diary_pages')->insert([
                                'character_diary_id' => $primaryId, 'page_key' => $entry['key'],
                                'title' => $page->title, 'content' => $page->content,
                                'sort_order' => $order++, 'revision' => 0,
                                'created_at' => $page->created_at ?? $now, 'updated_at' => $now,
                            ]);
                        }
                        DB::table('character_diaries')->where('id', $primaryId)->update(['updated_at' => $now]);
                    }
                    return [$sources->count(), count($incoming), $apply ? count($incoming) : 0, $skipped, false];
                });
                $counts['characters']++;
                $counts['extra_diaries'] += $outcome[0];
                $counts['pages_to_copy'] += $outcome[1];
                $counts['pages_copied'] += $outcome[2];
                $counts['already_copied'] += $outcome[3];
                $counts['blocked'] += (int) $outcome[4];
            } catch (Throwable $e) {
                $failed = true;
                $this->error("Personagem #{$characterId}: {$e->getMessage()}");
            }
        }
        $this->info($apply ? 'APPLY — originais preservados.' : 'DRY RUN — nenhuma escrita no banco.');
        $this->table(['Métrica', 'Quantidade'], array_map(fn ($k, $v) => [$k, $v], array_keys($counts), array_values($counts)));
        return ($failed || $counts['blocked']) ? self::FAILURE : self::SUCCESS;
    }
}
