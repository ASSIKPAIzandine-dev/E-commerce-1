<?php

namespace App\Http\Controllers;

use App\Http\Requests\CheckoutRequest;
use App\Mail\OrderPaymentMail;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use App\Services\CartService;
use App\Support\AfricanCities;
use App\Support\Settings;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\URL;
use Illuminate\Validation\ValidationException;

class CheckoutController extends Controller
{
    public function index(CartService $cart): View|RedirectResponse
    {
        if ($cart->items()->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Votre panier est vide.');
        }

        return view('checkout.index', [
            'items' => $cart->items(),
            'summary' => $cart->summary(),
            'citiesByCountry' => AfricanCities::grouped(),
            'countries' => AfricanCities::countries(),
        ]);
    }

    public function store(CheckoutRequest $request, CartService $cart): RedirectResponse
    {
        if (! auth()->check()) {
            return redirect()->route('login')->with('email', $request->customer_email ?? '');
        }

        $items = $cart->items();

        if ($items->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Votre panier est vide.');
        }

        $data = $request->validated();
        $summary = $cart->summary();

        $order = DB::transaction(function () use ($data, $items, $summary, $cart): Order {
            $order = Order::query()->create([
                'user_id' => auth()->id(),
                'order_number' => $this->generateOrderNumber(),
                'customer_name' => $data['customer_name'],
                'customer_email' => $data['customer_email'],
                'customer_phone' => $data['customer_phone'] ?? null,
                'shipping_address' => $data['shipping_address'],
                'shipping_city' => $data['shipping_city'],
                'shipping_zip' => $data['shipping_zip'],
                'shipping_country' => $data['shipping_country'],
                'notes' => $data['notes'] ?? null,
                'status' => 'pending',
                'payment_status' => $data['payment_method'] === 'cod' ? 'pending' : 'paid',
                'payment_method' => $data['payment_method'],
                'subtotal' => $summary['subtotal'],
                'shipping_fee' => $summary['shipping'],
                'discount' => $summary['discount'],
                'total' => $summary['total'],
            ]);

            foreach ($items as $item) {
                $product = Product::query()->lockForUpdate()->find($item['product']->id);

                if (! $product || ! $product->is_active || $product->stock < $item['quantity']) {
                    throw ValidationException::withMessages([
                        'cart' => 'Stock insuffisant pour « '.$item['product']->name.' ».',
                    ]);
                }

                $lineTotal = round((float) $product->price * $item['quantity'], 2);

                $order->items()->create([
                    'product_id' => $product->id,
                    'product_name' => $product->name,
                    'product_sku' => $product->sku,
                    'unit_price' => $product->price,
                    'quantity' => $item['quantity'],
                    'line_total' => $lineTotal,
                ]);

                $product->decrement('stock', $item['quantity']);
            }

            $cart->clear();

            return $order;
        });

        $order->load('items.product');

        $recipient = User::query()->where('is_admin', true)->value('email') ?? Settings::get('store_email');

        Mail::to($recipient)->send(new OrderPaymentMail($order));

        return redirect()->to(URL::temporarySignedRoute(
            'checkout.confirmation',
            now()->addDay(),
            ['order' => $order],
        ));
    }

    public function confirmation(Order $order): View
    {
        $order->load('items.product');

        return view('checkout.confirmation', [
            'order' => $order,
        ]);
    }

    private function generateOrderNumber(): string
    {
        do {
            $number = 'LS-'.now()->format('Y').'-'.str_pad((string) random_int(1, 9999), 4, '0', STR_PAD_LEFT);
        } while (Order::query()->where('order_number', $number)->exists());

        return $number;
    }
}
