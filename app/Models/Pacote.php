<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pacote extends Model
{
    protected $table = 'tbPacote';
    protected $primaryKey = 'id_pacote';

    protected $fillable = [
        'nome_pacote', 'quantidade_ingresso', 'valor_pacote', 'ativa_pacote', 'tbIngresso_id_ingresso'
    ];

    public function ingresso()
    {
        return $this->belongsTo(Ingresso::class, 'tbIngresso_id_ingresso', 'id_ingresso');
    }

    public function vendas()
    {
        return $this->belongsToMany(Venda::class, 'tbVendaPacote', 'tbPacote_id_pacote', 'tbVenda_id_venda')->withPivot('quantidade_pac')->withTimestamps();
    }
}
