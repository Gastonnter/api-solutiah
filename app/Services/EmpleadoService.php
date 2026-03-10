<?php

namespace App\Services;

use App\Repositories\EmpleadoRepository;

class EmpleadoService
{
    public function __construct(
        private EmpleadoRepository $empleadoRepository,
    ) {}

    public function getAll()
    {
        return $this->empleadoRepository->getAll();
    }

    public function getById(int $id)
    {
        return $this->empleadoRepository->findById($id);
    }

    public function create(array $data)
    {
        return $this->empleadoRepository->create($data);
    }

    public function update(int $id, array $data)
    {
        $empleado = $this->empleadoRepository->findById($id);
        return $this->empleadoRepository->update($empleado, $data);
    }

    public function delete(int $id): void
    {
        $empleado = $this->empleadoRepository->findById($id);
        $this->empleadoRepository->delete($empleado);
    }
}