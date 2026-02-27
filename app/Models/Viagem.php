<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Viagem extends Model
{
    use HasFactory;

    protected $table = 'viagens';

    protected $fillable = ['rota_id', 'equipe_id', 'equipe2_id', 'data_viagem', 'horario_saida', 'status', 'observacoes', 'materiais'];

    public function rota()
    {
        return $this->belongsTo(Rota::class);
    }

    public function ordensServico()
    {
        return $this->hasMany(OrdemServico::class);
    }

    public function equipe()
    {
        return $this->belongsTo(Equipe::class, 'equipe_id');
    }

    public function equipe2()
    {
        return $this->belongsTo(Equipe::class, 'equipe2_id');
    }

    public function tempoTotalEstimado()
    {
        return $this->ordensServico->sum(fn($os) => $os->tempoEstimado());
    }
}
