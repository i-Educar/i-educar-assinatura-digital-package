<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="robots" content="noindex,nofollow">
    <title>Verificar autenticidade — Assinatura digital</title>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Open+Sans:400,600,700">
    <link rel="stylesheet" href="{{ url('/intranet/styles/font-awesome.css') }}">
    <link rel="stylesheet" href="{{ url('/intranet/styles/login.css') }}">
    <style>
        :root {
            --cor: {{ $identidade['cor'] ?? '#0f4c5c' }};
            --destaque: {{ $identidade['destaque'] ?? '#1a7a8c' }};
            --clara: {{ $identidade['clara'] ?? '#e6f4f6' }};
            --tinta: #1a242b;
            --suave: #5b6b76;
            --linha: #cfd8df;
            --ok: #17663f;
            --ok-fundo: #e5f6ec;
            --erro: #9b2c2c;
            --erro-fundo: #fdeceb;
            --warn: #b86e00;
            --warn-fundo: #fff4e0;
            --superficie: #fff;
        }
        * { box-sizing: border-box; }
        body.login-scene {
            margin: 0;
            min-height: 100vh;
            font-family: "Open Sans", "Segoe UI", sans-serif;
            font-size: 14px;
            color: var(--tinta);
        }
        .login-scene-veil { pointer-events: none; }
        #main.auth-public-main {
            width: min(920px, calc(100% - 24px)) !important;
            max-width: 920px;
            margin: 0 auto;
            padding: 12px 0 calc(28px + env(safe-area-inset-bottom, 0px));
            text-align: left;
        }
        .auth-nav {
            display: flex;
            justify-content: flex-end;
            margin: 0 0 10px;
        }
        .auth-nav a {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            padding: 8px 12px;
            border-radius: 999px;
            border: 1px solid color-mix(in srgb, var(--cor) 25%, #fff);
            background: rgba(255,255,255,.92);
            color: var(--cor);
            text-decoration: none;
            font-weight: 700;
            font-size: .84rem;
            box-shadow: 0 6px 16px rgba(15,30,40,.08);
        }
        .auth-nav a:hover { background: #fff; }
        .auth-shell {
            background: var(--superficie);
            border: 1px solid color-mix(in srgb, var(--linha) 80%, #fff);
            border-radius: 16px;
            box-shadow: 0 18px 40px rgba(15,30,40,.12);
            overflow: hidden;
        }
        .auth-head {
            padding: 16px 16px 14px;
            background: linear-gradient(125deg, color-mix(in srgb, var(--cor) 92%, #000), var(--destaque));
            color: #fff;
        }
        .auth-head .marca {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 10px;
        }
        .auth-head .marca .ico {
            width: 40px; height: 40px; border-radius: 12px;
            display: grid; place-items: center;
            background: rgba(255,255,255,.16); flex: none;
        }
        .auth-head .marca strong {
            display: block; font-size: .66rem; letter-spacing: .08em;
            text-transform: uppercase; opacity: .88; font-weight: 700;
        }
        .auth-head .marca span {
            display: block; font-size: 1rem; font-weight: 800; line-height: 1.2;
        }
        .auth-head h1 {
            margin: 0;
            font-size: clamp(1.05rem, 3.6vw, 1.35rem);
            font-weight: 800;
            line-height: 1.2;
        }
        .auth-head .lead {
            margin: 6px 0 0;
            opacity: .92;
            font-size: .84rem;
            line-height: 1.4;
            max-width: 36rem;
        }
        .auth-body { padding: 14px 16px 18px; display: grid; gap: 12px; }
        .busca label {
            display: block;
            font-size: .72rem;
            font-weight: 700;
            letter-spacing: .04em;
            text-transform: uppercase;
            color: var(--suave);
            margin: 0 0 6px;
        }
        .linha-form { display: flex; gap: 8px; align-items: stretch; }
        input[type=text] {
            flex: 1;
            min-width: 0;
            min-height: 44px;
            border: 1px solid var(--linha);
            border-radius: 10px;
            padding: 10px 12px;
            font: inherit;
            letter-spacing: .04em;
            text-transform: uppercase;
            color: var(--tinta);
            background: #fff;
        }
        .botao, button.submit-auth {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            min-height: 44px;
            border: 0;
            border-radius: 10px;
            background: var(--cor);
            color: #fff;
            padding: 10px 14px;
            font: inherit;
            font-weight: 700;
            cursor: pointer;
            text-decoration: none;
            white-space: nowrap;
        }
        .botao.ghost {
            background: #fff;
            color: var(--cor);
            border: 1px solid color-mix(in srgb, var(--cor) 30%, var(--linha));
        }
        .botao.ls {
            background: var(--cor);
            color: #fff;
            width: 100%;
        }
        .botao.sm { min-height: 40px; padding: 8px 12px; font-size: .86rem; }
        .acoes-doc {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            margin-top: 12px;
        }
        .acoes-doc .botao.ls { flex: 1 1 100%; }
        .acoes-doc .botao.ghost { flex: 1 1 auto; }

        .painel {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 12px;
            align-items: stretch;
        }
        .cartao {
            background: #fff;
            border: 1px solid var(--linha);
            border-radius: 14px;
            padding: 14px;
            border-top: 3px solid var(--cor);
            min-width: 0;
            display: flex;
            flex-direction: column;
        }
        .cartao h2 {
            margin: 0 0 10px;
            font-size: .76rem;
            font-weight: 800;
            letter-spacing: .07em;
            text-transform: uppercase;
            color: var(--suave);
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .cartao h2 .badge { margin-left: auto; text-transform: none; letter-spacing: 0; }

        .veredicto {
            display: grid;
            grid-template-columns: 48px 1fr;
            gap: 10px;
            align-items: start;
            border-radius: 12px;
            padding: 12px;
            margin: 0 0 12px;
            border: 1px solid transparent;
        }
        .veredicto .ico-grande {
            width: 48px; height: 48px; border-radius: 14px;
            display: grid; place-items: center; font-size: 1.35rem; color: #fff;
        }
        .veredicto h3 { margin: 0 0 3px; font-size: 1.02rem; font-weight: 800; line-height: 1.25; }
        .veredicto p { margin: 0; font-size: .86rem; line-height: 1.4; opacity: .95; }
        .veredicto.ok { background: var(--ok-fundo); border-color: color-mix(in srgb, var(--ok) 30%, #fff); color: var(--ok); }
        .veredicto.ok .ico-grande { background: var(--ok); }
        .veredicto.warn { background: var(--warn-fundo); border-color: color-mix(in srgb, var(--warn) 30%, #fff); color: #8a5a00; }
        .veredicto.warn .ico-grande { background: var(--warn); }
        .veredicto.erro { background: var(--erro-fundo); border-color: color-mix(in srgb, var(--erro) 30%, #fff); color: var(--erro); }
        .veredicto.erro .ico-grande { background: var(--erro); }

        .meta-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 8px; }
        .campo {
            background: #f7fafb; border: 1px solid var(--linha); border-radius: 10px; padding: 8px 10px;
        }
        .campo span { display: block; font-size: .68rem; text-transform: uppercase; letter-spacing: .04em; color: var(--suave); }
        .campo strong { display: block; margin-top: 2px; font-size: .88rem; line-height: 1.3; word-break: break-word; }

        .badge {
            display: inline-flex; align-items: center; gap: 5px; padding: 3px 9px; border-radius: 999px;
            font-size: .72rem; font-weight: 800;
        }
        .badge.ok { background: var(--ok-fundo); color: var(--ok); }
        .badge.warn { background: var(--warn-fundo); color: var(--warn); }
        .badge.erro { background: var(--erro-fundo); color: var(--erro); }

        .fluxo {
            display: flex; align-items: stretch; gap: 0; overflow-x: auto;
            padding: 6px 2px 4px; -webkit-overflow-scrolling: touch; scrollbar-width: thin;
        }
        .fluxo-etapa {
            flex: 0 0 140px; max-width: 160px;
            display: flex; flex-direction: column; align-items: center; position: relative;
            padding: 0 6px;
        }
        .fluxo-etapa:not(:last-child)::after {
            content: '';
            position: absolute; top: 27px; left: calc(50% + 28px); right: calc(-50% + 28px);
            height: 3px; background: var(--linha); z-index: 0;
        }
        .fluxo-etapa.is-done:not(:last-child)::after {
            background: color-mix(in srgb, var(--ok) 55%, var(--linha));
        }
        .fluxo-etapa.is-atual:not(:last-child)::after {
            background: linear-gradient(90deg, color-mix(in srgb, var(--warn) 70%, var(--linha)), var(--linha));
        }
        .fluxo-no {
            position: relative; z-index: 1;
            width: 54px; height: 54px; border-radius: 16px; display: grid; place-items: center;
            font-size: 1.2rem; border: 2px solid var(--linha); background: #fff; color: var(--suave);
        }
        .fluxo-etapa.is-done .fluxo-no { background: var(--ok); border-color: var(--ok); color: #fff; }
        .fluxo-etapa.is-pendente .fluxo-no {
            border-color: color-mix(in srgb, var(--warn) 45%, var(--linha));
            color: var(--warn); border-style: dashed;
        }
        .fluxo-etapa.is-atual .fluxo-no { background: var(--warn); border-color: var(--warn); color: #fff; }
        .fluxo-etapa.is-destaque .fluxo-no { outline: 2px solid var(--cor); outline-offset: 2px; }
        .fluxo-card {
            width: 100%; margin-top: 10px; padding: 8px; border-radius: 10px;
            border: 1px solid var(--linha); background: #fafcfd; text-align: center; min-height: 108px;
        }
        .fluxo-etapa.is-done .fluxo-card {
            background: color-mix(in srgb, var(--ok-fundo) 70%, #fff);
            border-color: color-mix(in srgb, var(--ok) 28%, var(--linha));
        }
        .fluxo-etapa.is-pendente .fluxo-card,
        .fluxo-etapa.is-atual .fluxo-card {
            background: color-mix(in srgb, var(--warn-fundo) 65%, #fff);
            border-color: color-mix(in srgb, var(--warn) 28%, var(--linha));
        }
        .fluxo-card .papel { display: block; font-weight: 800; font-size: .82rem; line-height: 1.25; color: var(--tinta); }
        .fluxo-card .quem { display: block; margin-top: 3px; font-size: .74rem; color: var(--suave); line-height: 1.3; }
        .fluxo-card .quando { display: block; margin-top: 2px; font-size: .7rem; color: var(--suave); }
        .fluxo-card .chip {
            display: inline-flex; align-items: center; gap: 4px; margin-top: 6px;
            padding: 2px 7px; border-radius: 999px; font-size: .68rem; font-weight: 800;
        }
        .fluxo-card .chip.ok { background: var(--ok-fundo); color: var(--ok); }
        .fluxo-card .chip.warn { background: var(--warn-fundo); color: var(--warn); }

        .progresso {
            display: flex; align-items: center; gap: 10px; margin: 0 0 12px;
            padding: 8px 10px; border-radius: 10px; background: #f4f7f9; border: 1px solid var(--linha);
        }
        .progresso-barra { flex: 1; height: 8px; border-radius: 99px; background: #e4ebf0; overflow: hidden; }
        .progresso-barra i {
            display: block; height: 100%; border-radius: 99px;
            background: linear-gradient(90deg, var(--ok), color-mix(in srgb, var(--ok) 70%, var(--destaque)));
        }
        .progresso strong { font-size: .82rem; white-space: nowrap; }

        .lgpd {
            margin-top: 12px; padding: 8px 10px; border-radius: 10px; background: #f4f7f9;
            border: 1px dashed var(--linha); color: var(--suave); font-size: .76rem; line-height: 1.4;
        }
        .legenda { display: grid; grid-template-columns: 1fr; gap: 8px; }
        .legenda .item {
            border: 1px solid var(--linha); border-radius: 10px; padding: 8px 10px; background: #fafcfd;
            color: var(--suave); font-size: .78rem; line-height: 1.35;
        }
        .legenda .item strong { display: block; color: var(--tinta); margin-bottom: 2px; font-size: .8rem; }
        .dot { display: inline-block; width: 8px; height: 8px; border-radius: 50%; margin-right: 4px; }
        .dot.ok { background: var(--ok); } .dot.warn { background: var(--warn); } .dot.erro { background: var(--erro); }
        .rodape {
            margin-top: 14px; text-align: center; color: var(--suave); font-size: .76rem;
        }
        .rodape a { color: var(--cor); font-weight: 700; text-decoration: none; }
        .trilha-ls {
            margin-top: 12px; padding: 12px; border: 1px solid var(--linha); border-radius: 12px;
            background: color-mix(in srgb, var(--clara) 55%, #fff);
        }
        .trilha-ls a.botao { width: 100%; justify-content: space-between; }

        @media (min-width: 720px) {
            .legenda { grid-template-columns: repeat(3, minmax(0, 1fr)); }
            .fluxo-etapa { flex: 1 1 0; min-width: 132px; max-width: 200px; }
            .acoes-doc .botao.ls { flex: 1 1 auto; width: auto; }
        }
        @media (max-width: 860px) {
            body.login-scene { background-attachment: scroll; }
            .painel { grid-template-columns: 1fr; }
            .meta-grid { grid-template-columns: 1fr; }
            .linha-form { flex-direction: column; }
            .linha-form .submit-auth { width: 100%; }
            #main.auth-public-main { width: min(100% - 16px, 920px) !important; }
            .auth-body { padding: 12px 12px 16px; }
            .auth-head { padding: 14px 12px 12px; }
            .login-brand { margin-bottom: 8px !important; }
            .login-brand-logo { max-height: 56px !important; }
            .login-brand-name { font-size: 1.05rem !important; }
            .acoes-doc {
                position: sticky;
                bottom: calc(8px + env(safe-area-inset-bottom, 0px));
                z-index: 5;
                margin-left: -4px; margin-right: -4px; padding: 8px 4px;
                background: linear-gradient(180deg, transparent, #fff 28%);
            }
            .acoes-doc .botao.ls { box-shadow: 0 10px 24px rgba(15,30,40,.18); }
        }
    </style>
</head>
<body class="login-scene">
@php
    $resultado = is_array($resultado ?? null) ? $resultado : null;
    $v = is_array($resultado['veredicto'] ?? null) ? $resultado['veredicto'] : null;
    if ($v === null && $resultado !== null) {
        if (!empty($resultado['encontrado']) && !empty($resultado['autentico'])) {
            $v = ['nivel' => 'ok', 'titulo' => 'Documento válido', 'resumo' => (string) ($resultado['mensagem'] ?? ''), 'icone' => 'fa-check-circle', 'cor' => 'ok'];
        } elseif (!empty($resultado['encontrado'])) {
            $v = ['nivel' => 'warn', 'titulo' => 'Encontrado com ressalvas', 'resumo' => (string) ($resultado['mensagem'] ?? ''), 'icone' => 'fa-exclamation-triangle', 'cor' => 'warn'];
        } else {
            $v = ['nivel' => 'erro', 'titulo' => 'Não encontrado', 'resumo' => (string) ($resultado['mensagem'] ?? ''), 'icone' => 'fa-times-circle', 'cor' => 'erro'];
        }
    }
    $d = is_array($resultado['documento'] ?? null) ? $resultado['documento'] : null;
    $assinaturas = is_array($resultado['assinaturas'] ?? null) ? $resultado['assinaturas'] : [];
    $totalEtapas = count($assinaturas);
    $feitas = count(array_filter($assinaturas, static fn ($a) => !empty($a['concluida'])));
    $pct = $totalEtapas > 0 ? (int) round(($feitas / $totalEtapas) * 100) : 0;
    $primeiraPendente = null;
    foreach ($assinaturas as $idx => $a) {
        if (empty($a['concluida'])) {
            $primeiraPendente = $idx;
            break;
        }
    }
    $trilhaLs = ($d !== null && is_array($d['libresign_trilha'] ?? null)) ? $d['libresign_trilha'] : [];
    $multiLs = count($trilhaLs) > 1;
    $urlLs = $d !== null ? trim((string) ($d['url_libresign'] ?? '')) : '';
    $temLibreSign = $multiLs || $urlLs !== '';
    $entidade = config('legacy.config.ieducar_entity_name')
        ?? config('legacy.app.entity.name')
        ?? ($identidade['secretaria'] ?? 'Secretaria Municipal de Educação');
    $logo = config('legacy.config.ieducar_image') ?? url('intranet/imagens/brasao-republica.png');
@endphp

<div class="login-scene-veil" aria-hidden="true"></div>

<div id="main" class="auth-public-main">
    <nav class="auth-nav">
        <a href="{{ url('/login') }}" title="Voltar à tela de login">
            <i class="fa fa-home" aria-hidden="true"></i> Início / Login
        </a>
    </nav>

    <header class="login-brand">
        <img class="login-brand-logo" alt="Logo" src="{{ $logo }}">
        <h1 class="login-brand-name">{{ $entidade }}</h1>
        <p class="login-brand-tag">{{ $identidade['secretaria'] ?? 'Secretaria Municipal de Educação' }}</p>
    </header>

    <div class="auth-shell">
        <header class="auth-head">
            <div class="marca">
                <span class="ico"><i class="fa {{ $identidade['icone'] ?? 'fa-shield' }}"></i></span>
                <span>
                    <strong>Autenticidade</strong>
                    <span>Assinatura digital</span>
                </span>
            </div>
            <h1>Este documento é verdadeiro?</h1>
            <p class="lead">Confira o código do rodapé ou da assinatura. O fluxograma mostra o andamento das etapas.</p>
        </header>

        <div class="auth-body">
            <form class="busca" method="get" action="{{ url('/assinatura-digital/verificar') }}">
                <label for="codigo">Código de autenticidade</label>
                <div class="linha-form">
                    <input id="codigo" type="text" name="codigo" value="{{ $codigo }}" maxlength="64" autocomplete="off" placeholder="Ex.: A0BFDE0E3223BECA" required>
                    <button class="submit-auth" type="submit"><i class="fa fa-search"></i> Verificar</button>
                </div>
            </form>

            @if($resultado === null)
                <section class="cartao" style="border-top-color:var(--destaque)">
                    <h2><i class="fa fa-info-circle" style="color:var(--cor)"></i> Como ler o resultado</h2>
                    <div class="legenda">
                        <div class="item"><strong><span class="dot ok"></span> Verde — completo</strong> Todas as etapas feitas; pode usar o documento.</div>
                        <div class="item"><strong><span class="dot warn"></span> Amarelo — em andamento</strong> Código válido; ainda faltam etapas.</div>
                        <div class="item"><strong><span class="dot erro"></span> Vermelho — inválido</strong> Código errado ou conteúdo não confere.</div>
                    </div>
                </section>
            @elseif($v !== null)
                <div class="painel">
                    <aside class="cartao">
                        <h2><i class="fa fa-shield" style="color:var(--cor)"></i> Resultado</h2>
                        <div class="veredicto {{ $v['cor'] ?? 'erro' }}">
                            <div class="ico-grande" aria-hidden="true"><i class="fa {{ $v['icone'] ?? 'fa-times-circle' }}"></i></div>
                            <div>
                                <h3>{{ $v['titulo'] ?? 'Resultado' }}</h3>
                                <p>{{ $v['resumo'] ?? ($resultado['mensagem'] ?? '') }}</p>
                            </div>
                        </div>

                        @if($d !== null)
                            <div class="meta-grid">
                                <div class="campo">
                                    <span>Escopo</span>
                                    <strong>{{ ($d['escopo_consulta'] ?? '') === 'assinatura' ? 'Uma assinatura' : 'Documento completo' }}</strong>
                                </div>
                                <div class="campo">
                                    <span>Tipo</span>
                                    <strong>{{ $d['tipo_publico'] ?? 'Documento' }}</strong>
                                </div>
                                <div class="campo">
                                    <span>Emitido em</span>
                                    <strong>{{ $d['emitido_em'] ?? '—' }}</strong>
                                </div>
                                <div class="campo">
                                    <span>Situação</span>
                                    <strong>{{ $d['status_amigavel'] ?? $d['status'] ?? '—' }}</strong>
                                </div>
                                @if(!empty($d['referencia']))
                                    <div class="campo" style="grid-column:1 / -1">
                                        <span>Referência</span>
                                        <strong>{{ $d['referencia'] }}</strong>
                                    </div>
                                @endif
                            </div>

                            <div class="acoes-doc">
                                @if($multiLs)
                                    <button type="button" class="botao ls" id="btn-trilha-ls" aria-controls="painel-trilha-ls" aria-expanded="false">
                                        <i class="fa fa-list-ol"></i> Verificar no LibreSign
                                    </button>
                                @elseif($urlLs !== '')
                                    <a class="botao ls" href="{{ $urlLs }}" target="_blank" rel="noopener noreferrer">
                                        <i class="fa fa-external-link"></i> Verificar no LibreSign
                                    </a>
                                @endif
                                <a class="botao ghost sm" href="{{ url('/assinatura-digital/verificar') }}">
                                    <i class="fa fa-search"></i> Nova consulta
                                </a>
                            </div>

                            @if($multiLs)
                                <div id="painel-trilha-ls" class="trilha-ls" hidden>
                                    <strong style="display:block;margin-bottom:8px;font-size:.82rem">Comprovantes LibreSign por etapa</strong>
                                    <p style="margin:0 0 10px;color:var(--suave);font-size:.78rem">Cada link abre a validação oficial na plataforma LibreSign.</p>
                                    <div style="display:grid;gap:8px">
                                        @foreach($trilhaLs as $itemLs)
                                            @if(!empty($itemLs['url']))
                                                <a class="botao sm ghost" href="{{ $itemLs['url'] }}" target="_blank" rel="noopener noreferrer">
                                                    <span>
                                                        <i class="fa {{ !empty($itemLs['signed']) ? 'fa-check-circle' : 'fa-external-link' }}" style="color:{{ !empty($itemLs['signed']) ? 'var(--ok)' : 'var(--cor)' }}"></i>
                                                        {{ $itemLs['cargo'] ?? 'Etapa' }}
                                                    </span>
                                                    <span style="font-size:.75rem;opacity:.8">{{ !empty($itemLs['signed']) ? 'Assinado' : 'Abrir' }}</span>
                                                </a>
                                            @endif
                                        @endforeach
                                    </div>
                                </div>
                                <script>
                                    (function () {
                                        var btn = document.getElementById('btn-trilha-ls');
                                        var painel = document.getElementById('painel-trilha-ls');
                                        if (!btn || !painel) return;
                                        btn.addEventListener('click', function () {
                                            var aberto = !painel.hidden;
                                            painel.hidden = aberto;
                                            btn.setAttribute('aria-expanded', aberto ? 'false' : 'true');
                                        });
                                    })();
                                </script>
                            @elseif(!$temLibreSign)
                                <p style="margin:10px 0 0;color:var(--suave);font-size:.78rem">
                                    <i class="fa fa-info-circle"></i> Comprovante LibreSign ainda não disponível para este código.
                                </p>
                            @endif
                        @endif

                        <div class="lgpd">
                            <strong style="color:var(--tinta)">Privacidade (LGPD)</strong>
                            {{ $resultado['aviso_lgpd'] ?? 'Esta consulta confirma só a autenticidade. Dados pessoais sensíveis não são exibidos.' }}
                        </div>
                    </aside>

                    <section class="cartao">
                        <h2>
                            <i class="fa fa-sitemap" style="color:var(--cor)"></i> Fluxo das etapas
                            @if($totalEtapas > 0)
                                <span class="badge {{ !empty($d['completo']) ? 'ok' : 'warn' }}">
                                    {{ $d['progresso_assinaturas'] ?? ($feitas.' / '.$totalEtapas) }}
                                </span>
                            @endif
                        </h2>

                        @if($totalEtapas > 0)
                            <div class="progresso" aria-label="Progresso das assinaturas">
                                <div class="progresso-barra"><i style="width:{{ $pct }}%"></i></div>
                                <strong>{{ $feitas }}/{{ $totalEtapas }} · {{ $pct }}%</strong>
                            </div>

                            <div class="fluxo" role="list">
                                @foreach($assinaturas as $i => $a)
                                    @php
                                        $feita = !empty($a['concluida']);
                                        $atual = ! $feita && $primeiraPendente === $i;
                                        $classe = $feita ? 'is-done' : ($atual ? 'is-atual' : 'is-pendente');
                                        if (!empty($a['destaque'])) {
                                            $classe .= ' is-destaque';
                                        }
                                    @endphp
                                    <div class="fluxo-etapa {{ $classe }}" role="listitem">
                                        <div class="fluxo-no" aria-hidden="true">
                                            <i class="fa {{ $feita ? 'fa-check' : ($atual ? 'fa-pencil' : 'fa-circle-o') }}"></i>
                                        </div>
                                        <div class="fluxo-card">
                                            <span class="papel">{{ $a['papel'] ?? ('Etapa '.($i + 1)) }}</span>
                                            <span class="quem">
                                                @if($feita)
                                                    {{ $a['responsavel_mascarado'] ?? 'Servidor autorizado' }}
                                                @else
                                                    Aguardando
                                                @endif
                                            </span>
                                            @if(!empty($a['quando']))
                                                <span class="quando">{{ $a['quando'] }}</span>
                                            @endif
                                            <span class="chip {{ $feita ? 'ok' : 'warn' }}">
                                                <i class="fa {{ $feita ? 'fa-check' : 'fa-clock-o' }}"></i>
                                                {{ $a['status'] ?? ($feita ? 'Já assinou' : 'Pendente') }}
                                            </span>
                                        </div>
                                    </div>
                                @endforeach
                            </div>

                            @if(!empty($d['etapas_faltantes']) && empty($d['completo']))
                                <p style="margin:12px 0 0;color:var(--suave);font-size:.82rem">
                                    <i class="fa fa-hourglass-half" style="color:var(--warn)"></i>
                                    Faltam: <strong style="color:var(--tinta)">{{ implode(', ', $d['etapas_faltantes']) }}</strong>
                                </p>
                            @endif
                        @else
                            <p style="margin:0;color:var(--suave)">
                                @if(!empty($resultado['encontrado']))
                                    Não há etapas de assinatura listadas para este código. O veredicto ao lado resume a autenticidade.
                                @else
                                    Nenhuma etapa disponível.
                                @endif
                            </p>
                        @endif
                    </section>
                </div>
            @endif
        </div>
    </div>

    <p class="rodape">
        LibreSign · i-Educar
        · <a href="{{ url('/login') }}"><i class="fa fa-home"></i> Voltar ao login</a>
        @auth
            · <a href="{{ url('/assinatura-digital') }}">Painel interno</a>
        @endauth
    </p>
</div>
</body>
</html>
