<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Rota extends Model
{
    use HasFactory;

    protected $fillable = ['nome', 'descricao'];

    // Uma rota tem vários clientes
    public function clientes()
    {
        return $this->hasMany(Cliente::class);
    }
}
