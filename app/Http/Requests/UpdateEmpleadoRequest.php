<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateEmpleadoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nombre'      => 'sometimes|string|max:255',
            'email'       => 'sometimes|email|unique:empleados,email,' . $this->route('empleado'),
            'sucursal_id' => 'sometimes|exists:sucursales,id',
        ];
    }

    public function messages(): array
    {
        return [
            'email.email'        => 'El email no tiene un formato válido',
            'email.unique'       => 'El email ya está registrado',
            'sucursal_id.exists' => 'La sucursal no existe',
        ];
    }
}