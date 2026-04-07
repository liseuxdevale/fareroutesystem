<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Moderator Portal — @yield('title', 'Dashboard')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100 font-sans">
<div class="flex min-h-screen">

    {{-- Sidebar --}}
    <aside class="w-60 min-h-screen bg-[#1a2f4e] text-white flex flex-col fixed top-0 left-0 z-40">
        <div class="px-5 pt-5 pb-4 border-b border-[#243d5c]">
            <a href="{{ route('landing') }}" class="flex items-center gap-2 text-gray-400 text-xs hover:text-white transition mb-4">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7m-9 5v6"/></svg>
                Back to Home
            </a>
            <h2 class="text-lg font-bold">Moderator Portal</h2>
            <p class="text-xs text-gray-400 mt-0.5">Limited Access</p>
        </div>

        <nav class="flex-1 px-3 py-4 space-y-1">
            @php
                $navItems = [
                    ['route' => 'moderator.dashboard',      'label' => 'Dashboard',       'icon' => 'M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6'],
                    ['route' => 'moderator.reports.index',  'label' => 'Review Reports',  'icon' => 'M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z'],
                    ['route' => 'moderator.fares.index',    'label' => 'Fare Regulation', 'icon' => 'M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z'],
                ];
            @endphp

            @foreach($navItems as $item)
                @php $active = request()->routeIs($item['route']) || request()->routeIs(str_replace('.index','',$item['route']).'.*'); @endphp
                <a href="{{ route($item['route']) }}"
                   class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium transition-all
                          {{ $active ? 'bg-green-500 text-white shadow' : 'text-gray-300 hover:bg-[#243d5c] hover:text-white' }}">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $item['icon'] }}"/>
                    </svg>
                    {{ $item['label'] }}
                </a>
            @endforeach
        </nav>

        <div class="px-4 py-4 border-t border-[#243d5c]">
            <div class="bg-amber-900/40 rounded-xl p-3 mb-3">
                <p class="text-xs text-amber-300">⚠ Limited access: You can only regulate fares and review reports. You cannot delete routes or export analytics.</p>
            </div>
            <div class="bg-[#243d5c] rounded-xl p-3">
                <p class="text-xs text-gray-400">Logged in as</p>
                <p class="text-sm font-semibold text-white mt-0.5">{{ auth()->user()->name }}</p>
                <form method="POST" action="{{ route('logout') }}" class="mt-2">
                    @csrf
                    <button type="submit" class="text-xs text-red-400 hover:text-red-300 transition">Sign Out</button>
                </form>
            </div>
        </div>
    </aside>

    <main class="ml-60 flex-1 p-8 min-h-screen">
        @if(session('success'))
            <div class="mb-4 bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-lg text-sm">{{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="mb-4 bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-lg text-sm">{{ session('error') }}</div>
        @endif
        @yield('content')
    </main>
</div>
@stack('scripts')
</body>
</html>
