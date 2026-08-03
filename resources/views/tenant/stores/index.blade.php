@extends('layouts.tenant')

@section('header_title', 'Manage Stores')

@section('content')
<div class="row">
    <div class="col-12 text-end mb-4">
        <a href="{{ route('tenant.stores.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-circle me-1"></i> Add New Store
        </a>
    </div>
    <div class="col-12">
        <div class="glass-card">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Store ID</th>
                            <th>Store Name</th>
                            <th>Address</th>
                            <th>Phone</th>
                            <th>Active Users</th>
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($stores as $store)
                            <tr>
                                <td><code>#{{ $store->id }}</code></td>
                                <td class="fw-semibold">{{ $store->name }}</td>
                                <td>{{ $store->address ?? 'N/A' }}</td>
                                <td>{{ $store->phone ?? 'N/A' }}</td>
                                <td><span class="badge bg-info p-2">{{ $store->users_count }} Users</span></td>
                                <td class="text-end">
                                    <div class="d-inline-flex gap-2">
                                        <a href="{{ route('tenant.stores.edit', $store->id) }}" class="btn btn-warning btn-sm">
                                            <i class="bi bi-pencil-square"></i> Edit
                                        </a>
                                        <form method="POST" action="{{ route('tenant.stores.destroy', $store->id) }}">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure you want to delete this store?')">
                                                <i class="bi bi-trash"></i> Delete
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-4 text-muted">No stores found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
