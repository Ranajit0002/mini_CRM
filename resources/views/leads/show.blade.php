@extends('layouts.app')

@section('content')

<!-- Header Row -->
<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 gap-3">
    <div>
        <div class="d-flex align-items-center gap-2 mb-1">
            <h2 class="fw-bold mb-0">{{ optional($lead)->name }}</h2>
            @if(optional($lead)->status === 'converted')
                <span class="badge bg-success">Converted</span>
            @elseif(optional($lead)->status === 'lost')
                <span class="badge bg-danger">Lost</span>
            @elseif(optional($lead)->status === 'qualified')
                <span class="badge bg-primary">Qualified</span>
            @elseif(optional($lead)->status === 'contacted')
                <span class="badge bg-info text-dark">Contacted</span>
            @else
                <span class="badge bg-warning text-dark">New</span>
            @endif
        </div>
        <p class="text-muted mb-0">
            <i class="bi bi-building me-1"></i>{{ optional($lead)->company ?? 'No Company Listed' }}
        </p>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('leads.index') }}" class="btn btn-outline-secondary btn-sm">
            <i class="bi bi-arrow-left me-1"></i> Back to Leads
        </a>
        <a href="{{ route('leads.edit', optional($lead)->id ?? 0) }}" class="btn btn-dark btn-sm">
            <i class="bi bi-pencil me-1"></i> Edit Lead
        </a>
        @if(optional(Auth::user())->role === 'admin')
            <form action="{{ route('leads.destroy', optional($lead)->id ?? 0) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this lead?')">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-outline-danger btn-sm">
                    <i class="bi bi-trash me-1"></i> Delete
                </button>
            </form>
        @endif
    </div>
</div>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show mb-4" role="alert">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

