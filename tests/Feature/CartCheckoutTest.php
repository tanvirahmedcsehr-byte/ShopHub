<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use App\Services\CartService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CartCheckoutTest extends TestCase
{
    use RefreshDatabase;

    private function product(array $overrides = []): Product
    {
        $category = Category::query()->firstOrCreate(
            ['slug' => 'grocery'],
            ['name' => 'Grocery', 'is_active' => true],
        );

        return Product::create(array_merge([
            'category_id' => $category->id,
            'name' => 'Test Apple',
            'slug' => 'test-apple',
            'description' => 'Fresh apple',
            'price' => 100,
            'compare_price' => 120,
            'stock' => 10,
            'is_active' => true,
        ], $overrides));
    }

    public function test_guest_can_add_product_to_cart(): void
    {
        $product = $this->product();

        $response = $this->post(route('cart.store', $product->slug), ['quantity' => 2]);

        $response->assertRedirect(route('cart.index'));
        $this->assertDatabaseHas('cart_items', [
            'product_id' => $product->id,
            'quantity' => 2,
        ]);
    }

    public function test_cannot_add_more_than_stock(): void
    {
        $product = $this->product(['stock' => 1]);

        $response = $this->from(route('products.show', $product->slug))
            ->post(route('cart.store', $product->slug), ['quantity' => 5]);

        $response->assertRedirect();
        $response->assertSessionHas('error');
    }

    public function test_authenticated_checkout_creates_order_and_clears_cart(): void
    {
        $user = User::factory()->create(['role' => 'customer']);
        $product = $this->product(['stock' => 5]);

        $this->actingAs($user);
        app(CartService::class)->add($product, 2);

        $response = $this->post(route('checkout.store'), [
            'shipping_name' => 'Demo User',
            'shipping_phone' => '01700000000',
            'shipping_address' => 'Road 1',
            'shipping_city' => 'Dhaka',
            'shipping_postal_code' => '1200',
            'payment_method' => 'cod',
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('orders', [
            'user_id' => $user->id,
            'payment_method' => 'cod',
            'payment_status' => 'pending',
            'status' => 'pending',
        ]);
        $this->assertDatabaseHas('order_items', [
            'name' => 'Test Apple',
            'quantity' => 2,
        ]);
        $this->assertSame(3, $product->fresh()->stock);
        $this->assertDatabaseMissing('cart_items', ['product_id' => $product->id]);
    }

    public function test_bkash_checkout_creates_payment_submission(): void
    {
        $user = User::factory()->create(['role' => 'customer']);
        $product = $this->product();

        $this->actingAs($user);
        app(CartService::class)->add($product, 1);

        $this->post(route('checkout.store'), [
            'shipping_name' => 'Demo User',
            'shipping_phone' => '01700000000',
            'shipping_address' => 'Road 1',
            'shipping_city' => 'Dhaka',
            'shipping_postal_code' => '1200',
            'payment_method' => 'bkash',
            'payment_reference' => 'TXN123',
        ])->assertRedirect();

        $this->assertDatabaseHas('payment_submissions', [
            'method' => 'bkash',
            'reference' => 'TXN123',
            'status' => 'pending',
        ]);
    }

    public function test_customer_cannot_view_another_users_order(): void
    {
        $owner = User::factory()->create(['role' => 'customer']);
        $other = User::factory()->create(['role' => 'customer']);
        $product = $this->product();

        $this->actingAs($owner);
        app(CartService::class)->add($product, 1);
        $this->post(route('checkout.store'), [
            'shipping_name' => 'Owner',
            'shipping_phone' => '01700000000',
            'shipping_address' => 'Road 1',
            'shipping_city' => 'Dhaka',
            'shipping_postal_code' => '1200',
            'payment_method' => 'cod',
        ]);

        $orderId = $owner->orders()->first()->id;

        $this->actingAs($other)
            ->get(route('account.orders.show', $orderId))
            ->assertForbidden();
    }

    public function test_out_of_stock_product_cannot_be_added_to_the_cart(): void
    {
        $product = $this->product(['stock' => 0, 'slug' => 'sold-out-apple', 'name' => 'Sold Out Apple']);

        $this->from(route('products.show', $product->slug))
            ->post(route('cart.store', $product->slug), ['quantity' => 1])
            ->assertRedirect()
            ->assertSessionHas('error');

        $this->assertDatabaseMissing('cart_items', ['product_id' => $product->id]);
    }

    public function test_checkout_blocks_a_product_that_sells_out(): void
    {
        $user = User::factory()->create(['role' => 'customer']);
        $product = $this->product(['stock' => 1, 'slug' => 'last-apple', 'name' => 'Last Apple']);

        $this->actingAs($user);
        app(CartService::class)->add($product, 1);
        $product->update(['stock' => 0]);

        $this->from(route('checkout.create'))
            ->post(route('checkout.store'), [
                'shipping_name' => 'Demo User',
                'shipping_phone' => '01700000000',
                'shipping_address' => 'Road 1',
                'shipping_city' => 'Dhaka',
                'shipping_postal_code' => '1200',
                'payment_method' => 'cod',
            ])
            ->assertRedirect()
            ->assertSessionHas('error');

        $this->assertDatabaseCount('orders', 0);
    }

    public function test_cart_update_cannot_exceed_remaining_stock(): void
    {
        $user = User::factory()->create(['role' => 'customer']);
        $product = $this->product(['stock' => 2, 'slug' => 'two-apples', 'name' => 'Two Apples']);
        $this->actingAs($user)->post(route('cart.store', $product->slug), ['quantity' => 1]);

        $cartItemId = \App\Models\CartItem::query()->where('product_id', $product->id)->value('id');

        $this->from(route('cart.index'))
            ->patch(route('cart.update', $cartItemId), ['quantity' => 5])
            ->assertRedirect()
            ->assertSessionHas('error');

        $this->assertSame(1, \App\Models\CartItem::query()->find($cartItemId)->quantity);
        $this->assertSame(2, $product->fresh()->stock);
    }

    public function test_shop_stock_filter_shows_only_out_of_stock_products(): void
    {
        $this->product(['stock' => 12, 'slug' => 'available-rice', 'name' => 'Available Rice']);
        $this->product(['stock' => 0, 'slug' => 'missing-oil', 'name' => 'Missing Oil']);

        $this->get(route('shop.index', ['stock' => 'out']))
            ->assertOk()
            ->assertSee('Missing Oil')
            ->assertDontSee('Available Rice');
    }
}
