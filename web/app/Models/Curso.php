<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Curso extends Model
{
    use HasFactory;

    /**
     * La tabla asociada al modelo.
     *
     * @var string
     */
    protected $table = 'cursos';

    /**
     * Los atributos que se pueden asignar en masa.
     *
     * @var array
     */
    protected $fillable = [
        'nombre',
        'imagen',
        'descripcion',
        'fechaInicio',
        'fechaFin',
        'horaCurso',
        'estado',
        'productoAsociado'
    ];

    /**
     * Atributos que deben ser agregados al array/JSON del modelo
     *
     * @var array
     */
    protected $appends = ['nombre_producto', 'imagen_producto'];

    /**
     * Relaciones
     */
    public function clases()
    {
        return $this->hasMany(\App\Models\Clase::class, 'idCurso');
    }

    public function users()
    {
        return $this->belongsToMany(
            User::class,
            'curso_alumno',
            'idCurso',
            'idAlumno'
        );
    }

    public function producto()
    {
        return $this->belongsTo(Producto::class, 'productoAsociado', 'id');
    }

    /**
     * Accessor para obtener el nombre del producto asociado
     */
    public function getNombreProductoAttribute()
    {
        return $this->producto?->nombre ?? $this->nombre;
    }

    /**
     * Accessor para obtener la imagen del producto asociado
     */
    public function getImagenProductoAttribute()
    {
        return $this->producto?->imagen ?? $this->imagen;
    }
}