<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\ColorRecommendation;
use Illuminate\Http\Request;

class ColorRecommendationController extends Controller
{
    public function getByColor($color)
    {
        $recommendation = ColorRecommendation::where('color', $color)
                                           ->inRandomOrder()
                                           ->first();

        if (!$recommendation) {
            return response()->json([
                'success' => false,
                'message' => 'No recommendation found for this color'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'recommendation' => $recommendation
        ]);
    }
}