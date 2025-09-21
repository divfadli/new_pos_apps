@extends('layouts.app')

@section('title', 'Transaksi Penjualan')

@section('content')
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2"><i class="fas fa-cash-register me-2"></i>Transaksi Penjualan</h1>
    <a href="{{ route('cashier.dashboard') }}" class="btn btn-outline-secondary">
        <i class="fas fa-arrow-left me-2"></i>Kembali
    </a>
</div>

<div class="row">
    <!-- Products List -->
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">
                    <i class="fas fa-box me-2"></i>Pilih Produk
                </h5>
            </div>
            <div class="card-body">
                <div class="row" id="products-list">
                    @foreach($products as $product)
                    <div class="col-lg-6 col-xl-4 mb-3">
                        <div class="card product-card h-100" data-product-id="{{ $product->id }}" 
                             data-product-name="{{ $product->product_name }}" 
                             data-product-price="{{ $product->product_price }}">
                            <div class="card-body p-3">
                                @if($product->product_photo)
                                    <img src="{{ Storage::url($product->product_photo) }}" 
                                         class="card-img-top rounded mb-2" style="height: 100px; object-fit: cover;">
                                @else
                                    <div class="bg-light rounded mb-2 d-flex align-items-center justify-content-center" 
                                         style="height: 100px;">
                                        <i class="fas fa-utensils fa-2x text-muted"></i>
                                    </div>
                                @endif
                                <h6 class="card-title mb-2">{{ $product->product_name }}</h6>
                                <p class="card-text text-muted small mb-2">{{ $product->category->category_name }}</p>
                                <div class="d-flex justify-content-between align-items-center">
                                    <strong class="text-primary">Rp {{ number_format($product->product_price, 0, ',', '.') }}</strong>
                                    <small class="text-muted">Stok: {{ $product->stock }}</small>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
                
                @if($products->isEmpty())
                    <div class="text-center py-4">
                        <i class="fas fa-box-open fa-3x text-muted mb-3"></i>
                        <p class="text-muted">Tidak ada produk yang tersedia</p>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Cart -->
    <div class="col-lg-4">
        <div class="card position-sticky" style="top: 20px;">
            <div class="card-header">
                <h5 class="card-title mb-0">
                    <i class="fas fa-shopping-cart me-2"></i>Keranjang
                </h5>
            </div>
            <div class="card-body">
                <div id="cart-items">
                    <div class="text-center text-muted py-4" id="empty-cart">
                        <i class="fas fa-shopping-cart fa-2x mb-3"></i>
                        <p>Keranjang kosong<br>Pilih produk untuk memulai</p>
                    </div>
                </div>
                
                <hr class="my-3">
                
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <strong>Total:</strong>
                    <strong class="text-primary" id="total-amount">Rp 0</strong>
                </div>
                
                <div class="mb-3">
                    <label for="payment-amount" class="form-label">Jumlah Bayar</label>
                    <div class="input-group">
                        <span class="input-group-text">Rp</span>
                        <input type="number" class="form-control" id="payment-amount" 
                               min="0" step="1000" placeholder="0">
                    </div>
                </div>
                
                <div class="mb-3">
                    <label class="form-label">Kembalian</label>
                    <div class="input-group">
                        <span class="input-group-text">Rp</span>
                        <input type="text" class="form-control" id="change-amount" readonly placeholder="0">
                    </div>
                </div>
                
                <button type="button" class="btn btn-success w-100" id="process-payment" disabled>
                    <i class="fas fa-credit-card me-2"></i>Proses Pembayaran
                </button>
                
                <button type="button" class="btn btn-outline-danger w-100 mt-2" id="clear-cart">
                    <i class="fas fa-trash me-2"></i>Kosongkan Keranjang
                </button>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
