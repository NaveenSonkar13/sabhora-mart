<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        // Show COD orders and only successfully paid online orders.
        $confirmedOrders = Order::query()
            ->where(function ($query) {
                $query->where('payment_method', 'cod')
                    ->orWhere(function ($onlineQuery) {
                        $onlineQuery->where('payment_method', 'online')
                            ->where('payment_status', 'paid');
                    });
            });

        $totalOrders = (clone $confirmedOrders)->count();

        $totalOrderValue = (float) (clone $confirmedOrders)->sum('total');

        $pendingOrders = (clone $confirmedOrders)
            ->where('order_status', 'pending')
            ->count();

        $totalProducts = count(config('products', []));

        $totalCustomers = User::where(
            'role',
            'customer'
        )->count();

        $recentOrders = (clone $confirmedOrders)
            ->latest()
            ->take(8)
            ->get();

        $statuses = [
            'processing' => [
                'label' => 'Processing',
                'color' => '#087447'
            ],
            'shipped' => [
                'label' => 'Shipped',
                'color' => '#51bd70'
            ],
            'delivered' => [
                'label' => 'Delivered',
                'color' => '#3789df'
            ],
            'pending' => [
                'label' => 'Pending',
                'color' => '#f0ae32'
            ],
            'cancelled' => [
                'label' => 'Cancelled',
                'color' => '#e34c4c'
            ],
        ];

        // Count statuses only for confirmed orders.
        $statusRows = (clone $confirmedOrders)
            ->select('order_status')
            ->selectRaw('COUNT(*) as aggregate')
            ->groupBy('order_status')
            ->pluck('aggregate', 'order_status');

        $statusCounts = [];
        $totalForChart = 0;

        foreach ($statuses as $key => $status) {
            $statusCounts[$key] = (int) (
                $statusRows[$key] ?? 0
            );

            $totalForChart += $statusCounts[$key];
        }

        $chartTotal = max(1, $totalForChart);

        $gradientParts = [];
        $angle = 0;

        foreach ($statuses as $key => $status) {
            $nextAngle = $angle + (
                $statusCounts[$key] / $chartTotal * 360
            );

            $gradientParts[] = $status['color']
                . ' ' . $angle . 'deg '
                . $nextAngle . 'deg';

            $angle = $nextAngle;
        }

        $today = now()->startOfDay();

        // Sales overview includes only confirmed orders.
        $salesRows = (clone $confirmedOrders)
            ->selectRaw(
                'DATE(created_at) as sale_date,
                 COUNT(*) as order_count,
                 SUM(total) as order_value'
            )
            ->whereBetween('created_at', [
                $today->copy()->subDays(6),
                $today->copy()->endOfDay()
            ])
            ->groupByRaw('DATE(created_at)')
            ->get()
            ->keyBy('sale_date');

        $salesData = collect(range(6, 0))->map(
            function ($daysAgo) use ($salesRows, $today) {
                $date = $today->copy()->subDays($daysAgo);

                $sale = $salesRows->get(
                    $date->toDateString()
                );

                return [
                    'label' => $date->format('M j'),
                    'revenue' => (float) (
                        $sale->order_value ?? 0
                    ),
                    'orders' => (int) (
                        $sale->order_count ?? 0
                    ),
                ];
            }
        );

        $maxRevenue = max(
            1,
            (float) $salesData->max('revenue')
        );

        // Top products are calculated only from confirmed orders.
        $topProducts = OrderItem::query()
            ->whereIn(
                'order_id',
                (clone $confirmedOrders)->select('id')
            )
            ->selectRaw(
                'product_name, SUM(quantity) as units_sold'
            )
            ->groupBy('product_name')
            ->orderByDesc('units_sold')
            ->take(5)
            ->get();

        return view('admin.dashboard', compact(
            'totalOrders',
            'totalOrderValue',
            'pendingOrders',
            'totalProducts',
            'totalCustomers',
            'recentOrders',
            'statuses',
            'statusCounts',
            'totalForChart',
            'gradientParts',
            'salesData',
            'maxRevenue',
            'topProducts'
        ));
    }
}
