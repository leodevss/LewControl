<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('ordem_servicos', function (Blueprint $table) {
            $table->foreignId('tipo_servico_id')->nullable()->after('empenho_id')
                  ->constrained('tipo_servicos')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('ordem_servicos', function (Blueprint $table) {
            $table->dropForeign(['tipo_servico_id']);
            $table->dropColumn('tipo_servico_id');
        });
    }
};
