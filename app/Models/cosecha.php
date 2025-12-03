<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\User;

class Cosecha extends Model
{
    use HasFactory;

    protected $table = 'cosechas';        // nombre de la tabla
    protected $primaryKey = 'id_cosecha'; // clave primaria personalizada

    protected $fillable = [
        'nombre_cosecha',
        'fecha_inicio',
        'fecha_fin',
        'trabajador_id',
    ];

    // Relación con el usuario (trabajador)
    public function trabajador()
    {
        return $this->belongsTo(User::class, 'trabajador_id');
    }
}
