@extends('layouts.app')

@section('title', 'Novo Empenho')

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
</style>

<div class="row justify-content-center">
    <div class="col-lg-7">
        <div class="form-card">
            <div class="form-card-header">
                <div class="hicon" style="background:var(--accent-subtle);color:var(--accent);">
                    <i class="bi bi-receipt"></i>
                </div>
                <h5>Cadastrar Empenho</h5>
            </div>
            <div class="form-card-body">
                <form action="{{ route('empenhos.store') }}" method="POST">
                    @csrf

                    <div class="mb-4">
                        <label for="cliente_id" class="form-label">Cliente / Órgão</label>
                        <select class="form-select @error('cliente_id') is-invalid @enderror"
                                id="cliente_id" name="cliente_id" required>
                            <option value="">Selecione o cliente...</option>
                            @foreach($clientes as $cliente)
                                <option value="{{ $cliente->id }}" {{ old('cliente_id') == $cliente->id ? 'selected' : '' }}>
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
                               id="numero_empenho" name="numero_empenho" value="{{ old('numero_empenho') }}"
                               placeholder="Ex: 2026NE000123" required>
                        @error('numero_empenho')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-4">
                            <label for="valor_total" class="form-label">Valor Total (R$)</label>
                            <input type="hidden" id="valor_total" name="valor_total" value="{{ old('valor_total') }}">
                            <input type="text" class="form-control @error('valor_total') is-invalid @enderror"
                                   id="valor_total_display" data-mask="money" data-target="valor_total"
                                   placeholder="0,00" required>
                            @error('valor_total')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <div class="info-note">
                                <i class="bi bi-info-circle"></i>
                                <span>O saldo inicial será igual ao valor total.</span>
                            </div>
                        </div>

                        <div class="col-md-6 mb-4">
                            <label for="data_validade" class="form-label">Data de Validade</label>
                            <input type="date" class="form-control @error('data_validade') is-invalid @enderror"
                                   id="data_validade" name="data_validade"
                                   value="{{ old('data_validade') }}" required>
                            @error('data_validade')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="divider"></div>

                    <div class="d-flex justify-content-between">
                        <a href="{{ route('empenhos.index') }}" class="btn btn-light px-4">Cancelar</a>
                        <button type="submit" class="btn btn-primary px-5 fw-bold">
                            <i class="bi bi-check-lg me-1"></i> Salvar
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
