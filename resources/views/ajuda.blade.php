@extends('layouts.app')

@section('title', 'Ajuda')

@section('content')
<style>
    .help-header {
        margin-bottom: 2rem;
    }
    .help-header h2 {
        font-size: 1.35rem;
        font-weight: 800;
        letter-spacing: -0.5px;
        color: var(--text-primary);
        margin-bottom: 4px;
    }
    .help-header p {
        font-size: 0.78rem;
        color: var(--text-tertiary);
        margin: 0;
    }

    /* Seções */
    .help-section {
        background: var(--surface);
        border: 1px solid var(--border);
        border-radius: var(--radius);
        margin-bottom: 1.25rem;
        overflow: hidden;
    }
    .help-section-header {
        padding: 1rem 1.25rem;
        cursor: pointer;
        display: flex;
        align-items: center;
        gap: 0.75rem;
        transition: var(--transition);
        user-select: none;
    }
    .help-section-header:hover {
        background: rgba(99,102,241,0.02);
    }
    .help-section-header .sec-icon {
        width: 36px; height: 36px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 0.95rem;
        flex-shrink: 0;
    }
    .help-section-header .sec-title {
        flex: 1;
    }
    .help-section-header .sec-title h5 {
        font-size: 0.88rem;
        font-weight: 700;
        color: var(--text-primary);
        margin: 0 0 2px;
    }
    .help-section-header .sec-title span {
        font-size: 0.7rem;
        color: var(--text-tertiary);
    }
    .help-section-header .sec-chevron {
        color: var(--text-tertiary);
        font-size: 0.8rem;
        transition: transform 0.2s;
    }
    .help-section.open .sec-chevron {
        transform: rotate(180deg);
    }
    .help-section-body {
        display: none;
        border-top: 1px solid var(--border);
    }
    .help-section.open .help-section-body {
        display: block;
    }
    .help-content {
        padding: 1.25rem;
    }
    .help-content h6 {
        font-size: 0.8rem;
        font-weight: 700;
        color: var(--text-primary);
        margin: 1rem 0 0.5rem;
    }
    .help-content h6:first-child {
        margin-top: 0;
    }
    .help-content p {
        font-size: 0.78rem;
        color: var(--text-secondary);
        line-height: 1.7;
        margin-bottom: 0.5rem;
    }
    .help-content ul, .help-content ol {
        padding-left: 1.25rem;
        margin-bottom: 0.75rem;
    }
    .help-content li {
        font-size: 0.78rem;
        color: var(--text-secondary);
        line-height: 1.7;
        margin-bottom: 0.25rem;
    }
    .help-content li strong {
        color: var(--text-primary);
    }
    .help-tip {
        display: flex;
        align-items: flex-start;
        gap: 0.6rem;
        padding: 0.75rem 1rem;
        background: rgba(99,102,241,0.04);
        border: 1px solid rgba(99,102,241,0.1);
        border-radius: 8px;
        margin: 0.75rem 0;
    }
    .help-tip i {
        color: var(--accent);
        font-size: 0.85rem;
        margin-top: 2px;
        flex-shrink: 0;
    }
    .help-tip span {
        font-size: 0.75rem;
        color: var(--text-secondary);
        line-height: 1.6;
    }
    .help-warning {
        display: flex;
        align-items: flex-start;
        gap: 0.6rem;
        padding: 0.75rem 1rem;
        background: #fffbeb;
        border: 1px solid rgba(245,158,11,0.15);
        border-radius: 8px;
        margin: 0.75rem 0;
    }
    .help-warning i {
        color: #f59e0b;
        font-size: 0.85rem;
        margin-top: 2px;
        flex-shrink: 0;
    }
    .help-warning span {
        font-size: 0.75rem;
        color: var(--text-secondary);
        line-height: 1.6;
    }

    /* Fluxo visual */
    .flow-steps {
        display: flex;
        align-items: center;
        gap: 0;
        flex-wrap: wrap;
        margin: 1rem 0;
    }
    .flow-step {
        display: flex;
        align-items: center;
        gap: 0.4rem;
        padding: 0.4rem 0.75rem;
        border-radius: 8px;
        font-size: 0.72rem;
        font-weight: 700;
    }
    .flow-step i { font-size: 0.8rem; }
    .flow-arrow {
        color: var(--text-tertiary);
        font-size: 0.75rem;
        margin: 0 0.15rem;
    }

    /* Tabela de status */
    .status-table {
        width: 100%;
        border-collapse: collapse;
        margin: 0.75rem 0;
    }
    .status-table th {
        font-size: 0.68rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        color: var(--text-tertiary);
        padding: 0.5rem 0.75rem;
        background: var(--bg);
        border-bottom: 1px solid var(--border);
        text-align: left;
    }
    .status-table td {
        font-size: 0.76rem;
        color: var(--text-secondary);
        padding: 0.55rem 0.75rem;
        border-bottom: 1px solid #f1f5f9;
    }
    .status-table tr:last-child td { border-bottom: none; }

    /* Quick nav */
    .quick-nav {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 0.75rem;
        margin-bottom: 2rem;
    }
    .quick-nav-item {
        display: flex;
        align-items: center;
        gap: 0.6rem;
        padding: 0.75rem 1rem;
        background: var(--surface);
        border: 1px solid var(--border);
        border-radius: var(--radius);
        text-decoration: none;
        transition: var(--transition);
        cursor: pointer;
    }
    .quick-nav-item:hover {
        border-color: var(--accent);
        box-shadow: var(--shadow);
        transform: translateY(-1px);
    }
    .quick-nav-item .qn-icon {
        width: 32px; height: 32px;
        border-radius: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 0.85rem;
        flex-shrink: 0;
    }
    .quick-nav-item .qn-text {
        font-size: 0.76rem;
        font-weight: 600;
        color: var(--text-primary);
    }

    @media (max-width: 768px) {
        .quick-nav { grid-template-columns: repeat(2, 1fr); }
        .flow-steps { gap: 0.25rem; }
    }
    @media (max-width: 480px) {
        .quick-nav { grid-template-columns: 1fr; }
    }
