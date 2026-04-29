@extends('layouts.app')
@section('content')
<div class="flex items-center justify-between mb-6">
    <h1 class="text-2xl font-bold">My Farms</h1>
    <a href="{{ route('farms.create') }}" class="btn-primary">+ Add Farm</a>
</div>
<div class="grid md:grid-cols-2 gap-4">
    @forelse($farms as $farm)
    <div class="card">
        <div class="font-semibold text-lg mb-1">{{ $farm->name }}</div>
        @if($farm->city)<div class="text-sm text-gray-500">{{ $farm->city }}, {{ $farm->state }}</div>@endif
        <div class="mt-3 text-xs text-gray-400">Role: {{ $farm->pivot->role }}</div>
        <div class="mt-3 flex gap-2">
            <form method="POST" action="{{ route('farms.show', $farm) }}">
                @csrf
                <a href="{{ route('dashboard') }}" onclick="sessionStorage.setItem('farm', {{ $farm->id }})" class="btn-primary btn-sm">Open</a>
            </form>
            <a href="{{ route('farms.edit', $farm) }}" class="btn-secondary btn-sm">Settings</a>
        </div>
    </div>
    @empty
    <div class="card col-span-2 text-center py-12">
        <p class="text-gray-500 mb-4">No farms yet. Create your first farm to get started.</p>
        <a href="{{ route('farms.create') }}" class="btn-primary">Create Farm</a>
    </div>
    @endforelse
</div>
@endsection
