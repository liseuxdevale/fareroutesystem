@extends('layouts.moderator')
@section('title', 'Review Reports')

@section('content')
<div class="mb-8">
    <h1 class="text-2xl font-bold text-gray-800">Review Reports</h1>
    <p class="text-gray-500 text-sm mt-1">Approve or flag user-submitted issues</p>
</div>

{{-- Summary Cards --}}
<div class="grid grid-cols-2 xl:grid-cols-4 gap-4 mb-6">
    @php
        $cards = [
            ['label' => 'Total Reports', 'value' => $total,    'color' => 'text-gray-800'],
            ['label' => 'Pending',        'value' => $pending,  'color' => 'text-orange-500'],
            ['label' => 'Approved',       'value' => $approved, 'color' => 'text-green-600'],
            ['label' => 'Flagged',        'value' => $flagged,  'color' => 'text-red-500'],
        ];
    @endphp
    @foreach($cards as $c)
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5">
        <p class="text-2xl font-bold {{ $c['color'] }}">{{ $c['value'] }}</p>
        <p class="text-xs text-gray-400 mt-1">{{ $c['label'] }}</p>
    </div>
    @endforeach
</div>

{{-- Filter Tabs --}}
<div class="flex gap-2 mb-5">
    @foreach(['all', 'pending', 'approved', 'flagged'] as $tab)
    <button onclick="filterTab('{{ $tab }}')" id="tab-{{ $tab }}"
            class="tab-btn px-4 py-2 rounded-lg text-sm font-medium transition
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
                <th class="px-5 py-4 text-left font-semibold text-xs uppercase tracking-wide">ID</th>
                <th class="px-5 py-4 text-left font-semibold text-xs uppercase tracking-wide">Issue Type</th>
                <th class="px-5 py-4 text-left font-semibold text-xs uppercase tracking-wide">Description</th>
                <th class="px-5 py-4 text-left font-semibold text-xs uppercase tracking-wide">User</th>
                <th class="px-5 py-4 text-left font-semibold text-xs uppercase tracking-wide">Date</th>
                <th class="px-5 py-4 text-left font-semibold text-xs uppercase tracking-wide">Status</th>
                <th class="px-5 py-4 text-left font-semibold text-xs uppercase tracking-wide">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-50" id="reportsBody">
            @forelse($reports as $report)
            <tr class="hover:bg-gray-50 transition report-row" data-status="{{ $report->status }}">
                <td class="px-5 py-4 text-gray-500 font-medium">#{{ $report->id }}</td>
                <td class="px-5 py-4">
                    @php
                        $tagColors = ['Delay'=>'bg-blue-100 text-blue-700','Fare Issue'=>'bg-yellow-100 text-yellow-700','Vehicle Condition'=>'bg-purple-100 text-purple-700','Route Change'=>'bg-green-100 text-green-700','Safety Concern'=>'bg-red-100 text-red-700','Staff Behavior'=>'bg-indigo-100 text-indigo-700','Other'=>'bg-gray-100 text-gray-600'];
                    @endphp
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $tagColors[$report->issue_type] ?? 'bg-gray-100 text-gray-600' }}">
                        {{ $report->issue_type }}
                    </span>
                </td>
                <td class="px-5 py-4 text-gray-600 max-w-xs truncate">{{ $report->description }}</td>
                <td class="px-5 py-4 text-gray-600">{{ $report->name ?? $report->user?->name ?? 'Anonymous' }}</td>
                <td class="px-5 py-4 text-gray-400 text-xs">{{ $report->created_at->format('Y-m-d') }}</td>
                <td class="px-5 py-4">
                    @if($report->status === 'approved')
                        <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-700">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                            Approved
                        </span>
                    @elseif($report->status === 'flagged')
                        <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-700">
                            🚩 Flagged
                        </span>
                    @else
                        <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-xs font-medium bg-orange-100 text-orange-700">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3"/></svg>
                            Pending
                        </span>
                    @endif
                </td>
                <td class="px-5 py-4">
                    @if($report->status === 'pending')
                    <div class="flex items-center gap-2">
                        <form method="POST" action="{{ route('moderator.reports.approve', $report) }}">
                            @csrf @method('PUT')
                            <button type="submit" class="flex items-center gap-1 bg-green-500 text-white px-3 py-1.5 rounded-lg text-xs font-semibold hover:bg-green-600 transition">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                Approve
                            </button>
                        </form>
                        <form method="POST" action="{{ route('moderator.reports.flag', $report) }}">
                            @csrf @method('PUT')
                            <button type="submit" class="flex items-center gap-1 bg-red-500 text-white px-3 py-1.5 rounded-lg text-xs font-semibold hover:bg-red-600 transition">
                                🚩 Flag
                            </button>
                        </form>
                    </div>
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
function filterTab(status) {
    document.querySelectorAll('.tab-btn').forEach(btn => {
        btn.classList.remove('bg-[#1a2f4e]', 'text-white');
        btn.classList.add('bg-white', 'border', 'border-gray-200', 'text-gray-600');
    });
    const active = document.getElementById('tab-' + status);
    active.classList.add('bg-[#1a2f4e]', 'text-white');
    active.classList.remove('bg-white', 'border', 'border-gray-200', 'text-gray-600');

    document.querySelectorAll('.report-row').forEach(row => {
        row.style.display = (status === 'all' || row.dataset.status === status) ? '' : 'none';
    });
}
</script>
@endpush
