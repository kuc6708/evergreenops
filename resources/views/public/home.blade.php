@extends('layouts.public')
@section('content')

{{-- Hero --}}
<section class="bg-gradient-to-b from-green-900 to-green-700 text-white py-24 px-4">
    <div class="mx-auto max-w-4xl text-center">
        <h1 class="text-4xl md:text-5xl font-bold leading-tight mb-6">
            Run your Christmas tree farm from one seasonal command center.
        </h1>
        <p class="text-xl text-green-100 mb-10 max-w-2xl mx-auto">
            EvergreenOps helps choose-and-cut and retail tree farms track field inventory, tagged trees, customer reservations, seasonal sales, and next year's planting needs.
        </p>
        <div class="flex flex-col sm:flex-row gap-4 justify-center">
            <a href="{{ route('public.demo') }}" class="bg-white text-green-800 px-8 py-3 rounded-lg font-bold text-lg hover:bg-green-50 transition">View Demo</a>
            <a href="{{ route('register') }}" class="border-2 border-white text-white px-8 py-3 rounded-lg font-bold text-lg hover:bg-green-800 transition">Request Early Access</a>
        </div>
    </div>
</section>

{{-- Trust strip --}}
<section class="bg-green-50 py-8 border-y border-green-100">
    <div class="mx-auto max-w-5xl px-4">
        <p class="text-center text-sm text-green-700 font-semibold mb-4">Built for:</p>
        <div class="flex flex-wrap justify-center gap-8 text-gray-600 text-sm">
            <span>🌲 Choose-and-cut farms</span>
            <span>🌲 Pre-cut tree lots</span>
            <span>🌿 Wreath and greenery sales</span>
            <span>🎄 Seasonal farm retail</span>
        </div>
    </div>
</section>

{{-- Pain points --}}
<section class="py-20 px-4">
    <div class="mx-auto max-w-5xl">
        <h2 class="text-3xl font-bold text-center text-gray-900 mb-12">Stop managing your season with paper and spreadsheets.</h2>
        <div class="grid md:grid-cols-2 gap-8">
            <div class="p-6 rounded-xl border border-gray-200">
                <div class="text-3xl mb-3">📋</div>
                <h3 class="font-bold text-lg mb-2">Stop guessing what's left in the field</h3>
                <p class="text-gray-600">Track sellable trees by field, species, size, and grade — updated in real time as trees are reserved and sold.</p>
            </div>
            <div class="p-6 rounded-xl border border-gray-200">
                <div class="text-3xl mb-3">🏷️</div>
                <h3 class="font-bold text-lg mb-2">Know which trees are tagged or reserved</h3>
                <p class="text-gray-600">Manage customer tags, deposits, pickup notes, and sold status with a simple tag number lookup.</p>
            </div>
            <div class="p-6 rounded-xl border border-gray-200">
                <div class="text-3xl mb-3">📊</div>
                <h3 class="font-bold text-lg mb-2">See your season in real time</h3>
                <p class="text-gray-600">Track trees sold today, weekend revenue, low inventory alerts, and top-selling sizes — all on one dashboard.</p>
            </div>
            <div class="p-6 rounded-xl border border-gray-200">
                <div class="text-3xl mb-3">🌱</div>
                <h3 class="font-bold text-lg mb-2">Plan next year with actual data</h3>
                <p class="text-gray-600">Use sell-through by species and size class to guide planting decisions and pricing for next season.</p>
            </div>
        </div>
    </div>
</section>

{{-- Features --}}
<section id="features" class="bg-gray-50 py-20 px-4">
    <div class="mx-auto max-w-6xl">
        <h2 class="text-3xl font-bold text-center text-gray-900 mb-12">Everything you need for the season</h2>
        <div class="grid md:grid-cols-3 gap-6">
            @foreach([
                ['🗺️','Field Inventory','Organize fields and blocks by species, size class, grade, and estimated value.'],
                ['🏷️','Tag Reservations','Create numbered tags, connect them to customers, and track reserved/sold/cancelled status.'],
                ['🛒','POS-Lite Sales','Record tree, wreath, garland, stand, delivery, parking, and hayride sales fast.'],
                ['📈','Seasonal Dashboard','See revenue, inventory, sold trees, reserved trees, and low-stock alerts at a glance.'],
                ['📄','Reports','Inventory by field, sales by day, reserved tree list, and low inventory report.'],
                ['✅','Farm Tasks','Schedule shearing, mowing, spraying, planting, tagging, harvest, repairs, and staffing.'],
            ] as [$icon, $title, $desc])
            <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100">
                <div class="text-3xl mb-3">{{ $icon }}</div>
                <h3 class="font-bold text-lg mb-2">{{ $title }}</h3>
                <p class="text-gray-600 text-sm">{{ $desc }}</p>
            </div>
            @endforeach
        </div>
    </div>
</section>

{{-- Demo CTA --}}
<section class="py-20 px-4 text-center">
    <div class="mx-auto max-w-2xl">
        <h2 class="text-3xl font-bold text-gray-900 mb-4">Make this season easier to manage.</h2>
        <p class="text-gray-600 mb-8">Try the demo with Pine Ridge Christmas Trees — 6 fields, 8 species, pre-loaded seasonal data.</p>
        <div class="flex flex-col sm:flex-row gap-4 justify-center">
            <a href="{{ route('public.demo') }}" class="bg-green-700 text-white px-8 py-3 rounded-lg font-bold hover:bg-green-800">View Demo</a>
            <a href="{{ route('register') }}" class="border border-gray-300 text-gray-700 px-8 py-3 rounded-lg font-bold hover:bg-gray-50">Request Early Access</a>
        </div>
    </div>
</section>

@endsection
