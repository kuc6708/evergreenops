@extends('layouts.app')
@section('content')
<div class="max-w-xl">
    <h1 class="text-2xl font-bold mb-6">Add Task</h1>
    <div class="card">
        <form method="POST" action="{{ route('tasks.store') }}" class="space-y-4">
            @csrf
            <div><label class="label">Title *</label><input type="text" name="title" value="{{ old('title') }}" class="input" required></div>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="label">Type *</label>
                    <select name="type" class="input" required>
                        @foreach(['planting','shearing','mowing','spraying','tagging','harvest','repair','staffing','other'] as $t)
                        <option value="{{ $t }}" {{ old('type') === $t ? 'selected' : '' }}>{{ ucfirst($t) }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="label">Priority *</label>
                    <select name="priority" class="input" required>
                        @foreach(['normal','low','high','urgent'] as $p)
                        <option value="{{ $p }}" {{ old('priority','normal') === $p ? 'selected' : '' }}>{{ ucfirst($p) }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="label">Field</label>
                    <select name="field_id" class="input">
                        <option value="">None</option>
                        @foreach($fields as $f)<option value="{{ $f->id }}" {{ old('field_id') == $f->id ? 'selected' : '' }}>{{ $f->name }}</option>@endforeach
                    </select>
                </div>
                <div>
                    <label class="label">Assigned To</label>
                    <select name="assigned_to" class="input">
                        <option value="">Unassigned</option>
                        @foreach($users as $u)<option value="{{ $u->id }}" {{ old('assigned_to') == $u->id ? 'selected' : '' }}>{{ $u->name }}</option>@endforeach
                    </select>
                </div>
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div><label class="label">Due Date</label><input type="date" name="due_date" value="{{ old('due_date') }}" class="input"></div>
                <div>
                    <label class="label">Status *</label>
                    <select name="status" class="input" required>
                        @foreach(['open','in_progress','done','cancelled'] as $s)
                        <option value="{{ $s }}" {{ old('status','open') === $s ? 'selected' : '' }}>{{ str_replace('_',' ',ucfirst($s)) }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div><label class="label">Description</label><textarea name="description" rows="3" class="input">{{ old('description') }}</textarea></div>
            <div class="flex gap-3 pt-2">
                <button type="submit" class="btn-primary">Create Task</button>
                <a href="{{ route('tasks.index') }}" class="btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection
