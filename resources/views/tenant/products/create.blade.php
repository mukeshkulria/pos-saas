@extends('layouts.tenant')

@section('header_title', 'Add New Product')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8 col-lg-6">
        <div class="glass-card">
            <h5 class="fw-bold mb-4">Product Specifications</h5>
            <form method="POST" action="{{ route('tenant.products.store') }}">
                @csrf
                <div class="mb-3">
                    <label for="name" class="form-label">Product Name</label>
                    <input type="text" class="form-control" id="name" name="name" placeholder="e.g. Dairy Milk Chocolate" required>
                </div>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="sku" class="form-label">SKU Code</label>
                        <input type="text" class="form-control" id="sku" name="sku" placeholder="e.g. DMILK100G" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="barcode" class="form-label">Barcode (UPC/EAN)</label>
                        <input type="text" class="form-control" id="barcode" name="barcode" placeholder="e.g. 8901234567" required>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="price" class="form-label">Selling Price (₹)</label>
                        <input type="number" step="0.01" class="form-control" id="price" name="price" placeholder="0.00" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="cost" class="form-label">Cost Price (₹)</label>
                        <input type="number" step="0.01" class="form-control" id="cost" name="cost" placeholder="0.00" required>
                    </div>
                </div>
                <div class="mb-3">
                    <label for="category_id" class="form-label">Category</label>
                    <select class="form-select" id="category_id" name="category_id" required>
                        <option value="" disabled selected>Select Category</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="mb-4">
                    <label for="description" class="form-label">Description (Optional)</label>
                    <textarea class="form-control" id="description" name="description" rows="3" placeholder="Enter brief details..."></textarea>
                </div>
                <div class="d-flex gap-2">
                    <a href="{{ route('tenant.products.index') }}" class="btn btn-outline-secondary flex-grow-1">Cancel</a>
                    <button type="submit" class="btn btn-primary flex-grow-1">Add Product</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
