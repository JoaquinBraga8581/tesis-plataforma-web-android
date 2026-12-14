<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Clase extends Model
{
    use HasFactory;

    protected $table = 'clase';

    protected $fillable = [
        'nombre',
        'nro',
        'descripcion',
        'idCurso',
        'fechaClase',
        'horaClase',
        'estado',
                'pdf_url',
                'zoom_url',
        'grabacion',

    ];

    // Relación con Curso
    public function curso()
    {
        return $this->belongsTo(Curso::class, 'idCurso');
    }}
