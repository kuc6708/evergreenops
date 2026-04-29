@extends('layouts.app')
@section('content')
<div class="flex items-center justify-between mb-6">
    <h1 class="text-2xl font-bold">Inventory Lot</h1>
    <a href="{{ route('inventory-lots.edit', $lot) }}" class="btn-secondary">Edit</a>
</div>
<div class="card">
    <div class="grid grid-cols-2 gap-4 text-sm">
        <div><span class="text-gray-500">Field:</span> {{ $lot->field->name }}</div>
        <div><span class="text-gray-500">Species:</span> {{ $lot->treeSpecies->common_name }}</div>
        <div><span class="text-gray-500">Size:</span> {{ $lot->size_label }}</div>
        <div><span class="text-gray-500">Grade:</span> {{ ucfirst($lot->grade) }}</div>
        <div><span class="text-gray-500">Available:</span> {{ $lot->count_available }}</div>
        <div><span class="text-gray-500">Reserved:</span> {{ $lot->count_reserved }}</div>
        <div><span class="text-gray-500">Sold:</span> {{ $lot->count_sold }}</div>
        <div><span class="text-gray-500">Price:</span> ${{ $lot->estimated_price }}</div>
    </div>
</div>
@endsection
