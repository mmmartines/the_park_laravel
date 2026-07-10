<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Brinquedo extends Model
{
    protected $table = 'tbBrinquedo';
    protected $primaryKey = 'id_brinquedo';

    protected $fillable = [
        'nome_brinquedo', 'imagem_brinquedo', 'sessao_brinquedo', 'capacidade_brinquedo', 'ativa_brinquedo'
    ];

    public function pacotes()
    {
        return $this->belongsToMany(Pacote::class, 'tbPacoteBrinquedo', 'tbBrinquedo_id_brinquedo', 'tbPacote_id_pacote');
    }
}
