<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Cobranca extends Model
{
    use HasFactory;

    protected $fillable = [
        'ordem_servico_id',
        'data_cobranca',
        'responsavel_cobranca',
        'contato_cliente',
        'observacao',
        'proxima_cobranca'
    ];

    protected $casts = [
        'data_cobranca' => 'datetime',
        'proxima_cobranca' => 'date'
    ];

    // Cobrança pertence a uma Ordem de Serviço
    public function ordemServico()
    {
        return $this->belongsTo(OrdemServico::class);
    }
}
