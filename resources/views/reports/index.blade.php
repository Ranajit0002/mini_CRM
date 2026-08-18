@extends('layouts.app')

@section('content')
<div class="container py-4">
    <h2 class="mb-4"><i class="bi bi-bar-chart-fill"></i> Sales Reports</h2>

    <!-- Summary Cards -->
    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="card text-white bg-dark shadow-sm">
                <div class="card-body">
                    <h6 class="card-title text-uppercase text-muted">Total Leads</h6>
                    <h3>{{ $totalLeads }}</h3>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card text-white bg-success shadow-sm">
                <div class="card-body">
                    <h6 class="card-title text-uppercase text-white-50">Converted Leads</h6>
                    <h3>{{ $convertedLeadsCount }}</h3>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card text-white bg-danger shadow-sm">
                <div class="card-body">
                    <h6 class="card-title text-uppercase text-white-50">Lost Leads</h6>
                    <h3>{{ $lostLeadsCount }}</h3>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card bg-light shadow-sm">
                <div class="card-body">
                    <h6 class="card-title text-uppercase text-muted">Total Expected Revenue</h6>
                    <h3 class="text-primary">${{ number_format($totalExpectedRevenue, 2) }}</h3>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card bg-light shadow-sm">
                <div class="card-body">
                    <h6 class="card-title text-uppercase text-muted">Total Converted Revenue</h6>
                    <h3 class="text-success">${{ number_format($totalConvertedRevenue, 2) }}</h3>
                </div>
            </div>
        </div>
    </div>

    <!-- Sales User Wise Report Table -->
    <div class="card shadow-sm">
        <div class="card-header bg-dark text-white">
            <h5 class="mb-0"><i class="bi bi-person-badge"></i> Sales User Wise Report</h5>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-striped table-hover mb-0 align-middle">
                    <thead class="table-secondary">
                        <tr>
                            <th>Sales User</th>
                            <th>Leads</th>
                            <th>Converted</th>
                            <th>Revenue</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($salesUserReports as $report)
                        <tr>
                            <td>{{ $report->name }}</td>
                            <td>{{ $report->total_leads }}</td>
                            <td>{{ $report->converted_leads_count }}</td>
                            <td>${{ number_format($report->converted_revenue ?? 0, 2) }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="text-center py-4 text-muted">No sales users found.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection