@extends('layouts.app')
@section('content')

<div class="flex items-center justify-between mb-8">
    <div>
        <h1 class="text-2xl font-bold text-gray-900">{{ $farm->name }}</h1>
        <p class="text-gray-500 text-sm mt-1">Seasonal Dashboard</p>
    </div>
    <a href="{{ route('sales.checkout') }}" class="btn-primary">+ New Sale</a>
</div>

{{-- Metric Cards --}}
<div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-7 gap-4 mb-8">
    <div class="card col-span-1 text-center">
        <div class="text-3xl font-bold text-green-700">{{ number_format($metrics['total_available']) }}</div>
        <div class="text-xs text-gray-500 mt-1 uppercase tracking-wide">Available Trees</div>
    </div>
    <div class="card col-span-1 text-center">
        <div class="text-3xl font-bold text-blue-700">{{ number_format($metrics['total_sold']) }}</div>
        <div class="text-xs text-gray-500 mt-1 uppercase tracking-wide">Sold This Season</div>
    </div>
    <div class="card col-span-1 text-center">
        <div class="text-3xl font-bold text-yellow-600">{{ number_format($metrics['total_reserved']) }}</div>
        <div class="text-xs text-gray-500 mt-1 uppercase tracking-wide">Reserved</div>
    </div>
    <div class="card col-span-1 text-center">
        <div class="text-3xl font-bold text-gray-900">${{ number_format($metrics['season_revenue'], 0) }}</div>
        <div class="text-xs text-gray-500 mt-1 uppercase tracking-wide">Season Revenue</div>
    </div>
    <div class="card col-span-1 text-center">
        <div class="text-3xl font-bold text-gray-700">${{ number_format($metrics['avg_tree_price'], 0) }}</div>
        <div class="text-xs text-gray-500 mt-1 uppercase tracking-wide">Avg Tree Price</div>
    </div>
    <div class="card col-span-1 text-center {{ $metrics['low_inventory_count'] > 0 ? 'border-orange-300' : '' }}">
        <div class="text-3xl font-bold {{ $metrics['low_inventory_count'] > 0 ? 'text-orange-600' : 'text-gray-400' }}">{{ $metrics['low_inventory_count'] }}</div>
        <div class="text-xs text-gray-500 mt-1 uppercase tracking-wide">Low Inventory</div>
    </div>
    <div class="card col-span-1 text-center">
        <div class="text-3xl font-bold {{ $metrics['open_tasks'] > 0 ? 'text-red-600' : 'text-gray-400' }}">{{ $metrics['open_tasks'] }}</div>
        <div class="text-xs text-gray-500 mt-1 uppercase tracking-wide">Open Tasks</div>
    </div>
</div>

