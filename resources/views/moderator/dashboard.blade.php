
@extends('layouts.moderator')
@section('title', 'Dashboard')

@section('content')
<div class="mb-8">
    <h1 class="text-2xl font-bold text-gray-800">Moderator Dashboard</h1>
    <p class="text-gray-500 text-sm mt-1">Review reports and regulate fare rates</p>
</div>

{{-- Stat Cards --}}
<div class="grid grid-cols-1 md:grid-cols-3 gap-5 mb-8">
    @php
        $stats = [
            ['value' => $pendingReports,  'label' => 'Pending Reports',          'color' => 'text-orange-500', 'bg' => 'bg-orange-50',  'icon' => 'M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z'],
            ['value' => $resolvedThisWeek,'label' => 'Reports Resolved This Week','color' => 'text-green-600',  'bg' => 'bg-green-50',   'icon' => 'M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z'],
            ['value' => $fareAdjustments, 'label' => 'Fare Adjustments This Month','color'=> 'text-gray-700',   'bg' => 'bg-gray-50',    'icon' => 'M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8V7m0 1v8m0 0v1'],
        ];
    @endphp
    @foreach($stats as $s)
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6 flex items-center gap-4">
        <div class="w-12 h-12 {{ $s['bg'] }} rounded-xl flex items-center justify-center flex-shrink-0">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 {{ $s['color'] }}" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="{{ $s['icon'] }}"/>
            </svg>
        </div>
        <div>
            <p class="text-3xl font-extrabold {{ $s['color'] }}">{{ $s['value'] }}</p>
            <p class="text-xs text-gray-500 mt-0.5">{{ $s['label'] }}</p>
        </div>
    </div>
    @endforeach
</div>

{{-- Quick Actions --}}
<h2 class="text-sm font-bold text-gray-700 uppercase tracking-wide mb-4">Quick Actions</h2>
<div class="grid grid-cols-1 md:grid-cols-2 gap-5 mb-8">
    <a href="{{ route('moderator.reports.index') }}"
       class="bg-orange-500 text-white rounded-2xl p-7 hover:bg-orange-600 transition-all hover:-translate-y-0.5 block">
        <svg xmlns="http://www.w3.org/2000/svg" class="w-7 h-7 mb-4 opacity-90" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"/>
        </svg>
        <p class="text-lg font-bold mb-1">Review Reports</p>
        <p class="text-orange-100 text-sm">Approve or flag user-submitted issues</p>
    </a>

    <a href="{{ route('moderator.fares.index') }}"
       class="bg-[#1a2f4e] text-white rounded-2xl p-7 hover:bg-[#243d5c] transition-all hover:-translate-y-0.5 block">
        <svg xmlns="http://www.w3.org/2000/svg" class="w-7 h-7 mb-4 opacity-90" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
        </svg>
        <p class="text-lg font-bold mb-1">Regulate Fares</p>
        <p class="text-blue-200 text-sm">Adjust fare rates for routes</p>
    </a>
</div>

{{-- Permissions Box --}}
<div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6">
    <div class="flex items-center gap-2 mb-4">
        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-gray-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
        <h3 class="font-bold text-gray-800">Moderator Access Permissions</h3>
    </div>
    <div class="space-y-2 mb-4">
        @foreach(['View and manage user reports','Regulate fare rates for all routes','Approve or flag reported issues'] as $perm)
        <div class="flex items-center gap-2">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-green-500 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            <span class="text-sm text-gray-600">{{ $perm }}</span>
        </div>
        @endforeach
    </div>
    <div class="flex items-center gap-2 pt-4 border-t border-gray-100">
        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-orange-500 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
        <span class="text-sm text-orange-600 italic">Limited: Cannot delete routes or export full analytics</span>
    </div>
</div>
@endsection
