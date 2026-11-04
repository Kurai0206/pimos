<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateProductRequest extends FormRequest
{
    /**
     * Determina si el usuario está autorizado para hacer esta petición.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Obtiene las reglas de validación para la actualización.
     */
    public function rules(): array
    {
        $productId = $this->route('product')->id ?? $this->route('product');

        return [
            'nombre'      => 'sometimes|required|string|max:100|unique:products,nombre,' . $productId,
            'descripcion' => 'nullable|string',
            'precio'      => 'sometimes|required|numeric|min:0',
            'categoria'   => 'sometimes|required|string|max:50',
            'image_path'  => 'nullable|string',
            'disponible'  => 'sometimes|boolean'
        ];
    }
}
