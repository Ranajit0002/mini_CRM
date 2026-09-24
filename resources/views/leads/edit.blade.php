@extends('layouts.app')

@section('content')

<!-- Header Row -->
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="fw-bold mb-1"><i class="bi bi-pencil-square me-2"></i>Edit Lead</h2>
        <p class="text-muted mb-0">Update contact details, lead status, and assigned representative.</p>
    </div>
    <div>
        <a href="{{ route('leads.index') }}" class="btn btn-outline-dark shadow-sm">
            <i class="bi bi-arrow-left me-1"></i> Back to Leads
        </a>
    </div>
</div>

<!-- Edit Lead Form Card -->
<div class="card shadow-sm border-0">
    <div class="card-body p-4">
        <form action="{{ route('leads.update', optional($lead)->id ?? 0) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="row g-3 mb-3">
                <!-- Name -->
                <div class="col-md-6">
                    <label for="name" class="form-label fw-semibold">Lead Name <span class="text-danger">*</span></label>
                    <input type="text" name="name" id="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', optional($lead)->name) }}" required>
                    @error('name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Email -->
                <div class="col-md-6">
                    <label for="email" class="form-label fw-semibold">Email Address <span class="text-danger">*</span></label>
                    <input type="email" name="email" id="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email', optional($lead)->email) }}" required>
                    @error('email')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="row g-3 mb-3">
                <!-- Phone -->
                <div class="col-md-6">
                    <label for="phone" class="form-label fw-semibold">Phone Number</label>
                    <input type="text" name="phone" id="phone" class="form-control @error('phone') is-invalid @enderror" value="{{ old('phone', optional($lead)->phone) }}">
                    @error('phone')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Company -->
                <div class="col-md-6">
                    <label for="company" class="form-label fw-semibold">Company</label>
                    <input type="text" name="company" id="company" class="form-control @error('company') is-invalid @enderror" value="{{ old('company', optional($lead)->company) }}">
                    @error('company')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="row g-3 mb-4">
                <!-- Source -->
                <div class="col-md-4">
                    <label for="source" class="form-label fw-semibold">Lead Source <span class="text-danger">*</span></label>
                    <select name="source" id="source" class="form-select @error('source') is-invalid @enderror" required>
                        <option value="website" {{ old('source', optional($lead)->source) === 'website' ? 'selected' : '' }}>Website</option>
                        <option value="call" {{ old('source', optional($lead)->source) === 'call' ? 'selected' : '' }}>Call</option>
                        <option value="referral" {{ old('source', optional($lead)->source) === 'referral' ? 'selected' : '' }}>Referral</option>
                    </select>
                    @error('source')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Status -->
                <div class="col-md-4">
                    <label for="status" class="form-label fw-semibold">Lead Status <span class="text-danger">*</span></label>
                    <select name="status" id="status" class="form-select @error('status') is-invalid @enderror" required>
                        <option value="new" {{ old('status', optional($lead)->status) === 'new' ? 'selected' : '' }}>New</option>
                        <option value="contacted" {{ old('status', optional($lead)->status) === 'contacted' ? 'selected' : '' }}>Contacted</option>
                        <option value="qualified" {{ old('status', optional($lead)->status) === 'qualified' ? 'selected' : '' }}>Qualified</option>
                        <option value="converted" {{ old('status', optional($lead)->status) === 'converted' ? 'selected' : '' }}>Converted</option>
                        <option value="lost" {{ old('status', optional($lead)->status) === 'lost' ? 'selected' : '' }}>Lost</option>
                    </select>
                    @error('status')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Expected Value -->
                <div class="col-md-4">
                    <label for="expected_value" class="form-label fw-semibold">Expected Value ($)</label>
                    <input type="number" step="0.01" name="expected_value" id="expected_value" class="form-control @error('expected_value') is-invalid @enderror" value="{{ old('expected_value', optional($lead)->expected_value ?? optional($lead)->value) }}">
                    @error('expected_value')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Assigned To (Admin Only) -->
                @if(optional(Auth::user())->role === 'admin')
                    <div class="col-md-12 mt-3">
                        <label for="user_id" class="form-label fw-semibold">Assigned Representative</label>
                        <select name="user_id" id="user_id" class="form-select @error('user_id') is-invalid @enderror">
                            <option value="">Unassigned</option>
                            @foreach($users ?? [] as $user)
                                <option value="{{ optional($user)->id }}" {{ old('user_id', optional($lead)->user_id) == optional($user)->id ? 'selected' : '' }}>
                                    {{ optional($user)->name }} ({{ optional($user)->email }})
                                </option>
                            @endforeach
                        </select>
                        @error('user_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                @endif
            </div>

            <!-- Action Buttons -->
            <div class="d-flex justify-content-end gap-2 border-top pt-3">
                <a href="{{ route('leads.index') }}" class="btn btn-light border">Cancel</a>
                <button type="submit" class="btn btn-dark">
                    <i class="bi bi-save me-1"></i> Update Lead
                </button>
            </div>
        </form>
    </div>
</div>
@endsection