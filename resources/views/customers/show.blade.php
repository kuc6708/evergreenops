@extends('layouts.app')
@section('content')
<div class="flex items-center justify-between mb-6">
    <div>
        <div class="text-sm text-gray-500 mb-1"><a href="{{ route('customers.index') }}" class="hover:underline">Customers</a> /</div>
        <h1 class="text-2xl font-bold">{{ $customer->full_name }}</h1>
    </div>
    <a href="{{ route('customers.edit', $customer) }}" class="btn-secondary">Edit</a>
</div>
<div class="grid md:grid-cols-3 gap-6">
    <div class="card">
        <h2 class="font-semibold mb-3">Contact</h2>
        <dl class="space-y-2 text-sm">
            @if($customer->phone)<dt class="text-gray-500">Phone</dt><dd>{{ $customer->phone }}</dd>@endif
            @if($customer->email)<dt class="text-gray-500">Email</dt><dd>{{ $customer->email }}</dd>@endif
            @if($customer->address)<dt class="text-gray-500">Address</dt><dd>{{ $customer->address }}<br>{{ $customer->city }}, {{ $customer->state }} {{ $customer->zip }}</dd>@endif
        </dl>
    </div>
    <div class="md:col-span-2 space-y-6">
        <div class="card">
            <h2 class="font-semibold mb-3">Reserved Tags</h2>
            @if($customer->treeTags->where('status','reserved')->isEmpty())
                <p class="text-gray-500 text-sm">No reserved tags.</p>
            @else
            <table class="w-full text-sm">
                <thead><tr class="border-b"><th class="table-header">Tag #</th><th class="table-header">Field</th><th class="table-header">Species</th><th class="table-header text-right">Price</th><th class="table-header">Status</th></tr></thead>
                <tbody>
                @foreach($customer->treeTags as $tag)
                @php $colors=['available'=>'badge-green','reserved'=>'badge-yellow','sold'=>'badge-blue','cancelled'=>'badge-gray','lost'=>'badge-red'] @endphp
                <tr class="border-b border-gray-50">
                    <td class="table-cell font-mono"><a href="{{ route('tree-tags.show', $tag) }}" class="text-green-700">#{{ $tag->tag_number }}</a></td>
                    <td class="table-cell">{{ $tag->field->name }}</td>
                    <td class="table-cell">{{ $tag->treeSpecies->common_name }}</td>
                    <td class="table-cell text-right">${{ $tag->price }}</td>
                    <td class="table-cell"><span class="{{ $colors[$tag->status] }}">{{ $tag->status }}</span></td>
                </tr>
                @endforeach
                </tbody>
            </table>
            @endif
        </div>
        <div class="card">
            <h2 class="font-semibold mb-3">Purchase History</h2>
            @if($customer->sales->isEmpty())
                <p class="text-gray-500 text-sm">No purchases.</p>
            @else
            <table class="w-full text-sm">
                <thead><tr class="border-b"><th class="table-header">Sale #</th><th class="table-header">Date</th><th class="table-header text-right">Total</th></tr></thead>
                <tbody>
                @foreach($customer->sales as $sale)
                <tr class="border-b border-gray-50">
                    <td class="table-cell font-mono"><a href="{{ route('sales.show', $sale) }}" class="text-green-700">{{ $sale->sale_number }}</a></td>
                    <td class="table-cell text-gray-500">{{ $sale->sale_date->format('M j, Y') }}</td>
                    <td class="table-cell text-right font-medium">${{ number_format($sale->total, 2) }}</td>
                </tr>
                @endforeach
                </tbody>
            </table>
            @endif
        </div>
    </div>
</div>
@endsection