</style>

<div class="help-header">
    <h2><i class="bi bi-question-circle me-2" style="color:var(--accent);"></i>Central de Ajuda</h2>
    <p>Guia completo para utilizar o LewControl. Clique nas seções para expandir.</p>
</div>

{{-- Navegação rápida --}}
<div class="quick-nav">
    <div class="quick-nav-item" onclick="abrirSecao('sec-inicio')">
        <div class="qn-icon" style="background:rgba(99,102,241,0.1);color:var(--accent);"><i class="bi bi-rocket-takeoff"></i></div>
        <div class="qn-text">Primeiros Passos</div>
    </div>
    <div class="quick-nav-item" onclick="abrirSecao('sec-os')">
        <div class="qn-icon" style="background:rgba(245,158,11,0.1);color:#f59e0b;"><i class="bi bi-clipboard-check"></i></div>
        <div class="qn-text">Ordens de Serviço</div>
    </div>
    <div class="quick-nav-item" onclick="abrirSecao('sec-viagens')">
        <div class="qn-icon" style="background:rgba(59,130,246,0.1);color:#3b82f6;"><i class="bi bi-truck"></i></div>
        <div class="qn-text">Viagens</div>
    </div>
    <div class="quick-nav-item" onclick="abrirSecao('sec-faturamento')">
        <div class="qn-icon" style="background:rgba(16,185,129,0.1);color:#10b981;"><i class="bi bi-cash-coin"></i></div>
        <div class="qn-text">Faturamento</div>
    </div>
</div>

