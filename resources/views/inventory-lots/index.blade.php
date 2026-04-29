@extends('layouts.app')
@section('content')
<div class="flex items-center justify-between mb-6">
    <h1 class="text-2xl font-bold">Inventory Lots</h1>
    <a href="{{ route('inventory-lots.create') }}" class="btn-primary">+ Add Lot</a>
</div>
<div class="card mb-4">
    <form method="GET" class="flex flex-wrap gap-3">
        <select name="field_id" class="input w-36"><option value="">All Fields</option>@foreach($fields as $f)<option value="{{ $f->id }}" {{ request('field_id') == $f->id ? 'selected' : '' }}>{{ $f->name }}</option>@endforeach</select>
        <select name="species_id" class="input w-36"><option value="">All Species</option>@foreach($species as $sp)<option value="{{ $sp->id }}" {{ request('species_id') == $sp->id ? 'selected' : '' }}>{{ $sp->common_name }}</option>@endforeach</select>
        <select name="size_class" class="input w-24"><option value="">All Sizes</option>@foreach($sizeClasses as $k => $v)<option value="{{ $k }}" {{ request('size_class') === $k ? 'selected' : '' }}>{{ $v }}</option>@endforeach</select>
        <label class="flex items-center gap-1 text-sm cursor-pointer"><input type="checkbox" name="low_inventory" value="1" {{ request('low_inventory') ? 'checked' : '' }}> Low inventory</label>
        <button type="submit" class="btn-primary">Filter</button>
        <a href="{{ route('inventory-lots.index') }}" class="btn-secondary">Clear</a>
    </form>
</div>
<div class="card overflow-hidden p-0">
    <table class="w-full">
        <thead class="bg-gray-50 border-b"><tr>
            <th class="table-header">Field</th><th class="table-header">Species</th><th class="table-header">Size</th>
            <th class="table-header">Grade</th><th class="table-header text-right">Available</th>
            <th class="table-header text-right">Reserved</th><th class="table-header text-right">Sold</th>
            <th class="table-header text-right">Price</th><th class="table-header text-right">Value</th><th class="table-header"></th>
        </tr></thead>
        <tbody class="divide-y divide-gray-100">
        @forelse($lots as $lot)
        <tr class="hover:bg-gray-50 {{ $lot->count_available <= 5 && $lot->count_available > 0 ? 'bg-orange-50' : '' }}">
            <td class="table-cell">{{ $lot->field->name }}</td>
            <td class="table-cell">{{ $lot->treeSpecies->common_name }}</td>
            <td class="table-cell">{{ $lot->size_label }}</td>
            <td class="table-cell text-gray-500">{{ $lot->grade }}</td>
            <td class="table-cell text-right font-medium {{ $lot->count_available <= 5 ? 'text-orange-600' : '' }}">{{ $lot->count_available }}</td>
            <td class="table-cell text-right text-yellow-600">{{ $lot->count_reserved }}</td>
            <td class="table-cell text-right text-blue-600">{{ $lot->count_sold }}</td>
            <td class="table-cell text-right">${{ $lot->estimated_price }}</td>
            <td class="table-cell text-right">${{ number_format($lot->estimated_value, 0) }}</td>
            <td class="table-cell"><a href="{{ route('inventory-lots.edit', $lot) }}" class="btn-secondary btn-sm">Edit</a></td>
        </tr>
        @empty
        <tr><td colspan="10" class="table-cell text-center text-gray-400 py-8">No inventory lots. <a href="{{ route('inventory-lots.create') }}" class="text-green-700">Add one</a>.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
@endsection
