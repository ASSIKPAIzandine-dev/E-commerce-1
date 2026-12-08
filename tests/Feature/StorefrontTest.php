<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StorefrontTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_page_renders_the_brand(): void
    {
        $this->get('/')->assertOk()->assertSee('E-Commerce');
    }

    public function test_shop_page_renders_the_catalog(): void
    {
        $this->get('/boutique')->assertOk()->assertSee('Toute la boutique');
    }

    public function test_category_page_renders_a_collection(): void
    {
        $category = Category::factory()->create(['slug' => 'mode']);

        $this->get('/boutique/'.$category->slug)->assertOk();
    }

    public function test_product_page_renders_a_product(): void
    {
        $product = Product::factory()->create(['slug' => 'sneakers-eclat-blanc', 'is_active' => true]);

        $this->get('/produit/'.$product->slug)->assertOk();
    }

    public function test_cart_page_renders_for_guests(): void
    {
        $this->get('/panier')->assertOk()->assertSee('Votre panier est vide');
    }

    public function test_checkout_redirects_guests_to_the_cart_when_empty(): void
    {
        $this->get('/commande')->assertRedirect(route('cart.index'));
    }
}
