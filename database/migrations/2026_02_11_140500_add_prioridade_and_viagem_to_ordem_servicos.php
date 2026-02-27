<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('ordem_servicos', function (Blueprint $table) {
            // Prioridade: Alta, Normal, Baixa
            $table->enum('prioridade', ['alta', 'normal', 'baixa'])->default('normal')->after('status');

            // Vínculo com a Viagem (pode ser nulo se a OS ainda não foi planejada)
            $table->foreignId('viagem_id')->nullable()->constrained('viagens')->onDelete('set null')->after('empenho_id');
        });
    }

    public function down(): void
    {
        Schema::table('ordem_servicos', function (Blueprint $table) {
            $table->dropForeign(['viagem_id']);
            $table->dropColumn('viagem_id');
            $table->dropColumn('prioridade');
        });
    }
};
