@extends('layouts.public')
@section('content')
<section class="py-20 px-4">
    <div class="mx-auto max-w-5xl">
        <h1 class="text-4xl font-bold text-center text-gray-900 mb-4">Simple seasonal pricing</h1>
        <p class="text-center text-gray-600 mb-12">Pay per season. No monthly subscription required.</p>
        <div class="grid md:grid-cols-3 gap-8">
            @foreach([
                ['Starter','$199','season','For small farms getting organized.',['Fields & inventory','Tree tags','Basic sales','Reports'],'#'],
                ['Farm','$399','season','For active retail farms.',['Everything in Starter','Customers & reservations','POS-lite checkout','Tasks','Advanced reports'],'#'],
                ['Pro','$799','season','For larger farms and multiple lots.',['Everything in Farm','Staff roles','Multi-location','Imports/exports','Priority support'],'#'],
            ] as [$name,$price,$unit,$desc,$features,$cta])
            <div class="bg-white rounded-xl border {{ $name === 'Farm' ? 'border-green-500 shadow-lg ring-2 ring-green-200' : 'border-gray-200' }} p-8">
                @if($name === 'Farm')<div class="text-xs text-green-700 font-semibold mb-2 uppercase">Most Popular</div>@endif
                <h2 class="text-xl font-bold text-gray-900 mb-1">{{ $name }}</h2>
                <div class="text-4xl font-bold text-gray-900 mb-1">{{ $price }}<span class="text-lg font-normal text-gray-500"> / {{ $unit }}</span></div>
                <p class="text-gray-600 text-sm mb-6">{{ $desc }}</p>
                <ul class="space-y-2 mb-8">
                    @foreach($features as $f)
                    <li class="flex items-start gap-2 text-sm text-gray-700"><span class="text-green-600 mt-0.5">✓</span>{{ $f }}</li>
                    @endforeach
                </ul>
                <a href="{{ route('register') }}" class="block text-center bg-green-700 text-white py-2 rounded font-medium hover:bg-green-800">Get Started</a>
            </div>
            @endforeach
        </div>
    </div>
</section>
@endsection
