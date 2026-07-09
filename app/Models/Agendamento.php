<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Agendamento extends Model
{
    protected $table = 'tbAgendamento';
    protected $primaryKey = 'id_agendamento';
    
    protected $fillable = [
        'tbVenda_id_venda', 'tbBrinquedo_id_brinquedo', 'data_agendada', 'horario_agendado', 'quantidade'
    ];

    public function venda()
    {
        return $this->belongsTo(Venda::class, 'tbVenda_id_venda', 'id_venda');
    }

    public function brinquedo()
    {
        return $this->belongsTo(Brinquedo::class, 'tbBrinquedo_id_brinquedo', 'id_brinquedo');
    }
}
