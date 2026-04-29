@extends('layouts.app')
@section('content')
<div class="max-w-xl">
    <div class="flex items-center justify-between mb-6">
        <h1 class="text-2xl font-bold">{{ $farm->name }}</h1>
        <a href="{{ route('farms.edit', $farm) }}" class="btn-secondary">Edit Settings</a>
    </div>
    <div class="card space-y-2 text-sm">
        @if($farm->address)<p>{{ $farm->address }}, {{ $farm->city }}, {{ $farm->state }} {{ $farm->zip }}</p>@endif
        @if($farm->phone)<p>Phone: {{ $farm->phone }}</p>@endif
        @if($farm->email)<p>Email: {{ $farm->email }}</p>@endif
        <p>Timezone: {{ $farm->timezone }}</p>
        <p>Sales Tax: {{ $farm->sales_tax_rate }}%</p>
    </div>
</div>
@endsection
