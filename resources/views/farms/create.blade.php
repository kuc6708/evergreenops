@extends('layouts.app')
@section('content')
<div class="max-w-xl">
    <h1 class="text-2xl font-bold mb-6">Create Farm</h1>
    <div class="card">
        <form method="POST" action="{{ route('farms.store') }}" class="space-y-4">
            @csrf
            <div><label class="label">Farm Name *</label><input type="text" name="name" value="{{ old('name') }}" class="input" required></div>
            <div class="grid grid-cols-2 gap-4">
                <div><label class="label">Phone</label><input type="tel" name="phone" value="{{ old('phone') }}" class="input"></div>
                <div><label class="label">Email</label><input type="email" name="email" value="{{ old('email') }}" class="input"></div>
            </div>
            <div><label class="label">Address</label><input type="text" name="address" value="{{ old('address') }}" class="input"></div>
            <div class="grid grid-cols-3 gap-3">
                <div class="col-span-1"><label class="label">City</label><input type="text" name="city" value="{{ old('city') }}" class="input"></div>
                <div><label class="label">State</label><input type="text" name="state" value="{{ old('state') }}" class="input" maxlength="2"></div>
                <div><label class="label">Zip</label><input type="text" name="zip" value="{{ old('zip') }}" class="input"></div>
            </div>
            <div><label class="label">Sales Tax Rate (%)</label><input type="number" name="sales_tax_rate" value="{{ old('sales_tax_rate', 0) }}" class="input" step="0.001" min="0"></div>
            <div class="flex gap-3 pt-2"><button type="submit" class="btn-primary">Create Farm</button><a href="{{ route('farms.index') }}" class="btn-secondary">Cancel</a></div>
        </form>
    </div>
</div>
@endsection
