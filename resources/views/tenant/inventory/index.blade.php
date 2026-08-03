@extends('layouts.tenant')

@section('header_title', 'Stock Levels')

@section('content')
<div class="row mb-4">
    <!-- Filters and logs buttons -->
    <div class="col-md-8">
        <form method="GET" action="{{ route('tenant.inventory.index') }}" class="d-flex align-items-center gap-2">
            @if(Auth::user()->hasRole('Head Office'))
                <label for="store_id" class="text-nowrap mb-0 fw-semibold text-muted">Select Store:</label>
                <select name="store_id" id="store_id" class="form-select w-auto" onchange="this.form.submit()">
                    @foreach($stores as $store)
                        <option value="{{ $store->id }}" {{ $selectedStoreId == $store->id ? 'selected' : '' }}>
                            {{ $store->name }}
                        </option>
                    @endforeach
                </select>
            @endif

            <a href="{{ route('tenant.inventory.adjustments-log') }}" class="btn btn-outline-info">
                <i class="bi bi-file-earmark-text"></i> Adjustments Log
            </a>
            <a href="{{ route('tenant.inventory.transfers-log') }}" class="btn btn-outline-success">
                <i class="bi bi-arrow-left-right"></i> Transfers Log
            </a>
        </form>
    </div>

    @if(Auth::user()->hasAnyRole(['Head Office', 'Store Manager']))
        <div class="col-md-4 text-end">
            <div class="d-inline-flex gap-2">
                <a href="{{ route('tenant.inventory.adjust-form') }}" class="btn btn-info text-dark fw-semibold">
                    <i class="bi bi-sliders"></i> Adjust Stock
                </a>
                <a href="{{ route('tenant.inventory.transfer-form') }}" class="btn btn-success fw-semibold">
                    <i class="bi bi-arrow-left-right"></i> Transfer Stock
                </a>
            </div>
        </div>
    @endif
</div>

<div class="row">
    <div class="col-12">
        <div class="glass-card">
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead>
                        <tr>
                            <th>SKU</th>
                            <th>Barcode</th>
                            <th>Product Name</th>
                            <th>Category</th>
                            <th>Current Stock</th>
                            <th>Stock Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($inventories as $inv)
                            <tr>
                                <td><code>{{ $inv->product->sku }}</code></td>
                                <td>{{ $inv->product->barcode }}</td>
                                <td class="fw-semibold">{{ $inv->product->name }}</td>
                                <td>{{ $inv->product->category->name ?? 'N/A' }}</td>
                                <td class="fw-bold fs-5">{{ $inv->stock_quantity }}</td>
                                <td>
                                    @if($inv->stock_quantity <= 0)
                                        <span class="badge bg-danger p-2">Out of Stock</span>
                                    @elseif($inv->stock_quantity < 15)
                                        <span class="badge bg-warning text-dark p-2">Low Stock</span>
                                    @else
                                        <span class="badge bg-success p-2">Healthy Stock</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-4 text-muted">No stock data found for this store.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
