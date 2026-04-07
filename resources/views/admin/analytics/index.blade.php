@extends('layouts.admin')
@section('title', 'Analytics & Reports')

@section('content')
<div class="flex items-start justify-between mb-8">
    <div>
        <h1 class="text-2xl font-bold text-gray-800">Analytics & Reports</h1>
        <p class="text-gray-500 text-sm mt-1">Comprehensive system analytics and insights</p>
    </div>
    <a href="#" class="flex items-center gap-2 bg-green-500 text-white px-5 py-2.5 rounded-xl text-sm font-semibold hover:bg-green-600 transition">
        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
        Export All Reports as PDF
    </a>
</div>

{{-- KPI Cards --}}
<div class="grid grid-cols-2 xl:grid-cols-4 gap-5 mb-8">
    @php
        $kpis = [
            ['value' => '5,613',  'label' => 'Total Trips This Month',  'sub' => '+12.5%', 'bg' => 'bg-[#1a2f4e]',  'text' => 'text-white'],
            ['value' => '$14,235','label' => 'Revenue This Month',       'sub' => '+8.3%',  'bg' => 'bg-green-600',  'text' => 'text-white'],
            ['value' => '96.8%',  'label' => 'Customer Satisfaction',    'sub' => '+2.1%',  'bg' => 'bg-purple-600', 'text' => 'text-white'],
            ['value' => '18 min', 'label' => 'Avg. Response Time',       'sub' => '-15%',   'bg' => 'bg-orange-500', 'text' => 'text-white'],
        ];
    @endphp
    @foreach($kpis as $kpi)
    <div class="{{ $kpi['bg'] }} rounded-2xl p-6 {{ $kpi['text'] }}">
        <p class="text-3xl font-extrabold mb-1">{{ $kpi['value'] }}</p>
        <p class="text-sm opacity-80 mb-3">{{ $kpi['label'] }}</p>
        <div class="flex items-center gap-1 text-xs opacity-70">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/></svg>
            {{ $kpi['sub'] }}
        </div>
    </div>
    @endforeach
</div>

{{-- Charts Row 1 --}}
<div class="grid grid-cols-1 xl:grid-cols-2 gap-6 mb-6">
    {{-- Route Usage Bar Chart --}}
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6">
        <div class="flex items-center justify-between mb-5">
            <h2 class="font-bold text-[#1a2f4e]">Route Usage</h2>
            <button class="flex items-center gap-1.5 text-xs text-gray-500 border border-gray-200 px-3 py-1.5 rounded-lg hover:bg-gray-50 transition">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                Download as PDF
            </button>
        </div>
        <canvas id="routeUsageChart" height="220"></canvas>
    </div>

    {{-- Monthly Reports Line Chart --}}
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6">
        <div class="flex items-center justify-between mb-5">
            <h2 class="font-bold text-[#1a2f4e]">Monthly Reports</h2>
            <button class="flex items-center gap-1.5 text-xs text-gray-500 border border-gray-200 px-3 py-1.5 rounded-lg hover:bg-gray-50 transition">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                Download as PDF
            </button>
        </div>
        <canvas id="monthlyChart" height="220"></canvas>
    </div>
</div>

{{-- Charts Row 2 --}}
<div class="grid grid-cols-1 xl:grid-cols-2 gap-6">
    {{-- Pie Chart --}}
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6">
        <div class="flex items-center justify-between mb-5">
            <h2 class="font-bold text-[#1a2f4e]">System Activity Distribution</h2>
            <button class="flex items-center gap-1.5 text-xs text-gray-500 border border-gray-200 px-3 py-1.5 rounded-lg hover:bg-gray-50 transition">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                Download as PDF
            </button>
        </div>
        <div class="flex items-center justify-center">
            <canvas id="pieChart" height="260" style="max-width:260px;"></canvas>
        </div>
    </div>

    {{-- Route Performance --}}
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6">
        <div class="flex items-center justify-between mb-5">
            <h2 class="font-bold text-[#1a2f4e]">Route Performance</h2>
            <button class="flex items-center gap-1.5 text-xs text-gray-500 border border-gray-200 px-3 py-1.5 rounded-lg hover:bg-gray-50 transition">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                Download as PDF
            </button>
        </div>
        <div class="space-y-5">
            @php
                $routePerf = [
                    ['label' => 'Route 101', 'trips' => 1245, 'pct' => 83],
                    ['label' => 'Route 205', 'trips' => 987,  'pct' => 66],
                    ['label' => 'Route 312', 'trips' => 1456, 'pct' => 97],
                    ['label' => 'Route 405', 'trips' => 823,  'pct' => 55],
                    ['label' => 'Route 518', 'trips' => 456,  'pct' => 30],
                ];
            @endphp
            @foreach($routePerf as $rp)
            <div>
                <div class="flex items-center justify-between mb-1.5">
                    <div>
                        <span class="text-sm font-semibold text-[#1a2f4e]">{{ $rp['label'] }}</span>
                        <span class="text-xs text-gray-400 ml-2">{{ number_format($rp['trips']) }} trips</span>
                    </div>
                    <span class="text-xs font-bold text-gray-700">{{ $rp['pct'] }}%</span>
                </div>
                <div class="w-full bg-gray-100 rounded-full h-2">
                    <div class="bg-green-500 h-2 rounded-full transition-all" style="width: {{ $rp['pct'] }}%"></div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    Chart.defaults.font.family = 'sans-serif';
    Chart.defaults.font.size = 11;
    Chart.defaults.color = '#9ca3af';

    // Route Usage Bar
    new Chart(document.getElementById('routeUsageChart'), {
        type: 'bar',
        data: {
            labels: ['101', '205', '312', '405', '518'],
            datasets: [{
                data: [1245, 987, 1456, 823, 456],
                backgroundColor: '#1a2f4e',
                borderRadius: 6,
                borderSkipped: false,
            }]
        },
        options: {
            plugins: { legend: { display: false } },
            scales: {
                x: { grid: { display: false } },
                y: { grid: { color: '#f3f4f6' }, border: { display: false }, beginAtZero: true }
            }
        }
    });

    // Monthly Reports Line
    new Chart(document.getElementById('monthlyChart'), {
        type: 'line',
        data: {
            labels: ['Jan', 'Feb', 'Mar'],
            datasets: [{
                data: [24, 32, 29],
                borderColor: '#16a34a',
                backgroundColor: 'rgba(22,163,74,0.05)',
                borderWidth: 2.5,
                pointBackgroundColor: '#16a34a',
                pointRadius: 5,
                tension: 0.4,
                fill: true,
            }]
        },
        options: {
            plugins: { legend: { display: false } },
            scales: {
                x: { grid: { display: false } },
                y: { grid: { color: '#f3f4f6' }, border: { display: false }, beginAtZero: true }
            }
        }
    });

    // Pie Chart
    new Chart(document.getElementById('pieChart'), {
        type: 'pie',
        data: {
            labels: ['Route Updates', 'Fare Changes', 'Reports', 'System Alerts'],
            datasets: [{
                data: [35, 25, 30, 10],
                backgroundColor: ['#1a2f4e', '#7c3aed', '#f97316', '#16a34a'],
                borderWidth: 2,
                borderColor: '#fff',
            }]
        },
        options: {
            plugins: {
                legend: {
                    position: 'bottom',
                    labels: { padding: 16, usePointStyle: true, pointStyle: 'circle' }
                }
            }
        }
    });
</script>
@endpush
