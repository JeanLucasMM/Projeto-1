@php
    /*
    |--------------------------------------------------------------------------
    | TREINAMENTO & PROFICIÊNCIAS — V2 COMPACTO
    |--------------------------------------------------------------------------
    |
    | Usa CharacterFeature com os tipos:
    |
    | - armor_training
    | - weapon_training
    | - tool_proficiency
    | - language
    | - vehicle_proficiency
    |
    | A interface é propositalmente simples:
    |
    | - Armaduras: marcação direta.
    | - Armas: grupos + armas específicas.
    | - Ferramentas/Kits: seleção + rolagem.
    | - Idiomas: marcação múltipla.
    | - Veículos: seção opcional + rolagem.
    |
    */

    $trainingTypes = [
        'armor_training',
        'weapon_training',
        'tool_proficiency',
        'language',
        'vehicle_proficiency',
    ];

    $trainingPayload = $character->features
        ->filter(function ($feature) use ($trainingTypes) {
            return in_array(
                $feature->type,
                $trainingTypes,
                true
            );
        })
        ->map(function ($feature) {
            return [
                'id' => $feature->id,
                'name' => $feature->name,
                'type' => $feature->type,
                'source' => $feature->source,
                'level_acquired' => $feature->level_acquired,
                'description' => $feature->description,
                'data' => is_array($feature->data)
                    ? $feature->data
                    : [],
            ];
        })
        ->values();

    /*
    |--------------------------------------------------------------------------
    | BÔNUS DE PROFICIÊNCIA
    |--------------------------------------------------------------------------
    */

    $level = max(
        1,
        (int) (
            $character->level
            ?? 1
        )
    );

    $calculatedProficiency = match (true) {
        $level >= 17 => 6,
        $level >= 13 => 5,
        $level >= 9 => 4,
        $level >= 5 => 3,
        default => 2,
    };

    $proficiencyBonus = (int) (
        $character->proficiency_bonus
        ?? $calculatedProficiency
    );

    $exhaustionRuleActive =
        (bool) data_get(
            is_array($character->sheet_settings ?? null)
                ? $character->sheet_settings
                : [],
            'optional_rules.exhaustion',
            false
        );

    $initialExhaustionLevel =
        $exhaustionRuleActive
            ? min(
                6,
                max(
                    0,
                    (int) (
                        $character->combat?->exhaustion_level
                        ?? 0
                    )
                )
            )
            : 0;

    /*
    |--------------------------------------------------------------------------
    | MODIFICADORES DE ATRIBUTO
    |--------------------------------------------------------------------------
    |
    | Mesma leitura usada no Blade de Atributos.
    |
    */

    $abilityDefinitions = [
        'strength' => [
            'label' => 'Força',
            'short' => 'FOR',
        ],

        'dexterity' => [
            'label' => 'Destreza',
            'short' => 'DES',
        ],

        'constitution' => [
            'label' => 'Constituição',
            'short' => 'CON',
        ],

        'intelligence' => [
            'label' => 'Inteligência',
            'short' => 'INT',
        ],

        'wisdom' => [
            'label' => 'Sabedoria',
            'short' => 'SAB',
        ],

        'charisma' => [
            'label' => 'Carisma',
            'short' => 'CAR',
        ],
    ];

    $abilities = $character->abilities;

    $temporaryBonuses = is_array(
        $abilities?->temporary_bonuses
    )
        ? $abilities->temporary_bonuses
        : [];

    $abilityOverrides = is_array(
        $abilities?->overrides
    )
        ? $abilities->overrides
        : [];

    $abilityModifiers = [];

    foreach ($abilityDefinitions as $abilityKey => $definition) {
        $baseScore = (int) (
            $abilities?->{$abilityKey}
            ?? 10
        );

        if (array_key_exists($abilityKey, $abilityOverrides)) {
            $effectiveScore = (int) $abilityOverrides[$abilityKey];
        } else {
            $effectiveScore =
                $baseScore
                + (int) (
                    $temporaryBonuses[$abilityKey]
                    ?? 0
                );
        }

        $abilityModifiers[$abilityKey] =
            (int) floor(
                ($effectiveScore - 10) / 2
            );
    }


    /*
    |--------------------------------------------------------------------------
    | TEMA ATUAL
    |--------------------------------------------------------------------------
    |
    | O resumo permanece exatamente no formato antigo.
    | Precisamos do tema apenas para o modal e o toast, pois ambos usam
    | x-teleport="body" e deixam de herdar as variáveis da ficha.
    |
    */

    $trainingAllowedThemes = [
        'spellbound',
        'emerald',
        'rose',
        'sapphire',
        'arcane',
        'midnight',
        'obsidian',
        'aurora',
    ];

    $trainingTheme =
        strtolower(
            trim(
                (string) data_get(
                    is_array($character->sheet_settings ?? null)
                        ? $character->sheet_settings
                        : [],
                    'appearance.theme',
                    'spellbound'
                )
            )
        );

    if (!in_array($trainingTheme, $trainingAllowedThemes, true)) {
        $trainingTheme = 'spellbound';
    }
@endphp

