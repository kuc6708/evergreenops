@extends('layouts.app')
@section('content')
<div class="flex items-center justify-between mb-6">
    <h1 class="text-2xl font-bold text-gray-900">Fields</h1>
    <a href="{{ route('fields.create') }}" class="btn-primary">+ Add Field</a>
</div>
@if($fields->isEmpty())
    <div class="card text-center py-12">
        <p class="text-gray-500 mb-4">No fields yet. Add your first field to start tracking inventory.</p>
        <a href="{{ route('fields.create') }}" class="btn-primary">Add Field</a>
    </div>
@else
<div class="card overflow-hidden p-0">
    <table class="w-full">
        <thead class="bg-gray-50 border-b border-gray-200"><tr>
            <th class="table-header">Field</th>
            <th class="table-header">Acres</th>
            <th class="table-header">Status</th>
            <th class="table-header text-right">Available</th>
            <th class="table-header text-right">Reserved</th>
            <th class="table-header text-right">Sold</th>
            <th class="table-header text-right">Est. Value</th>
            <th class="table-header"></th>
        </tr></thead>
        <tbody class="divide-y divide-gray-100">
        @foreach($fields as $field)
        <tr class="hover:bg-gray-50">
            <td class="table-cell"><a href="{{ route('fields.show', $field) }}" class="text-green-700 font-medium hover:underline">{{ $field->name }}</a>@if($field->code) <span class="text-xs text-gray-400">({{ $field->code }})</span>@endif</td>
            <td class="table-cell text-gray-500">{{ $field->acres ? $field->acres . ' ac' : '—' }}</td>
            <td class="table-cell">
                @php $colors=['active'=>'badge-green','resting'=>'badge-yellow','harvested'=>'badge-blue','inactive'=>'badge-gray'] @endphp
                <span class="{{ $colors[$field->status] }}">{{ $field->status }}</span>
            </td>
            <td class="table-cell text-right font-medium">{{ number_format($field->total_available) }}</td>
            <td class="table-cell text-right text-yellow-600">{{ number_format($field->total_reserved) }}</td>
            <td class="table-cell text-right text-blue-600">{{ number_format($field->total_sold) }}</td>
            <td class="table-cell text-right">${{ number_format($field->estimated_value, 0) }}</td>
            <td class="table-cell text-right">
                <a href="{{ route('fields.edit', $field) }}" class="btn-secondary btn-sm">Edit</a>
            </td>
        </tr>
        @endforeach
        </tbody>
    </table>
</div>
@endif
@endsection
