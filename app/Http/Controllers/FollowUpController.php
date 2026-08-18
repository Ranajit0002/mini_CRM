<?php

namespace App\Http\Controllers;

use App\Models\FollowUp;
use App\Models\Lead;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class FollowUpController extends Controller
{
    /**
     * Store a newly created follow-up for a lead.
     */
    public function store(Request $request, Lead $lead)
    {
        $user = Auth::user();
        if ($user->role !== 'admin' && $lead->user_id !== $user->id) {
            abort(403);
        }

        $validated = $request->validate([
            'follow_up_date' => 'required|date',
            'notes' => 'required|string',
        ]);

        $lead->followUps()->create([
            'follow_up_date' => $validated['follow_up_date'],
            'notes' => $validated['notes'],
            'status' => 'pending',
        ]);

        return redirect()->route('leads.show', $lead->id)->with('success', 'Follow-up added successfully.');
    }

    /**
     * Mark a specific follow-up as completed.
     */
    public function complete(FollowUp $followUp)
    {
        $user = Auth::user();
        $lead = $followUp->lead;

        if ($user->role !== 'admin' && $lead->user_id !== $user->id) {
            abort(403);
        }

        $followUp->update(['status' => 'completed']);

        return redirect()->route('leads.show', $lead->id)->with('success', 'Follow-up marked as completed.');
    }

    /**
     * View upcoming and overdue follow-ups for the authenticated sales user.
     */
    public function upcoming()
    {
        $user = Auth::user();

        if ($user->role === 'admin') {
            $followUps = FollowUp::with('lead.user')
                ->where('status', 'pending')
                ->whereDate('follow_up_date', '<=', now())
                ->orderBy('follow_up_date', 'asc')
                ->paginate(10);
        } else {
            $leadIds = Lead::where('user_id', $user->id)->pluck('id');
            $followUps = FollowUp::with('lead')
                ->whereIn('lead_id', $leadIds)
                ->where('status', 'pending')
                ->whereDate('follow_up_date', '<=', now())
                ->orderBy('follow_up_date', 'asc')
                ->paginate(10);
        }

        return view('follow_ups.upcoming', compact('followUps'));
    }
}
