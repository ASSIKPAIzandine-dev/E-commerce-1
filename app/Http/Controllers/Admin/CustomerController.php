<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
        ]);

        $customers = User::query()
            ->where('is_admin', false)
            ->when($filters['q'] ?? null, function ($query, string $term): void {
                $query->where(function ($query) use ($term): void {
                    $query->where('name', 'like', "%{$term}%")
                        ->orWhere('email', 'like', "%{$term}%")
                        ->orWhere('phone', 'like', "%{$term}%");
                });
            })
            ->withCount('orders')
            ->withSum('orders', 'total')
            ->latest()
            ->paginate(12)
            ->withQueryString();

        return view('admin.customers.index', [
            'customers' => $customers,
            'filters' => $filters,
        ]);
    }

    public function show(User $customer): View
    {
        abort_if($customer->is_admin, 404);

        $customer->loadCount('orders');
        $customer->loadSum('orders', 'total');

        $orders = $customer->orders()
            ->withCount('items')
            ->latest()
            ->paginate(10);

        $averageOrder = (float) $customer->orders()
            ->where('status', '!=', 'cancelled')
            ->avg('total');

        $lastOrder = $customer->orders()->latest()->first();

        return view('admin.customers.show', [
            'customer' => $customer,
            'orders' => $orders,
            'averageOrder' => $averageOrder,
            'lastOrder' => $lastOrder,
        ]);
    }
}
