@extends('layouts.app')

@section('title', 'Dashboard Administrator')

@section('content')
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2"><i class="fas fa-tachometer-alt me-2"></i>Dashboard Administrator</h1>
    <div class="text-muted">
        <i class="fas fa-calendar me-2"></i>{{ now()->format('d F Y') }}
    </div>
</div>

<!-- Stats Cards -->
<div class="row mb-4">
    <div class="col-xl-2 col-md-6 mb-4">
        <div class="stats-card">
            <div class="stats-number">{{ $stats['total_products'] }}</div>
            <div class="stats-label">Total Produk</div>
        </div>
    </div>
    <div class="col-xl-2 col-md-6 mb-4">
        <div class="stats-card" style="background: linear-gradient(135deg, #28a745 0%, #20c997 100%);">
            <div class="stats-number">{{ $stats['total_users'] }}</div>
            <div class="stats-label">Total User</div>
        </div>
    </div>
    <div class="col-xl-2 col-md-6 mb-4">
        <div class="stats-card" style="background: linear-gradient(135deg, #17a2b8 0%, #6f42c1 100%);">
            <div class="stats-number">{{ $stats['total_categories'] }}</div>
            <div class="stats-label">Kategori</div>
        </div>
    </div>
    <div class="col-xl-2 col-md-6 mb-4">
        <div class="stats-card" style="background: linear-gradient(135deg, #ffc107 0%, #fd7e14 100%);">
            <div class="stats-number">{{ $stats['total_orders'] }}</div>
            <div class="stats-label">Total Order</div>
        </div>
    </div>
    <div class="col-xl-2 col-md-6 mb-4">
        <div class="stats-card" style="background: linear-gradient(135deg, #28a745 0%, #17a2b8 100%);">
            <div class="stats-number">Rp {{ number_format($stats['today_sales'], 0, ',', '.') }}</div>
            <div class="stats-label">Penjualan Hari Ini</div>
        </div>
    </div>
    <div class="col-xl-2 col-md-6 mb-4">
        <div class="stats-card" style="background: linear-gradient(135deg, #dc3545 0%, #e83e8c 100%);">
            <div class="stats-number">{{ $stats['low_stock_products'] }}</div>
            <div class="stats-label">Stok Rendah</div>
        </div>
    </div>
</div>

<!-- Recent Orders -->
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">
                    <i class="fas fa-receipt me-2"></i>
                    Transaksi Terbaru
                </h5>
            </div>
            <div class="card-body">
                @if($recent_orders->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Kode Order</th>
                                    <th>Tanggal</th>
                                    <th>Kasir</th>
                                    <th>Total Item</th>
                                    <th>Total</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($recent_orders as $order)
                                <tr>
                                    <td><span class="badge bg-primary">{{ $order->order_code }}</span></td>
                                    <td>{{ $order->created_at->format('d/m/Y H:i') }}</td>
                                    <td>{{ $order->user->name }}</td>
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
                        <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                        <p class="text-muted">Belum ada transaksi hari ini</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Quick Actions -->
<div class="row mt-4">
    <div class="col-md-4 mb-3">
        <div class="card h-100">
            <div class="card-body text-center">
                <i class="fas fa-plus-circle fa-3x text-primary mb-3"></i>
                <h5>Tambah Produk</h5>
                <p class="text-muted">Tambahkan produk baru ke dalam sistem</p>
                <a href="{{ route('admin.products.create') }}" class="btn btn-primary">
                    <i class="fas fa-plus me-2"></i>Tambah Produk
                </a>
            </div>
        </div>
    </div>
    <div class="col-md-4 mb-3">
        <div class="card h-100">
            <div class="card-body text-center">
                <i class="fas fa-user-plus fa-3x text-success mb-3"></i>
                <h5>Tambah User</h5>
                <p class="text-muted">Buat akun user atau kasir baru</p>
                <a href="{{ route('admin.users.create') }}" class="btn btn-success">
                    <i class="fas fa-user-plus me-2"></i>Tambah User
                </a>
            </div>
        </div>
    </div>
    <div class="col-md-4 mb-3">
        <div class="card h-100">
            <div class="card-body text-center">
                <i class="fas fa-tags fa-3x text-info mb-3"></i>
                <h5>Kelola Kategori</h5>
                <p class="text-muted">Atur kategori produk restoran</p>
                <a href="{{ route('admin.categories.index') }}" class="btn btn-info">
                    <i class="fas fa-tags me-2"></i>Kelola Kategori
                </a>
            </div>
        </div>
    </div>
</div>
@endsection