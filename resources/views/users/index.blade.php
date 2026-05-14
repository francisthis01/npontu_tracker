@extends('layouts.app')
@section('title', 'Team Members')
@section('content')

<div class="grid grid-3" style="margin-bottom:28px;">
    <div class="stat-card">
        <div class="stat-label">Total Members</div>
        <div class="stat-value">{{ $users->count() }}</div>
        <div class="stat-sub">Registered users</div>
    </div>
    <div class="stat-card">
        <div class="stat-label">Admins</div>
        <div class="stat-value" style="color:var(--accent)">{{ $users->where('role','admin')->count() }}</div>
        <div class="stat-sub">Admin accounts</div>
    </div>
    <div class="stat-card">
        <div class="stat-label">Support Staff</div>
        <div class="stat-value" style="color:var(--success)">{{ $users->where('role','support')->count() }}</div>
        <div class="stat-sub">Support accounts</div>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <div class="card-title">Team Members</div>
    </div>
    <table class="table">
        <thead>
            <tr>
                <th>Member</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Role</th>
                <th>Joined</th>
            </tr>
        </thead>
        <tbody>
            @foreach($users as $user)
            <tr>
                <td>
                    <div style="display:flex; align-items:center; gap:12px;">
                        <div style="width:36px; height:36px; border-radius:50%; background:var(--accent);
                            display:flex; align-items:center; justify-content:center;
                            font-weight:700; font-size:0.8rem; flex-shrink:0;">
                            {{ strtoupper(substr($user->name, 0, 2)) }}
                        </div>
                        <div>
                            <div style="font-weight:600; font-size:0.88rem;">{{ $user->name }}</div>
                            @if($user->id === auth()->id())
                                <div style="font-size:0.7rem; color:var(--accent);">● You</div>
                            @endif
                        </div>
                    </div>
                </td>
                <td style="font-size:0.85rem; color:var(--muted);">{{ $user->email }}</td>
                <td style="font-size:0.85rem; color:var(--muted);">{{ $user->phone ?? '—' }}</td>
                <td>
                    <span class="badge" style="{{ $user->role === 'admin'
                        ? 'background:rgba(108,99,255,0.15);color:var(--accent)'
                        : 'background:rgba(67,217,143,0.15);color:var(--success)' }}">
                        {{ ucfirst($user->role) }}
                    </span>
                </td>
                <td style="font-size:0.8rem; color:var(--muted);">{{ $user->created_at->format('d M Y') }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection