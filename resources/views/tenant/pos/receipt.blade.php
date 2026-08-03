@extends('layouts.tenant')

@section('header_title', 'Checkout Receipt')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-6 col-lg-5">
        <div class="d-flex justify-content-between mb-3">
            <a href="{{ route('tenant.pos.index') }}" class="btn btn-outline-secondary btn-sm">
                <i class="bi bi-arrow-left"></i> New Sale
            </a>
            <button class="btn btn-primary btn-sm" onclick="window.print()">
                <i class="bi bi-printer"></i> Print Receipt
            </button>
        </div>

        <div class="glass-card text-white p-4 font-monospace border border-secondary" id="receipt-card" style="font-size: 0.9rem;">
            <!-- Header Store Details -->
            <div class="text-center mb-3">
                <h4 class="fw-bold text-uppercase mb-1">{{ tenant('company_name') }}</h4>
                <div class="text-muted">{{ $sale->store->name }}</div>
                <div class="text-muted" style="font-size: 0.8rem;">{{ $sale->store->address }}</div>
                <div class="text-muted" style="font-size: 0.8rem;">Phone: {{ $sale->store->phone }}</div>
            </div>

            <hr class="border-secondary border-dashed">

            <!-- Meta details -->
            <div class="mb-3">
                <div class="d-flex justify-content-between">
                    <span>Receipt No:</span>
                    <span class="fw-bold">#{{ str_pad($sale->id, 8, '0', STR_PAD_LEFT) }}</span>
                </div>
                <div class="d-flex justify-content-between">
                    <span>Date:</span>
                    <span>{{ $sale->created_at->format('d-M-Y H:i') }}</span>
                </div>
                <div class="d-flex justify-content-between">
                    <span>Cashier:</span>
                    <span>{{ $sale->cashier->name }}</span>
                </div>
                <div class="d-flex justify-content-between">
                    <span>Customer:</span>
                    <span>{{ $sale->customer->name ?? 'Walk-in' }}</span>
                </div>
            </div>

            <hr class="border-secondary border-dashed">

            <!-- Items Table -->
            <div class="mb-3">
                <div class="row fw-bold text-muted mb-2">
                    <div class="col-6">Description</div>
                    <div class="col-2 text-center">Qty</div>
                    <div class="col-4 text-end">Total (₹)</div>
                </div>
                
                @foreach($sale->items as $item)
                    <div class="row mb-1">
                        <div class="col-6 text-truncate">{{ $item->product->name }}</div>
                        <div class="col-2 text-center">{{ $item->quantity }}</div>
                        <div class="col-4 text-end">₹{{ number_format($item->total, 2) }}</div>
                    </div>
                @endforeach
            </div>

            <hr class="border-secondary border-dashed">

            <!-- Totals Section -->
            <div class="mb-4">
                <div class="d-flex justify-content-between">
                    <span>Subtotal:</span>
                    <span>₹{{ number_format($sale->total_amount, 2) }}</span>
                </div>
                <div class="d-flex justify-content-between text-danger">
                    <span>Discount:</span>
                    <span>-₹{{ number_format($sale->discount_amount, 2) }}</span>
                </div>
                <div class="d-flex justify-content-between">
                    <span>Tax (GST):</span>
                    <span>₹{{ number_format($sale->tax_amount, 2) }}</span>
                </div>
                <div class="d-flex justify-content-between mt-2 pt-2 border-top border-secondary fw-bold fs-5 text-success">
                    <span>Grand Total:</span>
                    <span>₹{{ number_format($sale->payable_amount, 2) }}</span>
                </div>
            </div>

            <hr class="border-secondary border-dashed">

            <!-- Payment details -->
            <div class="mb-3 text-center">
                @foreach($sale->payments as $payment)
                    <div class="fw-semibold">Paid via {{ strtoupper($payment->payment_method) }}</div>
                    <small class="text-muted">Transaction ID: {{ $payment->transaction_id }}</small>
                @endforeach
            </div>

            <div class="text-center mt-4">
                <div class="fw-bold">*** THANK YOU ***</div>
                <small class="text-muted" style="font-size: 0.75rem;">Powered by Enterprise Multi-Tenant POS SaaS</small>
            </div>
        </div>
    </div>
</div>

<style>
    /* Styling for print output */
    @media print {
        body * {
            visibility: hidden;
        }
        #receipt-card, #receipt-card * {
            visibility: visible;
            color: black !important;
        }
        #receipt-card {
            position: absolute;
            left: 0;
            top: 0;
            width: 100%;
            background: white !important;
            border: none !important;
            box-shadow: none !important;
        }
    }
</style>
@endsection
