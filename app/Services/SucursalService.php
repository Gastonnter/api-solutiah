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

    public function getAll(?string $search = null)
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
        });
    }

    public function getById(int $id)
    {
        $sucursal = $this->sucursalRepository->findById($id);

            $clima = $this->climaIntegration->getClima(
            $sucursal->latitud,
            $sucursal->longitud
        );

        $sucursal->temperatura = $clima['temperatura'];
        $sucursal->viento      = $clima['viento'];

        return $sucursal;
    }

    public function create(array $data)
    {
        return $this->sucursalRepository->create($data);
    }

    public function update(int $id, array $data)
    {
        $sucursal = $this->sucursalRepository->findById($id);
        return $this->sucursalRepository->update($sucursal, $data);
    }

    public function delete(int $id): void
    {
        $sucursal = $this->sucursalRepository->findById($id);
        $this->sucursalRepository->delete($sucursal);
    }
}