{{-- ============================================ --}}
{{-- SEÇÃO 1: PRIMEIROS PASSOS                    --}}
{{-- ============================================ --}}
<div class="help-section open" id="sec-inicio">
    <div class="help-section-header" onclick="toggleSection(this)">
        <div class="sec-icon" style="background:rgba(99,102,241,0.1);color:var(--accent);">
            <i class="bi bi-rocket-takeoff"></i>
        </div>
        <div class="sec-title">
            <h5>1. Primeiros Passos — Configuração Inicial</h5>
            <span>Ordem correta para configurar o sistema do zero</span>
        </div>
        <i class="bi bi-chevron-down sec-chevron"></i>
    </div>
    <div class="help-section-body">
        <div class="help-content">
            <p>O LewControl possui dependências entre os cadastros. Siga esta ordem para evitar problemas:</p>

            <div class="flow-steps">
                <div class="flow-step" style="background:rgba(139,92,246,0.1);color:#8b5cf6;"><i class="bi bi-box-seam"></i> Materiais</div>
                <span class="flow-arrow"><i class="bi bi-arrow-right"></i></span>
                <div class="flow-step" style="background:rgba(99,102,241,0.1);color:#6366f1;"><i class="bi bi-layers"></i> Tipos de Serviço</div>
                <span class="flow-arrow"><i class="bi bi-arrow-right"></i></span>
                <div class="flow-step" style="background:rgba(59,130,246,0.1);color:#3b82f6;"><i class="bi bi-people"></i> Equipes</div>
                <span class="flow-arrow"><i class="bi bi-arrow-right"></i></span>
                <div class="flow-step" style="background:rgba(14,165,233,0.1);color:#0ea5e9;"><i class="bi bi-signpost-split"></i> Regiões</div>
                <span class="flow-arrow"><i class="bi bi-arrow-right"></i></span>
                <div class="flow-step" style="background:rgba(20,184,166,0.1);color:#14b8a6;"><i class="bi bi-building"></i> Clientes</div>
                <span class="flow-arrow"><i class="bi bi-arrow-right"></i></span>
                <div class="flow-step" style="background:rgba(16,185,129,0.1);color:#10b981;"><i class="bi bi-wallet2"></i> Empenhos</div>
                <span class="flow-arrow"><i class="bi bi-arrow-right"></i></span>
                <div class="flow-step" style="background:rgba(245,158,11,0.1);color:#f59e0b;"><i class="bi bi-clipboard-check"></i> OS</div>
                <span class="flow-arrow"><i class="bi bi-arrow-right"></i></span>
                <div class="flow-step" style="background:rgba(239,68,68,0.1);color:#ef4444;"><i class="bi bi-truck"></i> Viagens</div>
            </div>

            <h6>Passo 1 — Cadastrar Materiais</h6>
            <p>Acesse <strong>Materiais</strong> na barra lateral. Cadastre todos os materiais que sua empresa utiliza nos serviços de manutenção (ex: gás refrigerante, filtro, compressor, etc). Informe o nome e a unidade de medida (kg, un, m, etc).</p>

            <h6>Passo 2 — Criar Tipos de Serviço</h6>
            <p>Acesse <strong>Tipos de Serviço</strong> na barra lateral. Crie os tipos de serviço que sua empresa oferece (ex: Manutenção Preventiva, Manutenção Corretiva, Instalação). Para cada tipo, defina quais materiais são utilizados e suas quantidades padrão. Isso vai preencher automaticamente ao criar uma OS.</p>

            <div class="help-tip">
                <i class="bi bi-lightbulb"></i>
                <span>Ao criar um tipo de serviço, você pode vincular os materiais padrão. Assim, quando criar uma OS desse tipo, os materiais já vêm preenchidos automaticamente.</span>
            </div>

            <h6>Passo 3 — Criar Equipes</h6>
            <p>Acesse <strong>Equipes</strong> na barra lateral. Cadastre as equipes de trabalho informando o nome da equipe e os membros (técnicos). Cada viagem será atribuída a uma equipe.</p>

            <h6>Passo 4 — Criar Regiões (Rotas)</h6>
            <p>Acesse <strong>Regiões</strong> na barra lateral. Crie as regiões/rotas de atendimento. Cada região agrupa clientes que ficam na mesma área geográfica, facilitando o planejamento de viagens.</p>

            <h6>Passo 5 — Cadastrar Clientes</h6>
            <p>Acesse <strong>Clientes</strong> na barra lateral. Cadastre os órgãos públicos (clientes). Informe o nome do órgão, CNPJ, endereço, cidade, telefone, e-mail e vincule a uma região. O cliente precisa estar vinculado a uma região para aparecer no planejamento de viagens.</p>

            <h6>Passo 6 — Criar Empenhos (Contratos)</h6>
            <p>Acesse <strong>Empenhos</strong> na barra lateral. Cadastre os empenhos/contratos de cada cliente. Informe o número do empenho, valor total, saldo atual e o cliente vinculado. Cada OS será vinculada a um empenho, e o saldo será descontado automaticamente.</p>

            <div class="help-warning">
                <i class="bi bi-exclamation-triangle"></i>
                <span>Sem um empenho ativo com saldo, não é possível criar uma Ordem de Serviço para aquele cliente. Certifique-se de que o empenho está marcado como <strong>ativo</strong>.</span>
            </div>

            <h6>Passo 7 — Criar Ordens de Serviço</h6>
            <p>Agora sim! Com tudo cadastrado, acesse <strong>Nova OS</strong> na barra lateral. Selecione o cliente, o empenho, o tipo de serviço, informe o valor e os detalhes. A OS é criada com status "Pendente".</p>

            <h6>Passo 8 — Planejar Viagens</h6>
            <p>Acesse <strong>Viagens</strong> na barra lateral. Crie uma viagem informando a data e a equipe. Depois, no planejamento da viagem, selecione quais OS pendentes serão executadas nessa viagem. Ao finalizar a viagem, as OS podem ser marcadas como executadas.</p>
        </div>
    </div>
