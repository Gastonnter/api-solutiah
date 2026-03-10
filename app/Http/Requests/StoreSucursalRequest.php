<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreSucursalRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nombre'   => 'required|string|max:255',
            'ciudad'   => 'required|string|max:255',
            'pais'     => 'required|string|max:255',
            'latitud'  => 'required|numeric|between:-90,90',
            'longitud' => 'required|numeric|between:-180,180',
        ];
    }

    public function messages(): array
    {
        return [
            'nombre.required'   => 'El nombre es obligatorio',
            'ciudad.required'   => 'La ciudad es obligatoria',
            'pais.required'     => 'El país es obligatorio',
            'latitud.required'  => 'La latitud es obligatoria',
            'latitud.between'   => 'La latitud debe estar entre -90 y 90',
            'longitud.required' => 'La longitud es obligatoria',
            'longitud.between'  => 'La longitud debe estar entre -180 y 180',
        ];
    }
}
