<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Services\CartService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;

class CartController extends Controller
{
    public function __construct(private readonly CartService $cart) {}

    public function index(): View
    {
        return view('cart.index', $this->cartViewData());
    }

    public function add(Request $request, Product $product): RedirectResponse|JsonResponse
    {
        $validated = $request->validate([
            'quantity' => ['nullable', 'integer', 'min:1', 'max:99'],
        ]);

        if (! $product->is_active || ! $product->isInStock) {
            return $this->respondWithCart($request, 'Ce produit n’est momentanément plus disponible.', true);
        }

        $this->cart->add($product, (int) ($validated['quantity'] ?? 1));

        return $this->respondWithCart($request, '« '.$product->name.' » a été ajouté à votre panier.');
    }

    public function update(Request $request, Product $product): RedirectResponse|JsonResponse
    {
        $validated = $request->validate([
            'quantity' => ['required', 'integer', 'min:0', 'max:99'],
        ]);

        if ((int) $validated['quantity'] === 0) {
            $this->cart->remove($product);

            return $this->respondWithCart($request, 'Article retiré du panier.', false, 'cart.index');
        }

        $this->cart->update($product, (int) $validated['quantity']);

        return $this->respondWithCart($request, 'Panier mis à jour.', false, 'cart.index');
    }

    public function remove(Request $request, Product $product): RedirectResponse|JsonResponse
    {
        $this->cart->remove($product);

        return $this->respondWithCart($request, 'Article retiré du panier.', false, 'cart.index');
    }

    public function applyPromo(Request $request): RedirectResponse|JsonResponse
    {
        $validated = $request->validate([
            'code' => ['required', 'string', 'max:50'],
        ]);

        if (! $this->cart->applyPromo($validated['code'])) {
            return $this->respondWithCart($request, 'Ce code promotionnel n’est pas valide.', true);
        }

        return $this->respondWithCart($request, 'Code promotionnel appliqué.');
    }

    public function removePromo(Request $request): RedirectResponse|JsonResponse
    {
        $this->cart->removePromo();

        return $this->respondWithCart($request, 'Code promotionnel retiré.');
    }

    /**
     * @return array{items: Collection<int, array{product: Product, quantity: int, line_total: float}>, summary: array{subtotal: float, shipping: float, discount: float, total: float, count: int, promo: string|null}, recommended: Collection<int, Product>}
     */
    private function cartViewData(): array
    {
        $recommended = Product::query()
            ->active()
            ->with('category')
            ->withAvg('reviews', 'rating')
            ->withCount('reviews')
            ->inRandomOrder()
            ->take(3)
            ->get();

        return [
            'items' => $this->cart->items(),
            'summary' => $this->cart->summary(),
            'recommended' => $recommended,
        ];
    }

    private function respondWithCart(
        Request $request,
        string $message,
        bool $isError = false,
        ?string $redirectRoute = null,
    ): RedirectResponse|JsonResponse {
        if ($request->expectsJson()) {
            $payload = [
                'success' => ! $isError,
                'message' => $message,
                'cart_count' => $this->cart->count(),
                'summary' => $this->cart->summary(),
            ];

            if ($request->boolean('with_cart_html')) {
                $payload['cart_html'] = view('cart._content', $this->cartViewData())->render();
            }

            return response()->json($payload, $isError ? 422 : 200);
        }

        $response = $redirectRoute ? redirect()->route($redirectRoute) : back();

        return $response->with($isError ? 'error' : 'success', $message);
    }
}
