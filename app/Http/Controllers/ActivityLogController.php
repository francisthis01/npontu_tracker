<?php

namespace App\Http\Controllers;

use App\Models\Activity;
use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Carbon\Carbon;

class ActivityLogController extends Controller
{
    public function index()
    {
        $date = request('date', Carbon::today()->toDateString());

        // If support staff, only show their assigned activities
        if (auth()->user()->role === 'support') {
            $activities = Activity::where('is_active', true)
                ->where('assigned_to', auth()->id())
                ->with(['logs' => function ($q) use ($date) {
                    $q->where('log_date', $date)->with('user');
                }, 'assignee'])
                ->get();
        } else {
            // Admin sees all
            $activities = Activity::where('is_active', true)
                ->with(['logs' => function ($q) use ($date) {
                    $q->where('log_date', $date)->with('user');
                }, 'assignee'])
                ->get();
        }

        return view('activity-logs.index', compact('activities', 'date'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'activity_id' => 'required|exists:activities,id',
            'status'      => 'required|in:done,pending',
            'remark'      => 'nullable|string',
        ]);

        ActivityLog::updateOrCreate(
            [
                'activity_id' => $request->activity_id,
                'user_id'     => auth()->id(),
                'log_date'    => Carbon::today()->toDateString(),
            ],
            [
                'status' => $request->status,
                'remark' => $request->remark,
            ]
        );

        return redirect()->route('activity-logs.index')
            ->with('success', 'Activity status updated successfully.');
    }

    public function create() {}
    public function show($id) {}
    public function edit($id) {}
    public function update(Request $request, $id) {}
    public function destroy($id) {}
}