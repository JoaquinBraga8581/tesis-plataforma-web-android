<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Producto;

class ProductoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Producto::create([
            'nombre' => 'Asesoramiento de Imagen Personal',
            'precio' => 1,
            'imagen' => 'https://res.cloudinary.com/perfectaimagen/image/upload/v1749648102/servicio-vogue-background_h4yxb1.jpg',
            'modalidad_id' => '3',
            'categoria_id' => '3',
            'stock' => '10',

        ]);

        Producto::create([
            'nombre' => 'Curso intensivo de imagen',
            'precio' => 1,
            'imagen' => 'https://res.cloudinary.com/perfectaimagen/image/upload/v1751261771/reloj_k6i8q1.jpg',
            'modalidad_id' => '3',
          'categoria_id' => '2',

            'stock' => '10',

        ]);
       Producto::create([
            'nombre' => 'Curso de colorimetria',
            'precio' => 1,
            'imagen' => 'https://res.cloudinary.com/perfectaimagen/image/upload/v1751262136/Colorimetria-Img01-270324_zjuppk.jpg',
            'modalidad_id' => '3',
                                    'categoria_id' => '2',

            'stock' => '10',

        ]);

        Producto::create([
            'nombre' => 'Curso de Asesora de Imagen',
            'precio' => 1,
            'imagen' => 'https://res.cloudinary.com/perfectaimagen/image/upload/v1749648098/curso-asesora-background_zdip5r.jpg',
             'categoria_id' => '2',
            'modalidad_id' => '3',
            'stock' => '10',

        ]);
    }
}
