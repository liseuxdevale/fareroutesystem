@extends('layouts.app')
@section('title', 'Fare Details')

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
            @foreach($routes as $index => $r)
            <a href="{{ route('user.fares.show', $r->id) }}"
               class="flex items-center justify-between p-4 rounded-xl border transition-all
                      {{ $r->id === $route->id ? 'bg-[#1a2f4e] text-white border-[#1a2f4e] shadow' : 'bg-white border-gray-100 hover:border-blue-200 hover:shadow-sm' }}">
                <div>
                    <p class="text-xs {{ $r->id === $route->id ? 'text-blue-200' : 'text-gray-400' }}">Route {{ $index + 1 }}</p>
                    <p class="text-sm font-medium mt-0.5">Route {{ $r->route_id }} - {{ $r->start_location }} to {{ $r->end_location }}</p>
                </div>
                <span class="{{ $r->id === $route->id ? 'text-green-300' : 'text-green-600' }} font-bold text-sm flex-shrink-0 ml-2">
                    ${{ number_format($r->fare->base_fare ?? 0, 2) }}
                </span>
            </a>
            @endforeach
        </div>
    </div>

    {{-- Fare Details --}}
    <div class="lg:col-span-2 bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
        {{-- Route Header --}}
        <div class="flex items-center gap-4 mb-6">
            <div class="w-12 h-12 bg-[#1a2f4e] rounded-xl flex items-center justify-center flex-shrink-0">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8V7m0 1v8m0 0v1"/>
                </svg>
            </div>
            <div>
                <h2 class="text-lg font-bold text-gray-800">Route {{ $route->route_id }} — {{ $route->start_location }} to {{ $route->end_location }}</h2>
                <p class="text-sm text-gray-400">Route #{{ $loop->index ?? 1 }}</p>
            </div>
        </div>

        {{-- Base Fare --}}
        @php
            $fare = $route->fare;
            $baseFare = $fare->base_fare ?? 0;
            $peak = $fare->peak_surcharge ?? 0;
            $weekend = $fare->weekend_rate ?? 0;
            $now = now();
            $isPeak = ($now->hour >= 7 && $now->hour < 9) || ($now->hour >= 17 && $now->hour < 19);
            $isWeekend = $now->isWeekend();
            $total = $baseFare + ($isPeak ? $peak : 0) + ($isWeekend ? $weekend : 0);
        @endphp

        <div class="flex items-center justify-between py-4 border-b border-gray-100">
            <div class="flex items-center gap-2">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                <span class="text-sm text-gray-700 font-medium">Base Fare</span>
            </div>
            <span class="text-sm font-semibold text-gray-800">${{ number_format($baseFare, 2) }}</span>
        </div>

        {{-- Additional Charges --}}
        @if($isPeak || $isWeekend)
        <div class="py-4 border-b border-gray-100">
            <p class="text-xs font-semibold text-gray-400 uppercase tracking-wide mb-3">Additional Charges</p>
            @if($isPeak && $peak > 0)
            <div class="flex items-center justify-between py-2">
                <span class="text-sm text-gray-600">Peak Hour Surcharge</span>
                <span class="text-sm font-medium text-gray-700">+${{ number_format($peak, 2) }}</span>
            </div>
            @endif
            @if($isWeekend && $weekend > 0)
            <div class="flex items-center justify-between py-2">
                <span class="text-sm text-gray-600">Weekend Rate</span>
                <span class="text-sm font-medium text-gray-700">+${{ number_format($weekend, 2) }}</span>
            </div>
            @endif
        </div>
        @endif

        {{-- Total --}}
        <div class="flex items-center justify-between py-4 px-5 bg-green-50 border border-green-200 rounded-xl my-5">
            <span class="font-bold text-[#1a2f4e] text-base">Total Fare</span>
            <span class="text-2xl font-extrabold text-green-600">${{ number_format($total, 2) }}</span>
        </div>

        {{-- Fare Info Box --}}
        <div class="bg-blue-50 rounded-xl p-4">
            <div class="flex items-center gap-2 mb-3">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                <p class="text-sm font-semibold text-blue-700">Fare Information</p>
            </div>
            <ul class="space-y-1 text-xs text-blue-600">
                <li>• Children under 5 travel free</li>
                <li>• Senior citizens get 50% discount</li>
                <li>• Monthly passes available at discounted rates</li>
                <li>• Contactless payment accepted</li>
            </ul>
        </div>
    </div>
</div>
@endsection
