@extends('layouts.tenant')

@section('header_title', 'Dashboard Overview')

@section('content')
<div class="row">
    <!-- Stores Count Card -->
    <div class="col-md-3">
        <div class="glass-card d-flex align-items-center justify-content-between">
            <div>
                <h6 class="text-muted fw-bold text-uppercase mb-1" style="font-size: 0.8rem; letter-spacing: 0.05em;">Total Stores</h6>
                <h2 class="mb-0 fw-bold text-primary">{{ $storesCount }}</h2>
            </div>
            <div class="bg-primary bg-opacity-20 p-3 rounded-circle text-primary">
                <i class="bi bi-shop fs-3"></i>
            </div>
        </div>
    </div>

    <!-- Products Count Card -->
    <div class="col-md-3">
        <div class="glass-card d-flex align-items-center justify-content-between">
            <div>
                <h6 class="text-muted fw-bold text-uppercase mb-1" style="font-size: 0.8rem; letter-spacing: 0.05em;">Total Products</h6>
                <h2 class="mb-0 fw-bold text-info">{{ $productsCount }}</h2>
            </div>
            <div class="bg-info bg-opacity-20 p-3 rounded-circle text-info">
                <i class="bi bi-box-seam fs-3"></i>
            </div>
        </div>
    </div>

    <!-- Sales Count Card -->
    <div class="col-md-3">
        <div class="glass-card d-flex align-items-center justify-content-between">
            <div>
                <h6 class="text-muted fw-bold text-uppercase mb-1" style="font-size: 0.8rem; letter-spacing: 0.05em;">Total Sales</h6>
                <h2 class="mb-0 fw-bold text-success">{{ $salesCount }}</h2>
            </div>
            <div class="bg-success bg-opacity-20 p-3 rounded-circle text-success">
                <i class="bi bi-receipt-cutoff fs-3"></i>
            </div>
        </div>
    </div>

    <!-- Revenue Card -->
    <div class="col-md-3">
        <div class="glass-card d-flex align-items-center justify-content-between">
            <div>
                <h6 class="text-muted fw-bold text-uppercase mb-1" style="font-size: 0.8rem; letter-spacing: 0.05em;">Total Revenue</h6>
                <h2 class="mb-0 fw-bold text-warning">₹{{ number_format($revenue, 2) }}</h2>
            </div>
            <div class="bg-warning bg-opacity-20 p-3 rounded-circle text-warning">
                <i class="bi bi-wallet2 fs-3"></i>
            </div>
        </div>
    </div>
</div>

<div class="row mt-4">
    <!-- Low Stock Alert -->
    <div class="col-md-7">
        <div class="glass-card">
            <h5 class="fw-bold mb-3 d-flex align-items-center gap-2">
                <i class="bi bi-exclamation-triangle-fill text-warning"></i>
                <span>Low Stock Warning</span>
            </h5>
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead>
                        <tr>
                            <th>Product SKU</th>
                            <th>Product Name</th>
                            <th>Store</th>
                            <th>Stock Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($lowStock as $inventory)
                            <tr>
                                <td><code>{{ $inventory->product->sku }}</code></td>
                                <td>{{ $inventory->product->name }}</td>
                                <td>{{ $inventory->store->name }}</td>
                                <td>
                                    <span class="badge bg-danger p-2">
                                        {{ $inventory->stock_quantity }} items left
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center text-muted py-4">
                                    <i class="bi bi-shield-check-fill text-success fs-3 d-block mb-1"></i>
                                    All products have healthy stock levels!
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Shortcuts Card -->
    <div class="col-md-5">
        <div class="glass-card">
            <h5 class="fw-bold mb-3"><i class="bi bi-rocket-takeoff-fill text-primary"></i> Quick Actions</h5>
            <div class="list-group list-group-flush bg-transparent">
                @if(Auth::user()->hasAnyRole(['Store Manager', 'Cashier']))
                    <a href="{{ route('tenant.pos.index') }}" class="list-group-item bg-transparent text-white border-secondary d-flex align-items-center gap-3 py-3">
                        <div class="bg-primary p-2 rounded text-white"><i class="bi bi-calculator"></i></div>
                        <div>
                            <div class="fw-semibold">Launch POS Terminal</div>
                            <small class="text-muted">Start a billing checkout session</small>
                        </div>
                    </a>
                @endif
                @if(Auth::user()->hasAnyRole(['Head Office', 'Store Manager']))
                    <a href="{{ route('tenant.inventory.adjust-form') }}" class="list-group-item bg-transparent text-white border-secondary d-flex align-items-center gap-3 py-3">
                        <div class="bg-info p-2 rounded text-white"><i class="bi bi-sliders"></i></div>
                        <div>
                            <div class="fw-semibold">Adjust Stock Level</div>
                            <small class="text-muted">Log physical stock adjustments</small>
                        </div>
                    </a>
                    <a href="{{ route('tenant.inventory.transfer-form') }}" class="list-group-item bg-transparent text-white border-secondary d-flex align-items-center gap-3 py-3">
                        <div class="bg-success p-2 rounded text-white"><i class="bi bi-arrow-left-right"></i></div>
                        <div>
                            <div class="fw-semibold">Transfer Stock</div>
                            <small class="text-muted">Move stock units between stores</small>
                        </div>
                    </a>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
