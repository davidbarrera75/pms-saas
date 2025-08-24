<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class MetricsController extends Controller
{
    public function dashboard(Request $request)
    {
        return response()->json([
            'total_reservas' => 0,
            'ocupacion_promedio' => 0,
            'ingresos_mes' => 0,
            'message' => 'Endpoint en desarrollo'
        ]);
    }

    public function occupancy(Request $request)
    {
        return response()->json([
            'ocupacion' => [],
            'message' => 'Endpoint en desarrollo'
        ]);
    }

    public function revenue(Request $request)
    {
        return response()->json([
            'ingresos' => [],
            'message' => 'Endpoint en desarrollo'
        ]);
    }

    public function topProperties(Request $request)
    {
        return response()->json([
            'propiedades' => [],
            'message' => 'Endpoint en desarrollo'
        ]);
    }
}