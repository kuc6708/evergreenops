@extends('layouts.app')
@section('content')
<div class="flex items-center justify-between mb-6">
    <h1 class="text-2xl font-bold">Tasks</h1>
    <a href="{{ route('tasks.create') }}" class="btn-primary">+ Add Task</a>
</div>
<div class="card mb-4">
    <form method="GET" class="flex gap-3 flex-wrap">
        <select name="status" class="input w-36">
            <option value="">All Status</option>
            @foreach(['open','in_progress','done','cancelled'] as $s)
            <option value="{{ $s }}" {{ request('status') === $s ? 'selected' : '' }}>{{ str_replace('_',' ',ucfirst($s)) }}</option>
            @endforeach
        </select>
        <select name="type" class="input w-36">
            <option value="">All Types</option>
            @foreach(['planting','shearing','mowing','spraying','tagging','harvest','repair','staffing','other'] as $t)
            <option value="{{ $t }}" {{ request('type') === $t ? 'selected' : '' }}>{{ ucfirst($t) }}</option>
            @endforeach
        </select>
        <button type="submit" class="btn-primary">Filter</button>
        <a href="{{ route('tasks.index') }}" class="btn-secondary">Clear</a>
    </form>
</div>
<div class="space-y-2">
@forelse($tasks as $task)
@php
$pColor = ['urgent'=>'badge-red','high'=>'badge-yellow','normal'=>'badge-gray','low'=>'badge-gray'][$task->priority];
$sColor = ['open'=>'badge-green','in_progress'=>'badge-blue','done'=>'badge-gray','cancelled'=>'badge-gray'][$task->status];
@endphp
<div class="card flex items-start justify-between gap-4 py-3">
    <div class="flex-1">
        <div class="flex items-center gap-2">
            <a href="{{ route('tasks.show', $task) }}" class="font-medium text-gray-900 hover:text-green-700">{{ $task->title }}</a>
            <span class="{{ $pColor }}">{{ $task->priority }}</span>
            <span class="{{ $sColor }}">{{ str_replace('_',' ',$task->status) }}</span>
        </div>
        <div class="text-sm text-gray-500 mt-1">
            {{ ucfirst($task->type) }}
            @if($task->field) · {{ $task->field->name }}@endif
            @if($task->due_date) · Due {{ $task->due_date->format('M j') }}@endif
            @if($task->assignedUser) · {{ $task->assignedUser->name }}@endif
        </div>
    </div>
    <a href="{{ route('tasks.edit', $task) }}" class="btn-secondary btn-sm">Edit</a>
</div>
@empty
<div class="card text-center py-12 text-gray-400">No tasks. <a href="{{ route('tasks.create') }}" class="text-green-700">Add one</a>.</div>
@endforelse
</div>
@endsection
