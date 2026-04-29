@extends('layouts.app')
@section('content')
<div class="flex items-center justify-between mb-6">
    <h1 class="text-2xl font-bold">Low Inventory</h1>
    <form method="GET" class="flex gap-3">
        <div><label class="label">Threshold</label><input type="number" name="threshold" value="{{ $threshold }}" class="input w-20" min="1"></div>
        <div class="flex items-end"><button type="submit" class="btn-primary">Apply</button></div>
    </form>
</div>
<div class="card overflow-hidden p-0">
    <table class="w-full">
        <thead class="bg-gray-50 border-b"><tr>
            <th class="table-header">Field</th><th class="table-header">Species</th><th class="table-header">Size</th>
            <th class="table-header">Grade</th><th class="table-header text-right">Available</th><th class="table-header text-right">Price</th>
        </tr></thead>
        <tbody class="divide-y divide-gray-100">
        @forelse($lots as $lot)
        <tr class="hover:bg-gray-50">
            <td class="table-cell">{{ $lot->field->name }}</td>
            <td class="table-cell">{{ $lot->treeSpecies->common_name }}</td>
            <td class="table-cell">{{ $lot->size_label }}</td>
            <td class="table-cell text-gray-500">{{ $lot->grade }}</td>
            <td class="table-cell text-right font-bold text-orange-600">{{ $lot->count_available }}</td>
            <td class="table-cell text-right">${{ $lot->estimated_price }}</td>
        </tr>
        @empty
        <tr><td colspan="6" class="table-cell text-center text-gray-400 py-8">No lots at or below threshold of {{ $threshold }}.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
@endsection
