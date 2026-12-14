<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Outfit;

class OutfitSeeder extends Seeder
{
    public function run(): void
    {
        $outfits = [
            // Para clima "mild" (templado)
            [
                'name' => 'Blazer con Jeans',
                'description' => 'Blazer casual con jeans para clima templado',
                'image_url' => 'https://res.cloudinary.com/dnqsvc1nz/image/upload/v1752341720/b1c99c03-3f31-4e36-9c8c-81461d3041bc.png',
                'category' => 'Conjunto',
                'season' => 'Primavera',
                'weather_condition' => 'Templado',
                'weather_type' => 'mild',
                'color_palette' => 'Blanco y azul',
                'price' => 140.00
            ],
            [
                'name' => 'Vestido Midi Primavera',
                'description' => 'Vestido midi ligero para días templados',
                'image_url' => 'https://res.cloudinary.com/dnqsvc1nz/image/upload/v1752341821/4dfb6b23-92e8-4932-ace9-dd5a1031aca4.png',
                'category' => 'Vestido',
                'season' => 'Primavera',
                'weather_condition' => 'Templado',
                'weather_type' => 'mild',
                'color_palette' => 'Rosa pastel',
                'price' => 95.00
            ],
            [
                'name' => 'Vestido Azul Profesional',
                'description' => 'Vestido azul marino para entornos profesionales',
                'image_url' => 'https://res.cloudinary.com/dnqsvc1nz/image/upload/v1752341596/add0cb60-56ca-40c5-bf90-fdfef63972c0.png',
                'category' => 'Vestido',
                'season' => 'Otoño',
                'weather_condition' => 'Templado',
                'weather_type' => 'mild',
                'color_palette' => 'Azul marino',
                'price' => 130.00
            ],
            // Para clima "sunny" (soleado)
            [
                'name' => 'Vestido Floral de Verano',
                'description' => 'Vestido ligero con estampado floral, perfecto para días soleados',
                'image_url' => 'https://images.unsplash.com/photo-1515372039744-b8f02a3ae446?w=400',
                'category' => 'Vestido',
                'season' => 'Verano',
                'weather_condition' => 'Soleado',
                'weather_type' => 'sunny',
                'color_palette' => 'Flores multicolor',
                'price' => 89.99
            ],
            [
                'name' => 'Conjunto Lino Casual',
                'description' => 'Blusa y pantalón de lino, ideal para el calor',
                'image_url' => 'https://images.unsplash.com/photo-1434389677669-e08b4cac3105?w=400',
                'category' => 'Conjunto',
                'season' => 'Verano',
                'weather_condition' => 'Soleado',
                'weather_type' => 'sunny',
                'color_palette' => 'Beige y blanco',
                'price' => 120.00
            ],
            // Para clima "rainy" (lluvioso)
            [
                'name' => 'Trench Coat Clásico',
                'description' => 'Trench coat impermeable con cinturón',
                'image_url' => 'https://images.unsplash.com/photo-1544966503-7cc5ac882d5f?w=400',
                'category' => 'Abrigo',
                'season' => 'Otoño',
                'weather_condition' => 'Lluvioso',
                'weather_type' => 'rainy',
                'color_palette' => 'Beige',
                'price' => 200.00
            ],
            // Para clima "cold" (frío)
            [
                'name' => 'Abrigo de Lana Grueso',
                'description' => 'Abrigo de lana gruesa para temperaturas bajas',
                'image_url' => 'https://images.unsplash.com/photo-1539533113208-f6df8cc8b543?w=400',
                'category' => 'Abrigo',
                'season' => 'Invierno',
                'weather_condition' => 'Frío',
                'weather_type' => 'cold',
                'color_palette' => 'Gris',
                'price' => 250.00
            ],
    // ROSA
    [
        'name' => 'Blazer Rosa Vibrante',
        'description' => 'Blazer elegante en tono rosa vibrante',
        'image_url' => 'https://media.vogue.es/photos/5edbef045ee3cca53b7f4161/master/w_1600%2Cc_limit/GettyImages-1166694419.jpg',
        'category' => 'Blazer',
        'season' => 'Primavera',
        'weather_condition' => 'Templado',
        'weather_type' => 'mild',
        'color_palette' => 'Rosa',
        'price' => 120.00
    ],
    [
        'name' => 'Blusa Rosa Suave',
        'description' => 'Blusa ligera de color rosa suave',
        'image_url' => ' https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcTlkOMorKkIp6kRVdhKjfLk0biC9NQCb6oBfg&s',
        'category' => 'Blusa',
        'season' => 'Verano',
        'weather_condition' => 'Calor',
        'weather_type' => 'hot',
        'color_palette' => 'Rosa',
        'price' => 80.00
    ],
    [
        'name' => 'Sweater Rosa Pastel',
        'description' => 'Sweater cómodo y abrigado en tono rosa pastel',
        'image_url' => 'https://http2.mlstatic.com/D_785683-MLA86901826740_072025-O.jpg',
        'category' => 'Sweater',
        'season' => 'Invierno',
        'weather_condition' => 'Frío',
        'weather_type' => 'cold',
        'color_palette' => 'Rosa',
        'price' => 140.00
    ],

    // PÚRPURA
    [
        'name' => 'Campera Púrpura',
        'description' => 'Campera casual de color púrpura intenso',
        'image_url' => 'https://http2.mlstatic.com/D_NQ_NP_606044-MLA96904322115_112025-O.webp',
        'category' => 'Campera',
        'season' => 'Otoño',
        'weather_condition' => 'Frío',
        'weather_type' => 'cold',
        'color_palette' => 'Púrpura',
        'price' => 150.00
    ],
    [
        'name' => 'Falda Púrpura',
        'description' => 'Falda elegante en tono púrpura',
        'image_url' => 'https://i.pinimg.com/originals/a1/71/6a/a1716a47fe82b6103ab15905fd74d11a.png',
        'category' => 'Falda',
        'season' => 'Verano',
        'weather_condition' => 'Cálido',
        'weather_type' => 'hot',
        'color_palette' => 'Púrpura',
        'price' => 90.00
    ],
    [
        'name' => 'Top Púrpura Claro',
        'description' => 'Top moderno en tono púrpura claro',
        'image_url' => 'https://i.pinimg.com/736x/c8/f4/a0/c8f4a07bdfeb503f5344f7537affce3e.jpg',
        'category' => 'Top',
        'season' => 'Primavera',
        'weather_condition' => 'Templado',
        'weather_type' => 'mild',
        'color_palette' => 'Púrpura',
        'price' => 70.00
    ],

    // ÍNDIGO / AZUL MARINO
    [
        'name' => 'Camisa Azul Marino',
        'description' => 'Camisa clásica de color azul marino',
        'image_url' => 'https://i.pinimg.com/736x/c0/02/dc/c002dc81171e023125d98575921d79c1.jpg',
        'category' => 'Camisa',
        'season' => 'Todo el año',
        'weather_condition' => 'Templado',
        'weather_type' => 'mild',
        'color_palette' => 'Azul marino',
        'price' => 110.00
    ],
    [
        'name' => 'Blazer Índigo',
        'description' => 'Blazer formal en tono índigo',
        'image_url' => 'https://http2.mlstatic.com/D_NQ_NP_914294-MLA76804418090_062024-O.webp',
        'category' => 'Blazer',
        'season' => 'Otoño',
        'weather_condition' => 'Fresco',
        'weather_type' => 'cool',
        'color_palette' => 'Azul marino',
        'price' => 160.00
    ],
    [
        'name' => 'Sweater Índigo',
        'description' => 'Sweater grueso en tono índigo profundo',
        'image_url' => 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcR9h9nStKZAKiv5IL-VgCaXNdGG5HZ8BfqXkg&s',
        'category' => 'Sweater',
        'season' => 'Invierno',
        'weather_condition' => 'Frío',
        'weather_type' => 'cold',
        'color_palette' => 'Azul marino',
        'price' => 130.00
    ],

    // AZUL
    [
        'name' => 'Remera Azul',
        'description' => 'Remera cómoda de algodón color azul',
        'image_url' => 'https://acdn-us.mitiendanube.com/stores/004/905/476/products/remera-lisa-azul-marino-mujer-a18178338e01be305117429599945998-1024-1024.webp',
        'category' => 'Remera',
        'season' => 'Verano',
        'weather_condition' => 'Calor',
        'weather_type' => 'hot',
        'color_palette' => 'Azul',
        'price' => 50.00
    ],
    [
        'name' => 'Campera Azul Claro',
        'description' => 'Campera liviana de color azul claro',
        'image_url' => 'https://http2.mlstatic.com/D_NQ_NP_764561-MLA76249943065_052024-O.webp',
        'category' => 'Campera',
        'season' => 'Primavera',
        'weather_condition' => 'Templado',
        'weather_type' => 'mild',
        'color_palette' => 'Azul',
        'price' => 140.00
    ],
    [
        'name' => 'Blusa Azul Cielo',
        'description' => 'Blusa elegante de color azul cielo',
        'image_url' => ' https://i.pinimg.com/474x/62/a0/37/62a037deb441f436901c6e04a91245e9.jpg',
        'category' => 'Blusa',
        'season' => 'Verano',
        'weather_condition' => 'Cálido',
        'weather_type' => 'hot',
        'color_palette' => 'Azul',
        'price' => 85.00
    ],

    // VERDE ESMERALDA
    [
        'name' => 'Blazer Verde Esmeralda',
        'description' => 'Blazer llamativo en color verde esmeralda',
        'image_url' => 'https://http2.mlstatic.com/D_NQ_NP_2X_676865-MLA93931216754_102025-T.webp',
        'category' => 'Blazer',
        'season' => 'Otoño',
        'weather_condition' => 'Fresco',
        'weather_type' => 'cool',
        'color_palette' => 'Verde esmeralda',
        'price' => 170.00
    ],
    [
        'name' => 'Falda Verde Esmeralda',
        'description' => 'Falda fresca en tono verde esmeralda',
        'image_url' => 'https://i.pinimg.com/originals/ef/52/6b/ef526b1b4406c35d7eba1396338a64c5.jpg',
        'category' => 'Falda',
        'season' => 'Verano',
        'weather_condition' => 'Calor',
        'weather_type' => 'hot',
        'color_palette' => 'Verde esmeralda',
        'price' => 95.00
    ],
    [
        'name' => 'Top Esmeralda',
        'description' => 'Top moderno verde esmeralda',
        'image_url' => 'https://acdn-us.mitiendanube.com/stores/100/058/products/cande-y-vicky-9-10-23-093-e2e446f449bbc1a70017050748149485-640-0.jpg',
        'category' => 'Top',
        'season' => 'Primavera',
        'weather_condition' => 'Templado',
        'weather_type' => 'mild',
        'color_palette' => 'Verde esmeralda',
        'price' => 70.00
    ],

    // VERDE
    [
        'name' => 'Suéter Verde Oliva',
        'description' => 'Suéter cálido en tono verde oliva',
        'image_url' => 'https://julio.com/media/catalog/product/w/5/sueter-tejido-verde-olivo-escote-redondo.jpg?width=265&height=265&canvas=265,265&quality=80&bg-color=255,255,255&fit=bounds',
        'category' => 'Sweater',
        'season' => 'Invierno',
        'weather_condition' => 'Frío',
        'weather_type' => 'cold',
        'color_palette' => 'Verde',
        'price' => 130.00
    ],
    [
        'name' => 'Remera Verde Claro',
        'description' => 'Remera ligera verde claro',
        'image_url' => 'https://acdn-us.mitiendanube.com/stores/466/501/products/9-09-syes9479-deb99dde501dbe68d117579485572397-480-0.webp',
        'category' => 'Remera',
        'season' => 'Verano',
        'weather_condition' => 'Calor',
        'weather_type' => 'hot',
        'color_palette' => 'Verde',
        'price' => 55.00
    ],
    [
        'name' => 'Camisa Verde Botella',
        'description' => 'Camisa formal de color verde botella',
        'image_url' => 'https://i.pinimg.com/236x/a2/4a/51/a24a51b6033590affb0cc74088b468f9.jpg',
        'category' => 'Camisa',
        'season' => 'Otoño',
        'weather_condition' => 'Fresco',
        'weather_type' => 'cool',
        'color_palette' => 'Verde',
        'price' => 115.00
    ],

    // NARANJA
    [
        'name' => 'Blusa Naranja',
        'description' => 'Blusa fresca de color naranja brillante',
        'image_url' => 'https://i.pinimg.com/736x/3f/3b/34/3f3b342a5e872ed56f6d6de84ee1773b.jpg',
        'category' => 'Blusa',
        'season' => 'Verano',
        'weather_condition' => 'Calor',
        'weather_type' => 'hot',
        'color_palette' => 'Naranja',
        'price' => 75.00
    ],
    [
        'name' => 'Sweater Naranja',
        'description' => 'Sweater cálido en tono naranja intenso',
        'image_url' => 'https://i.pinimg.com/736x/a5/f2/09/a5f20936db180d3194a65062b4085dd3.jpg',
        'category' => 'Sweater',
        'season' => 'Invierno',
        'weather_condition' => 'Frío',
        'weather_type' => 'cold',
        'color_palette' => 'Naranja',
        'price' => 135.00
    ],
    [
        'name' => 'Top Naranja Pastel',
        'description' => 'Top liviano en naranja pastel',
        'image_url' => 'https://i.pinimg.com/736x/8d/66/3e/8d663e61f591863f5c37a357ff5ba54e.jpg',
        'category' => 'Top',
        'season' => 'Primavera',
        'weather_condition' => 'Templado',
        'weather_type' => 'mild',
        'color_palette' => 'Naranja',
        'price' => 60.00
    ],

    // ROJO
    [
        'name' => 'Campera Roja',
        'description' => 'Campera llamativa en color rojo fuerte',
        'image_url' => 'https://i.pinimg.com/236x/ce/a7/c8/cea7c82ef8f131a2e4f746771bfc14e8.jpg',
        'category' => 'Campera',
        'season' => 'Invierno',
        'weather_condition' => 'Frío',
        'weather_type' => 'cold',
        'color_palette' => 'Rojo',
        'price' => 160.00
    ],
    [
        'name' => 'Blusa Roja Intensa',
        'description' => 'Blusa de color rojo intenso y vibrante',
        'image_url' => 'https://i.pinimg.com/originals/1b/24/60/1b2460852047ab19c5646fb0ce078ed9.jpg',
        'category' => 'Blusa',
        'season' => 'Verano',
        'weather_condition' => 'Cálido',
        'weather_type' => 'hot',
        'color_palette' => 'Rojo',
        'price' => 85.00
    ],
    [
        'name' => 'Falda Roja',
        'description' => 'Falda elegante de color rojo brillante',
        'image_url' => 'https://i.pinimg.com/736x/eb/7e/01/eb7e0195c86539cda21dca11c8c7720a.jpg',
        'category' => 'Falda',
        'season' => 'Primavera',
        'weather_condition' => 'Templado',
        'weather_type' => 'mild',
        'color_palette' => 'Rojo',
        'price' => 95.00
    ]
];

        

        foreach ($outfits as $outfit) {
            Outfit::create($outfit);
        }
    }
}
