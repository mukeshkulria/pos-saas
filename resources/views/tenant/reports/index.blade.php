@extends('layouts.tenant')

@section('header_title', 'Analytical Reports')

@section('content')
<div class="row mb-4">
    <div class="col-12">
        <form method="GET" action="{{ route('tenant.reports.index') }}" class="d-flex align-items-center gap-2">
            @if(Auth::user()->hasRole('Head Office'))
                <label for="store_id" class="text-nowrap mb-0 fw-semibold text-muted">Store Filter:</label>
                <select name="store_id" id="store_id" class="form-select w-auto" onchange="this.form.submit()">
                    <option value="">All Stores Combined</option>
                    @foreach($stores as $st)
                        <option value="{{ $st->id }}" {{ $storeId == $st->id ? 'selected' : '' }}>{{ $st->name }}</option>
                    @endforeach
                </select>
            @endif
        </form>
    </div>
</div>

<div class="row">
    <!-- Total Revenue card -->
    <div class="col-md-4">
        <div class="glass-card">
            <h6 class="text-muted fw-bold text-uppercase mb-1" style="font-size: 0.8rem;">Net Sales Revenue</h6>
            <h2 class="mb-0 fw-bold text-success">₹{{ number_format($totalRevenue, 2) }}</h2>
        </div>
    </div>
    <!-- Total Orders card -->
    <div class="col-md-4">
        <div class="glass-card">
            <h6 class="text-muted fw-bold text-uppercase mb-1" style="font-size: 0.8rem;">Completed Orders</h6>
            <h2 class="mb-0 fw-bold text-info">{{ $totalSales }}</h2>
        </div>
    </div>
    <!-- Discounts card -->
    <div class="col-md-4">
        <div class="glass-card">
            <h6 class="text-muted fw-bold text-uppercase mb-1" style="font-size: 0.8rem;">Total Discounts Granted</h6>
            <h2 class="mb-0 fw-bold text-danger">₹{{ number_format($totalDiscount, 2) }}</h2>
        </div>
    </div>
</div>

<div class="row mt-4">
    <!-- Store-Wise split (for Head Office only) -->
    @if(Auth::user()->hasRole('Head Office') && !$storeId)
        <div class="col-md-6 mb-4">
            <div class="glass-card h-100">
                <h5 class="fw-bold mb-3"><i class="bi bi-geo-alt-fill text-primary"></i> Store-wise Revenue Split</h5>
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Store Name</th>
                                <th class="text-end">Revenue Split</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($storeWise as $sw)
                                <tr>
                                    <td class="fw-semibold">{{ $sw->name }}</td>
                                    <td class="text-end text-success fw-bold">₹{{ number_format($sw->revenue, 2) }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="2" class="text-center text-muted py-3">No sales data available.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    @endif

    <!-- Top Selling Products -->
    <div class="col-md-{{ (Auth::user()->hasRole('Head Office') && !$storeId) ? '6' : '12' }} mb-4">
        <div class="glass-card h-100">
            <h5 class="fw-bold mb-3"><i class="bi bi-star-fill text-warning"></i> Best Selling Products</h5>
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Product</th>
                            <th>SKU</th>
                            <th class="text-center">Units Sold</th>
                            <th class="text-end">Revenue</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($topProducts as $tp)
                            <tr>
                                <td class="fw-semibold">{{ $tp->name }}</td>
                                <td><code>{{ $tp->sku }}</code></td>
                                <td class="text-center">{{ $tp->quantity_sold }}</td>
                                <td class="text-end text-success">₹{{ number_format($tp->revenue, 2) }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center text-muted py-3">No sales items logged.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<div class="row mt-2">
    <!-- Daily Sales Log -->
    <div class="col-12">
        <div class="glass-card">
            <h5 class="fw-bold mb-3"><i class="bi bi-calendar-event-fill text-info"></i> Daily Revenue Log</h5>
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Date</th>
                            <th class="text-center">Orders Count</th>
                            <th class="text-end">Daily Revenue</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($dailySales as $day)
                            <tr>
                                <td class="fw-semibold">{{ \Carbon\Carbon::parse($day->date)->format('d-M-Y') }}</td>
                                <td class="text-center"><span class="badge bg-secondary p-2">{{ $day->count }}</span></td>
                                <td class="text-end text-success fw-bold">₹{{ number_format($day->revenue, 2) }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="text-center text-muted py-4">No daily logs found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
