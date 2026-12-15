<x-app-layout>

    @php
        $currentUserId =
            (int) auth()->id();

        $campaignCombats =
            $campaignCombats
            ?? collect();

        $pendingInvitations =
            $campaign->invitations
                ->where(
                    'status',
                    \App\Models\CampaignInvitation::STATUS_PENDING
                )
                ->values();

        $activeCharacters =
            $campaign->characters
                ->filter(
                    fn ($character) =>
                        (bool) $character->pivot->is_active
                )
                ->values();

        $restingCharacters =
            $campaign->characters
                ->reject(
                    fn ($character) =>
                        (bool) $character->pivot->is_active
                )
                ->values();

        $myCharacters =
            $campaign->characters
                ->filter(
                    fn ($character) =>
                        (int) $character->user_id
                        ===
                        $currentUserId
                )
                ->values();

        $myActiveCharacters =
            $myCharacters
                ->filter(
                    fn ($character) =>
                        (bool) $character->pivot->is_active
                )
                ->values();

        $partyCharacters =
            $activeCharacters
                ->filter(
                    fn ($character) =>
                        (int) $character->user_id
                        !==
                        $currentUserId
                )
                ->values();

        $charactersForMember =
            function ($member) use ($campaign) {
                return $campaign->characters
                    ->filter(
                        fn ($character) =>
                            (int) $character->user_id
                            ===
                            (int) $member->user_id
                    )
                    ->sortByDesc(
                        fn ($character) =>
                            (bool) $character->pivot->is_active
                    )
                    ->values();
            };

        $activeCharacterForMember =
            function ($member) use ($charactersForMember) {
                return $charactersForMember(
                    $member
                )
                    ->first(
                        fn ($character) =>
                            (bool) $character->pivot->is_active
                    );
            };

        $characterHpPercent =
            static function ($character): int {
                $combat =
                    $character->combat;

                $max =
                    max(
                        1,
                        (int) (
                            $combat?->max_hp
                            ?? 1
                        )
                        +
                        (int) (
                            $combat?->temporary_max_hp
                            ?? 0
                        )
                    );

                $current =
                    max(
                        0,
                        (int) (
                            $combat?->current_hp
                            ?? $max
                        )
                    );

                return max(
                    0,
                    min(
                        100,
                        (int) round(
                            ($current / $max)
                            * 100
                        )
                    )
                );
            };

        $characterHpLabel =
            static function ($character): string {
                $combat =
                    $character->combat;

                $max =
                    max(
                        1,
                        (int) (
                            $combat?->max_hp
                            ?? 1
                        )
                        +
                        (int) (
                            $combat?->temporary_max_hp
                            ?? 0
                        )
                    );

                $current =
                    max(
                        0,
                        (int) (
                            $combat?->current_hp
                            ?? $max
                        )
                    );

                return $current . '/' . $max;
            };
    @endphp

    <style>
        /* ============================================================
           SCROLLBARS — PALETA GLOBAL DA CAMPANHA
           ============================================================ */
        html,
        body,
        body * {
            scrollbar-width: thin;
            scrollbar-color: #a98569 #ece2d5;
        }

        html::-webkit-scrollbar,
        body::-webkit-scrollbar,
        body *::-webkit-scrollbar {
            width: 10px;
            height: 10px;
        }

        html::-webkit-scrollbar-track,
        body::-webkit-scrollbar-track,
        body *::-webkit-scrollbar-track {
            border-radius: 999px;
            background: #ece2d5;
            box-shadow: inset 0 0 0 1px rgba(205,187,159,.35);
        }

        html::-webkit-scrollbar-thumb,
        body::-webkit-scrollbar-thumb,
        body *::-webkit-scrollbar-thumb {
            min-height: 38px;
            border: 2px solid #ece2d5;
            border-radius: 999px;
            background: linear-gradient(180deg,#b48d70 0%,#987056 100%);
            box-shadow: inset 0 1px 0 rgba(255,255,255,.24);
        }

        html::-webkit-scrollbar-thumb:hover,
        body::-webkit-scrollbar-thumb:hover,
        body *::-webkit-scrollbar-thumb:hover {
            background: linear-gradient(180deg,#9b6f53 0%,#7e513d 100%);
        }

        html::-webkit-scrollbar-corner,
        body::-webkit-scrollbar-corner,
        body *::-webkit-scrollbar-corner {
            background: #ece2d5;
        }

        /* V66.2.344 — editor direto, sem desmontar a instância do master-shield. */
        .sb-campaign-master { box-sizing:border-box; padding:8px clamp(10px,1.4vw,24px) 12px; container-type:inline-size; --desk-gap:12px; --desk-font:17px; --desk-leading:30px; --desk-card-size:94px; }
        .sb-campaign-master > div { width:100%; max-width:none; }
        .sb-campaign-master section:has(> nav[aria-label="Ferramentas da campanha"]), .sb-campaign-master .sb-desk-shield { padding-right:0; margin-top:10px; min-height:0; }
        .sb-campaign-master nav[aria-label="Ferramentas da campanha"] { display:none!important; }
        .sb-desk-header { display:grid; grid-template-columns:minmax(0,1fr) minmax(0,auto) minmax(0,1fr); align-items:center; gap:12px; flex:none; min-height:48px; padding:3px 0 9px; border-bottom:1px solid #d8c7ab99; }
        .sb-desk-header h1 { margin:0; text-align:center; font:700 clamp(18px,2vw,24px)/1.2 Georgia,serif; letter-spacing:-.025em; color:#53150f; overflow:hidden; white-space:nowrap; text-overflow:ellipsis; max-width:30vw; }
        .sb-desk-tools,.sb-desk-actions { display:flex; align-items:center; gap:5px; min-width:0; overflow-x:auto; scrollbar-width:none; }
        .sb-desk-tools::-webkit-scrollbar,.sb-desk-actions::-webkit-scrollbar { display:none; }
        .sb-desk-actions { justify-content:flex-end; gap:6px; }
        .sb-desk-btn { display:inline-flex; align-items:center; justify-content:center; gap:6px; height:34px; padding:0 10px; border:1px solid #d8c7ab; border-radius:8px; background:#fffdf8; color:#76553f; font:700 11px/1 system-ui,sans-serif; white-space:nowrap; flex:none; transition:background .16s,border-color .16s,color .16s; }
        .sb-desk-btn:hover,.sb-desk-btn[aria-pressed=true] { background:#eadbc8; border-color:#b08c62; color:#53150f; }
        .sb-desk-btn svg { width:17px; height:17px; flex:none; }
        .sb-desk-btn.is-icon { width:34px; padding:0; }
        .sb-desk-btn.is-primary { background:#6b1d14; color:#fffaf2; border-color:#6b1d14; }
        .sb-desk-btn.is-primary:hover { background:#53150f; color:#fffaf2; border-color:#53150f; }
        .sb-desk-btn:disabled { opacity:.4; cursor:not-allowed; }
        .sb-desk-btn:focus-visible,.sb-desk-handle:focus-visible { outline:2px solid #9b6f53; outline-offset:2px; }
        .sb-desk-header .sb-desk-tools > .sb-desk-btn:not(:first-child) { background:transparent; border-color:transparent; padding-inline:9px; }
        .sb-desk-header .sb-desk-tools > .sb-desk-btn:not(:first-child):hover { background:#f8f3ea; border-color:#d8c7ab; }
        .sb-desk-header .sb-desk-tools > :first-child { margin-right:5px; }
        .sb-campaign-master[data-desk-labels="false"] .sb-desk-tool-label { display:none; }
        .sb-desk-error { font:600 11px/1.4 system-ui,sans-serif; color:#8d3024; padding:3px 0; }
        /* A barra de edição faz parte da página, sem backdrop ou modal. */
        .sb-desk-editbar { position:sticky; top:8px; z-index:18; display:flex; align-items:center; gap:12px; flex:none; margin-top:10px; padding:9px 12px; border:1px solid #bf9f7d; border-radius:14px; background:linear-gradient(180deg,#fff9f0 0%,#f5e8d5 100%); box-shadow:0 8px 24px rgba(83,21,15,.08), inset 0 1px 0 rgba(255,255,255,.75); min-width:0; }
        .sb-desk-editbar::before { content:''; width:9px; height:9px; border-radius:999px; background:#6b1d14; box-shadow:0 0 0 5px rgba(107,29,20,.10); flex:none; }
        .sb-desk-editbar-title { display:flex; gap:8px; align-items:center; color:#53150f; font:700 15px/1.2 Georgia,serif; white-space:nowrap; flex:none; }
        .sb-desk-editbar-title svg { width:16px; height:16px; color:#8a5f44; }
        .sb-desk-editbar-scroll { display:flex; align-items:center; gap:8px; min-width:0; flex:1; overflow-x:auto; padding:2px 4px; scrollbar-width:thin; }
        .sb-desk-editbar-end { display:flex; align-items:center; gap:6px; flex:none; }
        .sb-desk-editbar .sb-desk-btn { height:32px; padding:0 10px; }
        .sb-desk-editbar .sb-desk-btn.is-icon { width:32px; padding:0; }
        .sb-desk-control-group { display:flex; align-items:center; gap:7px; border-left:1px solid #d5bf9f; padding-left:10px; flex:none; }
        .sb-desk-scale { display:flex; align-items:center; gap:8px; font:700 11px/1 system-ui,sans-serif; color:#6f503a; white-space:nowrap; background:rgba(255,253,248,.78); border:1px solid #d9c4a4; border-radius:10px; padding:4px 8px; }
        .sb-desk-scale input { width:108px; accent-color:#6b1d14; }
        .sb-desk-scale output { min-width:28px; font-variant-numeric:tabular-nums; color:#53150f; text-align:center; }
        .sb-desk-stepper { display:inline-flex; align-items:center; gap:6px; }
        .sb-desk-mini { display:inline-flex; align-items:center; justify-content:center; width:24px; height:24px; border:1px solid #caae8b; border-radius:8px; background:#fffdf8; color:#6b1d14; font:800 13px/1 system-ui,sans-serif; box-shadow:0 1px 0 rgba(255,255,255,.7) inset; }
        .sb-desk-mini:hover { background:#eadbc8; border-color:#b08c62; color:#53150f; }
        .sb-desk-help { color:#7f634f; font:600 10px/1.2 system-ui,sans-serif; white-space:nowrap; }
        /* As duas seções originais continuam montadas. Apenas a distribuição CSS muda. */
        .sb-desk-workspace { position:relative; display:grid; grid-template-areas:"party note"; grid-template-columns:minmax(0,var(--desk-split,246px)) minmax(0,1fr); grid-template-rows:minmax(0,1fr); gap:var(--desk-gap); margin-top:0; min-width:0; min-height:0; flex:1 1 0%; align-items:stretch; }
        .sb-desk-workspace[data-dock="right"] { grid-template-areas:"note party"; grid-template-columns:minmax(0,1fr) minmax(0,var(--desk-split)); }
        .sb-desk-workspace[data-dock="top"] { grid-template-areas:"party" "note"; grid-template-columns:minmax(0,1fr); grid-template-rows:minmax(0,var(--desk-split)) minmax(0,1fr); }
        .sb-desk-workspace[data-dock="bottom"] { grid-template-areas:"note" "party"; grid-template-columns:minmax(0,1fr); grid-template-rows:minmax(0,1fr) minmax(0,var(--desk-split)); }
        .sb-desk-workspace[data-show-party="false"] { grid-template-areas:"note"; grid-template-columns:minmax(0,1fr); grid-template-rows:minmax(0,1fr); }
        .sb-desk-workspace[data-show-note="false"] { grid-template-areas:"party"; grid-template-columns:minmax(0,1fr); grid-template-rows:minmax(0,1fr); }
        .sb-desk-workspace[data-show-party="false"] > .sb-desk-party,.sb-desk-workspace[data-show-note="false"] > .sb-desk-notebook { display:none; }
        .sb-desk-workspace > .sb-desk-party,.sb-desk-workspace > .sb-desk-notebook { position:relative; min-width:0; min-height:0; overflow:hidden; display:flex; flex-direction:column; border:1px solid #d8c7ab99; border-radius:13px; transition:border-color .18s ease, box-shadow .18s ease, transform .18s ease, opacity .18s ease; }
        .sb-desk-workspace > .sb-desk-party { grid-area:party; padding:12px 9px 9px; background:#f5efe5; }
        .sb-desk-party::before { content:'Personagens'; font:700 15px/1.3 Georgia,serif; color:#53150f; padding:1px 3px 8px; border-bottom:1px solid #dfd1bd; margin-bottom:8px; flex:none; }
        .sb-desk-party > div { display:grid; grid-template-columns:repeat(var(--desk-columns,2),minmax(0,1fr)); align-content:start; align-items:start; justify-content:start; gap:10px; min-height:0; min-width:0; flex:1; padding:2px 2px 8px; overflow:auto; overscroll-behavior:contain; }
        .sb-desk-party > div > [role="button"] { width:min(100%,var(--desk-card-size)); height:auto; min-width:0; aspect-ratio:3/4; border-radius:10px; justify-self:center; }
        .sb-desk-party > div > div:not([role="button"]) { grid-column:1/-1; }
        .sb-desk-workspace:is([data-dock="top"],[data-dock="bottom"]) > .sb-desk-party,.sb-desk-workspace[data-show-note="false"] > .sb-desk-party { padding:6px 8px; }
        .sb-desk-workspace:is([data-dock="top"],[data-dock="bottom"]) > .sb-desk-party::before { display:none; }
        .sb-desk-workspace:is([data-dock="top"],[data-dock="bottom"]) > .sb-desk-party > div { display:flex; flex-direction:row; align-items:flex-start; gap:9px; min-height:0; padding:1px; overflow:auto; }
        .sb-desk-workspace:is([data-dock="top"],[data-dock="bottom"]) > .sb-desk-party > div > [role="button"] { width:var(--desk-card-size); height:auto; flex:none; }
        .sb-desk-workspace[data-show-note="false"] > .sb-desk-party > div { display:grid; grid-template-columns:repeat(auto-fill,minmax(min(100%,var(--desk-card-size)),1fr)); }
        .sb-desk-workspace > .sb-desk-notebook { grid-area:note; background:#fffdf8; border-color:#d8c7ab; box-shadow:0 3px 12px rgba(83,21,15,.035); align-self:start; justify-self:start; height:100%; width:100%; }
        .sb-desk-workspace:is([data-dock="left"],[data-dock="right"]) > .sb-desk-notebook { height:var(--desk-note-height,100%); }
        .sb-desk-workspace:is([data-dock="top"],[data-dock="bottom"]) > .sb-desk-notebook { width:var(--desk-note-width,100%); }
        .sb-desk-workspace[data-show-party="false"] > .sb-desk-notebook { width:var(--desk-note-width,100%); height:var(--desk-note-height,100%); }
        .sb-campaign-master[data-desk-focus="true"] .sb-desk-notebook { width:100%; height:100%; }
        .sb-desk-notebook > header { display:grid; grid-template-columns:minmax(0,1fr); align-items:center; gap:10px; padding:10px 16px; background:linear-gradient(180deg,#fffdfa 0%,#fbf3e8 100%); border-bottom:1px solid #eadbc8; }
        .sb-desk-notebook > header > :first-child { display:none !important; }
        .sb-desk-notebook > header > div { padding:0; min-width:0; gap:9px; }
        .sb-desk-notebook > header h3 { display:none; }
        .sb-desk-notebook > header > div:nth-child(2) > div > button { font-size:11px; padding:6px 12px; max-width:185px; border-radius:6px; }
        .sb-desk-notebook > header > div:nth-child(2) > button { width:30px; height:30px; border-radius:8px; }
        .sb-desk-notebook > div > div:has(> input[x-ref*="noteTitle"]) { padding:10px 22px; min-height:46px; }
        .sb-desk-notebook input[x-ref*="noteTitle"] { font-size:clamp(20px,1.6vw,26px); line-height:1.25; }
        .sb-desk-notebook textarea { box-sizing:border-box; font-size:var(--desk-font); line-height:var(--desk-leading); padding:14px 24px 24px; background-color:#fffdf8; background-image:repeating-linear-gradient(to bottom,transparent 0,transparent calc(var(--desk-leading) - 1px),rgba(176,140,98,.13) calc(var(--desk-leading) - 1px),rgba(176,140,98,.13) var(--desk-leading)); background-position:0 14px; background-attachment:local; }
        .sb-campaign-master[data-desk-lines="false"] .sb-desk-notebook textarea { background-image:none; }
        .sb-campaign-master[data-desk-compact="true"] .sb-desk-notebook > header { padding:5px 10px; gap:7px; }
        .sb-campaign-master[data-desk-compact="true"] .sb-desk-notebook > div > div:has(> input[x-ref*="noteTitle"]) { padding:6px 16px; min-height:38px; }
        .sb-desk-notebook[data-narrow="true"] > header { grid-template-columns:minmax(0,1fr); gap:6px; padding-block:7px; }
        /* Alças são DOM auxiliar; nunca recebem texto ou dados do Caderno. */
        .sb-desk-handle { display:none; touch-action:none; user-select:none; -webkit-user-select:none; }
        .sb-desk-workspace[data-edit="true"] > :is(.sb-desk-party,.sb-desk-notebook) { border-color:#a98569; outline:1px dashed #b08c6280; outline-offset:-4px; }
        .sb-desk-workspace[data-drag-owner="party"] > .sb-desk-party,.sb-desk-workspace[data-drag-owner="note"] > .sb-desk-notebook { border-color:#8f5f40; box-shadow:0 16px 32px rgba(83,21,15,.11); transform:translateY(-2px) scale(1.006); }
        .sb-desk-workspace[data-edit="true"] .sb-desk-move { display:flex; align-items:center; justify-content:center; gap:7px; height:28px; flex:none; width:100%; cursor:grab; border:0; border-bottom:1px solid #dfd1bd; background:linear-gradient(180deg,#f6ecdf 0%,#efe2d1 100%); color:#76553f; font:700 10px/1 system-ui,sans-serif; letter-spacing:.05em; }
        .sb-desk-workspace[data-edit="true"] .sb-desk-move:hover { background:#eadbc8; }
        .sb-desk-workspace[data-dragging="true"] .sb-desk-move { cursor:grabbing; }
        .sb-desk-move svg { width:14px; height:14px; }
        .sb-desk-workspace[data-edit="true"] .sb-desk-party::before { display:none; }
        .sb-desk-workspace[data-edit="true"] .sb-desk-party > div { padding-top:6px; }
        .sb-desk-workspace[data-edit="true"] .sb-desk-resize { position:absolute; z-index:12; display:flex; align-items:center; justify-content:center; background:transparent; border:0; padding:0; }
        .sb-desk-resize::after { content:''; display:block; width:4px; height:32px; border-radius:8px; background:#b08c62; box-shadow:0 0 0 2px #fffdf8; }
        .sb-desk-resize:hover::after,.sb-desk-workspace[data-resizing="true"] .sb-desk-resize::after { background:#6b1d14; }
        .sb-desk-resize[data-edge="left"],.sb-desk-resize[data-edge="right"] { top:50%; width:13px; height:64px; transform:translateY(-50%); cursor:ew-resize; }
        .sb-desk-resize[data-edge="left"] { left:0; } .sb-desk-resize[data-edge="right"] { right:0; }
        .sb-desk-resize[data-edge="top"],.sb-desk-resize[data-edge="bottom"] { left:50%; width:64px; height:13px; transform:translateX(-50%); cursor:ns-resize; }
        .sb-desk-resize[data-edge="top"] { top:0; } .sb-desk-resize[data-edge="bottom"] { bottom:0; }
        .sb-desk-resize:is([data-edge="top"],[data-edge="bottom"])::after { width:32px; height:4px; }
        .sb-desk-workspace[data-show-party="false"] .sb-desk-resize[data-resize="split"],.sb-desk-workspace[data-show-note="false"] .sb-desk-resize[data-resize="split"],.sb-desk-workspace[data-show-party="true"]:is([data-dock="left"],[data-dock="right"]) .sb-desk-resize[data-resize="width"],.sb-desk-workspace[data-show-party="true"]:is([data-dock="top"],[data-dock="bottom"]) .sb-desk-resize[data-resize="height"] { display:none; }
        .sb-desk-workspace[data-dragging="true"],.sb-desk-workspace[data-resizing="true"] { user-select:none; }
        .sb-desk-drop { display:none; position:absolute; z-index:25; pointer-events:none; border:2px dashed #a98569; background:#eadbc8d8; border-radius:12px; align-items:center; justify-content:center; color:#53150f; font:700 13px/1.2 system-ui,sans-serif; text-align:center; opacity:0; transform:scale(.98); transition:opacity .15s ease, transform .15s ease; }
        .sb-desk-workspace[data-dragging="true"] .sb-desk-drop[data-edge] { display:flex; opacity:1; transform:scale(1); }
        .sb-desk-drop[data-edge="left"] { inset:0 auto 0 0; width:var(--desk-preview,25%); }
        .sb-desk-drop[data-edge="right"] { inset:0 0 0 auto; width:var(--desk-preview,25%); }
        .sb-desk-drop[data-edge="top"] { inset:0 0 auto 0; height:var(--desk-preview,25%); }
        .sb-desk-drop[data-edge="bottom"] { inset:auto 0 0 0; height:var(--desk-preview,25%); }
        @container (max-width:1100px) { .sb-desk-header .sb-desk-tool-label { display:none; } .sb-desk-header .sb-desk-btn { padding-inline:7px; } .sb-desk-header h1 { max-width:34vw; } .sb-desk-help { display:none; } }
        @container (max-width:690px) { .sb-desk-header { grid-template-columns:minmax(0,1fr) minmax(0,1fr); gap:5px; padding-bottom:5px; } .sb-desk-header h1 { grid-column:1/-1; grid-row:1; max-width:100%; font-size:18px; } .sb-desk-tools { grid-column:1; grid-row:2; gap:3px; } .sb-desk-actions { grid-column:2; grid-row:2; gap:3px; justify-content:flex-start; } .sb-desk-header .sb-desk-btn { height:30px; padding:0 6px; } .sb-desk-header .sb-desk-btn.is-icon { width:30px; } .sb-desk-header .sb-desk-invite-label { display:none; } .sb-desk-editbar { flex-wrap:wrap; gap:5px; padding:5px; } .sb-desk-editbar-scroll { order:3; flex-basis:100%; } .sb-desk-editbar-end { margin-left:auto; } .sb-desk-notebook textarea { padding-inline:14px; } }
        @media(max-height:700px) { .sb-campaign-master { padding-block:5px 8px; } .sb-desk-header { min-height:38px; padding-block:2px 5px; } .sb-desk-header .sb-desk-btn { height:30px; } .sb-campaign-master .sb-desk-shield { margin-top:6px; } }
        @media(prefers-reduced-motion:reduce) { .sb-desk-btn { transition:none; } }
    </style>

    <script>
        window.spellboundMasterDesk = function(userId, campaignId, enabled) {
            if (!enabled) return {};
            const key='spellbound:master-desk:v1:'+userId+':'+campaignId;
            const defaults={position:'left',rail:246,band:174,columns:2,font:17,cardSize:112,lines:true,compact:false,labels:true,noteHeight:100,noteWidth:100,showNotebook:true,showParty:true};
            const clamp=(v,min,max)=>Math.min(max,Math.max(min,v));
            const bounded=(v,min,max,fallback)=>Number.isFinite(Number(v))?clamp(Math.round(Number(v)),min,max):fallback;
            const bool=(v,fallback)=>typeof v==='boolean'?v:fallback;
            const normalize=(v={})=>{
                const p={position:['left','right','top','bottom'].includes(v.position)?v.position:defaults.position,
                    rail:bounded(v.rail,120,1800,defaults.rail),band:bounded(v.band,72,1200,defaults.band),
                    columns:bounded(v.columns,1,5,defaults.columns),font:bounded(v.font,14,23,defaults.font),cardSize:bounded(v.cardSize,56,220,defaults.cardSize),
                    noteHeight:bounded(v.noteHeight,20,100,100),noteWidth:bounded(v.noteWidth,20,100,100),
                    lines:bool(v.lines,true),compact:bool(v.compact,false),labels:bool(v.labels,true),showNotebook:bool(v.showNotebook,true),showParty:bool(v.showParty,true)};
                if(!p.showNotebook&&!p.showParty)p.showNotebook=true;
                return p;
            };
            const labels={left:'Esquerda',right:'Direita',top:'Superior',bottom:'Inferior'};
            const opposite={left:'right',right:'left',top:'bottom',bottom:'top'};
            const arrows={ArrowLeft:'left',ArrowRight:'right',ArrowUp:'top',ArrowDown:'bottom'};
            const horizontal=d=>d==='left'||d==='right';
            let workspace=null,party=null,note=null,preview=null,observer=null,gesture=null,snapshot=null,originalFocus=false;
            const handles=[];
            return {
                deskPrefs:{...defaults},deskEditing:false,deskFocus:false,deskError:'',deskStorageWarning:false,
                init(){
                    try{const stored=JSON.parse(localStorage.getItem(key)||'{}')||{};this.deskPrefs=normalize(stored);}
                    catch(e){this.deskStorageWarning=true;}
                    this.$nextTick(()=>this.deskBindWorkspace());
                },
                destroy(){this.deskAbortGesture();observer?.disconnect();observer=null;},
                get deskStyle(){const p=this.deskPrefs;return '--desk-columns:'+p.columns+';--desk-font:'+p.font+'px;--desk-leading:'+Math.round(p.font*1.76)+'px;--desk-card-size:'+p.cardSize+'px';},
                deskSave(){this.deskPrefs=normalize(this.deskPrefs);try{localStorage.setItem(key,JSON.stringify(this.deskPrefs));this.deskStorageWarning=false;}catch(e){this.deskStorageWarning=true;}},
                deskBindWorkspace(){
                    if(workspace?.isConnected)return true;
                    const nav=this.$root.querySelector('nav[aria-label="Ferramentas da campanha"]');
                    const shield=nav?.parentElement;
                    const candidate=shield&&Array.from(shield.children).find(el=>el.tagName==='DIV'&&Array.from(el.children).filter(c=>c.tagName==='SECTION').length===2&&el.querySelector('textarea'));
                    if(!candidate){this.deskError='Não foi possível localizar os painéis da mesa.';return false;}
                    const sections=Array.from(candidate.children).filter(el=>el.tagName==='SECTION');
                    note=sections.find(el=>el.querySelector('textarea'));party=sections.find(el=>el!==note);
                    if(!note||!party){this.deskError='Não foi possível localizar o Caderno e os personagens.';return false;}
                    this.deskError='';workspace=candidate;shield.classList.add('sb-desk-shield');workspace.classList.add('sb-desk-workspace');party.classList.add('sb-desk-party');note.classList.add('sb-desk-notebook');
                    handles.length=0;
                    const addHandle=(panel,kind,owner,edge)=>{
                        const button=document.createElement('button');button.type='button';button.className='sb-desk-handle '+(kind==='move'?'sb-desk-move':'sb-desk-resize');
                        button.dataset.owner=owner;if(edge)button.dataset.edge=edge;
                        if(kind==='move'){
                            button.innerHTML='<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" aria-hidden="true"><path d="M9 5h.01M15 5h.01M9 12h.01M15 12h.01M9 19h.01M15 19h.01" stroke-width="3"/></svg><span>'+(owner==='party'?'Personagens':'Caderno')+'</span>';
                            button.title='Arraste para uma borda da mesa (ou use as setas)';button.setAttribute('aria-label','Mover '+(owner==='party'?'personagens':'caderno'));
                            panel.prepend(button);
                        }else{
                            button.dataset.resize=kind;button.title='Arraste para redimensionar';button.setAttribute('aria-label','Redimensionar '+(owner==='party'?'personagens':'caderno'));panel.append(button);
                        }
                        button.addEventListener('pointerdown',e=>this.deskStartGesture(e,kind,owner));
                        button.addEventListener('keydown',e=>this.deskHandleKey(e,kind,owner));
                        handles.push(button);return button;
                    };
                    addHandle(party,'move','party');addHandle(note,'move','note');
                    addHandle(party,'split','party','right');addHandle(note,'split','note','left');
                    addHandle(note,'height','note','bottom');addHandle(note,'width','note','right');
                    preview=document.createElement('div');preview.className='sb-desk-drop';preview.setAttribute('aria-hidden','true');workspace.append(preview);
                    if(typeof ResizeObserver!=='undefined'){
                        observer?.disconnect();observer=new ResizeObserver(()=>this.deskApply());observer.observe(workspace);observer.observe(note);
                    }
                    this.deskApply();return true;
                },
                deskLimits(d){
                    const size=horizontal(d)?workspace.clientWidth:workspace.clientHeight;
                    const gap=12, available=Math.max(1,size-gap);
                    const minNote=Math.min(horizontal(d)?280:150,Math.floor(available*.48));
                    const minParty=Math.min(horizontal(d)?120:62,Math.max(1,available-minNote));
                    return {min:minParty,max:Math.max(minParty,Math.min(available-minNote,Math.floor(available*.78))),available};
                },
                deskEffectiveDock(d=this.deskPrefs.position){return workspace&&workspace.clientWidth<690&&horizontal(d)?'top':d;},
                deskApply(){
                    if(!workspace?.isConnected)return;
                    const p=this.deskPrefs,d=this.deskEffectiveDock(),limits=this.deskLimits(d),split=clamp(horizontal(d)?p.rail:p.band,limits.min,limits.max);
                    workspace.dataset.dock=d;workspace.dataset.edit=String(this.deskEditing);workspace.dataset.showParty=String(p.showParty&&!this.deskFocus);workspace.dataset.showNote=String(p.showNotebook||this.deskFocus);
                    this.$root.style.setProperty('--desk-columns',String(p.columns));
                    this.$root.style.setProperty('--desk-font',p.font+'px');
                    this.$root.style.setProperty('--desk-leading',Math.round(p.font*1.76)+'px');
                    this.$root.style.setProperty('--desk-card-size',p.cardSize+'px');
                    workspace.style.setProperty('--desk-split',split+'px');
                    // Limite mínimo do editor; valores são relativos à célula disponível, não à janela inteira.
                    const onlyNote=workspace.dataset.showParty==='false';
                    const noteW=Math.max(1,onlyNote||!horizontal(d)?workspace.clientWidth:workspace.clientWidth-split-12);
                    const noteH=Math.max(1,onlyNote||horizontal(d)?workspace.clientHeight:workspace.clientHeight-split-12);
                    workspace.style.setProperty('--desk-note-width',Math.max(Math.min(280,noteW),noteW*p.noteWidth/100)/noteW*100+'%');
                    workspace.style.setProperty('--desk-note-height',Math.max(Math.min(150,noteH),noteH*p.noteHeight/100)/noteH*100+'%');
                    for(const h of handles){if(h.dataset.resize==='split')h.dataset.edge=h.dataset.owner==='party'?opposite[d]:d;}
                    note.dataset.narrow=String(note.clientWidth<570);
                },
                deskToggleEdit(){
                    if(this.deskEditing){this.deskFinish(true);return;}
                    if(!this.deskBindWorkspace())return;
                    snapshot={...this.deskPrefs};originalFocus=this.deskFocus;this.deskFocus=false;this.deskEditing=true;
                    this.deskApply();
                },
                deskFinish(save){
                    if(!this.deskEditing)return;
                    this.deskAbortGesture();
                    if(save)this.deskSave();else{this.deskPrefs=normalize(snapshot||defaults);this.deskFocus=originalFocus;}
                    snapshot=null;this.deskEditing=false;this.deskApply();
                },
                deskReset(){this.deskAbortGesture();this.deskPrefs={...defaults};this.deskApply();},
                deskSet(name,value){this.deskPrefs=normalize({...this.deskPrefs,[name]:value});this.deskApply();if(!this.deskEditing)this.deskSave();},
                deskStep(name,step,min,max){this.deskSet(name,clamp(Number(this.deskPrefs[name]??0)+step,min,max));},
                deskTogglePanel(name){
                    const other=name==='showParty'?'showNotebook':'showParty';
                    if(this.deskPrefs[name]&&!this.deskPrefs[other])return;
                    this.deskSet(name,!this.deskPrefs[name]);
                },
                deskToggleFocus(){if(this.deskEditing)return;this.deskFocus=!this.deskFocus;this.deskApply();},
                deskDock(edge,owner){
                    if(!labels[edge])return;
                    const d=owner==='note'?opposite[edge]:edge;
                    if(workspace.clientWidth<690&&horizontal(d))return;
                    this.deskSet('position',d);
                },
                deskCandidate(e){
                    const r=workspace.getBoundingClientRect();
                    const x=(e.clientX-r.left)/Math.max(1,r.width),y=(e.clientY-r.top)/Math.max(1,r.height);
                    if(x<0||x>1||y<0||y>1)return null;
                    const edges=workspace.clientWidth<690?[['top',y],['bottom',1-y]]:[['left',x],['right',1-x],['top',y],['bottom',1-y]];
                    edges.sort((a,b)=>a[1]-b[1]);return edges[0][1]<=.30?edges[0][0]:null;
                },
                deskStartGesture(e,kind,owner){
                    if(!this.deskEditing||gesture||e.button!==0||!e.isPrimary)return;
                    e.preventDefault();e.stopPropagation();
                    const target=e.currentTarget,d=workspace.dataset.dock,rect=note.getBoundingClientRect(),pRect=party.getBoundingClientRect();
                    const g={kind,owner,target,id:e.pointerId,d,startX:e.clientX,startY:e.clientY,old:{...this.deskPrefs},partySize:horizontal(d)?pRect.width:pRect.height,noteW:rect.width,noteH:rect.height,candidate:null};gesture=g;
                    const move=ev=>{if(gesture!==g||ev.pointerId!==g.id)return;ev.preventDefault();this.deskMoveGesture(ev,g);};
                    const finish=ev=>{if(gesture!==g||ev.pointerId!==g.id)return;ev.stopPropagation();if(ev.type==='pointerup'){this.deskMoveGesture(ev,g);if(kind==='move'&&g.candidate)this.deskDock(g.candidate,owner);this.deskEndGesture(false);}else this.deskEndGesture(true);};
                    g.cleanup=()=>{target.removeEventListener('pointermove',move);target.removeEventListener('pointerup',finish);target.removeEventListener('pointercancel',finish);target.removeEventListener('lostpointercapture',finish);};
                    target.addEventListener('pointermove',move);target.addEventListener('pointerup',finish);target.addEventListener('pointercancel',finish);target.addEventListener('lostpointercapture',finish);
                    try{target.setPointerCapture(e.pointerId);}catch(err){this.deskEndGesture(true);return;}
                    if(kind==='move'){workspace.dataset.dragging='true';workspace.dataset.dragOwner=owner;}else workspace.dataset.resizing='true';
                },
                deskMoveGesture(e,g){
                    const dx=e.clientX-g.startX,dy=e.clientY-g.startY;
                    if(g.kind==='move'){
                        g.candidate=Math.hypot(dx,dy)>7?this.deskCandidate(e):null;
                        if(g.candidate){
                            preview.dataset.edge=g.candidate;const partyEdge=g.owner==='note'?opposite[g.candidate]:g.candidate,lim=this.deskLimits(partyEdge);
                            const split=clamp(horizontal(partyEdge)?this.deskPrefs.rail:this.deskPrefs.band,lim.min,lim.max);
                            const size=g.owner==='note'?Math.max(1,lim.available-split):split;
                            preview.style.setProperty('--desk-preview',size+'px');preview.textContent=(g.owner==='party'?'Personagens':'Caderno')+' · '+labels[g.candidate];
                        }else preview.removeAttribute('data-edge');
                    }else if(g.kind==='split'){
                        const delta=horizontal(g.d)?dx:dy,sign=(g.d==='left'||g.d==='top')?1:-1,lim=this.deskLimits(g.d);
                        this.deskPrefs[horizontal(g.d)?'rail':'band']=Math.round(clamp(g.partySize+delta*sign,lim.min,lim.max));this.deskApply();
                    }else{
                        const vertical=g.kind==='height',size=vertical?workspace.clientHeight:workspace.clientWidth;
                        const available=Math.max(1,size);const value=(vertical?g.noteH+dy:g.noteW+dx)/available*100;
                        this.deskPrefs[vertical?'noteHeight':'noteWidth']=Math.round(clamp(value,20,100));this.deskApply();
                    }
                },
                deskEndGesture(cancel){
                    const g=gesture;if(!g)return;gesture=null;g.cleanup?.();
                    if(g.target.hasPointerCapture?.(g.id))g.target.releasePointerCapture(g.id);
                    if(cancel)this.deskPrefs=normalize(g.old);
                    if(workspace){delete workspace.dataset.dragging;delete workspace.dataset.dragOwner;delete workspace.dataset.resizing;preview?.removeAttribute('data-edge');this.deskApply();}
                },
                deskAbortGesture(){this.deskEndGesture(true);},
                deskHandleKey(e,kind,owner){
                    if(!this.deskEditing||!arrows[e.key])return;e.preventDefault();e.stopPropagation();
                    if(kind==='move'){this.deskDock(arrows[e.key],owner);return;}
                    if(kind==='split'){
                        const d=workspace.dataset.dock;if(horizontal(d)!==horizontal(arrows[e.key]))return;
                        const sign=(d==='left'||d==='top')?1:-1,delta=(e.key==='ArrowRight'||e.key==='ArrowDown')?12:-12,lim=this.deskLimits(d);
                        const current=horizontal(d)?party.getBoundingClientRect().width:party.getBoundingClientRect().height;
                        this.deskSet(horizontal(d)?'rail':'band',clamp(current+sign*delta,lim.min,lim.max));
                    }else{
                        if((kind==='width')!==horizontal(arrows[e.key]))return;
                        const prop=kind==='width'?'noteWidth':'noteHeight';this.deskSet(prop,this.deskPrefs[prop]+((e.key==='ArrowRight'||e.key==='ArrowDown')?5:-5));
                    }
                },
                deskOpenTool(name){
                    this.deskError='';
                    try{
                        const nav=this.$root.querySelector('nav[aria-label="Ferramentas da campanha"]');
                        const shield=nav&&window.Alpine?.$data(nav.parentElement);
                        if(!shield||typeof shield.openDrawer!=='function')throw new Error('As ferramentas da campanha ainda não estão disponíveis.');
                        shield.openDrawer(name==='shop'?'loot':name);
                        if(name==='shop'){shield.lootWorkspaceMode='shop';shield.lootActiveShopId=null;shield.shopActiveFolderId=null;}
                    }catch(error){this.deskError=error.message||'Não foi possível abrir a ferramenta.';}
                },
            };
        };
    </script>

    <div
        x-data="{
            ...window.spellboundMasterDesk({{ $currentUserId }}, {{ (int) $campaign->id }}, {{ $isOwner ? 'true' : 'false' }}),
            inviteOpen:
                false,

            optionsOpen:
                false,

            masterTab:
                'overview',

            playerTab:
                'overview',
        }"
        @if($isOwner)
            :style="deskStyle"
            :data-desk-lines="String(deskPrefs.lines)"
            :data-desk-compact="String(deskPrefs.compact)"
            :data-desk-labels="String(deskPrefs.labels)"
            :data-desk-focus="String(deskFocus)"
        @endif
        class="
            sb-campaign-scroll-theme
            bg-[#eee7dc]
            px-3
            sm:px-5
            lg:px-6

            {{
                $isOwner
                    ? 'sb-campaign-master h-[100dvh] overflow-hidden py-2'
                    : 'min-h-screen py-3'
            }}
        "
    >
        <div
            class="
                mx-auto
                max-w-[1480px]

                {{
                    $isOwner
                        ? 'flex h-full min-h-0 flex-col'
                        : ''
                }}
            "
        >
            @if(session('success'))
                <div
                    class="
                        mb-2
                        rounded-xl
                        border
                        border-[#cdbb9f]/70
                        bg-[#fffdf8]
                        px-4
                        py-3
                        text-sm
                        font-semibold
                        text-[#53150f]
                    "
                >
                    {{ session('success') }}
                </div>
            @endif


            @if($errors->any())
                <div
                    class="
                        mb-2
                        rounded-xl
                        border
                        border-[#b46a62]/45
                        bg-[#fff8f5]
                        px-4
                        py-3
                        text-sm
                        text-[#6b1d14]
                    "
                >
                    {{ $errors->first() }}
                </div>
            @endif


            {{-- ============================================================
                 CAMPANHA — BARRA MÍNIMA
            ============================================================= --}}
            @if($isOwner)
                <div class="sb-desk-header">
                    <div class="sb-desk-tools" aria-label="Ferramentas do Mestre">
                        <a class="sb-desk-btn is-icon" href="{{ route('campaigns.index') }}" title="Voltar para Campanhas" aria-label="Voltar para Campanhas"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.65" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M19 12H5m7-7-7 7 7 7"/></svg></a>
                        <button type="button" class="sb-desk-btn" x-on:click="deskOpenTool('sheets')" title="Fichas" aria-label="Fichas"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.65" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M7 3h8l4 4v14H7zM15 3v5h4M10 12h6m-6 4h6"/></svg><span class="sb-desk-tool-label">Fichas</span></button>
                        <button type="button" class="sb-desk-btn" x-on:click="deskOpenTool('loot')" title="Espólios" aria-label="Espólios"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.65" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 9h16v11H4zM7 9V5h10v4M4 13h16m-10 0v3h4v-3"/></svg><span class="sb-desk-tool-label">Espólios</span></button>
                        <button type="button" class="sb-desk-btn" x-on:click="deskOpenTool('shop')" title="Lojas" aria-label="Lojas"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.65" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 9l2-5h12l2 5M4 9v3a3 3 0 006 0 3 3 0 006 0 2 2 0 004 0V9M6 15v5h12v-5m-9 5v-4h6v4"/></svg><span class="sb-desk-tool-label">Lojas</span></button>
                        <button type="button" class="sb-desk-btn" x-on:click="deskOpenTool('combats')" title="Combates" aria-label="Combates"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.65" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 4l14 15m0-15L5 19m-2-4 5 5m8-17 5 5M3 8l5-5m8 17 5-5"/></svg><span class="sb-desk-tool-label">Combates</span></button>
                    </div>
                    <h1 title="{{ $campaign->name }}">{{ $campaign->name }}</h1>
                    <div class="sb-desk-actions">
                        <button type="button" class="sb-desk-btn is-icon" x-on:click="deskToggleFocus()" :disabled="deskEditing" :aria-pressed="deskFocus" title="Modo de escrita" aria-label="Modo de escrita"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.65" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M8 4H4v4m12-4h4v4M4 16v4h4m12-4v4h-4"/></svg></button>
                        <button type="button" class="sb-desk-btn is-icon" x-on:click="deskToggleEdit()" :aria-pressed="deskEditing" title="Editar disposição da mesa" aria-label="Editar disposição da mesa"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.65" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 3h9l4 4v4M14 3v5h4M5 3v18h8M8 11h4M8 15h3"/><path d="M20.8 12.2a4 4 0 0 0-5.1 5.1l-3.5 3.5 1.8 1.8 3.5-3.5a4 4 0 0 0 4.9-5.3l-2.5 2.5-1.7-1.7z"/></svg></button>
                        <a class="sb-desk-btn" href="{{ route('master.campaign.settings.index', $campaign) }}" title="Regras e configurações da mesa" aria-label="Regras e configurações da mesa"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.65" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="3"/><path d="M12 2v3m0 14v3M2 12h3m14 0h3M5 5l2 2m10 10 2 2M19 5l-2 2M7 17l-2 2"/><circle cx="12" cy="12" r="7"/></svg><span class="sb-desk-tool-label">Regras</span></a>
                        <button type="button" class="sb-desk-btn is-primary" x-on:click="inviteOpen = true" title="Convidar" aria-label="Convidar"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.65" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 5v14M5 12h14"/></svg><span class="sb-desk-invite-label">Convidar</span></button>
                    </div>
                </div>
                <p x-show="deskError" x-cloak class="sb-desk-error" role="alert" x-text="deskError"></p>
                <div x-show="deskEditing" x-cloak class="sb-desk-editbar" role="toolbar" aria-label="Editar disposição da mesa" x-on:keydown.escape.window="if (deskEditing) deskFinish(false)">
                    <div class="sb-desk-editbar-title"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true"><rect x="3" y="4" width="18" height="16" rx="2"/><path d="M10 4v16"/></svg>Editar disposição</div>
                    <div class="sb-desk-editbar-scroll">
                        <span class="sb-desk-help">Arraste os painéis, puxe as bordas e ajuste os controles.</span>
                        <div class="sb-desk-control-group">
                            <button type="button" class="sb-desk-btn" :aria-pressed="deskPrefs.showParty" :disabled="deskPrefs.showParty && !deskPrefs.showNotebook" x-on:click="deskTogglePanel('showParty')" title="Mostrar ou ocultar personagens">Personagens</button>
                            <button type="button" class="sb-desk-btn" :aria-pressed="deskPrefs.showNotebook" :disabled="deskPrefs.showNotebook && !deskPrefs.showParty" x-on:click="deskTogglePanel('showNotebook')" title="Mostrar ou ocultar o caderno">Caderno</button>
                        </div>
                        <div class="sb-desk-control-group" x-show="deskPrefs.showParty">
                            <label class="sb-desk-scale" title="Tamanho dos retratos"><span>Retratos</span><div class="sb-desk-stepper"><button type="button" class="sb-desk-mini" x-on:click="deskStep('cardSize',-8,56,220)">−</button><input type="range" min="56" max="220" step="2" :value="deskPrefs.cardSize" x-on:input="deskSet('cardSize',Number($event.target.value))" aria-label="Tamanho dos retratos"><button type="button" class="sb-desk-mini" x-on:click="deskStep('cardSize',8,56,220)">+</button></div><output x-text="deskPrefs.cardSize"></output></label>
                            <label class="sb-desk-scale"><span>Colunas</span><div class="sb-desk-stepper"><button type="button" class="sb-desk-mini" x-on:click="deskStep('columns',-1,1,5)">−</button><output x-text="deskPrefs.columns"></output><button type="button" class="sb-desk-mini" x-on:click="deskStep('columns',1,1,5)">+</button></div></label>
                        </div>
                        <div class="sb-desk-control-group" x-show="deskPrefs.showNotebook">
                            <label class="sb-desk-scale"><span>Texto</span><div class="sb-desk-stepper"><button type="button" class="sb-desk-mini" x-on:click="deskStep('font',-1,14,23)">−</button><input type="range" min="14" max="23" step="1" :value="deskPrefs.font" x-on:input="deskSet('font',Number($event.target.value))" aria-label="Tamanho do texto"><button type="button" class="sb-desk-mini" x-on:click="deskStep('font',1,14,23)">+</button></div><output x-text="deskPrefs.font"></output></label>
                            <button type="button" class="sb-desk-btn" :aria-pressed="deskPrefs.lines" x-on:click="deskSet('lines',!deskPrefs.lines)">Linhas</button>
                        </div>
                        <div class="sb-desk-control-group"><button type="button" class="sb-desk-btn" :aria-pressed="deskPrefs.compact" x-on:click="deskSet('compact',!deskPrefs.compact)">Compacto</button><button type="button" class="sb-desk-btn" :aria-pressed="deskPrefs.labels" x-on:click="deskSet('labels',!deskPrefs.labels)">Rótulos</button></div>
                    </div>
                    <div class="sb-desk-editbar-end"><button type="button" class="sb-desk-btn is-icon" x-on:click="deskReset()" title="Restaurar disposição padrão" aria-label="Restaurar disposição padrão"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 11a9 9 0 1 1 3 7M3 5v6h6"/></svg></button><button type="button" class="sb-desk-btn" x-on:click="deskFinish(false)">Cancelar</button><button type="button" class="sb-desk-btn is-primary" x-on:click="deskFinish(true)">Concluir</button></div>
                </div>
                <p x-show="deskStorageWarning" x-cloak class="sb-desk-error" role="status">O navegador não permitiu salvar a disposição. As alterações valem para esta sessão.</p>
            @else
            <section
                class="
                    flex
                    h-10
                    shrink-0
                    items-center
                    gap-2
                    border-b
                    border-[#cdbb9f]/45
                    px-0.5
                "
            >
                <a
                    href="{{ route('campaigns.index') }}"
                    class="
                        flex
                        h-7
                        w-7
                        shrink-0
                        items-center
                        justify-center
                        rounded-lg
                        border
                        border-[#cdbb9f]/55
                        bg-[#fffdf8]
                        text-[11px]
                        font-black
                        text-[#6b1d14]
                        transition
                        hover:bg-[#eadbc8]
                    "
                    title="Voltar para Campanhas"
                >
                    ←
                </a>

                <h1
                    class="
                        min-w-0
                        flex-1
                        truncate
                        font-serif
                        text-[15px]
                        font-black
                        leading-none
                        text-[#53150f]
                    "
                >
                    {{ $campaign->name }}
                </h1>

                @if($isOwner)
                    <button
                        type="button"
                        x-on:click="
                            inviteOpen =
                                true
                        "
                        class="
                            inline-flex
                            h-7
                            shrink-0
                            items-center
                            rounded-lg
                            bg-[#6b1d14]
                            px-2.5
                            text-[7px]
                            font-black
                            uppercase
                            tracking-[0.07em]
                            text-[#fffaf2]
                            transition
                            hover:bg-[#53150f]
                        "
                    >
                        + Convidar
                    </button>
                @endif
            </section>


            @endif

            {{-- ============================================================
                 TELA DO MESTRE
            ============================================================= --}}
            @if($isOwner)

                @include(
                    'campaigns.components.master-shield',
                    [
                        'campaign' => $campaign,
                        'campaignCombats' => $campaignCombats,
                        'masterShieldInitial' => $masterShieldInitial,
                    ]
                )


            {{-- ============================================================
                 TELA DO PLAYER
            ============================================================= --}}
            @else

                <nav
                    class="
                        mt-6
                        flex
                        gap-1
                        overflow-x-auto
                        rounded-2xl
                        border
                        border-[#cdbb9f]/55
                        bg-[#fffdf8]
                        p-1.5
                        shadow-sm
                    "
                >
                    <button
                        type="button"
                        class="
                            shrink-0
                            rounded-xl
                            bg-[#6b1d14]
                            px-4
                            py-2.5
                            text-[9px]
                            font-black
                            uppercase
                            tracking-[0.10em]
                            text-[#fffaf2]
                        "
                    >
                        Visão geral
                    </button>

                    <button
                        type="button"
                        disabled
                        class="
                            shrink-0
                            cursor-not-allowed
                            rounded-xl
                            px-4
                            py-2.5
                            text-[9px]
                            font-black
                            uppercase
                            tracking-[0.10em]
                            text-[#a89483]
                        "
                    >
                        Mensagens
                        <span class="ml-1 text-[7px]">
                            · em breve
                        </span>
                    </button>
                </nav>

                <div
                    class="
                        mt-6
                        grid
                        gap-6
                        xl:grid-cols-[minmax(0,1fr)_340px]
                    "
                >
                    <main
                        class="
                            min-w-0
                            space-y-6
                        "
                    >
                        {{-- MINHA PERSONAGEM --}}
                        <section
                            class="
                                rounded-2xl
                                border
                                border-[#b08c62]/35
                                bg-[#fffdf8]
                                p-5
                                shadow-sm
                            "
                        >
                            <div>
                                <p
                                    class="
                                        text-[8px]
                                        font-black
                                        uppercase
                                        tracking-[0.15em]
                                        text-[#8c6239]
                                    "
                                >
                                    Na Campanha
                                </p>

                                <h2
                                    class="
                                        mt-1
                                        font-serif
                                        text-2xl
                                        font-black
                                        text-[#53150f]
                                    "
                                >
                                    Meus personagens
                                </h2>
                            </div>

                            @if($myCharacters->isNotEmpty())
                                <div
                                    class="
                                        mt-5
                                        grid
                                        gap-3
                                        md:grid-cols-2
                                    "
                                >
                                    @foreach($myCharacters as $character)
                                        <article
                                            class="
                                                rounded-2xl
                                                border
                                                p-4
                                                transition

                                                {{
                                                    $character->pivot->is_active
                                                        ? 'border-[#b08c62]/60 bg-[linear-gradient(145deg,#fffdf8_0%,#f3e4d2_100%)] shadow-sm'
                                                        : 'border-[#d8cec0]/60 bg-[#f3efe9] opacity-60 grayscale-[35%]'
                                                }}
                                            "
                                        >
                                            <div
                                                class="
                                                    flex
                                                    items-center
                                                    gap-4
                                                "
                                            >
                                                <div
                                                    class="
                                                        flex
                                                        h-20
                                                        w-20
                                                        shrink-0
                                                        items-center
                                                        justify-center
                                                        overflow-hidden
                                                        rounded-2xl
                                                        border
                                                        border-[#cdbb9f]
                                                        bg-[#eadbc8]
                                                        font-serif
                                                        text-2xl
                                                        font-black
                                                        text-[#53150f]
                                                    "
                                                >
                                                    @if($character->image_path)
                                                        <img
                                                            src="{{ asset('storage/' . $character->image_path) }}"
                                                            alt=""
                                                            class="
                                                                h-full
                                                                w-full
                                                                object-cover
                                                                object-top
                                                            "
                                                        >
                                                    @else
                                                        {{
                                                            mb_strtoupper(
                                                                mb_substr(
                                                                    $character->name,
                                                                    0,
                                                                    1
                                                                )
                                                            )
                                                        }}
                                                    @endif
                                                </div>

                                                <div
                                                    class="
                                                        min-w-0
                                                        flex-1
                                                    "
                                                >
                                                    <div
                                                        class="
                                                            flex
                                                            items-start
                                                            justify-between
                                                            gap-2
                                                        "
                                                    >
                                                        <div
                                                            class="
                                                                min-w-0
                                                            "
                                                        >
                                                            <h3
                                                                class="
                                                                    truncate
                                                                    font-serif
                                                                    text-xl
                                                                    font-black
                                                                    text-[#53150f]
                                                                "
                                                            >
                                                                {{ $character->name }}
                                                            </h3>

                                                            <p
                                                                class="
                                                                    mt-1
                                                                    truncate
                                                                    text-[9px]
                                                                    font-bold
                                                                    uppercase
                                                                    tracking-wider
                                                                    text-[#8c6239]
                                                                "
                                                            >
                                                                {{ $character->class_label }}
                                                            </p>
                                                        </div>

                                                        <span
                                                            class="
                                                                shrink-0
                                                                rounded-full
                                                                px-2
                                                                py-1
                                                                text-[8px]
                                                                font-black
                                                                uppercase
                                                                tracking-wider
                                                                {{
                                                                    $character->pivot->is_active
                                                                        ? 'bg-[#e8efe7] text-emerald-800'
                                                                        : 'bg-[#eee9e1] text-[#7d604d]'
                                                                }}
                                                            "
                                                        >
                                                            {{
                                                                $character->pivot->is_active
                                                                    ? 'Jogando agora'
                                                                    : 'Descansando'
                                                            }}
                                                        </span>
                                                    </div>

                                                    <div
                                                        class="
                                                            mt-3
                                                            flex
                                                            items-center
                                                            justify-between
                                                            gap-3
                                                            text-[9px]
                                                            font-black
                                                            text-[#7d604d]
                                                        "
                                                    >
                                                        <span>
                                                            PV
                                                        </span>

                                                        <span>
                                                            {{ $characterHpLabel($character) }}
                                                        </span>
                                                    </div>

                                                    <div
                                                        class="
                                                            mt-1.5
                                                            h-2
                                                            overflow-hidden
                                                            rounded-full
                                                            bg-[#ded6c9]
                                                        "
                                                    >
                                                        <div
                                                            class="
                                                                h-full
                                                                rounded-full
                                                                bg-emerald-600
                                                            "
                                                            style="
                                                                width:
                                                                    {{ $characterHpPercent($character) }}%;
                                                            "
                                                        ></div>
                                                    </div>
                                                </div>
                                            </div>

                                            <div
                                                class="
                                                    mt-4
                                                    flex
                                                    flex-wrap
                                                    items-center
                                                    gap-2
                                                "
                                            >
                                                <a
                                                    href="{{ route('characters.show', [
                                                        'character' => $character,
                                                        'campaign_id' => $campaign->id,
                                                    ]) }}"
                                                    class="
                                                        rounded-lg
                                                        bg-[#6b1d14]
                                                        px-4
                                                        py-2.5
                                                        text-[9px]
                                                        font-black
                                                        uppercase
                                                        tracking-wider
                                                        text-[#fffaf2]
                                                        transition
                                                        hover:bg-[#53150f]
                                                    "
                                                >
                                                    Abrir ficha
                                                </a>

                                                @if(!$character->pivot->is_active)
                                                    <form
                                                        method="POST"
                                                        action="{{ route('campaigns.characters.update', [$campaign, $character]) }}"
                                                    >
                                                        @csrf
                                                        @method('PATCH')

                                                        <input
                                                            type="hidden"
                                                            name="is_active"
                                                            value="1"
                                                        >

                                                        <button
                                                            type="submit"
                                                            class="
                                                                rounded-lg
                                                                border
                                                                border-[#b08c62]/60
                                                                bg-[#eadbc8]
                                                                px-3
                                                                py-2
                                                                text-[8px]
                                                                font-black
                                                                uppercase
                                                                tracking-wider
                                                                text-[#6b1d14]
                                                                transition
                                                                hover:bg-[#dcc7ae]
                                                            "
                                                        >
                                                            Jogar agora
                                                        </button>
                                                    </form>
                                                @else
                                                    <span
                                                        class="
                                                            rounded-full
                                                            bg-emerald-100
                                                            px-2.5
                                                            py-1
                                                            text-[7px]
                                                            font-black
                                                            uppercase
                                                            tracking-wider
                                                            text-emerald-800
                                                        "
                                                    >
                                                        Na Party
                                                    </span>
                                                @endif

                                                <form
                                                    method="POST"
                                                    action="{{ route('campaigns.characters.destroy', [$campaign, $character]) }}"
                                                >
                                                    @csrf
                                                    @method('DELETE')

                                                    <button
                                                        type="submit"
                                                        class="
                                                            text-[9px]
                                                            font-black
                                                            text-[#8d5148]
                                                            hover:text-red-700
                                                        "
                                                    >
                                                        Remover
                                                    </button>
                                                </form>
                                            </div>
                                        </article>
                                    @endforeach
                                </div>
                            @else
                                <div
                                    class="
                                        mt-5
                                        rounded-2xl
                                        border
                                        border-dashed
                                        border-[#cdbb9f]
                                        bg-[#fbf8f1]
                                        px-5
                                        py-8
                                    "
                                >
                                    <h3
                                        class="
                                            font-serif
                                            text-lg
                                            font-black
                                            text-[#53150f]
                                        "
                                    >
                                        Escolha quem entra na campanha
                                    </h3>

                                    <p
                                        class="
                                            mt-1
                                            max-w-xl
                                            text-[11px]
                                            leading-5
                                            text-[#76553f]
                                        "
                                    >
                                        Nenhuma ficha sua está compartilhada aqui. A escolha é explícita e não libera seus outros personagens.
                                    </p>

                                    @if($availableCharacters->isNotEmpty())
                                        <form
                                            method="POST"
                                            action="{{ route('campaigns.characters.store', $campaign) }}"
                                            class="
                                                mt-4
                                                flex
                                                flex-col
                                                gap-2
                                                sm:flex-row
                                            "
                                        >
                                            @csrf

                                            <select
                                                name="character_id"
                                                required
                                                class="
                                                    min-w-0
                                                    flex-1
                                                    rounded-xl
                                                    border
                                                    border-[#cdbb9f]
                                                    bg-[#fffdf8]
                                                    px-3
                                                    py-2.5
                                                    text-sm
                                                    text-[#432c21]
                                                    focus:border-[#6b1d14]
                                                    focus:ring-[#6b1d14]/15
                                                "
                                            >
                                                <option value="">
                                                    Escolha um personagem
                                                </option>

                                                @foreach($availableCharacters as $character)
                                                    <option value="{{ $character->id }}">
                                                        {{ $character->name }} — {{ $character->class_label }}
                                                    </option>
                                                @endforeach
                                            </select>

                                            <button
                                                type="submit"
                                                class="
                                                    rounded-xl
                                                    bg-[#6b1d14]
                                                    px-5
                                                    py-2.5
                                                    text-[9px]
                                                    font-black
                                                    uppercase
                                                    tracking-wider
                                                    text-[#fffaf2]
                                                    transition
                                                    hover:bg-[#53150f]
                                                "
                                            >
                                                Compartilhar
                                            </button>
                                        </form>
                                    @else
                                        <p
                                            class="
                                                mt-4
                                                text-[10px]
                                                font-bold
                                                text-[#8c6239]
                                            "
                                        >
                                            Você não possui outra ficha disponível para compartilhar.
                                        </p>
                                    @endif
                                </div>
                            @endif
                        </section>


                        {{-- PARTY --}}
                        <section
                            class="
                                rounded-2xl
                                border
                                border-[#b08c62]/35
                                bg-[#fffdf8]
                                p-5
                                shadow-sm
                            "
                        >
                            <div
                                class="
                                    flex
                                    items-end
                                    justify-between
                                    gap-4
                                "
                            >
                                <div>
                                    <p
                                        class="
                                            text-[8px]
                                            font-black
                                            uppercase
                                            tracking-[0.15em]
                                            text-[#8c6239]
                                        "
                                    >
                                        Companheiros
                                    </p>

                                    <h2
                                        class="
                                            mt-1
                                            font-serif
                                            text-2xl
                                            font-black
                                            text-[#53150f]
                                        "
                                    >
                                        Party
                                    </h2>
                                </div>

                                <span
                                    class="
                                        rounded-full
                                        bg-[#eadbc8]
                                        px-2.5
                                        py-1
                                        text-[9px]
                                        font-black
                                        text-[#6b1d14]
                                    "
                                >
                                    {{ $partyCharacters->count() }}
                                </span>
                            </div>

                            <div
                                class="
                                    mt-6
                                    flex
                                    flex-wrap
                                    gap-x-9
                                    gap-y-10
                                "
                            >
                                @forelse($partyCharacters as $character)
                                    <article
                                        class="
                                            w-[160px]
                                            text-center
                                        "
                                    >
                                        <div
                                            class="
                                                mx-auto
                                                flex
                                                h-24
                                                w-24
                                                items-center
                                                justify-center
                                                overflow-hidden
                                                rounded-full
                                                border-[3px]
                                                border-[#cdbb9f]
                                                bg-[#eadbc8]
                                                font-serif
                                                text-2xl
                                                font-black
                                                text-[#53150f]
                                            "
                                        >
                                            @if($character->image_path)
                                                <img
                                                    src="{{ asset('storage/' . $character->image_path) }}"
                                                    alt=""
                                                    class="
                                                        h-full
                                                        w-full
                                                        object-cover
                                                        object-top
                                                    "
                                                >
                                            @else
                                                {{
                                                    mb_strtoupper(
                                                        mb_substr(
                                                            $character->name,
                                                            0,
                                                            1
                                                        )
                                                    )
                                                }}
                                            @endif
                                        </div>

                                        <h3
                                            class="
                                                mt-3
                                                truncate
                                                font-serif
                                                text-sm
                                                font-black
                                                text-[#53150f]
                                            "
                                        >
                                            {{ $character->name }}
                                        </h3>

                                        <div
                                            class="
                                                mx-auto
                                                mt-2.5
                                                h-2
                                                w-[130px]
                                                overflow-hidden
                                                rounded-full
                                                bg-[#ded6c9]
                                            "
                                        >
                                            <div
                                                class="
                                                    h-full
                                                    rounded-full
                                                    bg-emerald-600
                                                "
                                                style="
                                                    width:
                                                        {{ $characterHpPercent($character) }}%;
                                                "
                                            ></div>
                                        </div>

                                        <p
                                            class="
                                                mt-1.5
                                                text-[8px]
                                                font-black
                                                text-[#8c6239]
                                            "
                                        >
                                            {{ $characterHpLabel($character) }} PV
                                        </p>
                                    </article>
                                @empty
                                    <div
                                        class="
                                            w-full
                                            rounded-xl
                                            border
                                            border-dashed
                                            border-[#cdbb9f]
                                            px-5
                                            py-10
                                            text-center
                                            text-xs
                                            text-[#7d604d]
                                        "
                                    >
                                        Nenhum outro personagem ativo na Party ainda.
                                    </div>
                                @endforelse
                            </div>
                        </section>


                        {{-- COMPARTILHAR OUTRA FICHA --}}
                        @if($myCharacters->isNotEmpty() && $availableCharacters->isNotEmpty())
                            <section
                                class="
                                    rounded-2xl
                                    border
                                    border-[#cdbb9f]/55
                                    bg-[#f7f0e6]
                                    p-5
                                "
                            >
                                <h2
                                    class="
                                        font-serif
                                        text-lg
                                        font-black
                                        text-[#53150f]
                                    "
                                >
                                    Compartilhar outra ficha
                                </h2>

                                <form
                                    method="POST"
                                    action="{{ route('campaigns.characters.store', $campaign) }}"
                                    class="
                                        mt-4
                                        flex
                                        flex-col
                                        gap-2
                                        sm:flex-row
                                    "
                                >
                                    @csrf

                                    <select
                                        name="character_id"
                                        required
                                        class="
                                            min-w-0
                                            flex-1
                                            rounded-xl
                                            border
                                            border-[#cdbb9f]
                                            bg-[#fffdf8]
                                            px-3
                                            py-2.5
                                            text-sm
                                            text-[#432c21]
                                            focus:border-[#6b1d14]
                                            focus:ring-[#6b1d14]/15
                                        "
                                    >
                                        <option value="">
                                            Escolha um personagem
                                        </option>

                                        @foreach($availableCharacters as $character)
                                            <option value="{{ $character->id }}">
                                                {{ $character->name }} — {{ $character->class_label }}
                                            </option>
                                        @endforeach
                                    </select>

                                    <button
                                        type="submit"
                                        class="
                                            rounded-xl
                                            bg-[#6b1d14]
                                            px-5
                                            py-2.5
                                            text-[9px]
                                            font-black
                                            uppercase
                                            tracking-wider
                                            text-[#fffaf2]
                                            transition
                                            hover:bg-[#53150f]
                                        "
                                    >
                                        Compartilhar
                                    </button>
                                </form>
                            </section>
                        @endif
                    </main>


                    <aside
                        class="
                            space-y-6
                        "
                    >
                        <section
                            class="
                                rounded-2xl
                                border
                                border-[#b08c62]/35
                                bg-[#fffdf8]
                                p-5
                                shadow-sm
                            "
                        >
                            <p
                                class="
                                    text-[8px]
                                    font-black
                                    uppercase
                                    tracking-[0.15em]
                                    text-[#8c6239]
                                "
                            >
                                Mestre
                            </p>

                            <div
                                class="
                                    mt-3
                                    flex
                                    items-center
                                    gap-3
                                "
                            >
                                <div
                                    class="
                                        flex
                                        h-12
                                        w-12
                                        shrink-0
                                        items-center
                                        justify-center
                                        rounded-full
                                        bg-[#eadbc8]
                                        font-serif
                                        text-lg
                                        font-black
                                        text-[#53150f]
                                    "
                                >
                                    {{
                                        mb_strtoupper(
                                            mb_substr(
                                                $campaign->owner->name,
                                                0,
                                                1
                                            )
                                        )
                                    }}
                                </div>

                                <div
                                    class="
                                        min-w-0
                                    "
                                >
                                    <h2
                                        class="
                                            truncate
                                            font-serif
                                            text-base
                                            font-black
                                            text-[#53150f]
                                        "
                                    >
                                        {{ $campaign->owner->name }}
                                    </h2>

                                    <p
                                        class="
                                            mt-0.5
                                            text-[9px]
                                            text-[#8c6239]
                                        "
                                    >
                                        Mestre da campanha
                                    </p>
                                </div>
                            </div>
                        </section>


                        <section
                            class="
                                rounded-2xl
                                border
                                border-[#cdbb9f]/55
                                bg-[#f7f0e6]
                                p-5
                            "
                        >
                            <p
                                class="
                                    text-[8px]
                                    font-black
                                    uppercase
                                    tracking-[0.15em]
                                    text-[#8c6239]
                                "
                            >
                                Party na ficha
                            </p>

                            <p
                                class="
                                    mt-2
                                    text-[11px]
                                    leading-5
                                    text-[#76553f]
                                "
                            >
                                As interações detalhadas com os companheiros, Diário, Cutucar e Entregar Item ficam na gaveta Party da sua ficha.
                            </p>

                            @if($myActiveCharacters->isNotEmpty())
                                <a
                                    href="{{ route('characters.show', [
                                        'character' => $myActiveCharacters->first(),
                                        'campaign_id' => $campaign->id,
                                    ]) }}"
                                    class="
                                        mt-4
                                        inline-flex
                                        text-[9px]
                                        font-black
                                        uppercase
                                        tracking-wider
                                        text-[#6b1d14]
                                        hover:underline
                                    "
                                >
                                    Abrir minha ficha →
                                </a>
                            @endif
                        </section>
                    </aside>
                </div>

            @endif
        </div>


        {{-- ============================================================
             MODAL — CONVIDAR JOGADOR
        ============================================================= --}}
        @if($isOwner)
            <div
                x-show="
                    inviteOpen
                "
                x-cloak
                x-transition.opacity
                class="
                    fixed
                    inset-0
                    z-[180]
                    flex
                    items-center
                    justify-center
                    p-4
                "
            >
                <div
                    class="
                        absolute
                        inset-0
                        bg-black/90
                        backdrop-blur-[2px]
                    "
                    style="
                        background-color:
                            rgba(8, 6, 5, 0.88);
                    "
                    x-on:click="
                        inviteOpen = false
                    "
                ></div>

                <section
                    x-on:click.stop
                    class="
                        relative
                        z-10
                        w-full
                        max-w-md
                        overflow-hidden
                        rounded-2xl
                        border
                        border-[#cdbb9f]
                        bg-[#f4f1e8]
                        shadow-2xl
                    "
                >
                    <header
                        class="
                            border-b
                            border-[#cdbb9f]/65
                            bg-[#eadbc8]
                            px-5
                            py-4
                        "
                    >
                        <p
                            class="
                                text-[8px]
                                font-black
                                uppercase
                                tracking-[0.18em]
                                text-[#8c6239]
                            "
                        >
                            Campanha
                        </p>

                        <h2
                            class="
                                mt-1
                                font-serif
                                text-xl
                                font-black
                                text-[#53150f]
                            "
                        >
                            Convidar jogador
                        </h2>
                    </header>

                    <form
                        method="POST"
                        action="{{ route('campaigns.invitations.store', $campaign) }}"
                        class="
                            p-5
                        "
                    >
                        @csrf

                        <p
                            class="
                                text-[10px]
                                leading-5
                                text-[#76553f]
                            "
                        >
                            O convite adiciona o jogador à campanha, mas não libera nenhuma ficha automaticamente.
                        </p>

                        <label
                            class="
                                mt-4
                                block
                            "
                        >
                            <span
                                class="
                                    mb-1.5
                                    block
                                    text-[8px]
                                    font-black
                                    uppercase
                                    tracking-[0.14em]
                                    text-[#8c6239]
                                "
                            >
                                E-mail do usuário
                            </span>

                            <input
                                type="email"
                                name="email"
                                required
                                autofocus
                                class="
                                    w-full
                                    rounded-xl
                                    border
                                    border-[#cdbb9f]
                                    bg-[#fffdf8]
                                    px-3
                                    py-2.5
                                    text-sm
                                    text-[#432c21]
                                    focus:border-[#6b1d14]
                                    focus:ring-[#6b1d14]/15
                                "
                            >
                        </label>

                        <button
                            type="submit"
                            class="
                                mt-4
                                w-full
                                rounded-xl
                                bg-[#6b1d14]
                                px-4
                                py-3
                                text-[9px]
                                font-black
                                uppercase
                                tracking-[0.12em]
                                text-[#fffaf2]
                                transition
                                hover:bg-[#53150f]
                            "
                        >
                            Enviar convite
                        </button>
                    </form>
                </section>
            </div>
        @endif

        @if($isOwner)
            <section
                class="
                    mt-10
                    border-t
                    border-[#cdbb9f]/45
                    pt-5
                    text-right
                "
            >
                <a
                    href="{{ route('campaigns.destroy.confirm', $campaign) }}"
                    class="
                        text-[8px]
                        font-black
                        uppercase
                        tracking-[0.12em]
                        text-red-700
                        transition
                        hover:text-red-900
                        hover:underline
                    "
                >
                    Excluir campanha
                </a>
            </section>
        @endif
    </div>

</x-app-layout>