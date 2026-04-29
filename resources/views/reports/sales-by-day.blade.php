@extends('layouts.app')
@section('content')
<div class="flex items-center justify-between mb-6">
    <h1 class="text-2xl font-bold">Sales by Day</h1>
    <form method="GET" class="flex gap-3">
        <input type="date" name="from" value="{{ $from->format('Y-m-d') }}" class="input">
        <input type="date" name="to" value="{{ $to->format('Y-m-d') }}" class="input">
        <button type="submit" class="btn-primary">Apply</button>
    </form>
</div>
<div class="card overflow-hidden p-0">
    <table class="w-full">
        <thead class="bg-gray-50 border-b"><tr>
            <th class="table-header">Date</th><th class="table-header text-right">Sales</th><th class="table-header text-right">Revenue</th>
        </tr></thead>
        <tbody class="divide-y divide-gray-100">
        @forelse($data as $row)
        <tr class="hover:bg-gray-50">
            <td class="table-cell">{{ \Carbon\Carbon::parse($row['date'])->format('D, M j, Y') }}</td>
            <td class="table-cell text-right">{{ $row['count'] }}</td>
            <td class="table-cell text-right font-medium">${{ number_format($row['total'], 2) }}</td>
        </tr>
        @empty
        <tr><td colspan="3" class="table-cell text-center text-gray-400 py-8">No sales in this period.</td></tr>
        @endforelse
        </tbody>
        @if($data->isNotEmpty())
        <tfoot class="bg-gray-50 border-t">
            <tr>
                <td class="table-cell font-semibold">Total</td>
                <td class="table-cell text-right font-semibold">{{ $data->sum('count') }}</td>
                <td class="table-cell text-right font-semibold">${{ number_format($data->sum('total'), 2) }}</td>
            </tr>
        </tfoot>
        @endif
    </table>
</div>
@endsection
