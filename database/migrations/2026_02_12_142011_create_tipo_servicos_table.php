<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tipo_servicos', function (Blueprint $table) {
            $table->id();
            $table->string('nome'); // Ex: Manutenção Preventiva, Instalação Split
            $table->text('descricao_padrao')->nullable(); // Texto pré-preenchido na OS
            $table->enum('complexidade_padrao', ['simples', 'medio', 'complexo'])->default('simples');
            $table->boolean('ativo')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tipo_servicos');
    }
};
