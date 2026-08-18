<?php

namespace App\Http\Controllers;

use App\Models\Lead;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReportController extends Controller
{
    /**
     * Display the sales reports page (Admin / Authorized view).
     */
    public function index()
    {
        // Overall Statistics
        $totalLeads = Lead::count();
        $convertedLeadsCount = Lead::where('status', 'converted')->count();
        $lostLeadsCount = Lead::where('status', 'lost')->count();

        $totalExpectedRevenue = Lead::sum('expected_value');
        $totalConvertedRevenue = Lead::where('status', 'converted')->sum('expected_value');

        // Sales User Wise Report: Sales User | Leads | Converted | Revenue
        $salesUserReports = User::where('role', 'sales')
            ->withCount([
                'leads as total_leads',
                'leads as converted_leads_count' => function ($query) {
                    $query->where('status', 'converted');
                }
            ])
            ->withSum([
                'leads as converted_revenue' => function ($query) {
                    $query->where('status', 'converted');
                }
            ], 'expected_value')
            ->get();

        return view('reports.index', compact(
            'totalLeads',
            'convertedLeadsCount',
            'lostLeadsCount',
            'totalExpectedRevenue',
            'totalConvertedRevenue',
            'salesUserReports'
        ));
    }

    /**
     * Display Dashboard with summary statistics.
     */
    public function dashboard()
    {
        $user = Auth::user();

        if ($user->role === 'admin') {
            $totalLeads = Lead::count();
            $convertedLeads = Lead::where('status', 'converted')->count();
            $pendingFollowUps = \App\Models\FollowUp::where('status', 'pending')
                ->whereDate('follow_up_date', '<=', now())
                ->count();
            $totalRevenue = Lead::where('status', 'converted')->sum('expected_value');
        } else {
            $leadIds = Lead::where('user_id', $user->id)->pluck('id');
            $totalLeads = Lead::where('user_id', $user->id)->count();
            $convertedLeads = Lead::where('user_id', $user->id)->where('status', 'converted')->count();
            $pendingFollowUps = \App\Models\FollowUp::whereIn('lead_id', $leadIds)
                ->where('status', 'pending')
                ->whereDate('follow_up_date', '<=', now())
                ->count();
            $totalRevenue = Lead::where('user_id', $user->id)->where('status', 'converted')->sum('expected_value');
        }

        return view('dashboard', compact('totalLeads', 'convertedLeads', 'pendingFollowUps', 'totalRevenue'));
    }
}
