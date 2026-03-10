<?php

namespace App\Services;

use App\Repositories\EmpleadoRepository;

class EmpleadoService
{
    public function __construct(
        private EmpleadoRepository $empleadoRepository,
    ) {}

    public function getAll(): array
    {
        return $this->empleadoRepository->getAll()->toArray();
    }

    public function getById(int $id): array
    {
        return $this->empleadoRepository->findById($id)->toArray();
    }

    public function create(array $data): array
    {
        return $this->empleadoRepository->create($data)->toArray();
    }

    public function update(int $id, array $data): array
    {
        $empleado = $this->empleadoRepository->findById($id);
        return $this->empleadoRepository->update($empleado, $data)->toArray();
    }

    public function delete(int $id): void
    {
        $empleado = $this->empleadoRepository->findById($id);
        $this->empleadoRepository->delete($empleado);
    }
}