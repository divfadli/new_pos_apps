@extends('layouts.app')

@section('title', 'Laporan Penjualan')

@section('content')
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2"><i class="fas fa-chart-line me-2"></i>Laporan Penjualan</h1>
    <div class="btn-group">
        <button class="btn btn-outline-success" onclick="window.print()">
            <i class="fas fa-print me-2"></i>Print
        </button>
        <button class="btn btn-outline-primary">
            <i class="fas fa-file-excel me-2"></i>Export Excel
        </button>
    </div>
</div>

<!-- Filters -->
<div class="card mb-4">
    <div class="card-body">
        <form method="GET" class="row g-3">
            <div class="col-md-4">
                <label for="period" class="form-label">Periode</label>
                <select class="form-select" id="period" name="period" onchange="toggleDateFilter()">
                    <option value="daily" {{ $period == 'daily' ? 'selected' : '' }}>Harian</option>
                    <option value="weekly" {{ $period == 'weekly' ? 'selected' : '' }}>Mingguan</option>
                    <option value="monthly" {{ $period == 'monthly' ? 'selected' : '' }}>Bulanan</option>
                </select>
            </div>
            <div class="col-md-4">
                <label for="date" class="form-label" id="date-label">Tanggal</label>
                <input type="date" class="form-control" id="date" name="date" value="{{ $date }}">
            </div>
            <div class="col-md-4 d-flex align-items-end">
                <button type="submit" class="btn btn-primary me-2">
                    <i class="fas fa-search me-2"></i>Tampilkan
                </button>
                <button type="button" class="btn btn-outline-secondary" onclick="resetFilter()">
                    <i class="fas fa-refresh me-2"></i>Reset
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Summary Stats -->
<div class="row mb-4">
    <div class="col-lg-3 col-md-6 mb-3">
        <div class="stats-card">
            <div class="stats-number">{{ $stats['total_orders'] }}</div>
            <div class="stats-label">Total Transaksi</div>
        </div>
    </div>
    <div class="col-lg-3 col-md-6 mb-3">
        <div class="stats-card" style="background: linear-gradient(135deg, #28a745 0%, #20c997 100%);">
            <div class="stats-number">Rp {{ number_format($stats['total_sales'], 0, ',', '.') }}</div>
            <div class="stats-label">Total Penjualan</div>
        </div>
    </div>
    <div class="col-lg-3 col-md-6 mb-3">
        <div class="stats-card" style="background: linear-gradient(135deg, #17a2b8 0%, #6f42c1 100%);">
            <div class="stats-number">{{ $stats['total_items'] }}</div>
            <div class="stats-label">Total Item</div>
        </div>
    </div>
    <div class="col-lg-3 col-md-6 mb-3">
        <div class="stats-card" style="background: linear-gradient(135deg, #ffc107 0%, #fd7e14 100%);">
            <div class="stats-number">Rp {{ number_format($stats['average_order'], 0, ',', '.') }}</div>
            <div class="stats-label">Rata-rata Transaksi</div>
        </div>
    </div>
</div>

