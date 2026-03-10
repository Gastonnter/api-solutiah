<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreEmpleadoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nombre'      => 'required|string|max:255',
            'email'       => 'required|email|unique:empleados,email',
            'sucursal_id' => 'required|exists:sucursales,id',
        ];
    }

    public function messages(): array
    {
        return [
            'nombre.required'      => 'El nombre es obligatorio',
            'email.required'       => 'El email es obligatorio',
            'email.email'          => 'El email no tiene un formato válido',
            'email.unique'         => 'El email ya está registrado',
            'sucursal_id.required' => 'La sucursal es obligatoria',
            'sucursal_id.exists'   => 'La sucursal no existe',
        ];
    }
}