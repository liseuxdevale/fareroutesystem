@extends('layouts.admin')
@section('title', 'Fare Management')

@section('content')
<div class="flex items-start justify-between mb-8">
    <div>
        <h1 class="text-2xl font-bold text-gray-800">Fare Management</h1>
        <p class="text-gray-500 text-sm mt-1">Update and manage route fares</p>
    </div>
    <a href="#" class="flex items-center gap-2 bg-gray-700 text-white px-4 py-2.5 rounded-xl text-sm font-medium hover:bg-gray-800 transition">
        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
        Download PDF
    </a>
</div>

<div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden mb-8">
    <table class="w-full text-sm">
        <thead>
            <tr class="bg-[#1a2f4e] text-white">
                <th class="px-6 py-4 text-left font-semibold text-xs uppercase tracking-wide">Route ID</th>
                <th class="px-6 py-4 text-left font-semibold text-xs uppercase tracking-wide">Route Name</th>
                <th class="px-6 py-4 text-left font-semibold text-xs uppercase tracking-wide">Base Fare ($)</th>
                <th class="px-6 py-4 text-left font-semibold text-xs uppercase tracking-wide">Peak Surcharge ($)</th>
                <th class="px-6 py-4 text-left font-semibold text-xs uppercase tracking-wide">Weekend Rate ($)</th>
                <th class="px-6 py-4 text-left font-semibold text-xs uppercase tracking-wide">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-50">
            @forelse($routes as $route)
            <tr class="hover:bg-gray-50 transition">
                <td class="px-6 py-4 font-medium text-gray-800">{{ $route->route_id }}</td>
                <td class="px-6 py-4 text-gray-600">{{ $route->start_location }} to {{ $route->end_location }}</td>
                <td class="px-6 py-4 text-gray-700">{{ number_format($route->fare->base_fare ?? 0, 2) }}</td>
                <td class="px-6 py-4 text-gray-700">{{ number_format($route->fare->peak_surcharge ?? 0, 2) }}</td>
                <td class="px-6 py-4 text-gray-700">{{ number_format($route->fare->weekend_rate ?? 0, 2) }}</td>
                <td class="px-6 py-4">
                    <button onclick="openFareModal({{ $route->id }}, '{{ $route->route_id }}', '{{ $route->start_location }} to {{ $route->end_location }}', {{ $route->fare->base_fare ?? 0 }}, {{ $route->fare->peak_surcharge ?? 0 }}, {{ $route->fare->weekend_rate ?? 0 }})"
                            class="bg-[#1a2f4e] text-white px-4 py-1.5 rounded-lg text-xs font-semibold hover:bg-[#243d5c] transition">
                        Edit
                    </button>
                </td>
            </tr>
            @empty
            <tr><td colspan="6" class="px-6 py-12 text-center text-gray-400 text-sm">No routes found.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

{{-- Guidelines --}}
<div class="bg-blue-50 rounded-2xl border border-blue-100 p-6">
    <h3 class="font-bold text-[#1a2f4e] mb-3 text-sm">Fare Management Guidelines</h3>
    <ul class="space-y-1.5 text-xs text-blue-700">
        <li>• All fare changes are logged in the system</li>
        <li>• Changes reflect immediately after saving</li>
        <li>• Peak surcharge applies during rush hours (7–9 AM, 5–7 PM)</li>
        <li>• Weekend rates apply on Saturdays and Sundays</li>
    </ul>
</div>

{{-- Edit Fare Modal --}}
<div id="fareModal" class="hidden fixed inset-0 bg-black/40 backdrop-blur-sm flex items-center justify-center z-50 p-4">
    <div class="bg-white rounded-2xl shadow-2xl w-full max-w-md">
        <div class="p-8">
            <h2 class="text-xl font-bold text-[#1a2f4e] mb-1">Edit Fare</h2>
            <p id="fareRouteName" class="text-sm text-gray-400 mb-6"></p>
            <form method="POST" id="fareForm">
                @csrf @method('PUT')
                <div class="mb-4">
                    <label class="block text-sm font-semibold text-[#1a2f4e] mb-1.5">Base Fare ($)</label>
                    <input type="number" name="base_fare" id="editBaseFare" step="0.01" min="0" required
                           class="w-full bg-gray-50 border border-gray-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
                <div class="mb-4">
                    <label class="block text-sm font-semibold text-[#1a2f4e] mb-1.5">Peak Surcharge ($)</label>
                    <input type="number" name="peak_surcharge" id="editPeak" step="0.01" min="0" required
                           class="w-full bg-gray-50 border border-gray-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
                <div class="mb-6">
                    <label class="block text-sm font-semibold text-[#1a2f4e] mb-1.5">Weekend Rate ($)</label>
                    <input type="number" name="weekend_rate" id="editWeekend" step="0.01" min="0" required
                           class="w-full bg-gray-50 border border-gray-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
                <div class="flex gap-3">
                    <button type="button" onclick="document.getElementById('fareModal').classList.add('hidden')"
                            class="flex-1 bg-gray-100 text-gray-700 py-3 rounded-xl text-sm font-semibold hover:bg-gray-200 transition">Cancel</button>
                    <button type="submit"
                            class="flex-1 bg-green-500 text-white py-3 rounded-xl text-sm font-semibold hover:bg-green-600 transition">Save Changes</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
function openFareModal(id, routeId, name, base, peak, weekend) {
    document.getElementById('fareForm').action = `/admin/fares/${id}`;
    document.getElementById('fareRouteName').textContent = `Route ${routeId} — ${name}`;
    document.getElementById('editBaseFare').value = base;
    document.getElementById('editPeak').value = peak;
    document.getElementById('editWeekend').value = weekend;
    document.getElementById('fareModal').classList.remove('hidden');
}
</script>
@endpush
