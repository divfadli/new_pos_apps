@extends('layouts.app')

@section('title', 'Dashboard Kasir')

@section('content')
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2"><i class="fas fa-cash-register me-2"></i>Dashboard Kasir</h1>
    <div class="text-muted">
        <i class="fas fa-calendar me-2"></i>{{ now()->format('d F Y') }}
    </div>
</div>

<!-- Stats Cards -->
<div class="row mb-4">
    <div class="col-xl-4 col-md-6 mb-4">
        <div class="stats-card">
            <div class="stats-number">{{ $stats['today_orders'] }}</div>
            <div class="stats-label">Transaksi Hari Ini</div>
        </div>
    </div>
    <div class="col-xl-4 col-md-6 mb-4">
        <div class="stats-card" style="background: linear-gradient(135deg, #28a745 0%, #20c997 100%);">
            <div class="stats-number">Rp {{ number_format($stats['today_sales'], 0, ',', '.') }}</div>
            <div class="stats-label">Penjualan Hari Ini</div>
        </div>
    </div>
    <div class="col-xl-4 col-md-6 mb-4">
        <div class="stats-card" style="background: linear-gradient(135deg, #17a2b8 0%, #6f42c1 100%);">
            <div class="stats-number">{{ $stats['available_products'] }}</div>
            <div class="stats-label">Produk Tersedia</div>
        </div>
    </div>
</div>

<!-- Quick Actions -->
<div class="row mb-4">
    <div class="col-md-6 mb-3">
        <div class="card h-100">
            <div class="card-body text-center">
                <i class="fas fa-plus-circle fa-4x text-primary mb-3"></i>
                <h5>Transaksi Baru</h5>
                <p class="text-muted">Mulai transaksi penjualan baru</p>
                <a href="{{ route('cashier.transaction.index') }}" class="btn btn-primary btn-lg">
                    <i class="fas fa-cash-register me-2"></i>Mulai Transaksi
                </a>
            </div>
        </div>
    </div>
    <div class="col-md-6 mb-3">
        <div class="card h-100">
            <div class="card-body text-center">
                <i class="fas fa-warehouse fa-4x text-info mb-3"></i>
                <h5>Cek Stok</h5>
                <p class="text-muted">Lihat stok produk yang tersedia</p>
                <a href="{{ route('stock.index') }}" class="btn btn-info btn-lg">
                    <i class="fas fa-boxes me-2"></i>Lihat Stok
                </a>
            </div>
        </div>
    </div>
</div>

<!-- Recent Transactions -->
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <div class="d-flex justify-content-between align-items-center">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-history me-2"></i>
                        Transaksi Terakhir
                    </h5>
                    <a href="{{ route('cashier.transaction.history') }}" class="btn btn-outline-primary btn-sm">
                        <i class="fas fa-list me-2"></i>Lihat Semua
                    </a>
                </div>
            </div>
            <div class="card-body">
                @if($recent_orders->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Kode Order</th>
                                    <th>Waktu</th>
                                    <th>Item</th>
                                    <th>Total</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($recent_orders as $order)
                                <tr>
                                    <td><span class="badge bg-primary">{{ $order->order_code }}</span></td>
                                    <td>{{ $order->created_at->format('H:i') }}</td>
                                    <td>{{ $order->total_items }} item</td>
                                    <td>Rp {{ number_format($order->order_amount, 0, ',', '.') }}</td>
                                    <td>
                                        @if($order->order_status == 'completed')
                                            <span class="badge bg-success">Selesai</span>
                                        @elseif($order->order_status == 'pending')
                                            <span class="badge bg-warning">Pending</span>
                                        @else
                                            <span class="badge bg-danger">Dibatalkan</span>
                                        @endif
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="text-center py-4">
                        <i class="fas fa-receipt fa-3x text-muted mb-3"></i>
                        <p class="text-muted">Belum ada transaksi hari ini</p>
                        <a href="{{ route('cashier.transaction.index') }}" class="btn btn-primary">
                            <i class="fas fa-plus me-2"></i>Buat Transaksi Pertama
                        </a>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection