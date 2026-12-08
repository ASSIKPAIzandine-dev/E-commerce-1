<?php

namespace App\Http\Controllers;

use App\Http\Requests\ReviewRequest;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;

class ReviewController extends Controller
{
    public function store(ReviewRequest $request, Product $product): RedirectResponse
    {
        $validated = $request->validated();

        $product->reviews()->create([
            'user_id' => $request->user()->id,
            'author_name' => $request->user()->name,
            'rating' => $validated['rating'],
            'comment' => $validated['comment'],
            'is_approved' => true,
        ]);

        return redirect()
            ->to(route('products.show', $product).'#avis')
            ->with('success', 'Merci, votre avis a bien été publié.');
    }
}
