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
        Schema::create('cobrancas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('ordem_servico_id')->constrained()->onDelete('cascade');

            // Dados da cobrança
            $table->dateTime('data_cobranca');
            $table->string('responsavel_cobranca')->nullable(); // Quem da empresa cobrou
            $table->string('contato_cliente')->nullable(); // Quem atendeu na prefeitura
            $table->text('observacao')->nullable(); // O que foi dito, promessas, etc
            $table->date('proxima_cobranca')->nullable(); // Quando cobrar novamente

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cobrancas');
    }
};
