<?php
namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Usuario extends Authenticatable
{
    use Notifiable;

    protected $table = 'tbUsuario';
    protected $primaryKey = 'id_usuario';
    
    public $timestamps = true;

    protected $fillable = [
        'nome', 'data_nasc', 'rg', 'cpf', 'telefone', 'email', 'senha', 'ativa', 'tipo'
    ];

    protected $hidden = [
        'senha',
    ];

    public function getAuthPassword()
    {
        return $this->senha;
    }

    public function isAdm()
    {
        return $this->tipo === 'adm';
    }

    public function isGerente()
    {
        return $this->tipo === 'gerente';
    }

    public function isCliente()
    {
        return $this->tipo === 'cliente';
    }

    public function hasGerencia()
    {
        return in_array($this->tipo, ['adm', 'gerente']);
    }
}
