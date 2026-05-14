@extends('layouts.app')
@section('title', 'Dashboard')

@section('content')

{{-- Stats Row --}}
@php
    $total = $activities->count();
    $done = $activities->filter(fn($a) => $a->logs->where('status','done')->count() > 0)->count();
    $pending = $total - $done;
@endphp

<div class="grid grid-4" style="margin-bottom:28px;">
    <div class="stat-card">
        <div class="stat-label">Total Activities</div>
        <div class="stat-value">{{ $total }}</div>
        <div class="stat-sub">Active today</div>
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
    <div class="stat-card">
        <div class="stat-label">Today</div>
        <div class="stat-value" style="font-size:1.2rem; padding-top:6px;">{{ now()->format('d M') }}</div>
        <div class="stat-sub">{{ now()->format('Y') }}</div>
    </div>
</div>

{{-- Activities List --}}
<div class="card">
    <div class="card-header">
        <div class="card-title">Today's Activities</div>
        @if(auth()->user()->role === 'admin')
        <a href="{{ route('activities.create') }}" class="btn btn-primary btn-sm">+ New Activity</a>
        @endif
    </div>

    @if($activities->isEmpty())
        <p style="color:var(--muted); text-align:center; padding:40px 0;">
            No activities yet. <a href="{{ route('activities.create') }}" style="color:var(--accent)">Create one</a>.
        </p>
    @else
        <table class="table">
            <thead>
                <tr>
                    <th>Activity</th>
                    <th>Category</th>
                    <th>Assigned To</th>
                    <th>Status</th>
                    <th>Last Remark</th>
                    <th>Updated By</th>
                    <th>Time</th>
                    <th>Action</th>
                    <th>Due Date</th>
                </tr>
            </thead>
            <tbody>
                @foreach($activities as $activity)
                @php $log = $activity->logs->first(); @endphp
                <tr>
                    <td>
                        <div style="font-weight:600;">{{ $activity->title }}</div>
                        <div style="font-size:0.75rem; color:var(--muted);">{{ Str::limit($activity->description, 50) }}</div>
                    </td>
                    <td><span style="color:var(--muted); font-size:0.8rem;">{{ $activity->category }}</span></td>
                    <td style="font-size:0.82rem;">
    @if($activity->assignee)
        <div style="display:flex; align-items:center; gap:8px;">
            <div style="width:26px; height:26px; border-radius:50%; background:var(--accent);
                display:flex; align-items:center; justify-content:center;
                font-size:0.65rem; font-weight:700; flex-shrink:0;">
                {{ strtoupper(substr($activity->assignee->name, 0, 2)) }}
            </div>
            <span>{{ $activity->assignee->name }}</span>
        </div>
    @else
        <span style="color:var(--muted)">Unassigned</span>
    @endif
</td>
                   
                    <td>
                        @if($log)
                            <span class="badge badge-{{ $log->status }}">{{ $log->status }}</span>
                        @else
                            <span class="badge badge-pending">pending</span>
                        @endif
                    </td>
                    <td style="color:var(--muted); font-size:0.82rem;">{{ $log?->remark ? Str::limit($log->remark, 40) : '—' }}</td>
                    <td style="font-size:0.82rem;">{{ $log?->user?->name ?? '—' }}</td>
                    <td style="font-size:0.78rem; color:var(--muted);">{{ $log ? $log->updated_at->format('H:i') : '—' }}</td>
                    <td>
                        <button onclick="openModal({{ $activity->id }}, '{{ addslashes($activity->title) }}')"
                            class="btn btn-ghost btn-sm">Update</button>
                    </td>
                     <td style="font-size:0.78rem; color:var(--muted);">
    @if($activity->due_date)
        @php $due = \Carbon\Carbon::parse($activity->due_date); @endphp
        <span style="color: {{ $due->isPast() ? 'var(--accent2)' : 'var(--muted)' }}">
            {{ $due->format('d M Y, H:i') }}
        </span>
        @if($due->isPast())
            <span class="badge" style="background:rgba(255,101,132,0.15);color:var(--accent2); margin-left:4px;">Overdue</span>
        @elseif($due->isToday())
            <span class="badge" style="background:rgba(255,179,71,0.15);color:var(--warning); margin-left:4px;">Due Today</span>
        @endif
    @else
        <span>—</span>
    @endif
</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    @endif
</div>

{{-- Update Modal --}}
<div id="modal-overlay" onclick="closeModal()" style="display:none; position:fixed; inset:0; background:rgba(0,0,0,0.7); z-index:200; align-items:center; justify-content:center;">
    <div onclick="event.stopPropagation()" style="background:var(--surface); border:1px solid var(--border); border-radius:16px; padding:32px; width:100%; max-width:480px; margin:20px;">
        <h3 style="font-family:var(--font-display); margin-bottom:20px;">Update Activity</h3>
        <p id="modal-title" style="color:var(--muted); font-size:0.85rem; margin-bottom:24px;"></p>
        <form method="POST" action="{{ route('activity-logs.store') }}">
            @csrf
            <input type="hidden" name="activity_id" id="modal-activity-id">
            <div class="form-group">
                <label class="form-label">Status</label>
                <select name="status" class="form-control" required>
                    <option value="pending">Pending</option>
                    <option value="done">Done</option>
                </select>
            </div>
            <div class="form-group">
                <label class="form-label">Remark</label>
                <textarea name="remark" class="form-control" placeholder="Add a note..."></textarea>
            </div>
            <div style="display:flex; gap:12px; justify-content:flex-end;">
                <button type="button" onclick="closeModal()" class="btn btn-ghost">Cancel</button>
                <button type="submit" class="btn btn-primary">Save Update</button>
            </div>
        </form>
    </div>
</div>

<script>
function openModal(id, title) {
    document.getElementById('modal-activity-id').value = id;
    document.getElementById('modal-title').textContent = title;
    const overlay = document.getElementById('modal-overlay');
    overlay.style.display = 'flex';
}
function closeModal() {
    document.getElementById('modal-overlay').style.display = 'none';
}
</script>
@endsection