@extends('layouts.admin')
@section('title', 'Dashboard')

@section('content')
<div class="flex items-start justify-between mb-8">
    <div>
        <h1 class="text-2xl font-bold text-gray-800">Dashboard Overview</h1>
        <p class="text-gray-500 text-sm mt-1">System analytics and performance metrics</p>
    </div>
    <a href="{{ route('admin.analytics.index') }}"
       class="flex items-center gap-2 bg-green-500 text-white px-5 py-2.5 rounded-xl text-sm font-semibold hover:bg-green-600 transition">
        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
        Download All Analytics
    </a>
</div>

{{-- Stat Cards --}}
<div class="grid grid-cols-2 xl:grid-cols-4 gap-5 mb-8">
    @php
        $stats = [
            ['value' => $totalRoutes,  'label' => 'Total Routes',  'color' => 'text-gray-800',   'trend' => 'up',   'icon' => 'M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7'],
            ['value' => number_format($totalUsers), 'label' => 'Total Users', 'color' => 'text-green-600', 'trend' => 'up', 'icon' => 'M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z'],
            ['value' => $totalReports, 'label' => 'Total Reports', 'color' => 'text-orange-500', 'badge' => $pending.' Pending', 'icon' => 'M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z'],
            ['value' => '94.2%',       'label' => 'System Uptime', 'color' => 'text-purple-600', 'trend' => 'up',   'icon' => 'M13 7h8m0 0v8m0-8l-8 8-4-4-6 6'],
        ];
    @endphp

    @foreach($stats as $stat)
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5">
        <div class="flex items-start justify-between mb-3">
            <div class="w-9 h-9 bg-gray-50 rounded-xl flex items-center justify-center">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-gray-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="{{ $stat['icon'] }}"/>
                </svg>
            </div>
            @if(isset($stat['badge']))
                <span class="text-xs bg-orange-100 text-orange-600 font-semibold px-2 py-0.5 rounded-full">{{ $stat['badge'] }}</span>
            @elseif(isset($stat['trend']))
                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-green-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 11l5-5m0 0l5 5m-5-5v12"/></svg>
            @endif
        </div>
        <p class="text-2xl font-bold {{ $stat['color'] }}">{{ $stat['value'] }}</p>
        <p class="text-xs text-gray-500 mt-1">{{ $stat['label'] }}</p>
    </div>
    @endforeach
</div>

{{-- Charts --}}
<div class="grid grid-cols-1 xl:grid-cols-2 gap-6">
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6">
        <div class="flex items-center justify-between mb-5">
            <h2 class="font-bold text-gray-800">Daily Activity</h2>
            <button class="flex items-center gap-1.5 text-xs text-gray-500 hover:text-gray-700 border border-gray-200 px-3 py-1.5 rounded-lg">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                PDF
            </button>
        </div>
        <canvas id="dailyChart" height="180"></canvas>
    </div>

    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6">
        <div class="flex items-center justify-between mb-5">
            <h2 class="font-bold text-gray-800">Weekly Usage</h2>
            <button class="flex items-center gap-1.5 text-xs text-gray-500 hover:text-gray-700 border border-gray-200 px-3 py-1.5 rounded-lg">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                PDF
            </button>
        </div>
        <canvas id="weeklyChart" height="180"></canvas>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const chartDefaults = { font: { family: 'sans-serif', size: 11 }, color: '#9ca3af' };
    Chart.defaults.font = chartDefaults.font;
    Chart.defaults.color = chartDefaults.color;

    new Chart(document.getElementById('dailyChart'), {
        type: 'bar',
        data: {
            labels: ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'],
            datasets: [{ data: [250, 310, 290, 350, 430, 190, 155], backgroundColor: '#1a2f4e', borderRadius: 6, borderSkipped: false }]
        },
        options: { plugins: { legend: { display: false } }, scales: { x: { grid: { display: false } }, y: { grid: { color: '#f3f4f6' }, border: { display: false } } } }
    });

    new Chart(document.getElementById('weeklyChart'), {
        type: 'line',
        data: {
            labels: ['Week 1', 'Week 2', 'Week 3', 'Week 4'],
            datasets: [{ data: [1200, 1350, 1450, 1580], borderColor: '#16a34a', backgroundColor: 'rgba(22,163,74,0.05)', borderWidth: 2.5, pointBackgroundColor: '#16a34a', pointRadius: 5, tension: 0.4, fill: true }]
        },
        options: { plugins: { legend: { display: false } }, scales: { x: { grid: { display: false } }, y: { grid: { color: '#f3f4f6' }, border: { display: false } } } }
    });
</script>
@endpush
