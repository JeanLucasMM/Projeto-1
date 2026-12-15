<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Arr;

class CharacterCombat extends Model
{
    protected $table = 'character_combat';

    protected $fillable = [
        'character_id',
        /* Progressão */
        'experience_points',
        /* Vida */
        'current_hp', 'max_hp', 'temporary_hp', 'temporary_max_hp',
        /* Dados de Vida */
        'hit_dice',
        /* Defesa */
        'armor_class',
        /* Movimento */
        'speed',
        /* Iniciativa */
        'initiative_bonus',
        /* Death Saves */
        'death_save_successes', 'death_save_failures',
        /* Concentração */
        'concentration_active', 'concentration_spell_id',
        /* Exaustão */
        'exhaustion_level',
        /* Estados */
        'conditions', 'damage_resistances', 'damage_immunities', 'damage_vulnerabilities',
        /* Overrides */
        'overrides',
    ];

    protected $casts = [
        'experience_points' => 'integer',
        'current_hp' => 'integer',
        'max_hp' => 'integer',
        'temporary_hp' => 'integer',
        'temporary_max_hp' => 'integer',
        'hit_dice' => 'array',
        'armor_class' => 'integer',
        'speed' => 'integer',
        'initiative_bonus' => 'integer',
        'death_save_successes' => 'integer',
        'death_save_failures' => 'integer',
        'concentration_active' => 'boolean',
        'concentration_spell_id' => 'integer',
        'exhaustion_level' => 'integer',
        'conditions' => 'array',
        'damage_resistances' => 'array',
        'damage_vulnerabilities' => 'array',
        'damage_immunities' => 'array',
        'overrides' => 'array',
    ];

    /**
     * A iniciativa temporária do Quick Stats pode estar limpa (null), mas
     * o CombatController legado sincroniza a presença dessa chave como zero.
     * Retorná-la ausente evita sobrescrever o resultado de combat_players,
     * particularmente após o mestre encerrar um encontro. Não altera o JSON
     * de origem nem outras configurações do personagem.
     */
    public function getOverridesAttribute(mixed $value): array
    {
        $overrides = is_array($value) ? $value : json_decode((string) ($value ?? '[]'), true);
        if (!is_array($overrides)) {
            return [];
        }
        if (Arr::has($overrides, 'quick_stats.initiative.combat_value')
            && data_get($overrides, 'quick_stats.initiative.combat_value') === null) {
            Arr::forget($overrides, 'quick_stats.initiative.combat_value');
        }
        return $overrides;
    }

    protected static function booted(): void
    {
        static::updated(static function (self $state): void {
            app(\App\Services\Combats\CombatRunMetricsRecorder::class)->characterChanged($state);
        });
    }

    public function character(): BelongsTo
    {
        return $this->belongsTo(Character::class);
    }

    public function concentrationSpell(): BelongsTo
    {
        return $this->belongsTo(Spell::class, 'concentration_spell_id');
    }

    public function isConcentrating(): bool
    {
        return (bool) $this->concentration_active;
    }

    public function getTotalHitDiceAttribute(): int
    {
        return collect($this->hit_dice ?? [])->sum(fn (array $hitDie) => (int) ($hitDie['maximum'] ?? 0));
    }

    public function getAvailableHitDiceAttribute(): int
    {
        return collect($this->hit_dice ?? [])->sum(fn (array $hitDie) => (int) ($hitDie['current'] ?? 0));
    }
}