$(document).ready(function() {
    let cart = [];
    let total = 0;

    // Add product to cart
    $('.product-card').click(function() {
        const productId = $(this).data('product-id');
        const productName = $(this).data('product-name');
        const productPrice = parseFloat($(this).data('product-price'));
        
        // Check if product already in cart
        const existingItem = cart.find(item => item.product_id === productId);
        
        if (existingItem) {
            existingItem.qty++;
        } else {
            cart.push({
                product_id: productId,
                product_name: productName,
                product_price: productPrice,
                qty: 1
            });
        }
        
        updateCartDisplay();
        $(this).addClass('selected');
        setTimeout(() => $(this).removeClass('selected'), 300);
    });

    // Update cart display
    function updateCartDisplay() {
        if (cart.length === 0) {
            $('#cart-items').html(`
                <div class="text-center text-muted py-4" id="empty-cart">
                    <i class="fas fa-shopping-cart fa-2x mb-3"></i>
                    <p>Keranjang kosong<br>Pilih produk untuk memulai</p>
                </div>
            `);
            total = 0;
        } else {
            let cartHtml = '';
            total = 0;
            
            cart.forEach((item, index) => {
                const subtotal = item.product_price * item.qty;
                total += subtotal;
                
                cartHtml += `
                    <div class="cart-item mb-2 p-2 border rounded">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="mb-1">${item.product_name}</h6>
                                <small class="text-muted">Rp ${number_format(item.product_price)} x ${item.qty}</small>
                            </div>
                            <div class="text-end">
                                <div class="btn-group btn-group-sm mb-1">
                                    <button class="btn btn-outline-secondary decrease-qty" data-index="${index}">-</button>
                                    <span class="btn btn-outline-secondary">${item.qty}</span>
                                    <button class="btn btn-outline-secondary increase-qty" data-index="${index}">+</button>
                                </div>
                                <div><strong>Rp ${number_format(subtotal)}</strong></div>
                            </div>
                        </div>
                    </div>
                `;
            });
            
            $('#cart-items').html(cartHtml);
        }
        
        $('#total-amount').text('Rp ' + number_format(total));
        updateChangeAmount();
        togglePaymentButton();
    }

    // Handle quantity changes
    $(document).on('click', '.increase-qty', function() {
        const index = $(this).data('index');
        cart[index].qty++;
        updateCartDisplay();
    });

    $(document).on('click', '.decrease-qty', function() {
        const index = $(this).data('index');
        if (cart[index].qty > 1) {
            cart[index].qty--;
        } else {
            cart.splice(index, 1);
        }
        updateCartDisplay();
    });

    // Update change amount
    $('#payment-amount').on('input', function() {
        updateChangeAmount();
        togglePaymentButton();
    });

    function updateChangeAmount() {
        const payment = parseFloat($('#payment-amount').val()) || 0;
        const change = payment - total;
        $('#change-amount').val(change >= 0 ? number_format(change) : '0');
    }

    function togglePaymentButton() {
        const payment = parseFloat($('#payment-amount').val()) || 0;
        const hasItems = cart.length > 0;
        const sufficientPayment = payment >= total;
        
        $('#process-payment').prop('disabled', !hasItems || !sufficientPayment);
    }

    // Clear cart
    $('#clear-cart').click(function() {
        if (confirm('Yakin ingin mengosongkan keranjang?')) {
            cart = [];
            $('#payment-amount').val('');
            updateCartDisplay();
        }
    });

    // Process payment
    $('#process-payment').click(function() {
        if (cart.length === 0) {
            alert('Keranjang kosong!');
            return;
        }

        const paymentAmount = parseFloat($('#payment-amount').val());
        if (paymentAmount < total) {
            alert('Jumlah pembayaran kurang!');
            return;
        }

        // Show loading
        $(this).prop('disabled', true).html('<i class="fas fa-spinner fa-spin me-2"></i>Memproses...');

        // Process transaction
        $.ajax({
            url: '{{ route("cashier.transaction.store") }}',
            method: 'POST',
            data: {
                _token: '{{ csrf_token() }}',
                items: cart,
                payment_amount: paymentAmount
            },
            success: function(response) {
                if (response.success) {
                    alert('Transaksi berhasil disimpan!');
                    cart = [];
                    $('#payment-amount').val('');
                    updateCartDisplay();
                } else {
                    alert('Terjadi kesalahan: ' + (response.message || 'Silakan coba lagi'));
                }
            },
            error: function(xhr) {
                let message = 'Terjadi kesalahan sistem';
                if (xhr.responseJSON && xhr.responseJSON.message) {
                    message = xhr.responseJSON.message;
                }
                alert(message);
            },
            complete: function() {
                $('#process-payment').prop('disabled', false).html('<i class="fas fa-credit-card me-2"></i>Proses Pembayaran');
                togglePaymentButton();
            }
        });
    });

    // Number formatting function
    function number_format(number) {
        return new Intl.NumberFormat('id-ID').format(number);
    }
});
</script>
@endpush