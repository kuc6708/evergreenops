@extends('layouts.app')
@section('content')
<h1 class="text-2xl font-bold mb-6">Reserved Trees</h1>
<div class="card overflow-hidden p-0">
    <table class="w-full">
        <thead class="bg-gray-50 border-b"><tr>
            <th class="table-header">Tag #</th><th class="table-header">Customer</th><th class="table-header">Field</th>
            <th class="table-header">Species</th><th class="table-header text-right">Price</th><th class="table-header">Reserved On</th>
        </tr></thead>
        <tbody class="divide-y divide-gray-100">
        @forelse($tags as $tag)
        <tr class="hover:bg-gray-50">
            <td class="table-cell font-mono"><a href="{{ route('tree-tags.show', $tag) }}" class="text-green-700">#{{ $tag->tag_number }}</a></td>
            <td class="table-cell">{{ $tag->customer?->full_name ?? '—' }}</td>
            <td class="table-cell">{{ $tag->field->name }}</td>
            <td class="table-cell">{{ $tag->treeSpecies->common_name }}</td>
            <td class="table-cell text-right">${{ $tag->price }}</td>
            <td class="table-cell text-gray-500">{{ $tag->reserved_at?->format('M j, Y') }}</td>
        </tr>
        @empty
        <tr><td colspan="6" class="table-cell text-center text-gray-400 py-8">No reserved trees.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
@endsection
