<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Order;
use App\Models\PaymentSubmission;
use App\Models\Product;
use App\Models\User;
use App\Services\OrderService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminAccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_customer_cannot_access_admin(): void
    {
        $user = User::factory()->create(['role' => 'customer']);

        $this->actingAs($user)
            ->get(route('admin.dashboard'))
            ->assertForbidden();
    }

    public function test_admin_can_access_dashboard(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->get(route('admin.dashboard'))
            ->assertOk();
    }

    public function test_payment_verification_marks_order_paid(): void
    {
        $admin = User::factory()->admin()->create();
        $customer = User::factory()->create(['role' => 'customer']);
        $category = Category::create(['name' => 'Gadgets', 'slug' => 'gadgets', 'is_active' => true]);
        $product = Product::create([
            'category_id' => $category->id,
            'name' => 'Gadget',
            'slug' => 'gadget',
            'description' => 'Desc',
            'price' => 500,
            'stock' => 3,
            'is_active' => true,
        ]);

        $order = Order::create([
            'user_id' => $customer->id,
            'status' => 'pending',
            'payment_method' => 'bkash',
            'payment_status' => 'pending',
            'subtotal' => 500,
            'shipping_fee' => 50,
            'total' => 550,
            'shipping_name' => 'A',
            'shipping_phone' => '01',
            'shipping_address' => 'Addr',
            'shipping_city' => 'Dhaka',
            'shipping_postal_code' => '1200',
        ]);
        $order->items()->create([
            'product_id' => $product->id,
            'name' => $product->name,
            'price' => 500,
            'quantity' => 1,
        ]);
        $payment = PaymentSubmission::create([
            'order_id' => $order->id,
            'method' => 'bkash',
            'reference' => 'TXN1',
            'status' => 'pending',
        ]);

        $this->actingAs($admin)
            ->post(route('admin.payments.verify', $payment))
            ->assertRedirect();

        $this->assertSame('paid', $order->fresh()->payment_status);
        $this->assertSame('confirmed', $order->fresh()->status);
        $this->assertSame('verified', $payment->fresh()->status);
    }

    public function test_cancel_restocks_once(): void
    {
        $customer = User::factory()->create(['role' => 'customer']);
        $category = Category::create(['name' => 'Fashion', 'slug' => 'fashion', 'is_active' => true]);
        $product = Product::create([
            'category_id' => $category->id,
            'name' => 'Belt',
            'slug' => 'belt',
            'description' => 'Desc',
            'price' => 200,
            'stock' => 1,
            'is_active' => true,
        ]);

        $order = Order::create([
            'user_id' => $customer->id,
            'status' => 'pending',
            'payment_method' => 'cod',
            'payment_status' => 'pending',
            'subtotal' => 200,
            'shipping_fee' => 50,
            'total' => 250,
            'shipping_name' => 'A',
            'shipping_phone' => '01',
            'shipping_address' => 'Addr',
            'shipping_city' => 'Dhaka',
            'shipping_postal_code' => '1200',
            'stock_restored' => false,
        ]);
        $order->items()->create([
            'product_id' => $product->id,
            'name' => 'Belt',
            'price' => 200,
            'quantity' => 2,
        ]);

        $service = app(OrderService::class);
        $service->updateStatus($order, 'cancelled');
        $this->assertSame(3, $product->fresh()->stock);
        $this->assertTrue($order->fresh()->stock_restored);

        // Calling again with same status is a no-op and must not restock twice
        $service->updateStatus($order->fresh(), 'cancelled');
        $this->assertSame(3, $product->fresh()->stock);
    }
}
