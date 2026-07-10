<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UsuarioSaldoPacote extends Model
{
    protected $table = 'tbUsuarioSaldoPacote';
    protected $primaryKey = 'id_saldo';

    protected $fillable = [
        'tbUsuario_id_usuario',
        'tbPacote_id_pacote',
        'quantidade_restante'
    ];

    public function usuario()
    {
        return $this->belongsTo(Usuario::class, 'tbUsuario_id_usuario', 'id_usuario');
    }

    public function pacote()
    {
        return $this->belongsTo(Pacote::class, 'tbPacote_id_pacote', 'id_pacote');
    }
}
