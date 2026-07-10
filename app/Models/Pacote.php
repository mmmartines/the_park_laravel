<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pacote extends Model
{
    protected $table = 'tbPacote';
    protected $primaryKey = 'id_pacote';

    protected $fillable = [
        'nome_pacote', 'quantidade_ingresso', 'valor_pacote', 'ativa_pacote', 'dias_semana'
    ];

    protected $casts = [
        'dias_semana' => 'array'
    ];

    public function brinquedos()
    {
        return $this->belongsToMany(Brinquedo::class, 'tbPacoteBrinquedo', 'tbPacote_id_pacote', 'tbBrinquedo_id_brinquedo');
    }

    public function vendas()
    {
        return $this->belongsToMany(Venda::class, 'tbVendaPacote', 'tbPacote_id_pacote', 'tbVenda_id_venda')->withPivot('quantidade_pac')->withTimestamps();
    }
}
