<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('viagens', function (Blueprint $table) {
            $table->foreignId('equipe_id')->nullable()->constrained('equipes')->onDelete('set null')->after('rota_id');
            $table->foreignId('equipe2_id')->nullable()->constrained('equipes')->onDelete('set null')->after('equipe_id');
        });
    }

    public function down(): void
    {
        Schema::table('viagens', function (Blueprint $table) {
            $table->dropForeign(['equipe_id']);
            $table->dropForeign(['equipe2_id']);
            $table->dropColumn(['equipe_id', 'equipe2_id']);
        });
    }
};
