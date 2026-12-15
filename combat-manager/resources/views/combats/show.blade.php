<x-app-layout>

    <style>
        [x-cloak] { display: none !important; }
        main:has(.combats-show-page-scope),
        .py-12:has(.combats-show-page-scope),
        .max-w-7xl:has(.combats-show-page-scope),
        .sm\:px-6:has(.combats-show-page-scope),
        .lg\:px-8:has(.combats-show-page-scope) {
            padding: 0 !important;
            max-width: 100% !important;
            margin: 0 !important;
            height: 100vh;
            overflow: hidden;
        }
        header { display: none !important; }
        .custom-scrollbar::-webkit-scrollbar { width: 5px; height: 5px; }
        .custom-scrollbar::-webkit-scrollbar-track { background: transparent; }
        .custom-scrollbar::-webkit-scrollbar-thumb { background: #cdbb9f; border-radius: 999px; }
        .custom-scrollbar::-webkit-scrollbar-thumb:hover { background: #8c6239; }
        .custom-scrollbar { scrollbar-width: thin; scrollbar-color: #cdbb9f transparent; }

        /* V66.2.315 — decisão de reinício, isolada do painel de iniciativa. */
        #sb-initiative-restart-confirm[hidden] { display: none !important; }
        #sb-initiative-restart-confirm { position: fixed; z-index: 10000; inset: 0; display: flex;
            justify-content: center; align-items: center; padding: 18px; background: rgba(22,13,12,.65);
            backdrop-filter: blur(5px); font-family: Georgia, 'Times New Roman', serif; }
        .sb-initiative-restart-window { width: min(460px, 100%); overflow: hidden;
            background: #faf6ef; color: #5c3023; border: 1px solid #d5bda6; border-radius: 17px;
            box-shadow: 0 30px 75px rgba(24,12,10,.32), inset 0 1px rgba(255,255,255,.8); }
        .sb-initiative-restart-head { display:flex;align-items:center;justify-content:space-between;
            padding:19px 22px 15px;border-bottom:1px solid #e3d3c4; }
        .sb-initiative-restart-head strong { display:block;font-size:21px;line-height:1.12;color:#62271f; }
        .sb-initiative-restart-head small { display:block;font:800 9px/1.2 system-ui,sans-serif;
            color:#a07a60;letter-spacing:.13em;margin-bottom:5px;text-transform:uppercase; }
        .sb-initiative-restart-close { display:grid;place-items:center;flex:none;width:29px;height:29px;
            border:1px solid #ddccba;border-radius:9px;background:transparent;color:#885f4c;cursor:pointer;font:700 17px/1 system-ui,sans-serif; }
        .sb-initiative-restart-close:hover { background:#f0e5d8; }
        .sb-initiative-restart-body { padding:18px 22px 22px; }
        .sb-initiative-restart-body > p { margin:0 0 17px;font:500 13px/1.6 system-ui,sans-serif;color:#785b4b; }
        .sb-initiative-restart-options { display:grid;gap:9px; }
        .sb-initiative-restart-option { display:flex;align-items:center;gap:13px;width:100%;text-align:left;
            border:1px solid #d8c4b2;border-radius:12px;padding:14px 13px;background:#fffbf6;color:#653128;cursor:pointer;
            transition:background .18s,border-color .18s,transform .18s; }
        .sb-initiative-restart-option:hover, .sb-initiative-restart-option:focus-visible { background:#f5e8d9;
            border-color:#ad8469;transform:translateY(-1px);outline-offset:2px; }
        .sb-initiative-restart-option > span:first-child { display:grid;place-items:center;flex:none;width:31px;height:31px;
            border-radius:10px;background:#eee0d0;color:#8b5540;font:800 17px/1 Georgia,serif; }
        .sb-initiative-restart-option strong { display:block;font:750 14px/1.25 Georgia,serif; }
        .sb-initiative-restart-option small { display:block;margin-top:4px;font:500 10px/1.4 system-ui,sans-serif;color:#90715f; }
        .sb-initiative-restart-foot { margin:13px 0 0!important;font:500 10px/1.45 system-ui,sans-serif!important;color:#9b816e!important; }
        .sb-initiative-restart-error { margin-top:12px;padding:9px 11px;border:1px solid #d9a5a0;border-radius:9px;background:#f9eae6;color:#85362e;font:600 11px/1.5 system-ui,sans-serif; }
        .sb-initiative-restart-option:disabled,.sb-initiative-restart-close:disabled { opacity:.5;cursor:wait;transform:none; }
    </style>

    <div
        class="combats-show-page-scope flex h-screen w-full overflow-hidden bg-[#eee8dc] font-serif selection:bg-[#6b1d14] selection:text-[#f4f1e8]"
        x-data="{ openNpcModal: false, openPlayerModal: @js(request()->boolean('player_modal')) }"
        @keydown.escape.window="openNpcModal = false; openPlayerModal = false;"
    >
        <div id="combat-panels-wrapper" class="flex w-full flex-1 overflow-hidden">
            {{-- Área principal: NPCs. --}}
            <main id="combat-npc-panel-host" class="custom-scrollbar min-w-0 flex-1 overflow-y-auto p-6">
                @include('combats.components.npc.npc-panel')
            </main>
            {{-- Painel lateral: iniciativa. --}}
            <aside class="flex h-full w-[300px] shrink-0 flex-col border-l border-[#d8cebe] bg-[#f9f6f0] shadow-inner lg:w-[300px]">
                @include('combats.components.inciative.initiative-panel')
            </aside>
            {{-- Modal atualizado junto com os painéis pelo AJAX. --}}
            @include('combats.components.player.player-modal')
        </div>
        @include('combats.components.npc.npc-modal')
    </div>

    {{-- Estado atual de reinício; consultado na página completa, não no painel AJAX. --}}
    @php
        $restartHasPeople = \Illuminate\Support\Facades\DB::table('combat_players')
            ->where('combat_id', $combat->id)->whereNotNull('character_id')->exists();
        $restartHasExecution = \Illuminate\Support\Facades\DB::table('combat_runs')
            ->where('combat_id', $combat->id)->exists();
    @endphp
    <span id="sb-initiative-restart-state" hidden
          data-has-people="{{ $restartHasPeople ? '1' : '0' }}"
          data-has-execution="{{ $restartHasExecution ? '1' : '0' }}"></span>

    {{-- Modal persistente: a lista de iniciativa e atualizada via AJAX, mas este elemento nao. --}}
        <div id="sb-initiative-restart-confirm" hidden role="dialog" aria-modal="true"
             aria-labelledby="sb-initiative-restart-title">
            <div class="sb-initiative-restart-window">
                <div class="sb-initiative-restart-head">
                    <div><small>Reinício do encontro</small><strong id="sb-initiative-restart-title">Iniciativas existentes</strong></div>
                    <button class="sb-initiative-restart-close" type="button" data-restart-cancel aria-label="Fechar">×</button>
                </div>
                <div class="sb-initiative-restart-body">
                    <p>Já existem personagens com iniciativa neste combate. Como deseja iniciar o novo encontro?</p>
                    <div class="sb-initiative-restart-options">
                        <button type="button" class="sb-initiative-restart-option" data-restart-policy="keep">
                            <span>↻</span><span><strong>Manter iniciativas</strong>
                            <small>Reutilizar os valores registrados. Não solicitar novas rolagens aos participantes existentes.</small></span>
                        </button>
                        <button type="button" class="sb-initiative-restart-option" data-restart-policy="reroll">
                            <span>◇</span><span><strong>Rolar novamente</strong>
                            <small>Zerar a iniciativa anterior e enviar uma nova convocação para os jogadores elegíveis.</small></span>
                        </button>
                    </div>
                    <p class="sb-initiative-restart-foot">O registro do encontro encerrado permanece preservado.</p>
                    <p class="sb-initiative-restart-error" data-restart-error hidden role="alert"></p>
                </div>
            </div>
        </div>
        <script>
            (() => {
                // O painel de iniciativa é substituído por AJAX quando um encontro
                // é encerrado. Por isso o modal e seus listeners ficam FORA dele,
                // disponíveis desde a primeira abertura da tela.
                const modal = document.getElementById('sb-initiative-restart-confirm');
                if (!modal || window.__sbRestartDecisionInstalled) return;
                window.__sbRestartDecisionInstalled = true;
                const routePath = @json(parse_url(route('combats.start', $combat->id), PHP_URL_PATH));
                const errors = modal.querySelector('[data-restart-error]');
                const options = [...modal.querySelectorAll('[data-restart-policy]')];
                const close = modal.querySelector('[data-restart-cancel]');
                let formToSubmit = null;
                let previousFocus = null;
                let checking = false;
                let sending = false;

                const restartForm = (form) => {
                    if (!(form instanceof HTMLFormElement)) return false;
                    try {
                        if (new URL(form.action, location.href).pathname !== routePath) return false;
                        const submit = form.querySelector('button[type="submit"],input[type="submit"]');
                        const caption = submit?.textContent || submit?.value || '';
                        return /reiniciar/i.test(caption);
                    } catch (_) { return false; }
                };
                const setError = (message) => {
                    errors.textContent = message;
                    errors.hidden = false;
                };
                const open = (form) => {
                    formToSubmit = form;
                    previousFocus = document.activeElement;
                    errors.hidden = true;
                    modal.hidden = false;
                    options[0]?.focus();
                };
                const hide = () => {
                    if (sending || checking) return;
                    modal.hidden = true;
                    formToSubmit = null;
                    previousFocus?.focus?.();
                };
                const postStart = async (form, policy = null) => {
                    const body = new FormData(form);
                    if (policy !== null) body.set('initiative_policy', policy);
                    const response = await fetch(form.action, {
                        method: 'POST', body, credentials: 'same-origin',
                        headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' },
                    });
                    if (!response.ok) {
                        const payload = (response.headers.get('content-type') || '').includes('json')
                            ? await response.json().catch(() => ({})) : {};
                        const first = Object.values(payload.errors || {})[0];
                        throw new Error(payload.message || (Array.isArray(first) ? first[0] : null)
                            || `Erro HTTP ${response.status} ao reiniciar.`);
                    }
                    window.location.reload();
                };
                const decide = async (form) => {
                    if (checking || sending) return;
                    checking = true;
                    try {
                        // Consulta a página completa: o modal não depende do estado
                        // PHP antigo, gerado quando o combate ainda estava ativo.
                        const current = await fetch(window.location.href, {
                            cache: 'no-store', credentials: 'same-origin',
                            headers: { 'Accept': 'text/html', 'X-Requested-With': 'XMLHttpRequest' },
                        });
                        if (!current.ok) throw new Error('Não foi possível consultar os participantes do combate.');
                        const html = await current.text();
                        const doc = new DOMParser().parseFromString(html, 'text/html');
                        const state = doc.getElementById('sb-initiative-restart-state');
                        if (!state) throw new Error('Não foi possível confirmar os participantes. Atualize a página e tente novamente.');
                        if (state.dataset.hasPeople === '1' && state.dataset.hasExecution === '1') {
                            open(form);
                        } else {
                            sending = true;
                            await postStart(form);
                        }
                    } catch (error) {
                        open(form);
                        setError(error?.message || 'Falha ao consultar o encontro.');
                    } finally {
                        checking = false;
                        sending = false;
                    }
                };
                document.addEventListener('submit', (event) => {
                    if (!restartForm(event.target)) return;
                    event.preventDefault();
                    event.stopImmediatePropagation();
                    void decide(event.target);
                }, true);
                document.addEventListener('click', (event) => {
                    const button = event.target.closest?.('button[type="submit"],input[type="submit"]');
                    if (!button || !restartForm(button.form)) return;
                    event.preventDefault();
                    event.stopImmediatePropagation();
                    void decide(button.form);
                }, true);
                modal.addEventListener('click', async (event) => {
                    if (event.target === modal || event.target.closest('[data-restart-cancel]')) {
                        hide(); return;
                    }
                    const selected = event.target.closest('[data-restart-policy]');
                    if (!selected || !formToSubmit || sending || checking) return;
                    const policy = selected.dataset.restartPolicy;
                    if (!['keep', 'reroll'].includes(policy)) return;
                    sending = true;
                    options.forEach(button => { button.disabled = true; });
                    close.disabled = true;
                    errors.hidden = true;
                    try { await postStart(formToSubmit, policy); }
                    catch (error) { setError(error?.message || 'Falha ao reiniciar o encontro.'); }
                    finally {
                        sending = false;
                        options.forEach(button => { button.disabled = false; });
                        close.disabled = false;
                    }
                });
                document.addEventListener('keydown', (event) => {
                    if (event.key === 'Escape' && !modal.hidden) {
                        event.preventDefault(); hide();
                    }
                });
            })();
        </script>
</x-app-layout>
