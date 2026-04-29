@extends('layouts.app')
@section('content')
<div class="max-w-xl">
    <h1 class="text-2xl font-bold mb-6">Add Expense</h1>
    <div class="card">
        <form method="POST" action="{{ route('expenses.store') }}" class="space-y-4">
            @csrf
            <div class="grid grid-cols-2 gap-4">
                <div><label class="label">Date *</label><input type="date" name="expense_date" value="{{ old('expense_date', today()->format('Y-m-d')) }}" class="input" required></div>
                <div><label class="label">Amount *</label><input type="number" name="amount" value="{{ old('amount') }}" class="input" step="0.01" min="0" required></div>
            </div>
            <div><label class="label">Category *</label><select name="category" class="input" required>@foreach(['labor','seedlings','equipment','fuel','supplies','marketing','insurance','taxes','repairs','other'] as $c)<option value="{{ $c }}" {{ old('category') === $c ? 'selected' : '' }}>{{ ucfirst($c) }}</option>@endforeach</select></div>
            <div><label class="label">Description *</label><input type="text" name="description" value="{{ old('description') }}" class="input" required></div>
            <div><label class="label">Vendor</label><input type="text" name="vendor" value="{{ old('vendor') }}" class="input"></div>
            <div><label class="label">Field (optional)</label><select name="field_id" class="input"><option value="">None</option>@foreach($fields as $f)<option value="{{ $f->id }}" {{ old('field_id') == $f->id ? 'selected' : '' }}>{{ $f->name }}</option>@endforeach</select></div>
            <div><label class="label">Notes</label><textarea name="notes" rows="2" class="input">{{ old('notes') }}</textarea></div>
            <div class="flex gap-3 pt-2"><button type="submit" class="btn-primary">Save Expense</button><a href="{{ route('expenses.index') }}" class="btn-secondary">Cancel</a></div>
        </form>
    </div>
</div>
@endsection
