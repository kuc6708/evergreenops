@extends('layouts.app')
@section('content')
<div class="max-w-xl">
    <h1 class="text-2xl font-bold mb-6">Edit Inventory Lot</h1>
    <div class="card">
        <form method="POST" action="{{ route('inventory-lots.update', $inventoryLot) }}" class="space-y-4">
            @csrf @method('PUT')
            <div><label class="label">Field *</label><select name="field_id" class="input" required>@foreach($fields as $f)<option value="{{ $f->id }}" {{ old('field_id', $inventoryLot->field_id) == $f->id ? 'selected' : '' }}>{{ $f->name }}</option>@endforeach</select></div>
            <div><label class="label">Species *</label><select name="tree_species_id" class="input" required>@foreach($species as $sp)<option value="{{ $sp->id }}" {{ old('tree_species_id', $inventoryLot->tree_species_id) == $sp->id ? 'selected' : '' }}>{{ $sp->common_name }}</option>@endforeach</select></div>
            <div class="grid grid-cols-2 gap-4">
                <div><label class="label">Size Class *</label><select name="size_class" class="input" required>@foreach($sizeClasses as $k => $v)<option value="{{ $k }}" {{ old('size_class', $inventoryLot->size_class) === $k ? 'selected' : '' }}>{{ $v }}</option>@endforeach</select></div>
                <div><label class="label">Grade</label><select name="grade" class="input">@foreach(['premium','standard','economy','cull'] as $g)<option value="{{ $g }}" {{ old('grade', $inventoryLot->grade) === $g ? 'selected' : '' }}>{{ ucfirst($g) }}</option>@endforeach</select></div>
            </div>
            <div class="grid grid-cols-3 gap-3">
                <div><label class="label">Available</label><input type="number" name="count_available" value="{{ old('count_available', $inventoryLot->count_available) }}" class="input" min="0"></div>
                <div><label class="label">Reserved</label><input type="number" name="count_reserved" value="{{ old('count_reserved', $inventoryLot->count_reserved) }}" class="input" min="0"></div>
                <div><label class="label">Sold</label><input type="number" name="count_sold" value="{{ old('count_sold', $inventoryLot->count_sold) }}" class="input" min="0"></div>
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div><label class="label">Estimated Price</label><input type="number" name="estimated_price" value="{{ old('estimated_price', $inventoryLot->estimated_price) }}" class="input" step="0.01"></div>
                <div><label class="label">Planting Year</label><input type="number" name="planting_year" value="{{ old('planting_year', $inventoryLot->planting_year) }}" class="input"></div>
            </div>
            <div><label class="label">Notes</label><textarea name="notes" rows="2" class="input">{{ old('notes', $inventoryLot->notes) }}</textarea></div>
            <div class="flex gap-3 pt-2"><button type="submit" class="btn-primary">Save</button><a href="{{ route('inventory-lots.index') }}" class="btn-secondary">Cancel</a></div>
        </form>
    </div>
</div>
@endsection
