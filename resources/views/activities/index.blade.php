@extends('layouts.app')
@section('title', 'Activities')
@section('content')
<div class="card">
    <div class="card-header">
        <div class="card-title">All Activities</div>
        @if(auth()->user()->role === 'admin')
        <a href="{{ route('activities.create') }}" class="btn btn-primary btn-sm">+ New Activity</a>
        @endif
    </div>
    @if($activities->isEmpty())
        <p style="color:var(--muted); text-align:center; padding:40px 0;">No activities found.</p>
    @else
    <table class="table">
        <thead>
            <tr>
                <th>#</th>
                <th>Title</th>
                <th>Category</th>
                <th>Assigned To</th>
                <th>Description</th>
                <th>Status</th>
                <th>Actions</th>
                <th>Due Date</th>
            </tr>
        </thead>
        <tbody>
            @foreach($activities as $activity)
            <tr>
                <td style="color:var(--muted)">{{ $loop->iteration }}</td>
                <td style="font-weight:600;">{{ $activity->title }}</td>
                <td><span style="color:var(--muted); font-size:0.8rem;">{{ $activity->category }}</span></td>
                <td style="font-size:0.82rem;">
    @if($activity->assignee)
        <div style="display:flex; align-items:center; gap:8px;">
            <div style="width:26px; height:26px; border-radius:50%; background:var(--accent);
                display:flex; align-items:center; justify-content:center;
                font-size:0.65rem; font-weight:700; flex-shrink:0;">
                {{ strtoupper(substr($activity->assignee->name, 0, 2)) }}
            </div>
            <div>
                <div style="font-weight:500;">{{ $activity->assignee->name }}</div>
                <div style="font-size:0.72rem; color:var(--muted);">{{ $activity->assignee->email }}</div>
            </div>
        </div>
    @else
        <span style="color:var(--muted)">Unassigned</span>
    @endif
</td>
                <td style="color:var(--muted); font-size:0.82rem;">{{ Str::limit($activity->description, 60) }}</td>
                <td>
                    <span class="badge" style="{{ $activity->is_active ? 'background:rgba(67,217,143,0.15);color:var(--success)' : 'background:rgba(255,101,132,0.15);color:var(--accent2)' }}">
                        {{ $activity->is_active ? 'Active' : 'Inactive' }}
                    </span>
                </td>
                
                <td>
                    <div style="display:flex; gap:8px;">
                        <a href="{{ route('activities.edit', $activity) }}" class="btn btn-ghost btn-sm">Edit</a>
                        <form method="POST" action="{{ route('activities.destroy', $activity) }}" onsubmit="return confirm('Delete this activity?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-danger btn-sm">Delete</button>
                            <td style="font-size:0.78rem;">
    @if($activity->due_date)
        @php $due = \Carbon\Carbon::parse($activity->due_date); @endphp
        <span style="color: {{ $due->isPast() ? 'var(--accent2)' : 'var(--text)' }}">
            {{ $due->format('d M, H:i') }}
        </span>
    @else
        <span style="color:var(--muted)">—</span>
    @endif
</td>
                    
                        </form>
                    </div>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
    <div style="margin-top:20px;">{{ $activities->links() }}</div>
    @endif
</div>
@endsection