<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Sucursal;
use App\Models\Empleado;

class SucursalSeeder extends Seeder
{
    public function run(): void
    {
        $sucursales = [
            [
                'nombre'   => 'Sucursal Buenos Aires',
                'ciudad'   => 'Buenos Aires',
                'pais'     => 'Argentina',
                'latitud'  => -34.6037,
                'longitud' => -58.3816,
            ],
            [
                'nombre'   => 'Sucursal Córdoba',
                'ciudad'   => 'Córdoba',
                'pais'     => 'Argentina',
                'latitud'  => -31.4201,
                'longitud' => -64.1888,
            ],
            [
                'nombre'   => 'Sucursal Rosario',
                'ciudad'   => 'Rosario',
                'pais'     => 'Argentina',
                'latitud'  => -32.9442,
                'longitud' => -60.6505,
            ],
        ];

        foreach ($sucursales as $data) {
            $sucursal = Sucursal::create($data);

            Empleado::create([
                'nombre'      => 'Empleado Demo ' . $sucursal->ciudad,
                'email'       => 'empleado@' . strtolower(str_replace(' ', '', $sucursal->ciudad)) . '.com',
                'sucursal_id' => $sucursal->id,
            ]);
        }
    }
}