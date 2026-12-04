<?php

namespace Tests\Feature;

use App\Models\Producto;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->actingAs(User::factory()->create(['role' => 'vendedor']));
    }

    public function test_home_redirects_to_the_product_list(): void
    {
        $response = $this->get('/');

        $response->assertRedirect('/productos');
    }

    public function test_product_list_is_paginated(): void
    {
        Producto::factory()->count(11)->create();

        $response = $this->get('/productos');

        $response->assertOk()
            ->assertViewHas('productos', fn ($productos) => $productos->count() === 10
                && $productos->hasMorePages());
    }

    public function test_product_list_can_be_searched_by_partial_name(): void
    {
        Producto::factory()->count(11)->create(['nombre' => 'Air Max Pulse']);
        Producto::factory()->create(['nombre' => 'Club Fleece Hoodie']);

        $response = $this->get('/productos?q=Air+Max');

        $response->assertOk()
            ->assertSee('Air Max Pulse')
            ->assertDontSee('Club Fleece Hoodie');
    }

    public function test_product_can_be_created(): void
    {
        $data = [
            'nombre' => 'Air Force 1',
            'sku' => 'NK-0001-AF',
            'categoria' => 'Tenis',
            'talla' => '42',
            'precio' => 499900,
            'stock' => 15,
        ];

        $response = $this->post('/productos', $data);

        $response->assertRedirect('/productos')
            ->assertSessionHas('ok', 'Producto creado correctamente.');
        $this->assertDatabaseHas('productos', ['sku' => 'NK-0001-AF', 'nombre' => 'Air Force 1']);
    }

    public function test_sku_must_be_unique(): void
    {
        $producto = Producto::factory()->create();

        $this->post('/productos', [
            'nombre' => 'Otro producto',
            'sku' => $producto->sku,
            'categoria' => 'Tenis',
            'talla' => '40',
            'precio' => 100000,
            'stock' => 5,
        ])->assertSessionHasErrors('sku');
    }
}
