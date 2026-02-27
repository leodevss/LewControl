<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Export AUVO — {{ now()->format('d/m/Y') }}</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 10px;
            color: #222;
            line-height: 1.4;
        }

        /* ── Header ── */
        .page-header {
            background: #6366f1;
            color: #fff;
            padding: 10px 16px;
            margin-bottom: 6px;
        }
        .page-header .title { font-size: 12px; font-weight: bold; }
        .page-header .subtitle { font-size: 7.5px; opacity: 0.85; margin-top: 1px; }

        /* ── OS Card (4 por página) ── */
        .os-card {
            border: 1.5px solid #333;
            margin: 0 16px 10px;
            page-break-inside: avoid;
            background: #fff;
        }

        .os-header {
            background: #f3f4f6;
            border-bottom: 1px solid #333;
            padding: 6px 10px;
        }
        .os-header .os-num {
            font-size: 11px;
            font-weight: bold;
            color: #111;
        }

        .os-body {
            padding: 8px 10px 10px;
        }

        /* ── Field (estilo AUVO) ── */
        .field {
            margin-bottom: 6px;
            display: flex;
            align-items: flex-start;
            gap: 6px;
        }
        .field .icon {
            width: 14px;
            flex-shrink: 0;
            color: #6366f1;
            font-size: 9px;
            margin-top: 1px;
        }
        .field .content {
            flex: 1;
        }
        .field .label {
            font-size: 7.5px;
            color: #666;
            font-weight: 600;
            margin-bottom: 1px;
        }
        .field .value {
            font-size: 9px;
            color: #111;
            font-weight: 600;
        }

        .divider {
            height: 1px;
            background: #e5e7eb;
            margin: 8px 0;
        }

        .badge {
            display: inline-block;
            padding: 2px 6px;
            border-radius: 3px;
            font-size: 8px;
            font-weight: bold;
        }
        .badge-alta { background: #fee2e2; color: #dc2626; }
        .badge-normal { background: #fef9c3; color: #a16207; }
        .badge-baixa { background: #f3f4f6; color: #6b7280; }

        /* ── Checkbox ── */
        .checkbox-area {
            margin-top: 8px;
            padding: 5px 8px;
            background: #f0fdf4;
            border: 1px dashed #10b981;
            display: flex;
            align-items: center;
            gap: 6px;
        }
        .checkbox {
            width: 12px;
            height: 12px;
            border: 2px solid #10b981;
            display: inline-block;
            flex-shrink: 0;
        }
        .checkbox-text {
            font-size: 7.5px;
            color: #065f46;
            font-weight: 600;
        }

        /* ── Footer ── */
        .page-footer {
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            padding: 5px 16px;
            font-size: 7px;
            color: #999;
            border-top: 1px solid #eee;
            text-align: center;
        }

        .page-break { page-break-after: always; }
    </style>
</head>
<body>

<div class="page-header">
    <div class="title">RELATÓRIO EXPORTAÇÃO AUVO</div>
    <div class="subtitle">
        LewControl — Gerado em {{ now()->format('d/m/Y H:i') }} —
        {{ $ordensServico->count() }} OS pendentes
        @if(request('periodo'))
            — Período:
            @if(request('periodo') == 'hoje')
                Hoje ({{ now()->format('d/m/Y') }})
            @elseif(request('periodo') == 'semana')
                Esta Semana ({{ now()->startOfWeek()->format('d/m') }} a {{ now()->endOfWeek()->format('d/m') }})
            @elseif(request('periodo') == 'mes')
                Este Mês ({{ now()->format('m/Y') }})
            @endif
        @endif
    </div>
</div>

@if($ordensServico->isEmpty())
    <div style="padding:3rem 2rem;text-align:center;">
        <div style="font-size:11px;color:#888;font-weight:600;">✓ Nenhuma OS pendente</div>
        <div style="font-size:8px;color:#bbb;margin-top:3px;">Todas as ordens estão concluídas ou faturadas.</div>
    </div>
@else
    @foreach($ordensServico as $index => $os)
        @php
            $cliente = $os->empenho->cliente;
            $lider = $os->equipe?->membros->firstWhere('cargo', 'lider');
        @endphp

        <div class="os-card">
            {{-- Header --}}
            <div class="os-header">
                <span class="os-num">TAREFA #{{ $os->id }}</span>
            </div>

            {{-- Body --}}
            <div class="os-body">
                {{-- De: --}}
                <div class="field">
                    <div class="icon">&#9654;</div>
                    <div class="content">
                        <div class="label">De:</div>
                        <div class="value">{{ auth()->user()->name ?? 'LewControl' }}</div>
                    </div>
                </div>

                {{-- Para: --}}
                <div class="field">
                    <div class="icon">&#9654;</div>
                    <div class="content">
                        <div class="label">Para:</div>
                        <div class="value">
                            @if($os->equipe)
                                {{ $os->equipe->nome }}
                                @if($lider)
                                    ({{ $lider->nome }})
                                @endif
                            @else
                                A DEFINIR
                            @endif
                        </div>
                    </div>
                </div>

                {{-- Data da tarefa --}}
                <div class="field">
                    <div class="icon">&#9654;</div>
                    <div class="content">
                        <div class="label">Data da tarefa:</div>
                        <div class="value">{{ \Carbon\Carbon::parse($os->data_execucao)->format('d/m/Y') }} às 08:00</div>
                    </div>
                </div>

                {{-- Prioridade --}}
                <div class="field">
                    <div class="icon">&#9654;</div>
                    <div class="content">
                        <div class="label">Prioridade:</div>
                        <div class="value">
                            <span class="badge badge-{{ $os->prioridade }}">{{ ucfirst($os->prioridade) }}</span>
                        </div>
                    </div>
                </div>

                {{-- Tipo --}}
                <div class="field">
                    <div class="icon">&#9654;</div>
                    <div class="content">
                        <div class="label">Tipo:</div>
                        <div class="value">
                            @if($os->tipoServico)
                                {{ $os->tipoServico->nome }}
                            @else
                                Manutenção Geral
                            @endif
                        </div>
                    </div>
                </div>

                {{-- Questionário padrão --}}
                @if($os->tipoServico)
                    <div class="field">
                        <div class="icon">&#9654;</div>
                        <div class="content">
                            <div class="label">Questionário padrão:</div>
                            <div class="value">{{ strtoupper($os->tipoServico->nome) }}</div>
                        </div>
                    </div>
                @endif

                <div class="divider"></div>

                {{-- Endereço --}}
                <div class="field">
                    <div class="icon">&#9654;</div>
                    <div class="content">
                        <div class="label">Endereço:</div>
                        <div class="value">
                            {{ $cliente->nome_orgao ?? '—' }}
                            @if($cliente->endereco)
                                - {{ $cliente->endereco }}
                            @endif
                            @if($cliente->cidade)
                                - {{ $cliente->cidade }}
                            @endif
                        </div>
                    </div>
                </div>

                {{-- Contato --}}
                @if($cliente->responsavel || $cliente->telefone)
                    <div class="field">
                        <div class="icon">&#9654;</div>
                        <div class="content">
                            <div class="label">Contato:</div>
                            <div class="value">
                                {{ $cliente->responsavel ?? '' }}{{ $cliente->responsavel && $cliente->telefone ? ' - ' : '' }}{{ $cliente->telefone ?? '' }}
                            </div>
                        </div>
                    </div>
                @endif

                {{-- Orientação (Descrição) --}}
                <div class="field">
                    <div class="icon">&#9654;</div>
                    <div class="content">
                        <div class="label">Orientação:</div>
                        <div class="value" style="line-height:1.5;">{{ $os->descricao_servico }}</div>
                    </div>
                </div>

                {{-- Código externo (Empenho) --}}
                <div class="field">
                    <div class="icon">&#9654;</div>
                    <div class="content">
                        <div class="label">Código externo:</div>
                        <div class="value">{{ $os->empenho->numero_empenho }}</div>
                    </div>
                </div>

                {{-- Checkbox --}}
                <div class="checkbox-area">
                    <div class="checkbox"></div>
                    <div class="checkbox-text">✓ Cadastrada no AUVO</div>
                </div>
            </div>
        </div>

        {{-- Page break a cada 4 OS --}}
        @if(($index + 1) % 4 == 0 && !$loop->last)
            <div class="page-break"></div>
            <div class="page-header">
                <div class="title">RELATÓRIO EXPORTAÇÃO AUVO (continuação)</div>
                <div class="subtitle">
                    Página {{ ceil(($index + 2) / 4) }}
                    @if(request('periodo'))
                        — Período:
                        @if(request('periodo') == 'hoje')
                            Hoje
                        @elseif(request('periodo') == 'semana')
                            Esta Semana
                        @elseif(request('periodo') == 'mes')
                            Este Mês
                        @endif
                    @endif
                </div>
            </div>
        @endif
    @endforeach
@endif

<div class="page-footer">
    LewControl — Export AUVO — {{ $ordensServico->count() }} tarefas
</div>

</body>
</html>
