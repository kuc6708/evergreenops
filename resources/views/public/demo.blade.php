@extends('layouts.public')
@section('content')
<section class="py-20 px-4">
    <div class="mx-auto max-w-lg text-center">
        <h1 class="text-4xl font-bold text-gray-900 mb-4">Try the Demo</h1>
        <p class="text-gray-600 mb-8">Log in as Pine Ridge Christmas Trees — a fully seeded demo farm with fields, inventory, tagged trees, sales, and tasks.</p>
        @if(session('error'))<div class="bg-red-50 border border-red-200 rounded p-4 mb-6 text-red-700 text-sm">{{ session('error') }}</div>@endif
        <div class="bg-white rounded-xl shadow p-8 border border-gray-200 text-left mb-6">
            <div class="mb-4">
                <p class="text-sm text-gray-500 mb-1">Demo login</p>
                <p class="font-mono text-sm">demo@evergreenops.test</p>
                <p class="font-mono text-sm">password</p>
            </div>
            <p class="text-sm text-gray-500">The demo includes: 6 fields, 8 tree species, 500+ inventory records, 40 tagged trees, 50 sales, and 10 tasks.</p>
        </div>
        <form method="POST" action="{{ route('demo.login') }}">
            @csrf
            <button type="submit" class="w-full bg-green-700 text-white py-3 rounded-lg font-bold text-lg hover:bg-green-800">Enter Demo Farm</button>
        </form>
        <p class="mt-4 text-sm text-gray-500">Or <a href="{{ route('login') }}" class="text-green-700 hover:underline">log in</a> to your own account.</p>
    </div>
</section>
@endsection
