@extends('layouts.moderator')
@section('title', 'Fare Regulation')

@section('content')
<div class="mb-8">
    <h1 class="text-2xl font-bold text-gray-800">Fare Regulation</h1>
    <p class="text-gray-500 text-sm mt-1">Adjust fare rates for routes</p>
</div>

{{-- Notice Banner --}}
<div class="bg-orange-50 border border-orange-200 rounded-2xl p-5 mb-7 flex items-start gap-3">
    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-orange-500 flex-shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
    </svg>
    <div>
        <p class="text-sm font-bold text-orange-700">Moderator Fare Regulation</p>
        <p class="text-sm text-orange-600 mt-0.5">As a moderator, you can regulate fare rates. All changes are logged and subject to admin review. Please ensure fare adjustments are reasonable and justified.</p>
    </div>
</div>

{{-- Fare Table --}}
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
                    <button onclick="openRegulateModal({{ $route->id }}, '{{ $route->route_id }}', '{{ $route->start_location }} to {{ $route->end_location }}', {{ $route->fare->base_fare ?? 0 }}, {{ $route->fare->peak_surcharge ?? 0 }}, {{ $route->fare->weekend_rate ?? 0 }})"
                            class="bg-[#1a2f4e] text-white px-4 py-1.5 rounded-lg text-xs font-semibold hover:bg-[#243d5c] transition">
                        Regulate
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
    <h3 class="font-bold text-[#1a2f4e] mb-3 text-sm">Fare Regulation Guidelines</h3>
    <ul class="space-y-1.5 text-xs text-blue-700">
        <li>• All fare changes are logged and timestamped</li>
        <li>• Changes must be reasonable and within ±20% of current rates</li>
        <li>• Peak surcharge applies during rush hours (7–9 AM, 5–7 PM)</li>
        <li>• Weekend rates apply on Saturdays and Sundays</li>
        <li>• Admin can review and override any fare changes</li>
    </ul>
</div>

{{-- Regulate Modal --}}
<div id="regulateModal" class="hidden fixed inset-0 bg-black/40 backdrop-blur-sm flex items-center justify-center z-50 p-4">
    <div class="bg-white rounded-2xl shadow-2xl w-full max-w-md">
        <div class="p-8">
            <h2 class="text-xl font-bold text-[#1a2f4e] mb-1">Regulate Fare</h2>
            <p id="regulateRouteName" class="text-sm text-gray-400 mb-6"></p>

            <div class="bg-orange-50 border border-orange-200 rounded-xl p-3 mb-5 text-xs text-orange-600">
                ⚠ Changes are subject to admin review and logged automatically.
            </div>

            <form method="POST" id="regulateForm">
                @csrf @method('PUT')
                <div class="mb-4">
                    <label class="block text-sm font-semibold text-[#1a2f4e] mb-1.5">Base Fare ($)</label>
                    <input type="number" name="base_fare" id="regBaseFare" step="0.01" min="0" required
                           class="w-full bg-gray-50 border border-gray-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
                <div class="mb-4">
                    <label class="block text-sm font-semibold text-[#1a2f4e] mb-1.5">Peak Surcharge ($)</label>
                    <input type="number" name="peak_surcharge" id="regPeak" step="0.01" min="0" required
                           class="w-full bg-gray-50 border border-gray-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
                <div class="mb-6">
                    <label class="block text-sm font-semibold text-[#1a2f4e] mb-1.5">Weekend Rate ($)</label>
                    <input type="number" name="weekend_rate" id="regWeekend" step="0.01" min="0" required
                           class="w-full bg-gray-50 border border-gray-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
                <div class="flex gap-3">
                    <button type="button" onclick="document.getElementById('regulateModal').classList.add('hidden')"
                            class="flex-1 bg-gray-100 text-gray-700 py-3 rounded-xl text-sm font-semibold hover:bg-gray-200 transition">Cancel</button>
                    <button type="submit"
                            class="flex-1 bg-[#1a2f4e] text-white py-3 rounded-xl text-sm font-semibold hover:bg-[#243d5c] transition">Save Changes</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
function openRegulateModal(id, routeId, name, base, peak, weekend) {
    document.getElementById('regulateForm').action = `/moderator/fares/${id}`;
    document.getElementById('regulateRouteName').textContent = `Route ${routeId} — ${name}`;
    document.getElementById('regBaseFare').value = base;
    document.getElementById('regPeak').value = peak;
    document.getElementById('regWeekend').value = weekend;
    document.getElementById('regulateModal').classList.remove('hidden');
}
</script>
@endpush
