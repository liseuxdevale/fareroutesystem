@extends('layouts.app')
@section('title', 'Report Submitted')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-800">Report an Issue</h1>
        <p class="text-gray-500 text-sm mt-1">Help us improve our service by reporting problems</p>
    </div>

    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-16 text-center">
        <div class="w-20 h-20 mx-auto mb-6 flex items-center justify-center">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-20 h-20 text-green-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
        </div>
        <h2 class="text-xl font-bold text-[#1a2f4e] mb-3">Report Submitted Successfully!</h2>
        <p class="text-gray-500 text-sm mb-1">Thank you for your feedback.</p>
        <p class="text-gray-400 text-sm mb-8">We'll review your report and take appropriate action.</p>
        <div class="flex flex-col sm:flex-row gap-3 justify-center">
            <a href="{{ route('user.dashboard') }}"
               class="bg-[#1a2f4e] text-white px-8 py-3 rounded-xl text-sm font-semibold hover:bg-[#243d5c] transition">
                Back to Dashboard
            </a>
            <a href="{{ route('user.report.create') }}"
               class="bg-gray-100 text-gray-700 px-8 py-3 rounded-xl text-sm font-semibold hover:bg-gray-200 transition">
                Submit Another Report
            </a>
        </div>
    </div>
</div>
@endsection
