<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ isset($title) ? $title . ' — ' : '' }}EvergreenOps</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-white" x-data>

<header class="bg-white border-b border-gray-100 sticky top-0 z-40">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="flex h-16 items-center justify-between">
            <a href="{{ route('public.home') }}" class="text-green-800 font-bold text-xl flex items-center gap-2">
                🌲 EvergreenOps
            </a>
            <nav class="hidden md:flex items-center gap-6 text-sm text-gray-600">
                <a href="{{ route('public.home') }}#features" class="hover:text-green-700">Features</a>
                <a href="{{ route('public.pricing') }}" class="hover:text-green-700">Pricing</a>
                <a href="{{ route('public.demo') }}" class="hover:text-green-700">Demo</a>
                <a href="{{ route('login') }}" class="hover:text-green-700">Login</a>
                <a href="{{ route('public.demo') }}" class="bg-green-700 text-white px-4 py-2 rounded font-medium hover:bg-green-800">View Demo</a>
            </nav>
        </div>
    </div>
</header>

@yield('content')

<footer class="bg-gray-900 text-gray-400 mt-24">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 py-12 grid grid-cols-2 md:grid-cols-4 gap-8">
        <div>
            <div class="text-white font-bold mb-3">🌲 EvergreenOps</div>
            <p class="text-sm">Seasonal farm management software built for Christmas tree farms.</p>
        </div>
        <div>
            <div class="text-white font-semibold mb-3 text-sm">Product</div>
            <ul class="space-y-2 text-sm">
                <li><a href="{{ route('public.home') }}#features" class="hover:text-white">Features</a></li>
                <li><a href="{{ route('public.pricing') }}" class="hover:text-white">Pricing</a></li>
                <li><a href="{{ route('public.demo') }}" class="hover:text-white">Demo</a></li>
            </ul>
        </div>
        <div>
            <div class="text-white font-semibold mb-3 text-sm">Resources</div>
            <ul class="space-y-2 text-sm">
                <li><a href="#" class="hover:text-white">Documentation</a></li>
                <li><a href="#" class="hover:text-white">Support</a></li>
            </ul>
        </div>
        <div>
            <div class="text-white font-semibold mb-3 text-sm">Contact</div>
            <p class="text-sm">hello@evergreenops.com</p>
        </div>
    </div>
    <div class="border-t border-gray-800 py-4 text-center text-xs">
        &copy; {{ date('Y') }} EvergreenOps. All rights reserved.
    </div>
</footer>

</body>
</html>
