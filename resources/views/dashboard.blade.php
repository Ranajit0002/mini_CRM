@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold mb-1"><i class="bi bi-speedometer2"></i> Dashboard</h2>
            <p class="text-muted mb-0">Welcome back, {{ Auth::user()->name }}! (<span class="text-uppercase fw-semibold">{{ Auth::user()->role }}</span>)</p>
        </div>
        <div>
            <a href="{{ route('leads.create') }}" class="btn btn-dark">
                <i class="bi bi-plus-lg"></i> Add New Lead
            </a>
        </div>
    </div>
    <div class="row g-4 mb-4">
        <div class="col-md-3">
            <div class="card shadow-sm border-0 bg-dark text-white">
                <div class="card-body">
                    <h6 class="text-uppercase text-white-50 small">Total Leads</h6>
                    <h2 class="fw-bold mb-0">{{ $totalLeads ?? 0 }}</h2>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card shadow-sm border-0 bg-success text-white">
                <div class="card-body">
                    <h6 class="text-uppercase text-white-50 small">Converted Leads</h6>
                    <h2 class="fw-bold mb-0">{{ $convertedLeads ?? 0 }}</h2>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card shadow-sm border-0 bg-warning text-dark">
                <div class="card-body">
                    <h6 class="text-uppercase text-black-50 small">Pending Follow-ups</h6>
                    <h2 class="fw-bold mb-0">{{ $pendingFollowUps ?? 0 }}</h2>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card shadow-sm border-0 bg-light">
                <div class="card-body">
                    <h6 class="text-uppercase text-muted small">Converted Revenue</h6>
                    <h2 class="fw-bold text-success mb-0">${{ number_format($totalRevenue ?? 0, 2) }}</h2>
                </div>
            </div>
        </div>
    </div>
    <div class="row g-4">
        <div class="col-md-6">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-body d-flex flex-column justify-content-between p-4">
                    <div>
                        <h5 class="card-title fw-bold"><i class="bi bi-people text-primary"></i> Lead Management</h5>
                        <p class="text-muted">View, filter, edit, and track all your active customer leads efficiently.</p>
                    </div>
                    <a href="{{ route('leads.index') }}" class="btn btn-outline-dark mt-3 align-self-start">
                        Go to Leads <i class="bi bi-arrow-right"></i>
                    </a>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-body d-flex flex-column justify-content-between p-4">
                    <div>
                        <h5 class="card-title fw-bold"><i class="bi bi-calendar-check text-warning"></i> Follow-Up Schedule</h5>
                        <p class="text-muted">Check your upcoming and pending follow-ups to stay on top of sales conversion.</p>
                    </div>
                    <a href="{{ route('follow-ups.upcoming') }}" class="btn btn-outline-dark mt-3 align-self-start">
                        View Follow-ups <i class="bi bi-arrow-right"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection