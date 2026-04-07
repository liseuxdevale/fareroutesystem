@extends('layouts.app')
@section('title', 'Dashboard')

@section('content')
<div class="mb-6">
    <h1 class="text-2xl font-bold text-gray-800">Welcome back, {{ auth()->user()->name }}!</h1>
    <p class="text-gray-500 text-sm mt-1">Plan your journey with ease</p>
</div>

{{-- Quick Actions --}}
<div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-8">
    @php
        $actions = [
            ['href' => route('user.routes.find'),   'color' => 'bg-[#1a2f4e]',  'label' => 'Find Route',      'desc' => 'Search for the best route to your destination',       'icon' => 'M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z M15 11a3 3 0 11-6 0 3 3 0 016 0z'],
            ['href' => route('user.fares.index'),   'color' => 'bg-green-500',   'label' => 'View Fare',       'desc' => 'Check fare information for any route',                 'icon' => 'M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z'],
            ['href' => route('user.report.create'), 'color' => 'bg-orange-500',  'label' => 'Report Problem',  'desc' => 'Submit feedback or report an issue',                   'icon' => 'M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z'],
            ['href' => route('user.routes.map'),    'color' => 'bg-purple-600',  'label' => 'Route Map',       'desc' => 'View interactive route map',                           'icon' => 'M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7'],
        ];
    @endphp

    @foreach($actions as $a)
    <a href="{{ $a['href'] }}"
       class="{{ $a['color'] }} text-white rounded-2xl p-5 hover:opacity-90 transition-all hover:-translate-y-0.5 block">
        <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 mb-3 opacity-90" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="{{ $a['icon'] }}"/>
        </svg>
        <p class="font-bold text-sm mb-1">{{ $a['label'] }}</p>
        <p class="text-white/70 text-xs leading-snug">{{ $a['desc'] }}</p>
    </a>
    @endforeach
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    {{-- Recent Routes --}}
    <div class="lg:col-span-2 bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
        <div class="flex items-center gap-2 mb-5">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-[#1a2f4e]" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            <h2 class="font-bold text-gray-800">Recent Routes</h2>
        </div>

        <div class="space-y-3">
            @forelse($recentRoutes ?? [] as $route)
            <div class="flex items-center justify-between p-4 bg-gray-50 rounded-xl hover:bg-gray-100 transition">
                <div class="flex items-start gap-3">
                    <div class="mt-0.5 text-[#1a2f4e]">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/></svg>
                    </div>
                    <div>
                        <p class="text-sm font-medium text-gray-800">{{ $route->start_location }} → {{ $route->end_location }}</p>
                        <div class="flex items-center gap-3 mt-1">
                            <span class="text-xs text-gray-400 flex items-center gap-1">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                25 min
                            </span>
                            <span class="text-xs text-gray-400">$ {{ number_format($route->fare->base_fare ?? 0, 2) }}</span>
                        </div>
                    </div>
                </div>
                <a href="{{ route('user.fares.show', $route->id) }}" class="text-sm text-[#1a2f4e] font-medium hover:underline">View</a>
            </div>
            @empty
            {{-- Placeholder rows --}}
            @foreach([['Central Station','Airport Terminal','25 min','$3.50'],['University Campus','Downtown Mall','18 min','$2.00'],['Beach Road','Hospital District','32 min','$4.20']] as $r)
            <div class="flex items-center justify-between p-4 bg-gray-50 rounded-xl">
                <div class="flex items-start gap-3">
                    <div class="mt-0.5 text-[#1a2f4e]">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/></svg>
                    </div>
                    <div>
                        <p class="text-sm font-medium text-gray-800">{{ $r[0] }} → {{ $r[1] }}</p>
                        <div class="flex items-center gap-3 mt-1">
                            <span class="text-xs text-gray-400">⏱ {{ $r[2] }}</span>
                            <span class="text-xs text-gray-400">{{ $r[3] }}</span>
                        </div>
                    </div>
                </div>
                <a href="{{ route('user.fares.index') }}" class="text-sm text-[#1a2f4e] font-medium hover:underline">View</a>
            </div>
            @endforeach
            @endforelse
        </div>
    </div>

    {{-- Stats --}}
    <div class="space-y-4">
        @php
            $stats = [
                ['value' => '42',     'label' => 'Routes Taken',  'color' => 'text-[#1a2f4e]',  'bg' => 'bg-blue-50',    'icon' => 'M13 7h8m0 0v8m0-8l-8 8-4-4-6 6'],
                ['value' => '$128.50','label' => 'Total Spent',   'color' => 'text-green-600',   'bg' => 'bg-green-50',   'icon' => 'M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8V7m0 1v8m0 0v1'],
                ['value' => '18.5 hrs','label' => 'Time Saved',   'color' => 'text-purple-600',  'bg' => 'bg-purple-50',  'icon' => 'M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z'],
            ];
        @endphp
        @foreach($stats as $s)
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5 flex items-center gap-4">
            <div class="w-10 h-10 {{ $s['bg'] }} rounded-xl flex items-center justify-center flex-shrink-0">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 {{ $s['color'] }}" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $s['icon'] }}"/>
                </svg>
            </div>
            <div>
                <p class="text-xl font-bold {{ $s['color'] }}">{{ $s['value'] }}</p>
                <p class="text-xs text-gray-500">{{ $s['label'] }}</p>
            </div>
        </div>
        @endforeach
    </div>
</div>
@endsection
