<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Venda extends Model
{
    protected $table = 'tbVenda';
    protected $primaryKey = 'id_venda';

    protected $fillable = [
        'data_venda', 
        'valor_venda', 
        'tbUsuario_id_usuario',
        'status_venda'
    ];

    public function usuario()
    {
        return $this->belongsTo(Usuario::class, 'tbUsuario_id_usuario', 'id_usuario');
    }

    public function ingressos()
    {
        return $this->belongsToMany(Ingresso::class, 'tbVendaIngresso', 'tbVenda_id_venda', 'tbIngresso_id_ingresso')->withPivot('quantidade_ing')->withTimestamps();
    }

    public function pacotes()
    {
        return $this->belongsToMany(Pacote::class, 'tbVendaPacote', 'tbVenda_id_venda', 'tbPacote_id_pacote')->withPivot('quantidade_pac')->withTimestamps();
    }
}
