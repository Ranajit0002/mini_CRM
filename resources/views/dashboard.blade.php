@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="fw-bold mb-1"><i class="bi bi-speedometer2"></i> Dashboard</h2>
        <p class="text-muted mb-0">
            Welcome back, <strong>{{ Auth::user()->name }}</strong>! 
        </p>
    </div>
    <div>
        <a href="{{ route('leads.create') }}" class="btn btn-dark shadow-sm">
            <i class="bi bi-plus-lg me-1"></i> Add New Lead
        </a>
    </div>
</div>

<div class="row g-4 mb-4">
    <div class="col-md-3">
        <div class="card shadow-sm border-4 bg-dark text-white h-100">
            <div class="card-body d-flex align-items-center justify-content-between">
                <div>
                    <h6 class="text-uppercase text-white-50 small fw-semibold mb-1">Total Leads</h6>
                    <h2 class="fw-bold mb-0">{{ number_format($totalLeads ?? 0) }}</h2>
                </div>
                <i class="bi bi-people-fill fs-1 text-white-50"></i>
            </div>
        </div>
    </div>
    
    <div class="col-md-3">
        <div class="card shadow-sm border-4 bg-success text-white h-100">
            <div class="card-body d-flex align-items-center justify-content-between">
                <div>
                    <h6 class="text-uppercase text-white-50 small fw-semibold mb-1">Converted Leads</h6>
                    <h2 class="fw-bold mb-0">{{ number_format($convertedLeads ?? 0) }}</h2>
                </div>
                <i class="bi bi-check-circle-fill fs-1 text-white-50"></i>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card shadow-sm border-4 bg-warning text-dark h-100">
            <div class="card-body d-flex align-items-center justify-content-between">
                <div>
                    <h6 class="text-uppercase text-black-50 small fw-semibold mb-1">Pending Follow-ups</h6>
                    <h2 class="fw-bold mb-0">{{ number_format($pendingFollowUps ?? 0) }}</h2>
                </div>
                <i class="bi bi-clock-history fs-1 text-black-50"></i>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card shadow-sm border-4 bg-info text-dark h-100">
            <div class="card-body d-flex align-items-center justify-content-between">
                <div>
                    <h6 class="text-uppercase text-muted small fw-semibold mb-1">Converted Revenue</h6>
                    <h2 class="fw-bold text-success mb-0">${{ number_format($totalRevenue ?? 0, 2) }}</h2>
                </div>
                <i class="bi bi-currency-dollar fs-1 text-success opacity-50"></i>
            </div>
        </div>
    </div>
</div>

<div class="row g-4">
    <div class="col-md-6">
        <div class="card shadow-sm border-0 h-100">
            <div class="card-body d-flex flex-column justify-content-between p-4">
                <div>
                    <h5 class="card-title fw-bold d-flex align-items-center gap-2">
                        <i class="bi bi-people text-primary"></i> Lead Management
                    </h5>
                    <p class="text-muted mb-0">View, filter, edit, and track all active customer leads effectively.</p>
                </div>
                <a href="{{ route('leads.index') }}" class="btn btn-outline-dark mt-3 align-self-start">
                    Go to Leads <i class="bi bi-arrow-right ms-1"></i>
                </a>
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card shadow-sm border-0 h-100">
            <div class="card-body d-flex flex-column justify-content-between p-4">
                <div>
                    <h5 class="card-title fw-bold d-flex align-items-center gap-2">
                        <i class="bi bi-calendar-check text-warning"></i> Follow-Up Schedule
                    </h5>
                    <p class="text-muted mb-0">Check upcoming and pending follow-ups to keep lead conversions active.</p>
                </div>
                <a href="{{ route('follow-ups.upcoming') }}" class="btn btn-outline-dark mt-3 align-self-start">
                    View Follow-ups <i class="bi bi-arrow-right ms-1"></i>
                </a>
            </div>
        </div>
    </div>
</div>
@endsection