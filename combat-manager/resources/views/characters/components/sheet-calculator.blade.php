@props(['characterTheme' => 'spellbound'])

{{-- V66.2.289 — calculadora compacta, arraste total e hierarquia das janelas; cálculo, teclado e API de dados preservados. --}}
@once
    @push('styles')
        <style>
            /* Spellbound V66.2.288 — superfície integrada à ficha, 100% temática.
               Toda a paleta vem das variáveis da ficha; sem tons fixos de madeira/metal. */
            .sb-sheet-calculator{
                position:fixed;left:var(--sb-calc-x,86px);top:var(--sb-calc-y,238px);
                z-index:319;width:min(269px,100vw);max-height:100dvh;
                display:flex;flex-direction:column;overflow:hidden;pointer-events:auto;
                color:var(--theme-text-primary);font-family:system-ui,-apple-system,"Segoe UI",sans-serif;
                border:1px solid var(--theme-modal-border,var(--theme-border));border-radius:15px;
                background:var(--theme-modal-surface,var(--theme-surface-card));
                box-shadow:0 16px 40px rgba(0,0,0,.14),0 3px 11px rgba(0,0,0,.055);
                --sb-calc-surface:var(--theme-surface-card,var(--theme-modal-surface));
                --sb-calc-strong:var(--theme-text-strong,var(--theme-text-primary));
                --sb-calc-line:var(--theme-border-soft,var(--theme-border));
            }
            .sb-sheet-calculator *{box-sizing:border-box}
            /* A alça substitui completamente o cabeçalho, ícone e textos antigos. */
            .sb-sheet-calculator__head{
                position:relative;display:flex;align-items:center;justify-content:center;
                height:27px;min-height:27px;padding:0 9px;
                cursor:grab;touch-action:none;user-select:none;
            }
            .sb-sheet-calculator.is-moving .sb-sheet-calculator__head{cursor:grabbing}
            .sb-sheet-calculator__grip{
                width:28px;height:3px;border-radius:999px;
                background:var(--theme-border-strong,var(--theme-border));opacity:.58;
            }
            .sb-sheet-calculator__screen{
                flex:none;min-height:82px;margin:2px 10px 10px;padding:11px 12px 10px;
                border:1px solid var(--sb-calc-line);border-radius:11px;
                background:var(--theme-surface-raised,var(--sb-calc-surface));
                box-shadow:none;text-align:right;overflow:hidden;
            }
            .sb-sheet-calculator__formula{
                display:block;width:100%;min-height:20px;margin:0;padding:0;border:0;outline:0;
                background:transparent;color:var(--theme-text-secondary);text-align:right;
                font:600 12px/1.4 system-ui,sans-serif;font-variant-numeric:tabular-nums;
            }
            .sb-sheet-calculator__formula:focus-visible{
                box-shadow:inset 0 -1px var(--theme-input-focus,var(--theme-accent));
            }
            .sb-sheet-calculator__die-detail{
                display:block;min-height:14px;margin-top:5px;
                color:var(--theme-text-secondary);font:600 10px/1.45 system-ui,sans-serif;
                overflow-wrap:anywhere;
            }
            .sb-sheet-calculator__result{
                display:block;width:100%;margin-top:3px;overflow:hidden;text-overflow:ellipsis;
                white-space:nowrap;color:var(--sb-calc-strong);
                font:750 26px/1.12 Georgia,serif;font-variant-numeric:tabular-nums;
            }
            /* Teclas planas, separadas pelo próprio espaço — sem placa cinza ao fundo. */
            .sb-sheet-calculator__board{
                position:relative;margin:0 10px 10px;padding:0;
                border:0;border-radius:0;background:transparent;box-shadow:none;
            }
            .sb-sheet-calculator__keys{
                display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:6px;
            }
            .sb-sheet-calculator__key{
                position:relative;display:flex;align-items:center;justify-content:center;
                min-height:39px;padding:0 3px;border:1px solid var(--sb-calc-line);
                border-radius:9px;background:var(--sb-calc-surface);color:var(--sb-calc-strong);
                box-shadow:none;cursor:pointer;touch-action:manipulation;user-select:none;
                font:750 14px/1 system-ui,sans-serif;font-variant-numeric:tabular-nums;
                transition:background .17s ease,border-color .17s ease,transform .13s ease,color .17s ease;
            }
            .sb-sheet-calculator__key:hover{
                border-color:var(--theme-border-strong,var(--theme-border));
                background:var(--theme-card-hover,var(--theme-surface-raised));
            }
            .sb-sheet-calculator__key:active{transform:scale(.955)}
            .sb-sheet-calculator__key:focus-visible{
                outline:2px solid var(--theme-input-focus,var(--theme-accent));outline-offset:2px;
            }
            .sb-sheet-calculator__key.is-function{
                font-size:13px;font-weight:700;color:var(--theme-text-secondary);
            }
            .sb-sheet-calculator__key.is-dice{
                background:color-mix(in srgb,var(--theme-accent) 8%,var(--sb-calc-surface));
                color:var(--theme-accent-strong,var(--theme-accent));
            }
            .sb-sheet-calculator__key.is-operator{
                background:color-mix(in srgb,var(--theme-accent) 6%,var(--sb-calc-surface));
                color:var(--theme-accent-strong,var(--theme-accent));
            }
            .sb-sheet-calculator__key.is-dice:hover,.sb-sheet-calculator__key.is-operator:hover{
                background:color-mix(in srgb,var(--theme-accent) 13%,var(--sb-calc-surface));
            }
            .sb-sheet-calculator__key.is-enter{
                background:var(--theme-button-background,var(--theme-accent));
                border-color:var(--theme-accent-strong,var(--theme-accent));
                color:var(--theme-button-text,#fff);font-weight:800;
            }
            .sb-sheet-calculator__key.is-enter:hover{
                background:var(--theme-accent-strong,var(--theme-accent));
            }
            @media(max-height:580px){
                .sb-sheet-calculator__board{overflow-y:auto}
                .sb-sheet-calculator__key{min-height:34px}
                .sb-sheet-calculator__screen{min-height:70px;margin-bottom:8px}
            }
            @media(prefers-reduced-motion:reduce){
                .sb-sheet-calculator__key{transition:none!important}
            }

            /* V66.2.289 — ferramentas pertencem à ficha, não ao plano dos modais.
               Em particular o palco de dados tinha z-index:320!important, maior
               que as gavetas/loja. Restringimos as três superfícies ao plano da ficha. */
            body .sb-sheet-calculator{z-index:35!important}
            body .sb-dice-dock{z-index:34!important}
            body .sb-free-staged-field{z-index:36!important}
            /* V66.2.291 — Gavetas e loja devem cobrir as ferramentas, sem apagar
               os ícones no navegador nem a calculadora/bandeja na ficha de fundo.
               Mantemos z-index 34–36: o overlay é quem faz o escurecimento.
               Apenas o clique nas ferramentas é bloqueado enquanto a gaveta está ativa. */
            body.character-original-drawer-open .sb-sheet-calculator,
            body.character-original-drawer-open .sb-dice-dock,
            body.character-original-drawer-open .sb-free-staged-field,
            body.character-original-drawer-open [data-sb-tool="dice"],
            body.character-original-drawer-open [data-sb-tool="calculator"]{
                pointer-events:none!important;
            }
            /* V66.2.292 — os atalhos da navegação podem estar em um plano acima
               do backdrop das gavetas, portanto recebem o mesmo escurecimento
               visual da ficha. Não os escondemos nem alteramos as cores do tema. */
            body.character-original-drawer-open [data-sb-tool="dice"],
            body.character-original-drawer-open [data-sb-tool="calculator"] {
                opacity:.38!important;
                filter:brightness(.75) saturate(.6)!important;
                pointer-events:none!important;
                transition:opacity .18s ease, filter .18s ease;
            }
        </style>
    @endpush
    <script>
        (() => {
            let registered=false;
            const register=()=>{
                if(registered||!window.Alpine)return;
                registered=true;
                window.Alpine.data('spellboundSheetCalculator', () => ({
                open:false,
                expression:'',
                calculated:'0',
                justEvaluated:false,
                running:false,
                error:'',
                diceDetail:'',
                position:{x:520,y:116},
                drag:null,
                init(){
                    try {
                        const saved=JSON.parse(localStorage.getItem('sb-sheet-calculator-pos-v167')||'null');
                        if(saved && Number.isFinite(saved.x) && Number.isFinite(saved.y)) this.position={x:saved.x,y:saved.y};
                    }catch(_error){}
                },
                toggle(){this.open ? this.close() : this.show();},
                show(){
                    this.open=true;
                    window.dispatchEvent(new CustomEvent('spellbound:calc-state',{detail:{open:true}}));
                    this.$nextTick(()=>{this.clamp();this.$refs?.formula?.focus();});
                },
                close(){
                    if(!this.open)return;
                    this.open=false;
                    this.stopDrag();
                    window.dispatchEvent(new CustomEvent('spellbound:calc-state',{detail:{open:false}}));
                },
                positionStyle(){return `--sb-calc-x:${Math.round(this.position.x)}px;--sb-calc-y:${Math.round(this.position.y)}px`;},
                clamp(){
                    const el=this.$refs?.window;
                    // Usamos o tamanho REAL da calculadora compacta, sem margem artificial.
                    const w=el?.getBoundingClientRect().width||Math.min(269,window.innerWidth);
                    const h=el?.getBoundingClientRect().height||355;
                    const width=window.visualViewport?.width||window.innerWidth;
                    const height=window.visualViewport?.height||window.innerHeight;
                    const maxX=Math.max(0,width-w),maxY=Math.max(0,height-h);
                    this.position={
                        x:Math.max(0,Math.min(maxX,Number(this.position.x)||0)),
                        y:Math.max(0,Math.min(maxY,Number(this.position.y)||0)),
                    };
                },
                beginDrag(event){
                    if(event.pointerType==='mouse' && event.button!==0)return;
                    if(event.target.closest('button'))return;
                    this.drag={pointerId:event.pointerId,clientX:event.clientX,clientY:event.clientY,
                        x:this.position.x,y:this.position.y};
                },
                moveDrag(event){
                    if(!this.drag || event.pointerId!==this.drag.pointerId)return;
                    this.position={x:this.drag.x+event.clientX-this.drag.clientX,y:this.drag.y+event.clientY-this.drag.clientY};
                    this.clamp();
                },
                stopDrag(){
                    if(!this.drag)return;
                    this.drag=null;
                    try{localStorage.setItem('sb-sheet-calculator-pos-v167',JSON.stringify(this.position));}catch(_error){}
                },
                numberString(value){
                    if(!Number.isFinite(value))return 'Erro';
                    if(Math.abs(value)>1e13 || (Math.abs(value)<1e-7 && value!==0))return Number(value.toPrecision(9)).toString();
                    return new Intl.NumberFormat('pt-BR',{maximumFractionDigits:10,useGrouping:true}).format(Number(value.toPrecision(12)));
                },
                // Parser de aritmética simples, deliberadamente sem eval/Function.
                calculate(raw){
                    const text=String(raw||'').replace(/×/g,'*').replace(/÷/g,'/').replace(/\s/g,'');
                    if(!text || text.length>140)throw new Error('Expressão inválida');
                    const tokens=text.match(/(?:\d+(?:\.\d*)?|\.\d+)|[()+\-*/%]/g)||[];
                    if(tokens.join('')!==text)throw new Error('Expressão inválida');
                    let i=0;
                    function factor(){
                        const token=tokens[i];
                        if(token==='+'||token==='-'){i++;return (token==='-'?-1:1)*factor();}
                        let value;
                        if(token==='('){i++;value=expression();if(tokens[i]!==')')throw new Error('Parêntese incompleto');i++;}
                        else if(token!==undefined&&/^(?:\d+(?:\.\d*)?|\.\d+)$/.test(token)){value=Number(token);i++;}
                        else throw new Error('Expressão incompleta');
                        while(tokens[i]==='%'){value/=100;i++;}
                        return value;
                    }
                    function term(){
                        let value=factor();
                        while(tokens[i]==='*'||tokens[i]==='/'){
                            const op=tokens[i++],next=factor();
                            if(op==='/'&&next===0)throw new Error('Divisão por zero');
                            value=op==='*'?value*next:value/next;
                        }
                        return value;
                    }
                    function expression(){
                        let value=term();
                        while(tokens[i]==='+'||tokens[i]==='-'){
                            const op=tokens[i++],next=term();
                            value=op==='+'?value+next:value-next;
                        }
                        return value;
                    }
                    const result=expression();
                    if(i!==tokens.length||!Number.isFinite(result))throw new Error('Expressão inválida');
                    return Number(result.toPrecision(12));
                },
                preview(){
                    if(this.running)return ''; // Resultado aparece somente quando a API concluir.
                    if(this.error)return 'Erro';
                    if(this.justEvaluated)return this.calculated;
                    if(!this.expression)return '0';
                    if(/[dD]/.test(this.expression))return '';
                    try{return this.numberString(this.calculate(this.expression));}
                    catch(_error){return this.calculated;}
                },
                inputChanged(){
                    this.expression=String(this.expression||'').slice(0,140).replace(/[,]/g,'.').replace(/×/g,'*').replace(/÷/g,'/');
                    this.justEvaluated=false;
                    this.diceDetail='';
                    this.error='';
                },
                diceTokens(raw){
                    const text=String(raw||'').replace(/×/g,'*').replace(/÷/g,'/').replace(/,/g,'.').replace(/\s/g,'').toLowerCase();
                    if(!text||text.length>140)throw new Error('Expressão inválida.');
                    const tokens=text.match(/(?:\d*d\d+)|(?:\d+(?:\.\d*)?|\.\d+)|[()+\-*/%]/g)||[];
                    if(tokens.join('')!==text)throw new Error('Expressão inválida.');
                    return tokens;
                },
                async run(){
                    if(this.running)return;
                    this.error='';
                    this.diceDetail='';
                    const raw=String(this.expression||'').trim();
                    let tokens;
                    try {tokens=this.diceTokens(raw);}catch(error){this.error=error.message;return;}
                    const dice=tokens.map((token,index)=>({token,index,match:token.match(/^(\d*)d(\d+)$/)})).filter(entry=>entry.match);
                    // O limite de 20 dados físicos pertence à bandeja, não à calculadora.
                    // Aqui o usuário pode calcular grandes quantidades de dados (ex.: 100d10).
                    if(dice.some(entry=>!Number.isSafeInteger(Number(entry.match[1]||1)) || Number(entry.match[1]||1)<1 ||
                        ![4,6,8,10,12,20,100].includes(Number(entry.match[2])))){
                        this.error='Use dados d4, d6, d8, d10, d12, d20 ou d100.';return;
                    }
                    this.running=true;
                    try {
                        const diceResults=await Promise.all(dice.map(async entry=>{
                            const quantity=Number(entry.match[1]||1),sides=Number(entry.match[2]);
                            // Lotes evitam respostas enormes do Laravel e preservam a API existente.
                            // Não altera o limite da bandeja física nem cria outra regra de rolagem.
                            const batchSize=200;
                            let total=0;
                            const facePreview=[];
                            for(let rolled=0;rolled<quantity;){
                                const count=Math.min(batchSize,quantity-rolled);
                                const expression=`${count}d${sides}`;
                                const response=await fetch(@js(url('/api/roll')),{method:'POST',
                                    headers:{'Content-Type':'application/json','Accept':'application/json',
                                        'X-CSRF-TOKEN':@js(csrf_token()),'X-Requested-With':'XMLHttpRequest'},
                                    body:JSON.stringify({expression})});
                                const payload=await response.json().catch(()=>({}));
                                if(!response.ok||payload?.success===false)throw new Error(payload?.message||'Erro na API de dados.');
                                const roll=payload?.data??payload;
                                const value=Number(roll?.total??payload?.total);
                                const faces=Array.isArray(roll?.rolls)?roll.rolls.map(Number):[];
                                if(!Number.isFinite(value)||faces.length!==count||
                                    faces.some(v=>!Number.isInteger(v)||v<1||v>sides)) {
                                    throw new Error('Resultado de dados inválido.');
                                }
                                total+=value;
                                // Para grandes lançamentos, não despejar milhares de faces no visor.
                                if(facePreview.length<24)facePreview.push(...faces.slice(0,24-facePreview.length));
                                rolled+=count;
                            }
                            return {index:entry.index,token:entry.token,total,faces:facePreview,
                                quantity,previewTruncated:quantity>facePreview.length};
                        }));
                        const byIndex=new Map(diceResults.map(item=>[item.index,item]));
                        const numeric=tokens.map((token,index)=>byIndex.has(index)?String(byIndex.get(index).total):token).join('');
                        const answer=this.calculate(numeric);
                        this.calculated=this.numberString(answer);
                        this.diceDetail=diceResults.map(item=>`${item.token}: ${item.faces.join(' + ')}${item.previewTruncated ? ' + …' : ''} = ${item.total}`).join(' · ');
                        this.justEvaluated=true;
                    }catch(error){this.error=error?.message||'Não foi possível calcular.';}
                    finally{this.running=false;}
                },
                press(key){
                    if(this.running)return;
                    key=String(key);
                    if(key==='C'){this.expression='';this.calculated='0';this.justEvaluated=false;this.diceDetail='';this.error='';return;}
                    if(key==='⌫'){this.expression=this.expression.slice(0,-1);this.inputChanged();return;}
                    if(key==='='){void this.run();return;}
                    if(key==='×')key='*';
                    if(key==='÷')key='/';
                    if(this.justEvaluated && /^[0-9.d]$/.test(key))this.expression='';
                    this.justEvaluated=false;
                    this.error='';
                    this.diceDetail='';
                    if(this.expression.length>=140)return;
                    if(key==='.'){
                        const segment=this.expression.split(/[+\-*/()%d]/).pop()||'';
                        if(segment.includes('.'))return;
                        if(!segment)this.expression+='0';
                    }
                    if(key==='d' && /d$/i.test(this.expression))return;
                    if(/[+*/]/.test(key)&&/[+\-*/]$/.test(this.expression))this.expression=this.expression.slice(0,-1);
                    this.expression+=key;
                    if(!/[dD]/.test(this.expression)){
                        try{this.calculated=this.numberString(this.calculate(this.expression));}catch(_error){}
                    }
                },
                onKeyboard(event){
                    if(!this.open||event.ctrlKey||event.metaKey||event.altKey)return;
                    const el=event.target;
                    if(el===this.$refs?.formula)return;
                    if(el?.isContentEditable||['INPUT','TEXTAREA','SELECT'].includes(el?.tagName))return;
                    let key=event.key;
                    if(key==='Enter')key='=';
                    else if(key==='Backspace')key='⌫';
                    else if(key==='Escape'){return;}
                    else if(key===',')key='.';
                    if(!/^[0-9dD()+\-*/%.=]$/.test(key)&&key!=='⌫')return;
                    event.preventDefault();
                    this.press(key.toLowerCase());
                },
                }));
            };
            document.addEventListener('alpine:init',register,{once:true});
            if(window.Alpine)register();
        })();
    </script>
@endonce

<div x-data="spellboundSheetCalculator()" x-cloak
     @spellbound:toggle-calculator.window="toggle()"
     @spellbound:close-calculator.window="close()"
     @pointermove.window="moveDrag($event)"
     @pointerup.window="stopDrag()"
     @pointercancel.window="stopDrag()"
     @resize.window="clamp()"
     @keydown.window="onKeyboard($event)">
    <template x-teleport="body">
        <template x-if="open">
        <section x-ref="window" class="character-sheet-theme sb-sheet-calculator"
                 data-theme="{{ $characterTheme }}" :class="{'is-moving':!!drag}" :style="positionStyle()"
                 role="dialog" aria-modal="false" aria-label="Calculadora da ficha">
            <header class="sb-sheet-calculator__head" @pointerdown="beginDrag($event)">
                <span class="sb-sheet-calculator__grip" aria-hidden="true"></span>
            </header>
            <div class="sb-sheet-calculator__screen" aria-label="Visor">
                <input x-ref="formula" type="text" class="sb-sheet-calculator__formula"
                       x-model="expression" x-on:input="inputChanged()"
                       x-on:keydown.enter.prevent="run()"
                       spellcheck="false" autocomplete="off"
                       aria-label="Expressão matemática ou de dados">
                <output class="sb-sheet-calculator__result" x-text="preview()" aria-live="polite"></output>
                <small class="sb-sheet-calculator__die-detail" x-show="diceDetail||error" x-text="error||diceDetail" aria-live="polite"></small>
            </div>
            <div class="sb-sheet-calculator__board">
                <div class="sb-sheet-calculator__keys" role="group" aria-label="Teclas de cálculo">
                    @foreach([
                        ['C','⌫','d','÷'],
                        ['7','8','9','×'],
                        ['4','5','6','−'],
                        ['1','2','3','+'],
                        ['%','0','.','=']
                    ] as $row)
                        @foreach($row as $key)
                            @if($key !== '')
                                <button type="button"
                                        class="sb-sheet-calculator__key {{ in_array($key,['C','⌫','%'],true) ? 'is-function' : '' }} {{ in_array($key,['÷','×','−','+'],true) ? 'is-operator' : '' }} {{ $key==='=' ? 'is-enter' : '' }} {{ $key==='d' ? 'is-dice' : '' }}"
                                        @click="press('{{ $key === '−' ? '-' : $key }}')"
                                        aria-label="{{ $key==='⌫' ? 'Apagar último dígito' : ($key==='d' ? 'Adicionar dado' : ($key==='C' ? 'Limpar' : $key)) }}">{{ $key }}</button>
                            @endif
                        @endforeach
                    @endforeach
                </div>
            </div>
        </section>
        </template>
    </template>
</div>
