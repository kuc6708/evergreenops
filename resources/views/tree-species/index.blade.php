@extends('layouts.app')
@section('content')
<div class="flex items-center justify-between mb-6">
    <h1 class="text-2xl font-bold">Tree Species</h1>
    <a href="{{ route('tree-species.create') }}" class="btn-primary">+ Add Species</a>
</div>
<div class="card overflow-hidden p-0">
    <table class="w-full">
        <thead class="bg-gray-50 border-b"><tr>
            <th class="table-header">Species</th><th class="table-header">Scientific Name</th>
            <th class="table-header text-right">Default Price</th><th class="table-header">Status</th><th class="table-header"></th>
        </tr></thead>
        <tbody class="divide-y divide-gray-100">
        @forelse($species as $sp)
        <tr class="hover:bg-gray-50">
            <td class="table-cell font-medium">{{ $sp->common_name }}</td>
            <td class="table-cell text-gray-500 italic">{{ $sp->scientific_name ?? '—' }}</td>
            <td class="table-cell text-right">{{ $sp->default_price ? '$'.$sp->default_price : '—' }}</td>
            <td class="table-cell"><span class="{{ $sp->active ? 'badge-green' : 'badge-gray' }}">{{ $sp->active ? 'Active' : 'Inactive' }}</span></td>
            <td class="table-cell">@if($sp->farm_id)<a href="{{ route('tree-species.edit', $sp) }}" class="btn-secondary btn-sm">Edit</a>@else<span class="text-xs text-gray-400">Global</span>@endif</td>
        </tr>
        @empty
        <tr><td colspan="5" class="table-cell text-center text-gray-400 py-8">No species.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
@endsection
