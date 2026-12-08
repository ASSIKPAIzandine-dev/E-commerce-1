<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Contracts\View\View;

class ProductController extends Controller
{
    public function show(Product $product): View
    {
        abort_unless($product->is_active, 404);

        $product->load('category');

        $reviews = $product->reviews()
            ->approved()
            ->with('user')
            ->latest()
            ->take(8)
            ->get();

        $reviewsCount = $product->reviews()->approved()->count();
        $averageRating = round((float) $product->reviews()->approved()->avg('rating'), 1);

        $relatedProducts = Product::query()
            ->active()
            ->where('category_id', $product->category_id)
            ->whereKeyNot($product->id)
            ->with('category')
            ->withAvg('reviews', 'rating')
            ->withCount('reviews')
            ->take(4)
            ->get();

        return view('product.show', [
            'product' => $product,
            'reviews' => $reviews,
            'reviewsCount' => $reviewsCount,
            'averageRating' => $averageRating,
            'relatedProducts' => $relatedProducts,
        ]);
    }
}
