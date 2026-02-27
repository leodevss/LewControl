<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Viagem #{{ $viagem->id }} — {{ \Carbon\Carbon::parse($viagem->data_viagem)->format('d/m/Y') }}</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: DejaVu Sans, sans-serif; font-size: 9px; color: #222; line-height: 1.45; }

        /* ── Header ── */
        .header {
            background: #1a1a2e;
            color: #fff;
            padding: 14px 20px;
        }
        .header table { width: 100%; }
        .header .title { font-size: 15px; font-weight: bold; letter-spacing: 0.5px; }
        .header .subtitle { font-size: 8px; opacity: 0.65; margin-top: 1px; }
        .header .num { font-size: 22px; font-weight: bold; text-align: right; }

        /* ── Section titles ── */
        .section-title {
            font-size: 9px;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 0.8px;
            color: #1a1a2e;
            padding: 6px 0 4px;
            margin: 12px 20px 0;
            border-bottom: 2px solid #1a1a2e;
        }

        /* ── Info table ── */
        .info-table {
            width: calc(100% - 40px);
            margin: 6px 20px 0;
            border-collapse: collapse;
        }
        .info-table td {
            padding: 5px 8px;
            border: 1px solid #ddd;
            vertical-align: top;
        }
        .info-table .lbl {
            font-size: 7px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: #888;
            font-weight: bold;
        }
        .info-table .val {
            font-size: 10px;
            font-weight: bold;
            color: #1a1a2e;
        }

        /* ── Checklist ── */
        .checklist {
            width: calc(100% - 40px);
            margin: 6px 20px 0;
            border-collapse: collapse;
        }
        .checklist td {
            padding: 4px 8px;
            border: 1px solid #ddd;
            font-size: 9px;
        }
        .checklist .ck {
            width: 18px;
            text-align: center;
            font-size: 11px;
            color: #bbb;
        }

        /* ── Team banner ── */
        .team-banner {
            background: #f0f3ff;
            margin: 14px 20px 0;
            padding: 8px 12px;
            border-left: 4px solid #4f46e5;
        }
        .team-banner .team-name { font-size: 11px; font-weight: bold; color: #1a1a2e; }
        .team-banner .team-members { font-size: 8px; color: #555; margin-top: 1px; }

        /* ── City header ── */
        .city-header {
            background: #f8f9fa;
            padding: 5px 12px;
            margin: 0 20px;
            font-size: 10px;
            font-weight: bold;
            color: #1a1a2e;
            border-left: 3px solid #f59e0b;
            border-right: 1px solid #ddd;
        }

        /* ── OS Table ── */
        .os-table {
            width: calc(100% - 40px);
            margin: 0 20px;
            border-collapse: collapse;
        }
        .os-table th {
            background: #eee;
            padding: 4px 6px;
            font-size: 7px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: #555;
            font-weight: bold;
            text-align: left;
            border: 1px solid #ddd;
        }
        .os-table td {
            padding: 5px 6px;
            border: 1px solid #ddd;
            font-size: 8.5px;
            vertical-align: top;
        }
        .os-table .col-num { width: 22px; text-align: center; font-weight: bold; color: #888; }
        .os-table .col-tipo { width: 75px; }
        .os-table .col-pri { width: 48px; text-align: center; }
        .os-table .col-tempo { width: 45px; text-align: center; }
        .os-table .col-compl { width: 58px; text-align: center; }

        .os-table .detail {
            font-size: 7.5px;
            color: #777;
            margin-top: 1px;
        }

        .badge {
            display: inline-block;
            padding: 1px 5px;
            border-radius: 3px;
            font-size: 7px;
            font-weight: bold;
        }
        .badge-alta { background: #fee2e2; color: #dc2626; }
        .badge-normal { background: #fef9c3; color: #a16207; }
        .badge-baixa { background: #f3f4f6; color: #6b7280; }
        .badge-tipo { background: #eef2ff; color: #4f46e5; }

        /* ── Team summary ── */
        .team-summary {
            margin: 0 20px;
            padding: 6px 12px;
            background: #f8f9fa;
            border: 1px solid #ddd;
            border-top: none;
            font-size: 8.5px;
            color: #555;
        }

        /* ── Total bar ── */
        .total-bar {
            margin: 14px 20px 0;
            background: #1a1a2e;
            color: #fff;
            border-radius: 4px;
            overflow: hidden;
        }
        .total-bar table { width: 100%; border-collapse: collapse; }
        .total-bar td { padding: 8px 12px; }
        .total-bar .t-lbl { font-size: 7px; opacity: 0.6; text-transform: uppercase; letter-spacing: 0.5px; }
        .total-bar .t-val { font-size: 13px; font-weight: bold; }

        /* ── Observações ── */
        .obs-box {
            margin: 10px 20px 0;
            padding: 7px 10px;
            background: #fffbeb;
            border: 1px solid #fde68a;
            font-size: 8.5px;
            color: #92400e;
        }

        /* ── Assinaturas ── */
        .signature-line {
            border-top: 1px solid #333;
            padding-top: 4px;
            text-align: center;
            font-size: 8px;
            color: #555;
            margin-top: 35px;
        }

        /* ── Footer ── */
        .footer {
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            padding: 5px 20px;
            font-size: 7px;
            color: #bbb;
            border-top: 1px solid #eee;
            text-align: center;
        }

        .page-break { page-break-before: always; }
    </style>
</head>
<body>

@php
    $totalGeralMinutos = 0;
    $totalGeralOS = 0;

    foreach ($osPorEquipe as $d) {
        foreach ($d['ordens'] as $os) {
            $totalGeralOS++;
            $totalGeralMinutos += $tempos[$os->complexidade ?? 'simples'] ?? 60;
        }
    }
@endphp

{{-- ═══════════ CABEÇALHO ═══════════ --}}
<div class="header">
    <table>
        <tr>
            <td>
                <div class="title">ORDEM DE VIAGEM</div>
                <div class="subtitle">LewControl — Gestão de Manutenção</div>
            </td>
            <td class="num">#{{ $viagem->id }}</td>
        </tr>
    </table>
</div>

{{-- ═══════════ DADOS DA VIAGEM ═══════════ --}}
<div class="section-title">Dados da Viagem</div>
<table class="info-table">
    <tr>
        <td width="30%">
            <div class="lbl">Rota / Região</div>
            <div class="val">{{ $viagem->rota->nome }}</div>
        </td>
        <td width="18%">
            <div class="lbl">Data</div>
            <div class="val">{{ \Carbon\Carbon::parse($viagem->data_viagem)->format('d/m/Y') }}</div>
        </td>
        <td width="14%">
            <div class="lbl">Saída</div>
            <div class="val">{{ $viagem->horario_saida ? \Carbon\Carbon::parse($viagem->horario_saida)->format('H:i') : '07:00' }}h</div>
        </td>
        <td width="20%">
            <div class="lbl">Total de OS</div>
            <div class="val">{{ $totalGeralOS }}</div>
        </td>
        <td width="18%">
            <div class="lbl">Tempo de Serviço</div>
            <div class="val">{{ intdiv($totalGeralMinutos, 60) }}h{{ ($totalGeralMinutos % 60) > 0 ? ' ' . ($totalGeralMinutos % 60) . 'min' : '' }}</div>
        </td>
    </tr>
</table>

{{-- ═══════════ EQUIPES ═══════════ --}}
<div class="section-title">Equipes</div>
<table class="info-table">
    <tr>
        @foreach($osPorEquipe as $dados)
            <td width="{{ count($osPorEquipe) > 1 ? '50%' : '100%' }}">
                <div class="lbl">{{ $loop->first ? 'Equipe Principal' : 'Segunda Equipe' }}</div>
                <div class="val">{{ $dados['equipe']->nome }}</div>
                <div style="font-size:8px;color:#555;margin-top:2px;">
                    @foreach($dados['equipe']->membros as $m)
                        {{ $m->nome }}{{ $m->cargo === 'lider' ? ' (Líder)' : '' }}{{ !$loop->last ? ', ' : '' }}
                    @endforeach
                </div>
            </td>
        @endforeach
    </tr>
</table>

{{-- ═══════════ OBSERVAÇÕES ═══════════ --}}
@if($viagem->observacoes)
    <div class="obs-box">
        <strong>Observações:</strong> {{ $viagem->observacoes }}
    </div>
@endif

{{-- ═══════════ CHECKLIST DE MATERIAIS ═══════════ --}}
@if($viagem->materiais)
    @php
        $itens = array_filter(array_map('trim', explode("\n", $viagem->materiais)));
    @endphp
    @if(count($itens) > 0)
        <div class="section-title">Checklist — Materiais & Equipamentos</div>
        <table class="checklist">
            @foreach($itens as $item)
                <tr>
                    <td class="ck">☐</td>
                    <td>{{ $item }}</td>
                </tr>
            @endforeach
        </table>
    @endif
@endif

{{-- ═══════════ SERVIÇOS POR EQUIPE ═══════════ --}}
@php $contadorGeral = 0; @endphp
@foreach($osPorEquipe as $dados)
    @php
        $equipe = $dados['equipe'];
        $ordens = $dados['ordens'];
        $tempoEquipe = 0;
    @endphp

    <div class="team-banner">
        <div class="team-name">{{ $equipe->nome }}</div>
        <div class="team-members">
            @foreach($equipe->membros as $m)
                {{ $m->nome }}{{ $m->cargo === 'lider' ? ' (Líder)' : '' }}{{ !$loop->last ? '  •  ' : '' }}
            @endforeach
            — {{ $ordens->count() }} serviço(s)
        </div>
    </div>

    @if($ordens->count() > 0)
        @php
            $ordensPorCidade = $ordens->groupBy(function($os) {
                return $os->empenho->cliente->cidade ?? 'Sem cidade';
            });
        @endphp

        @foreach($ordensPorCidade as $cidade => $osNaCidade)
            <div class="city-header">{{ $cidade }} ({{ $osNaCidade->count() }} serviço{{ $osNaCidade->count() > 1 ? 's' : '' }})</div>

            <table class="os-table">
                <thead>
                    <tr>
                        <th class="col-num">#</th>
                        <th>Cliente / Local</th>
                        <th class="col-tipo">Tipo</th>
                        <th>Descrição do Serviço</th>
                        <th class="col-pri">Prior.</th>
                        <th class="col-compl">Compl.</th>
                        <th class="col-tempo">Tempo Est.</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($osNaCidade as $os)
                        @php
                            $minutos = $tempos[$os->complexidade ?? 'simples'] ?? 60;
                            $tempoEquipe += $minutos;
                            $contadorGeral++;
                            $cliente = $os->empenho->cliente;
                        @endphp
                        <tr>
                            <td class="col-num">{{ $contadorGeral }}</td>
                            <td>
                                <strong>{{ $cliente->nome_orgao ?? '—' }}</strong>
                                @if($cliente->endereco)
                                    <div class="detail">{{ $cliente->endereco }}</div>
                                @endif
                                @if($cliente->responsavel || $cliente->telefone)
                                    <div class="detail">
                                        {{ $cliente->responsavel ?? '' }}{{ $cliente->responsavel && $cliente->telefone ? ' — ' : '' }}{{ $cliente->telefone ?? '' }}
                                    </div>
                                @endif
                            </td>
                            <td class="col-tipo">
                                @if($os->tipoServico)
                                    <span class="badge badge-tipo">{{ $os->tipoServico->nome }}</span>
                                @else
                                    <span style="color:#aaa;">—</span>
                                @endif
                            </td>
                            <td>{{ $os->descricao_servico }}</td>
                            <td class="col-pri">
                                <span class="badge badge-{{ $os->prioridade }}">{{ ucfirst($os->prioridade) }}</span>
                            </td>
                            <td class="col-compl">{{ ucfirst($os->complexidade ?? 'simples') }}</td>
                            <td class="col-tempo">
                                {{ intdiv($minutos, 60) }}h{{ ($minutos % 60) > 0 ? str_pad($minutos % 60, 2, '0', STR_PAD_LEFT) : '' }}
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endforeach

        <div class="team-summary">
            <strong>Resumo {{ $equipe->nome }}:</strong>
            {{ $ordens->count() }} serviço(s)
            &nbsp;|&nbsp; Tempo estimado de serviço: {{ intdiv($tempoEquipe, 60) }}h{{ ($tempoEquipe % 60) > 0 ? ' ' . ($tempoEquipe % 60) . 'min' : '' }}
        </div>
    @else
        <div style="margin:0 20px;padding:8px 12px;border:1px solid #ddd;border-top:none;color:#999;font-size:8px;">
            Nenhuma OS atribuída a esta equipe.
        </div>
    @endif
@endforeach

{{-- ═══════════ RESUMO GERAL ═══════════ --}}
<div class="total-bar">
    <table>
        <tr>
            <td style="text-align:left;width:33%;">
                <div class="t-lbl">Total de Serviços</div>
                <div class="t-val">{{ $totalGeralOS }}</div>
            </td>
            <td style="text-align:center;width:34%;">
                <div class="t-lbl">Tempo Estimado de Serviço</div>
                <div class="t-val">{{ intdiv($totalGeralMinutos, 60) }}h{{ ($totalGeralMinutos % 60) > 0 ? ' ' . ($totalGeralMinutos % 60) . 'min' : '' }}</div>
            </td>
            <td style="text-align:right;width:33%;">
                <div class="t-lbl">Horário de Saída</div>
                <div class="t-val">{{ $viagem->horario_saida ? \Carbon\Carbon::parse($viagem->horario_saida)->format('H:i') : '07:00' }}h</div>
            </td>
        </tr>
    </table>
</div>

{{-- ═══════════ ASSINATURAS ═══════════ --}}
<div style="margin: 20px 20px 0;">
    <table width="100%">
        <tr>
            @foreach($osPorEquipe as $dados)
                <td width="{{ count($osPorEquipe) > 1 ? '46%' : '100%' }}" style="text-align: center;">
                    <div class="signature-line">
                        {{ $dados['equipe']->nome }}
                        @php $lider = $dados['equipe']->membros->firstWhere('cargo', 'lider'); @endphp
                        @if($lider) — {{ $lider->nome }} @endif
                    </div>
                </td>
                @if(!$loop->last)<td width="8%"></td>@endif
            @endforeach
        </tr>
    </table>
</div>

{{-- ═══════════ RODAPÉ ═══════════ --}}
<div class="footer">
    LewControl | Gerado em {{ now()->format('d/m/Y H:i') }} | Viagem #{{ $viagem->id }} — {{ $viagem->rota->nome }}
</div>

</body>
</html>
