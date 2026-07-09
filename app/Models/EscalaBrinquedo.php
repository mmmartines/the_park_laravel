<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EscalaBrinquedo extends Model
{
    protected $table = 'tbEscalaBrinquedo';
    protected $primaryKey = 'id_escala';
    
    protected $fillable = [
        'tbBrinquedo_id_brinquedo', 'dia_semana', 'horario_inicio', 'horario_fim'
    ];

    public function brinquedo()
    {
        return $this->belongsTo(Brinquedo::class, 'tbBrinquedo_id_brinquedo', 'id_brinquedo');
    }
}
