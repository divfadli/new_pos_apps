@extends('layouts.app')

@section('title', 'Riwayat Transaksi')

@section('content')
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2"><i class="fas fa-history me-2"></i>Riwayat Transaksi</h1>
    <a href="{{ route('cashier.dashboard') }}" class="btn btn-outline-secondary">
        <i class="fas fa-arrow-left me-2"></i>Kembali
    </a>
</div>

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>Kode Order</th>
                        <th>Tanggal</th>
                        <th>Items</th>
                        <th>Total</th>
                        <th>Status</th>
                        <th>Detail</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($orders as $order)
                    <tr>
                        <td><span class="badge bg-primary">{{ $order->order_code }}</span></td>
                        <td>{{ $order->created_at->format('d/m/Y H:i') }}</td>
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
                        <td>
                            <button class="btn btn-outline-info btn-sm" 
                                    onclick="showOrderDetail({{ $order->id }})" 
                                    data-bs-toggle="modal" data-bs-target="#orderDetailModal">
                                <i class="fas fa-eye"></i>
                            </button>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        
        <div class="mt-3">
            {{ $orders->links() }}
        </div>
    </div>
</div>

<!-- Order Detail Modal -->
<div class="modal fade" id="orderDetailModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Detail Transaksi</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="orderDetailContent">
                <!-- Content will be loaded here -->
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
function showOrderDetail(orderId) {
    $('#orderDetailContent').html('<div class="text-center"><i class="fas fa-spinner fa-spin"></i> Loading...</div>');
    
    // Find order data from current page
    @foreach($orders as $order)
        if ({{ $order->id }} === orderId) {
            let detailHtml = `
                <div class="row mb-3">
                    <div class="col-md-6">
                        <strong>Kode Order:</strong> {{ $order->order_code }}<br>
                        <strong>Tanggal:</strong> {{ $order->created_at->format('d/m/Y H:i') }}<br>
                        <strong>Status:</strong> 
                        @if($order->order_status == 'completed')
                            <span class="badge bg-success">Selesai</span>
                        @elseif($order->order_status == 'pending')
                            <span class="badge bg-warning">Pending</span>
                        @else
                            <span class="badge bg-danger">Dibatalkan</span>
                        @endif
                    </div>
                    <div class="col-md-6">
                        <strong>Total:</strong> Rp {{ number_format($order->order_amount, 0, ',', '.') }}<br>
                        <strong>Kembalian:</strong> Rp {{ number_format($order->order_change, 0, ',', '.') }}
                    </div>
                </div>
                <hr>
                <h6>Detail Items:</h6>
                <div class="table-responsive">
                    <table class="table table-sm">
                        <thead>
                            <tr>
                                <th>Produk</th>
                                <th>Harga</th>
                                <th>Qty</th>
                                <th>Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($order->orderDetails as $detail)
                            <tr>
                                <td>{{ $detail->product->product_name }}</td>
                                <td>Rp {{ number_format($detail->order_price, 0, ',', '.') }}</td>
                                <td>{{ $detail->qty }}</td>
                                <td>Rp {{ number_format($detail->order_subtotal, 0, ',', '.') }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            `;
            $('#orderDetailContent').html(detailHtml);
            break;
        }
    @endforeach
}
</script>
@endpush