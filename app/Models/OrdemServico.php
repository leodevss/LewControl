<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OrdemServico extends Model
{
    use HasFactory;

    protected $fillable = [
        'empenho_id',
        'viagem_id',
        'equipe_id',
        'tipo_servico_id',
        'descricao_servico',
        'valor',
        'link_relatorio_auvo',
        'status',
        'prioridade',
        'complexidade',
        'data_execucao',
        // Campos de faturamento
        'status_faturamento',
        'numero_nf',
        'arquivo_nf',
        'data_emissao_nf',
        'data_envio_nf',
        'data_vencimento_nf',
        'data_pagamento',
        'valor_pago',
        'obs_faturamento'
    ];

    protected $casts = [
        'data_execucao' => 'date',
        'data_emissao_nf' => 'date',
        'data_envio_nf' => 'date',
        'data_vencimento_nf' => 'date',
        'data_pagamento' => 'date',
        'valor' => 'decimal:2',
        'valor_pago' => 'decimal:2'
    ];

    public function empenho()
    {
        return $this->belongsTo(Empenho::class);
    }

    public function viagem()
    {
        return $this->belongsTo(Viagem::class);
    }

    public function equipe()
    {
        return $this->belongsTo(Equipe::class);
    }

    public function tipoServico()
    {
        return $this->belongsTo(TipoServico::class);
    }

    // Ordem de Serviço tem várias Cobranças
    public function cobrancas()
    {
        return $this->hasMany(Cobranca::class);
    }

    public function tempoEstimado()
    {
        $chave = 'tempo_' . ($this->complexidade ?? 'simples');
        return (int) Configuracao::get($chave, 60);
    }
}
