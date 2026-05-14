<?php

namespace App\Http\Controllers;

use App\Models\Activity;
use App\Models\ActivityLog;
use App\Models\User;
use Illuminate\Http\Request;
use Carbon\Carbon;

class ActivityController extends Controller
{
    public function dashboard()
{
    $today = Carbon::today()->toDateString();

    if (auth()->user()->role === 'support') {
        $activities = Activity::where('is_active', true)
            ->where('assigned_to', auth()->id())
            ->with(['logs' => function ($q) use ($today) {
                $q->where('log_date', $today)->with('user');
            }, 'assignee'])
            ->get();
    } else {
        $activities = Activity::where('is_active', true)
            ->with(['logs' => function ($q) use ($today) {
                $q->where('log_date', $today)->with('user');
            }, 'assignee'])
            ->get();
    }

    return view('dashboard', compact('activities', 'today'));
}

    public function index()
    {
        $activities = Activity::with('assignee')->latest()->paginate(15);
        return view('activities.index', compact('activities'));
    }

    public function create()
    {
        if (auth()->user()->role !== 'admin') {
            abort(403, 'Only admins can create activities.');
        }
        $staff = User::where('role', 'support')->get();
        $categories = $this->categories();
        return view('activities.create', compact('staff', 'categories'));
    }

    public function store(Request $request)
    {
        if (auth()->user()->role !== 'admin') {
            abort(403, 'Only admins can create activities.');
        }

        $request->validate([
            'title'       => 'required|string|max:255',
            'description' => 'nullable|string',
            'category'    => 'required|string',
            'assigned_to' => 'nullable|exists:users,id',
            'due_date' => 'nullable|date|after_or_equal:today',
        ]);

        Activity::create($request->only('title', 'description', 'category', 'assigned_to', 'due_date'));

        return redirect()->route('activities.index')
            ->with('success', 'Activity created and assigned successfully.');
    }

    public function edit(Activity $activity)
    {
        if (auth()->user()->role !== 'admin') {
            abort(403, 'Only admins can edit activities.');
        }
        $staff = User::where('role', 'support')->get();
        $categories = $this->categories();
        return view('activities.edit', compact('activity', 'staff', 'categories'));
    }

    public function update(Request $request, Activity $activity)
    {
        if (auth()->user()->role !== 'admin') {
            abort(403, 'Only admins can edit activities.');
        }

        $request->validate([
            'title'       => 'required|string|max:255',
            'description' => 'nullable|string',
            'category'    => 'required|string',
            'assigned_to' => 'nullable|exists:users,id',
            'due_date' => 'nullable|date|after_or_equal:today',
        ]);

        $activity->update($request->only('title', 'description', 'category', 'assigned_to', 'is_active', 'due_date'));

        return redirect()->route('activities.index')
            ->with('success', 'Activity updated.');
    }

    public function destroy(Activity $activity)
    {
        if (auth()->user()->role !== 'admin') {
            abort(403, 'Only admins can delete activities.');
        }
        $activity->delete();
        return redirect()->route('activities.index')
            ->with('success', 'Activity deleted.');
    }

    public function show(Activity $activity)
    {
        return redirect()->route('activities.index');
    }

    private function categories(): array
    {
        return [
            'SMS'       => 'SMS',
            'Network'   => 'Network',
            'Database'  => 'Database',
            'Logs'      => 'Logs',
            'API'       => 'API',
            'Finance'   => 'Finance',
            'Server'    => 'Server',
            'Support'   => 'Support',
            'Security'  => 'Security',
            'General'   => 'General',
        ];
    }
}