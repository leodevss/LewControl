@extends('layouts.app')

@section('title', 'Faturamento e Cobrança')

@section('content')
<style>
    .page-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 1.5rem;
    }
    .page-header h2 {
        font-size: 1.25rem;
        font-weight: 800;
        letter-spacing: -0.4px;
        color: var(--text-primary);
        margin: 0;
    }

    /* Stats Cards */
    .stats-grid {
        display: grid;
        grid-template-columns: repeat(5, 1fr);
        gap: 0.75rem;
        margin-bottom: 1.5rem;
    }
    .stat-card {
        background: var(--surface);
        border: 1px solid var(--border);
        border-radius: 12px;
        padding: 0.75rem 1rem;
    }
    .stat-label {
        font-size: 0.7rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        color: var(--text-tertiary);
        margin-bottom: 0.35rem;
    }
    .stat-value {
        font-size: 1.75rem;
        font-weight: 800;
        color: var(--text-primary);
    }
    .stat-value.money {
        color: #10b981;
    }

    /* Kanban Board */
    .kanban-board {
        display: grid;
        grid-template-columns: repeat(5, 1fr);
        gap: 1rem;
        margin-bottom: 2rem;
    }
    .kanban-column {
        background: var(--bg);
        border-radius: 12px;
        padding: 1rem;
        min-height: 300px;
        max-height: 75vh;
        display: flex;
        flex-direction: column;
    }
    .kanban-cards {
        flex: 1;
        overflow-y: auto;
        padding-right: 4px;
    }
    .kanban-cards::-webkit-scrollbar {
        width: 4px;
    }
    .kanban-cards::-webkit-scrollbar-track {
        background: transparent;
    }
    .kanban-cards::-webkit-scrollbar-thumb {
        background: var(--border);
        border-radius: 4px;
    }
    .kanban-cards::-webkit-scrollbar-thumb:hover {
        background: var(--text-tertiary);
    }
    .kanban-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 0.75rem;
        padding-bottom: 0.75rem;
        border-bottom: 2px solid var(--border);
    }
    .kanban-title {
        font-size: 0.75rem;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.3px;
        color: var(--text-secondary);
    }
    .kanban-count {
        font-size: 0.7rem;
        font-weight: 700;
        color: var(--text-tertiary);
        background: var(--surface);
        padding: 2px 8px;
        border-radius: 6px;
    }

    /* OS Card */
    .os-card {
        background: var(--surface);
        border: 1px solid var(--border);
        border-radius: 10px;
        padding: 0.85rem;
        margin-bottom: 0.75rem;
        cursor: pointer;
        transition: var(--transition);
    }
    .os-card:hover {
        border-color: var(--accent);
        box-shadow: 0 2px 8px rgba(99, 102, 241, 0.1);
    }
    .os-card-header {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        margin-bottom: 0.5rem;
    }
    .os-id {
        font-size: 0.7rem;
        font-weight: 700;
        color: var(--text-tertiary);
    }
    .os-valor {
        font-size: 0.85rem;
        font-weight: 800;
        color: #10b981;
    }
    .os-cliente {
        font-size: 0.8rem;
        font-weight: 700;
        color: var(--text-primary);
        margin-bottom: 0.25rem;
    }
    .os-tipo {
        font-size: 0.68rem;
        font-weight: 600;
        color: var(--accent);
        background: var(--accent-subtle);
        padding: 2px 6px;
        border-radius: 4px;
        display: inline-block;
        margin-bottom: 0.5rem;
    }
    .os-info {
        font-size: 0.7rem;
        color: var(--text-tertiary);
        margin-top: 0.5rem;
        padding-top: 0.5rem;
        border-top: 1px solid var(--border);
    }
    .os-nf {
        font-size: 0.72rem;
        font-weight: 600;
        color: var(--text-secondary);
    }
    .os-actions {
        margin-top: 0.5rem;
        display: flex;
        gap: 0.35rem;
    }
    .btn-xs {
        padding: 0.25rem 0.65rem;
        font-size: 0.7rem;
        font-weight: 600;
        border-radius: 6px;
    }

    /* Cores por status */
    .kanban-column:nth-child(1) .kanban-header { border-color: #f59e0b; }
    .kanban-column:nth-child(1) .kanban-title { color: #f59e0b; }
    .kanban-column:nth-child(2) .kanban-header { border-color: #3b82f6; }
    .kanban-column:nth-child(2) .kanban-title { color: #3b82f6; }
    .kanban-column:nth-child(3) .kanban-header { border-color: #8b5cf6; }
    .kanban-column:nth-child(3) .kanban-title { color: #8b5cf6; }
    .kanban-column:nth-child(4) .kanban-header { border-color: #ef4444; }
    .kanban-column:nth-child(4) .kanban-title { color: #ef4444; }
    .kanban-column:nth-child(5) .kanban-header { border-color: #10b981; }
    .kanban-column:nth-child(5) .kanban-title { color: #10b981; }

    .alert-warning-soft {
        background: #fef3c7;
        color: #92400e;
        padding: 0.5rem 0.75rem;
        border-radius: 6px;
        font-size: 0.7rem;
        margin-bottom: 0.5rem;
    }
</style>

{{-- Header --}}
<div class="page-header">
    <div>
        <h2><i class="bi bi-cash-stack me-2" style="color:#10b981;"></i>Faturamento e Cobrança</h2>
        <span style="font-size:0.72rem;color:var(--text-tertiary);font-weight:500;">
            Gestão de Notas Fiscais e Cobranças
        </span>
    </div>
</div>

{{-- Stats --}}
<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-label">Total a Receber</div>
        <div class="stat-value money">R$ {{ number_format($totalAReceber, 2, ',', '.') }}</div>
    </div>
    <div class="stat-card">
        <div class="stat-label">Pendentes</div>
        <div class="stat-value">{{ $totalPendente }}</div>
    </div>
    <div class="stat-card">
        <div class="stat-label">A Faturar</div>
        <div class="stat-value">{{ $aFaturar->count() }}</div>
    </div>
    <div class="stat-card">
        <div class="stat-label">Em Cobrança</div>
        <div class="stat-value">{{ $emCobranca->count() }}</div>
    </div>
    <div class="stat-card">
        <div class="stat-label">Pagos (últimos)</div>
        <div class="stat-value">{{ $pago->count() }}</div>
    </div>
</div>

{{-- Kanban Board --}}
<div class="kanban-board">
    {{-- Coluna 1: A Faturar --}}
    <div class="kanban-column">
        <div class="kanban-header">
            <div class="kanban-title"><i class="bi bi-clipboard-check me-1"></i> A Faturar</div>
            <div class="kanban-count">{{ $aFaturar->count() }}</div>
        </div>
        <div class="kanban-cards">
        @forelse($aFaturar as $os)
            <div class="os-card" data-bs-toggle="modal" data-bs-target="#modalEmitir{{ $os->id }}">
                <div class="os-card-header">
                    <span class="os-id">OS #{{ $os->id }}</span>
                    <span class="os-valor">R$ {{ number_format($os->valor, 2, ',', '.') }}</span>
                </div>
                <div class="os-cliente">{{ $os->empenho->cliente->nome_orgao }}</div>
                @if($os->tipoServico)
                    <span class="os-tipo">{{ $os->tipoServico->nome }}</span>
                @endif
                <div class="os-info">
                    Executado em: {{ \Carbon\Carbon::parse($os->data_execucao)->format('d/m/Y') }}
                </div>
            </div>

            {{-- Modal Emitir NF --}}
            <div class="modal fade" id="modalEmitir{{ $os->id }}" tabindex="-1">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title">Emitir Nota Fiscal - OS #{{ $os->id }}</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <form action="{{ route('faturamento.emitir_nota', $os) }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            <div class="modal-body">
                                <div class="mb-3">
                                    <label class="form-label">Número da NF *</label>
                                    <input type="text" name="numero_nf" class="form-control" required>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Data de Emissão *</label>
                                    <input type="date" name="data_emissao_nf" class="form-control" value="{{ date('Y-m-d') }}" required>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Data de Vencimento</label>
                                    <input type="date" name="data_vencimento_nf" class="form-control">
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Anexar PDF da NF</label>
                                    <input type="file" name="arquivo_nf" class="form-control" accept=".pdf">
                                    <small class="text-muted">Arquivo PDF, máximo 10MB</small>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                                <button type="submit" class="btn btn-primary">Emitir NF</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        @empty
            <p style="font-size:0.75rem;color:var(--text-tertiary);text-align:center;padding:1rem;">Nenhuma OS para faturar</p>
        @endforelse
        </div>
    </div>

    {{-- Coluna 2: NF Emitida --}}
    <div class="kanban-column">
        <div class="kanban-header">
            <div class="kanban-title"><i class="bi bi-file-earmark-text me-1"></i> NF Emitida</div>
            <div class="kanban-count">{{ $nfEmitida->count() }}</div>
        </div>
        <div class="kanban-cards">
        @forelse($nfEmitida as $os)
            <div class="os-card">
                <div class="os-card-header">
                    <span class="os-id">OS #{{ $os->id }}</span>
                    <span class="os-valor">R$ {{ number_format($os->valor, 2, ',', '.') }}</span>
                </div>
                <div class="os-cliente">{{ $os->empenho->cliente->nome_orgao }}</div>
                <div class="os-nf">NF: {{ $os->numero_nf }}</div>
                @if($os->arquivo_nf)
                    <a href="{{ asset('storage/' . $os->arquivo_nf) }}" target="_blank" style="font-size:0.7rem;color:#10b981;text-decoration:none;">
                        <i class="bi bi-file-pdf"></i> PDF Anexado
                    </a>
                @endif
                <div class="os-info">
                    Emitida em: {{ \Carbon\Carbon::parse($os->data_emissao_nf)->format('d/m/Y') }}
                </div>
                <div class="os-actions">
                    <a href="{{ route('faturamento.gerar_email', $os) }}" class="btn btn-xs btn-outline-primary" onclick="event.stopPropagation()" title="Abrir email pronto no Gmail">
                        <i class="bi bi-envelope"></i> Gerar Email
                    </a>
                    <button class="btn btn-xs btn-outline-success" data-bs-toggle="modal" data-bs-target="#modalEnviar{{ $os->id }}" onclick="event.stopPropagation()">
                        <i class="bi bi-check"></i> Enviar
                    </button>
                </div>
            </div>

            {{-- Modal Enviar NF --}}
            <div class="modal fade" id="modalEnviar{{ $os->id }}" tabindex="-1">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title">Enviar NF - {{ $os->numero_nf }}</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <form action="{{ route('faturamento.enviar_nota', $os) }}" method="POST">
                            @csrf
                            <div class="modal-body">
                                <div class="mb-3">
                                    <label class="form-label">Data de Envio *</label>
                                    <input type="date" name="data_envio_nf" class="form-control" value="{{ date('Y-m-d') }}" required>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                                <button type="submit" class="btn btn-primary">Marcar como Enviada</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        @empty
            <p style="font-size:0.75rem;color:var(--text-tertiary);text-align:center;padding:1rem;">Nenhuma NF emitida</p>
        @endforelse
        </div>
    </div>

    {{-- Coluna 3: NF Enviada --}}
    <div class="kanban-column">
        <div class="kanban-header">
            <div class="kanban-title"><i class="bi bi-send me-1"></i> NF Enviada</div>
            <div class="kanban-count">{{ $nfEnviada->count() }}</div>
        </div>
        <div class="kanban-cards">
        @forelse($nfEnviada as $os)
            <div class="os-card" data-bs-toggle="modal" data-bs-target="#modalCobrar{{ $os->id }}">
                <div class="os-card-header">
                    <span class="os-id">OS #{{ $os->id }}</span>
                    <span class="os-valor">R$ {{ number_format($os->valor, 2, ',', '.') }}</span>
                </div>
                <div class="os-cliente">{{ $os->empenho->cliente->nome_orgao }}</div>
                <div class="os-nf">NF: {{ $os->numero_nf }}</div>
                <div class="os-info">
                    Enviada em: {{ \Carbon\Carbon::parse($os->data_envio_nf)->format('d/m/Y') }}
                </div>
            </div>

            {{-- Modal Registrar Cobrança --}}
            <div class="modal fade" id="modalCobrar{{ $os->id }}" tabindex="-1">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title">Registrar Cobrança - NF {{ $os->numero_nf }}</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <form action="{{ route('faturamento.registrar_cobranca', $os) }}" method="POST">
                            @csrf
                            <div class="modal-body">
                                <div class="mb-3">
                                    <label class="form-label">Quem Cobrou</label>
                                    <input type="text" name="responsavel_cobranca" class="form-control" value="{{ auth()->user()->name }}" placeholder="Nome de quem fez a cobrança">
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Quem Atendeu (Prefeitura)</label>
                                    <input type="text" name="contato_cliente" class="form-control" placeholder="Nome de quem atendeu">
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Observação</label>
                                    <textarea name="observacao" class="form-control" rows="3" placeholder="O que foi dito? Prometeram pagar quando?"></textarea>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Próxima Cobrança</label>
                                    <input type="date" name="proxima_cobranca" class="form-control">
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                                <button type="submit" class="btn btn-primary">Registrar Cobrança</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        @empty
            <p style="font-size:0.75rem;color:var(--text-tertiary);text-align:center;padding:1rem;">Nenhuma NF enviada</p>
        @endforelse
        </div>
    </div>

    {{-- Coluna 4: Em Cobrança --}}
    <div class="kanban-column">
        <div class="kanban-header">
            <div class="kanban-title"><i class="bi bi-clock-history me-1"></i> Em Cobrança</div>
            <div class="kanban-count">{{ $emCobranca->count() }}</div>
        </div>
        <div class="kanban-cards">
        @forelse($emCobranca as $os)
            @php
                $ultimaCobranca = $os->cobrancas->first();
                $diasVencido = $os->data_vencimento_nf ? now()->diffInDays($os->data_vencimento_nf, false) : null;
            @endphp
            <div class="os-card" data-bs-toggle="modal" data-bs-target="#modalPagar{{ $os->id }}">
                @if($diasVencido !== null && $diasVencido < 0)
                    <div class="alert-warning-soft"><i class="bi bi-exclamation-triangle me-1"></i> Vencida há {{ abs($diasVencido) }} dias</div>
                @endif
                <div class="os-card-header">
                    <span class="os-id">OS #{{ $os->id }}</span>
                    <span class="os-valor">R$ {{ number_format($os->valor, 2, ',', '.') }}</span>
                </div>
                <div class="os-cliente">{{ $os->empenho->cliente->nome_orgao }}</div>
                <div class="os-nf">NF: {{ $os->numero_nf }}</div>
                <div class="os-info">
                    Cobranças: {{ $os->cobrancas->count() }}x
                    @if($ultimaCobranca)
                        <br>Última: {{ $ultimaCobranca->data_cobranca->format('d/m/Y') }}
                    @endif
                </div>
                <div class="os-actions">
                    <button class="btn btn-xs btn-outline-primary" data-bs-toggle="modal" data-bs-target="#modalCobrar{{ $os->id }}" onclick="event.stopPropagation()">
                        + Cobrar
                    </button>
                </div>
            </div>

            {{-- Modal Registrar Pagamento --}}
            <div class="modal fade" id="modalPagar{{ $os->id }}" tabindex="-1">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title">Registrar Pagamento - NF {{ $os->numero_nf }}</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <form action="{{ route('faturamento.registrar_pagamento', $os) }}" method="POST">
                            @csrf
                            <div class="modal-body">
                                <div class="mb-3">
                                    <label class="form-label">Data do Pagamento *</label>
                                    <input type="date" name="data_pagamento" class="form-control" value="{{ date('Y-m-d') }}" required>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Valor Pago *</label>
                                    <input type="number" step="0.01" name="valor_pago" class="form-control" value="{{ $os->valor }}" required>
                                </div>

                                @if($os->cobrancas->count() > 0)
                                    <hr>
                                    <h6 style="font-size:0.8rem;margin-bottom:0.75rem;">Histórico de Cobranças</h6>
                                    <div style="max-height:200px;overflow-y:auto;">
                                        @foreach($os->cobrancas as $cob)
                                            <div style="font-size:0.75rem;padding:0.5rem;background:var(--bg);border-radius:6px;margin-bottom:0.5rem;">
                                                <strong>{{ $cob->data_cobranca->format('d/m/Y H:i') }}</strong>
                                                @if($cob->contato_cliente)
                                                    <br>Atendeu: {{ $cob->contato_cliente }}
                                                @endif
                                                @if($cob->observacao)
                                                    <br>{{ $cob->observacao }}
                                                @endif
                                            </div>
                                        @endforeach
                                    </div>
                                @endif
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                                <button type="submit" class="btn btn-success">Confirmar Pagamento</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        @empty
            <p style="font-size:0.75rem;color:var(--text-tertiary);text-align:center;padding:1rem;">Nenhuma em cobrança</p>
        @endforelse
        </div>
    </div>

    {{-- Coluna 5: Pago --}}
    <div class="kanban-column">
        <div class="kanban-header">
            <div class="kanban-title"><i class="bi bi-check-circle me-1"></i> Pago</div>
            <div class="kanban-count">{{ $pago->count() }}</div>
        </div>
        <div class="kanban-cards">
        @forelse($pago as $os)
            <div class="os-card">
                <div class="os-card-header">
                    <span class="os-id">OS #{{ $os->id }}</span>
                    <span class="os-valor">R$ {{ number_format($os->valor_pago ?? $os->valor, 2, ',', '.') }}</span>
                </div>
                <div class="os-cliente">{{ $os->empenho->cliente->nome_orgao }}</div>
                <div class="os-nf">NF: {{ $os->numero_nf }}</div>
                <div class="os-info">
                    Pago em: {{ \Carbon\Carbon::parse($os->data_pagamento)->format('d/m/Y') }}
                </div>
            </div>
        @empty
            <p style="font-size:0.75rem;color:var(--text-tertiary);text-align:center;padding:1rem;">Nenhum pagamento recente</p>
        @endforelse
        </div>
    </div>
</div>

@endsection
