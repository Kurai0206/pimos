<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Http\Requests\StoreProductRequest;
use App\Http\Requests\UpdateProductRequest;
use App\Http\Resources\ProductResource;
use App\Http\Resources\ProductCollection;
use Illuminate\Http\JsonResponse;

class ProductController extends Controller
{
    /**
     * READ (Todos): Muestra el menú completo de Pimos ordenado por categoría y nombre.
     */
    public function index()
    {
        $products = Product::orderBy('categoria', 'asc')
                           ->orderBy('nombre', 'asc')
                           ->get();

        return new ProductCollection($products);
    }

    /**
     * CREATE: Registra un nuevo platillo usando StoreProductRequest.
     */
    public function store(StoreProductRequest $request): JsonResponse
    {
        // Los datos ya vienen validados automáticamente por StoreProductRequest
        $product = Product::create($request->validated());

        return response()->json([
            'status'  => 'success',
            'message' => 'Platillo agregado al menú de Pimos exitosamente.',
            'data'    => new ProductResource($product)
        ], 201);
    }

    /**
     * READ (Uno solo): Muestra los detalles de un platillo específico por su ID.
     */
    public function show(Product $product)
    {
        return new ProductResource($product);
    }

    /**
     * UPDATE: Modifica un platillo usando UpdateProductRequest.
     */
    public function update(UpdateProductRequest $request, Product $product): JsonResponse
    {
        // Los datos ya vienen validados por UpdateProductRequest
        $product->update($request->validated());

        return response()->json([
            'status'  => 'success',
            'message' => 'Platillo actualizado correctamente.',
            'data'    => new ProductResource($product)
        ], 200);
    }

    /**
     * DELETE: Elimina un platillo del catálogo de Pimos.
     */
    public function destroy(Product $product): JsonResponse
    {
        $deletedName = $product->nombre;
        $product->delete();

        return response()->json([
            'status'  => 'success',
            'message' => "El platillo '{$deletedName}' fue eliminado del menú de Pimos."
        ], 200);
    }
}