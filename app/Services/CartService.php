<?php

namespace App\Services;

use App\Models\Product;
use App\Support\Settings;
use Illuminate\Support\Collection;

final class CartService
{
    private const ITEMS_KEY = 'cart.items';

    private const PROMO_KEY = 'cart.promo';

    /**
     * @var array<string, float>
     */
    public const PROMOS = [
        'BIENVENUE10' => 0.10,
        'LARAVEL20' => 0.20,
    ];

    /**
     * @return array<int, int>
     */
    public function rawItems(): array
    {
        /** @var array<int, int> $items */
        $items = session()->get(self::ITEMS_KEY, []);

        return $items;
    }

    public function add(Product $product, int $quantity = 1): void
    {
        if (! $product->is_active || $product->stock < 1) {
            return;
        }

        $items = $this->rawItems();
        $current = (int) ($items[$product->id] ?? 0);
        $requested = $current + max(1, $quantity);

        $items[$product->id] = min($requested, $product->stock);

        session()->put(self::ITEMS_KEY, $items);
    }

    public function update(Product $product, int $quantity): void
    {
        if ($quantity < 1) {
            $this->remove($product);

            return;
        }

        $items = $this->rawItems();

        if (! array_key_exists($product->id, $items)) {
            return;
        }

        $items[$product->id] = min($quantity, max(1, $product->stock));

        session()->put(self::ITEMS_KEY, $items);
    }

    public function remove(Product $product): void
    {
        $items = $this->rawItems();
        unset($items[$product->id]);

        session()->put(self::ITEMS_KEY, $items);
    }

    public function clear(): void
    {
        session()->forget([self::ITEMS_KEY, self::PROMO_KEY]);
    }

    public function count(): int
    {
        return (int) collect($this->rawItems())->sum();
    }

    /**
     * @return Collection<int, array{product: Product, quantity: int, line_total: float}>
     */
    public function items(): Collection
    {
        $rawItems = $this->rawItems();

        if ($rawItems === []) {
            return collect();
        }

        $products = Product::query()
            ->whereIn('id', array_keys($rawItems))
            ->get()
            ->keyBy('id');

        return collect($rawItems)
            ->map(function (int $quantity, int $productId) use ($products): ?array {
                $product = $products->get($productId);

                if (! $product) {
                    return null;
                }

                return [
                    'product' => $product,
                    'quantity' => $quantity,
                    'line_total' => round((float) $product->price * $quantity, 2),
                ];
            })
            ->filter()
            ->values();
    }

    public function subtotal(): float
    {
        return round((float) $this->items()->sum('line_total'), 2);
    }

    public function promoCode(): ?string
    {
        $code = session()->get(self::PROMO_KEY);

        return is_string($code) && array_key_exists($code, self::PROMOS) ? $code : null;
    }

    public function applyPromo(string $code): bool
    {
        $code = strtoupper(trim($code));

        if (! array_key_exists($code, self::PROMOS)) {
            return false;
        }

        session()->put(self::PROMO_KEY, $code);

        return true;
    }

    public function removePromo(): void
    {
        session()->forget(self::PROMO_KEY);
    }

    public function discount(): float
    {
        $code = $this->promoCode();

        if (! $code) {
            return 0.0;
        }

        return round($this->subtotal() * self::PROMOS[$code], 2);
    }

    public function shippingFee(): float
    {
        if ($this->items()->isEmpty()) {
            return 0.0;
        }

        $threshold = (float) Settings::get('free_shipping_threshold', '50000');

        if ($this->subtotal() >= $threshold) {
            return 0.0;
        }

        return (float) Settings::get('shipping_fee', '4500');
    }

    public function total(): float
    {
        return max(0, round($this->subtotal() + $this->shippingFee() - $this->discount(), 2));
    }

    /**
     * @return array{subtotal: float, shipping: float, discount: float, total: float, count: int, promo: string|null}
     */
    public function summary(): array
    {
        return [
            'subtotal' => $this->subtotal(),
            'shipping' => $this->shippingFee(),
            'discount' => $this->discount(),
            'total' => $this->total(),
            'count' => $this->count(),
            'promo' => $this->promoCode(),
        ];
    }
}
