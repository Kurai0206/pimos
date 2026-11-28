<?php

namespace Tests\Feature\Api;

use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class ProductControllerTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;
    protected User $cliente;

    protected function setUp(): void
    {
        parent::setUp();

        // Crear permisos y roles de Spatie en la base de datos de pruebas
        $permCreate = Permission::firstOrCreate(['name' => 'products.create']);
        $permEdit   = Permission::firstOrCreate(['name' => 'products.edit']);
        $permDelete = Permission::firstOrCreate(['name' => 'products.destroy']);

        $adminRole  = Role::firstOrCreate(['name' => 'Administrador']);
        $clientRole = Role::firstOrCreate(['name' => 'Cliente']);

        $adminRole->givePermissionTo([$permCreate, $permEdit, $permDelete]);

        $this->admin = User::factory()->create();
        $this->admin->assignRole($adminRole);

        $this->cliente = User::factory()->create();
        $this->cliente->assignRole($clientRole);
    }

    public function test_puede_listar_platillos_y_consultar_el_detalle_con_la_estructura_esperada(): void
    {
        $producto = Product::create([
            'nombre' => 'Hamburguesa Clásica',
            'descripcion' => 'Carne de res, queso americano y vegetales frescos',
            'precio' => 120.00,
            'categoria' => 'Hamburguesas',
        ]);

        // Consulta general (GET index)
        $this->getJson('/api/v1/products')
            ->assertStatus(200);

        // Consulta individual (GET show) validando estructura JSON
        $this->getJson("/api/v1/products/{$producto->id}")
            ->assertStatus(200)
            ->assertJsonStructure([
                'id',
                'nombre',
                'descripcion',
                'precio',
                'categoria',
            ]);
    }

    public function test_administrador_puede_crear_un_platillo_y_queda_registrado_en_la_base_de_datos(): void
    {
        $payload = [
            'nombre' => 'Hamburguesa Especial Pimos',
            'descripcion' => 'Doble carne, tocino crujiente y queso especial Pimos',
            'precio' => 145.50,
            'categoria' => 'Hamburguesas',
        ];

        $this->actingAs($this->admin, 'sanctum')
            ->postJson('/api/v1/products', $payload)
            ->assertStatus(201)
            ->assertJsonFragment([
                'nombre' => 'Hamburguesa Especial Pimos',
                'categoria' => 'Hamburguesas',
            ]);

        $this->assertDatabaseHas('products', [
            'nombre' => 'Hamburguesa Especial Pimos',
            'precio' => 145.50,
            'categoria' => 'Hamburguesas',
        ]);
    }

    public function test_administrador_puede_actualizar_y_eliminar_un_platillo(): void
    {
        $producto = Product::create([
            'nombre' => 'Papas Gajo',
            'descripcion' => 'Papas sazonadas al horno',
            'precio' => 65.00,
            'categoria' => 'Entradas',
        ]);

        // Actualizar (PUT)
        $this->actingAs($this->admin, 'sanctum')
            ->putJson("/api/v1/products/{$producto->id}", [
                'nombre' => 'Papas Gajo con Queso',
                'descripcion' => 'Papas sazonadas con aderezo de queso cheddar',
                'precio' => 80.00,
                'categoria' => 'Entradas',
            ])
            ->assertStatus(200);

        $this->assertDatabaseHas('products', [
            'id' => $producto->id,
            'nombre' => 'Papas Gajo con Queso',
            'precio' => 80.00,
        ]);

        // Eliminar (DELETE)
        $this->actingAs($this->admin, 'sanctum')
            ->deleteJson("/api/v1/products/{$producto->id}")
            ->assertStatus(200);

        $this->assertDatabaseMissing('products', [
            'id' => $producto->id,
        ]);
    }

    public function test_cliente_no_tiene_autorizacion_para_crear_actualizar_ni_eliminar_platillos(): void
    {
        $producto = Product::create([
            'nombre' => 'Malteada de Fresa',
            'descripcion' => 'Bebida fría cremosa',
            'precio' => 55.00,
            'categoria' => 'Bebidas',
        ]);

        // Intentar crear (POST) -> 403 Forbidden
        $this->actingAs($this->cliente, 'sanctum')
            ->postJson('/api/v1/products', [
                'nombre' => 'Platillo No Autorizado',
                'descripcion' => 'Intento desde cuenta cliente',
                'precio' => 50.00,
                'categoria' => 'Bebidas',
            ])
            ->assertStatus(403);

        $this->assertDatabaseMissing('products', [
            'nombre' => 'Platillo No Autorizado',
        ]);

        // Intentar actualizar (PUT) -> 403 Forbidden
        $this->actingAs($this->cliente, 'sanctum')
            ->putJson("/api/v1/products/{$producto->id}", [
                'nombre' => 'Nombre Alterado',
                'descripcion' => 'Intento de edición',
                'precio' => 10.00,
                'categoria' => 'Bebidas',
            ])
            ->assertStatus(403);

        // Intentar eliminar (DELETE) -> 403 Forbidden
        $this->actingAs($this->cliente, 'sanctum')
            ->deleteJson("/api/v1/products/{$producto->id}")
            ->assertStatus(403);

        $this->assertDatabaseHas('products', [
            'id' => $producto->id,
            'nombre' => 'Malteada de Fresa',
        ]);
    }

    public function test_usuario_no_autenticado_recibe_error_401_en_rutas_protegidas(): void
    {
        $this->postJson('/api/v1/products', [
            'nombre' => 'Peticion Sin Token',
            'descripcion' => 'Prueba de seguridad',
            'precio' => 90.00,
            'categoria' => 'Bebidas',
        ])->assertStatus(401);
    }
}