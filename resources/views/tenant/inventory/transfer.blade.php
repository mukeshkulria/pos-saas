@extends('layouts.tenant')

@section('header_title', 'Stock Transfers')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8 col-lg-6">
        <div class="glass-card">
            <h5 class="fw-bold mb-4">Transfer Stock Units Between Stores</h5>
            <form method="POST" action="{{ route('tenant.inventory.transfer') }}">
                @csrf
                <div class="mb-3">
                    <label for="product_id" class="form-label">Product</label>
                    <select class="form-select" id="product_id" name="product_id" required>
                        <option value="" disabled selected>Select Product</option>
                        @foreach($products as $prod)
                            <option value="{{ $prod->id }}">{{ $prod->name }} (SKU: {{ $prod->sku }})</option>
                        @endforeach
                    </select>
                </div>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="from_store_id" class="form-label">From Store (Source)</label>
                        <select class="form-select" id="from_store_id" name="from_store_id" required>
                            @foreach($fromStores as $st)
                                <option value="{{ $st->id }}">{{ $st->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="to_store_id" class="form-label">To Store (Destination)</label>
                        <select class="form-select" id="to_store_id" name="to_store_id" required>
                            <option value="" disabled selected>Select Destination</option>
                            @foreach($toStores as $st)
                                <option value="{{ $st->id }}">{{ $st->name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="mb-4">
                    <label for="quantity" class="form-label">Quantity to Transfer</label>
                    <input type="number" class="form-control" id="quantity" name="quantity" min="1" placeholder="e.g. 20" required>
                </div>
                <div class="d-flex gap-2">
                    <a href="{{ route('tenant.inventory.index') }}" class="btn btn-outline-secondary flex-grow-1">Cancel</a>
                    <button type="submit" class="btn btn-primary flex-grow-1">Execute Transfer</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
