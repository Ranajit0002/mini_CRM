<?php

namespace App\Http\Controllers;

use App\Models\Lead;
use App\Models\User;
use App\Models\FollowUp;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReportController extends Controller
{

    public function index()
    {
        $user = Auth::user();

        if ($user->role === 'sales') {
            $totalLeads = Lead::where('user_id', $user->id)->count();
            $convertedLeadsCount = Lead::where('user_id', $user->id)->where('status', 'converted')->count();
            $lostLeadsCount = Lead::where('user_id', $user->id)->where('status', 'lost')->count();
            $totalExpectedRevenue = Lead::where('user_id', $user->id)->sum('expected_value');
            $totalConvertedRevenue = Lead::where('user_id', $user->id)->where('status', 'converted')->sum('expected_value');

            $salesUserReports = User::where('id', $user->id)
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
        } else {
            $totalLeads = Lead::count();
            $convertedLeadsCount = Lead::where('status', 'converted')->count();
            $lostLeadsCount = Lead::where('status', 'lost')->count();

            $totalExpectedRevenue = Lead::sum('expected_value');
            $totalConvertedRevenue = Lead::where('status', 'converted')->sum('expected_value');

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
        }

        return view('reports.index', compact(
            'totalLeads',
            'convertedLeadsCount',
            'lostLeadsCount',
            'totalExpectedRevenue',
            'totalConvertedRevenue',
            'salesUserReports'
        ));
    }

    public function dashboard()
    {
        $user = Auth::user();

        if ($user->role === 'admin') {
            $totalLeads = Lead::count();
            $convertedLeads = Lead::where('status', 'converted')->count();
            $pendingFollowUps = FollowUp::where('status', 'pending')
                ->whereDate('follow_up_date', '<=', now())
                ->count();
            $totalRevenue = Lead::where('status', 'converted')->sum('expected_value');
        } else {
            $totalLeads = Lead::where('user_id', $user->id)->count();
            $convertedLeads = Lead::where('user_id', $user->id)->where('status', 'converted')->count();
            
            $pendingFollowUps = FollowUp::whereHas('lead', function ($query) use ($user) {
                    $query->where('user_id', $user->id);
                })
                ->where('status', 'pending')
                ->whereDate('follow_up_date', '<=', now())
                ->count();

            $totalRevenue = Lead::where('user_id', $user->id)
                ->where('status', 'converted')
                ->sum('expected_value');
        }

        return view('dashboard', compact('totalLeads', 'convertedLeads', 'pendingFollowUps', 'totalRevenue'));
    }
}