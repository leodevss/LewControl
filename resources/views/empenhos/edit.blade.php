@extends('layouts.app')

@section('title', 'Editar Empenho')

@section('content')
<style>
    .form-card {
        background: var(--surface);
        border: 1px solid var(--border);
        border-radius: var(--radius);
        overflow: hidden;
    }
    .form-card-header {
        padding: 1rem 1.5rem;
        border-bottom: 1px solid var(--border);
        display: flex;
        align-items: center;
        gap: 0.6rem;
    }
    .form-card-header .hicon {
        width: 32px; height: 32px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 0.9rem;
        flex-shrink: 0;
    }
    .form-card-header h5 {
        font-size: 0.9rem;
        font-weight: 700;
        color: var(--text-primary);
        margin: 0;
    }
    .form-card-body { padding: 1.5rem; }
    .divider {
        height: 1px;
        background: var(--border);
        margin: 1.5rem 0;
    }
    .info-note {
        display: flex;
        align-items: flex-start;
        gap: 0.5rem;
        padding: 0.75rem 1rem;
        background: var(--bg);
        border-radius: var(--radius-sm);
        font-size: 0.72rem;
        color: var(--text-tertiary);
        margin-top: 0.5rem;
    }
    .info-note i { font-size: 0.8rem; margin-top: 1px; flex-shrink: 0; }

    /* Saldo info card */
    .saldo-card {
        background: var(--surface);
        border: 1px solid var(--border);
        border-radius: var(--radius);
        padding: 1.25rem 1.5rem;
        margin-bottom: 1rem;
    }
    .saldo-card-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 0.75rem;
    }
    .saldo-card-label {
        font-size: 0.72rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        color: var(--text-secondary);
    }
    .saldo-card-badge {
        font-size: 0.7rem;
        font-weight: 700;
        padding: 3px 10px;
        border-radius: 6px;
    }
    .saldo-card-badge.danger { background: rgba(239,68,68,0.1); color: #ef4444; }
    .saldo-card-badge.warning { background: rgba(245,158,11,0.1); color: #f59e0b; }
    .saldo-card-badge.success { background: rgba(16,185,129,0.1); color: #10b981; }
    .progress-thin {
        height: 6px;
        background: #f1f5f9;
        border-radius: 10px;
        overflow: hidden;
        margin-bottom: 0.75rem;
    }
    .progress-thin .bar {
        height: 100%;
        border-radius: 10px;
        transition: width 0.5s ease;
    }
    .saldo-card-footer {
        display: flex;
        align-items: center;
        justify-content: space-between;
    }
    .saldo-card-footer span {
        font-size: 0.72rem;
        color: var(--text-tertiary);
    }
    .saldo-card-footer strong {
        color: var(--text-primary);
    }
</style>

<div class="row justify-content-center">
    <div class="col-lg-7">

        {{-- Saldo consumption card --}}
        @php
            $consumido = $empenho->valor_total - $empenho->saldo_atual;
            $percentual = $empenho->valor_total > 0
                ? round(($empenho->saldo_atual / $empenho->valor_total) * 100, 1)
                : 0;
            $corBarra = $percentual < 20 ? 'danger' : ($percentual < 50 ? 'warning' : 'success');
        @endphp
        <div class="saldo-card">
            <div class="saldo-card-header">
                <span class="saldo-card-label"><i class="bi bi-pie-chart me-1"></i> Consumo do Empenho</span>
                <span class="saldo-card-badge {{ $corBarra }}">{{ $percentual }}% disponível</span>
            </div>
            <div class="progress-thin">
                <div class="bar" style="width:{{ $percentual }}%;
                    @if($corBarra === 'danger') background:linear-gradient(90deg,#ef4444,#f87171);
                    @elseif($corBarra === 'warning') background:linear-gradient(90deg,#f59e0b,#fbbf24);
                    @else background:linear-gradient(90deg,#10b981,#34d399);
                    @endif
                "></div>
            </div>
            <div class="saldo-card-footer">
                <span>Consumido: <strong>R$ {{ number_format($consumido, 2, ',', '.') }}</strong></span>
                <span>Saldo: <strong style="color:{{ $corBarra === 'danger' ? '#ef4444' : ($corBarra === 'warning' ? '#f59e0b' : '#10b981') }};">R$ {{ number_format($empenho->saldo_atual, 2, ',', '.') }}</strong></span>
            </div>
        </div>

        {{-- Edit form card --}}
        <div class="form-card">
            <div class="form-card-header">
                <div class="hicon" style="background:var(--accent-subtle);color:var(--accent);">
                    <i class="bi bi-pencil-square"></i>
                </div>
                <h5>Editar Empenho</h5>
            </div>
            <div class="form-card-body">
                <form action="{{ route('empenhos.update', $empenho) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="mb-4">
                        <label for="cliente_id" class="form-label">Cliente / Órgão</label>
                        <select class="form-select @error('cliente_id') is-invalid @enderror"
                                id="cliente_id" name="cliente_id" required>
                            <option value="">Selecione o cliente...</option>
                            @foreach($clientes as $cliente)
                                <option value="{{ $cliente->id }}"
                                    {{ old('cliente_id', $empenho->cliente_id) == $cliente->id ? 'selected' : '' }}>
                                    {{ $cliente->nome_orgao }} — {{ $cliente->cidade }}
                                    ({{ $cliente->rota->nome ?? 'Sem Rota' }})
                                </option>
                            @endforeach
                        </select>
                        @error('cliente_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label for="numero_empenho" class="form-label">Número do Empenho</label>
                        <input type="text" class="form-control @error('numero_empenho') is-invalid @enderror"
                               id="numero_empenho" name="numero_empenho"
                               value="{{ old('numero_empenho', $empenho->numero_empenho) }}" required>
                        @error('numero_empenho')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-4">
                            <label for="valor_total" class="form-label">Valor Total (R$)</label>
                            <input type="hidden" id="valor_total" name="valor_total" value="{{ old('valor_total', $empenho->valor_total) }}">
                            <input type="text" class="form-control @error('valor_total') is-invalid @enderror"
                                   id="valor_total_display" data-mask="money" data-target="valor_total"
                                   required>
                            @error('valor_total')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <div class="info-note">
                                <i class="bi bi-info-circle"></i>
                                <span>Já consumido: R$ {{ number_format($consumido, 2, ',', '.') }}. O saldo será recalculado.</span>
                            </div>
                        </div>

                        <div class="col-md-6 mb-4">
                            <label for="data_validade" class="form-label">Data de Validade</label>
                            <input type="date" class="form-control @error('data_validade') is-invalid @enderror"
                                   id="data_validade" name="data_validade"
                                   value="{{ old('data_validade', $empenho->data_validade) }}" required>
                            @error('data_validade')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="mb-4">
                        <label for="ativo" class="form-label">Situação</label>
                        <select class="form-select @error('ativo') is-invalid @enderror"
                                id="ativo" name="ativo" required>
                            <option value="1" {{ old('ativo', $empenho->ativo) == 1 ? 'selected' : '' }}>Ativo</option>
                            <option value="0" {{ old('ativo', $empenho->ativo) == 0 ? 'selected' : '' }}>Inativo</option>
                        </select>
                        @error('ativo')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="divider"></div>

                    <div class="d-flex justify-content-between">
                        <a href="{{ route('empenhos.index') }}" class="btn btn-light px-4">Cancelar</a>
                        <button type="submit" class="btn btn-primary px-5 fw-bold">
                            <i class="bi bi-check-lg me-1"></i> Atualizar
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
