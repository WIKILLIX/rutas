<?php

namespace App\Http\Controllers;

use App\Models\Ruta;
use App\Models\Tramo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class RutaController extends Controller
{
    public function historial()
    {
        $rutas = Ruta::with('tramos')
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json([
            'status' => 'success',
            'data' => $rutas,
        ]);
    }

    public function calcularRutas(Request $request)
    {
        try {
            $request->validate([
                'origin' => 'required|string',
                'destination' => 'required|string',
                'waypoints' => 'nullable|array',
            ]);

            $apiKey = config('services.maps_api_key');

            $waypointsParam = '';
            if ($request->has('waypoints') && count($request->waypoints) > 0) {
                $waypointsParam = 'optimize:true|'.implode('|', $request->waypoints);
            }

            $response = Http::get('https://maps.googleapis.com/maps/api/directions/json', [
                'origin' => $request->origin,
                'destination' => $request->destination,
                'waypoints' => $waypointsParam,
                'mode' => 'driving',
                'key' => $apiKey,
                'language' => 'es',
            ]);

            if ($response->failed() || $response['status'] !== 'OK') {
                return response()->json(['error' => 'Error al calcular la ruta intermunicipal'], 422);
            }

            $googleRoute = $response['routes'][0];
            $legs = $googleRoute['legs'];

            $totalDistanceMeters = collect($legs)->sum('distance.value');
            $totalDurationSeconds = collect($legs)->sum('duration.value');

            $totalDistanceText = round($totalDistanceMeters / 1000, 1).' km';
            $hours = floor($totalDurationSeconds / 3600);
            $minutes = round(($totalDurationSeconds % 3600) / 60);
            $totalDurationText = $hours.'h '.$minutes.'min';

            $ruta = Ruta::create([
                'origin_address' => $legs[0]['start_address'],
                'origin_latitude' => $legs[0]['start_location']['lat'],
                'origin_longitude' => $legs[0]['start_location']['lng'],
                'destination_address' => end($legs)['end_address'],
                'destination_latitude' => end($legs)['end_location']['lat'],
                'destination_longitude' => end($legs)['end_location']['lng'],
                'total_distance_meters' => $totalDistanceMeters,
                'total_distance_text' => $totalDistanceText,
                'total_duration_seconds' => $totalDurationSeconds,
                'total_duration_text' => $totalDurationText,
                'overview_polyline' => $googleRoute['overview_polyline']['points'] ?? null,
            ]);

            foreach ($legs as $index => $leg) {
                Tramo::create([
                    'ruta_id' => $ruta->id,
                    'sort_order' => $index + 1,
                    'origin_city' => $leg['start_address'],
                    'destination_city' => $leg['end_address'],
                    'distance_meters' => $leg['distance']['value'],
                    'distance_text' => $leg['distance']['text'],
                    'duration_seconds' => $leg['duration']['value'],
                    'duration_text' => $leg['duration']['text'],
                    'polyline' => $leg['polyline']['points'] ?? null,
                ]);
            }

            $ruta->load('tramos');

            return response()->json([
                'status' => 'success',
                'data' => $ruta,
            ]);

        } catch (\Throwable $th) {
            return response()->json([
                'error' => 'Error al validar los datos de la ruta.',
                'message' => $th->getMessage(),
            ], 400);
        }
    }
}
