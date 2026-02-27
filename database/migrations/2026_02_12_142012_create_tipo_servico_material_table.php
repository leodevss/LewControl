<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Pivot: quais materiais cada tipo de serviço precisa
        Schema::create('tipo_servico_material', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tipo_servico_id')->constrained('tipo_servicos')->cascadeOnDelete();
            $table->foreignId('material_id')->constrained('materiais')->cascadeOnDelete();
            $table->decimal('quantidade', 8, 2)->default(1);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tipo_servico_material');
    }
};
