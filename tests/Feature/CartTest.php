<?php

namespace Tests\Feature;

use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CartTest extends TestCase
{
    use RefreshDatabase;

    public function test_adding_a_product_with_ajax_updates_the_cart_count(): void
    {
        $product = Product::factory()->create(['stock' => 10]);

        $this->postJson(route('cart.add', $product), ['quantity' => 2])
            ->assertOk()
            ->assertJson([
                'success' => true,
                'cart_count' => 2,
            ]);

        $this->assertSame([$product->id => 2], session('cart.items'));
    }

    public function test_updating_a_quantity_with_ajax_returns_the_refreshed_cart_markup(): void
    {
        $product = Product::factory()->create(['stock' => 10]);

        $this->withSession(['cart.items' => [$product->id => 1]])
            ->patchJson(route('cart.update', $product), [
                'quantity' => 3,
                'with_cart_html' => 1,
            ])
            ->assertOk()
            ->assertJsonPath('cart_count', 3)
            ->assertJsonStructure(['cart_html', 'summary', 'message']);
    }

    public function test_removing_a_product_with_ajax_returns_an_empty_cart(): void
    {
        $product = Product::factory()->create(['stock' => 10]);

        $this->withSession(['cart.items' => [$product->id => 1]])
            ->deleteJson(route('cart.remove', $product))
            ->assertOk()
            ->assertJson([
                'success' => true,
                'cart_count' => 0,
            ]);
    }

    public function test_an_invalid_promo_code_returns_a_json_error(): void
    {
        $product = Product::factory()->create(['stock' => 10]);

        $this->withSession(['cart.items' => [$product->id => 1]])
            ->postJson(route('cart.promo'), ['code' => 'INCONNU'])
            ->assertStatus(422)
            ->assertJson([
                'success' => false,
            ]);
    }
}