<div class="grid lg:grid-cols-3 gap-6">

    {{-- Field Summary --}}
    <div class="lg:col-span-2">
        <div class="card">
            <div class="flex items-center justify-between mb-4">
                <h2 class="font-semibold text-gray-900">Field Inventory Summary</h2>
                <a href="{{ route('fields.index') }}" class="text-sm text-green-700 hover:underline">All Fields →</a>
            </div>
            @if($fieldSummary->isEmpty())
                <p class="text-gray-500 text-sm">No active fields. <a href="{{ route('fields.create') }}" class="text-green-700">Add a field</a> to get started.</p>
            @else
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead><tr class="border-b border-gray-100">
                        <th class="table-header text-left">Field</th>
                        <th class="table-header text-right">Available</th>
                        <th class="table-header text-right">Reserved</th>
                        <th class="table-header text-right">Sold</th>
                    </tr></thead>
                    <tbody>
                    @foreach($fieldSummary as $field)
                    <tr class="border-b border-gray-50 hover:bg-gray-50">
                        <td class="table-cell"><a href="{{ route('fields.show', $field) }}" class="text-green-700 hover:underline">{{ $field->name }}</a></td>
                        <td class="table-cell text-right font-medium">{{ number_format($field->total_available) }}</td>
                        <td class="table-cell text-right text-yellow-600">{{ number_format($field->total_reserved) }}</td>
                        <td class="table-cell text-right text-blue-600">{{ number_format($field->total_sold) }}</td>
                    </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
            @endif
        </div>

        {{-- Recent Sales --}}
        <div class="card mt-6">
            <div class="flex items-center justify-between mb-4">
                <h2 class="font-semibold text-gray-900">Recent Sales</h2>
                <a href="{{ route('sales.index') }}" class="text-sm text-green-700 hover:underline">All Sales →</a>
            </div>
            @if($recentSales->isEmpty())
                <p class="text-gray-500 text-sm">No sales yet. <a href="{{ route('sales.checkout') }}" class="text-green-700">Start a sale</a>.</p>
            @else
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead><tr class="border-b border-gray-100">
                        <th class="table-header">Sale #</th>
                        <th class="table-header">Customer</th>
                        <th class="table-header">Items</th>
                        <th class="table-header text-right">Total</th>
                        <th class="table-header">Date</th>
                    </tr></thead>
                    <tbody>
                    @foreach($recentSales as $sale)
                    <tr class="border-b border-gray-50 hover:bg-gray-50">
                        <td class="table-cell"><a href="{{ route('sales.show', $sale) }}" class="text-green-700 hover:underline font-mono text-xs">{{ $sale->sale_number }}</a></td>
                        <td class="table-cell">{{ $sale->customer?->full_name ?? 'Walk-in' }}</td>
                        <td class="table-cell text-gray-500">{{ $sale->items->count() }}</td>
                        <td class="table-cell text-right font-medium">${{ number_format($sale->total, 2) }}</td>
                        <td class="table-cell text-gray-500">{{ $sale->sale_date->format('M j') }}</td>
                    </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
            @endif
        </div>
    </div>

    {{-- Right column --}}
    <div class="space-y-6">

        {{-- Reserved Tags Needing Pickup --}}
        <div class="card">
            <div class="flex items-center justify-between mb-4">
                <h2 class="font-semibold text-gray-900">Reserved — Awaiting Pickup</h2>
                <a href="{{ route('reports.reservedTrees') }}" class="text-sm text-green-700 hover:underline">View All →</a>
            </div>
            @if($reservedTags->isEmpty())
                <p class="text-gray-500 text-sm">No reserved trees.</p>
            @else
            <ul class="divide-y divide-gray-100">
                @foreach($reservedTags->take(5) as $tag)
                <li class="py-2">
                    <div class="flex justify-between">
                        <span class="font-mono text-sm text-green-800">#{{ $tag->tag_number }}</span>
                        <span class="text-xs text-gray-500">{{ $tag->reserved_at?->format('M j') }}</span>
                    </div>
                    <div class="text-xs text-gray-600">{{ $tag->customer?->full_name }}</div>
                    <div class="text-xs text-gray-400">{{ $tag->treeSpecies?->common_name }} · {{ $tag->field?->name }}</div>
                </li>
                @endforeach
            </ul>
            @if($reservedTags->count() > 5)
                <p class="text-xs text-gray-400 mt-2">+{{ $reservedTags->count() - 5 }} more</p>
            @endif
            @endif
        </div>

        {{-- Low Inventory --}}
        @if($lowInventory->isNotEmpty())
        <div class="card border-orange-200">
            <div class="flex items-center justify-between mb-4">
                <h2 class="font-semibold text-orange-700">⚠ Low Inventory</h2>
                <a href="{{ route('reports.lowInventory') }}" class="text-sm text-green-700 hover:underline">Report →</a>
            </div>
            <ul class="divide-y divide-gray-100">
                @foreach($lowInventory as $lot)
                <li class="py-2 text-sm">
                    <div class="font-medium">{{ $lot->treeSpecies->common_name }} {{ $lot->size_label }}</div>
                    <div class="text-xs text-gray-500">{{ $lot->field->name }} · {{ $lot->count_available }} left</div>
                </li>
                @endforeach
            </ul>
        </div>
        @endif

        {{-- Open Tasks --}}
        <div class="card">
            <div class="flex items-center justify-between mb-4">
                <h2 class="font-semibold text-gray-900">Open Tasks</h2>
                <a href="{{ route('tasks.index') }}" class="text-sm text-green-700 hover:underline">All Tasks →</a>
            </div>
            @if($openTasks->isEmpty())
                <p class="text-gray-500 text-sm">No open tasks.</p>
            @else
            <ul class="divide-y divide-gray-100">
                @foreach($openTasks as $task)
                <li class="py-2">
                    <div class="flex items-start justify-between gap-2">
                        <div>
                            <div class="text-sm font-medium">{{ $task->title }}</div>
                            @if($task->due_date)<div class="text-xs text-gray-400">Due {{ $task->due_date->format('M j') }}</div>@endif
                        </div>
                        @php $pc = ['urgent'=>'badge-red','high'=>'badge-yellow','normal'=>'badge-gray','low'=>'badge-gray'][$task->priority] @endphp
                        <span class="{{ $pc }}">{{ $task->priority }}</span>
                    </div>
                </li>
                @endforeach
            </ul>
            @endif
        </div>
    </div>
</div>

@endsection
