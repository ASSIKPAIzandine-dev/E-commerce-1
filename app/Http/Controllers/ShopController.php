<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class ShopController extends Controller
{
    public function index(Request $request, ?Category $category = null): View
    {
        $filters = $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
            'sort' => ['nullable', 'in:newest,price_asc,price_desc,name,popular'],
            'min' => ['nullable', 'numeric', 'min:0'],
            'max' => ['nullable', 'numeric', 'min:0'],
        ]);

        $query = Product::query()
            ->active()
            ->with('category')
            ->withAvg('reviews', 'rating')
            ->withCount('reviews');

        if ($category instanceof Category) {
            $query->whereBelongsTo($category);
        }

        if (! empty($filters['q'])) {
            $query->search($filters['q']);
        }

        if (isset($filters['min'])) {
            $query->where('price', '>=', $filters['min']);
        }

        if (isset($filters['max'])) {
            $query->where('price', '<=', $filters['max']);
        }

        match ($filters['sort'] ?? 'newest') {
            'price_asc' => $query->orderBy('price'),
            'price_desc' => $query->orderByDesc('price'),
            'name' => $query->orderBy('name'),
            'popular' => $query->orderByDesc('reviews_count'),
            default => $query->latest(),
        };

        $products = $query->paginate(12)->withQueryString();

        $categories = Category::query()
            ->active()
            ->withCount(['products' => fn ($query) => $query->active()])
            ->orderBy('name')
            ->get();

        $priceBounds = Product::query()
            ->active()
            ->selectRaw('MIN(price) as min_price, MAX(price) as max_price')
            ->first();

        return view('shop.index', [
            'products' => $products,
            'categories' => $categories,
            'category' => $category,
            'filters' => $filters,
            'priceBounds' => $priceBounds,
        ]);
    }
}
