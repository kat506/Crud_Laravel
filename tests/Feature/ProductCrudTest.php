<?php

namespace Tests\Feature;

use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProductCrudTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test that the products list view can be rendered and displays products.
     */
    public function test_can_view_products_list(): void
    {
        $product = Product::create([
            'name' => 'Test Product',
            'category' => 'Test Category',
            'price' => 29.99,
            'stock' => 10,
        ]);

        $response = $this->get('/products');

        $response->assertStatus(200);
        $response->assertSee('Test Product');
        $response->assertSee('Test Category');
        $response->assertSee('$29.99');
        $response->assertSee('10 unidades');
    }

    /**
     * Test that a user can view the create product form.
     */
    public function test_can_view_create_product_page(): void
    {
        $response = $this->get('/products/create');

        $response->assertStatus(200);
        $response->assertSee('Registrar Nuevo Producto');
    }

    /**
     * Test that a user can create a product.
     */
    public function test_can_create_product(): void
    {
        $productData = [
            'name' => 'New Product',
            'category' => 'New Category',
            'price' => 99.99,
            'stock' => 5,
        ];

        $response = $this->post('/products', $productData);

        $response->assertRedirect('/products');
        $this->assertDatabaseHas('products', $productData);
    }

    /**
     * Test validation rules when creating a product.
     */
    public function test_create_product_validation_fails_for_empty_fields(): void
    {
        $response = $this->post('/products', [
            'name' => '',
            'category' => '',
            'price' => 'not-numeric',
            'stock' => -5,
        ]);

        $response->assertSessionHasErrors(['name', 'category', 'price', 'stock']);
    }

    /**
     * Test that a user can view the edit product page.
     */
    public function test_can_view_edit_product_page(): void
    {
        $product = Product::create([
            'name' => 'Product to Edit',
            'category' => 'Electronics',
            'price' => 199.99,
            'stock' => 15,
        ]);

        $response = $this->get("/products/{$product->id}/edit");

        $response->assertStatus(200);
        $response->assertSee('Product to Edit');
    }

    /**
     * Test that a user can update a product.
     */
    public function test_can_update_product(): void
    {
        $product = Product::create([
            'name' => 'Old Name',
            'category' => 'Old Category',
            'price' => 10.00,
            'stock' => 1,
        ]);

        $updatedData = [
            'name' => 'Updated Name',
            'category' => 'Updated Category',
            'price' => 15.50,
            'stock' => 20,
        ];

        $response = $this->put("/products/{$product->id}", $updatedData);

        $response->assertRedirect('/products');
        $this->assertDatabaseHas('products', $updatedData);
    }

    /**
     * Test that a user can delete a product.
     */
    public function test_can_delete_product(): void
    {
        $product = Product::create([
            'name' => 'Product to Delete',
            'category' => 'Books',
            'price' => 5.00,
            'stock' => 100,
        ]);

        $response = $this->delete("/products/{$product->id}");

        $response->assertRedirect('/products');
        $this->assertDatabaseMissing('products', [
            'id' => $product->id,
        ]);
    }
}
