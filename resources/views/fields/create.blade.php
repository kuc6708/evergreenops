@extends('layouts.app')
@section('content')
<div class="max-w-xl">
    <h1 class="text-2xl font-bold text-gray-900 mb-6">Add Field</h1>
    <div class="card">
        <form method="POST" action="{{ route('fields.store') }}" class="space-y-4">
            @csrf
            <div>
                <label class="label">Field Name *</label>
                <input type="text" name="name" value="{{ old('name') }}" class="input" required>
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="label">Code / ID</label>
                    <input type="text" name="code" value="{{ old('code') }}" class="input" placeholder="e.g. NF-1">
                </div>
                <div>
                    <label class="label">Acres</label>
                    <input type="number" name="acres" value="{{ old('acres') }}" class="input" step="0.01" min="0">
                </div>
            </div>
            <div>
                <label class="label">Status *</label>
                <select name="status" class="input" required>
                    @foreach(['active','resting','harvested','inactive'] as $s)
                    <option value="{{ $s }}" {{ old('status','active') === $s ? 'selected' : '' }}>{{ ucfirst($s) }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="label">Notes</label>
                <textarea name="notes" rows="3" class="input">{{ old('notes') }}</textarea>
            </div>
            <div class="flex gap-3 pt-2">
                <button type="submit" class="btn-primary">Create Field</button>
                <a href="{{ route('fields.index') }}" class="btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection
