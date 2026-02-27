@extends('layouts.app')

@section('title', 'Nova OS')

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

    .side-card {
        background: var(--surface);
        border: 1px solid var(--border);
        border-radius: var(--radius);
        overflow: hidden;
    }
    .side-header {
        padding: 0.85rem 1.25rem;
        border-bottom: 1px solid var(--border);
        font-size: 0.78rem;
        font-weight: 700;
        color: var(--text-secondary);
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }
    .side-body { padding: 1.25rem; }

    .saldo-display { text-align: center; padding: 0.5rem 0; }
    .saldo-label {
        font-size: 0.65rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.8px;
        color: var(--text-tertiary);
        margin-bottom: 4px;
    }
    .saldo-value {
        font-size: 1.5rem;
        font-weight: 800;
        color: var(--text-primary);
        letter-spacing: -0.5px;
    }
    .saldo-sub { font-size: 0.7rem; color: var(--text-tertiary); margin-top: 2px; }
    .progress-saldo {
        height: 6px;
        background: #f1f5f9;
        border-radius: 10px;
        overflow: hidden;
        margin-top: 1rem;
    }
    .progress-saldo .bar {
        height: 100%;
        border-radius: 10px;
        transition: width 0.5s ease;
    }

    .alert-logistic {
        border: 1px solid rgba(245,158,11,0.3);
        background: rgba(245,158,11,0.05);
        border-radius: var(--radius);
        padding: 1rem 1.25rem;
    }
    .alert-logistic h6 { font-size: 0.78rem; font-weight: 700; color: #b45309; margin-bottom: 0.5rem; }
    .alert-logistic p { font-size: 0.75rem; color: #92400e; margin-bottom: 0.5rem; }
    .alert-logistic ul { list-style: none; padding: 0; margin: 0; }
    .alert-logistic ul li { font-size: 0.75rem; color: #78350f; padding: 3px 0; }

    .placeholder-state { text-align: center; padding: 2rem 1rem; }
    .placeholder-state i { font-size: 1.5rem; color: var(--border); margin-bottom: 0.5rem; }
    .placeholder-state p { font-size: 0.75rem; color: var(--text-tertiary); margin: 0; }

    .info-note {
        display: flex;
        align-items: flex-start;
        gap: 0.5rem;
        padding: 0.75rem 1rem;
        background: var(--bg);
        border-radius: var(--radius-sm);
        font-size: 0.72rem;
        color: var(--text-tertiary);
        margin-top: 1rem;
    }
    .info-note i { font-size: 0.8rem; margin-top: 1px; flex-shrink: 0; }

    .divider { height: 1px; background: var(--border); margin: 1.5rem 0; }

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

    .tipo-badge {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        padding: 0.3em 0.7em;
        border-radius: 6px;
        font-size: 0.65rem;
        font-weight: 700;
        background: var(--accent-subtle);
        color: var(--accent);
        margin-top: 0.4rem;
    }
    .tipo-badge i { font-size: 0.6rem; }

    .mat-preview-list { list-style: none; padding: 0; margin: 0; }
    .mat-preview-list li {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 0.4rem 0;
        font-size: 0.72rem;
        color: var(--text-secondary);
    }
    .mat-preview-list li + li { border-top: 1px solid #f1f5f9; }
    .mat-preview-list .mat-qty {
        font-weight: 700;
        font-size: 0.65rem;
        color: var(--accent);
        background: var(--accent-subtle);
        padding: 0.1em 0.5em;
        border-radius: 4px;
        white-space: nowrap;
    }

    .sem-empenho-item {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        padding: 0.35rem 0;
        font-size: 0.72rem;
        color: var(--text-tertiary);
    }
    .sem-empenho-item + .sem-empenho-item { border-top: 1px solid #f1f5f9; }
    .sem-empenho-item i { font-size: 0.65rem; color: #ef4444; }
</style>

<div class="row g-4">
    {{-- Form Principal --}}
    <div class="col-lg-8">
        <div class="form-card">
            <div class="form-card-header">
                <div class="hicon" style="background:var(--accent-subtle);color:var(--accent);">
                    <i class="bi bi-file-earmark-plus"></i>
                </div>
                <h5>Nova Ordem de Servi&ccedil;o</h5>
            </div>
            <div class="form-card-body">
                <form action="{{ route('os.store') }}" method="POST" id="formOS">
                    @csrf

                    {{-- 1. CLIENTE E CONTRATO --}}
                    <div class="section-label">Cliente e Contrato</div>

                    <div class="mb-4">
                        <label for="cliente_id" class="form-label">Cliente / &Oacute;rg&atilde;o</label>
                        <select class="form-select @error('cliente_id') is-invalid @enderror" id="cliente_id" name="cliente_id" required>
                            <option value="">Selecione o cliente...</option>
                            @foreach($clientes as $cliente)
                                <option value="{{ $cliente->id }}"
                                    data-cidade="{{ $cliente->cidade }}"
                                    data-rota="{{ $cliente->rota->nome ?? '' }}"
                                    {{ old('cliente_id') == $cliente->id ? 'selected' : '' }}>
                                    {{ $cliente->nome_orgao }} — {{ $cliente->cidade }}
                                </option>
                            @endforeach
                        </select>
                        @error('cliente_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        @if($clientes->isEmpty())
                            <div class="form-text" style="color:#ef4444;">
                                <i class="bi bi-exclamation-triangle me-1"></i> Nenhum cliente com empenho ativo. Cadastre um empenho primeiro.
                            </div>
                        @endif
                    </div>

                    <div class="mb-4">
                        <label for="empenho_id" class="form-label">Empenho (Contrato)</label>
                        <select class="form-select @error('empenho_id') is-invalid @enderror" id="empenho_id" name="empenho_id" required disabled>
                            <option value="">Selecione o cliente primeiro...</option>
                        </select>
                        <div id="loadingEmpenho" class="form-text d-none" style="color:var(--accent);">
                            <span class="spinner-border spinner-border-sm me-1"></span> Buscando contratos...
                        </div>
                        @error('empenho_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="divider"></div>

                    {{-- 2. DADOS DO SERVIÇO --}}
                    <div class="section-label">Dados do Servi&ccedil;o</div>

                    <div class="mb-4">
                        <label for="tipo_servico_id" class="form-label">
                            Tipo de Servi&ccedil;o
                            <span style="font-weight:400;color:var(--accent);text-transform:none;letter-spacing:0;">— opcional, preenche campos automaticamente</span>
                        </label>
                        <select class="form-select" id="tipo_servico_id" name="tipo_servico_id">
                            <option value="">Nenhum (preencher manualmente)</option>
                            @foreach($tiposServico as $tipo)
                                <option value="{{ $tipo->id }}" {{ old('tipo_servico_id') == $tipo->id ? 'selected' : '' }}>
                                    {{ $tipo->nome }}
                                </option>
                            @endforeach
                        </select>
                        <div id="tipoBadge" class="d-none">
                            <span class="tipo-badge">
                                <i class="bi bi-lightning-fill"></i>
                                <span id="tipoBadgeText">Preenchido automaticamente</span>
                            </span>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label for="descricao_servico" class="form-label">Descri&ccedil;&atilde;o do Servi&ccedil;o</label>
                        <textarea class="form-control @error('descricao_servico') is-invalid @enderror"
                                  id="descricao_servico" name="descricao_servico" rows="3"
                                  placeholder="Descreva o servi&ccedil;o a ser realizado..." required>{{ old('descricao_servico') }}</textarea>
                        @error('descricao_servico') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-4">
                            <label for="prioridade" class="form-label">Prioridade</label>
                            <select class="form-select" id="prioridade" name="prioridade">
                                <option value="normal" {{ old('prioridade', 'normal') == 'normal' ? 'selected' : '' }}>Normal</option>
                                <option value="alta" {{ old('prioridade') == 'alta' ? 'selected' : '' }}>Alta — Urgente</option>
                                <option value="baixa" {{ old('prioridade') == 'baixa' ? 'selected' : '' }}>Baixa</option>
                            </select>
                        </div>
                        <div class="col-md-6 mb-4">
                            <label for="complexidade" class="form-label">Complexidade</label>
                            <select class="form-select" id="complexidade" name="complexidade">
                                <option value="simples" {{ old('complexidade', 'simples') == 'simples' ? 'selected' : '' }}>Simples</option>
                                <option value="medio" {{ old('complexidade') == 'medio' ? 'selected' : '' }}>M&eacute;dio</option>
                                <option value="complexo" {{ old('complexidade') == 'complexo' ? 'selected' : '' }}>Complexo</option>
                            </select>
                        </div>
                    </div>

                    <div class="divider"></div>

                    {{-- 3. FINANCEIRO --}}
                    <div class="section-label">Financeiro e Execu&ccedil;&atilde;o</div>

                    <div class="row">
                        <div class="col-md-6 mb-4">
                            <label for="valor_display" class="form-label">Valor do Servi&ccedil;o</label>
                            <div class="input-group">
                                <span class="input-group-text">R$</span>
                                <input type="text" class="form-control fw-bold mask-money @error('valor') is-invalid @enderror"
                                       id="valor_display" placeholder="0,00" required>
                                <input type="hidden" id="valor" name="valor" value="{{ old('valor') }}">
                            </div>
                            @error('valor') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-6 mb-4">
                            <label for="data_execucao" class="form-label">Data da Execu&ccedil;&atilde;o</label>
                            <input type="date" class="form-control @error('data_execucao') is-invalid @enderror"
                                   id="data_execucao" name="data_execucao"
                                   value="{{ old('data_execucao', date('Y-m-d')) }}" required>
                            @error('data_execucao') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>

                    <div class="mb-4">
                        <label for="link_relatorio_auvo" class="form-label">
                            Link Relat&oacute;rio <span style="font-weight:400;color:var(--text-tertiary);text-transform:none;letter-spacing:0;">(Auvo — opcional)</span>
                        </label>
                        <input type="url" class="form-control @error('link_relatorio_auvo') is-invalid @enderror"
                               id="link_relatorio_auvo" name="link_relatorio_auvo"
                               value="{{ old('link_relatorio_auvo') }}"
                               placeholder="https://...">
                        @error('link_relatorio_auvo') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="divider"></div>

                    <div class="d-flex justify-content-between">
                        <a href="{{ route('os.index') }}" class="btn btn-light px-4">Cancelar</a>
                        <button type="submit" class="btn btn-primary px-5 fw-bold" id="btnSalvar">
                            <i class="bi bi-check-lg me-1"></i> Lan&ccedil;ar OS
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- Sidebar --}}
    <div class="col-lg-4">
        {{-- Alerta Logístico --}}
        <div id="alertaLogistica" class="alert-logistic mb-3 d-none">
            <h6><i class="bi bi-lightbulb me-1"></i> Oportunidade Log&iacute;stica</h6>
            <p id="alertaTexto"></p>
            <ul id="alertaLista"></ul>
        </div>

        {{-- Status do Empenho --}}
        <div class="side-card mb-3">
            <div class="side-header">
                <i class="bi bi-pie-chart" style="color:var(--accent);"></i>
                Status do Empenho
            </div>
            <div class="side-body">
                <div id="saldoPlaceholder">
                    <div class="placeholder-state">
                        <i class="bi bi-arrow-left d-block"></i>
                        <p>Selecione um cliente e empenho para ver o saldo.</p>
                    </div>
                </div>
                <div id="saldoContainer" class="d-none">
                    <div class="saldo-display">
                        <div class="saldo-label">Saldo Dispon&iacute;vel</div>
                        <div class="saldo-value" id="displaySaldo">R$ 0,00</div>
                        <div class="saldo-sub" id="displayTotal">de R$ 0,00 contratados</div>
                    </div>
                    <div class="progress-saldo">
                        <div id="barraSaldo" class="bar" style="width:0%;background:#10b981;"></div>
                    </div>
                    <div class="info-note">
                        <i class="bi bi-info-circle"></i>
                        <span>O valor da OS ser&aacute; descontado automaticamente deste saldo ao salvar.</span>
                    </div>
                </div>
            </div>
        </div>

        {{-- Materiais do Tipo --}}
        <div class="side-card mb-3" id="materiaisCard" style="display:none;">
            <div class="side-header">
                <i class="bi bi-box-seam" style="color:var(--accent);"></i>
                Materiais Necess&aacute;rios
            </div>
            <div class="side-body">
                <ul class="mat-preview-list" id="materiaisLista"></ul>
                <div class="info-note" style="margin-top:0.75rem;">
                    <i class="bi bi-info-circle"></i>
                    <span>Estes materiais ser&atilde;o adicionados automaticamente &agrave; viagem.</span>
                </div>
            </div>
        </div>

        {{-- Clientes sem Empenho --}}
        @if($clientesSemEmpenho->count() > 0)
        <div class="side-card">
            <div class="side-header" style="color:#ef4444;">
                <i class="bi bi-exclamation-triangle"></i>
                Clientes sem Empenho
            </div>
            <div class="side-body">
                <div style="font-size:0.7rem;color:var(--text-tertiary);margin-bottom:0.75rem;">
                    Estes clientes n&atilde;o aparecem na lista pois n&atilde;o possuem empenho ativo com saldo.
                </div>
                @foreach($clientesSemEmpenho->take(8) as $cs)
                    <div class="sem-empenho-item">
                        <i class="bi bi-circle"></i>
                        <span>{{ $cs->nome_orgao }}</span>
                    </div>
                @endforeach
                @if($clientesSemEmpenho->count() > 8)
                    <div style="font-size:0.65rem;color:var(--text-tertiary);margin-top:0.5rem;font-style:italic;">
                        +{{ $clientesSemEmpenho->count() - 8 }} mais...
                    </div>
                @endif
                <a href="{{ route('empenhos.create') }}" class="btn btn-light btn-sm w-100 mt-3" style="font-size:0.72rem;">
                    <i class="bi bi-plus-lg me-1"></i> Cadastrar Empenho
                </a>
            </div>
        </div>
        @endif
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const clienteSelect  = document.getElementById('cliente_id');
    const empenhoSelect  = document.getElementById('empenho_id');
    const loadingEmpenho = document.getElementById('loadingEmpenho');
    const alertaCard     = document.getElementById('alertaLogistica');
    const alertaTexto    = document.getElementById('alertaTexto');
    const alertaLista    = document.getElementById('alertaLista');
    const saldoPlaceholder = document.getElementById('saldoPlaceholder');
    const saldoContainer = document.getElementById('saldoContainer');
    const displaySaldo   = document.getElementById('displaySaldo');
    const displayTotal   = document.getElementById('displayTotal');
    const barraSaldo     = document.getElementById('barraSaldo');

    // === TIPO DE SERVICO INTELIGENTE ===
    const tipoSelect       = document.getElementById('tipo_servico_id');
    const tipoBadge        = document.getElementById('tipoBadge');
    const tipoBadgeText    = document.getElementById('tipoBadgeText');
    const descricaoField   = document.getElementById('descricao_servico');
    const complexidadeField = document.getElementById('complexidade');
    const materiaisCard    = document.getElementById('materiaisCard');
    const materiaisLista   = document.getElementById('materiaisLista');

    tipoSelect.addEventListener('change', function() {
        const tipoId = this.value;

        if (!tipoId) {
            tipoBadge.classList.add('d-none');
            materiaisCard.style.display = 'none';
            materiaisLista.innerHTML = '';
            return;
        }

        fetch('/api/tipo-servico/' + tipoId)
            .then(function(res) { return res.json(); })
            .then(function(data) {
                // Auto-fill descricao (só se vazio)
                if (data.descricao_padrao && !descricaoField.value.trim()) {
                    descricaoField.value = data.descricao_padrao;
                }

                // Auto-fill complexidade
                if (data.complexidade_padrao) {
                    complexidadeField.value = data.complexidade_padrao;
                }

                // Badge
                tipoBadgeText.textContent = data.nome + ' \u2014 campos preenchidos';
                tipoBadge.classList.remove('d-none');

                // Materiais sidebar
                if (data.materiais && data.materiais.length > 0) {
                    materiaisLista.innerHTML = '';
                    data.materiais.forEach(function(mat) {
                        var qty = parseFloat(mat.quantidade);
                        var qtyFormatted = qty % 1 === 0 ? qty.toFixed(0) : qty.toFixed(2).replace('.', ',');
                        var li = document.createElement('li');
                        li.innerHTML = '<span><i class="bi bi-box-seam me-1" style="font-size:0.6rem;color:var(--text-tertiary);"></i> ' + mat.nome + '</span>' +
                            '<span class="mat-qty">' + qtyFormatted + ' ' + mat.unidade + '</span>';
                        materiaisLista.appendChild(li);
                    });
                    materiaisCard.style.display = '';
                } else {
                    materiaisCard.style.display = 'none';
                }
            })
            .catch(function() {
                tipoBadge.classList.add('d-none');
                materiaisCard.style.display = 'none';
            });
    });

    // === CLIENTE -> EMPENHOS ===
    clienteSelect.addEventListener('change', function() {
        var clienteId = this.value;
        empenhoSelect.innerHTML = '<option value="">Selecione o cliente primeiro...</option>';
        empenhoSelect.disabled = true;
        alertaCard.classList.add('d-none');
        saldoContainer.classList.add('d-none');
        saldoPlaceholder.classList.remove('d-none');

        if (!clienteId) return;

        loadingEmpenho.classList.remove('d-none');

        fetch('/api/clientes/' + clienteId + '/empenhos')
            .then(function(res) { return res.json(); })
            .then(function(data) {
                loadingEmpenho.classList.add('d-none');
                empenhoSelect.innerHTML = '<option value="">Selecione o empenho...</option>';

                if (data.length > 0) {
                    empenhoSelect.disabled = false;
                    data.forEach(function(emp) {
                        var opt = document.createElement('option');
                        opt.value = emp.id;
                        opt.text = emp.numero_empenho + ' (Venc: ' + new Date(emp.data_validade).toLocaleDateString('pt-BR') + ')';
                        opt.dataset.saldo = emp.saldo_atual;
                        opt.dataset.total = emp.valor_total;
                        empenhoSelect.appendChild(opt);
                    });

                    // Se só tem 1 empenho, seleciona automaticamente
                    if (data.length === 1) {
                        empenhoSelect.selectedIndex = 1;
                        empenhoSelect.dispatchEvent(new Event('change'));
                    }
                } else {
                    empenhoSelect.innerHTML = '<option value="">Sem contratos ativos</option>';
                }
            })
            .catch(function() {
                loadingEmpenho.classList.add('d-none');
                empenhoSelect.innerHTML = '<option value="">Erro ao carregar</option>';
            });

        fetch('/api/verificar-rota/' + clienteId)
            .then(function(res) { return res.json(); })
            .then(function(data) {
                if (data.tem_oportunidade) {
                    alertaTexto.innerHTML = 'Voc\u00ea vai para <strong>' + data.cliente_cidade + '</strong>. Aproveite para atender:';
                    alertaLista.innerHTML = '';
                    data.pendencias.forEach(function(p) {
                        var li = document.createElement('li');
                        li.innerHTML = '<i class="bi bi-geo-alt me-1"></i> ' + p.cidade + ' (' + p.qtd + ' pendentes)';
                        alertaLista.appendChild(li);
                    });
                    alertaCard.classList.remove('d-none');
                }
            });
    });

    // === EMPENHO -> SALDO ===
    empenhoSelect.addEventListener('change', function() {
        var opt = this.options[this.selectedIndex];

        if (opt && opt.dataset.saldo) {
            var saldo = parseFloat(opt.dataset.saldo);
            var total = parseFloat(opt.dataset.total);
            var pct = total > 0 ? (saldo / total) * 100 : 0;

            displaySaldo.textContent = saldo.toLocaleString('pt-BR', { style: 'currency', currency: 'BRL' });
            displayTotal.textContent = 'de ' + total.toLocaleString('pt-BR', { style: 'currency', currency: 'BRL' }) + ' contratados';

            barraSaldo.style.width = pct + '%';
            if (pct < 20) barraSaldo.style.background = 'linear-gradient(90deg, #f43f5e, #fb7185)';
            else if (pct < 50) barraSaldo.style.background = 'linear-gradient(90deg, #f59e0b, #fbbf24)';
            else barraSaldo.style.background = 'linear-gradient(90deg, #10b981, #34d399)';

            saldoPlaceholder.classList.add('d-none');
            saldoContainer.classList.remove('d-none');
        } else {
            saldoContainer.classList.add('d-none');
            saldoPlaceholder.classList.remove('d-none');
        }
    });
});
</script>
@endpush
