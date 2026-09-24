@extends('layouts.app')

@section('content')
<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 gap-3">
    <div>
        <h2 class="fw-bold mb-1"><i class="bi bi-bar-chart-fill me-2"></i>Sales & Analytics Reports</h2>
        <p class="text-muted mb-0">Overview of pipeline performance, revenue conversion, and team performance metrics.</p>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="card shadow-sm border-0 h-100">
            <div class="card-body p-3">
                <div class="text-muted small text-uppercase fw-semibold mb-1">Total Pipeline Leads</div>
                <div class="d-flex align-items-center justify-content-between">
                    <h3 class="fw-bold mb-0 text-dark">{{ number_format($totalLeads ?? 0) }}</h3>
                    <div class="rounded-circle bg-light p-2 text-dark"><i class="bi bi-people fs-4"></i></div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card shadow-sm h-100 border-start border-success border-4">
            <div class="card-body p-3">
                <div class="text-muted small text-uppercase fw-semibold mb-1">Converted Deals</div>
                <div class="d-flex align-items-center justify-content-between">
                    <h3 class="fw-bold mb-0 text-success">{{ number_format($convertedLeadsCount ?? 0) }}</h3>
                    <div class="rounded-circle bg-success-subtle p-2 text-success"><i class="bi bi-check-circle fs-4"></i></div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card shadow-sm h-100 border-start border-danger border-4">
            <div class="card-body p-3">
                <div class="text-muted small text-uppercase fw-semibold mb-1">Lost Opportunities</div>
                <div class="d-flex align-items-center justify-content-between">
                    <h3 class="fw-bold mb-0 text-danger">{{ number_format($lostLeadsCount ?? 0) }}</h3>
                    <div class="rounded-circle bg-danger-subtle p-2 text-danger"><i class="bi bi-x-circle fs-4"></i></div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card shadow-sm border-0 h-100">
            <div class="card-body p-3">
                <div class="text-muted small text-uppercase fw-semibold mb-1">Expected Pipeline Value</div>
                <div class="d-flex align-items-center justify-content-between">
                    <h3 class="fw-bold mb-0 text-primary">${{ number_format($totalExpectedRevenue ?? 0, 2) }}</h3>
                    <div class="rounded-circle bg-primary-subtle p-2 text-primary"><i class="bi bi-currency-dollar fs-4"></i></div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card shadow-sm border-0 h-100">
            <div class="card-body p-3">
                <div class="text-muted small text-uppercase fw-semibold mb-1">Total Converted Revenue</div>
                <div class="d-flex align-items-center justify-content-between">
                    <h3 class="fw-bold mb-0 text-success">${{ number_format($totalConvertedRevenue ?? 0, 2) }}</h3>
                    <div class="rounded-circle bg-success-subtle p-2 text-success"><i class="bi bi-graph-up-arrow fs-4"></i></div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="card shadow-sm border-0">
    <div class="card-header bg-white border-bottom py-3">
        <h5 class="fw-bold mb-0"><i class="bi bi-person-badge me-2 text-dark"></i>Sales Representative Breakdown</h5>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-4">Sales Representative</th>
                        <th class="text-center">Assigned Leads</th>
                        <th class="text-center">Converted</th>
                        <th class="text-center">Conversion Rate</th>
                        <th class="text-end pe-4">Converted Revenue</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($salesUserReports ?? [] as $report)
                    <tr>
                        <td class="ps-4">
                            <span class="fw-bold text-dark">{{ optional($report)->name }}</span>
                            <div class="text-muted small">{{ optional($report)->email ?? '' }}</div>
                        </td>
                        <td class="text-center">{{ number_format(optional($report)->total_leads ?? 0) }}</td>
                        <td class="text-center">
                            <span class="badge bg-success-subtle text-success px-2 py-1">{{ number_format(optional($report)->converted_leads_count ?? 0) }}</span>
                        </td>
                        <td class="text-center">
                            <span class="fw-semibold">
                                {{ (optional($report)->total_leads ?? 0) > 0 ? round(((optional($report)->converted_leads_count ?? 0) / optional($report)->total_leads) * 100, 1) : 0 }}%
                            </span>
                        </td>
                        <td class="text-end pe-4 fw-bold text-success">
                            ${{ number_format(optional($report)->converted_revenue ?? 0, 2) }}
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center py-5 text-muted">
                            <i class="bi bi-person-x fs-1 d-block mb-2 text-secondary"></i>
                            No sales performance data available.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection