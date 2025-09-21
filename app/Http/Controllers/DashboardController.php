<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function adminDashboard()
    {
        $stats = [
            'total_products' => Product::count(),
            'total_users' => User::count(),
            'total_categories' => Category::count(),
            'total_orders' => Order::count(),
            'today_sales' => Order::whereDate('created_at', today())->sum('order_amount'),
            'low_stock_products' => Product::where('stock', '<=', 5)->count(),
        ];

        $recent_orders = Order::with(['user', 'orderDetails.product'])
            ->latest()
            ->limit(5)
            ->get();

        return view('admin.dashboard', compact('stats', 'recent_orders'));
    }

    public function cashierDashboard()
    {
        $stats = [
            'today_orders' => Order::where('user_id', Auth::id())
                ->whereDate('created_at', today())
                ->count(),
            'today_sales' => Order::where('user_id', Auth::id())
                ->whereDate('created_at', today())
                ->sum('order_amount'),
            'available_products' => Product::where('is_active', true)
                ->where('stock', '>', 0)
                ->count(),
        ];

        $recent_orders = Order::with(['orderDetails.product'])
            ->where('user_id', Auth::id())
            ->latest()
            ->limit(5)
            ->get();

        return view('cashier.dashboard', compact('stats', 'recent_orders'));
    }

    public function managerDashboard()
    {
        $stats = [
            'total_products' => Product::count(),
            'total_orders' => Order::count(),
            'today_sales' => Order::whereDate('created_at', today())->sum('order_amount'),
            'month_sales' => Order::whereMonth('created_at', now()->month)
                ->whereYear('created_at', now()->year)
                ->sum('order_amount'),
            'low_stock_products' => Product::where('stock', '<=', 5)->count(),
        ];

        // Sales chart data for the last 7 days
        $sales_chart = Order::select(
            DB::raw('DATE(created_at) as date'),
            DB::raw('SUM(order_amount) as total')
        )
            ->whereDate('created_at', '>=', now()->subDays(7))
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        return view('manager.dashboard', compact('stats', 'sales_chart'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}