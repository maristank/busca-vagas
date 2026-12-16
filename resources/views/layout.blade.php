<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('titulo', 'BuscaVagas')</title>
    <style>
        :root {
            --azul: #2563eb; --azul-escuro: #1e40af; --azul-claro: #eff6ff; --borda: #dbe3ef;
            --texto: #1f2937; --suave: #6b7280; --fundo: #f5f8fc; --perigo: #b91c1c; --ok: #047857;
        }
        * { box-sizing: border-box; }
        body { margin: 0; font-family: system-ui, -apple-system, "Segoe UI", Roboto, sans-serif; color: var(--texto); background: var(--fundo); }
        header { background: var(--azul); color: #fff; }
        header .barra { max-width: 960px; margin: 0 auto; padding: 14px 16px; display: flex; align-items: center; justify-content: space-between; gap: 12px; flex-wrap: wrap; }
        header a { color: #fff; text-decoration: none; font-weight: 700; font-size: 1.25rem; }
        main { max-width: 960px; margin: 0 auto; padding: 20px 16px 48px; }
        h1 { font-size: 1.4rem; margin: 0 0 4px; }
        h2 { font-size: 1.1rem; margin: 0 0 12px; }
        .sub { color: var(--suave); margin: 0 0 20px; }
        .cartao { background: #fff; border: 1px solid var(--borda); border-radius: 12px; padding: 16px; margin-bottom: 12px; }
        a.cartao { display: block; color: inherit; text-decoration: none; }
        a.cartao:hover { border-color: var(--azul); }
        .linha { display: flex; justify-content: space-between; align-items: flex-start; gap: 12px; flex-wrap: wrap; }
        .empresa { font-weight: 700; font-size: 1.05rem; }
        .muted { color: var(--suave); font-size: .92rem; }
        .etapa { display: inline-block; padding: 3px 10px; border-radius: 999px; font-size: .85rem; font-weight: 600; background: var(--azul-claro); color: var(--azul-escuro); }
        .etapa-Teste { background: #fef3c7; color: #92400e; }
        .etapa-Entrevista { background: #ede9fe; color: #5b21b6; }
        .etapa-Aprovado { background: #d1fae5; color: var(--ok); }
        .etapa-Recusado, .etapa-Desisti { background: #fee2e2; color: var(--perigo); }
        .grade { display: grid; grid-template-columns: 1fr 1fr; gap: 12px; }
        @media (max-width: 640px) { .grade { grid-template-columns: 1fr; } }
        label { display: block; font-weight: 600; font-size: .9rem; margin: 10px 0 4px; }
        input, select { width: 100%; padding: 10px; border: 1px solid var(--borda); border-radius: 8px; font: inherit; background: #fff; }
        button, .botao { display: inline-block; margin-top: 12px; padding: 10px 16px; border: 0; border-radius: 8px; background: var(--azul); color: #fff; font: inherit; font-weight: 600; cursor: pointer; text-decoration: none; }
        button:hover, .botao:hover { background: var(--azul-escuro); }
        .botao-claro { background: #fff; color: var(--azul); border: 1px solid #fff; margin: 0; padding: 6px 12px; font-size: .9rem; }
        .botao-claro:hover { background: var(--azul-claro); }
        .aviso { padding: 12px 14px; border-radius: 10px; margin-bottom: 16px; background: var(--azul-claro); border: 1px solid #bfdbfe; }
        .erro { background: #fef2f2; border-color: #fecaca; color: var(--perigo); }
        ul.lista { list-style: none; margin: 0; padding: 0; }
        ul.lista li { padding: 8px 0; border-bottom: 1px solid var(--borda); }
        ul.lista li:last-child { border-bottom: 0; }
        #lembretes { position: fixed; right: 16px; bottom: 16px; width: min(360px, calc(100vw - 32px)); z-index: 10; }
        .lembrete { background: #fff; border: 2px solid var(--azul); border-radius: 12px; padding: 12px 14px; margin-top: 8px; box-shadow: 0 6px 20px rgba(30, 64, 175, .18); }
        .lembrete strong { display: block; }
        .lembrete button, .lembrete .botao { margin-top: 8px; padding: 6px 12px; font-size: .85rem; }
        nav.menu { display: flex; gap: 4px; flex-wrap: wrap; align-items: center; }
        nav.menu a { font-size: .95rem; font-weight: 600; padding: 6px 10px; border-radius: 8px; }
        nav.menu a:hover, nav.menu a.ativo { background: var(--azul-escuro); }
        input.invalido { border-color: var(--perigo); background: #fef2f2; }
        .msg-erro { color: var(--perigo); font-size: .85rem; margin-top: 4px; }
        label.check { display: flex; align-items: center; gap: 8px; margin: 0; cursor: pointer; }
        label.check input { width: auto; }
        .form-linha { display: flex; align-items: center; gap: 8px; flex-wrap: wrap; }
        .form-linha input { width: auto; }
        .form-linha button { margin-top: 0; }

    </style>
</head>
<body>
<header>
    <div class="barra">
        <a href="{{ route('candidaturas.index') }}">BuscaVagas</a>
        <nav class="menu">
            <a href="{{ route('candidaturas.index') }}" @class(['ativo' => request()->routeIs('candidaturas.*')])>Processos</a>
            <a href="{{ route('vagas.index') }}" @class(['ativo' => request()->routeIs('vagas.index')])>Vagas</a>
            <a href="{{ route('vagas.create') }}" @class(['ativo' => request()->routeIs('vagas.create')])>Nova vaga</a>
            <button type="button" id="ativar-notificacoes" class="botao-claro" hidden>Ativar notificações</button>
        </nav>
    </div>
</header>
<main>
    @if (session('status'))
        <div class="aviso" role="status">{{ session('status') }}</div>
    @endif
    @if ($errors->any())
        <div class="aviso erro" role="alert">
            @foreach ($errors->all() as $erro)<div>{{ $erro }}</div>@endforeach
        </div>
    @endif

    @yield('conteudo')
</main>

<div id="lembretes" aria-live="polite"></div>

<script>
    // UC02, passo 9: consulta os lembretes vencidos a cada 60 s (RNF03)
    // e mostra cada um como aviso interno e notificação do navegador (RF06.3).
    (function () {
        const area = document.getElementById('lembretes');
        const botao = document.getElementById('ativar-notificacoes');
        const temNotificacao = 'Notification' in window;

        if (temNotificacao && Notification.permission === 'default') {
            botao.hidden = false;
            botao.addEventListener('click', () => Notification.requestPermission().then(() => { botao.hidden = true; }));
        }

        function mostrar(l) {
            const titulo = `${l.tipo} em ${l.empresa}` + (l.atrasado ? ' (lembrete atrasado)' : '');
            const texto = `${l.cargo} · ${l.data_hora} · lembrete de ${l.antecedencia} antes` + (l.observacao ? ` · ${l.observacao}` : '');

            const div = document.createElement('div');
            div.className = 'lembrete';
            div.innerHTML = '<strong></strong><span class="muted"></span><div><a class="botao" style="margin-right:6px">Ver</a><button type="button">Fechar</button></div>';
            div.querySelector('strong').textContent = titulo;
            div.querySelector('span').textContent = texto;
            div.querySelector('a').href = l.url;
            div.querySelector('button').addEventListener('click', () => div.remove());
            area.appendChild(div);

            // Extensão 9a: sem permissão, fica só o aviso interno.
            if (temNotificacao && Notification.permission === 'granted') {
                const n = new Notification(titulo, { body: texto, tag: 'lembrete-' + l.id });
                n.onclick = () => { window.focus(); window.location.href = l.url; };
            }
        }

        function consultar() {
            fetch(@json(route('lembretes.pendentes')), { headers: { 'Accept': 'application/json' } })
                .then(r => r.ok ? r.json() : [])
                .then(lista => lista.forEach(mostrar))
                .catch(() => {});
        }

        consultar();
        setInterval(consultar, 60000);
    })();
</script>
</body>
</html>
