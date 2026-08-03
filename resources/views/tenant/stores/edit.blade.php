@extends('layouts.tenant')

@section('header_title', 'Edit Store')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8 col-lg-6">
        <div class="glass-card">
            <h5 class="fw-bold mb-4">Edit Store Details</h5>
            <form method="POST" action="{{ route('tenant.stores.update', $store->id) }}">
                @csrf
                @method('PUT')
                <div class="mb-3">
                    <label for="name" class="form-label">Store Name</label>
                    <input type="text" class="form-control" id="name" name="name" value="{{ old('name', $store->name) }}" required>
                </div>
                <div class="mb-3">
                    <label for="address" class="form-label">Address</label>
                    <input type="text" class="form-control" id="address" name="address" value="{{ old('address', $store->address) }}">
                </div>
                <div class="mb-4">
                    <label for="phone" class="form-label">Phone Number</label>
                    <input type="text" class="form-control" id="phone" name="phone" value="{{ old('phone', $store->phone) }}">
                </div>
                <div class="d-flex gap-2">
                    <a href="{{ route('tenant.stores.index') }}" class="btn btn-outline-secondary flex-grow-1">Cancel</a>
                    <button type="submit" class="btn btn-primary flex-grow-1">Update Store</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
