@extends('layouts.admin')
@section('title', 'User Reports')

@section('content')
<div class="flex items-start justify-between mb-8">
    <div>
        <h1 class="text-2xl font-bold text-gray-800">User Reports</h1>
        <p class="text-gray-500 text-sm mt-1">View and manage user feedback</p>
    </div>
    <a href="#" class="flex items-center gap-2 bg-gray-700 text-white px-4 py-2.5 rounded-xl text-sm font-medium hover:bg-gray-800 transition">
        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
        Download PDF
    </a>
</div>

{{-- Summary Cards --}}
<div class="grid grid-cols-3 gap-5 mb-6">
    @foreach([['label'=>'Total Reports','value'=>$total,'color'=>'text-gray-800'],['label'=>'Pending','value'=>$pending,'color'=>'text-orange-500'],['label'=>'Resolved','value'=>$resolved,'color'=>'text-green-600']] as $s)
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5">
        <p class="text-2xl font-bold {{ $s['color'] }}">{{ $s['value'] }}</p>
        <p class="text-xs text-gray-500 mt-1">{{ $s['label'] }}</p>
    </div>
    @endforeach
</div>

{{-- Filter Tabs --}}
<div class="flex gap-2 mb-5">
    @foreach(['all','pending','resolved'] as $tab)
    <button onclick="filterReports('{{ $tab }}')" id="tab-{{ $tab }}"
            class="px-4 py-2 rounded-lg text-sm font-medium transition tab-btn
                   {{ $tab === 'all' ? 'bg-[#1a2f4e] text-white' : 'bg-white border border-gray-200 text-gray-600 hover:bg-gray-50' }}">
        {{ ucfirst($tab) }}
    </button>
    @endforeach
</div>

{{-- Reports Table --}}
<div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
    <table class="w-full text-sm">
        <thead>
            <tr class="bg-[#1a2f4e] text-white">
                <th class="px-6 py-4 text-left font-semibold text-xs uppercase tracking-wide">ID</th>
                <th class="px-6 py-4 text-left font-semibold text-xs uppercase tracking-wide">Issue Type</th>
                <th class="px-6 py-4 text-left font-semibold text-xs uppercase tracking-wide">Description</th>
                <th class="px-6 py-4 text-left font-semibold text-xs uppercase tracking-wide">User</th>
                <th class="px-6 py-4 text-left font-semibold text-xs uppercase tracking-wide">Date</th>
                <th class="px-6 py-4 text-left font-semibold text-xs uppercase tracking-wide">Status</th>
                <th class="px-6 py-4 text-left font-semibold text-xs uppercase tracking-wide">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-50" id="reportsTable">
            @forelse($reports as $report)
            <tr class="hover:bg-gray-50 transition report-row" data-status="{{ $report->status }}">
                <td class="px-6 py-4 text-gray-600 font-medium">#{{ $report->id }}</td>
                <td class="px-6 py-4">
                    @php
                        $tagColors = ['Delay'=>'bg-blue-100 text-blue-700','Fare Issue'=>'bg-yellow-100 text-yellow-700','Vehicle Condition'=>'bg-purple-100 text-purple-700','Route Change'=>'bg-green-100 text-green-700','Safety Concern'=>'bg-red-100 text-red-700','Staff Behavior'=>'bg-indigo-100 text-indigo-700','Other'=>'bg-gray-100 text-gray-600'];
                        $tagColor = $tagColors[$report->issue_type] ?? 'bg-gray-100 text-gray-600';
                    @endphp
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $tagColor }}">{{ $report->issue_type }}</span>
                </td>
                <td class="px-6 py-4 text-gray-600 max-w-xs truncate">{{ $report->description }}</td>
                <td class="px-6 py-4 text-gray-600">{{ $report->name ?? $report->user?->name ?? 'Anonymous' }}</td>
                <td class="px-6 py-4 text-gray-400 text-xs">{{ $report->created_at->format('Y-m-d') }}</td>
                <td class="px-6 py-4">
                    @if($report->status === 'resolved')
                        <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-700">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                            Resolved
                        </span>
                    @else
                        <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-xs font-medium bg-orange-100 text-orange-700">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            Pending
                        </span>
                    @endif
                </td>
                <td class="px-6 py-4">
                    @if($report->status === 'pending')
                    <form method="POST" action="{{ route('admin.reports.resolve', $report) }}" class="inline">
                        @csrf @method('PUT')
                        <button type="submit" class="bg-green-500 text-white px-3 py-1.5 rounded-lg text-xs font-semibold hover:bg-green-600 transition">Mark Resolved</button>
                    </form>
                    @else
                    <form method="POST" action="{{ route('admin.reports.reopen', $report) }}" class="inline">
                        @csrf @method('PUT')
                        <button type="submit" class="bg-orange-500 text-white px-3 py-1.5 rounded-lg text-xs font-semibold hover:bg-orange-600 transition">Reopen</button>
                    </form>
                    @endif
                </td>
            </tr>
            @empty
            <tr><td colspan="7" class="px-6 py-12 text-center text-gray-400 text-sm">No reports found.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection

@push('scripts')
<script>
function filterReports(status) {
    document.querySelectorAll('.tab-btn').forEach(btn => {
        btn.classList.remove('bg-[#1a2f4e]','text-white');
        btn.classList.add('bg-white','border','border-gray-200','text-gray-600');
    });
    const active = document.getElementById('tab-' + status);
    active.classList.add('bg-[#1a2f4e]','text-white');
    active.classList.remove('bg-white','border','border-gray-200','text-gray-600');

    document.querySelectorAll('.report-row').forEach(row => {
        if (status === 'all' || row.dataset.status === status) {
            row.style.display = '';
        } else {
            row.style.display = 'none';
        }
    });
}
</script>
@endpush
