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
    Schema::create('ordem_servicos', function (Blueprint $table) {
        $table->id();
        $table->foreignId('empenho_id')->constrained('empenhos');

        $table->string('descricao_servico'); // "Instalação Ar 12000 BTUs"
        $table->decimal('valor', 10, 2); // R$ 250,00
        $table->string('link_relatorio_auvo')->nullable(); // Link do PDF
        $table->enum('status', ['pendente', 'concluido', 'faturado'])->default('pendente');
        $table->date('data_execucao');
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ordem_servicos');
    }
};
