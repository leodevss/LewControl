@extends('layouts.app')

@section('title', 'Editar Cliente')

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
</style>

<div class="row justify-content-center">
    <div class="col-lg-7">
        <div class="form-card">
            <div class="form-card-header">
                <div class="hicon" style="background:var(--accent-subtle);color:var(--accent);">
                    <i class="bi bi-pencil-square"></i>
                </div>
                <h5>Editar Cliente</h5>
            </div>
            <div class="form-card-body">
                <form action="{{ route('clientes.update', $cliente) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="mb-4">
                        <label for="nome_orgao" class="form-label">Nome do Orgao</label>
                        <input type="text" class="form-control @error('nome_orgao') is-invalid @enderror"
                               id="nome_orgao" name="nome_orgao"
                               value="{{ old('nome_orgao', $cliente->nome_orgao) }}" required autofocus>
                        @error('nome_orgao')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-4">
                            <label for="cidade" class="form-label">Cidade</label>
                            <input type="text" class="form-control @error('cidade') is-invalid @enderror"
                                   id="cidade" name="cidade"
                                   value="{{ old('cidade', $cliente->cidade) }}" required>
                            @error('cidade')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6 mb-4">
                            <label for="rota_id" class="form-label">Rota</label>
                            <select class="form-select @error('rota_id') is-invalid @enderror"
                                    id="rota_id" name="rota_id" required>
                                <option value="">Selecione a rota...</option>
                                @foreach($rotas as $rota)
                                    <option value="{{ $rota->id }}"
                                        {{ old('rota_id', $cliente->rota_id) == $rota->id ? 'selected' : '' }}>
                                        {{ $rota->nome }}
                                    </option>
                                @endforeach
                            </select>
                            @error('rota_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="mb-4">
                        <label for="endereco" class="form-label">
                            Endereco <span style="font-weight:400;color:var(--text-tertiary);">(opcional)</span>
                        </label>
                        <input type="text" class="form-control @error('endereco') is-invalid @enderror"
                               id="endereco" name="endereco"
                               value="{{ old('endereco', $cliente->endereco) }}"
                               placeholder="Ex: Rua XV de Novembro, 100 - Centro">
                        @error('endereco')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-4">
                            <label for="responsavel" class="form-label">
                                Responsavel <span style="font-weight:400;color:var(--text-tertiary);">(opcional)</span>
                            </label>
                            <input type="text" class="form-control @error('responsavel') is-invalid @enderror"
                                   id="responsavel" name="responsavel"
                                   value="{{ old('responsavel', $cliente->responsavel) }}"
                                   placeholder="Ex: Joao da Silva">
                            @error('responsavel')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6 mb-4">
                            <label for="telefone" class="form-label">
                                Telefone <span style="font-weight:400;color:var(--text-tertiary);">(opcional)</span>
                            </label>
                            <input type="text" class="form-control @error('telefone') is-invalid @enderror"
                                   id="telefone" name="telefone"
                                   value="{{ old('telefone', $cliente->telefone) }}"
                                   placeholder="(47) 99999-0000">
                            @error('telefone')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-4">
                            <label for="cnpj" class="form-label">
                                CNPJ <span style="font-weight:400;color:var(--text-tertiary);">(opcional)</span>
                            </label>
                            <input type="text" class="form-control @error('cnpj') is-invalid @enderror"
                                   id="cnpj" name="cnpj"
                                   value="{{ old('cnpj', $cliente->cnpj) }}"
                                   placeholder="00.000.000/0000-00" data-mask="cnpj" maxlength="18">
                            @error('cnpj')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6 mb-4">
                            <label for="email_nf" class="form-label">
                                E-mail NF <span style="font-weight:400;color:var(--text-tertiary);">(opcional)</span>
                            </label>
                            <input type="email" class="form-control @error('email_nf') is-invalid @enderror"
                                   id="email_nf" name="email_nf"
                                   value="{{ old('email_nf', $cliente->email_nf) }}"
                                   placeholder="nf@orgao.gov.br">
                            @error('email_nf')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="divider"></div>

                    <div class="d-flex justify-content-between">
                        <a href="{{ route('clientes.index') }}" class="btn btn-light px-4">Cancelar</a>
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
