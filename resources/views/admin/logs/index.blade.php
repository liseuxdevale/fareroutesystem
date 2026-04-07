@extends('layouts.admin')
@section('title', 'System Logs')

@section('content')
<div class="flex items-start justify-between mb-8">
    <div>
        <h1 class="text-2xl font-bold text-gray-800">System Logs</h1>
        <p class="text-gray-500 text-sm mt-1">Track all system activities and changes</p>
    </div>
    <a href="#" class="flex items-center gap-2 bg-gray-700 text-white px-4 py-2.5 rounded-xl text-sm font-medium hover:bg-gray-800 transition">
        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
        Download PDF
    </a>
</div>

{{-- Summary Cards --}}
<div class="grid grid-cols-2 xl:grid-cols-4 gap-5 mb-8">
    @php
        $summaries = [
            ['label' => 'Route Updates',    'value' => $routeUpdates, 'color' => 'text-blue-600',   'stroke' => '#2563eb'],
            ['label' => 'Fare Changes',     'value' => $fareChanges,  'color' => 'text-green-600',  'stroke' => '#16a34a'],
            ['label' => 'Reports Resolved', 'value' => $resolved,     'color' => 'text-purple-600', 'stroke' => '#7c3aed'],
            ['label' => 'System Alerts',    'value' => $systemAlerts, 'color' => 'text-orange-500', 'stroke' => '#f97316'],
        ];
    @endphp
    @foreach($summaries as $s)
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5 flex items-center justify-between">
        <div>
            <p class="text-xs text-gray-400 mb-1">{{ $s['label'] }}</p>
            <p class="text-2xl font-bold {{ $s['color'] }}">{{ $s['value'] }}</p>
        </div>
        <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 opacity-60" fill="none" viewBox="0 0 24 24" stroke="{{ $s['stroke'] }}">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/>
        </svg>
    </div>
    @endforeach
</div>

{{-- Logs Table --}}
<div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden mb-8">
    <table class="w-full text-sm">
        <thead>
            <tr class="bg-[#1a2f4e] text-white">
                <th class="px-6 py-4 text-left font-semibold text-xs uppercase tracking-wide">ID</th>
                <th class="px-6 py-4 text-left font-semibold text-xs uppercase tracking-wide">Type</th>
                <th class="px-6 py-4 text-left font-semibold text-xs uppercase tracking-wide">Action</th>
                <th class="px-6 py-4 text-left font-semibold text-xs uppercase tracking-wide">User</th>
                <th class="px-6 py-4 text-left font-semibold text-xs uppercase tracking-wide">Timestamp</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-50">
            @forelse($logs as $log)
            <tr class="hover:bg-gray-50 transition">
                <td class="px-6 py-4 text-gray-500 font-medium">#{{ $loop->iteration }}</td>
                <td class="px-6 py-4">
                    @php
                        $typeColors = [
                            'Fare Change'     => 'bg-green-100 text-green-700',
                            'Route Update'    => 'bg-blue-100 text-blue-700',
                            'Report Resolved' => 'bg-purple-100 text-purple-700',
                            'System Alert'    => 'bg-orange-100 text-orange-700',
                        ];
                        $typeColor = $typeColors[$log->type] ?? 'bg-gray-100 text-gray-600';
                    @endphp
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $typeColor }}">
                        {{ $log->type }}
                    </span>
                </td>
                <td class="px-6 py-4 text-gray-700 max-w-sm">{{ $log->action }}</td>
                <td class="px-6 py-4 text-gray-600">{{ $log->user?->name ?? 'System' }}</td>
                <td class="px-6 py-4 text-gray-400 text-xs whitespace-nowrap">{{ $log->created_at->format('Y-m-d H:i:s') }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="5" class="px-6 py-12 text-center text-gray-400 text-sm">No system logs yet.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

{{-- About System Logs --}}
<div class="bg-blue-50 rounded-2xl border border-blue-100 p-6">
    <h3 class="font-bold text-[#1a2f4e] mb-3 text-sm">About System Logs</h3>
    <ul class="space-y-1.5 text-xs text-blue-700">
        <li>• All administrative actions are automatically logged</li>
        <li>• Logs are retained for 90 days for audit purposes</li>
        <li>• System alerts include automated maintenance and backups</li>
        <li>• Logs cannot be deleted or modified</li>
    </ul>
</div>
@endsection
