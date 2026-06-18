<?php

namespace App\Http\Controllers;

use App\Models\Notice;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class NoticeController extends Controller
{
    /**
     * Display a listing of notices.
     */
    public function index()
    {
        $notices = Notice::with('creator')
            ->orderBy('start_date', 'desc')
            ->orderBy('priority', 'desc')
            ->paginate(15);

        return view('dashboard.notices.index', compact('notices'));
    }

    /**
     * Show the form for creating a new notice.
     */
    public function create()
    {
        return view('dashboard.notices.create');
    }

    /**
     * Store a newly created notice.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'priority' => 'required|in:low,medium,high,urgent',
            'start_date' => 'required|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'target_audience' => 'required|array',
            'target_audience.*' => 'in:all,employees,managers,admin',
            'is_active' => 'boolean',
        ]);

        $validated['created_by'] = Auth::id();
        $validated['is_active'] = $request->has('is_active');
        
        // If 'all' is selected, store only 'all'
        if (in_array('all', $validated['target_audience'])) {
            $validated['target_audience'] = ['all'];
        }
        
        // Ensure at least one audience is selected
        if (empty($validated['target_audience'])) {
            $validated['target_audience'] = ['all'];
        }

        Notice::create($validated);

        return redirect()->route('notices.index')
            ->with('success', 'Notice created successfully');
    }

    /**
     * Display the specified notice.
     */
    public function show(Notice $notice)
    {
        $notice->load('creator');
        return view('dashboard.notices.show', compact('notice'));
    }

    /**
     * Show the form for editing the specified notice.
     */
    public function edit(Notice $notice)
    {
        return view('dashboard.notices.edit', compact('notice'));
    }

    /**
     * Update the specified notice.
     */
    public function update(Request $request, Notice $notice)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'priority' => 'required|in:low,medium,high,urgent',
            'start_date' => 'required|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'target_audience' => 'required|array',
            'target_audience.*' => 'in:all,employees,managers,admin',
            'is_active' => 'boolean',
        ]);

        $validated['is_active'] = $request->has('is_active');
        
        // If 'all' is selected, store only 'all'
        if (in_array('all', $validated['target_audience'])) {
            $validated['target_audience'] = ['all'];
        }
        
        // Ensure at least one audience is selected
        if (empty($validated['target_audience'])) {
            $validated['target_audience'] = ['all'];
        }

        $notice->update($validated);

        return redirect()->route('notices.index')
            ->with('success', 'Notice updated successfully');
    }

    /**
     * Remove the specified notice.
     */
    public function destroy(Notice $notice)
    {
        $notice->delete();

        return redirect()->route('notices.index')
            ->with('success', 'Notice deleted successfully');
    }
}

