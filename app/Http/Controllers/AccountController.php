<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class AccountController extends Controller
{
    public function index(): View
    {
        $user = auth()->user();

        $ordersCount = $user->orders()->count();
        $totalSpent = (float) $user->orders()->where('status', '!=', 'cancelled')->sum('total');
        $pendingOrders = $user->orders()->whereIn('status', ['pending', 'processing', 'shipped'])->count();
        $recentOrders = $user->orders()->withCount('items')->latest()->take(4)->get();

        return view('account.index', [
            'user' => $user,
            'ordersCount' => $ordersCount,
            'totalSpent' => $totalSpent,
            'pendingOrders' => $pendingOrders,
            'recentOrders' => $recentOrders,
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $user = $request->user();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
            'phone' => ['nullable', 'string', 'max:32'],
            'current_password' => ['nullable', 'required_with:password', 'current_password'],
            'password' => ['nullable', 'confirmed', Password::min(8)],
        ]);

        $user->name = $validated['name'];
        $user->email = $validated['email'];
        $user->phone = $validated['phone'] ?? null;

        if (! empty($validated['password'])) {
            $user->password = $validated['password'];
        }

        $user->save();

        return back()->with('success', 'Vos informations ont été mises à jour.');
    }

    public function orders(): View
    {
        $orders = auth()->user()
            ->orders()
            ->withCount('items')
            ->latest()
            ->paginate(10);

        return view('account.orders.index', [
            'orders' => $orders,
        ]);
    }

    public function order(Order $order): View
    {
        abort_unless($order->user_id === auth()->id(), 403);

        $order->load(['items.product']);

        return view('account.orders.show', [
            'order' => $order,
        ]);
    }
}
