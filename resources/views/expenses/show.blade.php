@extends('layouts.app')
@section('content')
<div class="max-w-xl">
    <div class="flex items-center justify-between mb-6">
        <h1 class="text-2xl font-bold">Expense</h1>
        <a href="{{ route('expenses.edit', $expense) }}" class="btn-secondary">Edit</a>
    </div>
    <div class="card space-y-2 text-sm">
        <div><span class="text-gray-500">Date:</span> {{ $expense->expense_date->format('M j, Y') }}</div>
        <div><span class="text-gray-500">Category:</span> {{ ucfirst($expense->category) }}</div>
        <div><span class="text-gray-500">Description:</span> {{ $expense->description }}</div>
        <div><span class="text-gray-500">Amount:</span> ${{ number_format($expense->amount, 2) }}</div>
    </div>
</div>
@endsection
