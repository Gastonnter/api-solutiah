<?php

namespace App\Repositories;

use App\Models\Sucursal;

class SucursalRepository
{
    public function getAll(?string $search = null)
    {
        return Sucursal::when($search, function ($query, $search) {
                $query->where('nombre', 'like', "%{$search}%")
                      ->orWhere('ciudad', 'like', "%{$search}%");
            })
            ->with('empleados')
            ->get();
    }

    public function findById(int $id): ?Sucursal
    {
        return Sucursal::with('empleados')->findOrFail($id);
    }

    public function create(array $data): Sucursal
    {
        return Sucursal::create($data);
    }

    public function update(Sucursal $sucursal, array $data): Sucursal
    {
        $sucursal->update($data);
        return $sucursal;
    }

    public function delete(Sucursal $sucursal): void
    {
        $sucursal->delete();
    }
}