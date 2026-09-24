@extends('layouts.app')

@section('content')
<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 gap-3">
    <div>
        <h2 class="fw-bold mb-1"><i class="bi bi-calendar-check me-2"></i>Upcoming & Overdue Follow-ups</h2>
        <p class="text-muted mb-0">Track and manage scheduled follow-up tasks to maintain active sales engagements.</p>
    </div>
    <div>
        <a href="{{ route('leads.index') }}" class="btn btn-outline-dark shadow-sm">
            <i class="bi bi-people me-1"></i> View All Leads
        </a>
    </div>
</div>

@if(session('success'))
<div class="alert alert-success alert-dismissible fade show mb-4" role="alert">
    {{ session('success') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>
@endif

<div class="card shadow-sm border-0">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-4">Lead / Contact</th>
                        <th>Scheduled Date</th>
                        <th>Notes</th>
                        <th>Assigned To</th>
                        <th class="text-end pe-4">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($followUps ?? [] as $followUp)
                    <tr>
                        <td class="ps-4">
                            <a href="{{ route('leads.show', optional($followUp)->lead_id ?? 0) }}" class="fw-bold text-decoration-none text-dark">
                                {{ optional(optional($followUp)->lead)->name ?? 'N/A' }}
                            </a>
                            <div class="small text-muted">{{ optional(optional($followUp)->lead)->phone ?? 'No Phone' }}</div>
                        </td>
                        <td>
                            @php
                            $dateVal = optional($followUp)->follow_up_date;
                            $carbonDate = $dateVal ? \Carbon\Carbon::parse($dateVal) : null;
                            $isOverdue = $carbonDate ? ($carbonDate->isPast() && !$carbonDate->isToday()) : false;
                            $isToday = $carbonDate ? $carbonDate->isToday() : false;
                            @endphp
                            <span class="fw-semibold {{ $isOverdue ? 'text-danger' : ($isToday ? 'text-warning' : 'text-dark') }}">
                                {{ $carbonDate ? $carbonDate->format('M d, Y') : 'N/A' }}
                            </span>
                            <br>
                            @if($isOverdue)
                            <span class="badge bg-danger">Overdue</span>
                            @elseif($isToday)
                            <span class="badge bg-warning text-dark">Due Today</span>
                            @else
                            <span class="badge bg-secondary">Upcoming</span>
                            @endif
                        </td>
                        <td class="text-wrap" style="max-width: 250px;">
                            <small class="text-secondary">{{ optional($followUp)->notes }}</small>
                        </td>
                        <td>
                            <span class="badge bg-light text-dark border">
                                {{ optional(optional(optional($followUp)->lead)->user)->name ?? 'Unassigned' }}
                            </span>
                        </td>
                        <td class="text-end pe-4">
                            <div class="d-flex justify-content-end gap-2">
                                <form action="{{ route('follow-ups.complete', optional($followUp)->id ?? 0) }}" method="POST">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="btn btn-sm btn-success d-inline-flex align-items-center gap-1">
                                        <i class="bi bi-check-lg"></i> Complete
                                    </button>
                                </form>

                                <a href="{{ route('leads.show', optional($followUp)->lead_id ?? 0) }}" class="btn btn-sm btn-outline-dark">
                                    <i class="bi bi-eye"></i> View Lead
                                </a>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center py-5 text-muted">
                            <i class="bi bi-calendar-x fs-1 d-block mb-2 text-secondary"></i>
                            No upcoming or overdue follow-ups scheduled at this time.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @if(isset($followUps) && method_exists($followUps, 'links'))
    <div class="card-footer bg-white border-0 py-3">
        {{ $followUps->links() }}
    </div>
    @endif
</div>
@endsection