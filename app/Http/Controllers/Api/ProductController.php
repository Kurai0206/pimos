<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreProductRequest;
use App\Http\Requests\UpdateProductRequest;
use App\Models\Product;
use OpenApi\Attributes as OA;

class ProductController extends Controller
{
    #[OA\Get(
        path: "/api/v1/products",
        summary: "Listar platillos disponibles",
        tags: ["Products"],
        responses: [
            new OA\Response(response: 200, description: "Listado obtenido correctamente")
        ]
    )]
    public function index()
    {
        return response()->json(Product::all(), 200);
    }

    #[OA\Post(
        path: "/api/v1/products",
        summary: "Crear un nuevo platillo",
        security: [["bearerAuth" => []]],
        tags: ["Products"],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ["nombre", "descripcion", "precio", "categoria"],
                properties: [
                    new OA\Property(property: "nombre", type: "string", example: "Hamburguesa Especial Pimos"),
                    new OA\Property(property: "descripcion", type: "string", example: "Doble carne, tocino y queso"),
                    new OA\Property(property: "precio", type: "number", format: "float", example: 145.50),
                    new OA\Property(property: "categoria", type: "string", example: "Hamburguesas")
                ]
            )
        ),
        responses: [
            new OA\Response(response: 201, description: "Platillo creado exitosamente"),
            new OA\Response(response: 401, description: "No autenticado"),
            new OA\Response(response: 403, description: "Sin permisos suficientes"),
            new OA\Response(response: 422, description: "Error de validación")
        ]
    )]
    public function store(StoreProductRequest $request)
    {
        $product = Product::create($request->validated());

        return response()->json($product, 201);
    }

    #[OA\Get(
        path: "/api/v1/products/{id}",
        summary: "Consultar un platillo por ID",
        tags: ["Products"],
        parameters: [
            new OA\Parameter(name: "id", in: "path", required: true, schema: new OA\Schema(type: "integer"))
        ],
        responses: [
            new OA\Response(response: 200, description: "Detalle del platillo"),
            new OA\Response(response: 404, description: "Platillo no encontrado")
        ]
    )]
    public function show(Product $product)
    {
        return response()->json($product, 200);
    }

    #[OA\Put(
        path: "/api/v1/products/{id}",
        summary: "Actualizar un platillo existente",
        security: [["bearerAuth" => []]],
        tags: ["Products"],
        parameters: [
            new OA\Parameter(name: "id", in: "path", required: true, schema: new OA\Schema(type: "integer"))
        ],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                properties: [
                    new OA\Property(property: "nombre", type: "string", example: "Hamburguesa Mega Pimos"),
                    new OA\Property(property: "descripcion", type: "string", example: "Con queso extra"),
                    new OA\Property(property: "precio", type: "number", format: "float", example: 160.00),
                    new OA\Property(property: "categoria", type: "string", example: "Hamburguesas")
                ]
            )
        ),
        responses: [
            new OA\Response(response: 200, description: "Platillo actualizado"),
            new OA\Response(response: 401, description: "No autenticado"),
            new OA\Response(response: 403, description: "Sin permisos suficientes")
        ]
    )]
    public function update(UpdateProductRequest $request, Product $product)
    {
        $product->update($request->validated());

        return response()->json($product, 200);
    }

    #[OA\Delete(
        path: "/api/v1/products/{id}",
        summary: "Eliminar un platillo",
        security: [["bearerAuth" => []]],
        tags: ["Products"],
        parameters: [
            new OA\Parameter(name: "id", in: "path", required: true, schema: new OA\Schema(type: "integer"))
        ],
        responses: [
            new OA\Response(response: 200, description: "Platillo eliminado"),
            new OA\Response(response: 401, description: "No autenticado"),
            new OA\Response(response: 403, description: "Sin permisos suficientes")
        ]
    )]
    public function destroy(Product $product)
    {
        $product->delete();

        return response()->json(['message' => 'Platillo eliminado correctamente'], 200);
    }
}