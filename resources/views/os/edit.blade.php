@extends('layouts.app')

@section('title', 'Editar OS #' . $ordemServico->id)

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
        justify-content: space-between;
    }
    .form-card-header .left {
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

    .section-label {
        font-size: 0.7rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.8px;
        color: var(--text-tertiary);
        margin-bottom: 1rem;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }
    .section-label::after {
        content: '';
        flex: 1;
        height: 1px;
        background: var(--border);
    }
    .divider { height: 1px; background: var(--border); margin: 1.5rem 0; }

    .info-card {
        background: var(--bg);
        border: 1px solid var(--border);
        border-radius: 10px;
        padding: 1rem 1.25rem;
    }
    .info-card-label {
        font-size: 0.65rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        color: var(--text-tertiary);
        margin-bottom: 2px;
    }
    .info-card-value {
        font-size: 0.85rem;
        font-weight: 600;
        color: var(--text-primary);
    }
</style>

<div class="row g-4">
    <div class="col-lg-8">
        <div class="form-card">
            <div class="form-card-header">
                <div class="left">
                    <div class="hicon" style="background:rgba(245,158,11,0.1);color:#f59e0b;">
                        <i class="bi bi-pencil-square"></i>
                    </div>
                    <h5>Editar OS #{{ $ordemServico->id }}</h5>
                </div>
                <span class="badge badge-soft-{{ $ordemServico->status === 'pendente' ? 'warning' : ($ordemServico->status === 'concluido' ? 'primary' : 'success') }}">
                    {{ ucfirst($ordemServico->status) }}
                </span>
            </div>
            <div class="form-card-body">
                <form action="{{ route('os.update', $ordemServico) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="section-label">Dados do Servico</div>

                    <div class="mb-4">
                        <label for="tipo_servico_id" class="form-label">Tipo de Servico</label>
                        <select class="form-select" id="tipo_servico_id" name="tipo_servico_id">
                            <option value="">Nenhum</option>
                            @foreach($tiposServico as $tipo)
                                <option value="{{ $tipo->id }}" {{ old('tipo_servico_id', $ordemServico->tipo_servico_id) == $tipo->id ? 'selected' : '' }}>
                                    {{ $tipo->nome }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-4">
                        <label for="descricao_servico" class="form-label">Descricao do Servico</label>
                        <textarea class="form-control @error('descricao_servico') is-invalid @enderror"
                                  id="descricao_servico" name="descricao_servico" rows="3" required>{{ old('descricao_servico', $ordemServico->descricao_servico) }}</textarea>
                        @error('descricao_servico') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-4">
                            <label for="prioridade" class="form-label">Prioridade</label>
                            <select class="form-select" name="prioridade">
                                <option value="normal" {{ old('prioridade', $ordemServico->prioridade) == 'normal' ? 'selected' : '' }}>Normal</option>
                                <option value="alta" {{ old('prioridade', $ordemServico->prioridade) == 'alta' ? 'selected' : '' }}>Alta</option>
                                <option value="baixa" {{ old('prioridade', $ordemServico->prioridade) == 'baixa' ? 'selected' : '' }}>Baixa</option>
                            </select>
                        </div>
                        <div class="col-md-6 mb-4">
                            <label for="complexidade" class="form-label">Complexidade</label>
                            <select class="form-select" name="complexidade">
                                <option value="simples" {{ old('complexidade', $ordemServico->complexidade) == 'simples' ? 'selected' : '' }}>Simples</option>
                                <option value="medio" {{ old('complexidade', $ordemServico->complexidade) == 'medio' ? 'selected' : '' }}>Medio</option>
                                <option value="complexo" {{ old('complexidade', $ordemServico->complexidade) == 'complexo' ? 'selected' : '' }}>Complexo</option>
                            </select>
                        </div>
                    </div>

                    <div class="divider"></div>

                    <div class="section-label">Financeiro e Execucao</div>

                    <div class="row">
                        <div class="col-md-6 mb-4">
                            <label for="valor" class="form-label">Valor do Servico</label>
                            <div class="input-group">
                                <span class="input-group-text">R$</span>
                                <input type="number" step="0.01" class="form-control fw-bold @error('valor') is-invalid @enderror"
                                       name="valor" value="{{ old('valor', $ordemServico->valor) }}" required>
                            </div>
                            @error('valor') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-6 mb-4">
                            <label for="data_execucao" class="form-label">Data da Execucao</label>
                            <input type="date" class="form-control @error('data_execucao') is-invalid @enderror"
                                   name="data_execucao"
                                   value="{{ old('data_execucao', $ordemServico->data_execucao?->format('Y-m-d')) }}" required>
                            @error('data_execucao') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>

                    <div class="mb-4">
                        <label for="link_relatorio_auvo" class="form-label">
                            Link Relatorio <span style="font-weight:400;color:var(--text-tertiary);">(Auvo - opcional)</span>
                        </label>
                        <input type="url" class="form-control" name="link_relatorio_auvo"
                               value="{{ old('link_relatorio_auvo', $ordemServico->link_relatorio_auvo) }}"
                               placeholder="https://...">
                    </div>

                    <div class="divider"></div>

                    <div class="d-flex justify-content-between">
                        <a href="{{ route('os.index') }}" class="btn btn-light px-4">Cancelar</a>
                        <button type="submit" class="btn btn-primary px-5 fw-bold">
                            <i class="bi bi-check-lg me-1"></i> Salvar Alteracoes
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        {{-- Info da OS --}}
        <div class="form-card mb-3">
            <div class="form-card-header">
                <div class="left">
                    <div class="hicon" style="background:rgba(99,102,241,0.1);color:var(--accent);">
                        <i class="bi bi-info-circle"></i>
                    </div>
                    <h5>Informacoes</h5>
                </div>
            </div>
            <div class="form-card-body">
                <div class="row g-3">
                    <div class="col-12">
                        <div class="info-card">
                            <div class="info-card-label">Cliente</div>
                            <div class="info-card-value">{{ $ordemServico->empenho->cliente->nome_orgao }}</div>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="info-card">
                            <div class="info-card-label">Empenho</div>
                            <div class="info-card-value">{{ $ordemServico->empenho->numero_empenho }}</div>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="info-card">
                            <div class="info-card-label">Saldo Atual</div>
                            <div class="info-card-value" style="color:#10b981;">R$ {{ number_format($ordemServico->empenho->saldo_atual, 2, ',', '.') }}</div>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="info-card">
                            <div class="info-card-label">Criada em</div>
                            <div class="info-card-value">{{ $ordemServico->created_at->format('d/m/Y') }}</div>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="info-card">
                            <div class="info-card-label">Status</div>
                            <div class="info-card-value">{{ ucfirst($ordemServico->status) }}</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        @if($ordemServico->status === 'pendente')
        <div class="form-card" style="border-color:rgba(239,68,68,0.3);">
            <div class="form-card-body" style="padding:1rem 1.25rem;">
                <div style="font-size:0.78rem;font-weight:700;color:#ef4444;margin-bottom:0.5rem;">
                    <i class="bi bi-trash3 me-1"></i> Excluir OS
                </div>
                <p style="font-size:0.72rem;color:var(--text-tertiary);margin-bottom:0.75rem;">
                    O valor sera devolvido ao saldo do empenho.
                </p>
                <form action="{{ route('os.destroy', $ordemServico) }}" method="POST">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-outline-danger btn-sm w-100"
                            data-confirm="Excluir OS #{{ $ordemServico->id }}? O valor de R$ {{ number_format($ordemServico->valor, 2, ',', '.') }} sera devolvido ao empenho."
                            data-confirm-title="Excluir OS?"
                            data-confirm-btn="Sim, Excluir"
                            data-confirm-btn-class="btn-danger">
                        <i class="bi bi-trash3 me-1"></i> Excluir esta OS
                    </button>
                </form>
            </div>
        </div>
        @endif
    </div>
</div>
@endsection
