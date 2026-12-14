{{-- Este editor usa os MESMOS seletores, seções e classes CSS do componente
     training-proficiencies.blade.php da ficha; somente as operações foram
     adaptadas para o estado da criação (o personagem ainda não existe no banco). --}}
@once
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

        
/* Adaptação de encaixe exclusiva para a criação, sem alterar o editor da ficha. */
.sb-forge-training { max-width: 860px; margin: 0 auto; }
.sb-forge-training .training-v3-summary-header {cursor:pointer;}
.sb-forge-training .training-v3-summary { border-radius:9px; }
.sb-forge-training .sb-forge-training-skill-summary {font:700 11px/1.5 Georgia,serif;color:#5f4636}
.sb-forge-training .training-v3-summary-section {padding:9px 11px 10px}
.sb-forge-training .training-v3-summary-label {font-size:8px}
.sb-forge-training .training-v3-summary-value {font-size:12px}
.sb-forge-training .training-v3-armor-item {font-size:10px}
.sb-forge-training .sb-forge-training-empty {color:#9e8672}
.sb-forge-training .sb-forge-training-headnote {display:flex;align-items:center;justify-content:space-between;gap:10px;margin:0 0 12px;color:#98745b;font:600 10px/1.4 system-ui,sans-serif}
.sb-forge-training .sb-forge-training-headnote button {border:1px solid #d9bca2;border-radius:7px;background:#fffaf3;padding:6px 10px;color:#6b291e;font-weight:800}
.sb-forge-training-modal {position:fixed;inset:0;z-index:550;display:flex;align-items:center;justify-content:center;padding:14px;}
.sb-forge-training-modal .training-v3-backdrop {position:absolute;inset:0;background:rgba(29,16,12,.76);backdrop-filter:blur(5px)}
.sb-forge-training-modal .training-v3-modal {width:min(780px,calc(100vw - 26px));max-height:min(92dvh,800px);border-radius:14px;background:#fbf8f1;overflow:hidden;display:flex;flex-direction:column}
.sb-forge-training-modal .training-v3-modal-body {min-height:0;overflow-y:auto;overscroll-behavior:contain}
.sb-forge-training-modal .training-v3-editor-section {overflow:visible}
.sb-forge-training-modal .training-v3-editor-title {font-size:10px;min-height:35px}
.sb-forge-training-modal .training-v2-option {min-height:34px;font-size:10px}
.sb-forge-training-modal .training-v2-input {font-size:12px}
.sb-forge-training-modal .sb-forge-training-source {display:flex;align-items:center;gap:6px;font-size:10px;color:#8c6239}
.sb-forge-training-modal .sb-forge-training-source select {background:#fffdf8;border:1px solid #d8b999;border-radius:6px;padding:6px 9px;font-size:11px;color:#6b1d14}
.sb-forge-training-modal .sb-forge-training-skilled {display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:7px}
.sb-forge-training-modal .sb-forge-training-skill {display:grid;grid-template-columns:minmax(0,1fr) 120px;gap:6px;align-items:center;border:1px solid #e1c9af;background:#fffdf8;border-radius:7px;padding:7px 8px;font:800 10px Georgia,serif;color:#6b3125}
.sb-forge-training-modal .sb-forge-training-skill select {border:1px solid #ddc5ad;background:#f9f2e8;border-radius:6px;padding:6px 4px;min-width:0;color:#653025;font-size:10px}
.sb-forge-training-modal .training-v2-roll-row {grid-template-columns:minmax(0,1fr) 93px 29px;}
.sb-forge-training-modal .sb-forge-training-ability {min-width:0;width:100%;border:1px solid #d7bea8;border-radius:6px;background:#fffdf8;padding:6px;font-size:10px;color:#6b291e}
.sb-forge-training-modal .sb-forge-training-ability-note {font-size:9px;color:#9b785e;margin-top:6px}
.sb-forge-training-modal .training-v3-modal-footer {justify-content:space-between;gap:9px}
.sb-forge-training-modal .sb-forge-training-footer-note{font:600 10px/1.35 system-ui,sans-serif;color:#997761}
@media (max-width:600px) {
 .sb-forge-training-modal{padding:5px}
 .sb-forge-training-modal .training-v3-modal{width:calc(100vw - 10px);max-height:calc(100dvh - 10px)}
 .sb-forge-training-modal .sb-forge-training-skilled{grid-template-columns:1fr}
 .sb-forge-training-modal .training-v3-modal-header {padding:10px 12px}
 .sb-forge-training-modal .training-v3-modal-body {padding:10px}
 .sb-forge-training-modal .training-v2-options {gap:5px}
 .sb-forge-training-modal .training-v2-option{min-height:31px}
}

/* FORJA V265 — gavetas integradas e identificação da fonte, sem editor duplicado. */
.sb-forge-training-modal .sb-forge-training-accordion {overflow:hidden;border:1px solid rgba(176,140,98,.34);border-radius:9px;background:#fffdf9}
.sb-forge-training-modal .sb-forge-training-accordion + .sb-forge-training-accordion {margin-top:8px}
.sb-forge-training-modal .sb-forge-training-accordion-toggle {display:flex;align-items:center;justify-content:space-between;gap:10px;width:100%;min-height:42px;text-align:left;cursor:pointer;border:0;border-bottom:1px solid transparent;background:linear-gradient(180deg,#f4e9da,#edddc9);padding:8px 11px;color:#673323;transition:background .16s ease,border-color .16s ease}
.sb-forge-training-modal .sb-forge-training-accordion-toggle:hover,.sb-forge-training-modal .sb-forge-training-accordion-toggle:focus-visible {background:#ead7bf;outline-offset:-2px}
.sb-forge-training-modal .sb-forge-training-accordion.is-open .sb-forge-training-accordion-toggle {border-bottom-color:rgba(166,123,82,.3)}
.sb-forge-training-modal .sb-forge-training-accordion-title {font:800 12px/1.2 Georgia,serif;letter-spacing:0;text-transform:none}
.sb-forge-training-modal .sb-forge-training-accordion-meta {display:flex;align-items:center;gap:8px;flex:none}
.sb-forge-training-modal .sb-forge-training-accordion-count {display:inline-flex;justify-content:center;align-items:center;min-width:22px;height:22px;padding:0 5px;border-radius:20px;background:rgba(255,251,244,.75);color:#80513a;font:800 10px/1 Georgia,serif}
.sb-forge-training-modal .sb-forge-training-chevron {width:13px;height:13px;flex:none;transition:transform .18s ease;color:#976b4b}
.sb-forge-training-modal .sb-forge-training-accordion.is-open .sb-forge-training-chevron {transform:rotate(180deg)}
.sb-forge-training-modal .sb-forge-training-accordion-panel {display:grid;grid-template-rows:0fr;transition:grid-template-rows .22s cubic-bezier(.2,.7,.2,1)}
.sb-forge-training-modal .sb-forge-training-accordion.is-open .sb-forge-training-accordion-panel {grid-template-rows:1fr}
.sb-forge-training-modal .sb-forge-training-accordion-inner {min-height:0;overflow:hidden}
.sb-forge-training-modal .sb-forge-training-accordion-inner > .training-v3-editor-content {padding:11px}
.sb-forge-training-modal .sb-forge-training-picked {display:flex;flex-wrap:wrap;align-items:center;gap:5px;padding:7px 10px 9px;background:#fffaf3}
.sb-forge-training-modal .sb-forge-training-picked:empty {display:none}
.sb-forge-training-modal .sb-forge-training-picked-chip {display:inline-flex;align-items:center;gap:5px;min-height:23px;border:1px solid #e4cbb3;background:#fffdf9;border-radius:6px;padding:3px 7px;font:700 10px/1.2 system-ui,sans-serif;color:#603a29;max-width:100%;}
.sb-forge-training-modal .sb-forge-training-picked-chip-name {overflow:hidden;text-overflow:ellipsis;white-space:nowrap;max-width:220px}
.sb-forge-training-modal .sb-forge-training-origin {display:inline-flex;align-items:center;flex:none;border-radius:4px;background:#ead6c3;color:#74462d;padding:3px 5px;font:800 9px/1 system-ui,sans-serif;letter-spacing:0}
.sb-forge-training-modal .sb-forge-training-origin.is-background {background:#e4e9d8;color:#526741}
.sb-forge-training-modal .sb-forge-training-origin.is-class {background:#f2e0ce;color:#87512e}
.sb-forge-training-modal .sb-forge-training-option-selected {display:inline-flex;flex-wrap:wrap;gap:3px;align-items:center;margin-left:3px}
.sb-forge-training-modal .training-v2-option {height:auto;min-height:35px;padding:6px 9px;text-align:left}
.sb-forge-training-modal .training-v2-option.active {border-color:#c39c74}
.sb-forge-training-modal .sb-forge-training-tagged-name {display:flex;align-items:center;flex-wrap:wrap;gap:5px;min-width:0}
.sb-forge-training-modal .sb-forge-training-tagged-name .training-v2-roll-name {flex:none;min-width:0;padding-right:2px}
.sb-forge-training-modal .sb-forge-training-skill {grid-template-columns:minmax(0,1fr) 116px;gap:8px}
.sb-forge-training-modal .sb-forge-training-skill-name {display:flex;flex-wrap:wrap;align-items:center;gap:5px;min-width:0}
.sb-forge-training-modal .sb-forge-training-custom-tag {display:flex;align-items:center;gap:5px;padding:4px 6px}
.sb-forge-training-modal .sb-forge-training-custom-tag .training-v2-tag {padding:0;border:0;background:transparent;min-height:0}
.sb-forge-training-modal .sb-forge-training-custom-tag .training-v2-tag span {padding:0 2px}
.sb-forge-training-modal .sb-forge-training-custom-tag .training-v2-tag button {height:21px;width:21px;border-left:0;border-radius:4px;margin-left:3px}
@media(max-width:600px){
 .sb-forge-training-modal .sb-forge-training-accordion-toggle {min-height:40px}
 .sb-forge-training-modal .sb-forge-training-picked-chip-name {max-width:140px}
 .sb-forge-training-modal .sb-forge-training-accordion-title {font-size:11.5px}
 .sb-forge-training-modal .sb-forge-training-skill {grid-template-columns:minmax(0,1fr) 105px}
 .sb-forge-training-modal .sb-forge-training-origin {font-size:8px}
}
@media(prefers-reduced-motion:reduce){.sb-forge-training-modal .sb-forge-training-accordion-panel,.sb-forge-training-modal .sb-forge-training-chevron {transition:none}}

/* FORJA V268 — perícias organizadas por atributo, opções mais legíveis. */
.sb-forge-training-modal .sb-forge-training-skill-groups{display:flex;flex-direction:column;gap:10px}
.sb-forge-training-modal .sb-forge-training-skill-group{overflow:hidden;border:1px solid #e2cbb5;border-radius:10px;background:#fffcf7}
.sb-forge-training-modal .sb-forge-training-skill-group-head{display:flex;align-items:center;gap:8px;min-height:36px;padding:6px 11px;background:linear-gradient(100deg,#f5e7d7,#f9f0e6);border-bottom:1px solid #e6d4c1;color:#682c20}
.sb-forge-training-modal .sb-forge-training-skill-group-mark{display:grid;place-items:center;width:29px;height:23px;border:1px solid #e3c4a5;border-radius:6px;background:#fffaf3;color:#885e44;font:850 9px system-ui,sans-serif;letter-spacing:.04em}
.sb-forge-training-modal .sb-forge-training-skill-group-head strong{font:800 13px Georgia,serif}
.sb-forge-training-modal .sb-forge-training-skill-group-count{margin-left:auto;color:#936e54;font:800 10px system-ui,sans-serif}
.sb-forge-training-modal .sb-forge-training-skill-group .sb-forge-training-skilled{padding:10px;gap:8px}
.sb-forge-training-modal .sb-forge-training-skill {min-height:46px;border:1px solid #e7cfb9;border-radius:8px;background:#fffdfa;padding:8px 9px;gap:9px;transition:background .15s,border-color .15s,box-shadow .15s}
.sb-forge-training-modal .sb-forge-training-skill:hover {background:#fff8ef;border-color:#cfa783}
.sb-forge-training-modal .sb-forge-training-skill.is-selected {background:#f8eddf;border-color:#c7a07e}
.sb-forge-training-modal .sb-forge-training-skill.is-expertise {background:#f1e0cf;border-color:#aa754f}
.sb-forge-training-modal .sb-forge-training-skill-name{font:800 11px/1.3 Georgia,serif;color:#603023}
.sb-forge-training-modal .sb-forge-training-skill select{min-height:32px;padding:6px 8px;border:1px solid #dcc1a6;border-radius:7px;background:#fffaf3;color:#613125;cursor:pointer}
.sb-forge-training-modal .sb-forge-training-skill select:hover{border-color:#ac8565}
.sb-forge-training-modal .sb-forge-training-skill select:focus-visible{outline:2px solid #aa7859;outline-offset:1px}
.sb-forge-training-modal .training-v2-option{border-radius:8px;background:#fffdf9;border:1px solid #dfc6af;transition:background .15s,border-color .15s,box-shadow .15s}
.sb-forge-training-modal .training-v2-option:hover{background:#f7e9d8;border-color:#b78d67}
.sb-forge-training-modal .training-v2-option.active{background:#efe0ce;border-color:#a87955;box-shadow:inset 0 0 0 1px rgba(139,84,51,.04)}
@media(max-width:600px){.sb-forge-training-modal .sb-forge-training-skill-group .sb-forge-training-skilled{padding:8px}.sb-forge-training-modal .sb-forge-training-skill{grid-template-columns:minmax(0,1fr) 110px}}

</style>
@endonce
<div class="training-v2 training-v3 training-v4 sb-forge-training">
  <div class="sb-forge-training-headnote">
    <span>Selecione seus treinamentos e proficiências. Você poderá alterá-los depois na ficha.</span>
    <button type="button" @click="openForgeTraining('class')">Configurar treinamentos</button>
  </div>
  <div class="training-v3-summary">
    <button type="button" @click="openForgeTraining('class')" class="training-v3-summary-header" title="Configurar treinamentos e proficiências">
      <span class="training-v3-summary-title">Treinamento &amp; Proficiências</span>
      <span class="training-v3-summary-config">Configurar &rsaquo;</span>
    </button>
    <div class="training-v3-summary-section">
      <span class="training-v3-summary-label">Treinamento com Armadura</span>
      <div class="training-v3-armor">
        @foreach (['Armaduras Leves'=>'Leve','Armaduras Médias'=>'Média','Armaduras Pesadas'=>'Pesada','Escudos'=>'Escudos'] as $option => $short)
          <span class="training-v3-armor-item" :class="{'active':forgeTrainingHas('armor_training', @js($option))}">
            <span class="training-v3-diamond"></span>{{ $short }}
          </span>
        @endforeach
      </div>
    </div>
    <div class="training-v3-summary-section">
      <span class="training-v3-summary-label">Armas</span>
      <div class="training-v3-summary-value" :class="{'sb-forge-training-empty':!forgeTrainingCount('weapon_training')}"
        x-text="forgeTrainingNames('weapon_training') || '—'"></div>
    </div>
    <div class="training-v3-summary-section">
      <span class="training-v3-summary-label">Ferramentas &amp; Kits</span>
      <div class="training-v3-summary-value" :class="{'sb-forge-training-empty':!forgeTrainingCount('tool_proficiency')}"
        x-text="forgeTrainingNames('tool_proficiency') || '—'"></div>
    </div>
    <div class="training-v3-summary-section">
      <span class="training-v3-summary-label">Idiomas</span>
      <div class="training-v3-summary-value" :class="{'sb-forge-training-empty':!forgeTrainingCount('language')}"
        x-text="forgeTrainingNames('language') || '—'"></div>
    </div>
    <div class="training-v3-summary-section" x-show="forgeTrainingCount('vehicle_proficiency')>0" x-cloak>
      <span class="training-v3-summary-label">Veículos</span>
      <div class="training-v3-summary-value" x-text="forgeTrainingNames('vehicle_proficiency')"></div>
    </div>
    <div class="training-v3-summary-section">
      <span class="training-v3-summary-label">Perícias</span>
      <span class="sb-forge-training-skill-summary"><strong x-text="uniqueSkillCount"></strong> treinadas · <strong x-text="expertiseCount"></strong> com expertise</span>
    </div>
  </div>
</div>

{{-- Os campos ficam DENTRO do formulário mesmo com o modal teleportado para o body. --}}
<template x-for="skill in classSkills" :key="'forge-class-skill-'+skill"><input type="hidden" name="class_skills[]" :value="skill"></template>
<template x-for="skill in backgroundSkills" :key="'forge-background-skill-'+skill"><input type="hidden" name="background_skills[]" :value="skill" :disabled="!forgeBackground.trim()"></template>
<template x-for="skill in expertiseSkills" :key="'forge-expertise-'+skill"><input type="hidden" name="skill_expertise[]" :value="skill"></template>
@foreach ($forgeBackgroundTrainingOptions as $trainingType => $trainingDef)
  <template x-for="name in classTrainings.{{ $trainingType }}" :key="'c-'+name"><input type="hidden" name="class_trainings[{{ $trainingType }}][]" :value="name"></template>
  <template x-for="name in backgroundTrainings.{{ $trainingType }}" :key="'b-'+name"><input type="hidden" name="background_trainings[{{ $trainingType }}][]" :value="name" :disabled="!forgeBackground.trim()"></template>
@endforeach
<template x-for="(entry,index) in classCustomTrainings" :key="'custom-class-'+index">
  <div class="hidden"><input type="hidden" :name="`class_custom_trainings[${index}][type]`" :value="entry.type">
    <input type="hidden" :name="`class_custom_trainings[${index}][name]`" :value="entry.name">
    <input type="hidden" :name="`class_custom_trainings[${index}][roll_ability]`" :value="entry.roll_ability || ''">
  </div>
</template>
<template x-for="(entry,index) in backgroundCustomTrainings" :key="'custom-background-'+index">
  <div class="hidden"><input type="hidden" :name="`background_custom_trainings[${index}][type]`" :value="entry.type" :disabled="!forgeBackground.trim()">
    <input type="hidden" :name="`background_custom_trainings[${index}][name]`" :value="entry.name" :disabled="!forgeBackground.trim()">
    <input type="hidden" :name="`background_custom_trainings[${index}][roll_ability]`" :value="entry.roll_ability || ''" :disabled="!forgeBackground.trim()">
  </div>
</template>

<template x-teleport="body">
  <div class="training-v2 training-v3 training-v4 sb-forge-training-modal" x-show="createOpen && forgeTrainingOpen" x-cloak
       role="dialog" aria-modal="true" aria-label="Treinamento e Proficiências" @keydown.escape.stop.prevent="closeForgeTraining()">
    <div class="training-v3-backdrop"></div>
    <article class="training-v3-modal" @click.stop>
      <header class="training-v3-modal-header">
        <div>
          <span class="training-v3-modal-kicker">Criação de personagem</span>
          <h3 class="training-v3-modal-title">Treinamento &amp; Proficiências</h3>
        </div>
        <button type="button" @click="closeForgeTraining()" class="training-v3-modal-close" title="Fechar">×</button>
      </header>
      <div class="training-v3-modal-body">
        <div class="sb-forge-training-sections">
        <section class="sb-forge-training-accordion" :class="{'is-open':forgeTrainingSectionOpen('armor_training')}">
          <button type="button" class="sb-forge-training-accordion-toggle" @click="forgeTrainingToggleSection('armor_training')" :aria-expanded="forgeTrainingSectionOpen('armor_training')" aria-controls="forge-training-panel-armor_training">
            <span class="sb-forge-training-accordion-title">Treinamento com Armadura</span>
            <span class="sb-forge-training-accordion-meta"><span class="sb-forge-training-accordion-count" x-text="forgeTrainingCount('armor_training')"></span>
              <svg class="sb-forge-training-chevron" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="m6 9 6 6 6-6"/></svg>
            </span>
          </button>
          
          <div class="sb-forge-training-picked" x-show="!forgeTrainingSectionOpen('armor_training') && forgeTrainingCount('armor_training')>0" x-cloak>
            <template x-for="entry in forgeTrainingItems('armor_training').slice(0,3)" :key="'preview-armor_training-'+entry.name">
              <span class="sb-forge-training-picked-chip"><span class="sb-forge-training-picked-chip-name" x-text="entry.name"></span>
                <template x-for="source in forgeTrainingSources('armor_training',entry.name)" :key="'prev-source-'+entry.name+source">
                  <span class="sb-forge-training-origin" :class="source==='background'?'is-background':'is-class'" x-text="forgeTrainingSourceLabel(source)"></span>
                </template>
              </span>
            </template>
            <span class="sb-forge-training-picked-chip" x-show="forgeTrainingCount('armor_training')>3" x-text="'+'+(forgeTrainingCount('armor_training')-3)"></span>
          </div>
          <div class="sb-forge-training-accordion-panel" id="forge-training-panel-armor_training" :inert="!forgeTrainingSectionOpen('armor_training')">
            <div class="sb-forge-training-accordion-inner"><div class="training-v3-editor-content"><div class="training-v2-options">
            @foreach (['Armaduras Leves','Armaduras Médias','Armaduras Pesadas','Escudos'] as $option)
              <button type="button" class="training-v2-option" :class="{'active':forgeTrainingHas('armor_training', @js($option))}"
                @click="forgeTrainingToggle('armor_training', @js($option))"><span class="training-v2-check">✓</span>{{ $option }}
                <span class="sb-forge-training-option-selected" x-show="forgeTrainingHas('armor_training',@js($option))" x-cloak>
                  <template x-for="source in forgeTrainingSources('armor_training',@js($option))" :key="'source-'+@js($option)+source">
                    <span class="sb-forge-training-origin" :class="source==='background'?'is-background':'is-class'" x-text="forgeTrainingSourceLabel(source)"></span>
                  </template></span>
              </button>
            @endforeach
          </div>            </div></div>
          </div>
        </section>
        <section class="sb-forge-training-accordion" :class="{'is-open':forgeTrainingSectionOpen('weapon_training')}">
          <button type="button" class="sb-forge-training-accordion-toggle" @click="forgeTrainingToggleSection('weapon_training')" :aria-expanded="forgeTrainingSectionOpen('weapon_training')" aria-controls="forge-training-panel-weapon_training">
            <span class="sb-forge-training-accordion-title">Armas</span>
            <span class="sb-forge-training-accordion-meta"><span class="sb-forge-training-accordion-count" x-text="forgeTrainingCount('weapon_training')"></span>
              <svg class="sb-forge-training-chevron" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="m6 9 6 6 6-6"/></svg>
            </span>
          </button>
          
          <div class="sb-forge-training-picked" x-show="!forgeTrainingSectionOpen('weapon_training') && forgeTrainingCount('weapon_training')>0" x-cloak>
            <template x-for="entry in forgeTrainingItems('weapon_training').slice(0,3)" :key="'preview-weapon_training-'+entry.name">
              <span class="sb-forge-training-picked-chip"><span class="sb-forge-training-picked-chip-name" x-text="entry.name"></span>
                <template x-for="source in forgeTrainingSources('weapon_training',entry.name)" :key="'prev-source-'+entry.name+source">
                  <span class="sb-forge-training-origin" :class="source==='background'?'is-background':'is-class'" x-text="forgeTrainingSourceLabel(source)"></span>
                </template>
              </span>
            </template>
            <span class="sb-forge-training-picked-chip" x-show="forgeTrainingCount('weapon_training')>3" x-text="'+'+(forgeTrainingCount('weapon_training')-3)"></span>
          </div>
          <div class="sb-forge-training-accordion-panel" id="forge-training-panel-weapon_training" :inert="!forgeTrainingSectionOpen('weapon_training')">
            <div class="sb-forge-training-accordion-inner"><div class="training-v3-editor-content"><div class="training-v2-options">
            @foreach (['Armas Simples','Armas Marciais'] as $option)
              <button type="button" class="training-v2-option" :class="{'active':forgeTrainingHas('weapon_training', @js($option))}"
                @click="forgeTrainingToggle('weapon_training', @js($option))"><span class="training-v2-check">✓</span>{{ $option }}
                <span class="sb-forge-training-option-selected" x-show="forgeTrainingHas('weapon_training',@js($option))" x-cloak>
                  <template x-for="source in forgeTrainingSources('weapon_training',@js($option))" :key="'source-'+@js($option)+source">
                    <span class="sb-forge-training-origin" :class="source==='background'?'is-background':'is-class'" x-text="forgeTrainingSourceLabel(source)"></span>
                  </template></span>
              </button>
            @endforeach
          </div>
            <div class="training-v2-custom">
              <input class="training-v2-input" type="text" x-model="forgeTrainingDraft.weapon_training" maxlength="120" placeholder="Adicionar arma específica" @keydown.enter.prevent="forgeTrainingAdd('weapon_training')">
              <button type="button" class="training-v2-add" @click="forgeTrainingAdd('weapon_training')">Adicionar</button>
            </div>
            <div class="training-v2-tags" x-show="forgeTrainingCustomItems('weapon_training').length" x-cloak>
              <template x-for="entry in forgeTrainingCustomItems('weapon_training')" :key="'custom-weapon-'+entry.name">
                <span class="sb-forge-training-picked-chip sb-forge-training-custom-tag"><span x-text="entry.name"></span>
                  <template x-for="source in forgeTrainingSources('weapon_training',entry.name)" :key="'weapon-custom-source-'+entry.name+source">
                    <span class="sb-forge-training-origin" :class="source==='background'?'is-background':'is-class'" x-text="forgeTrainingSourceLabel(source)"></span>
                  </template>
                  <button type="button" class="training-v2-remove" @click="forgeTrainingRemove('weapon_training',entry.name)" :aria-label="'Remover '+entry.name">×</button></span>
              </template>
            </div>            </div></div>
          </div>
        </section>
        <section class="sb-forge-training-accordion" :class="{'is-open':forgeTrainingSectionOpen('tool_proficiency')}">
          <button type="button" class="sb-forge-training-accordion-toggle" @click="forgeTrainingToggleSection('tool_proficiency')" :aria-expanded="forgeTrainingSectionOpen('tool_proficiency')" aria-controls="forge-training-panel-tool_proficiency">
            <span class="sb-forge-training-accordion-title">Ferramentas & Kits</span>
            <span class="sb-forge-training-accordion-meta"><span class="sb-forge-training-accordion-count" x-text="forgeTrainingCount('tool_proficiency')"></span>
              <svg class="sb-forge-training-chevron" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="m6 9 6 6 6-6"/></svg>
            </span>
          </button>
          
          <div class="sb-forge-training-picked" x-show="!forgeTrainingSectionOpen('tool_proficiency') && forgeTrainingCount('tool_proficiency')>0" x-cloak>
            <template x-for="entry in forgeTrainingItems('tool_proficiency').slice(0,3)" :key="'preview-tool_proficiency-'+entry.name">
              <span class="sb-forge-training-picked-chip"><span class="sb-forge-training-picked-chip-name" x-text="entry.name"></span>
                <template x-for="source in forgeTrainingSources('tool_proficiency',entry.name)" :key="'prev-source-'+entry.name+source">
                  <span class="sb-forge-training-origin" :class="source==='background'?'is-background':'is-class'" x-text="forgeTrainingSourceLabel(source)"></span>
                </template>
              </span>
            </template>
            <span class="sb-forge-training-picked-chip" x-show="forgeTrainingCount('tool_proficiency')>3" x-text="'+'+(forgeTrainingCount('tool_proficiency')-3)"></span>
          </div>
          <div class="sb-forge-training-accordion-panel" id="forge-training-panel-tool_proficiency" :inert="!forgeTrainingSectionOpen('tool_proficiency')">
            <div class="sb-forge-training-accordion-inner"><div class="training-v3-editor-content"><div class="training-v2-options">
            @foreach (['Ferramentas de Ladrão','Kit de Herbalismo','Kit de Disfarce','Kit de Falsificação','Kit de Veneno','Ferramentas de Navegador','Suprimentos de Alquimista','Ferramentas de Ferreiro','Ferramentas de Carpinteiro','Ferramentas de Artesão'] as $option)
              <button type="button" class="training-v2-option" :class="{'active':forgeTrainingHas('tool_proficiency', @js($option))}"
                @click="forgeTrainingToggle('tool_proficiency', @js($option))"><span class="training-v2-check">✓</span>{{ $option }}
                <span class="sb-forge-training-option-selected" x-show="forgeTrainingHas('tool_proficiency',@js($option))" x-cloak>
                  <template x-for="source in forgeTrainingSources('tool_proficiency',@js($option))" :key="'source-'+@js($option)+source">
                    <span class="sb-forge-training-origin" :class="source==='background'?'is-background':'is-class'" x-text="forgeTrainingSourceLabel(source)"></span>
                  </template></span>
              </button>
            @endforeach
          </div>
            <div class="training-v2-custom"><input class="training-v2-input" type="text" x-model="forgeTrainingDraft.tool_proficiency" maxlength="120" placeholder="Adicionar outra ferramenta ou kit" @keydown.enter.prevent="forgeTrainingAdd('tool_proficiency')">
              <button type="button" class="training-v2-add" @click="forgeTrainingAdd('tool_proficiency')">Adicionar</button></div>
            <div class="training-v2-roll-list" x-show="forgeTrainingItems('tool_proficiency').length" x-cloak>
              <template x-for="entry in forgeTrainingItems('tool_proficiency')" :key="'tool-'+entry.name">
                <div class="training-v2-roll-row"><span class="sb-forge-training-tagged-name"><span class="training-v2-roll-name" x-text="entry.name"></span>
                    <template x-for="source in forgeTrainingSources('tool_proficiency',entry.name)" :key="'tool-source-'+entry.name+source"><span class="sb-forge-training-origin" :class="source==='background'?'is-background':'is-class'" x-text="forgeTrainingSourceLabel(source)"></span></template>
                  </span>
                  <select class="sb-forge-training-ability" :value="entry.roll_ability || ''" @change="forgeTrainingSetAbility('tool_proficiency',entry.name,$event.target.value)" :aria-label="'Atributo de '+entry.name"><option value="">Automático</option>
                    @foreach ($forgeAbilityNames as $key => $name)<option value="{{ $key }}">{{ strtoupper(mb_substr($name,0,3)) }}</option>@endforeach
                  </select>
                  <button type="button" class="training-v2-remove" @click="forgeTrainingRemove('tool_proficiency',entry.name)" :aria-label="'Remover '+entry.name">×</button>
                </div>
              </template>
            </div>
            <p class="sb-forge-training-ability-note">Se preferir, escolha o atributo usado nas rolagens desta ferramenta.</p>            </div></div>
          </div>
        </section>
        <section class="sb-forge-training-accordion" :class="{'is-open':forgeTrainingSectionOpen('language')}">
          <button type="button" class="sb-forge-training-accordion-toggle" @click="forgeTrainingToggleSection('language')" :aria-expanded="forgeTrainingSectionOpen('language')" aria-controls="forge-training-panel-language">
            <span class="sb-forge-training-accordion-title">Idiomas</span>
            <span class="sb-forge-training-accordion-meta"><span class="sb-forge-training-accordion-count" x-text="forgeTrainingCount('language')"></span>
              <svg class="sb-forge-training-chevron" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="m6 9 6 6 6-6"/></svg>
            </span>
          </button>
          
          <div class="sb-forge-training-picked" x-show="!forgeTrainingSectionOpen('language') && forgeTrainingCount('language')>0" x-cloak>
            <template x-for="entry in forgeTrainingItems('language').slice(0,3)" :key="'preview-language-'+entry.name">
              <span class="sb-forge-training-picked-chip"><span class="sb-forge-training-picked-chip-name" x-text="entry.name"></span>
                <template x-for="source in forgeTrainingSources('language',entry.name)" :key="'prev-source-'+entry.name+source">
                  <span class="sb-forge-training-origin" :class="source==='background'?'is-background':'is-class'" x-text="forgeTrainingSourceLabel(source)"></span>
                </template>
              </span>
            </template>
            <span class="sb-forge-training-picked-chip" x-show="forgeTrainingCount('language')>3" x-text="'+'+(forgeTrainingCount('language')-3)"></span>
          </div>
          <div class="sb-forge-training-accordion-panel" id="forge-training-panel-language" :inert="!forgeTrainingSectionOpen('language')">
            <div class="sb-forge-training-accordion-inner"><div class="training-v3-editor-content"><div class="training-v2-options">
            @foreach (['Comum','Anão','Élfico','Gigante','Gnômico','Goblin','Halfling','Orc','Abissal','Celestial','Dracônico','Dialeto Profundo','Infernal','Primordial','Silvestre','Subcomum'] as $option)
              <button type="button" class="training-v2-option" :class="{'active':forgeTrainingHas('language', @js($option))}"
                @click="forgeTrainingToggle('language', @js($option))"><span class="training-v2-check">✓</span>{{ $option }}
                <span class="sb-forge-training-option-selected" x-show="forgeTrainingHas('language',@js($option))" x-cloak>
                  <template x-for="source in forgeTrainingSources('language',@js($option))" :key="'source-'+@js($option)+source">
                    <span class="sb-forge-training-origin" :class="source==='background'?'is-background':'is-class'" x-text="forgeTrainingSourceLabel(source)"></span>
                  </template></span>
              </button>
            @endforeach
          </div>
            <div class="training-v2-custom"><input class="training-v2-input" type="text" x-model="forgeTrainingDraft.language" maxlength="120" placeholder="Adicionar outro idioma" @keydown.enter.prevent="forgeTrainingAdd('language')">
              <button type="button" class="training-v2-add" @click="forgeTrainingAdd('language')">Adicionar</button></div>
            <div class="training-v2-tags" x-show="forgeTrainingCustomItems('language').length" x-cloak>
              <template x-for="entry in forgeTrainingCustomItems('language')" :key="'custom-language-'+entry.name">
                <span class="sb-forge-training-picked-chip sb-forge-training-custom-tag"><span x-text="entry.name"></span>
                  <template x-for="source in forgeTrainingSources('language',entry.name)" :key="'language-custom-source-'+entry.name+source"><span class="sb-forge-training-origin" :class="source==='background'?'is-background':'is-class'" x-text="forgeTrainingSourceLabel(source)"></span></template>
                  <button type="button" class="training-v2-remove" @click="forgeTrainingRemove('language',entry.name)" :aria-label="'Remover '+entry.name">×</button></span>
              </template>
            </div>            </div></div>
          </div>
        </section>
        <section class="sb-forge-training-accordion" :class="{'is-open':forgeTrainingSectionOpen('vehicle_proficiency')}">
          <button type="button" class="sb-forge-training-accordion-toggle" @click="forgeTrainingToggleSection('vehicle_proficiency')" :aria-expanded="forgeTrainingSectionOpen('vehicle_proficiency')" aria-controls="forge-training-panel-vehicle_proficiency">
            <span class="sb-forge-training-accordion-title">Veículos</span>
            <span class="sb-forge-training-accordion-meta"><span class="sb-forge-training-accordion-count" x-text="forgeTrainingCount('vehicle_proficiency')"></span>
              <svg class="sb-forge-training-chevron" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="m6 9 6 6 6-6"/></svg>
            </span>
          </button>
          
          <div class="sb-forge-training-picked" x-show="!forgeTrainingSectionOpen('vehicle_proficiency') && forgeTrainingCount('vehicle_proficiency')>0" x-cloak>
            <template x-for="entry in forgeTrainingItems('vehicle_proficiency').slice(0,3)" :key="'preview-vehicle_proficiency-'+entry.name">
              <span class="sb-forge-training-picked-chip"><span class="sb-forge-training-picked-chip-name" x-text="entry.name"></span>
                <template x-for="source in forgeTrainingSources('vehicle_proficiency',entry.name)" :key="'prev-source-'+entry.name+source">
                  <span class="sb-forge-training-origin" :class="source==='background'?'is-background':'is-class'" x-text="forgeTrainingSourceLabel(source)"></span>
                </template>
              </span>
            </template>
            <span class="sb-forge-training-picked-chip" x-show="forgeTrainingCount('vehicle_proficiency')>3" x-text="'+'+(forgeTrainingCount('vehicle_proficiency')-3)"></span>
          </div>
          <div class="sb-forge-training-accordion-panel" id="forge-training-panel-vehicle_proficiency" :inert="!forgeTrainingSectionOpen('vehicle_proficiency')">
            <div class="sb-forge-training-accordion-inner"><div class="training-v3-editor-content"><div class="training-v2-options">
            @foreach (['Veículos Terrestres','Veículos Aquáticos','Veículos Aéreos'] as $option)
              <button type="button" class="training-v2-option" :class="{'active':forgeTrainingHas('vehicle_proficiency', @js($option))}"
                @click="forgeTrainingToggle('vehicle_proficiency', @js($option))"><span class="training-v2-check">✓</span>{{ $option }}
                <span class="sb-forge-training-option-selected" x-show="forgeTrainingHas('vehicle_proficiency',@js($option))" x-cloak>
                  <template x-for="source in forgeTrainingSources('vehicle_proficiency',@js($option))" :key="'source-'+@js($option)+source">
                    <span class="sb-forge-training-origin" :class="source==='background'?'is-background':'is-class'" x-text="forgeTrainingSourceLabel(source)"></span>
                  </template></span>
              </button>
            @endforeach
          </div>
            <div class="training-v2-custom"><input class="training-v2-input" type="text" x-model="forgeTrainingDraft.vehicle_proficiency" maxlength="120" placeholder="Adicionar veículo específico" @keydown.enter.prevent="forgeTrainingAdd('vehicle_proficiency')">
              <button type="button" class="training-v2-add" @click="forgeTrainingAdd('vehicle_proficiency')">Adicionar</button></div>
            <div class="training-v2-roll-list" x-show="forgeTrainingItems('vehicle_proficiency').length" x-cloak>
              <template x-for="entry in forgeTrainingItems('vehicle_proficiency')" :key="'vehicle-'+entry.name">
                <div class="training-v2-roll-row"><span class="sb-forge-training-tagged-name"><span class="training-v2-roll-name" x-text="entry.name"></span>
                    <template x-for="source in forgeTrainingSources('vehicle_proficiency',entry.name)" :key="'vehicle-source-'+entry.name+source"><span class="sb-forge-training-origin" :class="source==='background'?'is-background':'is-class'" x-text="forgeTrainingSourceLabel(source)"></span></template>
                  </span>
                  <select class="sb-forge-training-ability" :value="entry.roll_ability || ''" @change="forgeTrainingSetAbility('vehicle_proficiency',entry.name,$event.target.value)" :aria-label="'Atributo de '+entry.name"><option value="">Automático</option>
                    @foreach ($forgeAbilityNames as $key => $name)<option value="{{ $key }}">{{ strtoupper(mb_substr($name,0,3)) }}</option>@endforeach
                  </select>
                  <button type="button" class="training-v2-remove" @click="forgeTrainingRemove('vehicle_proficiency',entry.name)" :aria-label="'Remover '+entry.name">×</button>
                </div>
              </template>
            </div>            </div></div>
          </div>
        </section>
        <section class="sb-forge-training-accordion" :class="{'is-open':forgeTrainingSectionOpen('skills')}">
          <button type="button" class="sb-forge-training-accordion-toggle" @click="forgeTrainingToggleSection('skills')" :aria-expanded="forgeTrainingSectionOpen('skills')" aria-controls="forge-training-panel-skills">
            <span class="sb-forge-training-accordion-title">Perícias e Expertise</span>
            <span class="sb-forge-training-accordion-meta"><span class="sb-forge-training-accordion-count" x-text="uniqueSkillCount"></span>
              <svg class="sb-forge-training-chevron" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="m6 9 6 6 6-6"/></svg>
            </span>
          </button>
          
          <div class="sb-forge-training-picked" x-show="!forgeTrainingSectionOpen('skills') && uniqueSkillCount>0" x-cloak>
            <template x-for="skill in forgeTrainingSelectedSkills().slice(0,3)" :key="'skill-preview-'+skill.key">
              <span class="sb-forge-training-picked-chip"><span class="sb-forge-training-picked-chip-name" x-text="skill.label"></span>
                <template x-for="source in forgeTrainingSkillSources(skill.key)" :key="'preview-skill-'+skill.key+source"><span class="sb-forge-training-origin" :class="source==='background'?'is-background':'is-class'" x-text="forgeTrainingSourceLabel(source)"></span></template>
              </span>
            </template>
            <span class="sb-forge-training-picked-chip" x-show="uniqueSkillCount>3" x-text="'+'+(uniqueSkillCount-3)"></span>
          </div>
          <div class="sb-forge-training-accordion-panel" id="forge-training-panel-skills" :inert="!forgeTrainingSectionOpen('skills')">
            <div class="sb-forge-training-accordion-inner"><div class="training-v3-editor-content">
            <div class="sb-forge-training-skill-groups">
              @foreach ([
                'strength' => ['label' => 'Força', 'short' => 'FOR', 'skills' => ['athletics']],
                'dexterity' => ['label' => 'Destreza', 'short' => 'DES', 'skills' => ['acrobatics','sleight_of_hand','stealth']],
                'intelligence' => ['label' => 'Inteligência', 'short' => 'INT', 'skills' => ['arcana','history','investigation','nature','religion']],
                'wisdom' => ['label' => 'Sabedoria', 'short' => 'SAB', 'skills' => ['animal_handling','insight','medicine','perception','survival']],
                'charisma' => ['label' => 'Carisma', 'short' => 'CAR', 'skills' => ['deception','intimidation','performance','persuasion']],
              ] as $skillGroup)
                <section class="sb-forge-training-skill-group" aria-label="Perícias de {{ $skillGroup['label'] }}">
                  <header class="sb-forge-training-skill-group-head">
                    <span class="sb-forge-training-skill-group-mark">{{ $skillGroup['short'] }}</span>
                    <strong>{{ $skillGroup['label'] }}</strong>
                    <span class="sb-forge-training-skill-group-count" x-text="@js($skillGroup['skills']).filter(key => skillTrainingLevel(key) !== 'none').length + '/' + {{ count($skillGroup['skills']) }}"></span>
                  </header>
                  <div class="sb-forge-training-skilled">
                    @foreach ($skillGroup['skills'] as $skillKey)
                      @php($skillLabel = $forgeBackgroundSkillOptions[$skillKey])
                      <label class="sb-forge-training-skill" :class="{'is-selected':skillTrainingLevel(@js($skillKey)) !== 'none','is-expertise':skillTrainingLevel(@js($skillKey)) === 'expertise'}">
                        <span class="sb-forge-training-skill-name">{{ $skillLabel }}
                          <template x-for="source in forgeTrainingSkillSources(@js($skillKey))" :key="'skill-source-'+@js($skillKey)+source">
                            <span class="sb-forge-training-origin" :class="source==='background'?'is-background':'is-class'" x-text="forgeTrainingSourceLabel(source)"></span>
                          </template>
                        </span>
                        <select :value="skillTrainingLevel(@js($skillKey))" @change="setSkillTrainingLevel(@js($skillKey),$event.target.value)" aria-label="Treinamento em {{ $skillLabel }}">
                          <option value="none">Nenhum</option><option value="proficient">Proficiência</option><option value="expertise">Expertise</option>
                        </select>
                      </label>
                    @endforeach
                  </div>
                </section>
              @endforeach
            </div>            </div></div>
          </div>
        </section>
        </div>
      </div>
      <footer class="training-v3-modal-footer"><span class="sb-forge-training-footer-note">Você poderá ajustar estas escolhas posteriormente na ficha.</span>
        <button type="button" class="training-v3-done" @click="closeForgeTraining()">Concluir</button>
      </footer>
    </article>
  </div>
</template>
