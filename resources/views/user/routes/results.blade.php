@extends('layouts.app')
@section('title', 'Route Results')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="mb-8">
        <h1 class="text-2xl font-bold text-gray-800">Find Your Route</h1>
        <p class="text-gray-500 text-sm mt-1">Discover the best route for your journey</p>
    </div>

    {{-- Search Form --}}
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 mb-8">
        <form method="GET" action="{{ route('user.routes.search') }}">
            <div class="mb-4">
                <label class="block text-sm font-semibold text-[#1a2f4e] mb-2">Start Location</label>
                <div class="relative">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-gray-400 absolute left-4 top-1/2 -translate-y-1/2" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/></svg>
                    <input type="text" name="start" value="{{ request('start') }}" placeholder="Enter starting point"
                           class="w-full bg-gray-50 border border-gray-200 rounded-xl pl-11 pr-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition">
                </div>
            </div>
            <div class="mb-4">
                <label class="block text-sm font-semibold text-[#1a2f4e] mb-2">Destination</label>
                <div class="relative">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-gray-400 absolute left-4 top-1/2 -translate-y-1/2" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/></svg>
                    <input type="text" name="destination" value="{{ request('destination') }}" placeholder="Enter destination"
                           class="w-full bg-gray-50 border border-gray-200 rounded-xl pl-11 pr-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition">
                </div>
            </div>
            <button type="submit" class="w-full bg-[#1a2f4e] text-white py-3 rounded-xl text-sm font-semibold hover:bg-[#243d5c] transition flex items-center justify-center gap-2">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                Find Best Route
            </button>
        </form>
    </div>

    {{-- Results --}}
    @if(isset($routes) && $routes->count() > 0)
    <h2 class="text-base font-bold text-gray-700 mb-4">Available Routes</h2>
    <div class="space-y-5">
        @foreach($routes as $route)
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
            <div class="flex items-start justify-between mb-4">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 bg-[#1a2f4e] rounded-xl flex items-center justify-center flex-shrink-0">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8 7h8M8 11h8M5 3h14a2 2 0 012 2v14a2 2 0 01-2 2H5a2 2 0 01-2-2V5a2 2 0 012-2z"/></svg>
                    </div>
                    <div>
                        <p class="font-bold text-gray-800">{{ $route->type }}</p>
                        <p class="text-xs text-gray-400">Route #{{ $loop->iteration }}</p>
                    </div>
                </div>
                <div class="text-right">
                    <p class="text-green-600 font-bold text-lg">${{ number_format($route->fare->base_fare ?? 0, 2) }}</p>
                    <p class="text-xs text-gray-400 flex items-center gap-1 justify-end">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        ~25 min
                    </p>
                </div>
            </div>

            <div class="mb-5">
                <p class="text-xs font-semibold text-gray-400 uppercase tracking-wide mb-3">Route Path</p>
                <div class="space-y-2">
                    <div class="flex items-center gap-3">
                        <div class="w-3 h-3 rounded-full bg-[#1a2f4e] flex-shrink-0"></div>
                        <span class="text-sm font-medium text-[#1a2f4e]">{{ $route->start_location }}</span>
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-gray-300 ml-auto" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                    </div>
                    @foreach($route->stops->slice(1, -1) as $stop)
                    <div class="flex items-center gap-3">
                        <div class="w-3 h-3 rounded-full bg-gray-300 flex-shrink-0 ml-0"></div>
                        <span class="text-sm text-gray-600">{{ $stop->name }}</span>
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-gray-300 ml-auto" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                    </div>
                    @endforeach
                    <div class="flex items-center gap-3">
                        <div class="w-3 h-3 rounded-full bg-[#1a2f4e] flex-shrink-0"></div>
                        <span class="text-sm font-medium text-[#1a2f4e]">{{ $route->end_location }}</span>
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-gray-300 ml-auto" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                    </div>
                </div>
            </div>

            <a href="{{ route('user.fares.show', $route->id) }}"
               class="block w-full text-center bg-green-500 text-white py-3 rounded-xl text-sm font-semibold hover:bg-green-600 transition">
                Select This Route
            </a>
        </div>
        @endforeach
    </div>
    @elseif(request()->has('start'))
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-10 text-center text-gray-500">
        <p class="text-base font-medium">No routes found for your search.</p>
        <p class="text-sm mt-1">Try different locations.</p>
    </div>
    @endif
</div>
@endsection
