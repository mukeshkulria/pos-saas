@extends('layouts.tenant')

@section('header_title', 'Inventory Adjustments Log')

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
                            <th>Store</th>
                            <th>Product Name</th>
                            <th>SKU</th>
                            <th>Quantity Adjusted</th>
                            <th>Reason</th>
                            <th>Logged By</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($logs as $log)
                            <tr>
                                <td>{{ $log->created_at->format('M d, Y H:i') }}</td>
                                <td>{{ $log->store->name }}</td>
                                <td class="fw-semibold">{{ $log->product->name }}</td>
                                <td><code>{{ $log->product->sku }}</code></td>
                                <td>
                                    @if($log->quantity_adjusted > 0)
                                        <span class="text-success fw-bold">+{{ $log->quantity_adjusted }}</span>
                                    @else
                                        <span class="text-danger fw-bold">{{ $log->quantity_adjusted }}</span>
                                    @endif
                                </td>
                                <td>{{ $log->reason }}</td>
                                <td>{{ $log->creator->name }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-4 text-muted">No adjustments logged yet.</td>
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
