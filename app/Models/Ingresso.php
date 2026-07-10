<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Ingresso extends Model
{
    protected $table = 'tbIngresso';
    protected $primaryKey = 'id_ingresso';

    protected $fillable = [
        'tipo_ingresso', 'valor_ingresso', 'ativa_ingresso', 'requer_documento'
    ];

    public function brinquedos()
    {
        return $this->hasMany(Brinquedo::class, 'tbIngresso_id_ingresso', 'id_ingresso');
    }

    public function pacotes()
    {
        return $this->hasMany(Pacote::class, 'tbIngresso_id_ingresso', 'id_ingresso');
    }
    
    public function vendas()
    {
        return $this->belongsToMany(Venda::class, 'tbVendaIngresso', 'tbIngresso_id_ingresso', 'tbVenda_id_venda')->withPivot('quantidade_ing')->withTimestamps();
    }
}
