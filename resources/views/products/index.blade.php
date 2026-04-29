@extends('layouts.app')
@section('content')
<div class="flex items-center justify-between mb-6">
    <h1 class="text-2xl font-bold">Products</h1>
    <a href="{{ route('products.create') }}" class="btn-primary">+ Add Product</a>
</div>
<div class="card overflow-hidden p-0">
    <table class="w-full">
        <thead class="bg-gray-50 border-b"><tr>
            <th class="table-header">Product</th><th class="table-header">Type</th>
            <th class="table-header text-right">Price</th><th class="table-header text-right">On Hand</th>
            <th class="table-header text-right">Sold</th><th class="table-header">Status</th><th class="table-header"></th>
        </tr></thead>
        <tbody class="divide-y divide-gray-100">
        @forelse($products as $p)
        <tr class="hover:bg-gray-50 {{ $p->isLowStock() ? 'bg-orange-50' : '' }}">
            <td class="table-cell font-medium">{{ $p->name }}</td>
            <td class="table-cell text-gray-500">{{ ucfirst($p->type) }}</td>
            <td class="table-cell text-right">${{ number_format($p->unit_price, 2) }}</td>
            <td class="table-cell text-right {{ $p->isLowStock() ? 'text-orange-600 font-bold' : '' }}">{{ $p->quantity_on_hand }}</td>
            <td class="table-cell text-right text-blue-600">{{ $p->quantity_sold }}</td>
            <td class="table-cell"><span class="{{ $p->active ? 'badge-green' : 'badge-gray' }}">{{ $p->active ? 'Active' : 'Inactive' }}</span></td>
            <td class="table-cell"><a href="{{ route('products.edit', $p) }}" class="btn-secondary btn-sm">Edit</a></td>
        </tr>
        @empty
        <tr><td colspan="7" class="table-cell text-center text-gray-400 py-8">No products. <a href="{{ route('products.create') }}" class="text-green-700">Add one</a>.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
@endsection
