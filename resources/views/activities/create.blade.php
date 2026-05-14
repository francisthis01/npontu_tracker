@extends('layouts.app')
@section('title', 'New Activity')
@section('content')
<div style="max-width:600px;">
    <div class="card">
        <div class="card-header">
            <div class="card-title">Create Activity</div>
            <a href="{{ route('activities.index') }}" class="btn btn-ghost btn-sm">← Back</a>
        </div>
        <form method="POST" action="{{ route('activities.store') }}">
            @csrf
            <div class="form-group">
                <label class="form-label">Activity Title</label>
                <input type="text" name="title" class="form-control"
                    placeholder="e.g. Daily SMS count vs log count"
                    value="{{ old('title') }}" required>
            </div>

            <div class="form-group">
                <label class="form-label">Category</label>
                <select name="category" class="form-control" required>
                    <option value="">-- Select Category --</option>
                    @foreach($categories as $value => $label)
                        <option value="{{ $value }}" {{ old('category') == $value ? 'selected' : '' }}>
                            {{ $label }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label class="form-label">Assign To</label>
                <select name="assigned_to" class="form-control">
                    <option value="">-- Unassigned --</option>
                    @foreach($staff as $member)
                        <option value="{{ $member->id }}" {{ old('assigned_to') == $member->id ? 'selected' : '' }}>
                            {{ $member->name }} — {{ $member->email }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
    <label class="form-label">Due Date & Time</label>
    <input type="datetime-local" name="due_date" class="form-control"
        value="{{ old('due_date') }}"
        min="{{ now()->format('Y-m-d\TH:i') }}">
    <span style="font-size:0.75rem; color:var(--muted); margin-top:4px; display:block;">
        Leave blank if no deadline
    </span>
</div>

            <div class="form-group">
                <label class="form-label">Description</label>
                <textarea name="description" class="form-control"
                    placeholder="Describe what this activity involves...">{{ old('description') }}</textarea>
            </div>

            <button type="submit" class="btn btn-primary">Create Activity</button>
        </form>
    </div>
</div>
@endsection