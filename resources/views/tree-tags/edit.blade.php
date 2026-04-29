@extends('layouts.app')
@section('content')
<div class="max-w-xl">
    <h1 class="text-2xl font-bold mb-6">Edit Tag #{{ $treeTag->tag_number }}</h1>
    <div class="card">
        <form method="POST" action="{{ route('tree-tags.update', $treeTag) }}" class="space-y-4">
            @csrf @method('PUT')
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="label">Tag Number *</label>
                    <input type="text" name="tag_number" value="{{ old('tag_number', $treeTag->tag_number) }}" class="input" required>
                </div>
                <div>
                    <label class="label">Price *</label>
                    <input type="number" name="price" value="{{ old('price', $treeTag->price) }}" class="input" step="0.01" required>
                </div>
            </div>
            <div>
                <label class="label">Field *</label>
                <select name="field_id" class="input" required>
                    @foreach($fields as $f)
                    <option value="{{ $f->id }}" {{ old('field_id', $treeTag->field_id) == $f->id ? 'selected' : '' }}>{{ $f->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="label">Species *</label>
                <select name="tree_species_id" class="input" required>
                    @foreach($species as $sp)
                    <option value="{{ $sp->id }}" {{ old('tree_species_id', $treeTag->tree_species_id) == $sp->id ? 'selected' : '' }}>{{ $sp->common_name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="label">Size (feet)</label>
                <input type="number" name="size_feet" value="{{ old('size_feet', $treeTag->size_feet) }}" class="input" step="0.5">
            </div>
            <div>
                <label class="label">Notes</label>
                <textarea name="notes" rows="2" class="input">{{ old('notes', $treeTag->notes) }}</textarea>
            </div>
            <div class="flex gap-3 pt-2">
                <button type="submit" class="btn-primary">Save</button>
                <a href="{{ route('tree-tags.show', $treeTag) }}" class="btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection
