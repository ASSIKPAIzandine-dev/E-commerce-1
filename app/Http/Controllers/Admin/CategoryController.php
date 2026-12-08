<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\CategoryRequest;
use App\Models\Category;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Str;

class CategoryController extends Controller
{
    public function index(): View
    {
        $categories = Category::query()
            ->withCount('products')
            ->orderBy('name')
            ->get();

        return view('admin.categories.index', [
            'categories' => $categories,
        ]);
    }

    public function create(): View
    {
        return view('admin.categories.create', [
            'category' => new Category,
        ]);
    }

    public function store(CategoryRequest $request): RedirectResponse
    {
        Category::query()->create($this->prepareData($request));

        return redirect()
            ->route('admin.categories.index')
            ->with('success', 'La catégorie a été créée.');
    }

    public function edit(Category $category): View
    {
        return view('admin.categories.edit', [
            'category' => $category,
        ]);
    }

    public function update(CategoryRequest $request, Category $category): RedirectResponse
    {
        $category->update($this->prepareData($request, $category));

        return redirect()
            ->route('admin.categories.index')
            ->with('success', 'La catégorie a été mise à jour.');
    }

    public function destroy(Category $category): RedirectResponse
    {
        if ($category->products()->exists()) {
            return redirect()
                ->route('admin.categories.index')
                ->with('error', 'Impossible de supprimer une catégorie qui contient encore des produits.');
        }

        $category->delete();

        return redirect()
            ->route('admin.categories.index')
            ->with('success', 'La catégorie a été supprimée.');
    }

    /**
     * @return array<string, mixed>
     */
    private function prepareData(CategoryRequest $request, ?Category $category = null): array
    {
        $validated = $request->validated();

        $data = [
            'name' => $validated['name'],
            'slug' => $this->uniqueSlug($validated['slug'] ?? $category?->slug ?? $validated['name'], $category),
            'description' => $validated['description'] ?? null,
            'is_active' => $request->boolean('is_active'),
        ];

        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $filename = Str::slug($request->string('name')->toString()).'-'.Str::lower(Str::random(6)).'.'.$file->guessExtension();

            $file->move(public_path('images/categories'), $filename);

            $data['image'] = 'images/categories/'.$filename;
        }

        return $data;
    }

    private function uniqueSlug(string $value, ?Category $category = null): string
    {
        $base = Str::slug($value) ?: 'categorie';
        $slug = $base;
        $suffix = 2;

        while (Category::query()
            ->where('slug', $slug)
            ->when($category, fn ($query) => $query->whereKeyNot($category->id))
            ->exists()) {
            $slug = $base.'-'.$suffix;
            $suffix++;
        }

        return $slug;
    }
}
