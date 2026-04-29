@extends('layouts.app')
@section('content')
<div class="max-w-xl">
    <h1 class="text-2xl font-bold mb-6">Edit: {{ $customer->full_name }}</h1>
    <div class="card">
        <form method="POST" action="{{ route('customers.update', $customer) }}" class="space-y-4">
            @csrf @method('PUT')
            <div class="grid grid-cols-2 gap-4">
                <div><label class="label">First Name</label><input type="text" name="first_name" value="{{ old('first_name', $customer->first_name) }}" class="input"></div>
                <div><label class="label">Last Name</label><input type="text" name="last_name" value="{{ old('last_name', $customer->last_name) }}" class="input"></div>
            </div>
            <div><label class="label">Phone</label><input type="tel" name="phone" value="{{ old('phone', $customer->phone) }}" class="input"></div>
            <div><label class="label">Email</label><input type="email" name="email" value="{{ old('email', $customer->email) }}" class="input"></div>
            <div><label class="label">Notes</label><textarea name="notes" rows="2" class="input">{{ old('notes', $customer->notes) }}</textarea></div>
            <div class="flex gap-3 pt-2">
                <button type="submit" class="btn-primary">Save</button>
                <a href="{{ route('customers.show', $customer) }}" class="btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection
