<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Equipe extends Model
{
    protected $fillable = ['nome', 'ativa'];

    public function membros()
    {
        return $this->hasMany(Membro::class);
    }

    public function viagens()
    {
        return $this->hasMany(Viagem::class);
    }

    public function lider()
    {
        return $this->hasOne(Membro::class)->where('cargo', 'lider');
    }
}
