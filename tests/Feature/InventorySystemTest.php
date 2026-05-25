<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\StockMovement;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class InventorySystemTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test API login returns access token.
     */
    public function test_api_login_returns_token()
    {
        $user = User::factory()->create([
            'email' => 'api@test.com',
            'password' => bcrypt('secret123'),
        ]);

        $response = $this->postJson('/api/login', [
            'email' => 'api@test.com',
            'password' => 'secret123',
        ]);

        $response->assertStatus(200)
                 ->assertJsonStructure([
                     'access_token',
                     'token_type',
                     'user'
                 ]);
    }

    /**
     * Test Product list API is protected and works when authenticated.
     */
    public function test_products_list_api()
    {
        // Unauthenticated check
        $this->getJson('/api/products')->assertStatus(401);

        $user = User::factory()->create();
        $token = $user->createToken('test-token')->plainTextToken;

        // Create sample category and products
        $category = Category::create(['name' => 'Tech']);
        Product::create([
            'name' => 'Phone',
            'sku' => 'PHN-01',
            'category_id' => $category->id,
            'price' => 500,
            'quantity' => 10,
            'status' => 'active',
        ]);

        $response = $this->withHeaders([
            'Authorization' => "Bearer {$token}"
        ])->getJson('/api/products');

        $response->assertStatus(200)
                 ->assertJsonFragment([
                     'sku' => 'PHN-01',
                     'name' => 'Phone'
                 ]);
    }

    /**
     * Test product creation with validation and stock movement.
     */
    public function test_product_creation_and_validation()
    {
        $user = User::factory()->create();
        $token = $user->createToken('test-token')->plainTextToken;
        $category = Category::create(['name' => 'Tech']);

        // 1. Validation error check (missing SKU and Price numeric check)
        $response = $this->withHeaders([
            'Authorization' => "Bearer {$token}"
        ])->postJson('/api/products', [
            'name' => 'Laptop',
            'category_id' => $category->id,
            'price' => 'invalid-price',
            'quantity' => 5,
            'status' => 'active',
        ]);

        $response->assertStatus(422)
                 ->assertJsonValidationErrors(['sku', 'price']);

        // 2. Success creation
        $response = $this->withHeaders([
            'Authorization' => "Bearer {$token}"
        ])->postJson('/api/products', [
            'name' => 'Laptop',
            'sku' => 'LAP-100',
            'category_id' => $category->id,
            'price' => 1200.50,
            'quantity' => 5,
            'status' => 'active',
        ]);

        $response->assertStatus(201);
        $this->assertDatabaseHas('products', [
            'sku' => 'LAP-100',
            'quantity' => 5
        ]);

        // Check stock movement is logged
        $product = Product::where('sku', 'LAP-100')->first();
        $this->assertDatabaseHas('stock_movements', [
            'product_id' => $product->id,
            'type' => 'in',
            'quantity' => 5
        ]);
    }

    /**
     * Test product soft delete.
     */
    public function test_product_soft_delete()
    {
        $user = User::factory()->create();
        $token = $user->createToken('test-token')->plainTextToken;
        $category = Category::create(['name' => 'Tech']);
        $product = Product::create([
            'name' => 'Tablet',
            'sku' => 'TAB-01',
            'category_id' => $category->id,
            'price' => 300,
            'quantity' => 20,
            'status' => 'active',
        ]);

        $this->withHeaders([
            'Authorization' => "Bearer {$token}"
        ])->deleteJson("/api/products/{$product->id}")
          ->assertStatus(200);

        // Verify product is soft deleted (exists in DB but has deleted_at timestamp)
        $this->assertSoftDeleted('products', ['id' => $product->id]);
    }

    /**
     * Test Stock In and Stock Out API including negative boundary checks.
     */
    public function test_stock_adjustments_and_boundaries()
    {
        $user = User::factory()->create();
        $token = $user->createToken('test-token')->plainTextToken;
        $category = Category::create(['name' => 'Tech']);
        $product = Product::create([
            'name' => 'Monitor',
            'sku' => 'MON-01',
            'category_id' => $category->id,
            'price' => 150,
            'quantity' => 10,
            'status' => 'active',
        ]);

        // 1. Test Stock In
        $response = $this->withHeaders([
            'Authorization' => "Bearer {$token}"
        ])->postJson('/api/stock/in', [
            'product_id' => $product->id,
            'quantity' => 5,
            'reference' => 'Received shipment',
        ]);

        $response->assertStatus(200);
        $this->assertEquals(15, $product->fresh()->quantity);
        $this->assertDatabaseHas('stock_movements', [
            'product_id' => $product->id,
            'type' => 'in',
            'quantity' => 5,
            'reference' => 'Received shipment'
        ]);

        // 2. Test Stock Out Success
        $response = $this->withHeaders([
            'Authorization' => "Bearer {$token}"
        ])->postJson('/api/stock/out', [
            'product_id' => $product->id,
            'quantity' => 8,
            'reference' => 'Customer order',
        ]);

        $response->assertStatus(200);
        $this->assertEquals(7, $product->fresh()->quantity);

        // 3. Test Stock Out Boundary Failure (Prevent going below zero)
        $response = $this->withHeaders([
            'Authorization' => "Bearer {$token}"
        ])->postJson('/api/stock/out', [
            'product_id' => $product->id,
            'quantity' => 10, // Exceeds current stock (7)
            'reference' => 'Invalid sale',
        ]);

        $response->assertStatus(400)
                 ->assertJsonFragment([
                     'message' => 'Insufficient stock. Current stock is 7, cannot decrease by 10.'
                 ]);

        // Verify quantity remains unchanged (7)
        $this->assertEquals(7, $product->fresh()->quantity);
    }
}
