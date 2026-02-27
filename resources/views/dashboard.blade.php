@extends('layouts.app')

@section('title', 'Painel')

@section('content')
<style>
    .greeting { margin-bottom: 1.75rem; }
    .greeting h2 {
        font-size: 1.5rem;
        font-weight: 800;
        letter-spacing: -0.5px;
        color: var(--text-primary);
        margin-bottom: 2px;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }
    .greeting h2 .wave-icon {
        width: 34px; height: 34px;
        border-radius: 10px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 1rem;
        background: var(--accent-subtle);
        color: var(--accent);
    }
    .greeting .date-line {
        font-size: 0.78rem;
        color: var(--text-tertiary);
        margin: 2px 0 0;
        font-weight: 500;
    }
    .greeting .quote-card {
        display: flex;
        align-items: flex-start;
        gap: 0.75rem;
        margin-top: 0.85rem;
        padding: 0.85rem 1.15rem;
        background: linear-gradient(135deg, rgba(99,102,241,0.04), rgba(99,102,241,0.01));
        border: 1px solid rgba(99,102,241,0.1);
        border-radius: var(--radius);
    }
    .greeting .quote-icon {
        width: 28px; height: 28px;
        border-radius: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 0.75rem;
        background: var(--accent-subtle);
        color: var(--accent);
        flex-shrink: 0;
        margin-top: 1px;
    }
    .greeting .quote-text {
        font-size: 0.78rem;
        color: var(--text-secondary);
        font-style: italic;
        line-height: 1.5;
    }
    .greeting .quote-author {
        font-size: 0.68rem;
        color: var(--text-tertiary);
        font-style: normal;
        font-weight: 600;
        margin-top: 3px;
    }

    /* -- KPI Cards -- */
    .kpi-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 1rem; margin-bottom: 1.5rem; }
    .kpi-card {
        background: var(--surface);
        border: 1px solid var(--border);
        border-radius: var(--radius);
        padding: 1.25rem;
        display: flex;
        align-items: flex-start;
        gap: 1rem;
        transition: var(--transition);
        position: relative;
        overflow: hidden;
    }
    .kpi-card:hover { box-shadow: var(--shadow-md); transform: translateY(-2px); }
    .kpi-icon {
        width: 44px; height: 44px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.15rem;
        flex-shrink: 0;
    }
    .kpi-icon.indigo { background: rgba(99,102,241,0.1); color: var(--accent); }
    .kpi-icon.amber { background: rgba(245,158,11,0.1); color: #f59e0b; }
    .kpi-icon.emerald { background: rgba(16,185,129,0.1); color: #10b981; }
    .kpi-icon.rose { background: rgba(244,63,94,0.1); color: #f43f5e; }

    .kpi-label {
        font-size: 0.68rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.8px;
        color: var(--text-tertiary);
        margin-bottom: 4px;
    }
    .kpi-value {
        font-size: 1.6rem;
        font-weight: 800;
        color: var(--text-primary);
        letter-spacing: -0.5px;
        line-height: 1.1;
    }
    .kpi-sub {
        font-size: 0.68rem;
        color: var(--text-tertiary);
        margin-top: 4px;
    }
    .kpi-card.critical { border-left: 3px solid #f43f5e; }

    /* -- Section Cards -- */
    .section-card {
        background: var(--surface);
        border: 1px solid var(--border);
        border-radius: var(--radius);
        overflow: hidden;
        transition: var(--transition);
    }
    .section-card:hover { box-shadow: var(--shadow); }
    .section-header {
        padding: 1rem 1.25rem;
        border-bottom: 1px solid var(--border);
        display: flex;
        align-items: center;
        justify-content: space-between;
    }
    .section-title {
        font-size: 0.85rem;
        font-weight: 700;
        color: var(--text-primary);
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }
    .section-title .icon {
        width: 28px; height: 28px;
        border-radius: 8px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 0.8rem;
    }
    .section-body { padding: 0; }

    /* -- Rota Row -- */
    .rota-row {
        display: flex;
        align-items: center;
        padding: 0.85rem 1.25rem;
        border-bottom: 1px solid #f8fafc;
        transition: var(--transition);
        gap: 1rem;
    }
    .rota-row:last-child { border-bottom: none; }
    .rota-row:hover { background: rgba(99,102,241,0.02); }
    .rota-name {
        font-weight: 600;
        font-size: 0.82rem;
        color: var(--text-primary);
        white-space: nowrap;
    }
    .rota-cities {
        flex: 1;
        display: flex;
        flex-wrap: wrap;
        gap: 4px;
    }
    .city-chip {
        display: inline-flex;
        align-items: center;
        padding: 2px 8px;
        border-radius: 6px;
        background: var(--bg);
        border: 1px solid var(--border);
        font-size: 0.68rem;
        font-weight: 500;
        color: var(--text-secondary);
    }

    /* -- Empenho Row -- */
    .empenho-row {
        padding: 1rem 1.25rem;
        border-bottom: 1px solid #f8fafc;
        transition: var(--transition);
    }
    .empenho-row:last-child { border-bottom: none; }
    .empenho-row:hover { background: rgba(244,63,94,0.01); }
    .empenho-top {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 0.5rem;
    }
    .empenho-name {
        font-weight: 600;
        font-size: 0.8rem;
        color: var(--text-primary);
    }
    .empenho-meta {
        display: flex;
        justify-content: space-between;
        font-size: 0.7rem;
        color: var(--text-tertiary);
        margin-bottom: 6px;
    }
    .progress-thin {
        height: 5px;
        background: #f1f5f9;
        border-radius: 10px;
        overflow: hidden;
    }
    .progress-thin .bar {
        height: 100%;
        border-radius: 10px;
        transition: width 0.6s ease;
    }
    .bar-danger { background: linear-gradient(90deg, #f43f5e, #fb7185); }
    .bar-warning { background: linear-gradient(90deg, #f59e0b, #fbbf24); }

    /* -- Empty State -- */
    .empty-state {
        padding: 2.5rem 1.5rem;
        text-align: center;
    }
    .empty-state .empty-icon {
        width: 48px; height: 48px;
        border-radius: 14px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 1.2rem;
        margin-bottom: 0.75rem;
    }
    .empty-state h6 {
        font-weight: 700;
        font-size: 0.85rem;
        color: var(--text-primary);
        margin-bottom: 4px;
    }
    .empty-state p {
        font-size: 0.75rem;
        color: var(--text-tertiary);
        margin: 0;
    }

    /* -- Guia de Configuração (banner) -- */
    .setup-banner {
        display: flex;
        align-items: center;
        gap: 1rem;
        padding: 0.65rem 1rem;
        background: var(--surface);
        border: 1px solid rgba(99,102,241,0.18);
        border-left: 3px solid var(--accent);
        border-radius: var(--radius);
        margin-bottom: 1.25rem;
    }
    .setup-banner .sb-icon {
        width: 30px; height: 30px;
        border-radius: 8px;
        background: rgba(99,102,241,0.08);
        color: var(--accent);
        display: flex; align-items: center; justify-content: center;
        font-size: 0.85rem;
        flex-shrink: 0;
    }
    .setup-banner .sb-text {
        flex: 1;
        min-width: 0;
    }
    .setup-banner .sb-title {
        font-size: 0.78rem;
        font-weight: 700;
        color: var(--text-primary);
        margin-bottom: 4px;
    }
    .setup-banner .sb-bar-wrap {
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }
    .setup-banner .sb-bar {
        flex: 1;
        height: 4px;
        background: var(--bg);
        border-radius: 4px;
        overflow: hidden;
        max-width: 160px;
    }
    .setup-banner .sb-bar .fill {
        height: 100%;
        background: linear-gradient(90deg, var(--accent), #818cf8);
        border-radius: 4px;
        transition: width 0.6s ease;
    }
    .setup-banner .sb-count {
        font-size: 0.68rem;
        font-weight: 600;
        color: var(--text-tertiary);
        white-space: nowrap;
    }
    .setup-banner .sb-count strong { color: var(--accent); }
    .setup-banner .sb-btn {
        display: flex;
        align-items: center;
        gap: 0.35rem;
        padding: 0.35rem 0.85rem;
        background: var(--accent);
        color: #fff;
        border-radius: 7px;
        font-size: 0.72rem;
        font-weight: 600;
        text-decoration: none;
        white-space: nowrap;
        flex-shrink: 0;
        transition: var(--transition);
    }
    .setup-banner .sb-btn:hover { background: #4f46e5; color: #fff; }

    @media (max-width: 992px) { .kpi-grid { grid-template-columns: repeat(2, 1fr); } }
    @media (max-width: 576px) {
        .kpi-grid { grid-template-columns: 1fr; }
        .setup-banner .sb-bar { max-width: 80px; }
    }
</style>

@php
    $frases = [
        ['texto' => 'O sucesso nasce do querer, da determinação e persistência em se chegar a um objetivo.', 'autor' => 'José de Alencar'],
        ['texto' => 'A persistência é o caminho do êxito.', 'autor' => 'Charles Chaplin'],
        ['texto' => 'Não é a força, mas a constância dos bons resultados que conduz os homens à felicidade.', 'autor' => 'Friedrich Nietzsche'],
        ['texto' => 'O único lugar onde o sucesso vem antes do trabalho é no dicionário.', 'autor' => 'Albert Einstein'],
        ['texto' => 'A disciplina é a ponte entre metas e realizações.', 'autor' => 'Jim Rohn'],
        ['texto' => 'Você não precisa ser grande para começar, mas precisa começar para ser grande.', 'autor' => 'Zig Ziglar'],
        ['texto' => 'O segredo de progredir é começar.', 'autor' => 'Mark Twain'],
        ['texto' => 'Grandes coisas não são feitas por impulso, mas por uma série de pequenas coisas reunidas.', 'autor' => 'Vincent van Gogh'],
        ['texto' => 'A excelência não é um ato, mas um hábito.', 'autor' => 'Aristóteles'],
        ['texto' => 'Faça o teu melhor, na condição que você tem, enquanto você não tem condições melhores.', 'autor' => 'Mário Sérgio Cortella'],
        ['texto' => 'O trabalho duro vence o talento quando o talento não trabalha duro.', 'autor' => 'Tim Notke'],
        ['texto' => 'Planeje seu trabalho e trabalhe o seu plano.', 'autor' => 'Napoleon Hill'],
        ['texto' => 'A qualidade nunca é um acidente. É sempre o resultado de um esforço inteligente.', 'autor' => 'John Ruskin'],
        ['texto' => 'Cada dia é uma nova oportunidade de fazer melhor que ontem.', 'autor' => 'Anônimo'],
        ['texto' => 'Não espere por uma crise para descobrir o que é importante na sua vida.', 'autor' => 'Platão'],
        ['texto' => 'O profissionalismo é fazer a coisa certa mesmo quando ninguém está olhando.', 'autor' => 'C.S. Lewis'],
        ['texto' => 'Organização é a base da produtividade.', 'autor' => 'Robin Sharma'],
        ['texto' => 'O que pode ser medido pode ser melhorado.', 'autor' => 'Peter Drucker'],
        ['texto' => 'A diferença entre o ordinário e o extraordinário é aquele pequeno extra.', 'autor' => 'Jimmy Johnson'],
        ['texto' => 'Um bom plano hoje é melhor do que um plano perfeito amanhã.', 'autor' => 'George Patton'],
        ['texto' => 'Quanto mais eu pratico, mais sorte eu tenho.', 'autor' => 'Gary Player'],
        ['texto' => 'Concentre-se no que importa e o resto se resolve.', 'autor' => 'Tim Ferriss'],
        ['texto' => 'O cliente mais insatisfeito é a sua maior fonte de aprendizado.', 'autor' => 'Bill Gates'],
        ['texto' => 'Eficiência é fazer as coisas certas. Eficácia é fazer certo as coisas.', 'autor' => 'Peter Drucker'],
        ['texto' => 'Não é sobre ter tempo, é sobre fazer tempo.', 'autor' => 'Anônimo'],
        ['texto' => 'Um homem que ousa desperdiçar uma hora de tempo não descobriu o valor da vida.', 'autor' => 'Charles Darwin'],
        ['texto' => 'Trabalho em equipe divide a tarefa e multiplica o sucesso.', 'autor' => 'Anônimo'],
        ['texto' => 'O sucesso é a soma de pequenos esforços repetidos dia após dia.', 'autor' => 'Robert Collier'],
        ['texto' => 'Comece de onde você está. Use o que você tem. Faça o que você pode.', 'autor' => 'Arthur Ashe'],
        ['texto' => 'A melhor forma de prever o futuro é criá-lo.', 'autor' => 'Peter Drucker'],
        ['texto' => 'Sozinhos vamos mais rápido, juntos vamos mais longe.', 'autor' => 'Provérbio Africano'],
    ];
    $diaDoAno = \Carbon\Carbon::now()->dayOfYear;
    $frase = $frases[$diaDoAno % count($frases)];
@endphp

{{-- Greeting --}}
<div class="greeting">
    <h2>
        <span class="wave-icon"><i class="bi bi-emoji-smile"></i></span>
        Olá, {{ explode(' ', Auth::user()->name ?? 'Admin')[0] }}
    </h2>
    <div class="date-line">
        <i class="bi bi-calendar3 me-1"></i>
        {{ \Carbon\Carbon::now()->translatedFormat('l, d \d\e F \d\e Y') }}
    </div>
    <div class="quote-card">
        <div class="quote-icon"><i class="bi bi-chat-quote"></i></div>
        <div>
            <div class="quote-text">"{{ $frase['texto'] }}"</div>
            <div class="quote-author">— {{ $frase['autor'] }}</div>
        </div>
    </div>
</div>

{{-- Guia de Configuração (banner compacto) --}}
@php
    $proximoPasso = collect($guia)->first(fn($p) => $p['total'] === 0);
@endphp
<div class="setup-banner">
    <div class="sb-icon"><i class="bi bi-rocket-takeoff"></i></div>
    <div class="sb-text">
        <div class="sb-title">
            @if($proximoPasso)
                Próximo passo: <span style="color:var(--accent);">{{ $proximoPasso['nome'] }}</span>
            @else
                Sistema configurado com sucesso!
            @endif
        </div>
        <div class="sb-bar-wrap">
            <div class="sb-bar"><div class="fill" style="width:{{ ($guiaConcluidos / $guiaTotal) * 100 }}%;"></div></div>
            <span class="sb-count"><strong>{{ $guiaConcluidos }}</strong> de {{ $guiaTotal }} etapas</span>
        </div>
    </div>
    <a href="{{ route('ajuda') }}" class="sb-btn">
        <i class="bi bi-list-check"></i> Ver guia
    </a>
</div>

{{-- Atalhos Rapidos --}}
<div style="display:flex;gap:0.75rem;margin-bottom:1.5rem;flex-wrap:wrap;">
    <a href="{{ route('os.create') }}" style="display:flex;align-items:center;gap:0.5rem;padding:0.6rem 1.2rem;background:var(--accent);color:#fff;border-radius:10px;text-decoration:none;font-size:0.78rem;font-weight:600;transition:all 0.2s;box-shadow:0 2px 8px rgba(99,102,241,0.25);">
        <i class="bi bi-plus-circle-fill"></i> Nova OS
    </a>
    <a href="{{ route('os.index', ['status' => 'pendente']) }}" style="display:flex;align-items:center;gap:0.5rem;padding:0.6rem 1.2rem;background:var(--surface);color:var(--text-primary);border:1px solid var(--border);border-radius:10px;text-decoration:none;font-size:0.78rem;font-weight:600;transition:all 0.2s;">
        <i class="bi bi-clock" style="color:#f59e0b;"></i> OS Pendentes
    </a>
    <a href="{{ route('faturamento.index') }}" style="display:flex;align-items:center;gap:0.5rem;padding:0.6rem 1.2rem;background:var(--surface);color:var(--text-primary);border:1px solid var(--border);border-radius:10px;text-decoration:none;font-size:0.78rem;font-weight:600;transition:all 0.2s;">
        <i class="bi bi-cash-coin" style="color:#10b981;"></i> Faturamento
    </a>
    <a href="{{ route('viagens.create') }}" style="display:flex;align-items:center;gap:0.5rem;padding:0.6rem 1.2rem;background:var(--surface);color:var(--text-primary);border:1px solid var(--border);border-radius:10px;text-decoration:none;font-size:0.78rem;font-weight:600;transition:all 0.2s;">
        <i class="bi bi-truck" style="color:#3b82f6;"></i> Nova Viagem
    </a>
    <a href="{{ route('relatorios.index') }}" style="display:flex;align-items:center;gap:0.5rem;padding:0.6rem 1.2rem;background:var(--surface);color:var(--text-primary);border:1px solid var(--border);border-radius:10px;text-decoration:none;font-size:0.78rem;font-weight:600;transition:all 0.2s;">
        <i class="bi bi-bar-chart-line" style="color:#8b5cf6;"></i> Relatorios
    </a>
</div>

{{-- KPI Cards --}}
<div class="kpi-grid">
    <div class="kpi-card">
        <div class="kpi-icon emerald">
            <i class="bi bi-currency-dollar"></i>
        </div>
        <div>
            <div class="kpi-label">Faturado no Mês</div>
            <div class="kpi-value">R$ {{ number_format($totalFaturadoMes, 2, ',', '.') }}</div>
            <div class="kpi-sub">{{ \Carbon\Carbon::now()->translatedFormat('F/Y') }}</div>
        </div>
    </div>

    <div class="kpi-card">
        <div class="kpi-icon amber">
            <i class="bi bi-clock-history"></i>
        </div>
        <div>
            <div class="kpi-label">OS Pendentes</div>
            <div class="kpi-value">{{ $totalPendentes }}</div>
            <div class="kpi-sub">aguardando execução</div>
        </div>
    </div>

    <div class="kpi-card">
        <div class="kpi-icon indigo">
            <i class="bi bi-clipboard2-data"></i>
        </div>
        <div>
            <div class="kpi-label">OS este Mês</div>
            <div class="kpi-value">{{ $totalOsMes }}</div>
            <div class="kpi-sub">criadas no periodo</div>
        </div>
    </div>

    <div class="kpi-card critical">
        <div class="kpi-icon rose">
            <i class="bi bi-exclamation-triangle"></i>
        </div>
        <div>
            <div class="kpi-label">Empenhos Críticos</div>
            <div class="kpi-value">{{ $empenhosCriticos->count() }}</div>
            <div class="kpi-sub">saldo &lt; 20%</div>
        </div>
    </div>
</div>

{{-- Main Grid --}}
<div class="row g-4">
    {{-- Oportunidades Logísticas --}}
    <div class="col-lg-8">
        <div class="section-card h-100">
            <div class="section-header">
                <div class="section-title">
                    <span class="icon" style="background:rgba(99,102,241,0.1);color:var(--accent);">
                        <i class="bi bi-map"></i>
                    </span>
                    Oportunidades Logísticas
                </div>
                <a href="{{ route('viagens.create') }}" class="btn btn-primary btn-sm px-3">
                    <i class="bi bi-plus-lg me-1"></i> Nova Viagem
                </a>
            </div>
            <div class="section-body">
                @forelse($proximasViagens as $rota)
                    <div class="rota-row">
                        <div class="rota-name" style="min-width: 140px;">
                            {{ $rota->nome }}
                        </div>
                        <div class="rota-cities">
                            @foreach($rota->clientes as $cliente)
                                <span class="city-chip">
                                    <i class="bi bi-geo-alt me-1" style="font-size:0.6rem;opacity:0.5;"></i>
                                    {{ $cliente->cidade }}
                                </span>
                            @endforeach
                        </div>
                        <a href="{{ route('viagens.create') }}" class="btn btn-sm btn-light" style="white-space:nowrap;">
                            Planejar <i class="bi bi-arrow-right ms-1"></i>
                        </a>
                    </div>
                @empty
                    <div class="empty-state">
                        <div class="empty-icon" style="background:#f0fdf4;color:#10b981;">
                            <i class="bi bi-check-circle"></i>
                        </div>
                        <h6>Tudo em dia!</h6>
                        <p>Nenhuma pendência logística agrupada no momento.</p>
                    </div>
                @endforelse
            </div>
        </div>
    </div>

    {{-- Empenhos Críticos --}}
    <div class="col-lg-4">
        <div class="section-card h-100">
            <div class="section-header">
                <div class="section-title">
                    <span class="icon" style="background:rgba(244,63,94,0.1);color:#f43f5e;">
                        <i class="bi bi-wallet2"></i>
                    </span>
                    Atenção ao Saldo
                </div>
                @if($empenhosCriticos->count() > 0)
                    <span class="badge badge-soft-danger">{{ $empenhosCriticos->count() }}</span>
                @endif
            </div>
            <div class="section-body">
                @forelse($empenhosCriticos as $empenho)
                    @php
                        $percent = $empenho->valor_total > 0
                            ? ($empenho->saldo_atual / $empenho->valor_total) * 100
                            : 0;
                        $barClass = $percent < 10 ? 'bar-danger' : 'bar-warning';
                    @endphp
                    <div class="empenho-row">
                        <div class="empenho-top">
                            <span class="empenho-name">{{ $empenho->cliente->nome_orgao }}</span>
                            <span class="badge badge-soft-danger" style="font-size:0.62rem;">{{ number_format($percent, 0) }}%</span>
                        </div>
                        <div class="empenho-meta">
                            <span>Saldo: <strong style="color:var(--text-primary);">R$ {{ number_format($empenho->saldo_atual, 2, ',', '.') }}</strong></span>
                            <span>{{ $empenho->numero_empenho }}</span>
                        </div>
                        <div class="progress-thin">
                            <div class="bar {{ $barClass }}" style="width: {{ max($percent, 2) }}%;"></div>
                        </div>
                    </div>
                @empty
                    <div class="empty-state">
                        <div class="empty-icon" style="background:#f0fdf4;color:#10b981;">
                            <i class="bi bi-shield-check"></i>
                        </div>
                        <h6>Financeiro Saudável</h6>
                        <p>Todos os contratos possuem saldo suficiente para operação.</p>
                    </div>
                @endforelse
            </div>
            @if($empenhosCriticos->count() > 0)
                <div style="padding: 0.75rem 1.25rem; border-top: 1px solid var(--border); text-align: center;">
                    <a href="{{ route('empenhos.index') }}" class="text-decoration-none" style="font-size:0.75rem;font-weight:600;color:var(--accent);">
                        Ver todos os empenhos <i class="bi bi-arrow-right"></i>
                    </a>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
