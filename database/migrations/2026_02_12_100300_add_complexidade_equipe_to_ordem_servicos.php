<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('ordem_servicos', function (Blueprint $table) {
            $table->enum('complexidade', ['simples', 'medio', 'complexo'])->default('simples')->after('prioridade');
            $table->foreignId('equipe_id')->nullable()->constrained('equipes')->onDelete('set null')->after('viagem_id');
        });
    }

    public function down(): void
    {
        Schema::table('ordem_servicos', function (Blueprint $table) {
            $table->dropForeign(['equipe_id']);
            $table->dropColumn(['complexidade', 'equipe_id']);
        });
    }
};
