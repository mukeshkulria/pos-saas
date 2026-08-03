@extends('layouts.central')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h3 class="fw-bold mb-0">Tenant Subscriptions</h3>
            <a href="{{ route('central.tenants.create') }}" class="btn btn-primary">
                <i class="bi bi-plus-circle me-1"></i> Add New Tenant
            </a>
        </div>

        <div class="glass-card">
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead>
                        <tr>
                            <th>Tenant ID</th>
                            <th>Company Name</th>
                            <th>Domains</th>
                            <th>Status</th>
                            <th>Created At</th>
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($tenants as $tenant)
                            <tr>
                                <td class="fw-semibold"><code>{{ $tenant->id }}</code></td>
                                <td>{{ $tenant->company_name }}</td>
                                <td>
                                    @foreach($tenant->domains as $d)
                                        <a href="http://{{ $d->domain }}:8000" target="_blank" class="badge bg-secondary text-decoration-none p-2 mb-1">
                                            {{ $d->domain }} <i class="bi bi-box-arrow-up-right ms-1"></i>
                                        </a>
                                    @endforeach
                                </td>
                                <td>
                                    @if($tenant->status === 'active')
                                        <span class="badge bg-success p-2">Active</span>
                                    @else
                                        <span class="badge bg-danger p-2">Suspended</span>
                                    @endif
                                </td>
                                <td>{{ $tenant->created_at->format('M d, Y H:i') }}</td>
                                <td class="text-end">
                                    <div class="d-inline-flex gap-2">
                                        <form method="POST" action="{{ route('central.tenants.toggle-suspension', $tenant->id) }}">
                                            @csrf
                                            @if($tenant->status === 'active')
                                                <button type="submit" class="btn btn-warning btn-sm" onclick="return confirm('Are you sure you want to suspend this tenant?')">
                                                    <i class="bi bi-pause-circle"></i> Suspend
                                                </button>
                                            @else
                                                <button type="submit" class="btn btn-success btn-sm">
                                                    <i class="bi bi-play-circle"></i> Activate
                                                </button>
                                            @endif
                                        </form>

                                        <form method="POST" action="{{ route('central.tenants.destroy', $tenant->id) }}">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure you want to delete this tenant and all their databases permanently? This cannot be undone!')">
                                                <i class="bi bi-trash"></i> Delete
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted py-5">
                                    <i class="bi bi-emoji-frown fs-2 d-block mb-2"></i>
                                    No tenants found. Click "Add New Tenant" to get started.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
