@extends('layouts.app')
@section('title', 'Edit Activity')
@section('content')
<div style="max-width:600px;">
    <div class="card">
        <div class="card-header">
            <div class="card-title">Edit Activity</div>
            <a href="{{ route('activities.index') }}" class="btn btn-ghost btn-sm">← Back</a>
        </div>
        <form method="POST" action="{{ route('activities.update', $activity) }}">
            @csrf @method('PUT')

            <div class="form-group">
                <label class="form-label">Activity Title</label>
                <input type="text" name="title" class="form-control"
                    value="{{ old('title', $activity->title) }}" required>
            </div>

            <div class="form-group">
                <label class="form-label">Category</label>
                <select name="category" class="form-control" required>
                    <option value="">-- Select Category --</option>
                    @foreach($categories as $value => $label)
                        <option value="{{ $value }}"
                            {{ old('category', $activity->category) == $value ? 'selected' : '' }}>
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
                        <option value="{{ $member->id }}"
                            {{ old('assigned_to', $activity->assigned_to) == $member->id ? 'selected' : '' }}>
                            {{ $member->name }} — {{ $member->email }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
    <label class="form-label">Due Date & Time</label>
    <input type="datetime-local" name="due_date" class="form-control"
        value="{{ old('due_date', $activity->due_date ? \Carbon\Carbon::parse($activity->due_date)->format('Y-m-d\TH:i') : '') }}"
        min="{{ now()->format('Y-m-d\TH:i') }}">
    <span style="font-size:0.75rem; color:var(--muted); margin-top:4px; display:block;">
        Leave blank if no deadline
    </span>
</div>

            <div class="form-group">
                <label class="form-label">Description</label>
                <textarea name="description" class="form-control">{{ old('description', $activity->description) }}</textarea>
            </div>

            <div class="form-group">
                <label class="form-label">Status</label>
                <select name="is_active" class="form-control">
                    <option value="1" {{ $activity->is_active ? 'selected' : '' }}>Active</option>
                    <option value="0" {{ !$activity->is_active ? 'selected' : '' }}>Inactive</option>
                </select>
            </div>

            <button type="submit" class="btn btn-primary">Save Changes</button>
        </form>
    </div>
</div>
@endsection