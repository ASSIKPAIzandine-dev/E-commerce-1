<?php

namespace Tests\Feature;

use App\Mail\OrderPaymentMail;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class CheckoutTest extends TestCase
{
    use RefreshDatabase;

    public function test_checkout_page_lists_african_delivery_cities(): void
    {
        $product = Product::factory()->create();

        $this->withSession(['cart.items' => [$product->id => 1]])
            ->get('/commande')
            ->assertOk()
            ->assertSee('Lomé')
            ->assertSee('Porto-Novo')
            ->assertSee('Yamoussoukro')
            ->assertSee('Ouagadougou')
            ->assertSee('Accra')
            ->assertSee('Dakar');
    }

    public function test_an_admin_can_place_an_order_with_an_african_city(): void
    {
        Mail::fake();

        $admin = User::factory()->admin()->create();
        $product = Product::factory()->create([
            'price' => 10000,
            'stock' => 5,
            'is_active' => true,
        ]);

        $this->actingAs($admin);
        $response = $this->withSession(['cart.items' => [$product->id => 2]])
            ->post('/commande', [
                'customer_name' => 'Awa Kponvi',
                'customer_email' => 'awa@example.com',
                'customer_phone' => '+228 90 00 00 00',
                'shipping_address' => '12 rue du Commerce',
                'shipping_city' => 'Lomé',
                'shipping_zip' => '00228',
                'shipping_country' => 'Togo',
                'payment_method' => 'mobile_money',
            ]);

        $response->assertRedirect();

        $order = Order::query()->firstOrFail();

        $this->assertSame('Lomé', $order->shipping_city);
        $this->assertSame('Togo', $order->shipping_country);
        $this->assertSame('mobile_money', $order->payment_method);
        $this->assertSame(2, (int) $order->items()->sum('quantity'));
        $this->assertSame(3, $product->fresh()->stock);
        $this->assertSame(0, session('cart.items') === null ? 0 : count(session('cart.items')));

        Mail::assertSent(OrderPaymentMail::class);
    }

    public function test_an_unknown_city_is_rejected(): void
    {
        $product = Product::factory()->create(['stock' => 3]);

        $this->withSession(['cart.items' => [$product->id => 1]])
            ->post('/commande', [
                'customer_name' => 'Awa Kponvi',
                'customer_email' => 'awa@example.com',
                'shipping_address' => '12 rue du Commerce',
                'shipping_city' => 'Paris',
                'shipping_zip' => '75015',
                'shipping_country' => 'France',
                'payment_method' => 'card',
            ])
            ->assertSessionHasErrors(['shipping_city', 'shipping_country']);

        $this->assertDatabaseCount('orders', 0);
    }
}
