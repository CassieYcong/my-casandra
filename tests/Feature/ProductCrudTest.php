<?php

namespace Tests\Feature;

use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProductCrudTest extends TestCase
{
    use RefreshDatabase;

    public function test_product_crud_operations_work(): void
    {
        // CREATE
        $response = $this->post('/products', [
            'name' => 'Keyboard',
            'price' => 1200,
            'quantity' => 5,
        ]);

        $response->assertRedirect('/products');
        $this->assertDatabaseHas('products', [
            'name' => 'Keyboard',
            'quantity' => 5,
        ]);

        $product = Product::where('name', 'Keyboard')->firstOrFail();

        // READ
        $this->get('/products')
            ->assertOk()
            ->assertSee('Keyboard');

        // UPDATE
        $this->put('/products/'.$product->id, [
            'name' => 'Mechanical Keyboard',
            'price' => 1500,
            'quantity' => 10,
        ])->assertRedirect('/products');

        $this->assertDatabaseHas('products', [
            'id' => $product->id,
            'name' => 'Mechanical Keyboard',
            'quantity' => 10,
        ]);

        // DELETE
        $this->delete('/products/'.$product->id)
            ->assertRedirect('/products');

        $this->assertDatabaseMissing('products', [
            'id' => $product->id,
        ]);
    }
}
