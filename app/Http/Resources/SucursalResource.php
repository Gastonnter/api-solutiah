<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class SucursalResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'          => $this->id,
            'nombre'      => $this->nombre,
            'ciudad'      => $this->ciudad,
            'pais'        => $this->pais,
            'latitud'     => $this->latitud,
            'longitud'    => $this->longitud,
            'temperatura' => $this->temperatura ?? null,
            'viento'      => $this->viento ?? null,
            'empleados'   => EmpleadoResource::collection($this->whenLoaded('empleados')),
            'created_at'  => $this->created_at,
        ];
    }
}
