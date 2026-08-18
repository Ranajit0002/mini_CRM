<?php

namespace App\Http\Controllers;

use App\Models\Lead;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LeadController extends Controller
{
    /**
     * Display a listing of the leads with search, filters, and pagination.
     */
    public function index(Request $request)
    {
        $user = Auth::user();
        $query = Lead::with(['user', 'followUps']);

        if ($user->role === 'sales') {
            $query->where('user_id', $user->id);
        } else {
            if ($request->filled('user_id')) {
                $query->where('user_id', $request->user_id);
            }
        }

        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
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

        $leads = $query->paginate(10)->withQueryString();
        $salesUsers = User::where('role', 'sales')->get();
        return view('leads.index', compact('leads', 'salesUsers'));
    }

    /**
     * Show the form for creating a new lead (Admin only).
     */
    public function create()
    {
        $salesUsers = User::where('role', 'sales')->get();
        return view('leads.create', compact('salesUsers'));
    }

    /**
     * Store a newly created lead in storage (Admin only).
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'required|string|max:20',
            'company' => 'nullable|string|max:255',
            'source' => 'required|string',
            'status' => 'required|in:new,contacted,qualified,converted,lost',
            'expected_value' => 'nullable|numeric',
            'user_id' => 'nullable|exists:users,id',
        ]);

        Lead::create($validated);

        return redirect()->route('leads.index')->with('success', 'Lead created successfully.');
    }

    /**
     * Display the specified lead.
     */
    public function show(Lead $lead)
    {
        $user = Auth::user();
        if ($user->role !== 'admin' && $lead->user_id !== $user->id) {
            abort(403);
        }

        $lead->load('followUps', 'user');
        return view('leads.show', compact('lead'));
    }

    /**
     * Show the form for editing the specified lead.
     */
    public function edit(Lead $lead)
    {
        $user = Auth::user();
        if ($user->role !== 'admin' && $lead->user_id !== $user->id) {
            abort(403);
        }

        $salesUsers = User::where('role', 'sales')->get();
        return view('leads.edit', compact('lead', 'salesUsers'));
    }

    /**
     * Update the specified lead in storage.
     */
    public function update(Request $request, Lead $lead)
    {
        $user = Auth::user();
        if ($user->role === 'admin') {
            $validated = $request->validate([
                'name' => 'required|string|max:255',
                'email' => 'required|email|max:255',
                'phone' => 'required|string|max:20',
                'company' => 'nullable|string|max:255',
                'source' => 'required|string',
                'status' => 'required|in:new,contacted,qualified,converted,lost',
                'expected_value' => 'nullable|numeric',
                'user_id' => 'nullable|exists:users,id',
            ]);
        } else {
            if ($lead->user_id !== $user->id) {
                abort(403);
            }
            $validated = $request->validate([
                'status' => 'required|in:new,contacted,qualified,converted,lost',
            ]);
        }

        $lead->update($validated);
        return redirect()->route('leads.index')->with('success', 'Lead updated successfully.');
    }

    /**
     * Remove the specified lead from storage (Admin only).
     */
    public function destroy(Lead $lead)
    {
        $user = Auth::user();
        if ($user->role !== 'admin') {
            abort(403);
        }

        $lead->delete();
        return redirect()->route('leads.index')->with('success', 'Lead deleted successfully.');
    }
}
