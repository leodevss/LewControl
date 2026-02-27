<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TipoServico extends Model
{
    protected $fillable = ['nome', 'descricao_padrao', 'complexidade_padrao', 'ativo'];

    protected $casts = [
        'ativo' => 'boolean',
    ];

    public function materiais()
    {
        return $this->belongsToMany(Material::class, 'tipo_servico_material')
                    ->withPivot('quantidade');
    }

    public function ordensServico()
    {
        return $this->hasMany(OrdemServico::class);
    }
}