@once
    @push('styles')
        <style>
            /*
            |--------------------------------------------------------------------------
            | TRAINING V2 — MESMA FAMÍLIA DE ATTACK / FEATURES
            |--------------------------------------------------------------------------
            */

            .training-v2 {
                width: 100%;
                max-width: 820px;
                margin-inline: auto;

                color: #432c21;
            }

            .training-v2-shell {
                overflow: hidden;

                border:
                    1px solid
                    rgba(176,140,98,.34);

                border-radius: 8px;

                background: #fbf8f1;

                box-shadow:
                    inset 0 1px 0
                    rgba(255,255,255,.70);
            }

            /*
            |--------------------------------------------------------------------------
            | CABEÇALHO
            |--------------------------------------------------------------------------
            */

            .training-v2-header {
                display: flex;

                min-height: 38px;

                align-items: center;
                justify-content: space-between;

                gap: 10px;

                border-bottom:
                    1px solid
                    rgba(160,119,77,.34);

                background: #eadbc8;

                padding:
                    0 10px;
            }

            .training-v2-title-wrap {
                display: flex;

                min-width: 0;

                align-items: center;

                gap: 8px;
            }

            .training-v2-title {
                overflow: hidden;

                font-family: Georgia, serif;
                font-size: 14px;
                font-weight: 900;
                line-height: 1;

                color: #53150f;

                text-overflow: ellipsis;
                white-space: nowrap;
            }

            .training-v2-count {
                display: inline-flex;

                min-width: 22px;
                height: 22px;

                align-items: center;
                justify-content: center;

                border-radius: 999px;

                background:
                    rgba(255,253,248,.60);

                padding:
                    0 6px;

                font-family: Georgia, serif;
                font-size: 10px;
                font-weight: 900;

                color: #7e5735;
            }

            .training-v2-vehicle-toggle {
                display: inline-flex;

                min-height: 27px;

                flex: 0 0 auto;

                align-items: center;
                justify-content: center;

                gap: 5px;

                border-radius: 6px;

                padding:
                    0 8px;

                font-size: 8.5px;
                font-weight: 900;
                letter-spacing: .035em;

                text-transform: uppercase;

                color: #8c6239;

                transition:
                    background .12s ease,
                    color .12s ease;
            }

            .training-v2-vehicle-toggle:hover,
            .training-v2-vehicle-toggle.active {
                background:
                    rgba(255,253,248,.60);

                color: #53150f;
            }

            /*
            |--------------------------------------------------------------------------
            | SEÇÕES
            |--------------------------------------------------------------------------
            */

            .training-v2-section {
                padding:
                    10px 11px 11px;
            }

            .training-v2-section + .training-v2-section {
                border-top:
                    1px solid
                    rgba(188,154,111,.26);
            }

            .training-v2-section:nth-child(odd) {
                background:
                    rgba(255,253,248,.46);
            }

            .training-v2-section:nth-child(even) {
                background:
                    rgba(247,240,230,.46);
            }

            .training-v2-section-head {
                display: flex;

                align-items: center;
                justify-content: space-between;

                gap: 10px;

                margin-bottom: 7px;
            }

            .training-v2-section-title {
                display: flex;

                align-items: center;

                gap: 6px;

                font-size: 8.5px;
                font-weight: 900;
                letter-spacing: .105em;

                text-transform: uppercase;

                color: #6f472f;
            }

            .training-v2-section-count {
                display: inline-flex;

                min-width: 19px;
                height: 19px;

                align-items: center;
                justify-content: center;

                border-radius: 999px;

                background: #eadbc8;

                padding:
                    0 5px;

                font-size: 8px;
                font-weight: 900;

                color: #6b1d14;
            }

            /*
            |--------------------------------------------------------------------------
            | MARCAÇÕES
            |--------------------------------------------------------------------------
            */

            .training-v2-options {
                display: flex;

                flex-wrap: wrap;

                gap: 6px;
            }

            .training-v2-option {
                position: relative;

                display: inline-flex;

                min-height: 29px;

                align-items: center;
                justify-content: center;

                gap: 6px;

                border:
                    1px solid
                    rgba(176,140,98,.34);

                border-radius: 7px;

                background: #fffdf8;

                padding:
                    0 9px;

                font-size: 9.5px;
                font-weight: 800;

                color: #745743;

                transition:
                    border-color .12s ease,
                    background .12s ease,
                    color .12s ease;
            }

            .training-v2-option:hover {
                background: #f4e8d8;
                color: #53150f;
            }

            .training-v2-option.active {
                border-color:
                    rgba(107,29,20,.34);

                background: #eadbc8;

                color: #53150f;
            }

            .training-v2-check {
                display: inline-flex;

                width: 12px;
                height: 12px;

                align-items: center;
                justify-content: center;

                border:
                    1px solid
                    rgba(140,98,57,.48);

                border-radius: 3px;

                background: #fffdf8;

                font-size: 8px;
                font-weight: 900;
                line-height: 1;

                color: transparent;
            }

            .training-v2-option.active
            .training-v2-check {
                border-color: #6b1d14;
                background: #6b1d14;
                color: #fffdf8;
            }

            /*
            |--------------------------------------------------------------------------
            | CUSTOM
            |--------------------------------------------------------------------------
            */

            .training-v2-custom {
                display: flex;

                gap: 6px;

                margin-top: 8px;
            }

            .training-v2-input {
                min-width: 0;
                min-height: 32px;

                flex: 1;

                border:
                    1px solid
                    rgba(176,140,98,.38);

                border-radius: 7px;

                background: #fffdf8;

                padding:
                    0 9px;

                font-size: 11px;

                color: #432c21;

                outline: none;
            }

            .training-v2-input:focus {
                border-color: #8c6239;

                box-shadow:
                    0 0 0 2px
                    rgba(140,98,57,.07);
            }

            .training-v2-add {
                display: inline-flex;

                min-height: 32px;

                align-items: center;
                justify-content: center;

                border-radius: 7px;

                background: #6b1d14;

                padding:
                    0 10px;

                font-size: 9px;
                font-weight: 900;

                color: #faf8f2;
            }

            .training-v2-add:hover {
                background: #53150f;
            }

            /*
            |--------------------------------------------------------------------------
            | TAGS PERSONALIZADAS
            |--------------------------------------------------------------------------
            */

            .training-v2-tags {
                display: flex;

                flex-wrap: wrap;

                gap: 5px;

                margin-top: 7px;
            }

            .training-v2-tag {
                display: inline-flex;

                min-height: 26px;

                align-items: center;

                overflow: hidden;

                border:
                    1px solid
                    rgba(176,140,98,.30);

                border-radius: 999px;

                background: #f7f0e6;

                color: #6f5544;
            }

            .training-v2-tag span {
                padding:
                    0 8px;

                font-size: 9px;
                font-weight: 800;
            }

            .training-v2-tag button {
                display: flex;

                width: 24px;
                height: 24px;

                align-items: center;
                justify-content: center;

                border-left:
                    1px solid
                    rgba(176,140,98,.24);

                color: #9a6e50;

                transition:
                    background .12s ease,
                    color .12s ease;
            }

            .training-v2-tag button:hover {
                background: #eadbc8;
                color: #6b1d14;
            }

            /*
            |--------------------------------------------------------------------------
            | FERRAMENTAS / VEÍCULOS COM ROLAGEM
            |--------------------------------------------------------------------------
            */

            .training-v2-roll-list {
                margin-top: 8px;

                overflow: hidden;

                border:
                    1px solid
                    rgba(176,140,98,.28);

                border-radius: 7px;

                background: #fffdf8;
            }

            .training-v2-roll-row {
                display: grid;

                grid-template-columns:
                    minmax(0, 1fr)
                    50px
                    82px
                    27px;

                align-items: center;

                min-height: 38px;

                border-bottom:
                    1px solid
                    rgba(188,154,111,.22);

                background:
                    rgba(255,253,248,.84);
            }

            .training-v2-roll-row:nth-child(even) {
                background:
                    rgba(247,240,230,.72);
            }

            .training-v2-roll-row:last-child {
                border-bottom: 0;
            }

            .training-v2-roll-name {
                min-width: 0;

                overflow: hidden;

                padding:
                    0 9px;

                font-family: Georgia, serif;
                font-size: 11px;
                font-weight: 900;

                color: #53150f;

                text-overflow: ellipsis;
                white-space: nowrap;
            }

            .training-v2-ability {
                width: 100%;
                height: 28px;

                border:
                    1px solid
                    rgba(176,140,98,.30);

                border-radius: 6px;

                background: #fbf8f1;

                padding:
                    0 4px;

                font-size: 8.5px;
                font-weight: 900;

                color: #7d604d;

                outline: none;
            }

            .training-v2-roll {
                display: inline-flex;

                height: 28px;

                align-items: center;
                justify-content: center;

                gap: 4px;

                margin-left: 5px;

                border:
                    1px solid
                    rgba(107,29,20,.16);

                border-radius: 6px;

                background:
                    #f0e4d5;

                padding:
                    0 7px;

                font-family: Georgia, serif;
                font-size: 10px;
                font-weight: 900;

                color: #6b1d14;

                transition:
                    background .12s ease;
            }

            .training-v2-roll:hover {
                background: #eadbc8;
            }

            .training-v2-remove {
                display: flex;

                width: 27px;
                height: 27px;

                align-items: center;
                justify-content: center;

                color: #9a6e50;
            }

            .training-v2-remove:hover {
                color: #991b1b;
            }

            /*
            |--------------------------------------------------------------------------
            | VEÍCULOS
            |--------------------------------------------------------------------------
            */

            .training-v2-vehicles {
                border-top:
                    1px solid
                    rgba(160,119,77,.28);

                background:
                    #f0e4d5;
            }

            /*
            |--------------------------------------------------------------------------
            | ROLL TOAST
            |--------------------------------------------------------------------------
            */

            .training-v2-toast {
                position: fixed;

                right: 20px;
                bottom: 20px;
                z-index: 260;

                width:
                    min(
                        300px,
                        calc(100vw - 32px)
                    );

                border:
                    1px solid
                    rgba(176,140,98,.62);

                border-radius: 10px;

                background: #fbf8f1;

                padding:
                    10px 12px;

                box-shadow:
                    0 16px 42px
                    rgba(43,29,23,.16);

                color: #432c21;
            }

            .training-v2-toast-title {
                font-family: Georgia, serif;
                font-size: 12px;
                font-weight: 900;

                color: #53150f;
            }

            .training-v2-toast-result {
                margin-top: 3px;

                font-size: 10px;
                line-height: 1.4;

                color: #7d604d;
            }

            /*
            |--------------------------------------------------------------------------
            | RESPONSIVO
            |--------------------------------------------------------------------------
            */

            @media (max-width: 600px) {
                .training-v2-header {
                    align-items: flex-start;

                    padding:
                        8px 10px;
                }

                .training-v2-title {
                    white-space: normal;
                }

                .training-v2-roll-row {
                    grid-template-columns:
                        minmax(0, 1fr)
                        48px
                        72px
                        25px;
                }

                .training-v2-roll-name {
                    font-size: 10px;
                }
            }
        
            /*
            |--------------------------------------------------------------------------
            | TRAINING V3 — RESUMO DE FICHA + MODAL
            |--------------------------------------------------------------------------
            |
            | Na folha: leitura simples, semelhante à ficha de referência.
            | No modal: marcações e configuração completa.
            |
            */

            .training-v3 {
                width: 100%;
                max-width: none;
                margin: 0;
            }

            /*
            |--------------------------------------------------------------------------
            | CAIXA COMPACTA NA FICHA
            |--------------------------------------------------------------------------
            */

            .training-v3-summary {
                overflow: hidden;

                border:
                    1px solid
                    rgba(176,140,98,.34);

                border-radius: 8px;

                background: #fbf8f1;

                box-shadow:
                    inset 0 1px 0 rgba(255,255,255,.70);
            }

            .training-v3-summary-header {
                display: flex;

                min-height: 31px;

                align-items: center;
                justify-content: space-between;

                gap: 8px;

                width: 100%;

                border-bottom:
                    1px solid
                    rgba(160,119,77,.34);

                background: #eadbc8;

                padding:
                    0 9px;

                text-align: left;

                transition:
                    background .12s ease;
            }

            .training-v3-summary-header:hover {
                background: #e4d0b9;
            }

            .training-v3-summary-title {
                min-width: 0;

                overflow: hidden;

                font-size: 8.5px;
                font-weight: 900;
                line-height: 1.12;
                letter-spacing: .075em;

                text-transform: uppercase;

                color: #53150f;

                text-overflow: ellipsis;
                white-space: nowrap;
            }

            .training-v3-summary-config {
                display: inline-flex;

                flex: 0 0 auto;

                align-items: center;

                gap: 4px;

                font-size: 8px;
                font-weight: 900;

                color: #8c6239;
            }

            /*
            |--------------------------------------------------------------------------
            | LINHAS
            |--------------------------------------------------------------------------
            */

            .training-v3-summary-section {
                padding:
                    6px 8px 7px;
            }

            .training-v3-summary-section +
            .training-v3-summary-section {
                border-top:
                    1px solid
                    rgba(188,154,111,.26);
            }

            .training-v3-summary-section:nth-child(odd) {
                background:
                    rgba(255,253,248,.82);
            }

            .training-v3-summary-section:nth-child(even) {
                background:
                    rgba(247,240,230,.72);
            }

            .training-v3-summary-label {
                display: block;

                margin-bottom: 4px;

                font-size: 6.5px;
                font-weight: 900;
                line-height: 1;
                letter-spacing: .08em;

                text-transform: uppercase;

                color: #8c6239;
            }

            .training-v3-summary-value {
                font-family: Georgia, serif;
                font-size: 11px;
                line-height: 1.35;

                color: #5f4636;
            }

            .training-v3-summary-empty {
                color: #a58b76;
            }

            /*
            |--------------------------------------------------------------------------
            | ARMADURA — MARCAÇÕES
            |--------------------------------------------------------------------------
            */

            .training-v3-armor {
                display: grid;

                grid-template-columns:
                    repeat(4, minmax(0, 1fr));

                gap: 3px;
            }

            .training-v3-armor-item {
                display: flex;

                min-width: 0;

                align-items: center;
                justify-content: center;

                gap: 3px;

                padding:
                    2px 0;

                font-size: 7px;
                font-weight: 800;

                color: #9a806b;
            }

            .training-v3-armor-item.active {
                color: #53150f;
            }

            .training-v3-diamond {
                width: 7px;
                height: 7px;

                flex: 0 0 7px;

                border:
                    1px solid
                    rgba(140,98,57,.52);

                transform: rotate(45deg);

                background: #fffdf8;
            }

            .training-v3-armor-item.active
            .training-v3-diamond {
                border-color: #6b1d14;
                background: #6b1d14;
            }

            /*
            |--------------------------------------------------------------------------
            | FERRAMENTAS / VEÍCULOS NO RESUMO
            |--------------------------------------------------------------------------
            */

            .training-v3-roll-summary {
                display: flex;

                flex-direction: column;

                gap: 3px;
            }

            .training-v3-roll-summary-button {
                display: grid;

                grid-template-columns:
                    minmax(0, 1fr)
                    auto;

                align-items: center;

                gap: 7px;

                width: 100%;

                border-radius: 5px;

                padding:
                    2px 3px;

                text-align: left;

                transition:
                    background .12s ease;
            }

            .training-v3-roll-summary-button:hover {
                background: #f0e4d5;
            }

            .training-v3-roll-summary-name {
                min-width: 0;

                overflow: hidden;

                font-family: Georgia, serif;
                font-size: 10.5px;

                color: #5f4636;

                text-overflow: ellipsis;
                white-space: nowrap;
            }

            .training-v3-roll-summary-bonus {
                font-family: Georgia, serif;
                font-size: 10px;
                font-weight: 900;

                color: #6b1d14;
            }

            /*
            |--------------------------------------------------------------------------
            | MODAL
            |--------------------------------------------------------------------------
            */

            .training-v3-backdrop {
                position: absolute;
                inset: 0;

                background:
                    rgba(42,23,18,.48);

                backdrop-filter:
                    blur(2px);
            }

            .training-v3-modal {
                position: relative;
                z-index: 1;

                display: flex;

                width:
                    min(
                        760px,
                        calc(100vw - 28px)
                    );

                max-height:
                    min(
                        90vh,
                        900px
                    );

                flex-direction: column;

                overflow: hidden;

                border:
                    1px solid
                    rgba(176,140,98,.68);

                border-radius: 14px;

                background: #fbf8f1;

                box-shadow:
                    0 22px 64px rgba(42,23,18,.22);
            }

            .training-v3-modal-header {
                display: flex;

                flex: 0 0 auto;

                align-items: center;
                justify-content: space-between;

                gap: 12px;

                border-bottom:
                    1px solid
                    rgba(160,119,77,.34);

                background: #eadbc8;

                padding:
                    12px 14px;
            }

            .training-v3-modal-kicker {
                display: block;

                margin-bottom: 2px;

                font-size: 8px;
                font-weight: 900;
                letter-spacing: .12em;

                text-transform: uppercase;

                color: #8c6239;
            }

            .training-v3-modal-title {
                font-family: Georgia, serif;
                font-size: 19px;
                font-weight: 900;

                color: #53150f;
            }

            .training-v3-modal-close {
                display: flex;

                width: 32px;
                height: 32px;

                flex: 0 0 32px;

                align-items: center;
                justify-content: center;

                border-radius: 7px;

                font-size: 19px;

                color: #8c6239;
            }

            .training-v3-modal-close:hover {
                background:
                    rgba(255,253,248,.52);

                color: #53150f;
            }

            .training-v3-modal-body {
                min-height: 0;
                flex: 1;

                overflow-y: auto;

                padding: 12px;
            }

            .training-v3-editor-section {
                overflow: hidden;

                border:
                    1px solid
                    rgba(176,140,98,.30);

                border-radius: 8px;

                background: #fffdf8;
            }

            .training-v3-editor-section +
            .training-v3-editor-section {
                margin-top: 9px;
            }

            .training-v3-editor-title {
                display: flex;

                min-height: 29px;

                align-items: center;
                justify-content: space-between;

                border-bottom:
                    1px solid
                    rgba(160,119,77,.28);

                background: #f0e4d5;

                padding:
                    0 9px;

                font-size: 8.5px;
                font-weight: 900;
                letter-spacing: .075em;

                text-transform: uppercase;

                color: #6f472f;
            }

            .training-v3-editor-content {
                padding:
                    9px;
            }

            .training-v3-editor-note {
                margin-top: 5px;

                font-size: 9px;
                line-height: 1.4;

                color: #8c705a;
            }

            .training-v3-modal-footer {
                display: flex;

                flex: 0 0 auto;

                align-items: center;
                justify-content: flex-end;

                border-top:
                    1px solid
                    rgba(160,119,77,.30);

                background: #f7f0e6;

                padding:
                    9px 13px;
            }

            .training-v3-done {
                display: inline-flex;

                min-height: 35px;

                align-items: center;
                justify-content: center;

                border-radius: 7px;

                background: #6b1d14;

                padding:
                    0 12px;

                font-size: 9.5px;
                font-weight: 900;
                letter-spacing: .025em;

                text-transform: uppercase;

                color: #faf8f2;
            }

            .training-v3-done:hover {
                background: #53150f;
            }

            @media (max-width: 520px) {
                .training-v3-summary-title {
                    white-space: normal;
                }

                .training-v3-armor {
                    grid-template-columns:
                        repeat(2, minmax(0, 1fr));
                }
            }

        
            /*
            |--------------------------------------------------------------------------
            | TRAINING V4 — LEGIBILIDADE + PADRÃO VISUAL
            |--------------------------------------------------------------------------
            */

            /*
            |--------------------------------------------------------------------------
            | RESUMO NA FICHA
            |--------------------------------------------------------------------------
            */

            .training-v4 .training-v3-summary-header {
                min-height: 35px;

                padding:
                    0 10px;
            }

            .training-v4 .training-v3-summary-title {
                font-size: 10px;
                line-height: 1.15;
                letter-spacing: .07em;
            }

            .training-v4 .training-v3-summary-config {
                font-size: 9px;
            }

            .training-v4 .training-v3-summary-section {
                padding:
                    8px 9px 9px;
            }

            .training-v4 .training-v3-summary-label {
                margin-bottom: 5px;

                font-size: 7.5px;
                letter-spacing: .085em;
            }

            .training-v4 .training-v3-summary-value {
                font-size: 12.5px;
                line-height: 1.42;
            }

            .training-v4 .training-v3-armor {
                gap: 4px;
            }

            .training-v4 .training-v3-armor-item {
                gap: 4px;

                font-size: 8px;
            }

            .training-v4 .training-v3-diamond {
                width: 8px;
                height: 8px;

                flex-basis: 8px;
            }

            .training-v4 .training-v3-roll-summary {
                gap: 4px;
            }

            .training-v4 .training-v3-roll-summary-button {
                min-height: 27px;

                padding:
                    3px 4px;
            }

            .training-v4 .training-v3-roll-summary-name {
                font-size: 12px;
            }

            .training-v4 .training-v3-roll-summary-bonus {
                font-size: 11px;
            }

            /*
            |--------------------------------------------------------------------------
            | MODAL DE CONFIGURAÇÃO
            |--------------------------------------------------------------------------
            */

            .training-v4 .training-v3-modal {
                width:
                    min(
                        780px,
                        calc(100vw - 28px)
                    );
            }

            .training-v4 .training-v3-modal-header {
                padding:
                    14px 16px;
            }

            .training-v4 .training-v3-modal-kicker {
                font-size: 9px;
            }

            .training-v4 .training-v3-modal-title {
                font-size: 22px;
            }

            .training-v4 .training-v3-modal-body {
                padding: 14px;
            }

            .training-v4 .training-v3-editor-section +
            .training-v3-editor-section {
                margin-top: 11px;
            }

            .training-v4 .training-v3-editor-title {
                min-height: 33px;

                padding:
                    0 10px;

                font-size: 10px;
            }

            .training-v4 .training-v3-editor-content {
                padding: 11px;
            }

            .training-v4 .training-v3-editor-note {
                font-size: 10.5px;
            }

            /*
            | Opções do modal
            */

            .training-v4 .training-v2-option {
                min-height: 33px;

                gap: 7px;

                padding:
                    0 10px;

                font-size: 10.5px;
            }

            .training-v4 .training-v2-check {
                width: 13px;
                height: 13px;

                flex: 0 0 13px;

                font-size: 8px;
            }

            .training-v4 .training-v2-input {
                min-height: 36px;

                font-size: 12.5px;
            }

            .training-v4 .training-v2-add {
                min-height: 36px;

                padding:
                    0 11px;

                font-size: 10px;
            }

            .training-v4 .training-v2-tag {
                min-height: 29px;
            }

            .training-v4 .training-v2-tag span {
                font-size: 10.5px;
            }

            /*
            |--------------------------------------------------------------------------
            | LINHAS ROLÁVEIS
            |--------------------------------------------------------------------------
            */

            .training-v4 .training-v2-roll-row {
                grid-template-columns:
                    minmax(0, 1fr)
                    58px
                    91px
                    29px;

                min-height: 43px;
            }

            .training-v4 .training-v2-roll-name {
                padding:
                    0 10px;

                font-size: 12px;
            }

            .training-v4 .training-v2-ability {
                height: 31px;

                padding:
                    0 5px;

                font-size: 10px;
            }

            .training-v4 .training-v2-roll {
                height: 31px;

                gap: 5px;

                padding:
                    0 8px;

                font-size: 10.5px;
            }

            .training-v4 .training-v2-remove {
                width: 29px;
                height: 29px;

                font-size: 15px;
            }

            /*
            |--------------------------------------------------------------------------
            | RESULTADO DE DADOS — MESMO PADRÃO DE ATRIBUTOS / ATAQUES
            |--------------------------------------------------------------------------
            |
            | Reutiliza exatamente a linguagem visual character-roll-toast.
            |
            */

            .character-roll-toast {
                border-color:
                    rgba(176,140,98,.64) !important;

                background:
                    #fbf8f1 !important;

                box-shadow:
                    0 16px 42px rgba(43,29,23,.16),
                    0 2px 8px rgba(83,21,15,.08);
            }

            .character-roll-toast p:first-child {
                font-size: 11px !important;
            }

            .character-roll-toast p + p {
                font-size: 10px !important;
            }

            @media (max-width: 520px) {
                .training-v4 .training-v3-summary-title {
                    font-size: 9.5px;
                }

                .training-v4 .training-v3-armor-item {
                    font-size: 8.5px;
                }

                .training-v4 .training-v2-roll-row {
                    grid-template-columns:
                        minmax(0, 1fr)
                        53px
                        82px
                        27px;
                }
            }


            /*
            |--------------------------------------------------------------------------
            | TRAINING V5 — SOMENTE TEMA + POSIÇÃO
            |--------------------------------------------------------------------------
            |
            | Mantém integralmente a composição visual V3/V4.
            | Esta camada só:
            | 1. troca as cores fixas pelos tokens da ficha;
            | 2. ancora o componente ao fundo quando estiver em um pai flex.
            |
            */

            .character-sheet-theme[data-theme]
            .training-v5-theme-only {
                width:
                    100%;

                margin-top:
                    auto !important;

                align-self:
                    stretch;

                color:
                    var(--theme-text-primary) !important;
            }


            /* ==============================================================
               RESUMO — MESMO FORMATO ANTIGO
            ============================================================== */

            .character-sheet-theme[data-theme]
            .training-v5-theme-only
            .training-v3-summary {
                border-color:
                    var(--theme-border) !important;

                background:
                    var(--theme-surface-card) !important;

                box-shadow:
                    inset 0 1px 0
                    color-mix(
                        in srgb,
                        white 42%,
                        transparent
                    ) !important;
            }

            .character-sheet-theme[data-theme]
            .training-v5-theme-only
            .training-v3-summary-header {
                border-color:
                    var(--theme-divider) !important;

                background:
                    var(--theme-band-background) !important;
            }

            .character-sheet-theme[data-theme]
            .training-v5-theme-only
            .training-v3-summary-header:hover {
                background:
                    color-mix(
                        in srgb,
                        var(--theme-band-background) 88%,
                        var(--theme-card-hover)
                    ) !important;
            }

            .character-sheet-theme[data-theme]
            .training-v5-theme-only
            .training-v3-summary-title {
                color:
                    var(--theme-text-strong) !important;
            }

            .character-sheet-theme[data-theme]
            .training-v5-theme-only
            .training-v3-summary-config {
                color:
                    var(--theme-label) !important;
            }

            .character-sheet-theme[data-theme]
            .training-v5-theme-only
            .training-v3-summary-section {
                border-color:
                    var(--theme-divider) !important;

                background:
                    var(--theme-surface-card) !important;
            }

            .character-sheet-theme[data-theme]
            .training-v5-theme-only
            .training-v3-summary-section:nth-child(odd),
            .character-sheet-theme[data-theme]
            .training-v5-theme-only
            .training-v3-summary-section:nth-child(even) {
                background:
                    var(--theme-surface-card) !important;
            }

            .character-sheet-theme[data-theme]
            .training-v5-theme-only
            .training-v3-summary-label {
                color:
                    var(--theme-label) !important;
            }

            .character-sheet-theme[data-theme]
            .training-v5-theme-only
            .training-v3-summary-value,
            .character-sheet-theme[data-theme]
            .training-v5-theme-only
            .training-v3-roll-summary-name {
                color:
                    var(--theme-text-primary) !important;
            }

            .character-sheet-theme[data-theme]
            .training-v5-theme-only
            .training-v3-summary-empty {
                color:
                    var(--theme-text-secondary) !important;
            }


            /* ==============================================================
               ARMADURAS
            ============================================================== */

            .character-sheet-theme[data-theme]
            .training-v5-theme-only
            .training-v3-armor-item {
                color:
                    var(--theme-text-secondary) !important;
            }

            .character-sheet-theme[data-theme]
            .training-v5-theme-only
            .training-v3-armor-item.active {
                color:
                    var(--theme-text-strong) !important;
            }

            .character-sheet-theme[data-theme]
            .training-v5-theme-only
            .training-v3-diamond {
                border-color:
                    var(--theme-border-strong) !important;

                background:
                    var(--theme-surface-raised) !important;
            }

            .character-sheet-theme[data-theme]
            .training-v5-theme-only
            .training-v3-armor-item.active
            .training-v3-diamond {
                border-color:
                    var(--theme-accent-strong) !important;

                background:
                    var(--theme-accent-strong) !important;
            }


            /* ==============================================================
               ROLAGENS DO RESUMO
            ============================================================== */

            .character-sheet-theme[data-theme]
            .training-v5-theme-only
            .training-v3-roll-summary-button:hover {
                background:
                    var(--theme-card-hover) !important;
            }

            .character-sheet-theme[data-theme]
            .training-v5-theme-only
            .training-v3-roll-summary-bonus {
                color:
                    var(--theme-accent-strong) !important;
            }


            /* ==============================================================
               MODAL — MESMO LAYOUT, NOVAS CORES
            ============================================================== */

            .character-sheet-theme[data-theme]
            .training-v3-backdrop {
                background:
                    rgba(8,8,8,.68) !important;

                -webkit-backdrop-filter:
                    blur(8px);

                backdrop-filter:
                    blur(8px);
            }

            .character-sheet-theme[data-theme]
            .training-v3-modal {
                border-color:
                    var(--theme-modal-border, var(--theme-border)) !important;

                background:
                    var(--theme-modal-surface, var(--theme-paper-strong)) !important;

                box-shadow:
                    var(--theme-modal-shadow, 0 22px 64px rgba(0,0,0,.24)) !important;

                color:
                    var(--theme-modal-text, var(--theme-text-primary)) !important;
            }

            .character-sheet-theme[data-theme]
            .training-v3-modal-header {
                border-color:
                    var(--theme-divider) !important;

                background:
                    var(--theme-modal-header-background, var(--theme-band-background)) !important;
            }

            .character-sheet-theme[data-theme]
            .training-v3-modal-kicker {
                color:
                    var(--theme-label) !important;
            }

            .character-sheet-theme[data-theme]
            .training-v3-modal-title {
                color:
                    var(--theme-text-strong) !important;
            }

            .character-sheet-theme[data-theme]
            .training-v3-modal-close {
                color:
                    var(--theme-label) !important;
            }

            .character-sheet-theme[data-theme]
            .training-v3-modal-close:hover {
                background:
                    var(--theme-card-hover) !important;

                color:
                    var(--theme-text-strong) !important;
            }

            .character-sheet-theme[data-theme]
            .training-v3-modal-body {
                background:
                    var(--theme-modal-surface, var(--theme-paper-strong)) !important;
            }

            .character-sheet-theme[data-theme]
            .training-v3-editor-section {
                border-color:
                    var(--theme-border) !important;

                background:
                    var(--theme-surface-card) !important;
            }

            .character-sheet-theme[data-theme]
            .training-v3-editor-title {
                border-color:
                    var(--theme-divider) !important;

                background:
                    var(--theme-band-background) !important;

                color:
                    var(--theme-text-strong) !important;
            }

            .character-sheet-theme[data-theme]
            .training-v3-editor-content {
                background:
                    var(--theme-surface-card) !important;
            }

            .character-sheet-theme[data-theme]
            .training-v3-editor-note {
                color:
                    var(--theme-text-secondary) !important;
            }


            /* ==============================================================
               OPÇÕES / INPUTS / TAGS
            ============================================================== */

            .character-sheet-theme[data-theme]
            .training-v2-option {
                border-color:
                    var(--theme-border) !important;

                background:
                    var(--theme-surface-card) !important;

                color:
                    var(--theme-text-secondary) !important;
            }

            .character-sheet-theme[data-theme]
            .training-v2-option:hover {
                background:
                    var(--theme-card-hover) !important;

                color:
                    var(--theme-text-strong) !important;
            }

            .character-sheet-theme[data-theme]
            .training-v2-option.active {
                border-color:
                    color-mix(
                        in srgb,
                        var(--theme-accent-strong) 34%,
                        var(--theme-border)
                    ) !important;

                background:
                    var(--theme-accent-soft) !important;

                color:
                    var(--theme-text-strong) !important;
            }

            .character-sheet-theme[data-theme]
            .training-v2-check {
                border-color:
                    var(--theme-border-strong) !important;

                background:
                    var(--theme-surface-raised) !important;
            }

            .character-sheet-theme[data-theme]
            .training-v2-option.active
            .training-v2-check {
                border-color:
                    var(--theme-accent-strong) !important;

                background:
                    var(--theme-accent-strong) !important;

                color:
                    var(--theme-button-text) !important;
            }

            .character-sheet-theme[data-theme]
            .training-v2-input,
            .character-sheet-theme[data-theme]
            .training-v2-ability {
                border-color:
                    var(--theme-input-border) !important;

                background:
                    var(--theme-input-bg) !important;

                color:
                    var(--theme-input-text) !important;
            }

            .character-sheet-theme[data-theme]
            .training-v2-input:focus,
            .character-sheet-theme[data-theme]
            .training-v2-ability:focus {
                border-color:
                    var(--theme-input-focus) !important;

                box-shadow:
                    0 0 0 2px
                    color-mix(
                        in srgb,
                        var(--theme-input-focus) 12%,
                        transparent
                    ) !important;
            }

            .character-sheet-theme[data-theme]
            .training-v2-add,
            .character-sheet-theme[data-theme]
            .training-v3-done {
                background:
                    var(--theme-button-background) !important;

                color:
                    var(--theme-button-text) !important;
            }

            .character-sheet-theme[data-theme]
            .training-v2-add:hover,
            .character-sheet-theme[data-theme]
            .training-v3-done:hover {
                background:
                    var(--theme-button-hover-background) !important;
            }

            .character-sheet-theme[data-theme]
            .training-v2-tag {
                border-color:
                    var(--theme-border) !important;

                background:
                    var(--theme-surface-card-alt) !important;

                color:
                    var(--theme-text-primary) !important;
            }

            .character-sheet-theme[data-theme]
            .training-v2-tag
            button {
                border-color:
                    var(--theme-divider) !important;

                color:
                    var(--theme-label) !important;
            }

            .character-sheet-theme[data-theme]
            .training-v2-tag
            button:hover {
                background:
                    var(--theme-card-hover) !important;

                color:
                    #991b1b !important;
            }


            /* ==============================================================
               FERRAMENTAS / VEÍCULOS
            ============================================================== */

            .character-sheet-theme[data-theme]
            .training-v2-roll-list {
                border-color:
                    var(--theme-border) !important;

                background:
                    var(--theme-surface-card) !important;
            }

            .character-sheet-theme[data-theme]
            .training-v2-roll-row,
            .character-sheet-theme[data-theme]
            .training-v2-roll-row:nth-child(even) {
                border-color:
                    var(--theme-divider) !important;

                background:
                    var(--theme-surface-card) !important;
            }

            .character-sheet-theme[data-theme]
            .training-v2-roll-name {
                color:
                    var(--theme-text-strong) !important;
            }

            .character-sheet-theme[data-theme]
            .training-v2-roll {
                border-color:
                    var(--theme-border) !important;

                background:
                    var(--theme-surface-raised) !important;

                color:
                    var(--theme-text-strong) !important;
            }

            .character-sheet-theme[data-theme]
            .training-v2-roll:hover {
                background:
                    var(--theme-card-hover) !important;
            }

            .character-sheet-theme[data-theme]
            .training-v2-remove {
                color:
                    var(--theme-label) !important;
            }

            .character-sheet-theme[data-theme]
            .training-v2-vehicles {
                border-color:
                    var(--theme-divider) !important;

                background:
                    var(--theme-surface-card-alt) !important;
            }


            /* ==============================================================
               FOOTER DO MODAL
            ============================================================== */

            .character-sheet-theme[data-theme]
            .training-v3-modal-footer {
                border-color:
                    var(--theme-divider) !important;

                background:
                    var(--theme-modal-header-background, var(--theme-band-background)) !important;
            }


            /* ==============================================================
               RESULTADO DA ROLAGEM
            ============================================================== */

            .character-sheet-theme[data-theme]
            .training-v5-theme-toast {
                border-color:
                    var(--theme-border) !important;

                background:
                    var(--theme-surface-raised) !important;

                box-shadow:
                    0 16px 42px rgba(0,0,0,.18),
                    0 2px 8px rgba(0,0,0,.05) !important;
            }

            .character-sheet-theme[data-theme]
            .training-v5-theme-toast
            [class*="text-[#53150f]"] {
                color:
                    var(--theme-text-strong) !important;
            }

            .character-sheet-theme[data-theme]
            .training-v5-theme-toast
            [class*="text-[#8c6239]"],
            .character-sheet-theme[data-theme]
            .training-v5-theme-toast
            [class*="text-[#9a806d]"] {
                color:
                    var(--theme-text-secondary) !important;
            }

            .character-sheet-theme[data-theme]
            .training-v5-theme-toast
            button:hover {
                background:
                    var(--theme-card-hover) !important;
            }

            /* V66.2.339 — gavetas de configuração de proficiências. */
            .training-v3-editor-title.training-v339-drawer-toggle {
                width: 100%;
                cursor: pointer;
                text-align: left;
                border: 0;
                border-bottom: 1px solid transparent;
                border-radius: 0;
                min-height: 34px;
                gap: 10px;
                transition: background .15s ease;
            }
            .training-v339-drawer-toggle.is-open {
                border-bottom-color: var(--theme-divider, rgba(160,119,77,.28));
            }
            .character-sheet-theme[data-theme] .training-v339-drawer-toggle:not(.is-open) {
                border-bottom-color: transparent !important;
            }
            .character-sheet-theme[data-theme] .training-v339-drawer-toggle:hover {
                background: var(--theme-card-hover, var(--theme-band-background)) !important;
            }
            .training-v339-drawer-toggle:focus-visible {
                outline: 2px solid var(--theme-accent, #8c6239);
                outline-offset: -3px;
            }
            .training-v339-drawer-meta {
                display: inline-flex;
                align-items: center;
                gap: 9px;
                flex: none;
                font-variant-numeric: tabular-nums;
            }
            .training-v339-drawer-meta svg {
                width: 14px;
                height: 14px;
                opacity: .7;
                transition: transform .18s ease;
            }
            .training-v339-drawer-toggle.is-open svg { transform: rotate(180deg); }
            @media (prefers-reduced-motion: reduce) {
                .training-v339-drawer-meta svg { transition: none; }
            }

        </style>
    @endpush
@endonce

<section
    x-data="{
        entries: @js($trainingPayload),

        currentLevel: {{ $level }},
        proficiencyBonus: {{ $proficiencyBonus }},

        exhaustionLevel:
            {{ $initialExhaustionLevel }},

        abilityModifiers:
            @js($abilityModifiers),

        abilityDefinitions:
            @js($abilityDefinitions),

        diceRollUrl:
            @js(url('/api/roll')),

        editorDrawers: {
            armor: false,
            weapons: false,
            tools: false,
            languages: false,
            vehicles: false,
        },
        editorOpen: false,

        openEditor() {
            this.editorOpen = true;
        },

        closeEditor() {
            this.editorOpen = false;
        },

        savingKey: null,
        weaponGroupBusy: false,

        customWeapon: '',
        customTool: '',
        customLanguage: '',
        customVehicle: '',

        rolling: false,
        lastRoll: null,
        rollToastOpen: false,
        rollToastTimer: null,
        rollingPreviewValue: null,
        rollingPreviewTimer: null,

        armorOptions: [
            'Armaduras Leves',
            'Armaduras Médias',
            'Armaduras Pesadas',
            'Escudos',
        ],

        weaponOptions: [
            'Armas Simples',
            'Armas Marciais',
        ],

        languageOptions: [
            'Comum',
            'Anão',
            'Élfico',
            'Gigante',
            'Gnômico',
            'Goblin',
            'Halfling',
            'Orc',
            'Abissal',
            'Celestial',
            'Dracônico',
            'Dialeto Profundo',
            'Infernal',
            'Primordial',
            'Silvestre',
            'Subcomum',
        ],

        toolOptions: [
            {
                name:
                    'Ferramentas de Ladrão',
                ability:
                    'dexterity',
            },
            {
                name:
                    'Kit de Herbalismo',
                ability:
                    'wisdom',
            },
            {
                name:
                    'Kit de Disfarce',
                ability:
                    'charisma',
            },
            {
                name:
                    'Kit de Falsificação',
                ability:
                    'intelligence',
            },
            {
                name:
                    'Kit de Veneno',
                ability:
                    'intelligence',
            },
            {
                name:
                    'Ferramentas de Navegador',
                ability:
                    'wisdom',
            },
            {
                name:
                    'Suprimentos de Alquimista',
                ability:
                    'intelligence',
            },
            {
                name:
                    'Ferramentas de Ferreiro',
                ability:
                    'strength',
            },
            {
                name:
                    'Ferramentas de Carpinteiro',
                ability:
                    'strength',
            },
            {
                name:
                    'Ferramentas de Artesão',
                ability:
                    'intelligence',
            },
        ],

        vehicleOptions: [
            {
                name:
                    'Veículos Terrestres',
                ability:
                    'wisdom',
            },
            {
                name:
                    'Veículos Aquáticos',
                ability:
                    'wisdom',
            },
            {
                name:
                    'Veículos Aéreos',
                ability:
                    'wisdom',
            },
        ],

        urls: {
            store:
                @js(
                    route(
                        'characters.features.store',
                        $character
                    )
                ),

            update:
                @js(
                    route(
                        'characters.features.update',
                        [
                            'character' =>
                                $character,

                            'feature' =>
                                '__FEATURE__',
                        ]
                    )
                ),

            destroy:
                @js(
                    route(
                        'characters.features.destroy',
                        [
                            'character' =>
                                $character,

                            'feature' =>
                                '__FEATURE__',
                        ]
                    )
                ),
        },

        normalizeName(value) {
            return String(
                value ?? ''
            )
                .trim()
                .toLocaleLowerCase(
                    'pt-BR'
                );
        },

        normalizeEntry(raw) {
            const data =
                raw?.data
                && typeof raw.data
                    === 'object'
                && !Array.isArray(
                    raw.data
                )
                    ? {
                        ...raw.data,
                    }
                    : {};

            return {
                id:
                    raw?.id ?? null,

                name:
                    raw?.name ?? '',

                type:
                    raw?.type ?? '',

                source:
                    raw?.source ?? null,

                level_acquired:
                    raw?.level_acquired
                    ?? null,

                description:
                    raw?.description
                    ?? null,

                data: {
                    ...data,

                    roll_ability:
                        (
                            data.roll_ability
                            && Object.prototype.hasOwnProperty.call(
                                this.abilityDefinitions,
                                data.roll_ability
                            )
                        )
                            ? data.roll_ability
                            : null,
                },
            };
        },

        entriesOf(type) {
            return this.entries
                .filter(
                    entry =>
                        entry.type === type
                )
                .map(
                    entry =>
                        this.normalizeEntry(
                            entry
                        )
                );
        },

        findEntry(type, name) {
            const normalized =
                this.normalizeName(
                    name
                );

            return this.entries
                .find(
                    entry =>
                        entry.type
                            === type
                        && this.normalizeName(
                            entry.name
                        ) === normalized
                )
                ?? null;
        },

        has(type, name) {
            if (this.findEntry(type, name) !== null) return true;
            return type === 'weapon_training'
                && this.weaponOptions.includes(name)
                && this.findEntry(type, 'Todas as Armas') !== null;
        },

        count(type) {
            if (type === 'weapon_training') {
                return this.weaponOptions.filter(name => this.has(type, name)).length
                    + this.customWeapons.length;
            }
            return this.entries.filter(entry => entry.type === type).length;
        },

        isPreset(type, name) {
            if (
                type
                === 'weapon_training'
            ) {
                if (this.normalizeName(name) === this.normalizeName('Todas as Armas')) return true;
                return this.weaponOptions
                    .some(
                        option =>
                            this.normalizeName(
                                option
                            )
                            === this.normalizeName(
                                name
                            )
                    );
            }

            if (
                type
                === 'language'
            ) {
                return this.languageOptions
                    .some(
                        option =>
                            this.normalizeName(
                                option
                            )
                            === this.normalizeName(
                                name
                            )
                    );
            }

            return false;
        },

        get customWeapons() {
            return this.entriesOf(
                'weapon_training'
            )
                .filter(
                    entry =>
                        !this.isPreset(
                            'weapon_training',
                            entry.name
                        )
                );
        },

        get customLanguages() {
            return this.entriesOf(
                'language'
            )
                .filter(
                    entry =>
                        !this.isPreset(
                            'language',
                            entry.name
                        )
                );
        },

        get toolEntries() {
            return this.entriesOf(
                'tool_proficiency'
            );
        },

        get vehicleEntries() {
            return this.entriesOf(
                'vehicle_proficiency'
            );
        },

        csrf() {
            return document
                .querySelector(
                    'meta[name=csrf-token]'
                )
                ?.getAttribute(
                    'content'
                )
                ?? @js(csrf_token());
        },

        headers() {
            return {
                'Content-Type':
                    'application/json',

                'Accept':
                    'application/json',

                'X-CSRF-TOKEN':
                    this.csrf(),

                'X-Requested-With':
                    'XMLHttpRequest',
            };
        },

        payload(
            type,
            name,
            rollAbility = null
        ) {
            return {
                name:
                    String(name).trim(),

                type,

                source:
                    null,

                level_acquired:
                    this.currentLevel,

                description:
                    null,

                uses_max:
                    null,

                uses_current:
                    null,

                recovery:
                    null,

                data: {
                    activation:
                        'passive',

                    quick_text:
                        null,

                    counter_mode:
                        'spend',

                    recovery_custom:
                        null,

                    column:
                        'left',

                    roll_ability:
                        rollAbility,
                },
            };
        },

        upsert(raw) {
            const entry =
                this.normalizeEntry(
                    raw
                );

            const index =
                this.entries.findIndex(
                    current =>
                        parseInt(
                            current.id
                        ) === parseInt(
                            entry.id
                        )
                );

            if (index >= 0) {
                this.entries[index] =
                    entry;
            } else {
                this.entries.push(
                    entry
                );
            }

            return entry;
        },

        async createEntry(
            type,
            name,
            rollAbility = null
        ) {
            const cleanName =
                String(
                    name ?? ''
                ).trim();

            if (
                !cleanName
                || this.findEntry(
                    type,
                    cleanName
                )
            ) {
                return;
            }

            const key =
                `${type}:${this.normalizeName(cleanName)}`;

            if (this.savingKey) {
                return;
            }

            this.savingKey =
                key;

            try {
                const response =
                    await fetch(
                        this.urls.store,
                        {
                            method:
                                'POST',

                            headers:
                                this.headers(),

                            body:
                                JSON.stringify(
                                    this.payload(
                                        type,
                                        cleanName,
                                        rollAbility
                                    )
                                ),
                        }
                    );

                const data =
                    await response
                        .json()
                        .catch(
                            () => ({})
                        );

                if (!response.ok) {
                    throw new Error(
                        data?.message
                        ?? 'Não foi possível salvar.'
                    );
                }

                this.upsert(
                    data.feature
                );

                if (type === 'weapon_training') {
                    window.dispatchEvent(new CustomEvent('character-training-updated'));
                }

            } catch (error) {
                console.error(
                    'Erro ao adicionar proficiência:',
                    error
                );

                window.alert(
                    error?.message
                    ?? 'Não foi possível salvar.'
                );

            } finally {
                this.savingKey = null;
            }
        },

        async deleteEntry(entry) {
            if (
                !entry?.id
                || this.savingKey
            ) {
                return;
            }

            this.savingKey =
                `delete:${entry.id}`;

            try {
                const response =
                    await fetch(
                        this.urls.destroy
                            .replace(
                                '__FEATURE__',
                                entry.id
                            ),
                        {
                            method:
                                'DELETE',

                            headers:
                                this.headers(),
                        }
                    );

                const data =
                    await response
                        .json()
                        .catch(
                            () => ({})
                        );

                if (!response.ok) {
                    throw new Error(
                        data?.message
                        ?? 'Não foi possível remover.'
                    );
                }

                this.entries =
                    this.entries.filter(
                        current =>
                            parseInt(
                                current.id
                            ) !== parseInt(
                                entry.id
                            )
                    );

                if (entry.type === 'weapon_training') {
                    window.dispatchEvent(new CustomEvent('character-training-updated'));
                }

            } catch (error) {
                console.error(
                    'Erro ao remover proficiência:',
                    error
                );

                window.alert(
                    error?.message
                    ?? 'Não foi possível remover.'
                );

            } finally {
                this.savingKey = null;
            }
        },

        async toggle(
            type,
            name,
            rollAbility = null
        ) {
            const existing =
                this.findEntry(
                    type,
                    name
                );

            if (existing) {
                await this.deleteEntry(
                    existing
                );

                return;
            }

            await this.createEntry(
                type,
                name,
                rollAbility
            );
        },

        async toggleWeapon(option) {
            if (this.savingKey || this.weaponGroupBusy || !this.weaponOptions.includes(option)) return;
            this.weaponGroupBusy = true;
            try {
                const legacy = this.findEntry('weapon_training', 'Todas as Armas');
                if (!legacy) {
                    await this.toggle('weapon_training', option);
                    return;
                }
                // Preserva o outro grupo ao desmarcar um grupo herdado.
                const other = this.weaponOptions.find(name => name !== option);
                if (!this.findEntry('weapon_training', other)) {
                    await this.createEntry('weapon_training', other);
                    if (!this.findEntry('weapon_training', other)) return;
                }
                await this.deleteEntry(legacy);
                if (this.findEntry('weapon_training', 'Todas as Armas')) return;
                const selected = this.findEntry('weapon_training', option);
                if (selected) await this.deleteEntry(selected);
            } finally {
                this.weaponGroupBusy = false;
            }
        },

        async addCustom(
            type,
            property,
            rollAbility = null
        ) {
            const value =
                String(
                    this[property]
                    ?? ''
                ).trim();

            if (!value) {
                return;
            }
            if (type === 'weapon_training' && this.normalizeName(value) === this.normalizeName('Todas as Armas')) {
                return;
            }

            await this.createEntry(
                type,
                value,
                rollAbility
            );

            this[property] = '';
        },

        async updateRollAbility(
            raw,
            ability
        ) {
            const id =
                parseInt(
                    raw?.id
                );

            const validAbility =
                Object.prototype
                    .hasOwnProperty
                    .call(
                        this.abilityDefinitions,
                        ability
                    );

            if (
                !id
                || !validAbility
                || this.savingKey
            ) {
                return;
            }

            /*
            |--------------------------------------------------------------------------
            | Trabalha sobre o registro REAL de entries
            |--------------------------------------------------------------------------
            |
            | toolEntries / vehicleEntries são getters e retornam objetos
            | normalizados. Por isso atualizamos a fonte reativa principal
            | diretamente pelo ID.
            |
            */

            const index =
                this.entries.findIndex(
                    current =>
                        parseInt(
                            current.id
                        ) === id
                );

            if (index < 0) {
                return;
            }

            const current =
                this.normalizeEntry(
                    this.entries[index]
                );

            const oldAbility =
                current.data.roll_ability;

            const updated = {
                ...current,

                data: {
                    ...current.data,

                    roll_ability:
                        ability,
                },
            };

            /*
            |--------------------------------------------------------------------------
            | Atualização otimista
            |--------------------------------------------------------------------------
            */

            this.entries.splice(
                index,
                1,
                updated
            );

            this.savingKey =
                `update:${id}`;

            try {
                const response =
                    await fetch(
                        this.urls.update
                            .replace(
                                '__FEATURE__',
                                id
                            ),
                        {
                            method:
                                'PATCH',

                            headers:
                                this.headers(),

                            body:
                                JSON.stringify({
                                    data: {
                                        ...updated.data,

                                        roll_ability:
                                            ability,
                                    },
                                }),
                        }
                    );

                const data =
                    await response
                        .json()
                        .catch(
                            () => ({})
                        );

                if (!response.ok) {
                    throw new Error(
                        data?.message
                        ?? 'Não foi possível atualizar o atributo.'
                    );
                }

                const saved =
                    this.upsert(
                        data.feature
                    );

                /*
                |--------------------------------------------------------------------------
                | Segurança
                |--------------------------------------------------------------------------
                |
                | Se o backend não devolver o atributo solicitado, não deixamos
                | a interface silenciosamente voltar para Inteligência.
                |
                */

                if (
                    saved?.data?.roll_ability
                    !== ability
                ) {
                    throw new Error(
                        'O atributo escolhido não foi persistido pelo servidor.'
                    );
                }

            } catch (error) {
                const rollback =
                    this.normalizeEntry(
                        this.entries[
                            this.entries.findIndex(
                                currentEntry =>
                                    parseInt(
                                        currentEntry.id
                                    ) === id
                            )
                        ]
                        ?? current
                    );

                rollback.data.roll_ability =
                    oldAbility;

                const rollbackIndex =
                    this.entries.findIndex(
                        currentEntry =>
                            parseInt(
                                currentEntry.id
                            ) === id
                    );

                if (rollbackIndex >= 0) {
                    this.entries.splice(
                        rollbackIndex,
                        1,
                        rollback
                    );
                }

                console.error(
                    'Erro ao atualizar atributo:',
                    error
                );

                window.alert(
                    error?.message
                    ?? 'Não foi possível atualizar o atributo.'
                );

            } finally {
                this.savingKey = null;
            }
        },

        abilityShort(ability) {
            return this.abilityDefinitions[
                ability
            ]?.short
            ?? 'INT';
        },


        get exhaustionRollPenalty() {
            return Math.max(
                0,
                this.exhaustionLevel * 2
            );
        },


        syncExhaustion(payload) {
            const level =
                payload?.level
                ?? 0;

            this.exhaustionLevel =
                Math.min(
                    6,
                    Math.max(
                        0,
                        parseInt(level) || 0
                    )
                );
        },


        baseRollBonus(raw) {
            const entry =
                this.normalizeEntry(
                    raw
                );

            const ability =
                entry.data.roll_ability
                ?? 'intelligence';

            return (
                parseInt(
                    this.abilityModifiers[
                        ability
                    ]
                ) || 0
            ) + this.proficiencyBonus;
        },


        rollBonus(raw) {
            return (
                this.baseRollBonus(
                    raw
                )
                -
                this.exhaustionRollPenalty
            );
        },

        signed(value) {
            const number =
                parseInt(value) || 0;

            return number >= 0
                ? `+${number}`
                : `${number}`;
        },

        rollExpression(raw) {
            const bonus =
                this.rollBonus(
                    raw
                );

            if (bonus > 0) {
                return `1d20+${bonus}`;
            }

            if (bonus < 0) {
                return `1d20${bonus}`;
            }

            return '1d20';
        },

        randomD20Value() {
            return (
                Math.floor(
                    Math.random() * 20
                ) + 1
            );
        },

        get rollDisplayDie() {
            if (this.rolling) {
                return (
                    this.rollingPreviewValue
                    ?? '—'
                );
            }

            return (
                this.lastRoll?.die
                ?? '—'
            );
        },

        get rollDisplayTotal() {
            if (
                this.rolling
                && this.lastRoll
            ) {
                return (
                    (
                        parseInt(
                            this.rollingPreviewValue
                        ) || 0
                    )
                    +
                    (
                        parseInt(
                            this.lastRoll?.modifier
                        ) || 0
                    )
                );
            }

            return (
                this.lastRoll?.total
                ?? '—'
            );
        },

        startRollingPreview() {
            this.stopRollingPreview();

            this.rollingPreviewValue =
                this.randomD20Value();

            this.rollingPreviewTimer =
                window.setInterval(
                    () => {
                        this.rollingPreviewValue =
                            this.randomD20Value();
                    },
                    70
                );
        },

        stopRollingPreview(finalValue = null) {
            if (this.rollingPreviewTimer) {
                window.clearInterval(
                    this.rollingPreviewTimer
                );
            }

            this.rollingPreviewTimer = null;

            if (finalValue !== null) {
                this.rollingPreviewValue =
                    finalValue;
            }
        },

        async wait(milliseconds) {
            await new Promise(
                resolve =>
                    window.setTimeout(
                        resolve,
                        milliseconds
                    )
            );
        },

        async roll(raw, mode = 'normal') {
            if (
                this.rolling
                || !raw
            ) {
                return;
            }

            const entry =
                this.normalizeEntry(
                    raw
                );

            const expression =
                this.rollExpression(
                    entry
                );

            const baseBonus =
                this.baseRollBonus(
                    entry
                );

            const exhaustionPenalty =
                this.exhaustionRollPenalty;

            const bonus =
                baseBonus
                -
                exhaustionPenalty;

            this.rolling = true;
            const sbStage = window.SpellboundDiceFX;
            const choice = window.SpellboundD20Gestures.choice(mode);
            const sbToken = sbStage?.start?.({label:entry.name, expression, kind:'check', advantageMode:choice,
                reroll:next => this.roll(entry, next)}) ?? null;

            /*
            | Abre o mesmo toast poligonal das Abilities imediatamente,
            | para a pessoa enxergar o d20 rolando antes do resultado.
            */
            this.lastRoll = {
                label:
                    entry.name,

                expression,

                sides:
                    20,

                baseModifier:
                    baseBonus,

                exhaustionPenalty,

                modifier:
                    bonus,

                die:
                    null,

                total:
                    null,

                formatted:
                    null,
            };

            this.rollToastOpen = !sbToken;

            if (this.rollToastTimer) {
                window.clearTimeout(
                    this.rollToastTimer
                );
            }

            if (!sbToken) this.startRollingPreview();

            const startedAt =
                Date.now();

            let total = null;
            let die = null;
            let formatted = null;
            let combined = null;

            if (choice !== 'normal') {
                combined = await window.SpellboundD20Gestures.rollTwo({
                    url:this.diceRollUrl, headers:this.headers(), expression, modifier:bonus, mode:choice, fallback:true,
                });
                die=combined.die; total=combined.total; formatted=combined.formatted;
            } else {
            try {
                const response =
                    await fetch(
                        this.diceRollUrl,
                        {
                            method:
                                'POST',

                            headers:
                                this.headers(),

                            body:
                                JSON.stringify({
                                    expression,
                                }),
                        }
                    );

                const data =
                    await response
                        .json()
                        .catch(
                            () => ({})
                        );

                if (!response.ok) {
                    throw new Error(
                        data?.message
                        ?? 'Não foi possível rolar.'
                    );
                }

                total =
                    parseInt(
                        data?.data?.total
                        ?? data?.data?.result
                        ?? data?.data?.value
                        ?? data?.data?.sum
                        ?? data?.total
                        ?? data?.result
                    );

                formatted =
                    data?.formatted
                    ?? null;

                if (Number.isNaN(total)) {
                    total = null;
                }

                if (total !== null) {
                    die =
                        total - bonus;
                }

                if (
                    die === null
                    || die < 1
                    || die > 20
                ) {
                    die =
                        this.randomD20Value();

                    total =
                        die + bonus;
                }

            } catch (error) {
                console.error(
                    'Erro ao rolar dado:',
                    error
                );

                die =
                    this.randomD20Value();

                total =
                    die + bonus;
            }
            }

            const elapsed =
                Date.now()
                -
                startedAt;

            const minimumAnimation =
                1350;

            if (
                elapsed
                <
                minimumAnimation
            ) {
                await this.wait(
                    minimumAnimation
                    -
                    elapsed
                );
            }

            this.stopRollingPreview(
                die
            );

            this.lastRoll = {
                label:
                    entry.name,

                expression,

                sides:
                    20,

                baseModifier:
                    baseBonus,

                exhaustionPenalty,

                modifier:
                    bonus,

                die,

                total,

                formatted,
            };

            if (sbToken) {
                await sbStage.finish(sbToken, {
                    label:entry.name, expression, total, modifier:bonus,
                    rolls:combined?.rolls ?? [die], natural:die, formatted, exhaustionPenalty,
                    advantageMode:choice, selectedIndex:combined?.selectedIndex ?? null,
                });
            }

            this.rolling = false;

            if (!sbToken) window.dispatchEvent(
                new CustomEvent(
                    'character-dice-rolled',
                    {
                        detail:
                            this.lastRoll,
                    }
                )
            );

            this.rollToastTimer =
                window.setTimeout(
                    () => {
                        this.rollToastOpen =
                            false;
                    },
                    5600
                );
        },
    }"

    @character-exhaustion-updated.window="
        syncExhaustion(
            $event.detail
        )
    "

    @keydown.escape.window="
        if (editorOpen) {
            closeEditor()
        }
    "

    class="training-v2 training-v3 training-v4 training-v5-theme-only"
