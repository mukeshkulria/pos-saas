@extends('layouts.tenant')

@section('header_title', 'Add New Store')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8 col-lg-6">
        <div class="glass-card">
            <h5 class="fw-bold mb-4">Store Details</h5>
            <form method="POST" action="{{ route('tenant.stores.store') }}">
                @csrf
                <div class="mb-3">
                    <label for="name" class="form-label">Store Name</label>
                    <input type="text" class="form-control" id="name" name="name" placeholder="e.g. Chandigarh Sector 17" required>
                </div>
                <div class="mb-3">
                    <label for="address" class="form-label">Address</label>
                    <input type="text" class="form-control" id="address" name="address" placeholder="e.g. SCO 123-124, Sector 17-C">
                </div>
                <div class="mb-4">
                    <label for="phone" class="form-label">Phone Number</label>
                    <input type="text" class="form-control" id="phone" name="phone" placeholder="e.g. +91 98765 43210">
                </div>
                <div class="d-flex gap-2">
                    <a href="{{ route('tenant.stores.index') }}" class="btn btn-outline-secondary flex-grow-1">Cancel</a>
                    <button type="submit" class="btn btn-primary flex-grow-1">Create Store</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
