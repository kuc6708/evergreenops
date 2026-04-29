<!DOCTYPE html>
<html lang="en" class="h-full bg-gray-50">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ isset($title) ? $title . ' — ' : '' }}EvergreenOps</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="h-full" x-data>
<div class="min-h-full">

    {{-- Nav --}}
    <nav class="bg-green-800 shadow-lg">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="flex h-16 items-center justify-between">
                <div class="flex items-center gap-8">
                    <a href="{{ route('dashboard') }}" class="text-white font-bold text-lg tracking-tight flex items-center gap-2">
                        🌲 EvergreenOps
                    </a>
                    @if(isset($currentFarm))
                    <div class="hidden md:flex items-center gap-1">
                        <a href="{{ route('dashboard') }}" class="nav-link">Dashboard</a>
                        <a href="{{ route('fields.index') }}" class="nav-link">Fields</a>
                        <a href="{{ route('inventory-lots.index') }}" class="nav-link">Inventory</a>
                        <a href="{{ route('tree-tags.index') }}" class="nav-link">Tags</a>
                        <a href="{{ route('customers.index') }}" class="nav-link">Customers</a>
                        <a href="{{ route('sales.checkout') }}" class="nav-link">Checkout</a>
                        <a href="{{ route('tasks.index') }}" class="nav-link">Tasks</a>
                        <div class="relative" x-data="{ open: false }">
                            <button @click="open = !open" class="nav-link flex items-center gap-1">
                                Reports <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                            </button>
                            <div x-show="open" @click.away="open=false" class="absolute top-full left-0 mt-1 w-52 bg-white rounded shadow-lg z-50 py-1">
                                <a href="{{ route('reports.inventoryByField') }}" class="dropdown-item">Inventory by Field</a>
                                <a href="{{ route('reports.inventoryBySpecies') }}" class="dropdown-item">Inventory by Species</a>
                                <a href="{{ route('reports.salesByDay') }}" class="dropdown-item">Sales by Day</a>
                                <a href="{{ route('reports.reservedTrees') }}" class="dropdown-item">Reserved Trees</a>
                                <a href="{{ route('reports.lowInventory') }}" class="dropdown-item">Low Inventory</a>
                            </div>
                        </div>
                    </div>
                    @endif
                </div>
                <div class="flex items-center gap-4">
                    @if(isset($currentFarm))
                    <span class="text-green-200 text-sm hidden md:block">{{ $currentFarm->name }}</span>
                    @endif
                    <div class="relative" x-data="{ open: false }">
                        <button @click="open = !open" class="text-white text-sm flex items-center gap-1">
                            {{ Auth::user()->name }}
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                        </button>
                        <div x-show="open" @click.away="open=false" class="absolute right-0 top-full mt-1 w-44 bg-white rounded shadow-lg z-50 py-1">
                            <a href="{{ route('profile.edit') }}" class="dropdown-item">Profile</a>
                            <a href="{{ route('farms.index') }}" class="dropdown-item">My Farms</a>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="dropdown-item w-full text-left text-red-600">Logout</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </nav>

    {{-- Flash --}}
    @if(session('success'))
    <div class="bg-green-50 border-l-4 border-green-400 p-4 mx-auto max-w-7xl mt-4 rounded">
        <p class="text-green-800 text-sm">{{ session('success') }}</p>
    </div>
    @endif
    @if(session('error'))
    <div class="bg-red-50 border-l-4 border-red-400 p-4 mx-auto max-w-7xl mt-4 rounded">
        <p class="text-red-800 text-sm">{{ session('error') }}</p>
    </div>
    @endif
    @if($errors->any())
    <div class="bg-red-50 border-l-4 border-red-400 p-4 mx-auto max-w-7xl mt-4 rounded">
        <ul class="list-disc list-inside text-red-800 text-sm">
            @foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach
        </ul>
    </div>
    @endif

    {{-- Page --}}
    <main class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 py-8">
        @yield('content')
    </main>

</div>
<style>
.nav-link { @apply text-green-100 hover:text-white px-3 py-2 rounded text-sm font-medium transition-colors; }
.dropdown-item { @apply block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100; }
.btn { @apply inline-flex items-center gap-1.5 px-4 py-2 rounded font-medium text-sm transition-colors cursor-pointer; }
.btn-primary { @apply btn bg-green-700 text-white hover:bg-green-800; }
.btn-secondary { @apply btn bg-white text-gray-700 border border-gray-300 hover:bg-gray-50; }
.btn-danger { @apply btn bg-red-600 text-white hover:bg-red-700; }
.btn-sm { @apply px-3 py-1 text-xs; }
.card { @apply bg-white rounded-lg shadow-sm border border-gray-200 p-6; }
.label { @apply block text-sm font-medium text-gray-700 mb-1; }
.input { @apply mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-green-500 focus:ring-green-500 sm:text-sm; }
.table-header { @apply px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider; }
.table-cell { @apply px-4 py-3 text-sm text-gray-900; }
.badge { @apply inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium; }
.badge-green { @apply badge bg-green-100 text-green-800; }
.badge-yellow { @apply badge bg-yellow-100 text-yellow-800; }
.badge-red { @apply badge bg-red-100 text-red-800; }
.badge-gray { @apply badge bg-gray-100 text-gray-800; }
.badge-blue { @apply badge bg-blue-100 text-blue-800; }
</style>
</body>
</html>
