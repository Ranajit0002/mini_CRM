@extends('layouts.app')

@section('content')
<div class="d-flex align-items-center justify-content-between mb-4">
    <div>
        <h2 class="fw-bold mb-1"><i class="bi bi-person-plus-fill me-2"></i>Create New Lead</h2>
        <p class="text-muted mb-0">Add a new prospective deal to your sales pipeline.</p>
    </div>
    <a href="{{ route('leads.index') }}" class="btn btn-outline-secondary btn-sm">
        <i class="bi bi-arrow-left me-1"></i> Back to Leads
    </a>
</div>

<div class="card shadow-sm border-0">
    <div class="card-body p-4">
        <form action="{{ route('leads.store') }}" method="POST">
            @csrf

            <div class="row g-3">
                <!-- Basic Info -->
                <div class="col-md-6">
                    <label for="name" class="form-label fw-semibold">Lead Name <span class="text-danger">*</span></label>
                    <input type="text" name="name" id="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name') }}" required placeholder="e.g. John Doe">
                    @error('name')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label for="email" class="form-label fw-semibold">Email Address <span class="text-danger">*</span></label>
                    <input type="email" name="email" id="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email') }}" required placeholder="john@example.com">
                    @error('email')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label for="phone" class="form-label fw-semibold">Phone Number <span class="text-danger">*</span></label>
                    <input type="text" name="phone" id="phone" class="form-control @error('phone') is-invalid @enderror" value="{{ old('phone') }}" required placeholder="+1 (555) 000-0000">
                    @error('phone')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label for="company" class="form-label fw-semibold">Company</label>
                    <input type="text" name="company" id="company" class="form-control @error('company') is-invalid @enderror" value="{{ old('company') }}" placeholder="Acme Corp">
                    @error('company')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <hr class="my-3 text-muted">

                <!-- Deal Metrics -->
                <div class="col-md-4">
                    <label for="source" class="form-label fw-semibold">Lead Source <span class="text-danger">*</span></label>
                    <select name="source" id="source" class="form-select @error('source') is-invalid @enderror" required>
                        <option value="" disabled {{ old('source') ? '' : 'selected' }}>Select source...</option>
                        <option value="website" {{ old('source') === 'website' ? 'selected' : '' }}>Website</option>
                        <option value="call" {{ old('source') === 'call' ? 'selected' : '' }}>Call</option>
                        <option value="referral" {{ old('source') === 'referral' ? 'selected' : '' }}>Referral</option>
                    </select>
                    @error('source')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-4">
                    <label for="status" class="form-label fw-semibold">Initial Status <span class="text-danger">*</span></label>
                    <select name="status" id="status" class="form-select @error('status') is-invalid @enderror" required>
                        <option value="new" {{ old('status') === 'new' ? 'selected' : '' }}>New</option>
                        <option value="contacted" {{ old('status') === 'contacted' ? 'selected' : '' }}>Contacted</option>
                        <option value="qualified" {{ old('status') === 'qualified' ? 'selected' : '' }}>Qualified</option>
                        <option value="converted" {{ old('status') === 'converted' ? 'selected' : '' }}>Converted</option>
                        <option value="lost" {{ old('status') === 'lost' ? 'selected' : '' }}>Lost</option>
                    </select>
                    @error('status')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-4">
                    <label for="expected_value" class="form-label fw-semibold">Expected Value ($)</label>
                    <input type="number" step="0.01" name="expected_value" id="expected_value" class="form-control @error('expected_value') is-invalid @enderror" value="{{ old('expected_value') }}" placeholder="0.00">
                    @error('expected_value')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                @if(optional(Auth::user())->role === 'admin')
                <div class="col-md-12">
                    <label for="user_id" class="form-label fw-semibold">Assign Sales Representative</label>
                    <select name="user_id" id="user_id" class="form-select @error('user_id') is-invalid @enderror">
                        <option value="">Unassigned</option>
                        @foreach($salesUsers ?? [] as $su)
                        <option value="{{ optional($su)->id }}" {{ old('user_id') == optional($su)->id ? 'selected' : '' }}>
                            {{ optional($su)->name }} ({{ optional($su)->email }})
                        </option>
                        @endforeach
                    </select>
                    @error('user_id')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                @endif
            </div>

            <div class="d-flex justify-content-end gap-2 mt-4 pt-3 border-top">
                <a href="{{ route('leads.index') }}" class="btn btn-light border">Cancel</a>
                <button type="submit" class="btn btn-dark"><i class="bi bi-check-lg me-1"></i> Save Lead</button>
            </div>
        </form>
    </div>
</div>
@endsection