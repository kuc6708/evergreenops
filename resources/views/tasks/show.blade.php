@extends('layouts.app')
@section('content')
<div class="max-w-xl">
    <div class="flex items-center justify-between mb-6">
        <h1 class="text-2xl font-bold">{{ $task->title }}</h1>
        <a href="{{ route('tasks.edit', $task) }}" class="btn-secondary">Edit</a>
    </div>
    <div class="card space-y-3 text-sm">
        <div class="grid grid-cols-2 gap-3">
            <div><span class="text-gray-500">Type:</span> {{ ucfirst($task->type) }}</div>
            <div><span class="text-gray-500">Priority:</span> {{ ucfirst($task->priority) }}</div>
            <div><span class="text-gray-500">Status:</span> {{ str_replace('_',' ',ucfirst($task->status)) }}</div>
            @if($task->field)<div><span class="text-gray-500">Field:</span> {{ $task->field->name }}</div>@endif
            @if($task->due_date)<div><span class="text-gray-500">Due:</span> {{ $task->due_date->format('M j, Y') }}</div>@endif
            @if($task->assignedUser)<div><span class="text-gray-500">Assigned:</span> {{ $task->assignedUser->name }}</div>@endif
        </div>
        @if($task->description)<p class="border-t pt-3 text-gray-700">{{ $task->description }}</p>@endif
    </div>
</div>
@endsection
