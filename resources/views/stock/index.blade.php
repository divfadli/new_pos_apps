@extends('layouts.app')

@section('title', 'Stok Barang')

@section('content')
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2"><i class="fas fa-warehouse me-2"></i>Stok Barang</h1>
    <div class="d-flex gap-2">
        <button class="btn btn-outline-primary" onclick="location.reload()">
            <i class="fas fa-sync-alt me-2"></i>Refresh
        </button>
    </div>
</div>

<!-- Filters -->
<div class="card mb-4">
    <div class="card-body">
        <form method="GET" class="row g-3">
            <div class="col-md-3">
                <label for="search" class="form-label">Cari Produk</label>
                <input type="text" class="form-control" id="search" name="search" 
                       value="{{ request('search') }}" placeholder="Nama produk...">
            </div>
            <div class="col-md-3">
                <label for="category" class="form-label">Kategori</label>
                <select class="form-select" id="category" name="category">
                    <option value="">Semua Kategori</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" {{ request('category') == $category->id ? 'selected' : '' }}>
                            {{ $category->category_name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <label for="stock_filter" class="form-label">Filter Stok</label>
                <select class="form-select" id="stock_filter" name="stock_filter">
                    <option value="">Semua Stok</option>
                    <option value="low" {{ request('stock_filter') == 'low' ? 'selected' : '' }}>Stok Rendah (≤5)</option>
                    <option value="out" {{ request('stock_filter') == 'out' ? 'selected' : '' }}>Stok Habis</option>
                </select>
            </div>
            <div class="col-md-3 d-flex align-items-end gap-2">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-search me-2"></i>Filter
                </button>
                <a href="{{ route('stock.index') }}" class="btn btn-outline-secondary">
                    <i class="fas fa-times me-2"></i>Reset
                </a>
            </div>
        </form>
    </div>
</div>

<!-- Stock Summary -->
<div class="row mb-4">
    <div class="col-md-4">
        <div class="stats-card">
            <div class="stats-number">{{ $products->total() }}</div>
            <div class="stats-label">Total Produk</div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="stats-card" style="background: linear-gradient(135deg, #dc3545 0%, #e83e8c 100%);">
            <div class="stats-number">{{ $products->where('stock', '<=', 5)->count() }}</div>
            <div class="stats-label">Stok Rendah</div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="stats-card" style="background: linear-gradient(135deg, #6c757d 0%, #495057 100%);">
            <div class="stats-number">{{ $products->where('stock', 0)->count() }}</div>
            <div class="stats-label">Stok Habis</div>
        </div>
    </div>
</div>

<!-- Stock Table -->
<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>Produk</th>
                        <th>Kategori</th>
                        <th>Harga</th>
                        <th>Stok</th>
                        <th>Status</th>
                        <th>Terakhir Update</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($products as $product)
                    <tr class="{{ $product->stock <= 5 ? ($product->stock == 0 ? 'table-danger' : 'table-warning') : '' }}">
                        <td>
                            <div class="d-flex align-items-center">
                                @if($product->product_photo)
                                    <img src="{{ Storage::url($product->product_photo) }}" 
                                         class="rounded me-3" width="40" height="40" style="object-fit: cover;">
                                @else
                                    <div class="bg-light rounded me-3 d-flex align-items-center justify-content-center" 
                                         style="width: 40px; height: 40px;">
                                        <i class="fas fa-image text-muted"></i>
                                    </div>
                                @endif
                                <div>
                                    <h6 class="mb-0">{{ $product->product_name }}</h6>
                                    @if($product->product_description)
                                        <small class="text-muted">{{ Str::limit($product->product_description, 50) }}</small>
                                    @endif
                                </div>
                            </div>
                        </td>
                        <td>{{ $product->category->category_name }}</td>
                        <td>Rp {{ number_format($product->product_price, 0, ',', '.') }}</td>
                        <td>
                            <span class="badge bg-{{ $product->stock <= 5 ? ($product->stock == 0 ? 'danger' : 'warning') : 'success' }} fs-6">
                                {{ $product->stock }}
                            </span>
                        </td>
                        <td>
                            @if($product->stock == 0)
                                <span class="badge bg-danger">Habis</span>
                            @elseif($product->stock <= 5)
                                <span class="badge bg-warning">Rendah</span>
                            @else
                                <span class="badge bg-success">Tersedia</span>
                            @endif
                            
                            @if(!$product->is_active)
                                <br><span class="badge bg-secondary">Tidak Aktif</span>
                            @endif
                        </td>
                        <td>
                            <small class="text-muted">{{ $product->updated_at->format('d/m/Y H:i') }}</small>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        
        @if($products->isEmpty())
            <div class="text-center py-4">
                <i class="fas fa-box-open fa-3x text-muted mb-3"></i>
                <p class="text-muted">Tidak ada produk yang ditemukan</p>
            </div>
        @endif
        
        <div class="mt-3">
            {{ $products->links() }}
        </div>
    </div>
</div>

<!-- Stock Status Legend -->
<div class="card mt-3">
    <div class="card-body">
        <h6 class="card-title">Keterangan Status Stok:</h6>
        <div class="row">
            <div class="col-md-4">
                <span class="badge bg-success me-2">Tersedia</span>
                <small>Stok > 5</small>
            </div>
            <div class="col-md-4">
                <span class="badge bg-warning me-2">Rendah</span>
                <small>Stok 1-5</small>
            </div>
            <div class="col-md-4">
                <span class="badge bg-danger me-2">Habis</span>
                <small>Stok = 0</small>
            </div>
        </div>
    </div>
</div>
@endsection