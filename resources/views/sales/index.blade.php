@extends('layouts.app')
@section('content')
<div class="flex items-center justify-between mb-6">
    <h1 class="text-2xl font-bold">Sales</h1>
    <a href="{{ route('sales.checkout') }}" class="btn-primary">+ New Sale</a>
</div>
<div class="card mb-4">
    <form method="GET" class="flex gap-3">
        <div><label class="label">From</label><input type="date" name="from" value="{{ request('from') }}" class="input"></div>
        <div><label class="label">To</label><input type="date" name="to" value="{{ request('to') }}" class="input"></div>
        <div class="flex items-end"><button type="submit" class="btn-primary">Filter</button></div>
    </form>
</div>
<div class="card overflow-hidden p-0">
    <table class="w-full">
        <thead class="bg-gray-50 border-b"><tr>
            <th class="table-header">Sale #</th>
            <th class="table-header">Date</th>
            <th class="table-header">Customer</th>
            <th class="table-header">Items</th>
            <th class="table-header">Payment</th>
            <th class="table-header text-right">Total</th>
            <th class="table-header"></th>
        </tr></thead>
        <tbody class="divide-y divide-gray-100">
        @forelse($sales as $sale)
        <tr class="hover:bg-gray-50">
            <td class="table-cell font-mono text-xs"><a href="{{ route('sales.show', $sale) }}" class="text-green-700 hover:underline">{{ $sale->sale_number }}</a></td>
            <td class="table-cell text-gray-600">{{ $sale->sale_date->format('M j, Y') }}</td>
            <td class="table-cell">{{ $sale->customer?->full_name ?? 'Walk-in' }}</td>
            <td class="table-cell text-gray-500">{{ $sale->items->count() }}</td>
            <td class="table-cell text-gray-500">{{ $sale->payment_method }}</td>
            <td class="table-cell text-right font-medium">${{ number_format($sale->total, 2) }}</td>
            <td class="table-cell"><a href="{{ route('sales.show', $sale) }}" class="btn-secondary btn-sm">View</a></td>
        </tr>
        @empty
        <tr><td colspan="7" class="table-cell text-center text-gray-400 py-8">No sales yet.</td></tr>
        @endforelse
        </tbody>
    </table>
    <div class="px-4 py-3 border-t">{{ $sales->withQueryString()->links() }}</div>
</div>
@endsection
