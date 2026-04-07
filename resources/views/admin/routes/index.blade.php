@extends('layouts.admin')
@section('title', 'Route Management')

@section('content')
<div class="flex items-start justify-between mb-8">
    <div>
        <h1 class="text-2xl font-bold text-gray-800">Route Management</h1>
        <p class="text-gray-500 text-sm mt-1">Add, edit, or remove routes</p>
    </div>
    <div class="flex gap-3">
        <a href="#" class="flex items-center gap-2 bg-gray-700 text-white px-4 py-2.5 rounded-xl text-sm font-medium hover:bg-gray-800 transition">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
            Download PDF
        </a>
        <button onclick="document.getElementById('addModal').classList.remove('hidden')"
                class="flex items-center gap-2 bg-green-500 text-white px-4 py-2.5 rounded-xl text-sm font-semibold hover:bg-green-600 transition">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            Add Route
        </button>
    </div>
</div>

<div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
    <table class="w-full text-sm">
        <thead>
            <tr class="bg-[#1a2f4e] text-white">
                <th class="px-6 py-4 text-left font-semibold text-xs uppercase tracking-wide">Route ID</th>
                <th class="px-6 py-4 text-left font-semibold text-xs uppercase tracking-wide">Start</th>
                <th class="px-6 py-4 text-left font-semibold text-xs uppercase tracking-wide">End</th>
                <th class="px-6 py-4 text-left font-semibold text-xs uppercase tracking-wide">Stops</th>
                <th class="px-6 py-4 text-left font-semibold text-xs uppercase tracking-wide">Type</th>
                <th class="px-6 py-4 text-left font-semibold text-xs uppercase tracking-wide">Status</th>
                <th class="px-6 py-4 text-left font-semibold text-xs uppercase tracking-wide">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-50">
            @forelse($routes as $route)
            <tr class="hover:bg-gray-50 transition">
                <td class="px-6 py-4 font-medium text-gray-800">{{ $route->route_id }}</td>
                <td class="px-6 py-4 text-gray-600">{{ $route->start_location }}</td>
                <td class="px-6 py-4 text-gray-600">{{ $route->end_location }}</td>
                <td class="px-6 py-4 text-gray-600">{{ $route->number_of_stops }}</td>
                <td class="px-6 py-4 text-gray-600">{{ $route->type }}</td>
                <td class="px-6 py-4">
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                        {{ $route->status === 'active' ? 'text-green-700 bg-green-100' : 'text-gray-500 bg-gray-100' }}">
                        {{ ucfirst($route->status) }}
                    </span>
                </td>
                <td class="px-6 py-4">
                    <div class="flex items-center gap-3">
                        <button onclick="openEditModal({{ $route->id }}, '{{ $route->route_id }}', '{{ $route->start_location }}', '{{ $route->end_location }}', {{ $route->number_of_stops }}, '{{ $route->type }}', '{{ $route->status }}')"
                                class="text-blue-500 hover:text-blue-700 transition">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                        </button>
                        <form method="POST" action="{{ route('admin.routes.destroy', $route) }}"
                              onsubmit="return confirm('Delete Route {{ $route->route_id }}?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="text-red-400 hover:text-red-600 transition">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                            </button>
                        </form>
                    </div>
                </td>
            </tr>
            @empty
            <tr><td colspan="7" class="px-6 py-12 text-center text-gray-400 text-sm">No routes found. Add one to get started.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

