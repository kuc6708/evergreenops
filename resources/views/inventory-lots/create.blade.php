@extends('layouts.app')
@section('content')
<div class="max-w-xl">
    <h1 class="text-2xl font-bold mb-6">Add Inventory Lot</h1>
    <div class="card">
        <form method="POST" action="{{ route('inventory-lots.store') }}" class="space-y-4">
            @csrf
            <div><label class="label">Field *</label><select name="field_id" class="input" required><option value="">Select field</option>@foreach($fields as $f)<option value="{{ $f->id }}" {{ old('field_id', request('field_id')) == $f->id ? 'selected' : '' }}>{{ $f->name }}</option>@endforeach</select></div>
            <div><label class="label">Species *</label><select name="tree_species_id" class="input" required><option value="">Select species</option>@foreach($species as $sp)<option value="{{ $sp->id }}" {{ old('tree_species_id') == $sp->id ? 'selected' : '' }}>{{ $sp->common_name }}</option>@endforeach</select></div>
            <div class="grid grid-cols-2 gap-4">
                <div><label class="label">Size Class *</label><select name="size_class" class="input" required>@foreach($sizeClasses as $k => $v)<option value="{{ $k }}" {{ old('size_class') === $k ? 'selected' : '' }}>{{ $v }}</option>@endforeach</select></div>
                <div><label class="label">Grade</label><select name="grade" class="input"><option value="standard">Standard</option><option value="premium">Premium</option><option value="economy">Economy</option><option value="cull">Cull</option></select></div>
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div><label class="label">Count Available *</label><input type="number" name="count_available" value="{{ old('count_available', 0) }}" class="input" min="0" required></div>
                <div><label class="label">Estimated Price</label><input type="number" name="estimated_price" value="{{ old('estimated_price') }}" class="input" step="0.01" min="0"></div>
            </div>
            <div><label class="label">Planting Year</label><input type="number" name="planting_year" value="{{ old('planting_year') }}" class="input" min="1900" max="2100"></div>
            <div><label class="label">Notes</label><textarea name="notes" rows="2" class="input">{{ old('notes') }}</textarea></div>
            <div class="flex gap-3 pt-2"><button type="submit" class="btn-primary">Create Lot</button><a href="{{ route('inventory-lots.index') }}" class="btn-secondary">Cancel</a></div>
        </form>
    </div>
</div>
@endsection
