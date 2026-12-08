<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Carbon;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        $now = now();

        $monthStart = $now->copy()->startOfMonth();
        $monthEnd = $now->copy()->endOfMonth();
        $previousMonthStart = $now->copy()->subMonthNoOverflow()->startOfMonth();
        $previousMonthEnd = $now->copy()->subMonthNoOverflow()->endOfMonth();

        $revenueThisMonth = (float) Order::query()
            ->where('status', '!=', 'cancelled')
            ->whereBetween('created_at', [$monthStart, $monthEnd])
            ->sum('total');

        $revenuePreviousMonth = (float) Order::query()
            ->where('status', '!=', 'cancelled')
            ->whereBetween('created_at', [$previousMonthStart, $previousMonthEnd])
            ->sum('total');

        $ordersThisMonth = Order::query()->whereBetween('created_at', [$monthStart, $monthEnd])->count();
        $ordersPreviousMonth = Order::query()->whereBetween('created_at', [$previousMonthStart, $previousMonthEnd])->count();

        $newCustomersThisMonth = User::query()
            ->where('is_admin', false)
            ->whereBetween('created_at', [$monthStart, $monthEnd])
            ->count();

        $newCustomersPreviousMonth = User::query()
            ->where('is_admin', false)
            ->whereBetween('created_at', [$previousMonthStart, $previousMonthEnd])
            ->count();

        $averageOrderThisMonth = (float) Order::query()
            ->where('status', '!=', 'cancelled')
            ->whereBetween('created_at', [$monthStart, $monthEnd])
            ->avg('total');

        $averageOrderPreviousMonth = (float) Order::query()
            ->where('status', '!=', 'cancelled')
            ->whereBetween('created_at', [$previousMonthStart, $previousMonthEnd])
            ->avg('total');

        $stats = [
            'revenue' => [
                'value' => $revenueThisMonth,
                'trend' => $this->percentChange($revenueThisMonth, $revenuePreviousMonth),
                'sparkline' => $this->dailySeries(7)['revenue'],
            ],
            'orders' => [
                'value' => $ordersThisMonth,
                'trend' => $this->percentChange($ordersThisMonth, $ordersPreviousMonth),
                'sparkline' => $this->dailySeries(7)['orders'],
            ],
            'customers' => [
                'value' => $newCustomersThisMonth,
                'trend' => $this->percentChange($newCustomersThisMonth, $newCustomersPreviousMonth),
                'sparkline' => $this->dailySeries(7)['customers'],
            ],
            'average_order' => [
                'value' => $averageOrderThisMonth,
                'trend' => $this->percentChange($averageOrderThisMonth, $averageOrderPreviousMonth),
                'sparkline' => $this->dailySeries(7)['average'],
            ],
        ];

        $months = collect(range(11, 0))->map(fn (int $offset): Carbon => $now->copy()->subMonthsNoOverflow($offset));

        $revenueSeries = $months->map(fn (Carbon $month): float => (float) Order::query()
            ->where('status', '!=', 'cancelled')
            ->whereYear('created_at', $month->year)
            ->whereMonth('created_at', $month->month)
            ->sum('total'))->all();

        $orderSeries = $months->map(fn (Carbon $month): int => Order::query()
            ->whereYear('created_at', $month->year)
            ->whereMonth('created_at', $month->month)
            ->count())->all();

        $chart = [
            'labels' => $months->map(fn (Carbon $month): string => ucfirst($month->translatedFormat('M Y')))->all(),
            'revenue' => $revenueSeries,
            'orders' => $orderSeries,
        ];

        $statusCounts = Order::query()
            ->selectRaw('status, COUNT(*) as aggregate')
            ->groupBy('status')
            ->pluck('aggregate', 'status');

        $ordersByStatus = collect(Order::STATUSES)
            ->map(fn (string $label, string $status): array => [
                'status' => $status,
                'label' => $label,
                'count' => (int) ($statusCounts[$status] ?? 0),
            ])
            ->values();

        $topProducts = OrderItem::query()
            ->selectRaw('product_id, product_name, SUM(quantity) as sold, SUM(line_total) as revenue')
            ->groupBy('product_id', 'product_name')
            ->orderByDesc('sold')
            ->take(5)
            ->get();

        $productImages = Product::query()
            ->whereIn('id', $topProducts->pluck('product_id')->filter())
            ->pluck('image', 'id');

        $recentOrders = Order::query()->with('user')->latest()->take(6)->get();
        $recentCustomers = User::query()
            ->where('is_admin', false)
            ->withCount('orders')
            ->latest()
            ->take(5)
            ->get();

        $lowStockProducts = Product::query()
            ->active()
            ->where('stock', '<=', 10)
            ->orderBy('stock')
            ->take(5)
            ->get();

        $monthlyGoal = 30000.0;
        $goalProgress = $monthlyGoal > 0
            ? min(100, (int) round(($revenueThisMonth / $monthlyGoal) * 100))
            : 0;

        return view('admin.dashboard', [
            'stats' => $stats,
            'chart' => $chart,
            'ordersByStatus' => $ordersByStatus,
            'topProducts' => $topProducts,
            'productImages' => $productImages,
            'recentOrders' => $recentOrders,
            'recentCustomers' => $recentCustomers,
            'lowStockProducts' => $lowStockProducts,
            'pendingOrdersCount' => Order::query()->where('status', 'pending')->count(),
            'totalCustomers' => User::query()->where('is_admin', false)->count(),
            'totalOrders' => Order::query()->count(),
            'monthlyGoal' => $monthlyGoal,
            'goalProgress' => $goalProgress,
            'revenueThisMonth' => $revenueThisMonth,
        ]);
    }

    private function percentChange(float $current, float $previous): float
    {
        if ($previous <= 0) {
            return $current > 0 ? 100.0 : 0.0;
        }

        return round((($current - $previous) / $previous) * 100, 1);
    }

    /**
     * @return array{revenue: array<int, float>, orders: array<int, int>, customers: array<int, int>, average: array<int, float>}
     */
    private function dailySeries(int $days): array
    {
        $start = now()->subDays($days - 1)->startOfDay();

        $revenue = Order::query()
            ->where('status', '!=', 'cancelled')
            ->where('created_at', '>=', $start)
            ->selectRaw('DATE(created_at) as day, SUM(total) as aggregate')
            ->groupBy('day')
            ->pluck('aggregate', 'day');

        $orders = Order::query()
            ->where('created_at', '>=', $start)
            ->selectRaw('DATE(created_at) as day, COUNT(*) as aggregate')
            ->groupBy('day')
            ->pluck('aggregate', 'day');

        $customers = User::query()
            ->where('is_admin', false)
            ->where('created_at', '>=', $start)
            ->selectRaw('DATE(created_at) as day, COUNT(*) as aggregate')
            ->groupBy('day')
            ->pluck('aggregate', 'day');

        $dates = collect(range($days - 1, 0))->map(fn (int $offset): Carbon => now()->subDays($offset));

        $revenueSeries = $dates->map(fn (Carbon $date): float => round((float) ($revenue[$date->toDateString()] ?? 0), 2))->all();
        $ordersSeries = $dates->map(fn (Carbon $date): int => (int) ($orders[$date->toDateString()] ?? 0))->all();
        $customerSeries = $dates->map(fn (Carbon $date): int => (int) ($customers[$date->toDateString()] ?? 0))->all();

        $averageSeries = collect($revenueSeries)
            ->map(fn (float $value, int $index): float => $ordersSeries[$index] > 0
                ? round($value / $ordersSeries[$index], 2)
                : 0.0)
            ->all();

        return [
            'revenue' => $revenueSeries,
            'orders' => $ordersSeries,
            'customers' => $customerSeries,
            'average' => $averageSeries,
        ];
    }
}
