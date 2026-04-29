@extends('layouts.app')
@section('content')
<div class="flex items-center justify-between mb-6">
    <h1 class="text-2xl font-bold">Expenses</h1>
    <a href="{{ route('expenses.create') }}" class="btn-primary">+ Add Expense</a>
</div>
<div class="card overflow-hidden p-0">
    <table class="w-full">
        <thead class="bg-gray-50 border-b"><tr>
            <th class="table-header">Date</th><th class="table-header">Category</th><th class="table-header">Description</th>
            <th class="table-header">Vendor</th><th class="table-header">Field</th><th class="table-header text-right">Amount</th><th class="table-header"></th>
        </tr></thead>
        <tbody class="divide-y divide-gray-100">
        @forelse($expenses as $exp)
        <tr class="hover:bg-gray-50">
            <td class="table-cell text-gray-500">{{ $exp->expense_date->format('M j, Y') }}</td>
            <td class="table-cell"><span class="badge-gray">{{ $exp->category }}</span></td>
            <td class="table-cell">{{ $exp->description }}</td>
            <td class="table-cell text-gray-500">{{ $exp->vendor ?? '—' }}</td>
            <td class="table-cell text-gray-500">{{ $exp->field?->name ?? '—' }}</td>
            <td class="table-cell text-right font-medium">${{ number_format($exp->amount, 2) }}</td>
            <td class="table-cell"><a href="{{ route('expenses.edit', $exp) }}" class="btn-secondary btn-sm">Edit</a></td>
        </tr>
        @empty
        <tr><td colspan="7" class="table-cell text-center text-gray-400 py-8">No expenses recorded.</td></tr>
        @endforelse
        </tbody>
    </table>
    <div class="px-4 py-3 border-t">{{ $expenses->links() }}</div>
</div>
@endsection
