<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Noticia extends Model
{
    use HasFactory;

    /**
     * La tabla asociada al modelo.
     *
     * @var string
     */
    protected $table = 'noticias';

    /**
     * Los atributos que se pueden asignar en masa.
     *
     * @var array
     */
    protected $fillable = [
        'titulo',
        'categoria',
        'imagen',
        'descripcion',
        'url',
    ];
 
public function categoriaRelacion() {
    return $this->belongsTo(Categoria::class, 'categoria');
}
}
