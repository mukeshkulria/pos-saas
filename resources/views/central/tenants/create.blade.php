@extends('layouts.central')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8 col-lg-6">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h3 class="fw-bold mb-0">Provision New Tenant</h3>
            <a href="{{ route('central.tenants.index') }}" class="btn btn-outline-secondary">
                <i class="bi bi-arrow-left me-1"></i> Back
            </a>
        </div>

        <div class="glass-card">
            <form method="POST" action="{{ route('central.tenants.store') }}">
                @csrf

                @if($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
                
                <div class="mb-3">
                    <label for="company_name" class="form-label">Company Name</label>
                    <input type="text" class="form-control" id="company_name" name="company_name" placeholder="e.g. Vishal Mega Mart" value="{{ old('company_name') }}" required>
                </div>

                <div class="mb-3">
                    <label for="id" class="form-label">Tenant unique ID (Slug)</label>
                    <input type="text" class="form-control" id="id" name="id" placeholder="e.g. vishal" value="{{ old('id') }}" required>
                    <div class="form-text text-muted">Only lowercase alphabets and numbers are allowed. E.g. 'dmart'</div>
                </div>

                <div class="mb-4">
                    <label for="domain" class="form-label">Custom Domain / Subdomain</label>
                    <div class="input-group">
                        <input type="text" class="form-control" id="domain" name="domain" placeholder="e.g. vishal.localhost" value="{{ old('domain') }}" required>
                    </div>
                    <div class="form-text text-muted">Must end in localhost or be mapped to local server. E.g. 'vishal.localhost'</div>
                </div>

                <button type="submit" class="btn btn-primary w-100 py-2.5">
                    <i class="bi bi-cloud-plus-fill me-1"></i> Provision Tenant Databases
                </button>
            </form>
        </div>
    </div>
</div>
@endsection
