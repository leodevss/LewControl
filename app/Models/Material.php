<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Material extends Model
{
    protected $table = 'materiais';

    protected $fillable = ['nome', 'categoria', 'unidade'];

    public function tipoServicos()
    {
        return $this->belongsToMany(TipoServico::class, 'tipo_servico_material')
                    ->withPivot('quantidade');
    }
}
