<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreProductRequest extends FormRequest
{
    /**
     * Determina si el usuario está autorizado para hacer esta petición.
     */
    public function authorize(): bool
    {
        return true; // Permitimos la petición libremente para la API pública o de prueba
    }

    /**
     * Obtiene las reglas de validación que se aplican a la petición.
     */
    public function rules(): array
    {
        return [
            'nombre'      => 'required|string|max:100|unique:products,nombre',
            'descripcion' => 'nullable|string',
            'precio'      => 'required|numeric|min:0',
            'categoria'   => 'required|string|max:50',
            'image_path'  => 'nullable|string',
            'disponible'  => 'boolean'
        ];
    }
}
