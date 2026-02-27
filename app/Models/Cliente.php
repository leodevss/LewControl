<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Cliente extends Model
{
    use HasFactory;

    protected $fillable = ['rota_id', 'nome_orgao', 'cnpj', 'email_nf', 'email', 'cidade', 'endereco', 'responsavel', 'telefone'];

    // Cliente pertence a uma Rota
    public function rota()
    {
        return $this->belongsTo(Rota::class);
    }

    // Cliente tem vários empenhos
    public function empenhos()
    {
        return $this->hasMany(Empenho::class);
    }
}