</div>

{{-- ============================================ --}}
{{-- SEÇÃO 2: ORDENS DE SERVIÇO                   --}}
{{-- ============================================ --}}
<div class="help-section" id="sec-os">
    <div class="help-section-header" onclick="toggleSection(this)">
        <div class="sec-icon" style="background:rgba(245,158,11,0.1);color:#f59e0b;">
            <i class="bi bi-clipboard-check"></i>
        </div>
        <div class="sec-title">
            <h5>2. Ordens de Serviço (OS)</h5>
            <span>Como criar, gerenciar e acompanhar ordens de serviço</span>
        </div>
        <i class="bi bi-chevron-down sec-chevron"></i>
    </div>
    <div class="help-section-body">
        <div class="help-content">
            <h6>Criando uma OS</h6>
            <ol>
                <li>Clique em <strong>Nova OS</strong> na barra lateral ou no atalho do painel</li>
                <li>Selecione o <strong>cliente</strong> — os empenhos ativos desse cliente aparecerão automaticamente</li>
                <li>Selecione o <strong>empenho</strong> que será utilizado</li>
                <li>Escolha o <strong>tipo de serviço</strong> — os materiais padrão serão preenchidos</li>
                <li>Informe o <strong>valor</strong> da OS e ajuste os materiais se necessário</li>
                <li>Adicione <strong>observações</strong> se precisar</li>
                <li>Clique em <strong>Salvar</strong></li>
            </ol>

            <h6>Status da OS</h6>
            <table class="status-table">
                <thead>
                    <tr>
                        <th>Status</th>
                        <th>Significado</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td><span class="badge badge-soft-warning">Pendente</span></td>
                        <td>OS criada, aguardando inclusão em uma viagem para execução</td>
                    </tr>
                    <tr>
                        <td><span class="badge badge-soft-primary">Em Execução</span></td>
                        <td>OS está sendo executada (vinculada a uma viagem em andamento)</td>
                    </tr>
                    <tr>
                        <td><span class="badge badge-soft-success">Executada</span></td>
                        <td>Serviço foi realizado, pronta para faturamento</td>
                    </tr>
                    <tr>
                        <td><span class="badge badge-soft-info">Faturado</span></td>
                        <td>Nota fiscal emitida e processo de cobrança em andamento</td>
                    </tr>
                    <tr>
                        <td><span class="badge badge-soft-secondary">Cancelada</span></td>
                        <td>OS cancelada (o valor é devolvido ao saldo do empenho)</td>
                    </tr>
                </tbody>
            </table>

            <h6>Listagem e Filtros</h6>
            <p>Na tela de <strong>Ordens de Serviço</strong>, você pode filtrar por status, cliente, região e período. Use a barra de busca para encontrar uma OS específica pelo número, cliente ou NF.</p>

            <h6>Exportar para Auvo</h6>
            <p>Na listagem de OS, selecione as OS desejadas e clique em <strong>Exportar Auvo</strong> para gerar o PDF com os dados formatados para importação no sistema Auvo.</p>

            <div class="help-tip">
                <i class="bi bi-lightbulb"></i>
                <span>Você pode editar uma OS enquanto ela estiver com status "Pendente". Após entrar em execução, apenas o administrador pode alterar.</span>
            </div>
        </div>
    </div>
</div>

