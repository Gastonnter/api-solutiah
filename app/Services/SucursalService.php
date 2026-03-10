<?php

namespace App\Services;

use App\Repositories\SucursalRepository;
use App\Integrations\ClimaIntegration;

class SucursalService
{
    public function __construct(
        private SucursalRepository $sucursalRepository,
        private ClimaIntegration $climaIntegration,
    ) {}

    public function getAll(string $search): array
    {
        $sucursales = $this->sucursalRepository->getAll($search);

        return $sucursales->map(function ($sucursal) {
            $clima = $this->climaIntegration->getClima(
                $sucursal->latitud,
                $sucursal->longitud
            );

            $sucursal->temperatura = $clima['temperatura'];
            $sucursal->viento      = $clima['viento'];

            return $sucursal;
        })->toArray();
    }

    public function getById(int $id): array
    {
        $sucursal = $this->sucursalRepository->findById($id);

            $clima = $this->climaIntegration->getClima(
            $sucursal->latitud,
            $sucursal->longitud
        );

        $sucursal->temperatura = $clima['temperatura'];
        $sucursal->viento      = $clima['viento'];

        return $sucursal->toArray();
    }

    public function create(array $data): array
    {
        return $this->sucursalRepository->create($data)->toArray();
    }

    public function update(int $id, array $data): array
    {
        $sucursal = $this->sucursalRepository->findById($id);
        return $this->sucursalRepository->update($sucursal, $data)->toArray();
    }

    public function delete(int $id): void
    {
        $sucursal = $this->sucursalRepository->findById($id);
        $this->sucursalRepository->delete($sucursal);
    }
}