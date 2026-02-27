<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('ordem_servicos', function (Blueprint $table) {
            // Status de faturamento
            $table->enum('status_faturamento', ['a_faturar', 'nf_emitida', 'nf_enviada', 'em_cobranca', 'pago'])
                  ->default('a_faturar')
                  ->after('status');

            // Dados da Nota Fiscal
            $table->string('numero_nf', 50)->nullable()->after('status_faturamento');
            $table->date('data_emissao_nf')->nullable()->after('numero_nf');
            $table->date('data_envio_nf')->nullable()->after('data_emissao_nf');
            $table->date('data_vencimento_nf')->nullable()->after('data_envio_nf');

            // Dados do Pagamento
            $table->date('data_pagamento')->nullable()->after('data_vencimento_nf');
            $table->decimal('valor_pago', 10, 2)->nullable()->after('data_pagamento');

            // Observações de faturamento
            $table->text('obs_faturamento')->nullable()->after('valor_pago');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('ordem_servicos', function (Blueprint $table) {
            $table->dropColumn([
                'status_faturamento',
                'numero_nf',
                'data_emissao_nf',
                'data_envio_nf',
                'data_vencimento_nf',
                'data_pagamento',
                'valor_pago',
                'obs_faturamento'
            ]);
        });
    }
};