<div class="row g-4">
    <!-- Left Column: Lead Information & Follow-ups -->
    <div class="col-lg-8">
        <div class="card shadow-sm border-0 mb-4">
            <div class="card-header bg-white border-bottom py-3">
                <h5 class="fw-bold mb-0"><i class="bi bi-person-lines-fill me-2 text-dark"></i>Lead Details</h5>
            </div>
            <div class="card-body p-4">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="text-muted small d-block mb-1">Email Address</label>
                        <a href="mailto:{{ optional($lead)->email }}" class="fw-semibold text-dark text-decoration-none">
                            <i class="bi bi-envelope me-2"></i>{{ optional($lead)->email }}
                        </a>
                    </div>
                    <div class="col-md-6">
                        <label class="text-muted small d-block mb-1">Phone Number</label>
                        <a href="tel:{{ optional($lead)->phone }}" class="fw-semibold text-dark text-decoration-none">
                            <i class="bi bi-telephone me-2"></i>{{ optional($lead)->phone ?? 'N/A' }}
                        </a>
                    </div>
                    <div class="col-md-6">
                        <label class="text-muted small d-block mb-1">Lead Source</label>
                        <span class="badge bg-light text-dark border fw-normal">
                            {{ ucfirst(optional($lead)->source ?? 'N/A') }}
                        </span>
                    </div>
                    <div class="col-md-6">
                        <label class="text-muted small d-block mb-1">Expected Deal Value</label>
                        <span class="fw-bold text-success fs-5">
                            ${{ number_format(optional($lead)->expected_value ?? optional($lead)->value ?? 0, 2) }}
                        </span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Follow-Ups Management Section -->
        <div class="card shadow-sm border-0 mb-4">
            <div class="card-header bg-white border-bottom py-3 d-flex justify-content-between align-items-center">
                <h5 class="fw-bold mb-0"><i class="bi bi-calendar-check me-2 text-dark"></i>Follow-Up History</h5>
                <button type="button" class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#addFollowUpModal">
                    <i class="bi bi-plus-lg me-1"></i> Add Follow-Up
                </button>
            </div>
            <div class="card-body p-0">
                <div class="list-group list-group-flush">
                    @forelse(optional(optional($lead)->followUps)->sortByDesc('follow_up_date') ?? [] as $followUp)
                        <div class="list-group-item p-3">
                            <div class="d-flex justify-content-between align-items-start mb-2">
                                <div>
                                    <span class="fw-bold text-dark me-2">
                                        {{ optional($followUp)->follow_up_date ? \Carbon\Carbon::parse(optional($followUp)->follow_up_date)->format('M d, Y') : 'N/A' }}
                                    </span>
                                    @if(optional($followUp)->status === 'completed')
                                        <span class="badge bg-success">Completed</span>
                                    @else
                                        <span class="badge bg-warning text-dark">Pending</span>
                                    @endif
                                </div>
                                @if(optional($followUp)->status === 'pending')
                                    <form action="{{ route('follow-ups.complete', optional($followUp)->id ?? 0) }}" method="POST">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="btn btn-sm btn-outline-success">
                                            <i class="bi bi-check-lg"></i> Mark Done
                                        </button>
                                    </form>
                                @endif
                            </div>
                            <p class="mb-0 text-secondary small">{{ optional($followUp)->notes }}</p>
                        </div>
                    @empty
                        <div class="text-center py-4 text-muted">
                            <i class="bi bi-calendar-x fs-3 d-block mb-1 text-secondary"></i>
                            <span>No follow-ups recorded for this lead yet.</span>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>

        <!-- System Metadata -->
        <div class="card shadow-sm border-0">
            <div class="card-header bg-white border-bottom py-3">
                <h5 class="fw-bold mb-0"><i class="bi bi-clock-history me-2 text-dark"></i>Timeline</h5>
            </div>
            <div class="card-body p-4">
                <div class="row g-3 small">
                    <div class="col-md-6">
                        <span class="text-muted d-block">Created At</span>
                        <span class="fw-semibold">{{ optional($lead)->created_at ? optional($lead)->created_at->format('M d, Y - h:i A') : 'N/A' }}</span>
                    </div>
                    <div class="col-md-6">
                        <span class="text-muted d-block">Last Updated</span>
                        <span class="fw-semibold">{{ optional($lead)->updated_at ? optional($lead)->updated_at->format('M d, Y - h:i A') : 'N/A' }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Right Column: Representative & Quick Info -->
    <div class="col-lg-4">
        <div class="card shadow-sm border-0 mb-4">
            <div class="card-header bg-white border-bottom py-3">
                <h5 class="fw-bold mb-0"><i class="bi bi-person-badge me-2 text-dark"></i>Assigned Rep</h5>
            </div>
            <div class="card-body p-4">
                @if(optional($lead)->user)
                    <div class="d-flex align-items-center gap-3">
                        <div class="rounded-circle bg-dark text-white d-flex align-items-center justify-content-center fw-bold fs-5" style="width: 48px; height: 48px;">
                            {{ strtoupper(substr(optional(optional($lead)->user)->name ?? 'U', 0, 1)) }}
                        </div>
                        <div>
                            <h6 class="fw-bold mb-0">{{ optional(optional($lead)->user)->name }}</h6>
                            <small class="text-muted">{{ optional(optional($lead)->user)->email }}</small>
                            <div>
                                <span class="badge bg-secondary mt-1">{{ ucfirst(optional(optional($lead)->user)->role ?? 'Sales') }}</span>
                            </div>
                        </div>
                    </div>
                @else
                    <div class="text-center py-3 text-muted">
                        <i class="bi bi-person-x fs-2 d-block mb-1"></i>
                        <span>No sales rep assigned to this lead.</span>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Add Follow-Up Modal -->
<div class="modal fade" id="addFollowUpModal" tabindex="-1" aria-labelledby="addFollowUpModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="{{ route('follow-ups.store', optional($lead)->id ?? 0) }}" method="POST">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title fw-bold" id="addFollowUpModalLabel">Schedule Follow-Up</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="follow_up_date" class="form-label fw-semibold">Scheduled Date</label>
                        <input type="date" class="form-control" id="follow_up_date" name="follow_up_date" required min="{{ date('Y-m-d') }}">
                    </div>
                    <div class="mb-3">
                        <label for="notes" class="form-label fw-semibold">Notes / Objectives</label>
                        <textarea class="form-control" id="notes" name="notes" rows="3" placeholder="Log details or action items for this follow-up..." required></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Schedule Task</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection