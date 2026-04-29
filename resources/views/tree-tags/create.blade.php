@extends('layouts.app')
@section('content')
<div class="max-w-xl">
    <h1 class="text-2xl font-bold mb-6">Add Tree Tag</h1>
    <div class="card">
        <form method="POST" action="{{ route('tree-tags.store') }}" class="space-y-4">
            @csrf
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="label">Tag Number *</label>
                    <input type="text" name="tag_number" value="{{ old('tag_number') }}" class="input" required>
                </div>
                <div>
                    <label class="label">Price *</label>
                    <input type="number" name="price" value="{{ old('price') }}" class="input" step="0.01" min="0" required>
                </div>
            </div>
            <div>
                <label class="label">Field *</label>
                <select name="field_id" class="input" required>
                    <option value="">Select field</option>
                    @foreach($fields as $f)
                    <option value="{{ $f->id }}" {{ old('field_id', request('field_id')) == $f->id ? 'selected' : '' }}>{{ $f->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="label">Species *</label>
                <select name="tree_species_id" class="input" required>
                    <option value="">Select species</option>
                    @foreach($species as $sp)
                    <option value="{{ $sp->id }}" {{ old('tree_species_id') == $sp->id ? 'selected' : '' }}>{{ $sp->common_name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="label">Size (feet)</label>
                <input type="number" name="size_feet" value="{{ old('size_feet') }}" class="input" step="0.5" min="0">
            </div>
            <div>
                <label class="label">Notes</label>
                <textarea name="notes" rows="2" class="input">{{ old('notes') }}</textarea>
            </div>
            <div class="flex gap-3 pt-2">
                <button type="submit" class="btn-primary">Create Tag</button>
                <a href="{{ route('tree-tags.index') }}" class="btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection
