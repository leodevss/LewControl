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
    Schema::create('empenhos', function (Blueprint $table) {
        $table->id();
        $table->foreignId('cliente_id')->constrained('clientes')->onDelete('cascade');

        $table->string('numero_empenho'); // O número do papel
        $table->decimal('valor_total', 10, 2); // R$ 10.000,00
        $table->decimal('saldo_atual', 10, 2); // R$ 8.000,00 (Esse é o campo MÁGICO)
        $table->date('data_validade');
        $table->boolean('ativo')->default(true);
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('empenhos');
    }
};
