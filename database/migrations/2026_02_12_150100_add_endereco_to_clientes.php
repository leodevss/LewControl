<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('clientes', function (Blueprint $table) {
            $table->string('endereco')->nullable()->after('cidade');
            $table->string('responsavel')->nullable()->after('endereco');
            $table->string('telefone')->nullable()->after('responsavel');
        });
    }

    public function down(): void
    {
        Schema::table('clientes', function (Blueprint $table) {
            $table->dropColumn(['endereco', 'responsavel', 'telefone']);
        });
    }
};
