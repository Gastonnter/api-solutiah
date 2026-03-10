<?php

namespace App\Integrations;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Cache;

class ClimaIntegration
{
    private string $baseUrl = 'https://api.open-meteo.com/v1/forecast';

    public function getClima(float $latitud, float $longitud): array
    {
        $cacheKey = "clima_{$latitud}_{$longitud}";

        return Cache::remember($cacheKey, now()->addMinutes(30), function () use ($latitud, $longitud) {
            $response = Http::get($this->baseUrl, [
                'latitude'       => $latitud,
                'longitude'      => $longitud,
                'current_weather' => true,
                'wind_speed_unit' => 'kmh',
            ]);

            if ($response->failed()) {
                return [
                    'temperatura' => null,
                    'viento'      => null,
                    'error'       => 'No se pudo obtener el clima',
                ];
            }

            $data = $response->json('current_weather');

            return [
                'temperatura' => number_format(($data['temperature'] ?? 0), 2),
                'viento'      => number_format(($data['windspeed'] ?? 0), 2),
            ];
        });
    }
}