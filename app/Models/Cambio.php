<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cambio extends Model
{
    protected $table = 'tbCambio';
    protected $primaryKey = 'data_cambio';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'data_cambio', 'valor_dolar', 'valor_peso', 'valor_euro'
    ];
}
