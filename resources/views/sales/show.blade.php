@extends('layouts.app')
@section('content')
<div class="max-w-2xl">
    <div class="flex items-center justify-between mb-6">
        <div>
            <div class="text-sm text-gray-500 mb-1"><a href="{{ route('sales.index') }}" class="hover:underline">Sales</a> /</div>
            <h1 class="text-2xl font-bold font-mono">{{ $sale->sale_number }}</h1>
        </div>
        <span class="badge-green">{{ $sale->payment_status }}</span>
    </div>

    <div class="card mb-6">
        <div class="grid grid-cols-2 gap-4 text-sm mb-4">
            <div><span class="text-gray-500">Date:</span> {{ $sale->sale_date->format('M j, Y g:i A') }}</div>
            <div><span class="text-gray-500">Payment:</span> {{ ucfirst($sale->payment_method) }}</div>
            <div><span class="text-gray-500">Customer:</span> {{ $sale->customer?->full_name ?? 'Walk-in' }}</div>
        </div>

        <table class="w-full text-sm border-t pt-4">
            <thead><tr class="border-b"><th class="table-header">Item</th><th class="table-header text-right">Qty</th><th class="table-header text-right">Unit</th><th class="table-header text-right">Total</th></tr></thead>
            <tbody>
            @foreach($sale->items as $item)
            <tr class="border-b border-gray-50">
                <td class="table-cell">{{ $item->description }}</td>
                <td class="table-cell text-right">{{ $item->quantity }}</td>
                <td class="table-cell text-right">${{ number_format($item->unit_price, 2) }}</td>
                <td class="table-cell text-right font-medium">${{ number_format($item->total, 2) }}</td>
            </tr>
            @endforeach
            </tbody>
        </table>

        <div class="mt-4 space-y-1 text-sm text-right">
            <div><span class="text-gray-500">Subtotal:</span> ${{ number_format($sale->subtotal, 2) }}</div>
            @if($sale->tax > 0)<div><span class="text-gray-500">Tax:</span> ${{ number_format($sale->tax, 2) }}</div>@endif
            @if($sale->discount > 0)<div><span class="text-gray-500">Discount:</span> -${{ number_format($sale->discount, 2) }}</div>@endif
            <div class="text-lg font-bold border-t pt-1"><span class="text-gray-700">Total:</span> ${{ number_format($sale->total, 2) }}</div>
        </div>
    </div>
</div>
@endsection
