@extends('layouts.app')
@section('title', 'Report an Issue')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-800">Report an Issue</h1>
        <p class="text-gray-500 text-sm mt-1">Help us improve our service by reporting problems</p>
    </div>

    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-8 mb-6">
        @if($errors->any())
            <div class="bg-red-50 border border-red-200 text-red-600 px-4 py-3 rounded-lg text-sm mb-6">
                @foreach($errors->all() as $error)
                    <p>• {{ $error }}</p>
                @endforeach
            </div>
        @endif

        <form method="POST" action="{{ route('user.report.store') }}">
            @csrf

            <div class="mb-5">
                <label class="block text-sm font-semibold text-[#1a2f4e] mb-2">
                    Issue Type <span class="text-red-500">*</span>
                </label>
                <select name="issue_type" required
                        class="w-full bg-gray-50 border border-gray-200 rounded-xl px-4 py-3.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition appearance-none">
                    <option value="" disabled selected>Select issue type...</option>
                    @foreach(['Delay', 'Fare Issue', 'Vehicle Condition', 'Route Change', 'Safety Concern', 'Staff Behavior', 'Other'] as $type)
                    <option value="{{ $type }}" {{ old('issue_type') === $type ? 'selected' : '' }}>{{ $type }}</option>
                    @endforeach
                </select>
            </div>

            <div class="mb-5">
                <label class="block text-sm font-semibold text-[#1a2f4e] mb-2">
                    Description <span class="text-red-500">*</span>
                </label>
                <textarea name="description" rows="5" required
                          placeholder="Please describe the issue in detail..."
                          class="w-full bg-gray-50 border border-gray-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition resize-none">{{ old('description') }}</textarea>
            </div>

            <div class="mb-6">
                <label class="block text-sm font-semibold text-[#1a2f4e] mb-2">Name (Optional)</label>
                <input type="text" name="name" value="{{ old('name', auth()->user()->name) }}"
                       placeholder="Your name"
                       class="w-full bg-gray-50 border border-gray-200 rounded-xl px-4 py-3.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition">
            </div>

            <button type="submit"
                    class="w-full bg-[#1a2f4e] text-white py-3.5 rounded-xl text-sm font-semibold hover:bg-[#243d5c] transition flex items-center justify-center gap-2">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/></svg>
                Submit Report
            </button>
            <p class="text-center text-xs text-gray-400 mt-3">* Required fields</p>
        </form>
    </div>

    {{-- Reporting Guidelines --}}
    <div class="bg-blue-50 rounded-2xl border border-blue-100 p-5">
        <h3 class="text-sm font-bold text-[#1a2f4e] mb-3">Reporting Guidelines</h3>
        <ul class="space-y-1.5 text-xs text-blue-700">
            <li>• Be as specific as possible about the issue</li>
            <li>• Include route number and time if applicable</li>
            <li>• Your reports help us improve service quality</li>
            <li>• For emergencies, please contact emergency services</li>
        </ul>
    </div>
</div>
@endsection
