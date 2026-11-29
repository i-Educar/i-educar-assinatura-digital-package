@extends('assinatura::layout')

@php
    $metaLead = is_array($pedido['meta'] ?? null) ? $pedido['meta'] : [];
    $statusPedido = mb_strtolower(trim((string) ($pedido['status'] ?? '')));
    $emEmissao = $statusPedido !== 'assinado';
    $etapaLead = trim((string) ($metaLead['etapa_rotulo'] ?? $metaLead['status_documento'] ?? ''));
    if ($etapaLead === '' && $emEmissao) {
        $etapaLead = $statusPedido === 'parcial'
            ? 'Em emissão — assinaturas parciais'
            : 'Em emissão — aguardando assinaturas';
    }
    if ($etapaLead === '' && ! empty($metaLead['etapa'])) {
        $et = (string) $metaLead['etapa'];
        $etapaLead = match ($et) {
            'separacao' => 'Separação',
            'aceite' => 'Aceite',
            'entrega' => 'Entrega',
            'conferencia' => 'Conferência',
            default => ucfirst($et),
        };
    }
@endphp

@section('titulo', $pedido['titulo'] ?? 'Pedido')
@section('icone-tela', 'fa-file-text-o')
@section('titulo-tela', $pedido['titulo'] ?? 'Pedido')
@section('lead')
    Pedido #{{ $pedido['id'] }}
    @if($etapaLead !== '')
        · Status: <strong>{{ $etapaLead }}</strong>
    @else
        · status {{ $pedido['status'] ?? '—' }}
    @endif
    · cenário {{ $pedido['cenario'] ?? '—' }}
@endsection
@section('acoes-topo')
    <a class="botao claro icone" href="{{ url('/assinatura-digital/pedidos') }}" title="Pedidos" aria-label="Pedidos"><i aria-hidden="true" class="fa fa-arrow-left"></i></a>
    @if(!empty($pedido['libresign_uuid']))
        <a class="botao icone" href="{{ url('/assinatura-digital/pedidos/'.$pedido['id'].'/ver') }}" target="_blank" title="Pré-visualizar" aria-label="Pré-visualizar"><i aria-hidden="true" class="fa fa-eye"></i></a>
        @if(! $emEmissao)
            <a class="botao claro icone" href="{{ url('/assinatura-digital/pedidos/'.$pedido['id'].'/baixar') }}" title="Baixar PDF oficial" aria-label="Baixar"><i aria-hidden="true" class="fa fa-download"></i></a>
        @endif
    @endif
    <form method="post" action="{{ url('/assinatura-digital/pedidos/'.$pedido['id'].'/sincronizar') }}" style="display:inline">
        @csrf
        <button class="botao claro icone" type="submit" title="Sincronizar" aria-label="Sincronizar"><i aria-hidden="true" class="fa fa-refresh"></i></button>
    </form>
@endsection

@section('conteudo')
@if($emEmissao)
<div class="bloco" style="border-left:4px solid #b45309;background:#fffbeb;margin-bottom:14px">
    <h2 style="margin-top:0"><i class="fa fa-hourglass-half"></i> Documento em emissão</h2>
    <p style="margin:0">Este PDF ainda não é o documento oficial. Ele só fica disponível para download depois que todas as assinaturas forem concluídas. Os signatários devem confirmar em <a href="{{ url('/assinatura-digital/pendencias') }}">Pendências</a>.</p>
</div>
@endif
<div class="grade-2">
    <div class="bloco">
        <h2><i class="fa fa-cloud"></i> LibreSign</h2>
        <p>UUID: <code>{{ $pedido['libresign_uuid'] ?? '—' }}</code></p>
        <p>File id: <code>{{ $pedido['libresign_file_id'] ?? '—' }}</code></p>
        <p>Status LS: <code>{{ $pedido['status_libresign'] ?? '—' }}</code></p>
        <p class="texto-suave">Arquivo físico somente no Nextcloud/LibreSign.</p>
    </div>
    <div class="bloco">
        <h2><i class="fa fa-qrcode"></i> Validação pública</h2>
        @php $pedidoAssinado = mb_strtolower(trim((string) ($pedido['status'] ?? ''))) === 'assinado'; @endphp
        @if($pedidoAssinado && !empty($pedido['codigo_validacao']))
            <p>Código: <strong>{{ $pedido['codigo_validacao'] }}</strong></p>
            <p>
                <a class="botao sm claro" href="{{ $pedido['url_validacao'] ?? url('/assinatura-digital/verificar/'.$pedido['codigo_validacao']) }}" target="_blank">
                    <i class="fa fa-external-link"></i> Conferir autenticidade
                </a>
            </p>
        @elseif(!empty($pedido['codigo_validacao']))
            <p class="texto-suave">Código de rastreio reservado. A autenticidade oficial só vale após todas as assinaturas.</p>
        @else
            <p class="texto-suave">Disponível quando o documento estiver totalmente assinado.</p>
        @endif
    </div>
</div>

<div class="bloco">
    <h2><i class="fa fa-pencil-square-o"></i> Assinaturas</h2>
    <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(200px,1fr));gap:28px 24px;margin-top:8px;">
        @php
            $lista = is_array($assinantes ?? null) ? $assinantes : [];
            if ($lista === []) {
                $visuais = is_array($pedido['meta']['assinaturas_visuais'] ?? null)
                    ? $pedido['meta']['assinaturas_visuais']
                    : [];
                $lista = $visuais !== [] ? $visuais : ($pedido['signatarios'] ?? []);
            }
        @endphp
        @forelse($lista as $s)
            @php
              $concluida = array_key_exists('concluida', $s)
                  ? ! empty($s['concluida'])
                  : trim((string) ($s['nome'] ?? $s['displayName'] ?? $s['responsavel'] ?? '')) !== '';
              $statusLocal = $s['status'] ?? null;
              if ($statusLocal === null || $statusLocal === '') {
                  $statusLocal = $concluida
                      ? 'Assinado digitalmente'
                      : 'Aguardando assinatura';
              }
              $assinante = [
                'nome' => $concluida
                    ? ($s['nome'] ?? ($s['displayName'] ?? $s['account'] ?? $s['email'] ?? $s['responsavel'] ?? ''))
                    : '',
                'cargo' => $s['cargo'] ?? '',
                'account' => $s['account'] ?? null,
                'quando' => $concluida ? ($s['quando'] ?? null) : null,
                'status' => $statusLocal,
                'codigo_validacao' => $concluida ? ($s['codigo_validacao'] ?? null) : null,
                'url_validacao' => $concluida ? ($s['url_validacao'] ?? null) : null,
              ];
            @endphp
            @include('assinatura::partials.bloco-assinante', [
              'assinante' => $assinante,
              'cor' => ($identidade['cor'] ?? null) ?: '#0f4c5c',
            ])
        @empty
            <p class="texto-suave">Nenhum signatário.</p>
        @endforelse
    </div>
</div>
@endsection
