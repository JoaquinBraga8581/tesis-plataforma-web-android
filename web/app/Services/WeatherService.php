<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Cache;

class WeatherService
{
    private $apiKey;
    private $baseUrl = 'https://api.openweathermap.org/data/2.5';

    public function __construct()
    {
        $this->apiKey = env('OPENWEATHER_API_KEY', '');
    }

    public function getCurrentWeather($city = 'Buenos Aires')
    {
        // Cache por 30 minutos para evitar muchas llamadas a la API
        $cacheKey = "weather_{$city}";
        
        return Cache::remember($cacheKey, 1800, function () use ($city) {
            $response = Http::get("{$this->baseUrl}/weather", [
                'q' => $city,
                'appid' => $this->apiKey,
                'units' => 'metric', // Celsius
                'lang' => 'es'
            ]);

            if ($response->successful()) {
                $data = $response->json();
                return $this->mapWeatherToType($data);
            }

            return 'sunny'; // Default si falla la API
        });
    }

    private function mapWeatherToType($weatherData)
    {
        $weatherId = $weatherData['weather'][0]['id'] ?? 800;
        $temp = $weatherData['main']['temp'] ?? 20;

        // Mapear códigos de clima de OpenWeatherMap a nuestros tipos
        if ($weatherId >= 200 && $weatherId < 300) {
            return 'rainy'; // Tormentas
        } elseif ($weatherId >= 300 && $weatherId < 400) {
            return 'rainy'; // Llovizna
        } elseif ($weatherId >= 500 && $weatherId < 600) {
            return 'rainy'; // Lluvia
        } elseif ($weatherId >= 600 && $weatherId < 700) {
            return 'cold'; // Nieve
        } elseif ($weatherId >= 700 && $weatherId < 800) {
            return 'mild'; // Condiciones atmosféricas
        } elseif ($weatherId == 800) {
            // Cielo despejado - basado en temperatura
            if ($temp < 10) {
                return 'cold';
            } elseif ($temp > 25) {
                return 'sunny';
            } else {
                return 'mild';
            }
        } elseif ($weatherId >= 801 && $weatherId <= 804) {
            // Nubes - basado en temperatura
            if ($temp < 10) {
                return 'cold';
            } elseif ($temp > 25) {
                return 'sunny';
            } else {
                return 'mild';
            }
        }

        return 'mild'; // Default
    }

    public function getWeatherByCoordinates($lat, $lon)
    {
        $cacheKey = "weather_coords_{$lat}_{$lon}";
        
        return Cache::remember($cacheKey, 1800, function () use ($lat, $lon) {
            $response = Http::get("{$this->baseUrl}/weather", [
                'lat' => $lat,
                'lon' => $lon,
                'appid' => $this->apiKey,
                'units' => 'metric',
                'lang' => 'es'
            ]);

            if ($response->successful()) {
                $data = $response->json();
                return $this->mapWeatherToType($data);
            }

            return 'sunny';
        });
    }
}