@extends('layouts.app')
@section('content')
<div class="max-w-xl">
    <h1 class="text-2xl font-bold mb-6">Edit Task</h1>
    <div class="card">
        <form method="POST" action="{{ route('tasks.update', $task) }}" class="space-y-4">
            @csrf @method('PUT')
            <div><label class="label">Title *</label><input type="text" name="title" value="{{ old('title', $task->title) }}" class="input" required></div>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="label">Type *</label>
                    <select name="type" class="input" required>
                        @foreach(['planting','shearing','mowing','spraying','tagging','harvest','repair','staffing','other'] as $t)
                        <option value="{{ $t }}" {{ old('type', $task->type) === $t ? 'selected' : '' }}>{{ ucfirst($t) }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="label">Priority</label>
                    <select name="priority" class="input">
                        @foreach(['normal','low','high','urgent'] as $p)
                        <option value="{{ $p }}" {{ old('priority', $task->priority) === $p ? 'selected' : '' }}>{{ ucfirst($p) }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="label">Status</label>
                    <select name="status" class="input">
                        @foreach(['open','in_progress','done','cancelled'] as $s)
                        <option value="{{ $s }}" {{ old('status', $task->status) === $s ? 'selected' : '' }}>{{ str_replace('_',' ',ucfirst($s)) }}</option>
                        @endforeach
                    </select>
                </div>
                <div><label class="label">Due Date</label><input type="date" name="due_date" value="{{ old('due_date', $task->due_date?->format('Y-m-d')) }}" class="input"></div>
            </div>
            <div><label class="label">Description</label><textarea name="description" rows="3" class="input">{{ old('description', $task->description) }}</textarea></div>
            <div class="flex gap-3 pt-2">
                <button type="submit" class="btn-primary">Save</button>
                <a href="{{ route('tasks.show', $task) }}" class="btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection
