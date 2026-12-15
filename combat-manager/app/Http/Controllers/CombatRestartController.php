<?php

namespace App\Http\Controllers;

use App\Models\Character;
use App\Models\Combat;
use App\Models\CombatParticipationRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

/** Seleção de iniciativa ao reiniciar um combate já encerrado. */
class CombatRestartController extends Controller
{
    public function start(Request $request, int $combat)
    {
        $encounter = Combat::query()->with(['players.character.combat'])->findOrFail($combat);
        abort_unless((int) $encounter->user_id === (int) $request->user()?->id, 404);

        if ($encounter->is_active) {
            return back()->with('error', 'Este combate já está ativo.');
        }

        $priorRun = DB::table('combat_runs')
            ->where('combat_id', $encounter->id)
            ->whereNotNull('ended_at')
            ->exists();

        $existingPlayers = $encounter->players
            ->filter(fn ($player) => $player->character_id !== null && $player->character !== null)
            ->values();

        // Havendo uma execução encerrada com personagens registrados,
        // o Mestre escolhe manter ou rerrolar — mesmo se a iniciativa for 0.
        // Sem nenhum personagem, o início continua direto.
        // Toda nova execução após a primeira com personagens registrados
        // EXIGE escolha explicita do Mestre. Sem policy nao iniciar nada.
        $hasPriorExecution = $priorRun || DB::table('combat_runs')
            ->where('combat_id', $encounter->id)->exists();
        $needsChoice = $hasPriorExecution && $existingPlayers->isNotEmpty();
        $validated = $request->validate([
            'initiative_policy' => $needsChoice
                ? ['required', 'in:keep,reroll']
                : ['nullable', 'in:keep,reroll'],
        ]);
        $policy = $needsChoice
            ? $validated['initiative_policy']
            : ($existingPlayers->isNotEmpty() ? 'reroll' : 'keep');
        $previous = $existingPlayers->mapWithKeys(
            fn ($player) => [(int) $player->id => (int) $player->initiative]
        )->all();

        // Congela também as iniciativas da execução ENCERRADA, antes de
        // qualquer novo valor sobrescrever a linha reutilizada em combat_players.
        if ($priorRun) {
            $this->preservePriorRunInitiatives($encounter, $previous);
        }

        // A rotina antiga sincroniza Quick Stats -> combat_players ANTES de iniciar.
        // Para "manter", reposicionamos o valor anterior na ficha primeiro;
        // isso evita que um combat_value nulo derrube a iniciativa para zero.
        // Para rerrolar, o valor antigo so existe no encontro anterior; na
        // proxima etapa o registro sera zerado e uma nova convocacao enviada.
        if ($needsChoice && $policy === 'keep') {
            foreach ($existingPlayers as $oldPlayer) {
                $this->writeQuickStatInitiative(
                    $oldPlayer->character,
                    $previous[(int) $oldPlayer->id]
                );
            }
        }

        // Mantém o comportamento original do começo de combate (logs, rodada,
        // transformação, cronômetro, convites novos e histórico de execuções).
        $response = app(CombatController::class)->start($encounter->id);

        if ($existingPlayers->isEmpty()) {
            return $response;
        }

        $encounter->refresh();
        if (!$encounter->is_active) {
            return $response;
        }

        if ($policy === 'keep') {
            foreach ($existingPlayers as $oldPlayer) {
                $oldValue = $previous[(int) $oldPlayer->id];
                $participant = $encounter->players()->whereKey($oldPlayer->id)->first();
                if (!$participant) {
                    continue;
                }
                if ((int) $participant->initiative !== $oldValue) {
                    $participant->initiative = $oldValue;
                    $participant->save();
                }
                $this->writeQuickStatInitiative($oldPlayer->character, $oldValue);
            }

            return $response->with('success', 'Novo encontro iniciado com as iniciativas anteriores.');
        }

        // A rotina antiga não reenvia convites para personagens que já estão
        // em combat_players. Geramos um novo chamado para os mesmos participantes
        // elegíveis, e zeramos somente o valor do encontro corrente.
        $eligibleCharacterIds = $encounter->campaign_id
            ? DB::table('campaign_characters')
                ->where('campaign_id', $encounter->campaign_id)
                ->where('is_active', true)
                ->pluck('character_id')
                ->map(fn ($id) => (int) $id)
                ->all()
            : [];
        $eligibleCharacterIds = array_flip($eligibleCharacterIds);
        $sent = 0;

        foreach ($existingPlayers as $oldPlayer) {
            $participant = $encounter->players()->whereKey($oldPlayer->id)->first();
            if (!$participant) {
                continue;
            }
            $participant->initiative = 0;
            $participant->save();
            $this->writeQuickStatInitiative($oldPlayer->character, null);

            $character = $oldPlayer->character;
            if (!$character || (int) $character->user_id === (int) $request->user()->id
                || !isset($eligibleCharacterIds[(int) $character->id])) {
                continue;
            }

            CombatParticipationRequest::query()->updateOrCreate(
                ['combat_id' => $encounter->id, 'character_id' => $character->id],
                [
                    'status' => 'pending',
                    'initiative' => null,
                    'expires_at' => now()->addMinute(),
                    'responded_at' => null,
                ]
            );
            $sent++;
        }

        return $response->with('success', $sent > 0
            ? "Novo encontro iniciado. {$sent} jogador(es) receberam uma nova convocação para iniciativa."
            : 'Novo encontro iniciado com as iniciativas zeradas. Não há jogadores elegíveis para nova convocação.');
    }

