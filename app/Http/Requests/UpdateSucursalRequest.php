<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateSucursalRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nombre'   => 'sometimes|string|max:255',
            'ciudad'   => 'sometimes|string|max:255',
            'pais'     => 'sometimes|string|max:255',
            'latitud'  => 'sometimes|numeric|between:-90,90',
            'longitud' => 'sometimes|numeric|between:-180,180',
        ];
    }

    public function messages(): array
    {
        return [
            'latitud.between'  => 'La latitud debe estar entre -90 y 90',
            'longitud.between' => 'La longitud debe estar entre -180 y 180',
        ];
    }
}