@extends('layouts.app')
@section('title', 'Fare Information')

@section('content')
<div class="mb-6">
    <h1 class="text-2xl font-bold text-gray-800">Fare Information</h1>
    <p class="text-gray-500 text-sm mt-1">View detailed fare breakdowns for all routes</p>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    {{-- Route List --}}
    <div class="lg:col-span-1">
        <h2 class="text-sm font-bold text-[#1a2f4e] mb-3">Select Route</h2>
        <div class="space-y-2">
            @foreach($routes as $index => $route)
            <a href="{{ route('user.fares.show', $route->id) }}"
               class="flex items-center justify-between p-4 rounded-xl border transition-all
                      {{ request()->is('*/fares/'.$route->id) ? 'bg-[#1a2f4e] text-white border-[#1a2f4e] shadow' : 'bg-white border-gray-100 hover:border-blue-200 hover:shadow-sm' }}">
                <div>
                    <p class="text-xs {{ request()->is('*/fares/'.$route->id) ? 'text-blue-200' : 'text-gray-400' }}">Route {{ $index + 1 }}</p>
                    <p class="text-sm font-medium mt-0.5">Route {{ $route->route_id }} - {{ $route->start_location }} to {{ $route->end_location }}</p>
                </div>
                <span class="text-green-{{ request()->is('*/fares/'.$route->id) ? '300' : '600' }} font-bold text-sm">
                    ${{ number_format($route->fare->base_fare ?? 0, 2) }}
                </span>
            </a>
            @endforeach
        </div>
    </div>

    {{-- Placeholder (no route selected) --}}
    <div class="lg:col-span-2 bg-white rounded-2xl shadow-sm border border-gray-100 flex items-center justify-center" style="min-height: 300px;">
        <div class="text-center text-gray-300">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-16 h-16 mx-auto mb-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
            <p class="text-base font-medium text-gray-400">Select a route</p>
            <p class="text-sm text-gray-300 mt-1">Choose a route from the list to view fare details</p>
        </div>
    </div>
</div>
@endsection
