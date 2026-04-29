@extends('layouts.app')
@section('content')
<div class="flex items-center justify-between mb-6">
    <h1 class="text-2xl font-bold">Customers</h1>
    <a href="{{ route('customers.create') }}" class="btn-primary">+ Add Customer</a>
</div>
<div class="card mb-4">
    <form method="GET" class="flex gap-3">
        <input type="text" name="search" value="{{ $search }}" placeholder="Search name, email, phone..." class="input flex-1">
        <button type="submit" class="btn-primary">Search</button>
        @if($search)<a href="{{ route('customers.index') }}" class="btn-secondary">Clear</a>@endif
    </form>
</div>
<div class="card overflow-hidden p-0">
    <table class="w-full">
        <thead class="bg-gray-50 border-b"><tr>
            <th class="table-header">Name</th>
            <th class="table-header">Phone</th>
            <th class="table-header">Email</th>
            <th class="table-header text-right">Tags</th>
            <th class="table-header"></th>
        </tr></thead>
        <tbody class="divide-y divide-gray-100">
        @forelse($customers as $customer)
        <tr class="hover:bg-gray-50">
            <td class="table-cell"><a href="{{ route('customers.show', $customer) }}" class="text-green-700 hover:underline font-medium">{{ $customer->full_name }}</a></td>
            <td class="table-cell text-gray-600">{{ $customer->phone ?? '—' }}</td>
            <td class="table-cell text-gray-600">{{ $customer->email ?? '—' }}</td>
            <td class="table-cell text-right">{{ $customer->treeTags->count() }}</td>
            <td class="table-cell text-right"><a href="{{ route('customers.edit', $customer) }}" class="btn-secondary btn-sm">Edit</a></td>
        </tr>
        @empty
        <tr><td colspan="5" class="table-cell text-center text-gray-400 py-8">No customers found.</td></tr>
        @endforelse
        </tbody>
    </table>
    <div class="px-4 py-3 border-t">{{ $customers->withQueryString()->links() }}</div>
</div>
@endsection
