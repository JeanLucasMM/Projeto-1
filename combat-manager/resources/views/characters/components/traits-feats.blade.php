@php

    /*

    |--------------------------------------------------------------------------

    | TRAÇOS DE ESPÉCIE + TALENTOS

    |--------------------------------------------------------------------------

    |

    | Reutiliza character_features:

    |

    | species_trait = Traço de Espécie

    | feat          = Talento

    |

    | Não há rastreador nesta interface.

    | A leitura rápida mostra nome, nível, fonte e resumo.

    | O conteúdo completo fica no modal.

    |

    */

    $traitsFeatsPayload = $character->features

        ->filter(function ($feature) {

            return in_array(

                $feature->type,

                [

                    'species_trait',

                    'feat',

                ],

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
                'uses_max' => $feature->uses_max,
                'uses_current' => $feature->uses_current,
                'recovery' => $feature->recovery,

                'data' => is_array($feature->data)

                    ? $feature->data

                    : [],

            ];

        })

        ->values();

    $speciesName = trim(

        (string) (

            $character->species

            ?? ''

        )

    );

@endphp

@once
    @push('styles')
        <style>
            /*
            |--------------------------------------------------------------------------
            | TRAÇOS DE ESPÉCIE + TALENTOS — V6
            |--------------------------------------------------------------------------
            |
            | Estrutura visual alinhada aos módulos de Ataques e Habilidades:
            | título de módulo, tabela única, duas colunas e faixas temáticas.
            | Nenhuma cor de tema é fixa; tudo deriva dos tokens --theme-*.
            |
            */

            .character-traits-feats-v6 {
                width: 100%;
                min-width: 0;
                color: var(--theme-text, #432c21);
            }

            .character-traits-feats-v6-head {
                display: flex;
                min-height: 34px;
                align-items: center;
                justify-content: space-between;
                gap: 12px;
                margin-bottom: 2px;
                padding: 0 10px 5px;
                border-bottom: 1px solid var(--theme-divider-strong, var(--theme-border-strong));
            }

            .character-traits-feats-v6-title {
                margin: 0;
                font-family: Georgia, 'Times New Roman', serif;
                font-size: 18px;
                font-weight: 900;
                line-height: 1.1;
                color: var(--theme-title, #53150f);
            }

            .character-traits-feats-v6-hint {
                font-size: 8px;
                font-weight: 800;
                letter-spacing: .06em;
                color: var(--theme-muted, #674936);
            }

            .character-traits-feats-v6-table {
                overflow: hidden;
                border: 1px solid var(--theme-border, rgba(176,140,98,.34));
                border-radius: 9px;
                background: var(--theme-card-background, var(--theme-paper-strong));
                box-shadow: var(--theme-module-shadow, 0 3px 10px rgba(83,21,15,.04));
            }

            .character-traits-feats-v6-columns {
                display: grid;
                grid-template-columns: repeat(2, minmax(0, 1fr));
                align-items: stretch;
            }

            .character-traits-feats-v6-column {
                min-width: 0;
                background: transparent;
            }

            .character-traits-feats-v6-column + .character-traits-feats-v6-column {
                border-left: 1px solid var(--theme-border-strong, rgba(160,119,77,.36));
            }

            .character-traits-feats-v6-column-head {
                display: flex;
                width: 100%;
                min-height: 30px;
                align-items: center;
                justify-content: space-between;
                gap: 8px;
                border: 0;
                border-bottom: 1px solid var(--theme-border-strong, rgba(160,119,77,.36));
                background: var(--theme-band-background, var(--theme-band));
                padding: 0 10px;
                text-align: left;
                color: var(--theme-title, #53150f);
                cursor: default;
            }

            .character-traits-feats-v6-column-label {
                overflow: hidden;
                text-overflow: ellipsis;
                white-space: nowrap;
                font-size: 8px;
                font-weight: 900;
                letter-spacing: .14em;
                text-transform: uppercase;
            }

            .character-traits-feats-v6-list {
                min-width: 0;
                background: transparent;
            }

            .character-sheet-theme[data-theme] .character-traits-feats-v6 .character-mini-feature-row {
                display: block;
                width: 100%;
                min-width: 0;
                border: 0;
                border-bottom: 1px solid var(--theme-border-soft, rgba(169,128,83,.28));
                border-radius: 0 !important;
                background: var(--theme-card-background, var(--theme-paper-strong)) !important;
                padding: 9px 10px 10px !important;
                text-align: left;
                color: var(--theme-text, #432c21);
                cursor: pointer;
                box-shadow: none !important;
                transition: background .14s ease, box-shadow .14s ease;
            }

            .character-sheet-theme[data-theme] .character-traits-feats-v6 .character-mini-feature-row:nth-child(even) {
                background: var(--theme-card-alt-background, var(--theme-paper-alt)) !important;
            }

            .character-sheet-theme[data-theme] .character-traits-feats-v6 .character-mini-feature-row:last-child {
                border-bottom: 0;
            }

            .character-sheet-theme[data-theme] .character-traits-feats-v6 .character-mini-feature-row:hover,
            .character-sheet-theme[data-theme] .character-traits-feats-v6 .character-mini-feature-row:focus-visible {
                background: var(--theme-card-hover, var(--theme-hover)) !important;
                box-shadow: inset 3px 0 0 var(--theme-accent) !important;
                outline: none;
            }

            .character-sheet-theme[data-theme] .character-traits-feats-v6 .character-mini-feature-row-top {
                display: flex;
                min-width: 0;
                align-items: flex-start;
                justify-content: space-between;
                gap: 8px;
            }

            .character-sheet-theme[data-theme] .character-traits-feats-v6 .character-mini-feature-name {
                min-width: 0;
                flex: 1;
                overflow: hidden;
                font-family: Georgia, 'Times New Roman', serif;
                font-size: 14.5px;
                font-weight: 900;
                line-height: 1.2;
                color: var(--theme-text-strong, var(--theme-title)) !important;
                text-overflow: ellipsis;
                white-space: nowrap;
            }

            .character-sheet-theme[data-theme] .character-traits-feats-v6 .character-mini-feature-level {
                display: inline-flex;
                min-height: 22px;
                flex: 0 0 auto;
                align-items: center;
                justify-content: center;
                border: 1px solid var(--theme-border, rgba(176,140,98,.34)) !important;
                border-radius: 999px !important;
                background: var(--theme-paper-strong, #fffdf8) !important;
                padding: 0 7px;
                font-size: 8px;
                font-weight: 900;
                letter-spacing: .035em;
                color: var(--theme-label, #704326) !important;
                box-shadow: inset 0 1px 0 color-mix(in srgb, var(--theme-paper-strong) 74%, transparent) !important;
            }

            .character-sheet-theme[data-theme] .character-traits-feats-v6 .character-mini-feature-meta {
                display: flex;
                flex-wrap: wrap;
                gap: 3px 7px;
                margin-top: 3px;
                font-size: 9px;
                font-weight: 700;
                line-height: 1.25;
                color: var(--theme-text-secondary, var(--theme-muted)) !important;
            }

            .character-sheet-theme[data-theme] .character-traits-feats-v6 .character-mini-feature-quick {
                display: -webkit-box;
                margin-top: 6px;
                overflow: hidden;
                -webkit-box-orient: vertical;
                -webkit-line-clamp: 2;
                border-left: 2px solid var(--theme-accent) !important;
                border-radius: 0 !important;
                background: var(--theme-inset-background, var(--theme-band-soft)) !important;
                padding: 5px 8px;
                font-size: 10.5px;
                line-height: 1.38;
                color: var(--theme-text-primary, var(--theme-text)) !important;
                box-shadow: none !important;
            }

            .character-traits-feats-v6-empty {
                display: flex;
                min-height: 74px;
                align-items: center;
                justify-content: center;
                padding: 14px 12px;
                text-align: center;
                font-size: 10px;
                line-height: 1.4;
                color: var(--theme-muted, #674936);
                background: var(--theme-card-background, var(--theme-paper-strong));
            }

            /*
            |--------------------------------------------------------------------------
            | MODAL DE LEITURA / EDITOR
            |--------------------------------------------------------------------------
            */

            .character-simple-feature-overlay {
                isolation: isolate;
            }

            .character-simple-feature-backdrop {
                position: absolute;
                inset: 0;
                background: rgba(0, 0, 0, .68);
                -webkit-backdrop-filter: blur(8px) saturate(.78);
                backdrop-filter: blur(8px) saturate(.78);
            }

            .character-simple-feature-modal {
                position: relative;
                z-index: 1;
                display: flex;
                width: min(680px, calc(100vw - 28px));
                max-height: min(90vh, 780px);
                flex-direction: column;
                overflow: hidden;
                border: 1px solid var(--theme-border-strong, #b99b78);
                border-radius: 14px;
                background: var(--theme-paper, #fbf8f1);
                color: var(--theme-text-primary, #432c21);
                box-shadow:
                    0 28px 80px rgba(0,0,0,.34),
                    0 6px 18px color-mix(in srgb, var(--theme-accent-deep, #53150f) 14%, transparent),
                    inset 0 1px 0 rgba(255,255,255,.62);
            }

            .character-simple-feature-modal--editor {
                width: min(700px, calc(100vw - 28px));
            }

            .character-simple-feature-modal-header {
                position: relative;
                display: flex;
                min-height: 68px;
                align-items: center;
                justify-content: space-between;
                gap: 14px;
                border-bottom: 1px solid var(--theme-border-strong, #b99b78);
                background: var(--theme-band-background, #eadbc8);
                padding: 13px 16px 12px 18px;
            }

            .character-simple-feature-modal-header::after {
                content: '';
                position: absolute;
                right: 18px;
                bottom: 0;
                left: 18px;
                height: 1px;
                background: linear-gradient(
                    90deg,
                    transparent,
                    color-mix(in srgb, var(--theme-accent, #93623d) 32%, transparent),
                    transparent
                );
                pointer-events: none;
            }

            .character-simple-feature-kicker {
                display: block;
                margin-bottom: 4px;
                font-size: 7.5px;
                font-weight: 900;
                letter-spacing: .15em;
                text-transform: uppercase;
                color: var(--theme-label, #704326);
            }

            .character-simple-feature-modal-title {
                margin: 0;
                font-family: Georgia, 'Times New Roman', serif;
                font-size: 22px;
                font-weight: 900;
                line-height: 1.05;
                color: var(--theme-title, #53150f);
            }

            .character-simple-feature-close {
                display: flex;
                width: 30px;
                height: 30px;
                flex: 0 0 30px;
                align-items: center;
                justify-content: center;
                border: 1px solid transparent;
                border-radius: 8px;
                background: transparent;
                font-size: 18px;
                line-height: 1;
                color: var(--theme-label, #704326);
                cursor: pointer;
                transition:
                    border-color .14s ease,
                    background .14s ease,
                    color .14s ease;
            }

            .character-simple-feature-close:hover,
            .character-simple-feature-close:focus-visible {
                border-color: var(--theme-border, #cdbb9f);
                background: color-mix(in srgb, var(--theme-paper-strong, #fffdf8) 78%, transparent);
                color: var(--theme-title, #53150f);
                outline: none;
            }

            .character-simple-feature-body {
                min-height: 0;
                overflow-y: auto;
                background: var(--theme-paper, #fbf8f1);
                padding: 18px;
                scrollbar-width: thin;
                scrollbar-color: var(--theme-border-strong, #b99b78) transparent;
            }

            .character-simple-feature-modal--editor
            .character-simple-feature-body {
                background:
                    radial-gradient(
                        circle at 88% 0%,
                        color-mix(in srgb, var(--theme-accent, #93623d) 4%, transparent),
                        transparent 34%
                    ),
                    var(--theme-paper, #fbf8f1);
            }

            .character-simple-feature-pills {
                display: flex;
                flex-wrap: wrap;
                gap: 6px;
                margin-bottom: 14px;
            }

            .character-simple-feature-pill {
                display: inline-flex;
                min-height: 25px;
                align-items: center;
                border: 1px solid var(--theme-border, #cdbb9f);
                border-radius: 999px;
                background: var(--theme-accent-softer, #f8f0e7);
                padding: 0 8px;
                font-size: 9.5px;
                font-weight: 800;
                color: var(--theme-label, #704326);
            }

            .character-simple-feature-detail-quick {
                margin-bottom: 14px;
                border-left: 3px solid var(--theme-accent, #93623d);
                background: var(--theme-inset-background, #eadbc8);
                padding: 9px 11px;
                font-family: Georgia, 'Times New Roman', serif;
                font-size: 13px;
                font-weight: 900;
                line-height: 1.45;
                color: var(--theme-text-strong, #53150f);
            }

            .character-simple-feature-description {
                white-space: pre-line;
                font-size: 13.5px;
                line-height: 1.66;
                color: var(--theme-text-primary, #432c21);
            }

            .character-simple-feature-description-empty {
                color: var(--theme-muted, #674936);
            }

            .character-simple-feature-modal-footer {
                display: flex;
                min-height: 56px;
                align-items: center;
                justify-content: flex-end;
                gap: 8px;
                border-top: 1px solid var(--theme-border-strong, #b99b78);
                background: var(--theme-paper-alt, #f7f0e6);
                padding: 10px 16px;
            }

            .character-simple-feature-editor-grid {
                display: grid;
                grid-template-columns: minmax(0, 1fr);
                gap: 12px;
            }

            @media (min-width: 620px) {
                .character-simple-feature-editor-grid.two {
                    grid-template-columns: minmax(0, 1fr) 132px;
                }
            }

            .character-simple-feature-field {
                display: block;
                min-width: 0;
            }

            .character-simple-feature-label {
                display: flex;
                min-height: 16px;
                align-items: center;
                margin-bottom: 5px;
                font-size: 8px;
                font-weight: 900;
                letter-spacing: .075em;
                text-transform: uppercase;
                color: var(--theme-label, #704326);
            }

            .character-simple-feature-input,
            .character-simple-feature-textarea {
                display: block;
                width: 100%;
                border: 1px solid var(--theme-input-border, #cdbb9f) !important;
                border-radius: 8px;
                background: var(--theme-input-bg, #fffdf8) !important;
                color: var(--theme-input-text, #2f211b) !important;
                outline: none;
                box-shadow:
                    inset 0 1px 0 color-mix(in srgb, var(--theme-paper-strong, #fffdf8) 78%, transparent),
                    0 1px 2px color-mix(in srgb, var(--theme-accent-deep, #53150f) 4%, transparent);
                transition:
                    border-color .14s ease,
                    box-shadow .14s ease,
                    background .14s ease;
            }

            .character-simple-feature-input:hover,
            .character-simple-feature-textarea:hover {
                border-color: var(--theme-border-strong, #b99b78) !important;
            }

            .character-simple-feature-input::placeholder,
            .character-simple-feature-textarea::placeholder {
                color: var(--theme-input-placeholder, #8c7464) !important;
                opacity: .88;
            }

            .character-simple-feature-input {
                min-height: 38px;
                padding: 0 10px;
                font-size: 12px;
                line-height: 38px;
            }

            .character-simple-feature-textarea {
                min-height: 82px;
                resize: vertical;
                padding: 9px 10px;
                font-size: 12px;
                line-height: 1.5;
            }

            .character-simple-feature-textarea.large {
                min-height: 122px;
            }

            .character-simple-feature-input:focus,
            .character-simple-feature-textarea:focus {
                border-color: var(--theme-input-focus, var(--theme-accent, #93623d)) !important;
                background: var(--theme-paper-strong, #fffdf8) !important;
                box-shadow:
                    0 0 0 2px color-mix(in srgb, var(--theme-input-focus, #93623d) 13%, transparent),
                    inset 0 1px 0 color-mix(in srgb, var(--theme-paper-strong, #fffdf8) 86%, transparent);
            }

            .character-simple-feature-field + .character-simple-feature-field,
            .character-simple-feature-editor-grid + .character-simple-feature-field,
            .character-simple-feature-field + .character-simple-feature-editor-grid {
                margin-top: 13px;
            }

            .character-simple-feature-secondary,
            .character-simple-feature-danger,
            .character-simple-feature-primary {
                display: inline-flex;
                min-height: 34px;
                align-items: center;
                justify-content: center;
                border-radius: 7px;
                padding: 0 12px;
                font-size: 9px;
                font-weight: 900;
                letter-spacing: .045em;
                text-transform: uppercase;
                cursor: pointer;
                transition:
                    transform .12s ease,
                    background .14s ease,
                    color .14s ease,
                    border-color .14s ease,
                    opacity .14s ease;
            }

            .character-simple-feature-secondary {
                border: 1px solid var(--theme-border-strong, #b99b78);
                background: var(--theme-paper-strong, #fffdf8);
                color: var(--theme-label, #704326);
            }

            .character-simple-feature-secondary:hover:not(:disabled) {
                background: var(--theme-button-soft-bg, var(--theme-band, #eadbc8));
                color: var(--theme-button-soft-text, var(--theme-title, #53150f));
            }

            .character-simple-feature-danger {
                margin-right: auto;
                border: 1px solid rgba(153,27,27,.18);
                background: color-mix(in srgb, #fff1f2 70%, var(--theme-paper, #fbf8f1) 30%);
                color: #991b1b;
            }

            .character-simple-feature-danger:hover:not(:disabled) {
                border-color: rgba(153,27,27,.30);
                background: color-mix(in srgb, #fee2e2 74%, var(--theme-paper, #fbf8f1) 26%);
            }

            .character-simple-feature-primary {
                border: 1px solid color-mix(in srgb, var(--theme-button-background, #6b1d14) 78%, black 22%);
                background: var(--theme-button-background, #6b1d14);
                color: var(--theme-button-text, #fffaf2);
                box-shadow: 0 2px 5px color-mix(in srgb, var(--theme-accent-deep, #53150f) 16%, transparent);
            }

            .character-simple-feature-primary:hover:not(:disabled) {
                background: var(--theme-button-hover-background, #53150f);
                transform: translateY(-1px);
            }

            .character-simple-feature-primary:disabled,
            .character-simple-feature-secondary:disabled,
            .character-simple-feature-danger:disabled {
                cursor: wait;
                opacity: .42;
                transform: none;
            }

            .character-simple-feature-error {
                margin-top: 13px;
                border: 1px solid rgba(153,27,27,.18);
                border-left: 3px solid #991b1b;
                border-radius: 7px;
                background: color-mix(in srgb, #fff1f2 72%, var(--theme-paper, #fbf8f1) 28%);
                padding: 8px 10px;
                font-size: 11px;
                line-height: 1.4;
                color: #991b1b;
            }

            @media (max-width: 619px) {
                .character-simple-feature-modal,
                .character-simple-feature-modal--editor {
                    width: min(100%, calc(100vw - 20px));
                    max-height: calc(100vh - 20px);
                    border-radius: 12px;
                }

                .character-simple-feature-modal-header {
                    min-height: 62px;
                    padding: 11px 12px 10px 14px;
                }

                .character-simple-feature-body {
                    padding: 14px;
                }

                .character-simple-feature-modal-footer {
                    padding: 9px 12px;
                }
            }

            @media (max-width: 759px) {
                .character-traits-feats-v6-head {
                    padding-inline: 6px;
                }

                .character-traits-feats-v6-hint {
                    display: none;
                }

                .character-traits-feats-v6-columns {
                    grid-template-columns: minmax(0, 1fr);
                }

                .character-traits-feats-v6-column + .character-traits-feats-v6-column {
                    border-top: 1px solid var(--theme-border-strong);
                    border-left: 0;
                }

                .character-sheet-theme[data-theme] .character-traits-feats-v6 .character-mini-feature-name {
                    font-size: 14px;
                }
            }

            /* V66.2.352 — leitura de Traços e Talentos na linguagem das Habilidades.
               Escopo intencionalmente restrito ao modal de leitura. */
            .character-sheet-theme[data-theme] .character-simple-feature-modal--detail {
                width: min(740px, calc(100vw - 28px));
                border-radius: 15px;
                background: var(--theme-paper, #fbf8f1);
            }
            .character-sheet-theme[data-theme] .character-simple-feature-modal--detail .character-simple-feature-modal-header {
                min-height: 72px;
                padding: 12px 19px 12px 21px;
                background: var(--theme-band-background, #eadbc8);
            }
            .character-sheet-theme[data-theme] .character-simple-feature-modal--detail .character-simple-feature-modal-header::after {
                display: none;
            }
            .character-sheet-theme[data-theme] .character-simple-feature-modal--detail .character-simple-feature-kicker {
                margin-bottom: 3px;
                font-size: 8px;
                letter-spacing: .12em;
                line-height: 1.25;
            }
            .character-sheet-theme[data-theme] .character-simple-feature-modal--detail .character-simple-feature-modal-title {
                font-size: clamp(20px, 3.5vw, 25px);
                line-height: 1.15;
                overflow-wrap: anywhere;
            }
            .character-sheet-theme[data-theme] .character-simple-feature-modal--detail .character-simple-feature-close {
                flex: 0 0 31px;
                width: 31px;
                height: 31px;
                border: 1px solid var(--theme-border-soft, var(--theme-border));
                background: var(--theme-surface-card, var(--theme-paper-strong));
                box-shadow: 0 2px 6px color-mix(in srgb, var(--theme-accent-deep, #53150f) 8%, transparent);
            }
            .character-sheet-theme[data-theme] .character-simple-feature-modal--detail .character-simple-feature-detail-body {
                padding: 19px 22px 21px;
            }
            .character-sheet-theme[data-theme] .character-simple-feature-modal--detail .character-simple-feature-detail-meta {
                display: flex;
                flex-wrap: wrap;
                align-items: baseline;
                gap: 4px 0;
                margin: 0 0 17px;
                color: var(--theme-text-secondary, var(--theme-muted));
                font: 700 10.5px/1.45 system-ui, sans-serif;
            }
            .character-sheet-theme[data-theme] .character-simple-feature-modal--detail .character-simple-feature-detail-separator {
                padding: 0 9px;
                color: var(--theme-label, #704326);
                opacity: .6;
                font-size: 12px;
            }
            .character-sheet-theme[data-theme] .character-simple-feature-modal--detail .character-simple-feature-detail-quick {
                margin: 0 0 17px;
                padding: 11px 13px;
                border-left: 2px solid var(--theme-accent, #93623d);
                border-radius: 0 7px 7px 0;
                background: var(--theme-inset-background, var(--theme-paper-alt));
                color: var(--theme-text-strong, var(--theme-title));
                font: 800 14px/1.48 Georgia, serif;
            }
            .character-sheet-theme[data-theme] .character-simple-feature-modal--detail .character-simple-feature-detail-section {
                margin-top: 4px;
                border-top: 1px solid var(--theme-divider, var(--theme-border-soft));
                padding-top: 14px;
            }
            .character-sheet-theme[data-theme] .character-simple-feature-modal--detail .character-simple-feature-detail-section-title {
                margin: 0 0 10px;
                color: var(--theme-text-secondary, var(--theme-muted));
                font: 800 9px/1.4 system-ui, sans-serif;
                letter-spacing: .09em;
                text-transform: uppercase;
            }
            .character-sheet-theme[data-theme] .character-simple-feature-modal--detail .character-simple-feature-rich-description {
                margin: 0;
                color: var(--theme-text-primary, #432c21);
                font: 400 13.25px/1.7 system-ui, sans-serif;
                overflow-wrap: break-word;
                white-space: normal;
            }
            .character-sheet-theme[data-theme] .character-simple-feature-modal--detail .character-simple-feature-rich-description p {
                margin: 0 0 10px;
            }
            .character-sheet-theme[data-theme] .character-simple-feature-modal--detail .character-simple-feature-rich-description > :last-child {
                margin-bottom: 0;
            }
            .character-sheet-theme[data-theme] .character-simple-feature-modal--detail .character-simple-feature-rich-description ul,
            .character-sheet-theme[data-theme] .character-simple-feature-modal--detail .character-simple-feature-rich-description ol {
                margin: 6px 0 12px;
                padding-left: 21px;
                list-style-position: outside;
            }
            .character-sheet-theme[data-theme] .character-simple-feature-modal--detail .character-simple-feature-rich-description ul { list-style-type: disc; }
            .character-sheet-theme[data-theme] .character-simple-feature-modal--detail .character-simple-feature-rich-description ol { list-style-type: decimal; }
            .character-sheet-theme[data-theme] .character-simple-feature-modal--detail .character-simple-feature-rich-description li {
                margin: 0 0 6px;
                padding-left: 2px;
            }
            .character-sheet-theme[data-theme] .character-simple-feature-modal--detail .character-simple-feature-rich-description strong {
                font-weight: 800;
                color: var(--theme-text-strong, var(--theme-title));
            }
            .character-sheet-theme[data-theme] .character-simple-feature-modal--detail .character-simple-feature-rich-description blockquote {
                margin: 10px 0;
                border-left: 2px solid var(--theme-accent, #93623d);
                padding-left: 12px;
                color: var(--theme-text-secondary, var(--theme-muted));
            }
            .character-sheet-theme[data-theme] .character-simple-feature-modal--detail .character-simple-feature-detail-empty {
                margin: 1px 0 0;
                padding: 11px 1px 2px;
                border-top: 1px solid var(--theme-divider, var(--theme-border-soft));
                font-size: 11px;
                font-style: italic;
                color: var(--theme-text-secondary, var(--theme-muted));
            }
            .character-sheet-theme[data-theme] .character-simple-feature-modal--detail .character-simple-feature-modal-footer {
                min-height: 54px;
                padding: 9px 16px;
                background: var(--theme-band-background, var(--theme-paper-alt));
            }
            @media (max-width: 619px) {
                .character-sheet-theme[data-theme] .character-simple-feature-modal--detail {
                    width: min(100%, calc(100vw - 20px));
                }
                .character-sheet-theme[data-theme] .character-simple-feature-modal--detail .character-simple-feature-modal-header {
                    min-height: 64px;
                    padding: 11px 13px 10px 15px;
                }
                .character-sheet-theme[data-theme] .character-simple-feature-modal--detail .character-simple-feature-detail-body {
                    padding: 15px 15px 18px;
                }
            }

            /* V66.2.353 — um único ponto de criação no título.
               Abas apenas na criação; cabeçalhos das colunas deixam de ser botões. */
            /* Mesmo hover editorial dos títulos de Ataques e Habilidades:
               o texto não muda de cor; somente o fundo ganha luz suave. */
            .character-traits-feats-v353-create {
                display: inline-flex;
                align-items: center;
                max-width: 100%;
                padding: 4px 5px;
                border: 0;
                border-radius: 8px;
                background: transparent;
                color: inherit;
                font: inherit;
                text-align: left;
                cursor: pointer;
                transition: background .14s ease, box-shadow .14s ease;
            }
            .character-traits-feats-v353-create:hover {
                background: rgba(255, 252, 246, .52);
                color: inherit;
                box-shadow: 0 0 10px rgba(255, 252, 246, .14);
            }
            .character-sheet-theme[data-theme] .character-traits-feats-v353-create:hover {
                background: var(--theme-accent-softer, rgba(255, 252, 246, .52));
                box-shadow: 0 0 10px color-mix(in srgb, var(--theme-paper-strong, #fffdf8) 14%, transparent);
            }
            .character-traits-feats-v353-create:focus-visible {
                outline: 2px solid var(--theme-accent);
                outline-offset: 3px;
            }
            .character-traits-feats-v353-tabs {
                display: grid;
                grid-template-columns: repeat(2, minmax(0, 1fr));
                flex: 0 0 auto;
                min-height: 43px;
                border-bottom: 1px solid var(--theme-border-strong, #b99b78);
                background: var(--theme-band-background, var(--theme-band));
            }
            .character-traits-feats-v353-tab {
                position: relative;
                min-width: 0;
                padding: 12px 10px 11px;
                border: 0;
                background: transparent;
                color: var(--theme-label, #704326);
                font: 850 10px/1.4 ui-sans-serif, system-ui, sans-serif;
                letter-spacing: .055em;
                text-transform: uppercase;
                cursor: pointer;
                transition: background .18s ease, color .18s ease;
            }
            .character-traits-feats-v353-tab:hover:not(.is-selected) {
                background: color-mix(in srgb, var(--theme-paper-strong, #fffdf8) 19%, transparent);
                color: var(--theme-text-strong, var(--theme-title));
            }
            .character-traits-feats-v353-tab.is-selected {
                background: var(--theme-paper, #fbf8f1);
                color: var(--theme-text-strong, var(--theme-title));
            }
            .character-traits-feats-v353-tab.is-selected::after {
                content: '';
                position: absolute;
                bottom: 0;
                right: 0;
                left: 0;
                height: 3px;
                background: var(--theme-accent, #93623d);
            }
            .character-traits-feats-v353-tab:focus-visible {
                outline: 2px solid var(--theme-accent);
                outline-offset: -3px;
                z-index: 1;
            }
            /* V66.2.355 — metadados e rastreadores iguais ao padrão de Habilidades. */
            .character-sheet-theme[data-theme] .character-traits-feats-v6 .character-mini-feature-row {
                position: relative; padding-right: 10px !important;
            }
            .character-sheet-theme[data-theme] .character-traits-feats-v6 .character-mini-feature-meta {
                gap: 3px 6px; margin-top: 2px; font-size: 8px; font-weight: 600; line-height: 1.2;
            }
            .tf-v355-separator { opacity:.58; }
            .tf-v355-counter {
                display: inline-flex; align-items: stretch; overflow: hidden;
                height: 23px; border: 1px solid var(--theme-border, #cdbb9f);
                border-radius: 6px; background: var(--theme-paper-alt, #f7f0e6);
                box-shadow: 0 1px 4px color-mix(in srgb, var(--theme-accent-deep, #53150f) 9%, transparent);
            }
            .character-traits-feats-v6 .character-mini-feature-row > .tf-v355-counter {
                position:absolute; top:7px; right:9px;
            }
            .tf-v355-counter button { width:19px; min-width:19px; border:0; padding:0; background:transparent;
                font:900 14px/1 system-ui,sans-serif; color:var(--theme-text-strong,var(--theme-title)); cursor:pointer; }
            .tf-v355-counter button:hover:not(:disabled) {background:var(--theme-accent-softer,var(--theme-paper-alt));}
            .tf-v355-counter button:disabled {opacity:.3; cursor:default;}
            .tf-v355-counter strong {display:grid; place-items:center; min-width:33px; padding:0 3px;
                border-inline:1px solid var(--theme-border-soft,var(--theme-border));
                background:var(--theme-surface-card,var(--theme-paper-strong));
                color:var(--theme-text-strong,var(--theme-title)); font:900 11px/1 Georgia,serif;}
            .character-traits-feats-v6 .character-mini-feature-row:has(.tf-v355-counter:not([style*="display: none"])) .character-mini-feature-name {padding-right:78px;}
            .character-traits-feats-v6 .character-mini-feature-row .character-mini-feature-row-top {padding-right:0;}
            .character-traits-feats-v6 .character-mini-feature-row:has(.tf-v355-counter:not([style*="display: none"])) .character-mini-feature-row-top {padding-right:79px;}
            .tf-v355-detail-resources {display:flex; align-items:center; justify-content:space-between; gap:14px;
                margin-top:18px; border-top:1px solid var(--theme-divider,var(--theme-border-soft)); padding-top:13px;}
            .tf-v355-detail-resources > div:first-child {display:grid; gap:3px;}
            .tf-v355-detail-resources > div:first-child strong {font:800 9px/1.3 system-ui; letter-spacing:.08em; color:var(--theme-label);}
            .tf-v355-detail-resources > div:first-child span {font:500 10px/1.4 system-ui; color:var(--theme-text-secondary,var(--theme-muted));}
            .tf-v355-rich-editor {border:1px solid var(--theme-input-border,var(--theme-border)); border-radius:9px; overflow:hidden; background:var(--theme-input-bg,var(--theme-paper-strong));}
            .tf-v355-toolbar {display:flex; align-items:center; justify-content:center; flex-wrap:wrap; gap:1px;
                padding:5px; background:var(--theme-band-background,var(--theme-band)); border-bottom:1px solid var(--theme-border-soft,var(--theme-border));}
            .tf-v355-toolbar button {min-width:27px; height:26px; border:0; border-radius:4px; background:transparent; color:var(--theme-text-strong,var(--theme-title)); font:800 11px Georgia,serif;}
            .tf-v355-toolbar button:hover {background:var(--theme-accent-softer,var(--theme-paper-alt));}
            .tf-v355-toolbar-sep {height:17px; width:1px; margin:0 3px; background:var(--theme-border);}
            .tf-v355-rich-content {min-height:130px; padding:11px 13px; font:400 13px/1.6 system-ui,sans-serif; color:var(--theme-text-primary,var(--theme-text));}
            .tf-v355-rich-content .ProseMirror {min-height:115px; outline:0;}
            .tf-v355-rich-content .ProseMirror p {margin:0 0 8px;}
            .tf-v355-rich-content .ProseMirror ul {list-style:disc; padding-left:20px;}
            .tf-v355-rich-content .ProseMirror ol {list-style:decimal; padding-left:20px;}
            .tf-v355-tracker-editor {margin-top:16px;}
            .tf-v355-tracker-toggle {display:grid; grid-template-columns:28px 1fr 32px; align-items:center; width:100%; min-height:40px;
                border:1px solid var(--theme-border); border-radius:8px; padding:5px 10px;
                background:var(--theme-surface-card,var(--theme-paper-strong)); color:var(--theme-text-strong,var(--theme-title));
                font:750 11px system-ui,sans-serif; text-align:center; cursor:pointer; transition:background .2s,border-color .2s;}
            .tf-v355-tracker-toggle.is-on {background:var(--theme-accent-softer,var(--theme-paper-alt)); border-color:var(--theme-accent);}
            .tf-v355-status-dot {height:6px; width:6px; border-radius:50%; background:var(--theme-text-secondary); margin-left:5px;}
            .tf-v355-tracker-toggle.is-on .tf-v355-status-dot {background:var(--theme-accent);}
            .tf-v355-switch {display:flex; align-items:center; height:18px; width:30px; padding:2px; border:1px solid var(--theme-border);
                border-radius:30px; background:var(--theme-surface-inset,var(--theme-paper-alt));}
            .tf-v355-switch i {height:12px; width:12px; background:var(--theme-text-secondary); border-radius:50%; transition:transform .22s;}
            .tf-v355-tracker-toggle.is-on .tf-v355-switch {background:var(--theme-accent);border-color:var(--theme-accent);}
            .tf-v355-tracker-toggle.is-on .tf-v355-switch i {transform:translateX(12px);background:var(--theme-paper-strong);}
            .tf-v355-tracker-expand {display:grid; grid-template-rows:0fr; opacity:0; transition:grid-template-rows .3s ease,opacity .24s ease;}
            .tf-v355-tracker-expand.is-open {grid-template-rows:1fr;opacity:1;}
            .tf-v355-tracker-inner {min-height:0;overflow:hidden; padding:0 2px;}
            .tf-v355-tracker-expand.is-open .tf-v355-tracker-inner {padding-top:11px;}
            .tf-v355-counter-types {display:flex; width:max-content; border:1px solid var(--theme-border); border-radius:7px; padding:3px; gap:3px; background:var(--theme-paper-alt);}
            .tf-v355-counter-types button {border:0; border-radius:5px; padding:7px 13px; background:transparent; font:700 10px system-ui; color:var(--theme-text-secondary);}
            .tf-v355-counter-types button.is-selected {background:var(--theme-surface-card,var(--theme-paper-strong)); box-shadow:0 1px 4px #0001; color:var(--theme-text-strong);}
            .tf-v355-fields {display:grid; grid-template-columns: minmax(85px,1fr) minmax(85px,1fr) minmax(150px,2fr); gap:8px; margin-top:11px;}
            .tf-v355-fields label,.tf-v355-custom {display:grid; gap:5px; min-width:0; font:800 9px system-ui; color:var(--theme-label);}
            .tf-v355-fields input,.tf-v355-fields select {min-width:0; height:36px; padding:0 9px; font:500 12px system-ui;}
            .tf-v355-unlimited {display:flex; gap:7px;align-items:center;margin-top:10px;font:600 10px system-ui; color:var(--theme-text-secondary);}
            .tf-v355-custom {margin-top:10px;}
            @media(max-width:560px){.tf-v355-fields {grid-template-columns:repeat(2,minmax(0,1fr));} .tf-v355-fields label:last-child{grid-column:1/-1;}}

            /* V66.2.356 — organização manual, pela borda esquerda de cada cartão.
               A alça mantém os cliques normais e os rastreadores independentes. */
            .character-sheet-theme[data-theme] .character-traits-feats-v6 .character-mini-feature-row[data-tf-sort-id] {
                padding-left: 22px !important;
                transition: background .14s ease, opacity .16s ease, box-shadow .14s ease;
            }
            .character-traits-feats-v6 .tf-v356-drag-handle {
                position: absolute;
                z-index: 2;
                inset: 0 auto 0 0;
                width: 18px;
                min-width: 18px;
                border: 0;
                border-radius: 0;
                background: transparent;
                color: var(--theme-accent, #93623d);
                cursor: grab;
                touch-action: none;
                user-select: none;
                -webkit-user-select: none;
            }
            .character-traits-feats-v6 .tf-v356-drag-handle::before {
                content: '';
                position: absolute;
                top: 50%; left: 6px;
                width: 3px; height: 27px;
                transform: translateY(-50%);
                border-radius: 99px;
                background: var(--theme-accent, #93623d);
                opacity: .25;
                transition: opacity .16s ease, width .16s ease;
            }
            .character-traits-feats-v6 .tf-v356-drag-handle::after {
                content: '';
                position: absolute;
                top: 50%; left: 6.5px;
                width: 2px; height: 2px;
                border-radius: 50%;
                transform: translateY(-50%);
                background: var(--theme-paper-strong, #fffdf8);
                box-shadow: 0 -6px 0 var(--theme-paper-strong, #fffdf8),
                            0 6px 0 var(--theme-paper-strong, #fffdf8);
                opacity: 0;
                transition: opacity .16s ease;
            }
            .character-traits-feats-v6 .character-mini-feature-row:hover .tf-v356-drag-handle::before,
            .character-traits-feats-v6 .tf-v356-drag-handle:focus-visible::before {
                opacity: .92;
                width: 4px;
            }
            .character-traits-feats-v6 .character-mini-feature-row:hover .tf-v356-drag-handle::after,
            .character-traits-feats-v6 .tf-v356-drag-handle:focus-visible::after { opacity: 1; }
            .character-traits-feats-v6 .tf-v356-drag-handle:focus-visible {
                outline: 2px solid var(--theme-accent);
                outline-offset: -2px;
            }
            .character-traits-feats-v6 .tf-v356-drag-handle:active { cursor: grabbing; }
            .character-sheet-theme[data-theme] .character-traits-feats-v6 .character-mini-feature-row.tf-v356-dragging {
                opacity: .32;
                box-shadow: inset 3px 0 0 var(--theme-accent) !important;
            }
            .character-traits-feats-v6 .character-mini-feature-row.tf-v356-drop-before::after,
            .character-traits-feats-v6 .character-mini-feature-row.tf-v356-drop-after::after {
                content: '';
                position: absolute;
                z-index: 5;
                left: 18px; right: 8px;
                height: 3px;
                border-radius: 99px;
                background: var(--theme-accent, #93623d);
                box-shadow: 0 0 0 2px color-mix(in srgb, var(--theme-accent) 14%, transparent);
                pointer-events: none;
            }
            .character-traits-feats-v6 .character-mini-feature-row.tf-v356-drop-before::after { top: 0; }
            .character-traits-feats-v6 .character-mini-feature-row.tf-v356-drop-after::after { bottom: 0; }
            .character-sheet-theme[data-theme] .character-traits-feats-v6 .character-mini-feature-row.tf-v356-drag-ghost {
                position: fixed !important;
                z-index: 1600;
                pointer-events: none;
                opacity: .97;
                overflow: hidden;
                border: 1px solid var(--theme-border-strong, var(--theme-border)) !important;
                border-radius: 7px !important;
                background: var(--theme-card-hover, var(--theme-paper-strong)) !important;
                box-shadow: 0 12px 26px color-mix(in srgb, #000 22%, transparent) !important;
                will-change: transform;
                transition: none !important;
            }
            .character-traits-feats-v6 .tf-v356-sort-error { margin-top: 10px; }
            .tf-v356-sr-only {
                position: absolute; width: 1px; height: 1px; padding: 0;
                margin: -1px; overflow: hidden; clip-path: inset(50%);
                white-space: nowrap; border: 0;
            }
            @media (prefers-reduced-motion: reduce) {
                .character-sheet-theme[data-theme] .character-traits-feats-v6 .character-mini-feature-row[data-tf-sort-id],
                .character-traits-feats-v6 .tf-v356-drag-handle::before,
                .character-traits-feats-v6 .tf-v356-drag-handle::after { transition: none !important; }
            }
        </style>
    @endpush
@endonce

@vite('resources/js/master-vault-richtext.js')

<section

    x-data="{

        entries: @js($traitsFeatsPayload),

        speciesName: @js($speciesName),

        detailOpen: false,

        detailEntry: null,

        editorOpen: false,

        createDrafts: { species_trait: null, feat: null },

        editingId: null,

        form: null,

        saving: false,

        saveError: null,
        trackerBusyId: null,
        trackerError: '',
        sortSaving: false,
        sortError: '',
        sortAnnouncement: '',
        richTextError: '',
        _richEditorReadyHandler: null,
        init() {
            this._richEditorReadyHandler = () => {
                if (this.editorOpen) this.$nextTick(() => this.mountRichEditor());
            };
            window.addEventListener('spellbound:vault-tiptap-ready', this._richEditorReadyHandler);
        },
        destroy() {
            this.cancelSortDrag();
            this.unmountRichEditor();
            if (this._richEditorReadyHandler) window.removeEventListener('spellbound:vault-tiptap-ready', this._richEditorReadyHandler);
        },
        mountRichEditor() {
            if (!this.editorOpen || !this.form) return;
            const container = document.querySelector('[data-tf-rich-editor]');
            if (!container || container._tfRichEditor) return;
            const helper = window.SpellboundVaultRichText;
            if (!helper?.createEditor) {
                this.richTextError = 'Editor indisponível. Recarregue a página.';
                return;
            }
            try {
                this.richTextError = '';
                container._tfRichEditor = helper.createEditor({
                    element: container,
                    content: this.form.description || '',
                    placeholder: 'Regra ou descrição completa',
                    onUpdate: html => { if (this.form) this.form.description = html; },
                    onSelectionUpdate: () => {},
                });
            } catch (_) { this.richTextError = 'Não foi possível inicializar o editor.'; }
        },
        unmountRichEditor() {
            const container = document.querySelector('[data-tf-rich-editor]');
            const editor = container?._tfRichEditor;
            if (!editor) return;
            if (this.form) this.form.description = editor.getHTML();
            editor.destroy();
            delete container._tfRichEditor;
        },
        editorCommand(command) { document.querySelector('[data-tf-rich-editor]')?._tfRichEditor?.execute(command); },
        trackerCurrent(entry) { return Math.max(0, Number(entry?.uses_current ?? entry?.uses_max ?? 0)); },
        trackerMaximum(entry) { return Math.max(1, Number(entry?.uses_max ?? 1)); },
        trackerLabel(entry) {
            if (entry?.recovery === 'short_rest') return 'Descanso curto';
            if (entry?.recovery === 'long_rest') return 'Descanso longo';
            if (entry?.recovery === 'custom') return entry?.data?.recovery_custom || 'Personalizado';
            return 'Sem recuperação';
        },
        changeMaximum() {
            if (!this.form?.counter_enabled) return;
            const previous = Math.max(1, Number(this.form._previousMaximum) || 1);
            const max = Math.min(999999, Math.max(1, Math.trunc(Number(this.form.uses_max) || 1)));
            this.form.uses_max = max;
            if (this.form.data.counter_mode === 'build') {
                this.form.uses_current = Math.min(max, Math.max(0, Number(this.form.uses_current) || 0));
            } else if (this.editingId === null || max > previous) {
                this.form.uses_current = max;
            } else {
                this.form.uses_current = Math.min(max, Math.max(0, Number(this.form.uses_current) || 0));
            }
            this.form._previousMaximum = max;
        },
        clampCurrent() {
            if (!this.form?.counter_enabled) return;
            this.form.uses_current = Math.max(0, Math.min(Number(this.form.uses_max), Math.trunc(Number(this.form.uses_current) || 0)));
        },
        setTrackerEnabled(enabled) {
            if (!this.form) return;
            this.form.counter_enabled = !!enabled;
            if (enabled && this.editingId === null) {
                this.form.uses_current = this.form.data.counter_mode === 'build' ? 0 : Number(this.form.uses_max) || 1;
            }
        },
        setTrackerMode(mode) {
            if (!this.form) return;
            const next = mode === 'build' ? 'build' : 'spend';
            if (this.form.data.counter_mode === next) return;
            this.form.data.counter_mode = next;
            this.form.uses_current = next === 'build' ? 0 : Math.max(1, Number(this.form.uses_max) || 1);
            this.form.data.counter_unlimited = false;
        },
        setUnlimited(enabled) {
            if (!this.form) return;
            if (enabled) this.form.data.counter_previous_max = Math.max(1, Math.min(999998, Number(this.form.uses_max) || 6));
            this.form.data.counter_unlimited = !!enabled;
            this.form.uses_max = enabled ? 999999 : Math.max(1, Math.min(999998, Number(this.form.data.counter_previous_max) || 6));
            this.clampCurrent();
        },
        async changeUses(raw, delta) {
            const entry = this.entries.find(item => Number(item.id) === Number(raw?.id));
            if (!entry || entry.uses_max === null || this.trackerBusyId !== null) return;
            const next = Math.min(this.trackerMaximum(entry), Math.max(0, this.trackerCurrent(entry) + delta));
            if (next === this.trackerCurrent(entry)) return;
            if (delta > 0 && entry.recovery === 'none' && entry.data?.counter_mode !== 'build' && this.trackerCurrent(entry) === 0) return;
            this.trackerBusyId = Number(entry.id);
            this.trackerError = '';
            try {
                const response = await fetch(this.urls.uses.replace('__FEATURE__', String(entry.id)), {
                    method: 'PATCH', headers: this.headers(), body: JSON.stringify({current: next}),
                });
                const result = await response.json().catch(() => ({}));
                if (!response.ok || !result.feature) throw new Error(result.message || 'Não foi possível atualizar o rastreador.');
                const updated = this.upsert(result.feature);
                if (Number(this.detailEntry?.id) === Number(updated.id)) this.detailEntry = {...updated};
            } catch (error) { this.trackerError = error?.message || 'Falha ao atualizar usos.'; }
            finally { this.trackerBusyId = null; }
        },

        urls: {

            store: @js(route('characters.features.store', $character)),

            update: @js(route(

                'characters.features.update',

                [

                    'character' => $character,

                    'feature' => '__FEATURE__',

                ]

            )),

            uses: @js(route('characters.features.uses.update', [
                'character' => $character,
                'feature' => '__FEATURE__',
            ])),
            destroy: @js(route(

                'characters.features.destroy',

                [

                    'character' => $character,

                    'feature' => '__FEATURE__',

                ]

            )),

        },

        get speciesTraits() {

            return this.sortedEntries.filter(

                entry =>

                    entry.type === 'species_trait'

            );

        },

        get feats() {

            return this.sortedEntries.filter(

                entry =>

                    entry.type === 'feat'

            );

        },

        get sortedEntries() {

            return [...this.entries]

                .sort((a, b) => {

                    // Cada categoria conserva sua ordem manual depois de recarregar.
                    if (a.type === b.type) {
                        const rankA = Number(a.data?.traits_feats_order);
                        const rankB = Number(b.data?.traits_feats_order);
                        const savedA = Number.isInteger(rankA) && rankA > 0;
                        const savedB = Number.isInteger(rankB) && rankB > 0;
                        if (savedA && savedB && rankA !== rankB) return rankA - rankB;
                        if (savedA !== savedB) return savedA ? -1 : 1;
                    }

                    const levelA =

                        parseInt(

                            a.level_acquired

                        ) || 999;

                    const levelB =

                        parseInt(

                            b.level_acquired

                        ) || 999;

                    if (levelA !== levelB) {

                        return levelA - levelB;

                    }

                    return String(

                        a.name ?? ''

                    ).localeCompare(

                        String(

                            b.name ?? ''

                        ),

                        'pt-BR'

                    );

                });

        },

        // A linha continua clicável para leitura; só a faixa esquerda inicia o arraste.
        startSortDrag(entry, event) {
            if (this.sortSaving || this.editorOpen || this.detailOpen) return;
            if (!event.isPrimary || (event.pointerType === 'mouse' && event.button !== 0)) return;
            const handle = event.currentTarget;
            const row = handle.closest('[data-tf-sort-id]');
            if (!row || !this.$root.contains(row)) return;
            this.cancelSortDrag();
            this.sortError = '';
            this.$root._tfSortDrag = {
                pointerId: event.pointerId,
                id: Number(entry.id), type: entry.type, handle, row,
                x: event.clientX, y: event.clientY,
                started: false, ghost: null, hint: null, targetId: null, after: false,
            };
            try { handle.setPointerCapture(event.pointerId); } catch (_) {}
        },
        moveSortDrag(event) {
            const drag = this.$root._tfSortDrag;
            if (!drag || drag.pointerId !== event.pointerId) return;
            const dx = event.clientX - drag.x;
            const dy = event.clientY - drag.y;
            if (!drag.started) {
                if (Math.hypot(dx, dy) < 6) return;
                drag.started = true;
                drag.row.classList.add('tf-v356-dragging');
                const rect = drag.row.getBoundingClientRect();
                const ghost = drag.row.cloneNode(true);
                // A cópia é puramente visual: não inicializar um segundo Alpine no arraste.
                for (const node of [ghost, ...ghost.querySelectorAll('*')]) {
                    for (const attribute of [...node.attributes]) {
                        if (attribute.name.startsWith('x-') || attribute.name.startsWith('@') || attribute.name.startsWith(':')) {
                            node.removeAttribute(attribute.name);
                        }
                    }
                }
                ghost.classList.remove('tf-v356-dragging', 'tf-v356-drop-before', 'tf-v356-drop-after');
                ghost.classList.add('tf-v356-drag-ghost');
                ghost.setAttribute('aria-hidden', 'true');
                ghost.removeAttribute('role');
                ghost.removeAttribute('tabindex');
                ghost.style.left = rect.left + 'px';
                ghost.style.top = rect.top + 'px';
                ghost.style.width = rect.width + 'px';
                ghost.style.height = rect.height + 'px';
                this.$root.appendChild(ghost);
                drag.ghost = ghost;
            }
            if (drag.ghost) drag.ghost.style.transform = 'translate3d(' + dx + 'px,' + dy + 'px,0)';
            this.findSortTarget(event.clientX, event.clientY);
        },
        findSortTarget(x, y) {
            const drag = this.$root._tfSortDrag;
            if (!drag?.started) return;
            if (drag.hint) drag.hint.classList.remove('tf-v356-drop-before', 'tf-v356-drop-after');
            drag.hint = null; drag.targetId = null;
            const hit = document.elementFromPoint(x, y);
            const list = hit?.closest('[data-tf-sort-list]');
            if (!list || list.dataset.tfSortList !== drag.type) return;
            const rows = [...list.querySelectorAll('[data-tf-sort-id]')]
                .filter(row => Number(row.dataset.tfSortId) !== drag.id);
            if (!rows.length) return;
            const next = rows.find(row => y < row.getBoundingClientRect().top + row.getBoundingClientRect().height / 2);
            const target = next || rows[rows.length - 1];
            const after = !next;
            target.classList.add(after ? 'tf-v356-drop-after' : 'tf-v356-drop-before');
            drag.hint = target;
            drag.targetId = Number(target.dataset.tfSortId);
            drag.after = after;
        },
        endSortDrag(event) {
            const drag = this.$root._tfSortDrag;
            if (!drag || drag.pointerId !== event.pointerId) return;
            const sourceId = drag.id;
            const targetId = drag.targetId;
            const type = drag.type;
            const after = drag.after;
            this.cancelSortDrag();
            if (!drag.started || !targetId || sourceId === targetId) return;
            const ordered = type === 'species_trait' ? [...this.speciesTraits] : [...this.feats];
            const index = ordered.findIndex(entry => Number(entry.id) === sourceId);
            const destination = ordered.findIndex(entry => Number(entry.id) === targetId);
            if (index < 0 || destination < 0) return;
            const [moved] = ordered.splice(index, 1);
            const targetIndex = ordered.findIndex(entry => Number(entry.id) === targetId);
            ordered.splice(targetIndex + (after ? 1 : 0), 0, moved);
            this.commitSortOrder(type, ordered);
        },
        cancelSortDrag() {
            const drag = this.$root?._tfSortDrag;
            if (!drag) return;
            this.$root._tfSortDrag = null;
            if (drag.hint) drag.hint.classList.remove('tf-v356-drop-before', 'tf-v356-drop-after');
            drag.row?.classList.remove('tf-v356-dragging');
            drag.ghost?.remove();
            try { if (drag.handle?.hasPointerCapture(drag.pointerId)) drag.handle.releasePointerCapture(drag.pointerId); } catch (_) {}
        },
        moveSortByKey(entry, delta) {
            if (this.sortSaving) return;
            const ordered = entry.type === 'species_trait' ? [...this.speciesTraits] : [...this.feats];
            const index = ordered.findIndex(item => Number(item.id) === Number(entry.id));
            const nextIndex = index + delta;
            if (index < 0 || nextIndex < 0 || nextIndex >= ordered.length) return;
            const [item] = ordered.splice(index, 1);
            ordered.splice(nextIndex, 0, item);
            this.commitSortOrder(entry.type, ordered);
        },
        async commitSortOrder(type, ordered) {
            if (this.sortSaving || !ordered.length) return;
            const original = type === 'species_trait' ? [...this.speciesTraits] : [...this.feats];
            if (original.every((entry, i) => Number(entry.id) === Number(ordered[i].id))) return;
            const previous = this.entries.map(entry => ({...entry, data: {...entry.data}}));
            const beforeRects = new Map([...this.$root.querySelectorAll('[data-tf-sort-id]')].map(el => [Number(el.dataset.tfSortId), el.getBoundingClientRect()]));
            const positions = new Map(ordered.map((entry, index) => [Number(entry.id), index + 1]));
            this.sortError = '';
            this.sortSaving = true;
            this.entries = this.entries.map(entry => positions.has(Number(entry.id)) && entry.type === type
                ? {...entry, data: {...entry.data, traits_feats_order: positions.get(Number(entry.id))}}
                : entry);
            this.$nextTick(() => {
                if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;
                for (const el of this.$root.querySelectorAll('[data-tf-sort-id]')) {
                    const old = beforeRects.get(Number(el.dataset.tfSortId));
                    if (!old) continue;
                    const deltaY = old.top - el.getBoundingClientRect().top;
                    if (Math.abs(deltaY) > 2 && typeof el.animate === 'function') {
                        el.animate([{transform: 'translateY(' + deltaY + 'px)'}, {transform: 'translateY(0)'}],
                            {duration: 230, easing: 'cubic-bezier(.2,.7,.2,1)'});
                    }
                }
            });
            const saved = [];
            try {
                for (const entry of ordered) {
                    const rank = positions.get(Number(entry.id));
                    // A API já mescla data com os campos existentes: não altera usos, tipo ou descrição.
                    const response = await fetch(this.urls.update.replace('__FEATURE__', String(entry.id)), {
                        method: 'PATCH', headers: this.headers(),
                        body: JSON.stringify({data: {traits_feats_order: rank}}),
                    });
                    const result = await response.json().catch(() => ({}));
                    if (!response.ok) {
                        throw new Error(result.errors?.['data.traits_feats_order']?.[0] || result.message || 'Não foi possível salvar a ordem no servidor.');
                    }
                    if (!result.feature || Number(result.feature.data?.traits_feats_order) !== rank) {
                        throw new Error('O servidor não confirmou a ordem dos traços e talentos.');
                    }
                    saved.push(Number(entry.id));
                    this.upsert(result.feature);
                }
                this.sortAnnouncement = 'Nova ordem de ' + (type === 'species_trait' ? 'traços' : 'talentos') + ' salva.';
            } catch (error) {
                // Melhor esforço para restaurar a ordem anterior se alguma requisição falhar.
                for (const entry of previous.filter(item => item.type === type && saved.includes(Number(item.id)))) {
                    try {
                        await fetch(this.urls.update.replace('__FEATURE__', String(entry.id)), {
                            method: 'PATCH', headers: this.headers(),
                            body: JSON.stringify({data: {traits_feats_order: entry.data?.traits_feats_order ?? null}}),
                        });
                    } catch (_) {}
                }
                this.entries = previous;
                this.sortError = error?.message || 'Não foi possível salvar a nova ordem. Tente novamente.';
                this.sortAnnouncement = this.sortError;
            } finally {
                this.sortSaving = false;
            }
        },

        typeLabel(type) {

            return type === 'species_trait'

                ? 'Traço de Espécie'

                : 'Talento';

        },

        readableDescription(raw) {

            const value = String(raw ?? '').trim();

            if (!value) return '';

            if (window.SpellboundVaultRichText?.toEditorHtml) {

                return window.SpellboundVaultRichText.toEditorHtml(value);

            }

            return '<p>' + value

                .replace(/&/g, '&amp;')

                .replace(/</g, '&lt;')

                .replace(/>/g, '&gt;')

                .replace(/\r?\n/g, '<br>') + '</p>';

        },

        normalizeEntry(raw) {

            const data =

                raw?.data

                && typeof raw.data === 'object'

                && !Array.isArray(raw.data)

                    ? { ...raw.data }

                    : {};

            return {

                id:

                    raw?.id ?? null,

                name:

                    raw?.name ?? '',

                type:

                    raw?.type === 'species_trait'

                        ? 'species_trait'

                        : 'feat',

                source:

                    raw?.source ?? '',

                level_acquired:

                    raw?.level_acquired === null

                    || raw?.level_acquired === undefined

                        ? ''

                        : parseInt(

                            raw.level_acquired

                        ),

                description:

                    raw?.description ?? '',
                uses_max: raw?.uses_max === null || raw?.uses_max === undefined ? null : Number(raw.uses_max),
                uses_current: raw?.uses_current === null || raw?.uses_current === undefined ? null : Number(raw.uses_current),
                recovery: raw?.recovery || 'none',

                data: {

                    ...data,

                    quick_text:

                        data.quick_text

                        ?? '',
                    counter_mode: data.counter_mode === 'build' ? 'build' : 'spend',
                    counter_unlimited: data.counter_mode === 'build' && Number(raw?.uses_max) === 999999,
                    recovery_custom: data.recovery_custom || '',

                },

            };

        },

        blankForm(type) {

            return {

                id: null,

                name: '',

                type:

                    type === 'species_trait'

                        ? 'species_trait'

                        : 'feat',

                source:

                    type === 'species_trait'

                        ? this.speciesName

                        : '',

                level_acquired: '',

                description: '',
                counter_enabled: false,
                uses_max: 1,
                uses_current: 1,
                _previousMaximum: 1,
                recovery: 'long_rest',
                data: {
                    counter_mode: 'spend',
                    counter_unlimited: false,
                    recovery_custom: '',
                    quick_text: '',

                },

            };

        },

        openCreate(type = 'species_trait') {

            this.unmountRichEditor();
            this.editingId = null;

            this.createDrafts = { species_trait: null, feat: null };

            this.form = this.blankForm(type);

            this.saveError = null;

            this.editorOpen = true;
            this.$nextTick(() => this.mountRichEditor());

        },

        switchCreateType(type) {

            if (this.editingId !== null || !this.form || this.saving) return;

            const nextType = type === 'feat' ? 'feat' : 'species_trait';

            if (this.form.type === nextType) return;

            this.unmountRichEditor();
            // Cada aba guarda seu próprio rascunho até o fechamento.
            this.createDrafts[this.form.type] = {
                ...this.form,
                data: { ...this.form.data },
            };

            const draft = this.createDrafts[nextType];

            this.form = draft
                ? { ...draft, data: { ...draft.data } }
                : this.blankForm(nextType);

            this.saveError = null;
            this.$nextTick(() => this.mountRichEditor());

        },

        openDetail(raw) {

            this.detailEntry =

                this.normalizeEntry(

                    raw

                );

            this.detailOpen = true;

        },

        closeDetail() {

            // Preserva o conteúdo enquanto o modal desaparece suavemente.
            this.detailOpen = false;

        },

        openEdit(raw) {

            this.unmountRichEditor();

            const entry =

                this.normalizeEntry(

                    raw

                );

            this.detailOpen = false;

            this.editingId =

                entry.id;

            this.form = {

                ...entry,
                counter_enabled: entry.uses_max !== null,
                _previousMaximum: entry.uses_max || 1,
                uses_max: entry.uses_max ?? 1,
                uses_current: entry.uses_current ?? entry.uses_max ?? 1,
                data: {

                    ...entry.data,

                },

            };

            this.saveError = null;

            this.editorOpen = true;
            this.$nextTick(() => this.mountRichEditor());

        },

        closeEditor() {

            if (this.saving) {

                return;

            }

            // Mantém o Tiptap visível até o fade-out terminar.
            // A desmontagem ocorre no transitionend do painel.
            this.editorOpen = false;
            this.saveError = null;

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

        payload() {

            return {

                name:

                    String(

                        this.form?.name

                        ?? ''

                    ).trim(),

                type:

                    this.form?.type

                    === 'species_trait'

                        ? 'species_trait'

                        : 'feat',

                source:

                    String(

                        this.form?.source

                        ?? ''

                    ).trim()

                    || null,

                level_acquired:

                    this.form?.level_acquired

                    === ''

                    || this.form?.level_acquired

                    === null

                        ? null

                        : Math.max(

                            1,

                            parseInt(

                                this.form

                                    .level_acquired

                            ) || 1

                        ),

                description:

                    String(

                        this.form?.description

                        ?? ''

                    ).trim()

                    || null,

                uses_max: this.form?.counter_enabled ? Math.min(999999, Math.max(1, Number(this.form.uses_max) || 1)) : null,
                uses_current: this.form?.counter_enabled ? Math.max(0, Math.min(Number(this.form.uses_max) || 1, Number(this.form.uses_current) || 0)) : null,
                recovery: this.form?.counter_enabled ? (this.form.recovery || 'none') : null,

                data: {

                    activation:

                        'passive',

                    quick_text:

                        String(

                            this.form?.data

                                ?.quick_text

                            ?? ''

                        ).trim()

                        || null,

                    counter_mode: this.form?.data?.counter_mode === 'build' ? 'build' : 'spend',
                    counter_unlimited: !!this.form?.data?.counter_unlimited,
                    recovery_custom: this.form?.recovery === 'custom' ? String(this.form?.data?.recovery_custom || '').trim() || null : null,

                    column:

                        'left',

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

                        )

                        === parseInt(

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

        async saveEntry() {

            if (

                this.saving

                || !this.form

            ) {

                return;

            }

            const rich = document.querySelector('[data-tf-rich-editor]')?._tfRichEditor;
            if (rich) this.form.description = rich.getHTML();
            const payload =

                this.payload();

            if (!payload.name) {

                this.saveError =

                    'Informe um nome.';

                return;

            }

            this.saving = true;

            this.saveError = null;

            const editing =

                this.editingId

                !== null;

            const url =

                editing

                    ? this.urls.update

                        .replace(

                            '__FEATURE__',

                            this.editingId

                        )

                    : this.urls.store;

            try {

                const response =

                    await fetch(

                        url,

                        {

                            method:

                                editing

                                    ? 'PATCH'

                                    : 'POST',

                            headers:

                                this.headers(),

                            body:

                                JSON.stringify(

                                    payload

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

                this.saving = false;

                this.closeEditor();

            } catch (error) {

                this.saveError =

                    error?.message

                    ?? 'Não foi possível salvar.';

                this.saving = false;

            }

        },

        async deleteEntry() {

            if (

                this.saving

                || this.editingId

                === null

            ) {

                return;

            }

            const confirmed =

                window.confirm(

                    'Excluir este registro?'

                );

            if (!confirmed) {

                return;

            }

            this.saving = true;

            this.saveError = null;

            try {

                const response =

                    await fetch(

                        this.urls.destroy

                            .replace(

                                '__FEATURE__',

                                this.editingId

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

                        ?? 'Não foi possível excluir.'

                    );

                }

                this.entries =

                    this.entries.filter(

                        entry =>

                            parseInt(

                                entry.id

                            )

                            !== parseInt(

                                this.editingId

                            )

                    );

                this.saving = false;

                this.closeEditor();

            } catch (error) {

                this.saveError =

                    error?.message

                    ?? 'Não foi possível excluir.';

                this.saving = false;

            }

        },

    }"

    @keydown.escape.window="

        if (editorOpen) {

            closeEditor()

        } else if (detailOpen) {

            closeDetail()

        }

    "

    class="character-traits-feats character-traits-feats-v6"

>

    <div class="character-traits-feats-v6-head">
        <h2 class="character-traits-feats-v6-title">
            <button type="button"
                class="character-traits-feats-v353-create"
                @click="openCreate('species_trait')"
                aria-label="Adicionar traço de espécie ou talento"
                title="Adicionar traço de espécie ou talento">
                <span>Traços &amp; Talentos</span>
            </button>
        </h2>
    </div>

    <div class="character-traits-feats-v6-table">
        <div class="character-traits-feats-v6-columns">

            {{-- ============================================================
                 TRAÇOS DE ESPÉCIE
            ============================================================= --}}
            <section class="character-traits-feats-v6-column">
                <div class="character-traits-feats-v6-column-head">
                    <span class="character-traits-feats-v6-column-label">
                        Traços de Espécie
                    </span>
                </div>

                <div class="character-traits-feats-v6-list" data-tf-sort-list="species_trait">
                    <template
                        x-for="entry in speciesTraits"
                        :key="'species-trait-' + entry.id"
                    >
                        <div
                            role="button" tabindex="0"
                            @click="openDetail(entry)"
                            @keydown.enter.prevent="openDetail(entry)"
                            @keydown.space.prevent="openDetail(entry)"
                            class="character-mini-feature-row"
                            :data-tf-sort-id="entry.id"
                            :data-tf-sort-type="entry.type"
                        >
                            <button type="button" class="tf-v356-drag-handle"
                                title="Arraste para reorganizar. No teclado, use as setas para cima e para baixo."
                                :aria-label="'Reorganizar ' + entry.name"
                                @click.stop.prevent
                                @keydown.enter.stop.prevent
                                @keydown.space.stop.prevent
                                @keydown.arrow-up.stop.prevent="moveSortByKey(entry, -1)"
                                @keydown.arrow-down.stop.prevent="moveSortByKey(entry, 1)"
                                @pointerdown.stop.prevent="startSortDrag(entry, $event)"
                                @pointermove.stop="moveSortDrag($event)"
                                @pointerup.stop.prevent="endSortDrag($event)"
                                @pointercancel.stop="cancelSortDrag()"
                                @lostpointercapture.stop="cancelSortDrag()"
                                :disabled="sortSaving"
                            ></button>
                            <span class="character-mini-feature-row-top">
                                <strong class="character-mini-feature-name" x-text="entry.name"></strong>
                            </span>
                            <span class="character-mini-feature-meta" x-show="entry.source || entry.level_acquired" x-cloak>
                                <span x-show="entry.source" x-cloak x-text="entry.source"></span>
                                <span x-show="entry.source && entry.level_acquired" x-cloak class="tf-v355-separator" aria-hidden="true">·</span>
                                <span x-show="entry.level_acquired" x-cloak x-text="'Nível ' + entry.level_acquired"></span>
                            </span>

                            <span
                                x-show="entry.data?.quick_text"
                                x-cloak
                                class="character-mini-feature-quick"
                                x-text="entry.data.quick_text"
                            ></span>
                            <span class="tf-v355-counter" x-show="entry.uses_max !== null" x-cloak @click.stop @keydown.stop>
                                <button type="button" @click.stop="changeUses(entry, -1)" :disabled="trackerBusyId !== null || trackerCurrent(entry) <= 0" aria-label="Diminuir uso">−</button>
                                <strong x-text="trackerCurrent(entry) + '/' + (entry.data?.counter_mode === 'build' && entry.uses_max === 999999 ? '∞' : entry.uses_max)"></strong>
                                <button type="button" @click.stop="changeUses(entry, 1)" :disabled="trackerBusyId !== null || trackerCurrent(entry) >= trackerMaximum(entry) || (trackerCurrent(entry) === 0 && entry.recovery === 'none' && entry.data?.counter_mode !== 'build')" aria-label="Aumentar uso">+</button>
                            </span>
                        </div>
                    </template>

                    <div
                        x-show="speciesTraits.length === 0"
                        x-cloak
                        class="character-traits-feats-v6-empty"
                    >
                        Nenhum traço cadastrado.
                    </div>
                </div>
            </section>

            {{-- ============================================================
                 TALENTOS
            ============================================================= --}}
            <section class="character-traits-feats-v6-column">
                <div class="character-traits-feats-v6-column-head">
                    <span class="character-traits-feats-v6-column-label">
                        Talentos
                    </span>
                </div>

                <div class="character-traits-feats-v6-list" data-tf-sort-list="feat">
                    <template
                        x-for="entry in feats"
                        :key="'feat-' + entry.id"
                    >
                        <div
                            role="button" tabindex="0"
                            @click="openDetail(entry)"
                            @keydown.enter.prevent="openDetail(entry)"
                            @keydown.space.prevent="openDetail(entry)"
                            class="character-mini-feature-row"
                            :data-tf-sort-id="entry.id"
                            :data-tf-sort-type="entry.type"
                        >
                            <button type="button" class="tf-v356-drag-handle"
                                title="Arraste para reorganizar. No teclado, use as setas para cima e para baixo."
                                :aria-label="'Reorganizar ' + entry.name"
                                @click.stop.prevent
                                @keydown.enter.stop.prevent
                                @keydown.space.stop.prevent
                                @keydown.arrow-up.stop.prevent="moveSortByKey(entry, -1)"
                                @keydown.arrow-down.stop.prevent="moveSortByKey(entry, 1)"
                                @pointerdown.stop.prevent="startSortDrag(entry, $event)"
                                @pointermove.stop="moveSortDrag($event)"
                                @pointerup.stop.prevent="endSortDrag($event)"
                                @pointercancel.stop="cancelSortDrag()"
                                @lostpointercapture.stop="cancelSortDrag()"
                                :disabled="sortSaving"
                            ></button>
                            <span class="character-mini-feature-row-top">
                                <strong class="character-mini-feature-name" x-text="entry.name"></strong>
                            </span>
                            <span class="character-mini-feature-meta" x-show="entry.source || entry.level_acquired" x-cloak>
                                <span x-show="entry.source" x-cloak x-text="entry.source"></span>
                                <span x-show="entry.source && entry.level_acquired" x-cloak class="tf-v355-separator" aria-hidden="true">·</span>
                                <span x-show="entry.level_acquired" x-cloak x-text="'Nível ' + entry.level_acquired"></span>
                            </span>

                            <span
                                x-show="entry.data?.quick_text"
                                x-cloak
                                class="character-mini-feature-quick"
                                x-text="entry.data.quick_text"
                            ></span>
                            <span class="tf-v355-counter" x-show="entry.uses_max !== null" x-cloak @click.stop @keydown.stop>
                                <button type="button" @click.stop="changeUses(entry, -1)" :disabled="trackerBusyId !== null || trackerCurrent(entry) <= 0" aria-label="Diminuir uso">−</button>
                                <strong x-text="trackerCurrent(entry) + '/' + (entry.data?.counter_mode === 'build' && entry.uses_max === 999999 ? '∞' : entry.uses_max)"></strong>
                                <button type="button" @click.stop="changeUses(entry, 1)" :disabled="trackerBusyId !== null || trackerCurrent(entry) >= trackerMaximum(entry) || (trackerCurrent(entry) === 0 && entry.recovery === 'none' && entry.data?.counter_mode !== 'build')" aria-label="Aumentar uso">+</button>
                            </span>
                        </div>
                    </template>

                    <div
                        x-show="feats.length === 0"
                        x-cloak
                        class="character-traits-feats-v6-empty"
                    >
                        Nenhum talento cadastrado.
                    </div>
                </div>
            </section>
        </div>
    </div>


    <p x-show="sortError" x-cloak class="character-simple-feature-error tf-v356-sort-error" role="alert" x-text="sortError"></p>
    <span class="tf-v356-sr-only" role="status" aria-live="polite" x-text="sortAnnouncement"></span>
    <p x-show="trackerError" x-cloak class="character-simple-feature-error" role="status" x-text="trackerError"></p>

    {{-- ================================================================

         MODAL DE LEITURA

    ================================================================= --}}

    <template x-teleport="body">

        <div

            x-show="detailOpen"
            x-transition:enter="character-theme-modal-layer-enter"
            x-transition:enter-start="character-theme-modal-layer-enter-start"
            x-transition:enter-end="character-theme-modal-layer-enter-end"
            x-transition:leave="character-theme-modal-layer-leave"
            x-transition:leave-start="character-theme-modal-layer-leave-start"
            x-transition:leave-end="character-theme-modal-layer-leave-end"

            x-cloak

            :data-theme="document.querySelector('.character-sheet-theme[data-theme]')?.dataset.theme || 'spellbound'"

            class="

                character-sheet-theme

                character-simple-feature-overlay

                fixed

                inset-0

                z-[230]

                flex

                items-center

                justify-center

                p-4

            "

        >

            <div

                class="character-simple-feature-backdrop"

                @click="closeDetail()"

            ></div>

            <article
                x-show="detailOpen"
                x-cloak
                x-transition:enter="character-theme-modal-panel-enter"
                x-transition:enter-start="character-theme-modal-panel-enter-start"
                x-transition:enter-end="character-theme-modal-panel-enter-end"
                x-transition:leave="character-theme-modal-panel-leave"
                x-transition:leave-start="character-theme-modal-panel-leave-start"
                x-transition:leave-end="character-theme-modal-panel-leave-end"
                class="character-simple-feature-modal character-simple-feature-modal--detail"
                @click.stop
            >

                <header class="character-simple-feature-modal-header">

                    <div class="min-w-0">

                        <span

                            class="character-simple-feature-kicker"

                            x-text="

                                detailEntry

                                    ? typeLabel(detailEntry.type)

                                    : ''

                            "

                        ></span>

                        <h3

                            class="character-simple-feature-modal-title"

                            x-text="detailEntry?.name ?? ''"

                        ></h3>

                    </div>

                    <button

                        type="button"

                        @click="closeDetail()"

                        class="character-simple-feature-close"

                        title="Fechar"

                    >

                        ×

                    </button>

                </header>

                <div class="character-simple-feature-body character-simple-feature-detail-body">

                    <div class="character-simple-feature-detail-meta"
                         x-show="detailEntry?.source || detailEntry?.level_acquired" x-cloak>
                        <span x-show="detailEntry?.source" x-cloak
                              x-text="detailEntry?.source"></span>
                        <span x-show="detailEntry?.source && detailEntry?.level_acquired"
                              x-cloak class="character-simple-feature-detail-separator"
                              aria-hidden="true">·</span>
                        <span x-show="detailEntry?.level_acquired" x-cloak
                              x-text="'Nível ' + detailEntry?.level_acquired"></span>
                    </div>

                    <div x-show="detailEntry?.data?.quick_text" x-cloak
                         class="character-simple-feature-detail-quick"
                         x-text="detailEntry?.data?.quick_text"></div>

                    <section class="character-simple-feature-detail-section"
                             x-show="detailEntry?.description" x-cloak>
                        <h4 class="character-simple-feature-detail-section-title">
                            Descrição completa
                        </h4>
                        <div class="character-simple-feature-description character-simple-feature-rich-description"
                             x-html="readableDescription(detailEntry?.description)"></div>
                    </section>

                    <p x-show="!detailEntry?.description" x-cloak
                       class="character-simple-feature-description-empty character-simple-feature-detail-empty">
                        Nenhuma descrição completa cadastrada.
                    </p>
                    <div class="tf-v355-detail-resources" x-show="detailEntry?.uses_max !== null" x-cloak>
                        <div>
                            <strong x-text="detailEntry?.data?.counter_mode === 'build' ? 'ACÚMULO' : 'USOS DISPONÍVEIS'"></strong>
                            <span x-text="trackerLabel(detailEntry)"></span>
                        </div>
                        <div class="tf-v355-counter" @click.stop>
                            <button type="button" @click.stop="changeUses(detailEntry, -1)" :disabled="trackerBusyId !== null || trackerCurrent(detailEntry) <= 0">−</button>
                            <strong x-text="trackerCurrent(detailEntry) + '/' + (detailEntry?.data?.counter_mode === 'build' && detailEntry?.uses_max === 999999 ? '∞' : detailEntry?.uses_max)"></strong>
                            <button type="button" @click.stop="changeUses(detailEntry, 1)" :disabled="trackerBusyId !== null || trackerCurrent(detailEntry) >= trackerMaximum(detailEntry) || (trackerCurrent(detailEntry) === 0 && detailEntry?.recovery === 'none' && detailEntry?.data?.counter_mode !== 'build')">+</button>
                        </div>
                    </div>

                </div>

                <footer class="character-simple-feature-modal-footer">

                    <button

                        type="button"

                        @click="openEdit(detailEntry)"

                        class="character-simple-feature-primary"

                    >

                        Editar

                    </button>

                </footer>

            </article>

        </div>

    </template>





    {{-- ================================================================

         MODAL DE CRIAÇÃO / EDIÇÃO

    ================================================================= --}}

    <template x-teleport="body">

        <div

            x-show="editorOpen"
            x-transition:enter="character-theme-modal-layer-enter"
            x-transition:enter-start="character-theme-modal-layer-enter-start"
            x-transition:enter-end="character-theme-modal-layer-enter-end"
            x-transition:leave="character-theme-modal-layer-leave"
            x-transition:leave-start="character-theme-modal-layer-leave-start"
            x-transition:leave-end="character-theme-modal-layer-leave-end"

            x-cloak

            :data-theme="document.querySelector('.character-sheet-theme[data-theme]')?.dataset.theme || 'spellbound'"

            class="

                character-sheet-theme

                character-simple-feature-overlay

                fixed

                inset-0

                z-[240]

                flex

                items-center

                justify-center

                p-4

            "

        >

            <div

                class="character-simple-feature-backdrop"

                @click="closeEditor()"

            ></div>

            <article
                x-show="editorOpen"
                x-cloak
                x-transition:enter="character-theme-modal-panel-enter"
                x-transition:enter-start="character-theme-modal-panel-enter-start"
                x-transition:enter-end="character-theme-modal-panel-enter-end"
                x-transition:leave="character-theme-modal-panel-leave"
                x-transition:leave-start="character-theme-modal-panel-leave-start"
                x-transition:leave-end="character-theme-modal-panel-leave-end"
                class="character-simple-feature-modal character-simple-feature-modal--editor"
                x-on:transitionend.self="if (!editorOpen) unmountRichEditor()"
                @click.stop
            >

                <header class="character-simple-feature-modal-header">

                    <div class="min-w-0">

                        <span

                            class="character-simple-feature-kicker"

                            x-text="editingId ? typeLabel(form?.type) : 'Traços & Talentos'"

                        ></span>

                        <h3

                            class="character-simple-feature-modal-title"

                            x-text="editingId ? 'Editar' : 'Adicionar'"

                        ></h3>

                    </div>

                    <button

                        type="button"

                        @click="closeEditor()"

                        class="character-simple-feature-close"

                        title="Fechar"

                    >

                        ×

                    </button>

                </header>

                <div class="character-traits-feats-v353-tabs" role="tablist"
                     aria-label="Tipo de novo registro"
                     x-show="editingId === null && form" x-cloak>
                    <button type="button" role="tab"
                        class="character-traits-feats-v353-tab"
                        :class="{ 'is-selected': form?.type === 'species_trait' }"
                        :aria-selected="form?.type === 'species_trait'"
                        @click="switchCreateType('species_trait')"
                        @keydown.arrow-right.prevent="switchCreateType('feat')">
                        Traço de espécie
                    </button>
                    <button type="button" role="tab"
                        class="character-traits-feats-v353-tab"
                        :class="{ 'is-selected': form?.type === 'feat' }"
                        :aria-selected="form?.type === 'feat'"
                        @click="switchCreateType('feat')"
                        @keydown.arrow-left.prevent="switchCreateType('species_trait')">
                        Talento
                    </button>
                </div>

                <div class="character-simple-feature-body">

                    <div class="character-simple-feature-editor-grid two">

                        <label class="character-simple-feature-field">

                            <span class="character-simple-feature-label">

                                Nome

                            </span>

                            <input

                                type="text"

                                maxlength="120"

                                x-model="form.name"

                                class="character-simple-feature-input"

                                placeholder="Ex.: Visão no Escuro"

                            >

                        </label>

                        <label class="character-simple-feature-field">

                            <span class="character-simple-feature-label">

                                Nível obtido

                            </span>

                            <input

                                type="number"

                                min="1"

                                max="255"

                                x-model="form.level_acquired"

                                class="character-simple-feature-input"

                                placeholder="1"

                            >

                        </label>

                    </div>

                    <label class="character-simple-feature-field">

                        <span

                            class="character-simple-feature-label"

                            x-text="

                                form?.type === 'species_trait'

                                    ? 'Espécie / origem'

                                    : 'Fonte'

                            "

                        ></span>

                        <input

                            type="text"

                            maxlength="100"

                            x-model="form.source"

                            class="character-simple-feature-input"

                            :placeholder="

                                form?.type === 'species_trait'

                                    ? 'Ex.: Elfa (Drow)'

                                    : 'Ex.: Talento de 4º nível'

                            "

                        >

                    </label>

                    <label class="character-simple-feature-field">

                        <span class="character-simple-feature-label">

                            Informação rápida

                        </span>

                        <textarea

                            maxlength="180"

                            x-model="form.data.quick_text"

                            class="character-simple-feature-textarea"

                            placeholder="Resumo curto para aparecer diretamente na ficha."

                        ></textarea>

                    </label>

                    <div class="character-simple-feature-field">
                        <span class="character-simple-feature-label">Descrição completa</span>
                        <div class="tf-v355-rich-editor">
                            <div class="tf-v355-toolbar" role="toolbar" aria-label="Formatação da descrição">
                                <button type="button" @mousedown.prevent @click="editorCommand('bold')" title="Negrito">B</button>
                                <button type="button" @mousedown.prevent @click="editorCommand('italic')" title="Itálico"><em>I</em></button>
                                <button type="button" @mousedown.prevent @click="editorCommand('strike')" title="Tachado"><s>S</s></button>
                                <span class="tf-v355-toolbar-sep"></span>
                                <button type="button" @mousedown.prevent @click="editorCommand('heading')" title="Título">H3</button>
                                <button type="button" @mousedown.prevent @click="editorCommand('bulletList')" title="Lista">• ≡</button>
                                <button type="button" @mousedown.prevent @click="editorCommand('orderedList')" title="Lista numerada">1.</button>
                                <button type="button" @mousedown.prevent @click="editorCommand('blockquote')" title="Citação">❞</button>
                                <button type="button" @mousedown.prevent @click="editorCommand('horizontalRule')" title="Divisor">—</button>
                                <span class="tf-v355-toolbar-sep"></span>
                                <button type="button" @mousedown.prevent @click="editorCommand('undo')" title="Desfazer">↶</button>
                                <button type="button" @mousedown.prevent @click="editorCommand('redo')" title="Refazer">↷</button>
                            </div>
                            <div class="tf-v355-rich-content" data-tf-rich-editor></div>
                        </div>
                        <p x-show="richTextError" x-cloak class="character-simple-feature-error" x-text="richTextError"></p>
                    </div>

                    <section class="tf-v355-tracker-editor">
                        <button type="button" class="tf-v355-tracker-toggle" :class="{'is-on':form.counter_enabled}"
                            :aria-pressed="!!form.counter_enabled" @click="setTrackerEnabled(!form.counter_enabled)">
                            <span class="tf-v355-status-dot" aria-hidden="true"></span>
                            <span x-text="form.counter_enabled ? 'Com rastreador' : 'Sem rastreador'"></span>
                            <span class="tf-v355-switch" aria-hidden="true"><i></i></span>
                        </button>
                        <div class="tf-v355-tracker-expand" :class="{'is-open':!!form.counter_enabled}">
                            <div class="tf-v355-tracker-inner">
                                <div class="tf-v355-counter-types">
                                    <button type="button" :class="{'is-selected':form.data.counter_mode === 'spend'}" @click="setTrackerMode('spend')">Gastar usos</button>
                                    <button type="button" :class="{'is-selected':form.data.counter_mode === 'build'}" @click="setTrackerMode('build')">Acumular</button>
                                </div>
                                <div class="tf-v355-fields">
                                    <label x-show="!form.data.counter_unlimited || form.data.counter_mode !== 'build'" x-cloak>
                                        <span x-text="form.data.counter_mode === 'build' ? 'Limite de acúmulo' : 'Usos máximos'"></span>
                                        <input class="character-simple-feature-input" type="number" min="1" max="999999" x-model.number="form.uses_max" @change="changeMaximum()">
                                    </label>
                                    <label><span x-text="form.data.counter_mode === 'build' ? 'Acumulado' : 'Disponível agora'"></span>
                                        <input class="character-simple-feature-input" type="number" min="0" :max="form.uses_max" x-model.number="form.uses_current" @change="clampCurrent()">
                                    </label>
                                    <label><span>Recuperação</span>
                                        <select class="character-simple-feature-input" x-model="form.recovery">
                                            <option value="short_rest">Descanso curto</option>
                                            <option value="long_rest">Descanso longo</option>
                                            <option value="none">Sem recuperação</option>
                                            <option value="custom">Personalizado</option>
                                        </select>
                                    </label>
                                </div>
                                <label class="tf-v355-unlimited" x-show="form.data.counter_mode === 'build'" x-cloak>
                                    <input type="checkbox" :checked="!!form.data.counter_unlimited" @change="setUnlimited($event.target.checked)"> Sem limite de exibição
                                </label>
                                <label class="tf-v355-custom" x-show="form.recovery === 'custom'" x-cloak>
                                    <span>Recuperação personalizada</span>
                                    <input class="character-simple-feature-input" type="text" maxlength="120" x-model="form.data.recovery_custom" placeholder="Ex.: ao amanhecer">
                                </label>
                            </div>
                        </div>
                    </section>

                    <div

                        x-show="saveError"

                        x-cloak

                        class="character-simple-feature-error"

                        x-text="saveError"

                    ></div>

                </div>

                <footer class="character-simple-feature-modal-footer">

                    <button

                        x-show="editingId !== null"

                        x-cloak

                        type="button"

                        @click="deleteEntry()"

                        :disabled="saving"

                        class="character-simple-feature-danger"

                    >

                        Excluir

                    </button>

                    <button

                        type="button"

                        @click="closeEditor()"

                        :disabled="saving"

                        class="character-simple-feature-secondary"

                    >

                        Cancelar

                    </button>

                    <button

                        type="button"

                        @click="saveEntry()"

                        :disabled="saving"

                        class="character-simple-feature-primary"

                        x-text="

                            saving

                                ? 'Salvando...'

                                : 'Salvar'

                        "

                    ></button>

                </footer>

            </article>

        </div>

    </template>

</section>