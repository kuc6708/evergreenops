@extends('layouts.app')
@section('content')
<div class="max-w-xl">
    <h1 class="text-2xl font-bold mb-6">Add Customer</h1>
    <div class="card">
        <form method="POST" action="{{ route('customers.store') }}" class="space-y-4">
            @csrf
            <div class="grid grid-cols-2 gap-4">
                <div><label class="label">First Name</label><input type="text" name="first_name" value="{{ old('first_name') }}" class="input"></div>
                <div><label class="label">Last Name</label><input type="text" name="last_name" value="{{ old('last_name') }}" class="input"></div>
            </div>
            <div><label class="label">Phone</label><input type="tel" name="phone" value="{{ old('phone') }}" class="input"></div>
            <div><label class="label">Email</label><input type="email" name="email" value="{{ old('email') }}" class="input"></div>
            <div><label class="label">Address</label><input type="text" name="address" value="{{ old('address') }}" class="input"></div>
            <div class="grid grid-cols-3 gap-3">
                <div class="col-span-1"><label class="label">City</label><input type="text" name="city" value="{{ old('city') }}" class="input"></div>
                <div><label class="label">State</label><input type="text" name="state" value="{{ old('state') }}" class="input" maxlength="2"></div>
                <div><label class="label">Zip</label><input type="text" name="zip" value="{{ old('zip') }}" class="input"></div>
            </div>
            <div><label class="flex items-center gap-2 cursor-pointer"><input type="checkbox" name="marketing_opt_in" value="1" {{ old('marketing_opt_in') ? 'checked' : '' }}> <span class="text-sm">Marketing opt-in</span></label></div>
            <div><label class="label">Notes</label><textarea name="notes" rows="2" class="input">{{ old('notes') }}</textarea></div>
            <div class="flex gap-3 pt-2">
                <button type="submit" class="btn-primary">Create Customer</button>
                <a href="{{ route('customers.index') }}" class="btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection
