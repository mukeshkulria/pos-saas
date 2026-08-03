@extends('layouts.tenant')

@section('header_title', 'Stock Adjustments')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8 col-lg-6">
        <div class="glass-card">
            <h5 class="fw-bold mb-4">Log Physical Stock Adjustment</h5>
            <form method="POST" action="{{ route('tenant.inventory.adjust') }}">
                @csrf
                <div class="mb-3">
                    <label for="store_id" class="form-label">Store</label>
                    <select class="form-select" id="store_id" name="store_id" required>
                        @foreach($stores as $st)
                            <option value="{{ $st->id }}">{{ $st->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="mb-3">
                    <label for="product_id" class="form-label">Product</label>
                    <select class="form-select" id="product_id" name="product_id" required>
                        <option value="" disabled selected>Select Product</option>
                        @foreach($products as $prod)
                            <option value="{{ $prod->id }}">{{ $prod->name }} (SKU: {{ $prod->sku }})</option>
                        @endforeach
                    </select>
                </div>
                <div class="mb-3">
                    <label for="quantity" class="form-label">Quantity Adjustment</label>
                    <input type="number" class="form-control" id="quantity" name="quantity" placeholder="e.g. 10 or -5" required>
                    <div class="form-text text-muted">Use positive number for addition, negative number for deduction.</div>
                </div>
                <div class="mb-4">
                    <label for="reason" class="form-label">Reason</label>
                    <input type="text" class="form-control" id="reason" name="reason" placeholder="e.g. Damaged items or Audit discrepancy" required>
                </div>
                <div class="d-flex gap-2">
                    <a href="{{ route('tenant.inventory.index') }}" class="btn btn-outline-secondary flex-grow-1">Cancel</a>
                    <button type="submit" class="btn btn-primary flex-grow-1">Log Adjustment</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
