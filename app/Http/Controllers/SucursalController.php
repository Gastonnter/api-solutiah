<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreSucursalRequest;
use App\Http\Requests\UpdateSucursalRequest;
use App\Http\Resources\SucursalResource;
use App\Services\SucursalService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class SucursalController extends Controller
{
    public function __construct(
        private SucursalService $sucursalService,
    ) {}

    public function index(Request $request): JsonResponse
    {
        $search     = $request->query('search');
        $sucursales = $this->sucursalService->getAll($search);

        return response()->json([
            'data'    => SucursalResource::collection($sucursales),
            'message' => 'Sucursales obtenidas correctamente',
            'status'  => 200,
        ]);
    }

    public function show(int $id): JsonResponse
    {
        $sucursal = $this->sucursalService->getById($id);

        return response()->json([
            'data'    => new SucursalResource($sucursal),
            'message' => 'Sucursal obtenida correctamente',
            'status'  => 200,
        ]);
    }

    public function store(StoreSucursalRequest $request): JsonResponse
    {
        $sucursal = $this->sucursalService->create($request->validated());

        return response()->json([
            'data'    => new SucursalResource($sucursal),
            'message' => 'Sucursal creada correctamente',
            'status'  => 201,
        ], 201);
    }

    public function update(UpdateSucursalRequest $request, int $id): JsonResponse
    {
        $sucursal = $this->sucursalService->update($id, $request->validated());

        return response()->json([
            'data'    => new SucursalResource($sucursal),
            'message' => 'Sucursal actualizada correctamente',
            'status'  => 200,
        ]);
    }

    public function destroy(int $id): JsonResponse
    {
        $this->sucursalService->delete($id);

        return response()->json([
            'data'    => null,
            'message' => 'Sucursal eliminada correctamente',
            'status'  => 200,
        ]);
    }
}