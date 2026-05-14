<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Activity;
use App\Models\User;
use Illuminate\Http\Request;
use Carbon\Carbon;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $from = $request->input('from', Carbon::now()->startOfMonth()->toDateString());
        $to   = $request->input('to', Carbon::today()->toDateString());

        $query = ActivityLog::with(['activity', 'user'])
            ->whereBetween('log_date', [$from, $to]);

        // Support staff only see their own logs
        if (auth()->user()->role === 'support') {
            $query->where('user_id', auth()->id());
        }

        // Optional filters
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('user_id') && auth()->user()->role === 'admin') {
            $query->where('user_id', $request->user_id);
        }

        if ($request->filled('category')) {
            $query->whereHas('activity', fn($q) => $q->where('category', $request->category));
        }

        $logs     = $query->orderBy('log_date', 'desc')->get()->groupBy('log_date');
        $staff    = User::where('role', 'support')->get();
        $total    = $query->count();
        $done     = ActivityLog::whereBetween('log_date', [$from, $to])->where('status', 'done')->count();
        $pending  = ActivityLog::whereBetween('log_date', [$from, $to])->where('status', 'pending')->count();

        $categories = [
            'SMS', 'Network', 'Database', 'Logs',
            'API', 'Finance', 'Server', 'Support', 'Security', 'General'
        ];

        return view('reports.index', compact(
            'logs', 'from', 'to', 'staff',
            'total', 'done', 'pending', 'categories'
        ));
    }
}