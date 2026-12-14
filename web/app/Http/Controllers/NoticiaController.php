<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Noticia; // Importación correcta del modelo

class NoticiaController extends Controller
{
    public function noticia()
    {
        $noticias = Noticia::all(); // Usamos el alias importado, no el path completo
        return view('noticia', compact('noticias'));
    }
}
