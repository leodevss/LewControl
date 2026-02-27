<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\RotaController;
use App\Http\Controllers\ClienteController;
use App\Http\Controllers\EmpenhoController;
use App\Http\Controllers\OrdemServicoController;
use App\Http\Controllers\ViagemController;
use App\Http\Controllers\EquipeController;
use App\Http\Controllers\ConfiguracaoController;
use App\Http\Controllers\MaterialController;
use App\Http\Controllers\TipoServicoController;
use App\Http\Controllers\FaturamentoController;
use App\Http\Controllers\RelatorioController;
use App\Http\Controllers\NotificacaoController;

/*
|--------------------------------------------------------------------------
| Web Routes (LewControl)
|--------------------------------------------------------------------------
*/

// LOGIN (público)
Route::get('/login', [LoginController::class, 'showLogin'])->name('login');
Route::post('/login', [LoginController::class, 'login'])->name('login.post');
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

// === TODAS AS ROTAS ABAIXO EXIGEM LOGIN ===
Route::middleware('auth')->group(function () {

    // 1. DASHBOARD
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    // 2. ORDENS DE SERVIÇO
    Route::prefix('ordens-servico')->name('os.')->group(function () {
        Route::get('/', [OrdemServicoController::class, 'index'])->name('index');
        Route::get('/nova', [OrdemServicoController::class, 'create'])->name('create');
        Route::post('/salvar', [OrdemServicoController::class, 'store'])->name('store');
        Route::get('/{ordemServico}/editar', [OrdemServicoController::class, 'edit'])->name('edit');
        Route::put('/{ordemServico}', [OrdemServicoController::class, 'update'])->name('update');
        Route::delete('/{ordemServico}', [OrdemServicoController::class, 'destroy'])->name('destroy');
        Route::patch('/{ordemServico}/status', [OrdemServicoController::class, 'atualizarStatus'])->name('status');
        Route::get('/export-auvo', [OrdemServicoController::class, 'exportAuvo'])->name('export_auvo');
    });

    // 3. VIAGENS & LOGÍSTICA
    Route::prefix('viagens')->name('viagens.')->group(function () {
        Route::get('/', [ViagemController::class, 'index'])->name('index');
        Route::get('/criar', [ViagemController::class, 'create'])->name('create');
        Route::post('/', [ViagemController::class, 'store'])->name('store');
        Route::get('/{viagem}/planejar', [ViagemController::class, 'planejar'])->name('planejar');
        Route::post('/{viagem}/planejar', [ViagemController::class, 'updatePlanejamento'])->name('updatePlanejamento');
        Route::get('/{viagem}/pdf', [ViagemController::class, 'gerarPDF'])->name('pdf');
    });

    // 4. EQUIPES
    Route::prefix('equipes')->name('equipes.')->group(function () {
        Route::get('/', [EquipeController::class, 'index'])->name('index');
        Route::get('/nova', [EquipeController::class, 'create'])->name('create');
        Route::post('/', [EquipeController::class, 'store'])->name('store');
        Route::get('/{equipe}/editar', [EquipeController::class, 'edit'])->name('edit');
        Route::put('/{equipe}', [EquipeController::class, 'update'])->name('update');
        Route::delete('/{equipe}', [EquipeController::class, 'destroy'])->name('destroy');
    });

    // 5. MATERIAIS & TIPOS DE SERVIÇO
    Route::prefix('materiais')->name('materiais.')->group(function () {
        Route::get('/', [MaterialController::class, 'index'])->name('index');
        Route::post('/', [MaterialController::class, 'store'])->name('store');
        Route::put('/{material}', [MaterialController::class, 'update'])->name('update');
        Route::delete('/{material}', [MaterialController::class, 'destroy'])->name('destroy');
    });

    Route::prefix('tipos-servico')->name('tipo-servicos.')->group(function () {
        Route::get('/', [TipoServicoController::class, 'index'])->name('index');
        Route::get('/novo', [TipoServicoController::class, 'create'])->name('create');
        Route::post('/', [TipoServicoController::class, 'store'])->name('store');
        Route::get('/{tipoServico}/editar', [TipoServicoController::class, 'edit'])->name('edit');
        Route::put('/{tipoServico}', [TipoServicoController::class, 'update'])->name('update');
        Route::delete('/{tipoServico}', [TipoServicoController::class, 'destroy'])->name('destroy');
    });

    // 6. FATURAMENTO & COBRANÇA
    Route::prefix('faturamento')->name('faturamento.')->group(function () {
        Route::get('/', [FaturamentoController::class, 'index'])->name('index');
        Route::post('/emitir-nota/{ordemServico}', [FaturamentoController::class, 'emitirNota'])->name('emitir_nota');
        Route::post('/enviar-nota/{ordemServico}', [FaturamentoController::class, 'enviarNota'])->name('enviar_nota');
        Route::post('/registrar-cobranca/{ordemServico}', [FaturamentoController::class, 'registrarCobranca'])->name('registrar_cobranca');
        Route::post('/registrar-pagamento/{ordemServico}', [FaturamentoController::class, 'registrarPagamento'])->name('registrar_pagamento');
        Route::get('/historico/{ordemServico}', [FaturamentoController::class, 'historicoCobrancas'])->name('historico');
        Route::get('/gerar-email/{ordemServico}', [FaturamentoController::class, 'gerarEmailCobranca'])->name('gerar_email');
    });

    // 7. CONFIGURAÇÕES
    Route::get('/configuracoes', [ConfiguracaoController::class, 'index'])->name('configuracoes.index');
    Route::post('/configuracoes', [ConfiguracaoController::class, 'update'])->name('configuracoes.update');

    // 8. CADASTROS
    Route::prefix('rotas')->name('rotas.')->group(function () {
        Route::get('/', [RotaController::class, 'index'])->name('index');
        Route::get('/nova', [RotaController::class, 'create'])->name('create');
        Route::post('/', [RotaController::class, 'store'])->name('store');
        Route::get('/{rota}/editar', [RotaController::class, 'edit'])->name('edit');
        Route::put('/{rota}', [RotaController::class, 'update'])->name('update');
        Route::delete('/{rota}', [RotaController::class, 'destroy'])->name('destroy');
    });

    Route::prefix('clientes')->name('clientes.')->group(function () {
        Route::get('/', [ClienteController::class, 'index'])->name('index');
        Route::get('/novo', [ClienteController::class, 'create'])->name('create');
        Route::post('/', [ClienteController::class, 'store'])->name('store');
        Route::get('/{cliente}/editar', [ClienteController::class, 'edit'])->name('edit');
        Route::put('/{cliente}', [ClienteController::class, 'update'])->name('update');
        Route::delete('/{cliente}', [ClienteController::class, 'destroy'])->name('destroy');
    });

    Route::prefix('empenhos')->name('empenhos.')->group(function () {
        Route::get('/', [EmpenhoController::class, 'index'])->name('index');
        Route::get('/novo', [EmpenhoController::class, 'create'])->name('create');
        Route::post('/', [EmpenhoController::class, 'store'])->name('store');
        Route::get('/{empenho}/editar', [EmpenhoController::class, 'edit'])->name('edit');
        Route::put('/{empenho}', [EmpenhoController::class, 'update'])->name('update');
        Route::delete('/{empenho}', [EmpenhoController::class, 'destroy'])->name('destroy');
    });

    // 9. RELATÓRIOS
    Route::get('/relatorios', [RelatorioController::class, 'index'])->name('relatorios.index');

    // 10. AJUDA
    Route::get('/ajuda', function () { return view('ajuda'); })->name('ajuda');

    // 11. NOTIFICAÇÕES (API)
    Route::get('/api/notificacoes', [NotificacaoController::class, 'listar'])->name('notificacoes.listar');

    // 11. API / AJAX
    Route::prefix('api')->name('api.')->group(function () {
        Route::get('/clientes/{cliente_id}/empenhos', [OrdemServicoController::class, 'empenhosPorCliente'])->name('empenhos_cliente');
        Route::get('/verificar-rota/{cliente_id}', [OrdemServicoController::class, 'verificarRota'])->name('verificar_rota');
        Route::get('/tipo-servico/{tipoServico}', [TipoServicoController::class, 'apiShow'])->name('tipo_servico');
        Route::get('/busca', [OrdemServicoController::class, 'buscaGlobal'])->name('busca_global');
    });
});
