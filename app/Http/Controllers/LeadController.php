<?php

namespace App\Http\Controllers;

use App\Models\Lead;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class LeadController extends Controller
{
    use AuthorizesRequests;

    public function index(Request $request)
    {
        $user = Auth::user();
        $query = Lead::with(['user', 'followUps']);

        if (optional($user)->role === 'sales') {
            $query->where('user_id', $user->id);
        } else {
            if ($request->filled('user_id')) {
                $query->where('user_id', $request->user_id);
            }
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', '%' . $search . '%')
                  ->orWhere('company', 'like', '%' . $search . '%')
                  ->orWhere('email', 'like', '%' . $search . '%');
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('source')) {
            $query->where('source', $request->source);
        }

        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        $leads = $query->latest()->paginate(10)->withQueryString();

        $salesUsers = optional($user)->role === 'admin' ? User::where('role', 'sales')->get() : collect();

        return view('leads.index', compact('leads', 'salesUsers'));
    }

    public function create()
    {
        $this->authorize('create', Lead::class);

        $user = Auth::user();
        $salesUsers = optional($user)->role === 'admin' ? User::where('role', 'sales')->get() : collect();

        return view('leads.create', compact('salesUsers'));
    }
    public function store(Request $request)
    {
        $this->authorize('create', Lead::class);
        $user = Auth::user();
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'required|string|max:20',
            'company' => 'nullable|string|max:255',
            'source' => 'required|string',
            'status' => 'required|in:new,contacted,qualified,converted,lost',
            'expected_value' => 'nullable|numeric|min:0',
            'user_id' => 'nullable|exists:users,id',
        ]);

        if (optional($user)->role !== 'admin') {
            $validated['user_id'] = $user->id;
        }

        Lead::create($validated);

        return redirect()->route('leads.index')->with('success', 'Lead created successfully.');
    }

    public function show(Lead $lead)
    {
        $this->authorize('view', $lead);

        $lead->load(['followUps' => function ($q) {
            $q->orderBy('follow_up_date', 'desc');
        }, 'user']);

        return view('leads.show', compact('lead'));
    }

    public function edit(Lead $lead)
    {
        $this->authorize('update', $lead);

        $user = Auth::user();
        $salesUsers = optional($user)->role === 'admin' ? User::where('role', 'sales')->get() : collect();

        return view('leads.edit', compact('lead', 'salesUsers'));
    }

    public function update(Request $request, Lead $lead)
    {
        $this->authorize('update', $lead);

        $user = Auth::user();

        if (optional($user)->role === 'admin') {
            $validated = $request->validate([
                'name' => 'required|string|max:255',
                'email' => 'required|email|max:255',
                'phone' => 'required|string|max:20',
                'company' => 'nullable|string|max:255',
                'source' => 'required|string',
                'status' => 'required|in:new,contacted,qualified,converted,lost',
                'expected_value' => 'nullable|numeric|min:0',
                'user_id' => 'nullable|exists:users,id',
            ]);
        } else {
            $validated = $request->validate([
                'name' => 'required|string|max:255',
                'email' => 'required|email|max:255',
                'phone' => 'required|string|max:20',
                'company' => 'nullable|string|max:255',
                'status' => 'required|in:new,contacted,qualified,converted,lost',
                'expected_value' => 'nullable|numeric|min:0',
            ]);
        }

        $lead->update($validated);

        return redirect()->route('leads.index')->with('success', 'Lead updated successfully.');
    }

    public function destroy(Lead $lead)
    {
        $this->authorize('delete', $lead);

        $lead->delete();

        return redirect()->route('leads.index')->with('success', 'Lead deleted successfully.');
    }
}