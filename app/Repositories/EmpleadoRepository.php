<?php

namespace App\Repositories;

use App\Models\Empleado;

class EmpleadoRepository
{
    public function getAll()
    {
        return Empleado::with('sucursal')->get();
    }

    public function findById(int $id): ?Empleado
    {
        return Empleado::with('sucursal')->findOrFail($id);
    }

    public function create(array $data): Empleado
    {
        return Empleado::create($data);
    }

    public function update(Empleado $empleado, array $data): Empleado
    {
        $empleado->update($data);
        return $empleado;
    }

    public function delete(Empleado $empleado): void
    {
        $empleado->delete();
    }
}