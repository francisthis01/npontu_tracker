@extends('layouts.app')
@section('title', 'Reports')
@section('content')

{{-- Filter Card --}}
<div class="card" style="margin-bottom:24px;">
    <div class="card-header" style="margin-bottom:16px;">
        <div class="card-title">Generate Report</div>
    </div>
    <form method="GET">
        <div class="grid grid-3" style="margin-bottom:16px;">
            <div class="form-group" style="margin:0;">
                <label class="form-label">From Date</label>
                <input type="date" name="from" value="{{ $from }}"
                    max="{{ \Carbon\Carbon::today()->toDateString() }}"
                    class="form-control">
            </div>
            <div class="form-group" style="margin:0;">
                <label class="form-label">To Date</label>
                <input type="date" name="to" value="{{ $to }}"
                    max="{{ \Carbon\Carbon::today()->toDateString() }}"
                    class="form-control">
            </div>
            <div class="form-group" style="margin:0;">
                <label class="form-label">Status</label>
                <select name="status" class="form-control">
                    <option value="">All Statuses</option>
                    <option value="done"    {{ request('status') === 'done'    ? 'selected' : '' }}>Done</option>
                    <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Pending</option>
                </select>
            </div>
        </div>

        <div class="grid grid-3" style="margin-bottom:20px;">
            <div class="form-group" style="margin:0;">
                <label class="form-label">Category</label>
                <select name="category" class="form-control">
                    <option value="">All Categories</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat }}" {{ request('category') === $cat ? 'selected' : '' }}>
                            {{ $cat }}
                        </option>
                    @endforeach
                </select>
            </div>

            @if(auth()->user()->role === 'admin')
            <div class="form-group" style="margin:0;">
                <label class="form-label">Staff Member</label>
                <select name="user_id" class="form-control">
                    <option value="">All Staff</option>
                    @foreach($staff as $member)
                        <option value="{{ $member->id }}" {{ request('user_id') == $member->id ? 'selected' : '' }}>
                            {{ $member->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            @endif

            <div class="form-group" style="margin:0; display:flex; align-items:flex-end;">
                <button type="submit" class="btn btn-primary" style="width:100%;">
                    ◎ Generate Report
                </button>
            </div>
        </div>
    </form>
</div>

{{-- Summary Stats --}}
<div class="grid grid-3" style="margin-bottom:24px;">
    <div class="stat-card">
        <div class="stat-label">Total Logs</div>
        <div class="stat-value">{{ $total }}</div>
        <div class="stat-sub">{{ \Carbon\Carbon::parse($from)->format('d M') }} — {{ \Carbon\Carbon::parse($to)->format('d M Y') }}</div>
    </div>
    <div class="stat-card">
        <div class="stat-label">Completed</div>
        <div class="stat-value" style="color:var(--success)">{{ $done }}</div>
        <div class="stat-sub">Marked done</div>
    </div>
    <div class="stat-card">
        <div class="stat-label">Pending</div>
        <div class="stat-value" style="color:var(--warning)">{{ $pending }}</div>
        <div class="stat-sub">Still open</div>
    </div>
</div>

{{-- Results --}}
@if($logs->isEmpty())
    <div class="card" style="text-align:center; padding:60px;">
        <div style="font-size:2.5rem; margin-bottom:16px;">📊</div>
        <div style="font-family:var(--font-display); font-size:1.1rem; margin-bottom:8px;">No Records Found</div>
        <p style="color:var(--muted); font-size:0.875rem;">
            No activity logs found for the selected filters. Try adjusting the date range or filters.
        </p>
    </div>
@else
    @foreach($logs as $date => $dateLogs)
    <div class="card" style="margin-bottom:16px;">
        <div class="card-header">
            <div>
                <div class="card-title" style="font-size:0.95rem;">
                    {{ \Carbon\Carbon::parse($date)->format('l, d F Y') }}
                </div>
                <div style="font-size:0.75rem; color:var(--muted); margin-top:4px;">
                    {{ $dateLogs->count() }} log(s) —
                    <span style="color:var(--success)">{{ $dateLogs->where('status','done')->count() }} done</span> /
                    <span style="color:var(--warning)">{{ $dateLogs->where('status','pending')->count() }} pending</span>
                </div>
            </div>
            @if(\Carbon\Carbon::parse($date)->isToday())
                <span class="badge badge-done">Today</span>
            @endif
        </div>

        <table class="table">
            <thead>
                <tr>
                    <th>Activity</th>
                    <th>Category</th>
                    <th>Assigned To</th>
                    <th>Updated By</th>
                    <th>Status</th>
                    <th>Remark</th>
                    <th>Time</th>
                </tr>
            </thead>
            <tbody>
                @foreach($dateLogs as $log)
                <tr>
                    <td style="font-weight:600; font-size:0.875rem;">{{ $log->activity->title }}</td>
                    <td style="font-size:0.8rem; color:var(--muted);">{{ $log->activity->category }}</td>
                    <td style="font-size:0.82rem;">
                        @if($log->activity->assignee)
                            {{ $log->activity->assignee->name }}
                        @else
                            <span style="color:var(--muted)">—</span>
                        @endif
                    </td>
                    <td>
                        <div style="font-size:0.85rem; font-weight:500;">{{ $log->user->name }}</div>
                        <div style="font-size:0.72rem; color:var(--muted);">{{ $log->user->email }}</div>
                    </td>
                    <td><span class="badge badge-{{ $log->status }}">{{ $log->status }}</span></td>
                    <td style="font-size:0.82rem; color:var(--muted);">{{ $log->remark ?? '—' }}</td>
                    <td style="font-size:0.78rem; color:var(--muted);">{{ $log->updated_at->format('H:i:s') }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @endforeach
@endif

@endsection