<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Noticia;

class NoticiaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Noticia::create([
            'titulo' => 'Hay un nuevo asesoramiento',
            'categoria' => '1',
            'imagen' => 'https://res.cloudinary.com/dnqsvc1nz/image/upload/v1752024483/noticias/pw9cddkxemmbll9pr2wd.jpg',
            'url' => '/producto/1', // Esta está bien
            'descripcion' => 'Hemos publicado un nuevo asesoramiento, no te lo pierdas!',
        ]);

        Noticia::create([
            'titulo' => 'Hay una Nueva Clase',
            'categoria' => '1',
            'imagen' => 'https://res.cloudinary.com/dnqsvc1nz/image/upload/v1752010107/productos/n29tw7jih3m0yevwkdeq.jpg',
            'url' => '/campus', // Esta está bien
            'descripcion' => 'Hemos publicado una nueva Clase, no te la pierdas!',
        ]);

        Noticia::create([
            'titulo' => 'Nueva publicación en instagram',
            'categoria' => '1',
            'imagen' => 'https://res.cloudinary.com/dnqsvc1nz/image/upload/v1752100056/bb64980b-af1e-4d1e-996a-1b6521185fd2.png',
            'url' => 'https://www.instagram.com/perfectaimagen_/reel/DL2pGnEs9Ai/?hl=es', // CORREGIR: quitar {{ url() }}
            'descripcion' => 'Hemos publicado una nueva publicación en instagram, no te la pierdas!',
        ]);

        Noticia::create([
            'titulo' => 'Nueva publicación en instagram',
            'categoria' => '1',
            'imagen' => 'https://res.cloudinary.com/dnqsvc1nz/image/upload/v1752100120/92708f6a-72ba-4f50-a892-bd610dc4e628.png',
            'url' => 'https://www.instagram.com/perfectaimagen_/reel/DLvtbm7sMFO/?hl=es', // CORREGIR: quitar {{ url() }}
            'descripcion' => 'Hemos publicado una nueva publicación en instagram, no te la pierdas',
        ]);
    }
}