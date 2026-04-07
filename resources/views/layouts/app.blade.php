<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Transit Info System — @yield('title', 'Home')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-50 font-sans">

    {{-- Top Navbar --}}
    <header class="bg-white border-b border-gray-200 sticky top-0 z-30">
        <div class="max-w-7xl mx-auto px-6 py-3 flex items-center justify-between">
            <a href="{{ route('user.dashboard') }}" class="flex items-center gap-2.5">
                <div class="w-9 h-9 bg-[#1a2f4e] rounded-xl flex items-center justify-center text-white text-lg">📍</div>
                <span class="font-bold text-gray-800 text-sm">Transit Info System</span>
            </a>
            <nav class="hidden md:flex items-center gap-6 text-sm text-gray-600">
                <a href="{{ route('user.dashboard') }}" class="{{ request()->routeIs('user.dashboard') ? 'text-[#1a2f4e] font-semibold' : 'hover:text-gray-900' }}">Dashboard</a>
                <a href="{{ route('user.routes.find') }}" class="{{ request()->routeIs('user.routes.*') ? 'text-[#1a2f4e] font-semibold' : 'hover:text-gray-900' }}">Find Route</a>
                <a href="{{ route('user.fares.index') }}" class="{{ request()->routeIs('user.fares.*') ? 'text-[#1a2f4e] font-semibold' : 'hover:text-gray-900' }}">View Fare</a>
                <a href="{{ route('user.routes.map') }}" class="{{ request()->routeIs('user.routes.map') ? 'text-[#1a2f4e] font-semibold' : 'hover:text-gray-900' }}">Route Map</a>
                <a href="{{ route('user.report.create') }}" class="{{ request()->routeIs('user.report.*') ? 'text-[#1a2f4e] font-semibold' : 'hover:text-gray-900' }}">Report</a>
            </nav>
            <div class="flex items-center gap-3">
                <div class="w-8 h-8 rounded-full bg-[#1a2f4e] text-white flex items-center justify-center text-sm font-bold">
                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                </div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="text-xs text-gray-500 hover:text-red-500 transition">Logout</button>
                </form>
            </div>
        </div>
    </header>

    <main class="max-w-7xl mx-auto px-6 py-8">
        @if(session('success'))
            <div class="mb-4 bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-lg text-sm">{{ session('success') }}</div>
        @endif
        @yield('content')
    </main>

    @stack('scripts')
</body>
</html>