{{-- ============================================ --}}
{{-- SEÇÃO 3: VIAGENS                             --}}
{{-- ============================================ --}}
<div class="help-section" id="sec-viagens">
    <div class="help-section-header" onclick="toggleSection(this)">
        <div class="sec-icon" style="background:rgba(59,130,246,0.1);color:#3b82f6;">
            <i class="bi bi-truck"></i>
        </div>
        <div class="sec-title">
            <h5>3. Viagens e Logística</h5>
            <span>Planejamento de viagens e roteirização</span>
        </div>
        <i class="bi bi-chevron-down sec-chevron"></i>
    </div>
    <div class="help-section-body">
        <div class="help-content">
            <h6>Criando uma Viagem</h6>
            <ol>
                <li>Acesse <strong>Viagens</strong> na barra lateral e clique em <strong>Nova Viagem</strong></li>
                <li>Defina a <strong>data de saída</strong> e a <strong>data de retorno</strong></li>
                <li>Selecione a <strong>equipe</strong> responsável</li>
                <li>Selecione a <strong>região/rota</strong> da viagem</li>
                <li>Clique em <strong>Salvar</strong></li>
            </ol>

            <h6>Planejando a Viagem</h6>
            <p>Após criar a viagem, acesse o <strong>Planejamento</strong>. Nessa tela, você verá todas as OS pendentes da região selecionada. Selecione quais OS serão executadas nessa viagem e confirme.</p>

            <h6>Status da Viagem</h6>
            <table class="status-table">
                <thead>
                    <tr>
                        <th>Status</th>
                        <th>Significado</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td><span class="badge badge-soft-warning">Planejada</span></td>
                        <td>Viagem criada, aguardando data de saída</td>
                    </tr>
                    <tr>
                        <td><span class="badge badge-soft-primary">Em Andamento</span></td>
                        <td>Equipe em campo executando os serviços</td>
                    </tr>
                    <tr>
                        <td><span class="badge badge-soft-success">Concluída</span></td>
                        <td>Viagem finalizada, todas as OS foram executadas</td>
                    </tr>
                    <tr>
                        <td><span class="badge badge-soft-secondary">Cancelada</span></td>
                        <td>Viagem cancelada</td>
                    </tr>
                </tbody>
            </table>

            <h6>Calendário</h6>
            <p>A tela de Viagens possui um calendário visual que mostra todas as viagens programadas. Clique em uma viagem no calendário para ver os detalhes. Use os botões de navegação para alternar entre meses.</p>

            <h6>PDF da Viagem</h6>
            <p>Cada viagem pode gerar um <strong>PDF</strong> com o roteiro completo, incluindo os dados dos clientes, endereços e OS a serem executadas. Use esse PDF para entregar à equipe de campo.</p>
        </div>
    </div>
</div>

{{-- ============================================ --}}
{{-- SEÇÃO 4: FATURAMENTO                         --}}
{{-- ============================================ --}}
<div class="help-section" id="sec-faturamento">
    <div class="help-section-header" onclick="toggleSection(this)">
        <div class="sec-icon" style="background:rgba(16,185,129,0.1);color:#10b981;">
            <i class="bi bi-cash-coin"></i>
        </div>
        <div class="sec-title">
            <h5>4. Faturamento e Cobrança</h5>
            <span>Emissão de NF, envio, cobrança e pagamento</span>
        </div>
        <i class="bi bi-chevron-down sec-chevron"></i>
    </div>
    <div class="help-section-body">
        <div class="help-content">
            <p>O faturamento funciona como um quadro Kanban com 5 colunas, cada uma representando uma etapa do processo:</p>

            <div class="flow-steps">
                <div class="flow-step" style="background:rgba(245,158,11,0.1);color:#f59e0b;"><i class="bi bi-clipboard-check"></i> A Faturar</div>
                <span class="flow-arrow"><i class="bi bi-arrow-right"></i></span>
                <div class="flow-step" style="background:rgba(59,130,246,0.1);color:#3b82f6;"><i class="bi bi-file-earmark-text"></i> NF Emitida</div>
                <span class="flow-arrow"><i class="bi bi-arrow-right"></i></span>
                <div class="flow-step" style="background:rgba(139,92,246,0.1);color:#8b5cf6;"><i class="bi bi-send"></i> NF Enviada</div>
                <span class="flow-arrow"><i class="bi bi-arrow-right"></i></span>
                <div class="flow-step" style="background:rgba(239,68,68,0.1);color:#ef4444;"><i class="bi bi-clock-history"></i> Em Cobrança</div>
                <span class="flow-arrow"><i class="bi bi-arrow-right"></i></span>
                <div class="flow-step" style="background:rgba(16,185,129,0.1);color:#10b981;"><i class="bi bi-check-circle"></i> Pago</div>
            </div>

            <h6>1. A Faturar</h6>
            <p>OS executadas que ainda não tiveram NF emitida. Clique no card para informar o <strong>número da nota fiscal</strong> e a <strong>data de emissão</strong>.</p>

            <h6>2. NF Emitida</h6>
            <p>Notas fiscais emitidas que precisam ser enviadas ao cliente. Clique para registrar o <strong>envio da NF</strong>.</p>

            <h6>3. NF Enviada</h6>
            <p>NF já enviadas ao cliente. Clique para registrar uma <strong>cobrança</strong> e informar a data de vencimento.</p>

            <h6>4. Em Cobrança</h6>
            <p>OS em processo de cobrança. O sistema mostra se a NF está vencida e há quantos dias. Clique para registrar o <strong>pagamento</strong>.</p>

            <h6>5. Pago</h6>
            <p>OS com pagamento confirmado. Mostra a data em que o pagamento foi recebido.</p>

            <div class="help-tip">
                <i class="bi bi-lightbulb"></i>
                <span>Na tela de faturamento, os cards no topo mostram o resumo financeiro: total a receber, pendentes, NFs emitidas, em cobrança e total pago.</span>
            </div>
        </div>
    </div>
