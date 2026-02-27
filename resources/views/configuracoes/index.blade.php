@extends('layouts.app')

@section('title', 'Configurações')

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

    .section-divider {
        height: 1px;
        background: var(--border);
        margin: 1.5rem 0;
    }

    .time-card {
        background: var(--surface);
        border: 1px solid var(--border);
        border-radius: var(--radius-sm);
        padding: 1.25rem;
        text-align: center;
        transition: var(--transition);
    }
    .time-card:hover {
        box-shadow: var(--shadow);
    }
    .time-card.green  { border-left: 3px solid #10b981; }
    .time-card.amber  { border-left: 3px solid #f59e0b; }
    .time-card.rose   { border-left: 3px solid #f43f5e; }

    .time-icon {
        width: 40px;
        height: 40px;
        border-radius: 10px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 1.2rem;
        margin-bottom: 0.6rem;
    }
    .time-icon.green  { background: rgba(16,185,129,0.08); color: #10b981; }
    .time-icon.amber  { background: rgba(245,158,11,0.08); color: #f59e0b; }
    .time-icon.rose   { background: rgba(244,63,94,0.08);  color: #f43f5e; }

    .time-label {
        font-size: 0.78rem;
        font-weight: 700;
        color: var(--text-primary);
        margin-bottom: 0.6rem;
    }

    .time-result {
        font-size: 0.7rem;
        color: var(--text-tertiary);
        margin-top: 0.5rem;
        font-weight: 500;
    }
</style>

<div class="row justify-content-center">
    <div class="col-lg-7">
        <div class="form-card">
            <div class="form-card-header">
                <div class="hicon" style="background:var(--accent-subtle);color:var(--accent);">
                    <i class="bi bi-sliders"></i>
                </div>
                <h5>Configurações do Sistema</h5>
            </div>
            <div class="form-card-body">
                <form action="{{ route('configuracoes.update') }}" method="POST">
                    @csrf

                    <div class="mb-1">
                        <div class="d-flex align-items-center gap-2 mb-1">
                            <i class="bi bi-clock-history" style="color:var(--text-tertiary)"></i>
                            <span style="font-size:0.82rem;font-weight:700;color:var(--text-primary)">Tempo Estimado por Complexidade</span>
                        </div>
                        <p style="color:var(--text-secondary);font-size:0.75rem;margin-bottom:1.25rem">
                            Defina o tempo médio (em minutos) que cada tipo de serviço leva. Esses valores são usados para calcular a duração estimada das viagens.
                        </p>

                        <div class="row g-4">
                            <div class="col-md-4">
                                <div class="time-card green">
                                    <div class="time-icon green">
                                        <i class="bi bi-emoji-smile"></i>
                                    </div>
                                    <div class="time-label">Simples</div>
                                    <div class="input-group input-group-sm">
                                        <input type="number" class="form-control text-center fw-bold @error('tempo_simples') is-invalid @enderror"
                                               name="tempo_simples" value="{{ old('tempo_simples', $configs['tempo_simples']) }}" min="15" max="720">
                                        <span class="input-group-text">min</span>
                                    </div>
                                    <div class="time-result">{{ intdiv(old('tempo_simples', $configs['tempo_simples']), 60) }}h {{ old('tempo_simples', $configs['tempo_simples']) % 60 }}min</div>
                                    @error('tempo_simples')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="time-card amber">
                                    <div class="time-icon amber">
                                        <i class="bi bi-emoji-neutral"></i>
                                    </div>
                                    <div class="time-label">Médio</div>
                                    <div class="input-group input-group-sm">
                                        <input type="number" class="form-control text-center fw-bold @error('tempo_medio') is-invalid @enderror"
                                               name="tempo_medio" value="{{ old('tempo_medio', $configs['tempo_medio']) }}" min="15" max="720">
                                        <span class="input-group-text">min</span>
                                    </div>
                                    <div class="time-result">{{ intdiv(old('tempo_medio', $configs['tempo_medio']), 60) }}h {{ old('tempo_medio', $configs['tempo_medio']) % 60 }}min</div>
                                    @error('tempo_medio')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="time-card rose">
                                    <div class="time-icon rose">
                                        <i class="bi bi-emoji-frown"></i>
                                    </div>
                                    <div class="time-label">Complexo</div>
                                    <div class="input-group input-group-sm">
                                        <input type="number" class="form-control text-center fw-bold @error('tempo_complexo') is-invalid @enderror"
                                               name="tempo_complexo" value="{{ old('tempo_complexo', $configs['tempo_complexo']) }}" min="15" max="720">
                                        <span class="input-group-text">min</span>
                                    </div>
                                    <div class="time-result">{{ intdiv(old('tempo_complexo', $configs['tempo_complexo']), 60) }}h {{ old('tempo_complexo', $configs['tempo_complexo']) % 60 }}min</div>
                                    @error('tempo_complexo')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="section-divider"></div>

                    <div class="d-flex justify-content-end">
                        <button type="submit" class="btn btn-primary px-5 fw-bold">
                            <i class="bi bi-check-lg me-1"></i> Salvar Configurações
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