<!-- Top Selling Products -->
@if($topProducts->count() > 0)
<div class="row mb-4">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">
                    <i class="fas fa-medal me-2"></i>Produk Terlaris
                </h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-sm">
                        <thead>
                            <tr>
                                <th>Rank</th>
                                <th>Produk</th>
                                <th>Terjual</th>
                                <th>Revenue</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($topProducts as $index => $product)
                            <tr>
                                <td>
                                    <span class="badge bg-{{ $index == 0 ? 'warning' : ($index == 1 ? 'secondary' : ($index == 2 ? 'dark' : 'light text-dark')) }}">
                                        #{{ $index + 1 }}
                                    </span>
                                </td>
                                <td>{{ $product->product_name }}</td>
                                <td>{{ $product->total_qty }}</td>
                                <td>Rp {{ number_format($product->total_revenue, 0, ',', '.') }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Sales Chart -->
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">
                    <i class="fas fa-chart-pie me-2"></i>Distribusi Penjualan
                </h5>
            </div>
            <div class="card-body">
                <canvas id="salesPieChart" height="200"></canvas>
            </div>
        </div>
    </div>
</div>
@endif

<!-- Orders Table -->
<div class="card">
    <div class="card-header">
        <h5 class="card-title mb-0">
            <i class="fas fa-list me-2"></i>
            Detail Transaksi
            <span class="text-muted">
                ({{ 
                    $period == 'daily' ? 'Tanggal ' . \Carbon\Carbon::parse($date)->format('d F Y') :
                    ($period == 'weekly' ? 'Minggu ' . \Carbon\Carbon::parse($date)->format('d F Y') :
                    'Bulan ' . \Carbon\Carbon::parse($date)->format('F Y'))
                }})
            </span>
        </h5>
    </div>
    <div class="card-body">
        @if($orders->count() > 0)
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Kode Order</th>
                            <th>Tanggal</th>
                            <th>Kasir</th>
                            <th>Items</th>
                            <th>Total</th>
                            <th>Kembalian</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($orders as $order)
                        <tr>
                            <td><span class="badge bg-primary">{{ $order->order_code }}</span></td>
                            <td>{{ $order->created_at->format('d/m/Y H:i') }}</td>
                            <td>{{ $order->user->name }}</td>
                            <td>{{ $order->orderDetails->sum('qty') }} item</td>
                            <td>Rp {{ number_format($order->order_amount, 0, ',', '.') }}</td>
                            <td>Rp {{ number_format($order->order_change, 0, ',', '.') }}</td>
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
                    <tfoot>
                        <tr class="table-primary">
                            <th colspan="4">Total</th>
                            <th>Rp {{ number_format($orders->sum('order_amount'), 0, ',', '.') }}</th>
                            <th>Rp {{ number_format($orders->sum('order_change'), 0, ',', '.') }}</th>
                            <th>{{ $orders->count() }} transaksi</th>
                        </tr>
                    </tfoot>
                </table>
            </div>
        @else
            <div class="text-center py-5">
                <i class="fas fa-chart-line fa-4x text-muted mb-3"></i>
                <h5 class="text-muted">Tidak Ada Transaksi</h5>
                <p class="text-muted">Tidak ada transaksi pada periode yang dipilih</p>
            </div>
        @endif
    </div>
</div>
@endsection

@push('scripts')
<script>
function toggleDateFilter() {
    const period = document.getElementById('period').value;
    const dateLabel = document.getElementById('date-label');
    
    switch(period) {
        case 'daily':
            dateLabel.textContent = 'Tanggal';
            break;
        case 'weekly':
            dateLabel.textContent = 'Pilih Tanggal dalam Minggu';
            break;
        case 'monthly':
            dateLabel.textContent = 'Pilih Tanggal dalam Bulan';
            break;
    }
}

function resetFilter() {
    document.getElementById('period').value = 'daily';
    document.getElementById('date').value = '{{ now()->format("Y-m-d") }}';
    toggleDateFilter();
}

// Pie Chart for Top Products
@if($topProducts->count() > 0)
document.addEventListener('DOMContentLoaded', function() {
    const ctx = document.getElementById('salesPieChart').getContext('2d');
    
    const labels = @json($topProducts->pluck('product_name'));
    const data = @json($topProducts->pluck('total_revenue'));
    const colors = ['#667eea', '#28a745', '#ffc107', '#dc3545', '#17a2b8'];
    
    new Chart(ctx, {
        type: 'pie',
        data: {
            labels: labels,
            datasets: [{
                data: data,
                backgroundColor: colors.slice(0, labels.length),
                borderWidth: 2,
                borderColor: '#fff'
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'bottom',
                    labels: {
                        padding: 15,
                        usePointStyle: true
                    }
                }
            }
        }
    });
});
@endif

// Initialize date filter label
toggleDateFilter();
</script>
@endpush