    /** Encerramento: congela a iniciativa no combate antes de limpar a ficha. */
    public function reset(Request $request, int $combat)
    {
        $encounter = Combat::query()->with(['players.character.combat'])
            ->findOrFail($combat);
        abort_unless((int) $encounter->user_id === (int) $request->user()?->id, 404);
        if (!$encounter->is_active) {
            return back()->with('error', 'Este combate não está ativo.');
        }

        // O resultado da ficha ainda pode estar mais recente que combat_players
        // em instalacoes anteriores. Apenas recupera valores nao vazios quando
        // a linha da iniciativa esta zerada, sem substituir uma escolha do Mestre.
        foreach ($encounter->players as $participant) {
            if (!$participant->character || (int) $participant->initiative !== 0) {
                continue;
            }
            $value = data_get(
                $participant->character->combat?->overrides,
                'quick_stats.initiative.combat_value'
            );
            if ($value !== null && $value !== '' && is_numeric($value)) {
                $participant->initiative = (int) $value;
                $participant->save();
            }
        }

        // O controlador existente captura o snapshot e fecha o combat_run.
        // combat_players NAO deve ser zerado ao encerrar.
        $response = app(CombatController::class)->reset($encounter->id);

        $run = DB::table('combat_runs')
            ->where('combat_id', $encounter->id)
            ->whereNotNull('ended_at')
            ->orderByDesc('id')
            ->first(['id']);
        if ($run) {
            $this->preservePriorRunInitiatives(
                $encounter,
                $encounter->players()->pluck('initiative', 'id')
                    ->mapWithKeys(fn ($value, $id) => [(int) $id => (int) $value])->all()
            );
        }

        // A ficha so guarda a iniciativa temporaria. O historico e a fila do
        // Mestre continuam com os resultados anteriores.
        foreach ($encounter->players as $participant) {
            $this->writeQuickStatInitiative($participant->character, null);
        }
        return $response;
    }

    /** Acrescenta a iniciativa ao snapshot já arquivado, sem modificar o resultado histórico existente. */
    private function preservePriorRunInitiatives(Combat $encounter, array $previous): void
    {
        $run = DB::table('combat_runs')
            ->where('combat_id', $encounter->id)
            ->whereNotNull('ended_at')
            ->orderByDesc('id')
            ->first(['id', 'final_snapshot']);

        if (!$run || !$run->final_snapshot) {
            return;
        }
        $snapshot = is_array($run->final_snapshot)
            ? $run->final_snapshot
            : json_decode((string) $run->final_snapshot, true);
        if (!is_array($snapshot)) {
            return;
        }

        $changed = false;
        foreach (['allies', 'enemies'] as $group) {
            if (!isset($snapshot[$group]) || !is_array($snapshot[$group])) {
                continue;
            }
            foreach ($snapshot[$group] as &$entry) {
                if (!is_array($entry) || ($entry['participant_type'] ?? '') !== 'player') {
                    continue;
                }
                $id = (int) ($entry['participant_id'] ?? 0);
                if (!array_key_exists($id, $previous) || array_key_exists('initiative', $entry)) {
                    continue;
                }
                $entry['initiative'] = $previous[$id];
                $changed = true;
            }
            unset($entry);
        }
        if ($changed) {
            DB::table('combat_runs')->where('id', $run->id)->update([
                'final_snapshot' => json_encode($snapshot, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
                'updated_at' => now(),
            ]);
        }
    }

    /** O valor aqui é apenas a cópia temporária exibida no Quick Stats. */
    private function writeQuickStatInitiative(?Character $character, ?int $value): void
    {
        $combat = $character?->combat;
        if (!$combat) {
            return;
        }
        $overrides = $combat->overrides ?? [];
        if (is_string($overrides)) {
            $decoded = json_decode($overrides, true);
            $overrides = is_array($decoded) ? $decoded : [];
        }
        if (!is_array($overrides)) {
            $overrides = [];
        }
        if ($value === null) {
            \Illuminate\Support\Arr::forget($overrides, 'quick_stats.initiative.combat_value');
        } else {
            data_set($overrides, 'quick_stats.initiative.combat_value', $value);
        }
        $combat->overrides = $overrides;
        $combat->save();
    }
}
