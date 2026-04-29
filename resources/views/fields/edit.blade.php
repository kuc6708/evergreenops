@extends('layouts.app')
@section('content')
<div class="max-w-xl">
    <h1 class="text-2xl font-bold text-gray-900 mb-6">Edit Field: {{ $field->name }}</h1>
    <div class="card">
        <form method="POST" action="{{ route('fields.update', $field) }}" class="space-y-4">
            @csrf @method('PUT')
            <div>
                <label class="label">Field Name *</label>
                <input type="text" name="name" value="{{ old('name', $field->name) }}" class="input" required>
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="label">Code</label>
                    <input type="text" name="code" value="{{ old('code', $field->code) }}" class="input">
                </div>
                <div>
                    <label class="label">Acres</label>
                    <input type="number" name="acres" value="{{ old('acres', $field->acres) }}" class="input" step="0.01" min="0">
                </div>
            </div>
            <div>
                <label class="label">Status</label>
                <select name="status" class="input">
                    @foreach(['active','resting','harvested','inactive'] as $s)
                    <option value="{{ $s }}" {{ old('status', $field->status) === $s ? 'selected' : '' }}>{{ ucfirst($s) }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="label">Notes</label>
                <textarea name="notes" rows="3" class="input">{{ old('notes', $field->notes) }}</textarea>
            </div>
            <div class="flex gap-3 pt-2">
                <button type="submit" class="btn-primary">Save Changes</button>
                <a href="{{ route('fields.show', $field) }}" class="btn-secondary">Cancel</a>
                <form method="POST" action="{{ route('fields.destroy', $field) }}" class="ml-auto" onsubmit="return confirm('Delete this field?')">
                    @csrf @method('DELETE')
                    <button type="submit" class="btn-danger">Delete</button>
                </form>
            </div>
        </form>
    </div>
</div>
@endsection
