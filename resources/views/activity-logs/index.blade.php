@extends('layouts.app')
@section('title', 'Daily Logs')
@section('content')

{{-- Date Filter --}}
<div class="card" style="padding:16px 24px; margin-bottom:24px;">
    <form method="GET" style="display:flex; align-items:center; gap:16px; flex-wrap:wrap;">
        <label class="form-label" style="margin:0;">Select Date:</label>
        <input type="date" name="date" value="{{ $date }}"
            max="{{ \Carbon\Carbon::today()->toDateString() }}"
            class="form-control" style="width:auto;">
        <button type="submit" class="btn btn-primary btn-sm">View Logs</button>
        <a href="{{ route('activity-logs.index') }}" class="btn btn-ghost btn-sm">Today</a>
        <span style="color:var(--muted); font-size:0.82rem; margin-left:auto;">
            Showing logs for: <strong style="color:var(--text)">
                {{ \Carbon\Carbon::parse($date)->format('l, d F Y') }}
            </strong>
        </span>
    </form>
</div>

@if($activities->isEmpty())
    {{-- No activities exist at all --}}
    <div class="card" style="text-align:center; padding:60px;">
        <div style="font-size:2rem; margin-bottom:12px;">◎</div>
        <p style="color:var(--muted);">
            @if(auth()->user()->role === 'support')
                No activities have been assigned to you yet.
            @else
                No activities found. <a href="{{ route('activities.create') }}" style="color:var(--accent)">Create one</a>.
            @endif
        </p>
    </div>

@else
    @php
        $hasAnyLog = $activities->filter(fn($a) => $a->logs->count() > 0)->count();
        $isToday   = $date === \Carbon\Carbon::today()->toDateString();
        $total     = $activities->count();
        $done      = $activities->filter(fn($a) => $a->logs->where('status','done')->count() > 0)->count();
        $pending   = $total - $done;
    @endphp

    {{-- If past date and no logs recorded --}}
    @if(!$isToday && $hasAnyLog === 0)
        <div class="card" style="text-align:center; padding:60px;">
            <div style="font-size:2.5rem; margin-bottom:16px;">📭</div>
            <div style="font-family:var(--font-display); font-size:1.1rem; margin-bottom:8px;">No Activity Recorded</div>
            <p style="color:var(--muted); font-size:0.875rem;">
                No updates were made on <strong style="color:var(--text)">
                    {{ \Carbon\Carbon::parse($date)->format('l, d F Y') }}
                </strong>.
            </p>
        </div>

    @else
        {{-- Summary Stats --}}
        <div class="grid grid-3" style="margin-bottom:24px;">
            <div class="stat-card">
                <div class="stat-label">Total Activities</div>
                <div class="stat-value">{{ $total }}</div>
                <div class="stat-sub">For this date</div>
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

        {{-- Activity Cards --}}
        @foreach($activities as $activity)
        @php $log = $activity->logs->first(); @endphp
        <div class="card" style="margin-bottom:16px;">
            <div class="card-header">
                <div>
                    <div class="card-title" style="font-size:0.95rem;">{{ $activity->title }}</div>
                    <div style="display:flex; gap:12px; margin-top:6px; flex-wrap:wrap;">
                        <span style="font-size:0.75rem; color:var(--muted);">
                            ◈ {{ $activity->category }}
                        </span>
                        @if($activity->assignee)
                        <span style="font-size:0.75rem; color:var(--muted);">
                            ◍ Assigned to: <strong style="color:var(--text)">{{ $activity->assignee->name }}</strong>
                        </span>
                        @endif
                        @if($activity->due_date)
                        @php $due = \Carbon\Carbon::parse($activity->due_date); @endphp
                        <span style="font-size:0.75rem; color: {{ $due->isPast() ? 'var(--accent2)' : 'var(--muted)' }}">
                            ⏱ Due: {{ $due->format('d M Y, H:i') }}
                            @if($due->isPast()) <strong>(Overdue)</strong> @endif
                        </span>
                        @endif
                    </div>
                </div>

                <div style="display:flex; align-items:center; gap:10px;">
                    <span class="badge {{ $log && $log->status === 'done' ? 'badge-done' : 'badge-pending' }}">
                        {{ $log ? $log->status : 'pending' }}
                    </span>
                    @if($isToday)
                        <button onclick="openModal(
                                {{ $activity->id }},
                                '{{ addslashes($activity->title) }}',
                                '{{ $log?->status ?? 'pending' }}',
                                '{{ addslashes($log?->remark ?? '') }}'
                            )"
                            class="btn btn-ghost btn-sm">
                            {{ $log ? 'Edit Update' : 'Update' }}
                        </button>
                    @endif
                </div>
            </div>

            @if($log)
            <div style="background:var(--surface2); border-radius:8px; padding:14px 16px; margin-top:4px;">
                <div style="display:flex; gap:24px; flex-wrap:wrap;">
                    <div>
                        <div style="font-size:0.7rem; color:var(--muted); text-transform:uppercase; letter-spacing:1px;">Updated By</div>
                        <div style="font-size:0.85rem; margin-top:4px; font-weight:600;">{{ $log->user->name }}</div>
                        <div style="font-size:0.72rem; color:var(--muted);">{{ $log->user->email }}</div>
                    </div>
                    <div>
                        <div style="font-size:0.7rem; color:var(--muted); text-transform:uppercase; letter-spacing:1px;">Time</div>
                        <div style="font-size:0.85rem; margin-top:4px;">{{ $log->updated_at->format('H:i:s') }}</div>
                    </div>
                    <div style="flex:1; min-width:200px;">
                        <div style="font-size:0.7rem; color:var(--muted); text-transform:uppercase; letter-spacing:1px;">Remark</div>
                        <div style="font-size:0.85rem; margin-top:4px;">{{ $log->remark ?? '—' }}</div>
                    </div>
                </div>
            </div>
            @else
            <div style="color:var(--muted); font-size:0.82rem; margin-top:8px; padding:10px 0;">
                No update recorded for this date.
            </div>
            @endif
        </div>
        @endforeach

    @endif
@endif

{{-- Update Modal --}}
<div id="modal-overlay" onclick="closeModal()"
    style="display:none; position:fixed; inset:0; background:rgba(0,0,0,0.75);
    z-index:200; align-items:center; justify-content:center;">
    <div onclick="event.stopPropagation()"
        style="background:var(--surface); border:1px solid var(--border);
        border-radius:16px; padding:32px; width:100%; max-width:480px; margin:20px;">
        <h3 style="font-family:var(--font-display); margin-bottom:6px;">Update Activity</h3>
        <p id="modal-title" style="color:var(--muted); font-size:0.85rem; margin-bottom:24px;"></p>

        <form method="POST" action="{{ route('activity-logs.store') }}">
            @csrf
            <input type="hidden" name="activity_id" id="modal-activity-id">

            <div class="form-group">
                <label class="form-label">Status</label>
                <select name="status" id="modal-status" class="form-control" required>
                    <option value="pending">Pending</option>
                    <option value="done">Done</option>
                </select>
            </div>

            <div class="form-group">
                <label class="form-label">Remark</label>
                <textarea name="remark" id="modal-remark" class="form-control"
                    placeholder="Add a note about this activity..."></textarea>
            </div>

            <div style="display:flex; gap:12px; justify-content:flex-end; margin-top:8px;">
                <button type="button" onclick="closeModal()" class="btn btn-ghost">Cancel</button>
                <button type="submit" class="btn btn-primary">Save Update</button>
            </div>
        </form>
    </div>
</div>

<script>
function openModal(id, title, status, remark) {
    document.getElementById('modal-activity-id').value = id;
    document.getElementById('modal-title').textContent = title;
    document.getElementById('modal-status').value = status;
    document.getElementById('modal-remark').value = remark;
    document.getElementById('modal-overlay').style.display = 'flex';
}
function closeModal() {
    document.getElementById('modal-overlay').style.display = 'none';
}
</script>
@endsection