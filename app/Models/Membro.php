<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Membro extends Model
{
    protected $fillable = ['equipe_id', 'nome', 'telefone', 'cargo'];

    public function equipe()
    {
        return $this->belongsTo(Equipe::class);
    }
}
