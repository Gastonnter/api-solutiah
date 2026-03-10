<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreEmpleadoRequest;
use App\Http\Requests\UpdateEmpleadoRequest;
use App\Http\Resources\EmpleadoResource;
use App\Services\EmpleadoService;
use Illuminate\Http\JsonResponse;

class EmpleadoController extends Controller
{
    public function __construct(
        private EmpleadoService $empleadoService,
    ) {}

    public function index(): JsonResponse
    {
        $empleados = $this->empleadoService->getAll();
        return response()->json([
            'data'    => EmpleadoResource::collection($empleados),
            'message' => 'Empleados obtenidos correctamente',
            'status'  => 200,
        ]);
    }

    public function store(StoreEmpleadoRequest $request): JsonResponse
    {
        $empleado = $this->empleadoService->create($request->validated());

        return response()->json([
            'data'    =>  new EmpleadoResource($empleado),
            'message' => 'Empleado creado correctamente',
            'status'  => 201,
        ], 201);
    }

    public function update(UpdateEmpleadoRequest $request, int $id): JsonResponse
    {
        $empleado = $this->empleadoService->update($id, $request->validated());

        return response()->json([
            'data'    => new EmpleadoResource($empleado),
            'message' => 'Empleado actualizado correctamente',
            'status'  => 200,
        ]);
    }

    public function destroy(int $id): JsonResponse
    {
        $this->empleadoService->delete($id);

        return response()->json([
            'data'    => null,
            'message' => 'Empleado eliminado correctamente',
            'status'  => 200,
        ]);
    }
}