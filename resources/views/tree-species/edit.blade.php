@extends('layouts.app')
@section('content')
<div class="max-w-xl">
    <h1 class="text-2xl font-bold mb-6">Edit: {{ $species->common_name }}</h1>
    <div class="card">
        <form method="POST" action="{{ route('tree-species.update', $species) }}" class="space-y-4">
            @csrf @method('PUT')
            <div><label class="label">Common Name *</label><input type="text" name="common_name" value="{{ old('common_name', $species->common_name) }}" class="input" required></div>
            <div><label class="label">Scientific Name</label><input type="text" name="scientific_name" value="{{ old('scientific_name', $species->scientific_name) }}" class="input"></div>
            <div><label class="label">Default Price</label><input type="number" name="default_price" value="{{ old('default_price', $species->default_price) }}" class="input" step="0.01"></div>
            <div><label class="flex items-center gap-2"><input type="checkbox" name="active" value="1" {{ old('active', $species->active) ? 'checked' : '' }}> <span class="text-sm">Active</span></label></div>
            <div class="flex gap-3 pt-2"><button type="submit" class="btn-primary">Save</button><a href="{{ route('tree-species.index') }}" class="btn-secondary">Cancel</a></div>
        </form>
    </div>
</div>
@endsection
