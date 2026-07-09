<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Brinquedo extends Model
{
    protected $table = 'tbBrinquedo';
    protected $primaryKey = 'id_brinquedo';

    protected $fillable = [
        'nome_brinquedo', 'imagem_brinquedo', 'sessao_brinquedo', 'capacidade_brinquedo', 'ativa_brinquedo', 'tbIngresso_id_ingresso'
    ];

    public function ingresso()
    {
        return $this->belongsTo(Ingresso::class, 'tbIngresso_id_ingresso', 'id_ingresso');
    }
}
