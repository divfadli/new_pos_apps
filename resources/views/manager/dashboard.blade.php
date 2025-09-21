@extends('layouts.app')

@section('title', 'Dashboard Pimpinan')

@section('content')
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2"><i class="fas fa-chart-line me-2"></i>Dashboard Pimpinan</h1>
    <div class="text-muted">
        <i class="fas fa-calendar me-2"></i>{{ now()->format('d F Y') }}
    </div>
</div>

<!-- Stats Cards -->
<div class="row mb-4">
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="stats-card">
            <div class="stats-number">{{ $stats['total_products'] }}</div>
            <div class="stats-label">Total Produk</div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="stats-card" style="background: linear-gradient(135deg, #28a745 0%, #20c997 100%);">
            <div class="stats-number">{{ $stats['total_orders'] }}</div>
            <div class="stats-label">Total Transaksi</div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="stats-card" style="background: linear-gradient(135deg, #ffc107 0%, #fd7e14 100%);">
            <div class="stats-number">Rp {{ number_format($stats['today_sales'], 0, ',', '.') }}</div>
            <div class="stats-label">Penjualan Hari Ini</div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="stats-card" style="background: linear-gradient(135deg, #17a2b8 0%, #6f42c1 100%);">
            <div class="stats-number">Rp {{ number_format($stats['month_sales'], 0, ',', '.') }}</div>
            <div class="stats-label">Penjualan Bulan Ini</div>
        </div>
    </div>
</div>

@if($stats['low_stock_products'] > 0)
<!-- Low Stock Alert -->
<div class="row mb-4">
    <div class="col-12">
        <div class="alert alert-warning" role="alert">
            <i class="fas fa-exclamation-triangle me-2"></i>
            <strong>Peringatan!</strong> Ada {{ $stats['low_stock_products'] }} produk dengan stok rendah (≤5). 
            <a href="{{ route('stock.index') }}" class="alert-link">Lihat detail stok</a>
        </div>
    </div>
</div>
@endif

<!-- Sales Chart -->
<div class="row mb-4">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">
                    <i class="fas fa-chart-area me-2"></i>
                    Grafik Penjualan 7 Hari Terakhir
                </h5>
            </div>
            <div class="card-body">
                <canvas id="salesChart" height="100"></canvas>
            </div>
        </div>
    </div>
</div>

<!-- Quick Actions -->
<div class="row">
    <div class="col-md-4 mb-3">
        <div class="card h-100">
            <div class="card-body text-center">
                <i class="fas fa-chart-bar fa-3x text-primary mb-3"></i>
                <h5>Laporan Penjualan</h5>
                <p class="text-muted">Lihat laporan penjualan harian, mingguan, dan bulanan</p>
                <a href="{{ route('reports.sales') }}" class="btn btn-primary">
                    <i class="fas fa-chart-line me-2"></i>Lihat Laporan
                </a>
            </div>
        </div>
    </div>
    <div class="col-md-4 mb-3">
        <div class="card h-100">
            <div class="card-body text-center">
                <i class="fas fa-warehouse fa-3x text-info mb-3"></i>
                <h5>Stok Produk</h5>
                <p class="text-muted">Monitor stok produk dan identifikasi produk yang perlu restok</p>
                <a href="{{ route('stock.index') }}" class="btn btn-info">
                    <i class="fas fa-boxes me-2"></i>Kelola Stok
                </a>
            </div>
        </div>
    </div>
    <div class="col-md-4 mb-3">
        <div class="card h-100">
            <div class="card-body text-center">
                <i class="fas fa-download fa-3x text-success mb-3"></i>
                <h5>Export Data</h5>
                <p class="text-muted">Download laporan dalam format Excel atau PDF</p>
                <div class="btn-group">
                    <button class="btn btn-success dropdown-toggle" type="button" data-bs-toggle="dropdown">
                        <i class="fas fa-download me-2"></i>Export
                    </button>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="#"><i class="fas fa-file-excel me-2"></i>Excel</a></li>
                        <li><a class="dropdown-item" href="#"><i class="fas fa-file-pdf me-2"></i>PDF</a></li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Sales Chart
    const ctx = document.getElementById('salesChart').getContext('2d');
    const salesData = @json($sales_chart);
    
    const labels = [];
    const data = [];
    
    // Prepare data for the last 7 days
    for (let i = 6; i >= 0; i--) {
        const date = new Date();
        date.setDate(date.getDate() - i);
        const dateStr = date.toISOString().split('T')[0];
        
        labels.push(date.toLocaleDateString('id-ID', { weekday: 'short', day: 'numeric' }));
        
        const dayData = salesData.find(item => item.date === dateStr);
        data.push(dayData ? parseFloat(dayData.total) : 0);
    }
    
    new Chart(ctx, {
        type: 'line',
        data: {
            labels: labels,
            datasets: [{
                label: 'Penjualan (Rp)',
                data: data,
                borderColor: '#667eea',
                backgroundColor: 'rgba(102, 126, 234, 0.1)',
                borderWidth: 3,
                fill: true,
                tension: 0.4,
                pointBackgroundColor: '#667eea',
                pointBorderColor: '#fff',
                pointBorderWidth: 2,
                pointRadius: 5
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: false
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        callback: function(value) {
                            return 'Rp ' + value.toLocaleString('id-ID');
                        }
                    }
                }
            },
            interaction: {
                intersect: false,
                mode: 'index'
            }
        }
    });
});
</script>
@endpush