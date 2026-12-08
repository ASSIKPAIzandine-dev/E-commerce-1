<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ProductRequest;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
            'category' => ['nullable', 'integer', 'exists:categories,id'],
            'status' => ['nullable', 'in:active,inactive'],
            'stock' => ['nullable', 'in:low,out'],
        ]);

        $products = Product::query()
            ->with('category')
            ->withCount('reviews')
            ->withAvg('reviews', 'rating')
            ->when($filters['q'] ?? null, fn ($query, string $term) => $query->search($term))
            ->when($filters['category'] ?? null, fn ($query, string $categoryId) => $query->where('category_id', $categoryId))
            ->when($filters['status'] ?? null, fn ($query, string $status) => $query->where('is_active', $status === 'active'))
            ->when(($filters['stock'] ?? null) === 'low', fn ($query) => $query->whereBetween('stock', [1, 10]))
            ->when(($filters['stock'] ?? null) === 'out', fn ($query) => $query->where('stock', 0))
            ->latest()
            ->paginate(12)
            ->withQueryString();

        return view('admin.products.index', [
            'products' => $products,
            'categories' => Category::query()->orderBy('name')->get(),
            'filters' => $filters,
        ]);
    }

    public function create(): View
    {
        return view('admin.products.create', [
            'product' => new Product,
            'categories' => Category::query()->orderBy('name')->get(),
        ]);
    }

    public function store(ProductRequest $request): RedirectResponse
    {
        $data = $this->prepareData($request);

        Product::query()->create($data);

        return redirect()
            ->route('admin.products.index')
            ->with('success', 'Le produit a été créé.');
    }

    public function edit(Product $product): View
    {
        return view('admin.products.edit', [
            'product' => $product,
            'categories' => Category::query()->orderBy('name')->get(),
        ]);
    }

    public function update(ProductRequest $request, Product $product): RedirectResponse
    {
        $data = $this->prepareData($request, $product);

        $product->update($data);

        return redirect()
            ->route('admin.products.index')
            ->with('success', 'Le produit a été mis à jour.');
    }

    public function destroy(Product $product): RedirectResponse
    {
        $product->delete();

        return redirect()
            ->route('admin.products.index')
            ->with('success', 'Le produit a été supprimé.');
    }

    /**
     * @return array<string, mixed>
     */
    private function prepareData(ProductRequest $request, ?Product $product = null): array
    {
        $validated = $request->validated();
        $data = Arr::except($validated, ['image']);

        $data['slug'] = $this->uniqueSlug(
            $validated['slug'] ?? $product?->slug ?? $validated['name'],
            $product,
        );

        $data['is_featured'] = $request->boolean('is_featured');
        $data['is_active'] = $request->boolean('is_active');
        $data['badge'] = $validated['badge'] ?: null;
        $data['short_description'] = $validated['short_description'] ?? null;
        $data['description'] = $validated['description'] ?? null;

        if ($request->hasFile('image')) {
            $data['image'] = $this->storeImage($request);
        }

        return $data;
    }

    private function uniqueSlug(string $value, ?Product $product = null): string
    {
        $base = Str::slug($value) ?: 'produit';
        $slug = $base;
        $suffix = 2;

        while (Product::query()
            ->where('slug', $slug)
            ->when($product, fn ($query) => $query->whereKeyNot($product->id))
            ->exists()) {
            $slug = $base.'-'.$suffix;
            $suffix++;
        }

        return $slug;
    }

    private function storeImage(ProductRequest $request): string
    {
        $file = $request->file('image');
        $filename = Str::slug($request->string('name')->toString()).'-'.Str::lower(Str::random(6)).'.'.$file->guessExtension();

        $file->move(public_path('images/products'), $filename);

        return 'images/products/'.$filename;
    }
}
