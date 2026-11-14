<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    // Nota: Eliminamos el constructor con $this->middleware() para evitar el error 500.

    public function index()
    {
        return response()->json(Product::with('category')->get(), 200);
    }

    public function show(Product $product)
    {
        return response()->json($product->load('category'), 200);
    }

    public function store(Request $request)
    {
      $validated = $request->validate([
    'nombre' => 'required|string|max:255',
    'descripcion' => 'required|string',
    'precio' => 'required|numeric',
    'categoria' => 'required|string'
]);
        $product = Product::create($validated);

        return response()->json([
            'message' => 'Platillo creado exitosamente en Pimos',
            'data' => $product
        ], 201);
    }

    public function update(Request $request, Product $product)
    {
        $product->update($request->all());

        return response()->json([
            'message' => 'Platillo actualizado correctamente',
            'data' => $product
        ], 200);
    }

    public function destroy(Product $product)
    {
        $product->delete();

        return response()->json([
            'message' => 'Platillo eliminado del sistema'
        ], 200);
    }
}