</div>

{{-- ============================================ --}}
{{-- SEÇÃO 5: EMPENHOS                            --}}
{{-- ============================================ --}}
<div class="help-section" id="sec-empenhos">
    <div class="help-section-header" onclick="toggleSection(this)">
        <div class="sec-icon" style="background:rgba(16,185,129,0.1);color:#10b981;">
            <i class="bi bi-wallet2"></i>
        </div>
        <div class="sec-title">
            <h5>5. Empenhos e Contratos</h5>
            <span>Controle de saldo e alertas de empenhos</span>
        </div>
        <i class="bi bi-chevron-down sec-chevron"></i>
    </div>
    <div class="help-section-body">
        <div class="help-content">
            <h6>O que é um Empenho?</h6>
            <p>O empenho representa o contrato com o órgão público. Ele possui um <strong>valor total</strong> e um <strong>saldo disponível</strong>. Cada vez que uma OS é criada, o valor da OS é descontado do saldo do empenho.</p>

            <h6>Gerenciando Empenhos</h6>
            <ul>
                <li>Ao criar um empenho, informe o <strong>número</strong>, <strong>valor total</strong>, <strong>cliente</strong> e marque como <strong>ativo</strong></li>
                <li>O saldo é atualizado automaticamente conforme OS são criadas ou canceladas</li>
                <li>Se o saldo ficar abaixo de 20%, o empenho aparece como <strong>crítico</strong> no painel</li>
            </ul>

            <div class="help-warning">
                <i class="bi bi-exclamation-triangle"></i>
                <span>Empenhos com saldo insuficiente impedem a criação de novas OS. Monitore os alertas no painel para evitar interrupções no atendimento.</span>
            </div>

            <h6>Alertas do Painel</h6>
            <p>O painel principal mostra o card <strong>"Empenhos Críticos"</strong> com a quantidade de empenhos que possuem saldo abaixo de 20%. Na seção "Atenção ao Saldo" é possível ver o detalhe de cada empenho, com barra de progresso e o saldo restante.</p>
        </div>
    </div>
</div>

{{-- ============================================ --}}
{{-- SEÇÃO 6: RELATÓRIOS                          --}}
{{-- ============================================ --}}
<div class="help-section" id="sec-relatorios">
    <div class="help-section-header" onclick="toggleSection(this)">
        <div class="sec-icon" style="background:rgba(139,92,246,0.1);color:#8b5cf6;">
            <i class="bi bi-bar-chart-line"></i>
        </div>
        <div class="sec-title">
            <h5>6. Relatórios</h5>
            <span>Relatórios e análise de dados</span>
        </div>
        <i class="bi bi-chevron-down sec-chevron"></i>
    </div>
    <div class="help-section-body">
        <div class="help-content">
            <p>Acesse <strong>Relatórios</strong> na barra lateral para visualizar dados consolidados do sistema. Os relatórios incluem:</p>
            <ul>
                <li><strong>Faturamento por período</strong> — Total faturado, recebido e pendente por mês</li>
                <li><strong>OS por status</strong> — Quantidade de OS em cada status</li>
                <li><strong>OS por cliente</strong> — Detalhamento de serviços por órgão</li>
                <li><strong>Desempenho por equipe</strong> — Produtividade das equipes de campo</li>
            </ul>
            <div class="help-tip">
                <i class="bi bi-lightbulb"></i>
                <span>Use os filtros de período e cliente para refinar os dados exibidos nos relatórios.</span>
            </div>
        </div>
    </div>
</div>

