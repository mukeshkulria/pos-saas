@extends('layouts.tenant')

@section('header_title', 'Product Catalog')

@section('content')
<div class="row">
    @if(Auth::user()->hasRole('Head Office'))
    <div class="col-12 text-end mb-4">
        <a href="{{ route('tenant.products.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-circle me-1"></i> Add New Product
        </a>
    </div>
    @endif
    <div class="col-12">
        <div class="glass-card">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>SKU</th>
                            <th>Barcode</th>
                            <th>Product Name</th>
                            <th>Category</th>
                            <th>Selling Price</th>
                            <th>Cost Price</th>
                            @if(Auth::user()->hasRole('Head Office'))
                            <th class="text-end">Actions</th>
                            @endif
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($products as $product)
                            <tr>
                                <td><code>{{ $product->sku }}</code></td>
                                <td>{{ $product->barcode }}</td>
                                <td class="fw-semibold">{{ $product->name }}</td>
                                <td>{{ $product->category->name ?? 'N/A' }}</td>
                                <td class="text-success fw-bold">₹{{ number_format($product->price, 2) }}</td>
                                <td class="text-muted">₹{{ number_format($product->cost, 2) }}</td>
                                @if(Auth::user()->hasRole('Head Office'))
                                <td class="text-end">
                                    <div class="d-inline-flex gap-2">
                                        <a href="{{ route('tenant.products.edit', $product->id) }}" class="btn btn-warning btn-sm">
                                            <i class="bi bi-pencil-square"></i> Edit
                                        </a>
                                        <form method="POST" action="{{ route('tenant.products.destroy', $product->id) }}">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure you want to delete this product?')">
                                                <i class="bi bi-trash"></i> Delete
                                            </button>
                                        </form>
                                    </div>
                                </td>
                                @endif
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-4 text-muted">No products found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            
            <div class="mt-3">
                {{ $products->links() }}
            </div>
        </div>
    </div>
</div>
@endsection
