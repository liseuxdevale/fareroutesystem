@extends('layouts.app')
@section('title', 'Route Map')

@section('content')
<div class="mb-6">
    <h1 class="text-2xl font-bold text-gray-800">Route Map</h1>
    <p class="text-gray-500 text-sm mt-1">Interactive transit route visualization</p>
</div>

<div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
    {{-- Map Container --}}
    <div class="bg-gradient-to-br from-blue-50 to-green-50 rounded-xl overflow-hidden" style="height: 520px; position: relative;">
        <svg id="routeMap" width="100%" height="100%" viewBox="0 0 900 520" xmlns="http://www.w3.org/2000/svg">
            {{-- Route 101 - Express Line (dark blue curve) --}}
            <path d="M 120 230 C 200 180, 320 200, 380 280 C 440 360, 580 330, 680 300"
                  fill="none" stroke="#1a2f4e" stroke-width="3.5" stroke-linecap="round"/>

            {{-- Route 205 - City Loop (green) --}}
            <path d="M 160 420 C 260 380, 380 340, 480 310 C 580 280, 700 240, 800 210"
                  fill="none" stroke="#16a34a" stroke-width="3.5" stroke-linecap="round"/>

            {{-- Route 312 - North-South (purple vertical) --}}
            <path d="M 380 80 L 380 200 L 380 285 L 380 380 L 380 460"
                  fill="none" stroke="#7c3aed" stroke-width="3.5" stroke-linecap="round"/>

            {{-- Stop Dots & Labels --}}
            @php
                $stops = [
                    ['x'=>120,  'y'=>230, 'label'=>'Central Station',  'color'=>'#1a2f4e'],
                    ['x'=>380,  'y'=>285, 'label'=>'Business District', 'color'=>'#1a2f4e'],
                    ['x'=>680,  'y'=>300, 'label'=>'Airport',           'color'=>'#1a2f4e'],
                    ['x'=>160,  'y'=>420, 'label'=>'University',        'color'=>'#16a34a'],
                    ['x'=>480,  'y'=>310, 'label'=>'Downtown',          'color'=>'#16a34a'],
                    ['x'=>800,  'y'=>210, 'label'=>'Beach Road',        'color'=>'#16a34a'],
                    ['x'=>380,  'y'=>80,  'label'=>'North Terminal',    'color'=>'#7c3aed'],
                    ['x'=>380,  'y'=>460, 'label'=>'South Terminal',    'color'=>'#7c3aed'],
                ];
            @endphp

            @foreach($stops as $stop)
            <g>
                <circle cx="{{ $stop['x'] }}" cy="{{ $stop['y'] }}" r="7" fill="{{ $stop['color'] }}" opacity="0.9"/>
                <circle cx="{{ $stop['x'] }}" cy="{{ $stop['y'] }}" r="4" fill="white"/>
                <rect x="{{ $stop['x'] + 12 }}" y="{{ $stop['y'] - 14 }}" width="{{ strlen($stop['label']) * 7 + 12 }}" height="22" rx="4" fill="white" opacity="0.9" filter="url(#shadow)"/>
                <text x="{{ $stop['x'] + 18 }}" y="{{ $stop['y'] + 2 }}" font-size="11" font-family="sans-serif" fill="#374151" font-weight="500">{{ $stop['label'] }}</text>
            </g>
            @endforeach

            <defs>
                <filter id="shadow" x="-10%" y="-10%" width="120%" height="120%">
                    <feDropShadow dx="0" dy="1" stdDeviation="2" flood-color="#00000020"/>
                </filter>
            </defs>
        </svg>
    </div>

    {{-- Legend --}}
    <div class="flex flex-wrap items-center gap-6 mt-5 pt-5 border-t border-gray-100">
        <div class="flex items-center gap-2">
            <div class="w-8 h-1 rounded-full bg-[#1a2f4e]"></div>
            <span class="text-xs text-gray-600 font-medium">Route 101 - Express Line</span>
        </div>
        <div class="flex items-center gap-2">
            <div class="w-8 h-1 rounded-full bg-green-600"></div>
            <span class="text-xs text-gray-600 font-medium">Route 205 - City Loop</span>
        </div>
        <div class="flex items-center gap-2">
            <div class="w-8 h-1 rounded-full bg-purple-600"></div>
            <span class="text-xs text-gray-600 font-medium">Route 312 - North-South</span>
        </div>
    </div>
</div>
@endsection