{{-- ============================================ --}}
{{-- SEÇÃO 7: PAINEL                              --}}
{{-- ============================================ --}}
<div class="help-section" id="sec-painel">
    <div class="help-section-header" onclick="toggleSection(this)">
        <div class="sec-icon" style="background:rgba(99,102,241,0.1);color:var(--accent);">
            <i class="bi bi-grid-1x2"></i>
        </div>
        <div class="sec-title">
            <h5>7. Painel Principal</h5>
            <span>Visão geral e atalhos rápidos</span>
        </div>
        <i class="bi bi-chevron-down sec-chevron"></i>
    </div>
    <div class="help-section-body">
        <div class="help-content">
            <p>O painel principal é sua central de controle. Ele mostra:</p>
            <ul>
                <li><strong>Guia de Configuração</strong> — Progresso dos cadastros iniciais do sistema</li>
                <li><strong>Atalhos Rápidos</strong> — Botões para ações mais comuns (Nova OS, Faturamento, etc)</li>
                <li><strong>Cards KPI</strong> — Faturado no mês, OS pendentes, OS criadas no mês e empenhos críticos</li>
                <li><strong>Oportunidades Logísticas</strong> — Regiões com OS pendentes agrupadas, prontas para planejar uma viagem</li>
                <li><strong>Atenção ao Saldo</strong> — Empenhos com saldo baixo que precisam de atenção</li>
            </ul>

            <h6>Notificações</h6>
            <p>O sino no topo da página mostra alertas automáticos do sistema, como empenhos com saldo baixo, OS vencidas e outros avisos importantes.</p>

            <h6>Busca Global</h6>
            <p>Use a barra de busca no topo para encontrar rapidamente qualquer OS, cliente ou nota fiscal pelo número.</p>
        </div>
    </div>
</div>

{{-- ============================================ --}}
{{-- SEÇÃO 8: DICAS GERAIS                        --}}
{{-- ============================================ --}}
<div class="help-section" id="sec-dicas">
    <div class="help-section-header" onclick="toggleSection(this)">
        <div class="sec-icon" style="background:rgba(245,158,11,0.1);color:#f59e0b;">
            <i class="bi bi-lightbulb"></i>
        </div>
        <div class="sec-title">
            <h5>8. Dicas e Atalhos</h5>
            <span>Dicas para usar o sistema de forma mais eficiente</span>
        </div>
        <i class="bi bi-chevron-down sec-chevron"></i>
    </div>
    <div class="help-section-body">
        <div class="help-content">
            <ul>
                <li><strong>Busca rápida:</strong> Use a barra de busca no topo para encontrar qualquer informação rapidamente</li>
                <li><strong>Navegação pelo menu:</strong> O menu lateral organiza tudo por categoria — Operacional, Financeiro, Serviços, Cadastros e Sistema</li>
                <li><strong>Filtros na listagem:</strong> Todas as listagens possuem filtros por status, período e cliente para facilitar a busca</li>
                <li><strong>Confirmação de ações:</strong> Ações críticas como exclusão sempre pedem confirmação antes de executar</li>
                <li><strong>Responsivo:</strong> O sistema funciona em celulares e tablets — o menu lateral se transforma em menu hambúrguer no mobile</li>
                <li><strong>PDF de viagem:</strong> Gere o PDF da viagem para entregar à equipe antes de sair a campo</li>
                <li><strong>E-mail de cobrança:</strong> No faturamento, é possível gerar o texto do e-mail de cobrança pronto para enviar ao cliente</li>
            </ul>

            <h6>Sair do Sistema</h6>
            <p>Para sair do sistema, você tem duas opções:</p>
            <ul>
                <li>Clique no seu <strong>nome/avatar</strong> no canto superior direito e selecione <strong>"Sair do Sistema"</strong></li>
                <li>Ou clique em <strong>"Sair"</strong> no rodapé do menu lateral</li>
            </ul>
        </div>
    </div>
</div>

<script>
function toggleSection(header) {
    const section = header.closest('.help-section');
    section.classList.toggle('open');
}

function abrirSecao(id) {
    // Fecha todas
    document.querySelectorAll('.help-section').forEach(s => s.classList.remove('open'));
    // Abre a desejada
    const sec = document.getElementById(id);
    if (sec) {
        sec.classList.add('open');
        sec.scrollIntoView({ behavior: 'smooth', block: 'start' });
    }
}
</script>
@endsection
