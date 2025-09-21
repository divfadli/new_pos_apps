<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function sales(Request $request)
    {
        $period = $request->get('period', 'daily');
        $date = $request->get('date', now()->format('Y-m-d'));

        $query = Order::with(['orderDetails.product', 'user']);

        switch ($period) {
            case 'daily':
                $query->whereDate('order_date', $date);
                break;
            case 'weekly':
                $startOfWeek = Carbon::parse($date)->startOfWeek();
                $endOfWeek = Carbon::parse($date)->endOfWeek();
                $query->whereBetween('order_date', [$startOfWeek, $endOfWeek]);
                break;
            case 'monthly':
                $query->whereMonth('order_date', Carbon::parse($date)->month)
                    ->whereYear('order_date', Carbon::parse($date)->year);
                break;
        }

        $orders = $query->latest()->get();

        $stats = [
            'total_orders' => $orders->count(),
            'total_sales' => $orders->sum('order_amount'),
            'total_items' => $orders->sum(function ($order) {
                return $order->orderDetails->sum('qty');
            }),
            'average_order' => $orders->count() > 0 ? $orders->avg('order_amount') : 0,
        ];

        // Top selling products
        $topProducts = DB::table('order_details')
            ->join('orders', 'order_details.order_id', '=', 'orders.id')
            ->join('products', 'order_details.product_id', '=', 'products.id')
            ->whereIn('orders.id', $orders->pluck('id'))
            ->select(
                'products.product_name',
                DB::raw('SUM(order_details.qty) as total_qty'),
                DB::raw('SUM(order_details.order_subtotal) as total_revenue')
            )
            ->groupBy('products.id', 'products.product_name')
            ->orderByDesc('total_qty')
            ->limit(5)
            ->get();

        return view('reports.sales', compact('orders', 'stats', 'topProducts', 'period', 'date'));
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