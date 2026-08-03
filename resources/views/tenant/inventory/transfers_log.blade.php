@extends('layouts.tenant')

@section('header_title', 'Inventory Transfers Log')

@section('content')
<div class="row">
    <div class="col-12 mb-4">
        <a href="{{ route('tenant.inventory.index') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left"></i> Back to Stock levels
        </a>
    </div>
    <div class="col-12">
        <div class="glass-card">
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead>
                        <tr>
                            <th>Date</th>
                            <th>Product Name</th>
                            <th>SKU</th>
                            <th>From (Source)</th>
                            <th>To (Destination)</th>
                            <th>Quantity</th>
                            <th>Status</th>
                            <th>Transferred By</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($logs as $log)
                            <tr>
                                <td>{{ $log->created_at->format('M d, Y H:i') }}</td>
                                <td class="fw-semibold">{{ $log->product->name }}</td>
                                <td><code>{{ $log->product->sku }}</code></td>
                                <td>{{ $log->fromStore->name }}</td>
                                <td>{{ $log->toStore->name }}</td>
                                <td class="fw-bold text-info">{{ $log->quantity }}</td>
                                <td>
                                    <span class="badge bg-success p-2">Completed</span>
                                </td>
                                <td>{{ $log->creator->name }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center py-4 text-muted">No transfers logged yet.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="mt-3">
                {{ $logs->links() }}
            </div>
        </div>
    </div>
</div>
@endsection