>

    {{-- ================================================================
         RESUMO COMPACTO NA FICHA
    ================================================================= --}}
    <div class="training-v3-summary">
        <button
            type="button"
            @click="openEditor()"
            class="training-v3-summary-header"
            title="Configurar treinamentos e proficiências"
        >
            <span class="training-v3-summary-title">
                Treinamento & Proficiências
            </span>


        </button>


        {{-- ARMADURAS --}}
        <div class="training-v3-summary-section">
            <span class="training-v3-summary-label">
                Treinamento com Armadura
            </span>

            <div class="training-v3-armor">
                <span
                    class="training-v3-armor-item"
                    :class="{
                        'active':
                            has(
                                'armor_training',
                                'Armaduras Leves'
                            )
                    }"
                >
                    <span class="training-v3-diamond"></span>
                    Leve
                </span>

                <span
                    class="training-v3-armor-item"
                    :class="{
                        'active':
                            has(
                                'armor_training',
                                'Armaduras Médias'
                            )
                    }"
                >
                    <span class="training-v3-diamond"></span>
                    Média
                </span>

                <span
                    class="training-v3-armor-item"
                    :class="{
                        'active':
                            has(
                                'armor_training',
                                'Armaduras Pesadas'
                            )
                    }"
                >
                    <span class="training-v3-diamond"></span>
                    Pesada
                </span>

                <span
                    class="training-v3-armor-item"
                    :class="{
                        'active':
                            has(
                                'armor_training',
                                'Escudos'
                            )
                    }"
                >
                    <span class="training-v3-diamond"></span>
                    Escudos
                </span>
            </div>
        </div>


        {{-- ARMAS --}}
        <div class="training-v3-summary-section">
            <span class="training-v3-summary-label">
                Armas
            </span>

            <div
                class="training-v3-summary-value"
                :class="{
                    'training-v3-summary-empty':
                        count('weapon_training') === 0
                }"
                x-text="
                    count('weapon_training') === 0
                        ? '—'
                        : [...weaponOptions.filter(name => has('weapon_training', name)),
                           ...customWeapons.map(entry => entry.name)].join(', ')
                "
            ></div>
        </div>


        {{-- FERRAMENTAS --}}
        <div class="training-v3-summary-section">
            <span class="training-v3-summary-label">
                Ferramentas & Kits
            </span>

            <div
                x-show="toolEntries.length > 0"
                x-cloak
                class="training-v3-roll-summary"
            >
                <template
                    x-for="entry in toolEntries"
                    :key="'summary-tool-' + entry.id"
                >
                    <button
                        type="button"
                        @click="window.SpellboundD20Gestures.left($event, mode => roll(entry, mode))"
                        @dblclick.prevent="window.SpellboundD20Gestures.double($event, mode => roll(entry, mode))"
                        @contextmenu.prevent="window.SpellboundD20Gestures.right($event, mode => roll(entry, mode))"
                        class="training-v3-roll-summary-button"
                        :title="
                            'Rolar '
                            + entry.name
                            + ' ('
                            + rollExpression(entry)
                            + ')'
                        "
                    >
                        <span
                            class="training-v3-roll-summary-name"
                            x-text="entry.name"
                        ></span>

                        <strong
                            class="training-v3-roll-summary-bonus"
                            x-text="
                                '('
                                + signed(
                                    rollBonus(entry)
                                )
                                + ')'
                            "
                        ></strong>
                    </button>
                </template>
            </div>

            <div
                x-show="toolEntries.length === 0"
                x-cloak
                class="
                    training-v3-summary-value
                    training-v3-summary-empty
                "
            >
                —
            </div>
        </div>


        {{-- IDIOMAS --}}
        <div class="training-v3-summary-section">
            <span class="training-v3-summary-label">
                Idiomas
            </span>

            <div
                class="training-v3-summary-value"
                :class="{
                    'training-v3-summary-empty':
                        count('language') === 0
                }"
                x-text="
                    count('language') === 0
                        ? '—'
                        : entriesOf('language')
                            .map(
                                entry => entry.name
                            )
                            .join(', ')
                "
            ></div>
        </div>


        {{-- VEÍCULOS --}}
        <div
            x-show="vehicleEntries.length > 0"
            x-cloak
            class="training-v3-summary-section"
        >
            <span class="training-v3-summary-label">
                Veículos
            </span>

            <div class="training-v3-roll-summary">
                <template
                    x-for="entry in vehicleEntries"
                    :key="'summary-vehicle-' + entry.id"
                >
                    <button
                        type="button"
                        @click="window.SpellboundD20Gestures.left($event, mode => roll(entry, mode))"
                        @dblclick.prevent="window.SpellboundD20Gestures.double($event, mode => roll(entry, mode))"
                        @contextmenu.prevent="window.SpellboundD20Gestures.right($event, mode => roll(entry, mode))"
                        class="training-v3-roll-summary-button"
                    >
                        <span
                            class="training-v3-roll-summary-name"
                            x-text="entry.name"
                        ></span>

                        <strong
                            class="training-v3-roll-summary-bonus"
                            x-text="
                                '('
                                + signed(
                                    rollBonus(entry)
                                )
                                + ')'
                            "
                        ></strong>
                    </button>
                </template>
            </div>
        </div>
    </div>


    {{-- ================================================================
         MODAL DE CONFIGURAÇÃO
    ================================================================= --}}
    <template x-teleport="body">
        <div
            x-show="editorOpen"
            x-cloak

            data-theme="{{ $trainingTheme }}"

            class="
                character-sheet-theme
                training-v5-theme-modal-layer

                fixed
                inset-0
                z-[245]

                flex
                items-center
                justify-center

                p-4
            "
        >
            <div
                class="training-v3-backdrop"
                @click="closeEditor()"
            ></div>

            <article
                class="training-v3-modal"
                @click.stop
            >
                <header class="training-v3-modal-header">
                    <div>
                        <span class="training-v3-modal-kicker">
                            Ficha do personagem
                        </span>

                        <h3 class="training-v3-modal-title">
                            Treinamento & Proficiências
                        </h3>
                    </div>

                    <button
                        type="button"
                        @click="closeEditor()"
                        class="training-v3-modal-close"
                        title="Fechar"
                    >
                        ×
                    </button>
                </header>


                <div class="training-v3-modal-body">
                    {{-- ARMADURAS --}}
                    <section class="training-v3-editor-section">
                        <button type="button" class="training-v3-editor-title training-v339-drawer-toggle"
                            x-on:click="editorDrawers.armor = !editorDrawers.armor"
                            x-bind:aria-expanded="String(editorDrawers.armor)"
                            x-bind:class="{ 'is-open': editorDrawers.armor }">
                            <span>Treinamento com Armadura</span>
                            <span class="training-v339-drawer-meta">
                                <span x-text="count('armor_training')"></span>
                                <svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m4 6 4 4 4-4"/></svg>
                            </span>
                        </button>
                        <div class="training-v3-editor-content" x-show="editorDrawers.armor" x-cloak x-transition.opacity.duration.150ms>
                            <div class="training-v2-options">
                                <template
                                    x-for="option in armorOptions"
                                    :key="'armor-modal-' + option"
                                >
                                    <button
                                        type="button"
                                        @click="
                                            toggle(
                                                'armor_training',
                                                option
                                            )
                                        "
                                        class="training-v2-option"
                                        :class="{
                                            'active':
                                                has(
                                                    'armor_training',
                                                    option
                                                )
                                        }"
                                    >
                                        <span class="training-v2-check">
                                            ✓
                                        </span>

                                        <span x-text="option"></span>
                                    </button>
                                </template>
                            </div>
                        </div>
                    </section>


                    {{-- ARMAS --}}
                    <section class="training-v3-editor-section">
                        <button type="button" class="training-v3-editor-title training-v339-drawer-toggle"
                            x-on:click="editorDrawers.weapons = !editorDrawers.weapons"
                            x-bind:aria-expanded="String(editorDrawers.weapons)"
                            x-bind:class="{ 'is-open': editorDrawers.weapons }">
                            <span>Armas</span>
                            <span class="training-v339-drawer-meta">
                                <span x-text="count('weapon_training')"></span>
                                <svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m4 6 4 4 4-4"/></svg>
                            </span>
                        </button>
                        <div class="training-v3-editor-content" x-show="editorDrawers.weapons" x-cloak x-transition.opacity.duration.150ms>
                            <div class="training-v2-options">
                                <template
                                    x-for="option in weaponOptions"
                                    :key="'weapon-modal-' + option"
                                >
                                    <button
                                        type="button"
                                        x-on:click="toggleWeapon(option)"
                                        x-bind:disabled="weaponGroupBusy || !!savingKey"
                                        class="training-v2-option"
                                        :class="{
                                            'active':
                                                has(
                                                    'weapon_training',
                                                    option
                                                )
                                        }"
                                    >
                                        <span class="training-v2-check">
                                            ✓
                                        </span>

                                        <span x-text="option"></span>
                                    </button>
                                </template>
                            </div>

                            <div class="training-v2-custom">
                                <input
                                    type="text"
                                    x-model="customWeapon"
                                    @keydown.enter.prevent="
                                        addCustom(
                                            'weapon_training',
                                            'customWeapon'
                                        )
                                    "
                                    class="training-v2-input"
                                    placeholder="Arma específica, ex.: Rapieira"
                                >

                                <button
                                    type="button"
                                    @click="
                                        addCustom(
                                            'weapon_training',
                                            'customWeapon'
                                        )
                                    "
                                    class="training-v2-add"
                                >
                                    Adicionar
                                </button>
                            </div>

                            <div
                                x-show="customWeapons.length > 0"
                                x-cloak
                                class="training-v2-tags"
                            >
                                <template
                                    x-for="entry in customWeapons"
                                    :key="'weapon-tag-modal-' + entry.id"
                                >
                                    <span class="training-v2-tag">
                                        <span x-text="entry.name"></span>

                                        <button
                                            type="button"
                                            @click="deleteEntry(entry)"
                                        >
                                            ×
                                        </button>
                                    </span>
                                </template>
                            </div>
                        </div>
                    </section>


                    {{-- FERRAMENTAS --}}
                    <section class="training-v3-editor-section">
                        <button type="button" class="training-v3-editor-title training-v339-drawer-toggle"
                            x-on:click="editorDrawers.tools = !editorDrawers.tools"
                            x-bind:aria-expanded="String(editorDrawers.tools)"
                            x-bind:class="{ 'is-open': editorDrawers.tools }">
                            <span>Ferramentas & Kits</span>
                            <span class="training-v339-drawer-meta">
                                <span x-text="count('tool_proficiency')"></span>
                                <svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m4 6 4 4 4-4"/></svg>
                            </span>
                        </button>
                        <div class="training-v3-editor-content" x-show="editorDrawers.tools" x-cloak x-transition.opacity.duration.150ms>
                            <div class="training-v2-options">
                                <template
                                    x-for="option in toolOptions"
                                    :key="'tool-modal-' + option.name"
                                >
                                    <button
                                        type="button"
                                        @click="
                                            toggle(
                                                'tool_proficiency',
                                                option.name,
                                                option.ability
                                            )
                                        "
                                        class="training-v2-option"
                                        :class="{
                                            'active':
                                                has(
                                                    'tool_proficiency',
                                                    option.name
                                                )
                                        }"
                                    >
                                        <span class="training-v2-check">
                                            ✓
                                        </span>

                                        <span x-text="option.name"></span>
                                    </button>
                                </template>
                            </div>

                            <div class="training-v2-custom">
                                <input
                                    type="text"
                                    x-model="customTool"
                                    @keydown.enter.prevent="
                                        addCustom(
                                            'tool_proficiency',
                                            'customTool',
                                            'intelligence'
                                        )
                                    "
                                    class="training-v2-input"
                                    placeholder="Outra ferramenta ou kit"
                                >

                                <button
                                    type="button"
                                    @click="
                                        addCustom(
                                            'tool_proficiency',
                                            'customTool',
                                            'intelligence'
                                        )
                                    "
                                    class="training-v2-add"
                                >
                                    Adicionar
                                </button>
                            </div>

                            <div
                                x-show="toolEntries.length > 0"
                                x-cloak
                                class="training-v2-roll-list"
                            >
                                <template
                                    x-for="entry in toolEntries"
                                    :key="'tool-modal-row-' + entry.id"
                                >
                                    <div class="training-v2-roll-row">
                                        <span
                                            class="training-v2-roll-name"
                                            x-text="entry.name"
                                        ></span>

                                        <select
                                            :value="
                                                entry.data?.roll_ability
                                                ?? 'intelligence'
                                            "
                                            @change="
                                                updateRollAbility(
                                                    entry,
                                                    $event.target.value
                                                )
                                            "
                                            class="training-v2-ability"
                                        >
                                            <template
                                                x-for="
                                                    (
                                                        definition,
                                                        abilityKey
                                                    ) in abilityDefinitions
                                                "
                                                :key="'tool-modal-ability-' + abilityKey"
                                            >
                                                <option
                                                    :value="abilityKey"
                                                    x-text="definition.short"
                                                ></option>
                                            </template>
                                        </select>

                                        <button
                                            type="button"
                                            @click="window.SpellboundD20Gestures.left($event, mode => roll(entry, mode))"
                        @dblclick.prevent="window.SpellboundD20Gestures.double($event, mode => roll(entry, mode))"
                        @contextmenu.prevent="window.SpellboundD20Gestures.right($event, mode => roll(entry, mode))"
                                            class="training-v2-roll"
                                        >
                                            <span
                                                x-text="rollExpression(entry)"
                                            ></span>
                                        </button>

                                        <button
                                            type="button"
                                            @click="deleteEntry(entry)"
                                            class="training-v2-remove"
                                        >
                                            ×
                                        </button>
                                    </div>
                                </template>
                            </div>
                        </div>
                    </section>


                    {{-- IDIOMAS --}}
                    <section class="training-v3-editor-section">
                        <button type="button" class="training-v3-editor-title training-v339-drawer-toggle"
                            x-on:click="editorDrawers.languages = !editorDrawers.languages"
                            x-bind:aria-expanded="String(editorDrawers.languages)"
                            x-bind:class="{ 'is-open': editorDrawers.languages }">
                            <span>Idiomas</span>
                            <span class="training-v339-drawer-meta">
                                <span x-text="count('language')"></span>
                                <svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m4 6 4 4 4-4"/></svg>
                            </span>
                        </button>
                        <div class="training-v3-editor-content" x-show="editorDrawers.languages" x-cloak x-transition.opacity.duration.150ms>
                            <div class="training-v2-options">
                                <template
                                    x-for="option in languageOptions"
                                    :key="'language-modal-' + option"
                                >
                                    <button
                                        type="button"
                                        @click="
                                            toggle(
                                                'language',
                                                option
                                            )
                                        "
                                        class="training-v2-option"
                                        :class="{
                                            'active':
                                                has(
                                                    'language',
                                                    option
                                                )
                                        }"
                                    >
                                        <span class="training-v2-check">
                                            ✓
                                        </span>

                                        <span x-text="option"></span>
                                    </button>
                                </template>
                            </div>

                            <div class="training-v2-custom">
                                <input
                                    type="text"
                                    x-model="customLanguage"
                                    @keydown.enter.prevent="
                                        addCustom(
                                            'language',
                                            'customLanguage'
                                        )
                                    "
                                    class="training-v2-input"
                                    placeholder="Outro idioma"
                                >

                                <button
                                    type="button"
                                    @click="
                                        addCustom(
                                            'language',
                                            'customLanguage'
                                        )
                                    "
                                    class="training-v2-add"
                                >
                                    Adicionar
                                </button>
                            </div>

                            <div
                                x-show="customLanguages.length > 0"
                                x-cloak
                                class="training-v2-tags"
                            >
                                <template
                                    x-for="entry in customLanguages"
                                    :key="'language-tag-modal-' + entry.id"
                                >
                                    <span class="training-v2-tag">
                                        <span x-text="entry.name"></span>

                                        <button
                                            type="button"
                                            @click="deleteEntry(entry)"
                                        >
                                            ×
                                        </button>
                                    </span>
                                </template>
                            </div>
                        </div>
                    </section>


                    {{-- VEÍCULOS --}}
                    <section class="training-v3-editor-section">
                        <button type="button" class="training-v3-editor-title training-v339-drawer-toggle"
                            x-on:click="editorDrawers.vehicles = !editorDrawers.vehicles"
                            x-bind:aria-expanded="String(editorDrawers.vehicles)"
                            x-bind:class="{ 'is-open': editorDrawers.vehicles }">
                            <span>Veículos · Opcional</span>
                            <span class="training-v339-drawer-meta">
                                <span x-text="count('vehicle_proficiency')"></span>
                                <svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m4 6 4 4 4-4"/></svg>
                            </span>
                        </button>
                        <div class="training-v3-editor-content" x-show="editorDrawers.vehicles" x-cloak x-transition.opacity.duration.150ms>
                            <div class="training-v2-options">
                                <template
                                    x-for="option in vehicleOptions"
                                    :key="'vehicle-modal-' + option.name"
                                >
                                    <button
                                        type="button"
                                        @click="
                                            toggle(
                                                'vehicle_proficiency',
                                                option.name,
                                                option.ability
                                            )
                                        "
                                        class="training-v2-option"
                                        :class="{
                                            'active':
                                                has(
                                                    'vehicle_proficiency',
                                                    option.name
                                                )
                                        }"
                                    >
                                        <span class="training-v2-check">
                                            ✓
                                        </span>

                                        <span x-text="option.name"></span>
                                    </button>
                                </template>
                            </div>

                            <div class="training-v2-custom">
                                <input
                                    type="text"
                                    x-model="customVehicle"
                                    @keydown.enter.prevent="
                                        addCustom(
                                            'vehicle_proficiency',
                                            'customVehicle',
                                            'wisdom'
                                        )
                                    "
                                    class="training-v2-input"
                                    placeholder="Veículo específico"
                                >

                                <button
                                    type="button"
                                    @click="
                                        addCustom(
                                            'vehicle_proficiency',
                                            'customVehicle',
                                            'wisdom'
                                        )
                                    "
                                    class="training-v2-add"
                                >
                                    Adicionar
                                </button>
                            </div>

                            <div
                                x-show="vehicleEntries.length > 0"
                                x-cloak
                                class="training-v2-roll-list"
                            >
                                <template
                                    x-for="entry in vehicleEntries"
                                    :key="'vehicle-modal-row-' + entry.id"
                                >
                                    <div class="training-v2-roll-row">
                                        <span
                                            class="training-v2-roll-name"
                                            x-text="entry.name"
                                        ></span>

                                        <select
                                            :value="
                                                entry.data?.roll_ability
                                                ?? 'wisdom'
                                            "
                                            @change="
                                                updateRollAbility(
                                                    entry,
                                                    $event.target.value
                                                )
                                            "
                                            class="training-v2-ability"
                                        >
                                            <template
                                                x-for="
                                                    (
                                                        definition,
                                                        abilityKey
                                                    ) in abilityDefinitions
                                                "
                                                :key="'vehicle-modal-ability-' + abilityKey"
                                            >
                                                <option
                                                    :value="abilityKey"
                                                    x-text="definition.short"
                                                ></option>
                                            </template>
                                        </select>

                                        <button
                                            type="button"
                                            @click="window.SpellboundD20Gestures.left($event, mode => roll(entry, mode))"
                        @dblclick.prevent="window.SpellboundD20Gestures.double($event, mode => roll(entry, mode))"
                        @contextmenu.prevent="window.SpellboundD20Gestures.right($event, mode => roll(entry, mode))"
                                            class="training-v2-roll"
                                        >
                                            <span
                                                x-text="rollExpression(entry)"
                                            ></span>
                                        </button>

                                        <button
                                            type="button"
                                            @click="deleteEntry(entry)"
                                            class="training-v2-remove"
                                        >
                                            ×
                                        </button>
                                    </div>
                                </template>
                            </div>
                        </div>
                    </section>
                </div>


                <footer class="training-v3-modal-footer">
                    <button
                        type="button"
                        @click="closeEditor()"
                        class="training-v3-done"
                    >
                        Concluir
                    </button>
                </footer>
            </article>
        </div>
    </template>


    {{-- ============================================================
         RESULTADO DA ROLAGEM — D20 POLIGONAL
         Mesmo padrão visual das Abilities.
    ============================================================= --}}
    <template x-teleport="body">
        <div
            x-show="rollToastOpen && lastRoll"
            x-cloak
            x-transition

            data-theme="{{ $trainingTheme }}"

            class="
                character-sheet-theme
                training-v5-theme-toast
                character-roll-toast
                fixed
                bottom-5
                left-1/2
                z-[190]
                w-[min(94vw,390px)]
                -translate-x-1/2
                overflow-hidden
                rounded-xl
                border
                border-[#cdbb9f]
                bg-[#faf8f2]
            "
        >
            <div
                class="
                    flex
                    items-center
                    gap-3
                    px-4
                    pb-3
                    pt-3.5
                "
            >
                {{-- D20 oficial do Spellbound --}}
                <div
                    class="
                        flex
                        h-[74px]
                        w-[74px]
                        shrink-0
                        items-center
                        justify-center
                    "
                >
                    <x-dice.polyhedral
                        :sides="20"
                        :size="70"
                    >
                        <span
                            class="tabular-nums"
                            x-text="rollDisplayDie"
                        ></span>
                    </x-dice.polyhedral>
                </div>

                <div class="min-w-0 flex-1">
                    <div
                        class="
                            flex
                            items-start
                            justify-between
                            gap-2
                        "
                    >
                        <div class="min-w-0">
                            <p
                                class="
                                    truncate
                                    text-[11px]
                                    font-black
                                    text-[#53150f]
                                "
                                x-text="lastRoll?.label ?? ''"
                            ></p>

                            <p
                                class="
                                    mt-0.5
                                    text-[9px]
                                    font-bold
                                    text-[#8c6239]
                                "
                            >
                                <span
                                    x-show="rolling"
                                >
                                    Rolando d20...
                                </span>

                                <span
                                    x-show="!rolling"
                                    x-cloak
                                >
                                    <span
                                        x-text="lastRoll?.die ?? '—'"
                                    ></span>
                                    <span> no d20</span>
                                </span>

                                <span
                                    x-show="lastRoll?.baseModifier !== 0"
                                >
                                    ·
                                    <span
                                        x-text="
                                            signed(
                                                lastRoll?.baseModifier
                                                ?? 0
                                            )
                                        "
                                    ></span>
                                    modificador
                                </span>

                                <span
                                    x-show="
                                        (lastRoll?.exhaustionPenalty ?? 0) > 0
                                    "
                                    x-cloak
                                >
                                    ·
                                    <span
                                        class="
                                            font-black
                                            text-[#8b1e16]
                                        "
                                        x-text="
                                            '-'
                                            +
                                            (
                                                lastRoll?.exhaustionPenalty
                                                ?? 0
                                            )
                                        "
                                    ></span>
                                    exaustão
                                </span>
                            </p>
                        </div>

                        <button
                            type="button"
                            @click="rollToastOpen = false"
                            class="
                                flex
                                h-7
                                w-7
                                shrink-0
                                items-center
                                justify-center
                                rounded-md
                                text-[#8c6239]
                                transition
                                hover:bg-[#efe9dc]
                            "
                            title="Fechar"
                        >
                            ×
                        </button>
                    </div>

                    <div
                        class="
                            mt-2
                            flex
                            items-baseline
                            gap-2
                        "
                    >
                        <span
                            class="
                                text-[7px]
                                font-black
                                uppercase
                                tracking-[0.11em]
                                text-[#9a806d]
                            "
                        >
                            Total
                        </span>

                        <strong
                            class="
                                font-serif
                                text-[25px]
                                font-black
                                leading-none
                                text-[#53150f]
                            "
                            x-text="rollDisplayTotal"
                        ></strong>
                    </div>
                </div>
            </div>
        </div>
    </template>

</section>