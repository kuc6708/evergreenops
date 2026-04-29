@extends('layouts.app')
@section('content')
<div class="max-w-xl">
    <h1 class="text-2xl font-bold mb-6">Farm Settings</h1>
    <div class="card">
        <form method="POST" action="{{ route('farms.update', $farm) }}" class="space-y-4">
            @csrf @method('PUT')
            <div><label class="label">Farm Name *</label><input type="text" name="name" value="{{ old('name', $farm->name) }}" class="input" required></div>
            <div class="grid grid-cols-2 gap-4">
                <div><label class="label">Phone</label><input type="tel" name="phone" value="{{ old('phone', $farm->phone) }}" class="input"></div>
                <div><label class="label">Email</label><input type="email" name="email" value="{{ old('email', $farm->email) }}" class="input"></div>
            </div>
            <div><label class="label">Address</label><input type="text" name="address" value="{{ old('address', $farm->address) }}" class="input"></div>
            <div class="grid grid-cols-3 gap-3">
                <div class="col-span-1"><label class="label">City</label><input type="text" name="city" value="{{ old('city', $farm->city) }}" class="input"></div>
                <div><label class="label">State</label><input type="text" name="state" value="{{ old('state', $farm->state) }}" class="input" maxlength="2"></div>
                <div><label class="label">Zip</label><input type="text" name="zip" value="{{ old('zip', $farm->zip) }}" class="input"></div>
            </div>
            <div><label class="label">Sales Tax Rate (%)</label><input type="number" name="sales_tax_rate" value="{{ old('sales_tax_rate', $farm->sales_tax_rate) }}" class="input" step="0.001"></div>
            <div class="grid grid-cols-2 gap-4">
                <div><label class="label">Season Start</label><input type="date" name="season_start_date" value="{{ old('season_start_date', $farm->season_start_date?->format('Y-m-d')) }}" class="input"></div>
                <div><label class="label">Season End</label><input type="date" name="season_end_date" value="{{ old('season_end_date', $farm->season_end_date?->format('Y-m-d')) }}" class="input"></div>
            </div>
            <div><label class="flex items-center gap-2"><input type="checkbox" name="default_reduce_inventory_on_reservation" value="1" {{ old('default_reduce_inventory_on_reservation', $farm->default_reduce_inventory_on_reservation) ? 'checked' : '' }}> <span class="text-sm">Reduce inventory when tree is reserved</span></label></div>
            <div class="flex gap-3 pt-2"><button type="submit" class="btn-primary">Save Settings</button><a href="{{ route('farms.show', $farm) }}" class="btn-secondary">Cancel</a></div>
        </form>
    </div>
</div>
@endsection
