<?php

namespace App\Http\Controllers;

use App\Models\FollowUp;
use App\Models\Lead;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class FollowUpController extends Controller
{
    use AuthorizesRequests;

    public function store(Request $request, Lead $lead)
    {
        $this->authorize('update', $lead);

        $validated = $request->validate([
            'follow_up_date' => 'required|date|after_or_equal:today',
            'notes' => 'required|string|max:1000',
        ]);

        $lead->followUps()->create([
            'user_id' => Auth::id(),
            'follow_up_date' => $validated['follow_up_date'],
            'notes' => $validated['notes'],
            'status' => 'pending',
        ]);

        return redirect()
            ->route('leads.show', $lead->id)
            ->with('success', 'Follow-up scheduled successfully.');
    }

    public function complete(FollowUp $followUp)
    {
        $this->authorize('update', $followUp);

        if ($followUp->status === 'completed') {
            return redirect()
                ->back()
                ->with('info', 'This follow-up has already been completed.');
        }

        $followUp->update([
            'status' => 'completed',
        ]);

        return redirect()->back()->with('success', 'Follow-up marked as completed.');
    }

    public function upcoming()
    {
        $user = Auth::user();
        $query = FollowUp::with(['lead', 'user'])->where('status', 'pending');
        if (optional($user)->role !== 'admin') {
            $query->where('user_id', optional($user)->id);
        }
        $followUps = $query->orderBy('follow_up_date', 'asc')->paginate(10);
        return view('follow-ups.upcoming', compact('followUps'));
    }
}
