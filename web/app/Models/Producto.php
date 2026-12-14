<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Producto extends Model
{
    use HasFactory;

    /**
     * La tabla asociada al modelo.
     *
     * @var string
     */
    protected $table = 'productos';

    /**
     * Los atributos que se pueden asignar en masa.
     *
     * @var array
     */
    protected $fillable = [
        'nombre',
        'precio',
        'imagen',
       'categoria_id',
        'modalidad_id',

    ];
    public function tipos()
{
    return $this->hasMany(Tipo::class, 'producto_id');
}
public function modalidad()
{
    return $this->belongsTo(Modalidad::class);
}
public function curso()
{
    return $this->hasOne(Curso::class, 'producto_id');
}
}
