<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Empenho extends Model
{
    use HasFactory;

    protected $fillable = ['cliente_id', 'numero_empenho', 'valor_total', 'saldo_atual', 'data_validade', 'ativo'];

    // Empenho pertence a um Cliente
    public function cliente()
    {
        return $this->belongsTo(Cliente::class);
    }

    // Empenho tem várias Ordens de Serviço
    public function ordensServico()
    {
        return $this->hasMany(OrdemServico::class);
    }
}
