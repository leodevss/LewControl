@extends('layouts.app')

@section('title', 'Nova Viagem')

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
    .divider { height: 1px; background: var(--border); margin: 1.5rem 0; }
    .section-label {
        font-size: 0.78rem;
        font-weight: 700;
        color: var(--text-primary);
        display: flex;
        align-items: center;
        gap: 0.4rem;
        margin-bottom: 1rem;
    }
    .section-label i { color: var(--accent); }
    .info-hint {
        display: flex;
        align-items: flex-start;
        gap: 0.4rem;
        font-size: 0.72rem;
        color: var(--text-tertiary);
        margin-top: 0.4rem;
    }
    .info-hint i { font-size: 0.75rem; margin-top: 1px; flex-shrink: 0; color: var(--accent); }
</style>

<div class="row justify-content-center">
    <div class="col-lg-7">
        <div class="form-card">
            <div class="form-card-header">
                <div class="hicon" style="background:var(--accent-subtle);color:var(--accent);">
                    <i class="bi bi-map"></i>
                </div>
                <h5>Planejar Nova Viagem</h5>
            </div>
            <div class="form-card-body">
                <form action="{{ route('viagens.store') }}" method="POST">
                    @csrf

                    <div class="mb-4">
                        <label for="rota_id" class="form-label">Rota / Região</label>
                        <select class="form-select @error('rota_id') is-invalid @enderror"
                                id="rota_id" name="rota_id" required>
                            <option value="">Selecione a rota...</option>
                            @foreach($rotas as $rota)
                                <option value="{{ $rota->id }}" {{ old('rota_id') == $rota->id ? 'selected' : '' }}>
                                    {{ $rota->nome }}
                                </option>
                            @endforeach
                        </select>
                        @error('rota_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="row">
                        <div class="col-md-7 mb-4">
                            <label for="data_viagem" class="form-label">Data da Viagem</label>
                            <input type="date" class="form-control @error('data_viagem') is-invalid @enderror"
                                   id="data_viagem" name="data_viagem"
                                   value="{{ old('data_viagem', date('Y-m-d')) }}" required>
                            @error('data_viagem')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-5 mb-4">
                            <label for="horario_saida" class="form-label">Horário de Saída</label>
                            <input type="time" class="form-control @error('horario_saida') is-invalid @enderror"
                                   id="horario_saida" name="horario_saida"
                                   value="{{ old('horario_saida', '07:00') }}">
                            @error('horario_saida')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="divider"></div>

                    <div class="section-label">
                        <i class="bi bi-people-fill"></i> Equipe(s)
                    </div>

                    <div class="mb-4">
                        <label for="equipe_id" class="form-label">Equipe Principal</label>
                        <select class="form-select @error('equipe_id') is-invalid @enderror"
                                id="equipe_id" name="equipe_id" required>
                            <option value="">Selecione a equipe...</option>
                            @foreach($equipes as $equipe)
                                <option value="{{ $equipe->id }}" {{ old('equipe_id') == $equipe->id ? 'selected' : '' }}>
                                    {{ $equipe->nome }} ({{ $equipe->membros_count }} membros)
                                </option>
                            @endforeach
                        </select>
                        @error('equipe_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label for="equipe2_id" class="form-label">
                            Segunda Equipe <span style="font-weight:400;color:var(--text-tertiary);text-transform:none;">(opcional)</span>
                        </label>
                        <select class="form-select @error('equipe2_id') is-invalid @enderror"
                                id="equipe2_id" name="equipe2_id">
                            <option value="">Apenas uma equipe</option>
                            @foreach($equipes as $equipe)
                                <option value="{{ $equipe->id }}" {{ old('equipe2_id') == $equipe->id ? 'selected' : '' }}>
                                    {{ $equipe->nome }} ({{ $equipe->membros_count }} membros)
                                </option>
                            @endforeach
                        </select>
                        @error('equipe2_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <div class="info-hint">
                            <i class="bi bi-info-circle"></i>
                            <span>Se selecionar 2 equipes, o sistema distribuirá as OS automaticamente, agrupando por cidade e balanceando a carga.</span>
                        </div>
                    </div>

                    <div class="divider"></div>

                    <div class="section-label">
                        <i class="bi bi-box-seam"></i> Materiais & Equipamentos
                    </div>

                    <div class="mb-4">
                        <label for="materiais" class="form-label">
                            Itens extras do carro <span style="font-weight:400;color:var(--text-tertiary);text-transform:none;">(um item por linha — opcional)</span>
                        </label>
                        <textarea class="form-control" id="materiais" name="materiais" rows="4"
                                  placeholder="Ex:&#10;Escada 6m&#10;Ferramentas basicas&#10;Capacitores reserva">{{ old('materiais') }}</textarea>
                        <div class="info-hint">
                            <i class="bi bi-lightning-fill"></i>
                            <span>Os materiais dos tipos de servico serao adicionados automaticamente ao selecionar as OS no planejamento. Aqui, adicione apenas itens extras.</span>
                        </div>
                    </div>

                    <div class="divider"></div>

                    <div class="mb-4">
                        <label for="observacoes" class="form-label">
                            Observações <span style="font-weight:400;color:var(--text-tertiary);text-transform:none;">(opcional)</span>
                        </label>
                        <textarea class="form-control" id="observacoes" name="observacoes" rows="3"
                                  placeholder="Ex: Abastecer o carro antes de sair, parar no fornecedor...">{{ old('observacoes') }}</textarea>
                    </div>

                    <div class="d-flex justify-content-between">
                        <a href="{{ route('viagens.index') }}" class="btn btn-light px-4">Cancelar</a>
                        <button type="submit" class="btn btn-primary px-5 fw-bold">
                            <i class="bi bi-arrow-right me-1"></i> Criar e Planejar OS
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
