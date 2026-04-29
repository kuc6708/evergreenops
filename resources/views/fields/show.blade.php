@extends('layouts.app')
@section('content')
<div class="flex items-center justify-between mb-6">
    <div>
        <div class="text-sm text-gray-500 mb-1"><a href="{{ route('fields.index') }}" class="hover:underline">Fields</a> /</div>
        <h1 class="text-2xl font-bold text-gray-900">{{ $field->name }}</h1>
    </div>
    <a href="{{ route('fields.edit', $field) }}" class="btn-secondary">Edit Field</a>
</div>

<div class="grid md:grid-cols-4 gap-4 mb-6">
    <div class="card text-center"><div class="text-2xl font-bold text-green-700">{{ $field->total_available }}</div><div class="text-xs text-gray-500 mt-1">Available</div></div>
    <div class="card text-center"><div class="text-2xl font-bold text-yellow-600">{{ $field->total_reserved }}</div><div class="text-xs text-gray-500 mt-1">Reserved</div></div>
    <div class="card text-center"><div class="text-2xl font-bold text-blue-600">{{ $field->total_sold }}</div><div class="text-xs text-gray-500 mt-1">Sold</div></div>
    <div class="card text-center"><div class="text-2xl font-bold">${{ number_format($field->estimated_value, 0) }}</div><div class="text-xs text-gray-500 mt-1">Est. Value</div></div>
</div>

<div class="card mb-6">
    <div class="flex items-center justify-between mb-4">
        <h2 class="font-semibold">Inventory Lots</h2>
        <a href="{{ route('inventory-lots.create') }}?field_id={{ $field->id }}" class="btn-secondary btn-sm">+ Add Lot</a>
    </div>
    @if($field->inventoryLots->isEmpty())
        <p class="text-gray-500 text-sm">No inventory lots in this field.</p>
    @else
    <table class="w-full">
        <thead><tr class="border-b border-gray-100">
            <th class="table-header">Species</th>
            <th class="table-header">Size</th>
            <th class="table-header">Grade</th>
            <th class="table-header text-right">Available</th>
            <th class="table-header text-right">Reserved</th>
            <th class="table-header text-right">Sold</th>
            <th class="table-header text-right">Price</th>
        </tr></thead>
        <tbody>
        @foreach($field->inventoryLots as $lot)
        <tr class="border-b border-gray-50">
            <td class="table-cell">{{ $lot->treeSpecies->common_name }}</td>
            <td class="table-cell">{{ $lot->size_label }}</td>
            <td class="table-cell text-gray-500">{{ $lot->grade }}</td>
            <td class="table-cell text-right">{{ $lot->count_available }}</td>
            <td class="table-cell text-right text-yellow-600">{{ $lot->count_reserved }}</td>
            <td class="table-cell text-right text-blue-600">{{ $lot->count_sold }}</td>
            <td class="table-cell text-right">${{ $lot->estimated_price }}</td>
        </tr>
        @endforeach
        </tbody>
    </table>
    @endif
</div>

<div class="card">
    <div class="flex items-center justify-between mb-4">
        <h2 class="font-semibold">Tree Tags in this Field</h2>
        <a href="{{ route('tree-tags.index') }}?field_id={{ $field->id }}" class="text-sm text-green-700 hover:underline">View All →</a>
    </div>
    @if($field->treeTags->isEmpty())
        <p class="text-gray-500 text-sm">No tags in this field.</p>
    @else
    <div class="overflow-x-auto">
    <table class="w-full text-sm">
        <thead><tr class="border-b border-gray-100">
            <th class="table-header">Tag #</th><th class="table-header">Species</th>
            <th class="table-header">Size</th><th class="table-header">Price</th>
            <th class="table-header">Status</th><th class="table-header">Customer</th>
        </tr></thead>
        <tbody>
        @foreach($field->treeTags->take(20) as $tag)
        @php $colors=['available'=>'badge-green','reserved'=>'badge-yellow','sold'=>'badge-blue','cancelled'=>'badge-gray','lost'=>'badge-red'] @endphp
        <tr class="border-b border-gray-50">
            <td class="table-cell font-mono"><a href="{{ route('tree-tags.show', $tag) }}" class="text-green-700">{{ $tag->tag_number }}</a></td>
            <td class="table-cell">{{ $tag->treeSpecies->common_name }}</td>
            <td class="table-cell">{{ $tag->size_feet ? $tag->size_feet."'" : '—' }}</td>
            <td class="table-cell">${{ $tag->price }}</td>
            <td class="table-cell"><span class="{{ $colors[$tag->status] }}">{{ $tag->status }}</span></td>
            <td class="table-cell text-gray-500">{{ $tag->customer?->full_name ?? '—' }}</td>
        </tr>
        @endforeach
        </tbody>
    </table>
    </div>
    @endif
</div>
@endsection
