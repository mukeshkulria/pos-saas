@extends('layouts.tenant')

@section('header_title', 'Sales History & Receipts')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="glass-card">
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead>
                        <tr>
                            <th>Receipt No</th>
                            <th>Date</th>
                            <th>Store</th>
                            <th>Cashier</th>
                            <th>Customer</th>
                            <th>Total (₹)</th>
                            <th>Status</th>
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($sales as $sale)
                            <tr>
                                <td><code>#{{ str_pad($sale->id, 8, '0', STR_PAD_LEFT) }}</code></td>
                                <td>{{ $sale->created_at->format('d-M-Y H:i') }}</td>
                                <td>{{ $sale->store->name }}</td>
                                <td>{{ $sale->cashier->name }}</td>
                                <td>{{ $sale->customer->name ?? 'Walk-in' }}</td>
                                <td class="text-success fw-bold">₹{{ number_format($sale->payable_amount, 2) }}</td>
                                <td>
                                    @if($sale->payment_status === 'paid')
                                        <span class="badge bg-success p-2">Paid</span>
                                    @elseif($sale->payment_status === 'refunded')
                                        <span class="badge bg-warning text-dark p-2">Refunded</span>
                                    @else
                                        <span class="badge bg-danger p-2">Pending</span>
                                    @endif
                                </td>
                                <td class="text-end">
                                    <a href="{{ route('tenant.pos.receipt', $sale->id) }}" class="btn btn-outline-primary btn-sm">
                                        <i class="bi bi-file-earmark-text"></i> View Receipt
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center py-4 text-muted">No sales history found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            
            <div class="mt-3">
                {{ $sales->links() }}
            </div>
        </div>
    </div>
</div>
@endsection
