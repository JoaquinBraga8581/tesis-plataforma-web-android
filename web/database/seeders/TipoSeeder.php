<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Producto;
use App\Models\Tipo;
class TipoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Tipo::create([
            'contenido'=>'Potenciá tu imagen personal a través de un asesoramiento integral basado en visagismo, colorimetría, morfología corporal y estilo. ¡Descubrí la mejor versión de vos misma!',
            'tipo'=>'2',
            'producto_id'=>1,
             'orden'=>1


        ]);
            Tipo::create([
            'contenido'=>'  Descubrí cómo potenciar tu imagen personal a través de los 4 pilares fundamentales que transformarán tu estilo.',
            'tipo'=>'2',
            'producto_id'=>1,
             'orden'=> 2


        ]);
               Tipo::create([
            'contenido'=>'Visagismo',
           'contenidoSeccion'=>'Se te asesorará sobre la forma de tu rostro y en función a él veremos correcciones ópticas de make up, cortes, peinados, recogidos, accesorios, complementos y tipos de escotes logrando así verte más estilizada.',
            'tipo'=>'3',
            'producto_id'=>1,
            'orden'=> 3
        ]);

             Tipo::create([
            'contenido'=>'Colorimetría',
           'contenidoSeccion'=>'Mediante un test, veremos cuales son tus colores y en función a ellos
            te recomendaremos colores en prendas, make up, accesorios, complementos, colores de cabello y esmaltes
             de uñas. Combinaciones de colores en prendas y donde aplicar el color en tu silueta, para que luzcas más
              estilizada.',
            'tipo'=>'3',
            'producto_id'=>1,
             'orden'=> 4

        ]);
                 
             Tipo::create([
            'contenido'=>'Cuerpo',
            'contenidoSeccion'=>'Veremos que figura tienes y en función a ella haremos las correcciones ópticas, analizando parte por parte para resaltar algunas zonas de tu cuerpo o disimular otras que no te gustan tanto. Te daremos ejemplos de outfits correspondientes a tu tipo de cuerpo, estilo y actividades que realices diariamente.
',
            'tipo'=>'3',
            'producto_id'=>1,
              'orden'=> 5

        ]);

             Tipo::create([
            'contenido'=>'Estilo',
            'contenidoSeccion'=>' Mediante un cuestionario evaluaremos cuál es tu estilo y en función a él veremos básicos imprescindibles del guardarropa, prendas de temporada, armado de outfits, telas, diseños, texturas y como elevar tu look mediante el color, las prendas estrellas, la suma de accesorios y complementos.',            'tipo'=>'3',
            'tipo'=>'3',
            'producto_id'=>1,
            'orden'=>6
        ]);
        Tipo::create([
            'contenido'=>'Nuestro curso, el más solicitado durante estos 12 años, se destaca por ser efectivo, fácil de realizar y, sobre todo, muy didáctico. A continuación, te contamos en qué consiste.
',            'tipo'=>'2',
            'producto_id'=>2,
            'orden'=>1
        ]);
        Tipo::create([
           'contenido'=>'Se trata de 8 clases diseñadas para ayudarte a crear tu
            propia imagen personal y profesional, desarrollando un criterio estético que 
            podrás aplicar tanto en ti misma como en otros ámbitos: en un local o showroom,
            con empleados o clientas, en una peluquería, en un emprendimiento como maquilladora,
            o incluso para trabajar como profesional de la imagen. ¡Donde tú elijas,
            los conocimientos adquiridos te serán útiles!',
            'tipo'=>'2',
            'producto_id'=>2,
            'orden'=>2
        ]);
        Tipo::create([
            'contenido'=>'Parte 1',
             'tipo'=>'5',
             'producto_id'=>2,
             'orden'=>3
         ]);
         Tipo::create([
            'contenido'=>'Clase 1 y 2:',
            'contenidoSeccion'=>'Colorimetría',
             'tipo'=>'6',
             'producto_id'=>2,
             'orden'=>4
         ]);
         Tipo::create([
            'contenido'=>'Clase 3 y 4:',
            'contenidoSeccion'=>'Visagismo',
             'tipo'=>'6',
             'producto_id'=>2,
             'orden'=>5
         ]);
         Tipo::create([
            'contenido'=>'Parte 2',
             'tipo'=>'5',
             'producto_id'=>2,
             'orden'=>6
         ]);
         Tipo::create([
            'contenido'=>'Clase 3 y 4:',
            'contenidoSeccion'=>'Siluetas Corporales.',
             'tipo'=>'6',
             'producto_id'=>2,
             'orden'=>7
         ]);
         Tipo::create([
            'contenido'=>'Clase 5 y 6:',
            'contenidoSeccion'=>'Estilos y Práctica.',
             'tipo'=>'6',
             'producto_id'=>2,
             'orden'=>8
         ]);
         Tipo::create([
            'contenido'=>'Envío del material en formato pdf, certificado de participación al curso,
             envío de clases grabadas en el caso de no poder asistir al mismo.',
             'tipo'=>'7',
             'producto_id'=>2,
             'orden'=>9
         ]);
           
        
    }
}
