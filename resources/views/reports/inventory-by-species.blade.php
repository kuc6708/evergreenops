@extends('layouts.app')
@section('content')
<h1 class="text-2xl font-bold mb-6">Inventory by Species</h1>
<div class="card overflow-hidden p-0">
    <table class="w-full">
        <thead class="bg-gray-50 border-b"><tr>
            <th class="table-header">Species</th><th class="table-header text-right">Available</th>
            <th class="table-header text-right">Reserved</th><th class="table-header text-right">Sold</th>
            <th class="table-header text-right">Est. Value</th>
        </tr></thead>
        <tbody class="divide-y divide-gray-100">
        @foreach($data as $row)
        <tr class="hover:bg-gray-50">
            <td class="table-cell font-medium">{{ $row['species']->common_name }}</td>
            <td class="table-cell text-right text-green-700">{{ $row['total_available'] }}</td>
            <td class="table-cell text-right text-yellow-600">{{ $row['total_reserved'] }}</td>
            <td class="table-cell text-right text-blue-600">{{ $row['total_sold'] }}</td>
            <td class="table-cell text-right">${{ number_format($row['estimated_value'], 0) }}</td>
        </tr>
        @endforeach
        </tbody>
    </table>
</div>
@endsection
