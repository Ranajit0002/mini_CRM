@extends('layouts.app')

@section('content')

<!-- Header Row -->
<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 gap-3">
    <div>
        <h2 class="fw-bold mb-1"><i class="bi bi-people-fill me-2"></i>Leads Management</h2>
        <p class="text-muted mb-0">Search, filter, and track all customer leads across your sales pipeline.</p>
    </div>
    <div>
        <a href="{{ route('leads.create') }}" class="btn btn-dark shadow-sm">
            <i class="bi bi-plus-lg me-1"></i> Add New Lead
        </a>
    </div>
</div>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show mb-4" role="alert">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

<!-- Search and Filters Card -->
<div class="card shadow-sm border-0 mb-4">
    <div class="card-body p-3">
        <form method="GET" action="{{ route('leads.index') }}" class="row g-2">
            <div class="col-md-3">
                <input type="text" name="search" class="form-control form-control-sm" placeholder="Search by name, company, email..." value="{{ request('search') }}">
            </div>
            
            <div class="col-md-2">
                <select name="status" class="form-select form-select-sm">
                    <option value="">All Statuses</option>
                    <option value="new" {{ request('status') === 'new' ? 'selected' : '' }}>New</option>
                    <option value="contacted" {{ request('status') === 'contacted' ? 'selected' : '' }}>Contacted</option>
                    <option value="qualified" {{ request('status') === 'qualified' ? 'selected' : '' }}>Qualified</option>
                    <option value="converted" {{ request('status') === 'converted' ? 'selected' : '' }}>Converted</option>
                    <option value="lost" {{ request('status') === 'lost' ? 'selected' : '' }}>Lost</option>
                </select>
            </div>

            @if(optional(Auth::user())->role === 'admin')
                <div class="col-md-2">
                    <select name="user_id" class="form-select form-select-sm">
                        <option value="">All Sales Reps</option>
                        @foreach($salesUsers ?? [] as $su)
                            <option value="{{ optional($su)->id }}" {{ request('user_id') == optional($su)->id ? 'selected' : '' }}>
                                {{ optional($su)->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
            @endif

            <div class="col-md-2">
                <select name="source" class="form-select form-select-sm">
                    <option value="">All Sources</option>
                    <option value="website" {{ request('source') === 'website' ? 'selected' : '' }}>Website</option>
                    <option value="call" {{ request('source') === 'call' ? 'selected' : '' }}>Call</option>
                    <option value="referral" {{ request('source') === 'referral' ? 'selected' : '' }}>Referral</option>
                </select>
            </div>

            <div class="col-md-3 d-flex gap-2">
                <input type="date" name="date_from" class="form-control form-control-sm" title="From Date" value="{{ request('date_from') }}">
                <input type="date" name="date_to" class="form-control form-control-sm" title="To Date" value="{{ request('date_to') }}">
            </div>

            <div class="col-12 d-flex justify-content-end gap-2 pt-2 border-top mt-2">
                <a href="{{ route('leads.index') }}" class="btn btn-light border btn-sm">
                    <i class="bi bi-arrow-counterclockwise me-1"></i> Reset Filters
                </a>
                <button type="submit" class="btn btn-dark btn-sm">
                    <i class="bi bi-search me-1"></i> Apply Filters
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Leads Table Card -->
<div class="card shadow-sm border-0">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-4">#</th>
                        <th>Name</th>
                        <th>Company</th>
                        <th>Source</th>
                        <th>Status</th>
                        <th>Assigned To</th>
                        <th>Value</th>
                        <th class="text-end pe-4">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($leads ?? [] as $lead)
                        <tr>
                            <td class="ps-4 text-muted small">{{ optional($lead)->id }}</td>
                            <td>
                                <a href="{{ route('leads.show', optional($lead)->id ?? 0) }}" class="fw-bold text-dark text-decoration-none">
                                    {{ optional($lead)->name }}
                                </a>
                                @if(optional($lead)->phone)
                                    <div class="text-muted small"><i class="bi bi-telephone me-1"></i>{{ optional($lead)->phone }}</div>
                                @endif
                            </td>
                            <td>{{ optional($lead)->company ?? '—' }}</td>
                            <td>
                                <span class="badge bg-light text-dark border">{{ ucfirst(optional($lead)->source ?? 'N/A') }}</span>
                            </td>
                            <td>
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
                            </td>
                            <td class="small">{{ optional(optional($lead)->user)->name ?? 'Unassigned' }}</td>
                            <td class="fw-semibold text-success">
                                ${{ number_format(optional($lead)->expected_value ?? optional($lead)->value ?? 0, 2) }}
                            </td>
                            <td class="text-end pe-4">
                                <div class="btn-group btn-group-sm">
                                    <a href="{{ route('leads.show', optional($lead)->id ?? 0) }}" class="btn btn-outline-dark" title="View Lead">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    <a href="{{ route('leads.edit', optional($lead)->id ?? 0) }}" class="btn btn-outline-dark" title="Edit Lead">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    @if(optional(Auth::user())->role === 'admin')
                                        <form action="{{ route('leads.destroy', optional($lead)->id ?? 0) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this lead?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-outline-danger" title="Delete Lead">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center py-5 text-muted">
                                <i class="bi bi-people fs-1 d-block mb-2 text-secondary"></i>
                                No leads found matching your specified criteria.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @if(isset($leads) && method_exists($leads, 'links'))
        <div class="card-footer bg-white border-0 py-3">
            {{ $leads->appends(request()->query())->links() }}
        </div>
    @endif
</div>
@endsection