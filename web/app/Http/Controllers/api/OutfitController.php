<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Outfit;
use App\Services\WeatherService;
use Illuminate\Http\Request;

class OutfitController extends Controller
{
    private $weatherService;

    public function __construct(WeatherService $weatherService)
    {
        $this->weatherService = $weatherService;
    }

    public function getTodayOutfit(Request $request)
    {
        // Obtener clima real o usar el proporcionado
        $weather = $request->query('weather');
        $city = $request->query('city', 'Buenos Aires');
        $lat = $request->query('lat');
        $lon = $request->query('lon');

        if (!$weather) {
            // Si no se proporciona clima, obtenerlo de la API
            if ($lat && $lon) {
                $weather = $this->weatherService->getWeatherByCoordinates($lat, $lon);
            } else {
                $weather = $this->weatherService->getCurrentWeather($city);
            }
        }
        
        $outfit = Outfit::where('weather_type', $weather)
                       ->inRandomOrder()
                       ->first();

        if (!$outfit) {
            $outfit = Outfit::inRandomOrder()->first();
        }

        return response()->json([
            'success' => true,
            'data' => $outfit,
            'weather' => $weather,
            'city' => $city
        ]);
    }

    public function getOutfitByColor($colorIndex)
    {
        // Mapear índices de color a colores específicos
        $colorMap = [
            0 => 'Rosa vibrante',
            1 => 'Púrpura',
            2 => 'Azul marino',
            3 => 'Azul',
            4 => 'Verde esmeralda',
            5 => 'Verde',
            6 => 'Naranja',
            7 => 'Rojo'
        ];

        $color = $colorMap[$colorIndex] ?? 'Rosa vibrante';
        
        $outfit = Outfit::where('color_palette', 'LIKE', '%' . $color . '%')
                       ->inRandomOrder()
                       ->first();

        if (!$outfit) {
            $outfit = Outfit::inRandomOrder()->first();
        }

        return response()->json([
            'success' => true,
            'data' => $outfit
        ]);
    }
}