{{-- Add Route Modal --}}
<div id="addModal" class="hidden fixed inset-0 bg-black/40 backdrop-blur-sm flex items-center justify-center z-50 p-4">
    <div class="bg-white rounded-2xl shadow-2xl w-full max-w-md">
        <div class="p-8">
            <h2 class="text-xl font-bold text-[#1a2f4e] mb-6">Add New Route</h2>
            <form method="POST" action="{{ route('admin.routes.store') }}">
                @csrf
                <div class="mb-4">
                    <label class="block text-sm font-semibold text-[#1a2f4e] mb-1.5">Route ID</label>
                    <input name="route_id" required class="w-full bg-gray-50 border border-gray-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
                <div class="mb-4">
                    <label class="block text-sm font-semibold text-[#1a2f4e] mb-1.5">Start Location</label>
                    <input name="start_location" required class="w-full bg-gray-50 border border-gray-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
                <div class="mb-4">
                    <label class="block text-sm font-semibold text-[#1a2f4e] mb-1.5">End Location</label>
                    <input name="end_location" required class="w-full bg-gray-50 border border-gray-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
                <div class="mb-4">
                    <label class="block text-sm font-semibold text-[#1a2f4e] mb-1.5">Number of Stops</label>
                    <input name="number_of_stops" type="number" min="1" required class="w-full bg-gray-50 border border-gray-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
                <div class="mb-6">
                    <label class="block text-sm font-semibold text-[#1a2f4e] mb-1.5">Type</label>
                    <select name="type" required class="w-full bg-gray-50 border border-gray-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                        @foreach(['Express Bus', 'Regular Bus', 'Metro', 'Light Rail'] as $t)
                        <option>{{ $t }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="flex gap-3">
                    <button type="button" onclick="document.getElementById('addModal').classList.add('hidden')"
                            class="flex-1 bg-gray-100 text-gray-700 py-3 rounded-xl text-sm font-semibold hover:bg-gray-200 transition">Cancel</button>
                    <button type="submit"
                            class="flex-1 bg-green-500 text-white py-3 rounded-xl text-sm font-semibold hover:bg-green-600 transition">Add Route</button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- Edit Modal --}}
<div id="editModal" class="hidden fixed inset-0 bg-black/40 backdrop-blur-sm flex items-center justify-center z-50 p-4">
    <div class="bg-white rounded-2xl shadow-2xl w-full max-w-md">
        <div class="p-8">
            <h2 class="text-xl font-bold text-[#1a2f4e] mb-6">Edit Route</h2>
            <form method="POST" id="editForm">
                @csrf @method('PUT')
                <div class="mb-4">
                    <label class="block text-sm font-semibold text-[#1a2f4e] mb-1.5">Start Location</label>
                    <input name="start_location" id="editStart" required class="w-full bg-gray-50 border border-gray-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
                <div class="mb-4">
                    <label class="block text-sm font-semibold text-[#1a2f4e] mb-1.5">End Location</label>
                    <input name="end_location" id="editEnd" required class="w-full bg-gray-50 border border-gray-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
                <div class="mb-4">
                    <label class="block text-sm font-semibold text-[#1a2f4e] mb-1.5">Number of Stops</label>
                    <input name="number_of_stops" id="editStops" type="number" required class="w-full bg-gray-50 border border-gray-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
                <div class="mb-4">
                    <label class="block text-sm font-semibold text-[#1a2f4e] mb-1.5">Type</label>
                    <select name="type" id="editType" class="w-full bg-gray-50 border border-gray-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                        @foreach(['Express Bus', 'Regular Bus', 'Metro', 'Light Rail'] as $t)
                        <option>{{ $t }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="mb-6">
                    <label class="block text-sm font-semibold text-[#1a2f4e] mb-1.5">Status</label>
                    <select name="status" id="editStatus" class="w-full bg-gray-50 border border-gray-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <option value="active">Active</option>
                        <option value="inactive">Inactive</option>
                    </select>
                </div>
                <div class="flex gap-3">
                    <button type="button" onclick="document.getElementById('editModal').classList.add('hidden')"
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
function openEditModal(id, routeId, start, end, stops, type, status) {
    document.getElementById('editForm').action = `/admin/routes/${id}`;
    document.getElementById('editStart').value = start;
    document.getElementById('editEnd').value = end;
    document.getElementById('editStops').value = stops;
    document.getElementById('editType').value = type;
    document.getElementById('editStatus').value = status;
    document.getElementById('editModal').classList.remove('hidden');
}
</script>
@endpush
