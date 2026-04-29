@extends('layouts.app')
@section('content')
<div class="max-w-xl">
    <h1 class="text-2xl font-bold mb-6">Add Product</h1>
    <div class="card">
        <form method="POST" action="{{ route('products.store') }}" class="space-y-4">
            @csrf
            <div><label class="label">Name *</label><input type="text" name="name" value="{{ old('name') }}" class="input" required></div>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="label">Type *</label>
                    <select name="type" class="input" required>
                        @foreach(['wreath','garland','stand','ornament','food','delivery','parking','hayride','other'] as $t)
                        <option value="{{ $t }}" {{ old('type') === $t ? 'selected' : '' }}>{{ ucfirst($t) }}</option>
                        @endforeach
                    </select>
                </div>
                <div><label class="label">Price *</label><input type="number" name="unit_price" value="{{ old('unit_price') }}" class="input" step="0.01" min="0" required></div>
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div><label class="label">Qty On Hand</label><input type="number" name="quantity_on_hand" value="{{ old('quantity_on_hand', 0) }}" class="input" min="0"></div>
                <div><label class="label">Low Stock Alert</label><input type="number" name="low_stock_threshold" value="{{ old('low_stock_threshold', 0) }}" class="input" min="0"></div>
            </div>
            <div><label class="flex items-center gap-2"><input type="checkbox" name="active" value="1" {{ old('active', true) ? 'checked' : '' }}> <span class="text-sm">Active</span></label></div>
            <div class="flex gap-3 pt-2"><button type="submit" class="btn-primary">Create Product</button><a href="{{ route('products.index') }}" class="btn-secondary">Cancel</a></div>
        </form>
    </div>
</div>
@endsection
