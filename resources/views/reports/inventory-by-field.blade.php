@extends('layouts.app')
@section('content')
<h1 class="text-2xl font-bold mb-6">Inventory by Field</h1>
<div class="space-y-6">
@foreach($data as $row)
<div class="card">
    <div class="flex items-center justify-between mb-3">
        <h2 class="font-semibold text-lg">{{ $row['field']->name }}</h2>
        <div class="flex gap-4 text-sm">
            <span class="text-green-700 font-medium">{{ $row['total_available'] }} available</span>
            <span class="text-yellow-600">{{ $row['total_reserved'] }} reserved</span>
            <span class="text-blue-600">{{ $row['total_sold'] }} sold</span>
            <span class="text-gray-500">~${{ number_format($row['estimated_value'], 0) }}</span>
        </div>
    </div>
    <table class="w-full text-sm">
        <thead><tr class="border-b"><th class="table-header">Species</th><th class="table-header">Size</th><th class="table-header">Grade</th><th class="table-header text-right">Available</th><th class="table-header text-right">Reserved</th><th class="table-header text-right">Sold</th><th class="table-header text-right">Price</th></tr></thead>
        <tbody>
        @foreach($row['lots'] as $lot)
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
</div>
@endforeach
</div>
@endsection
