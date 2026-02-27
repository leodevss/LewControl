<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('configuracoes', function (Blueprint $table) {
            $table->id();
            $table->string('chave')->unique();
            $table->string('valor');
            $table->timestamps();
        });

        // Inserir configurações padrão de tempo por complexidade (em minutos)
        DB::table('configuracoes')->insert([
            ['chave' => 'tempo_simples', 'valor' => '60', 'created_at' => now(), 'updated_at' => now()],
            ['chave' => 'tempo_medio', 'valor' => '120', 'created_at' => now(), 'updated_at' => now()],
            ['chave' => 'tempo_complexo', 'valor' => '240', 'created_at' => now(), 'updated_at' => now()],
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('configuracoes');
    }
};
