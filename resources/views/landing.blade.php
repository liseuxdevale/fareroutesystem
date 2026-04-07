<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Public Transport Fare & Route Information System</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-gradient-to-br from-blue-500 via-blue-600 to-blue-800 font-sans">

    {{-- Navbar --}}
    <nav class="flex items-center justify-between px-8 py-4">
        <div class="w-10 h-10 bg-white/20 rounded-full flex items-center justify-center">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h8M8 11h8M5 3h14a2 2 0 012 2v14a2 2 0 01-2 2H5a2 2 0 01-2-2V5a2 2 0 012-2z"/>
            </svg>
        </div>
        <div class="flex items-center gap-4">
            <a href="{{ route('login') }}" class="text-white text-sm font-medium hover:text-blue-100 transition">Login</a>
            <a href="{{ route('register') }}" class="border border-white text-white text-sm font-medium px-5 py-2 rounded-lg hover:bg-white hover:text-blue-700 transition">Sign Up</a>
        </div>
    </nav>

    {{-- Hero --}}
    <section class="text-center px-6 pt-16 pb-24">
        <div class="w-24 h-24 bg-white/20 rounded-full flex items-center justify-center mx-auto mb-8">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-12 h-12 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8 7h8M8 11h8M5 3h14a2 2 0 012 2v14a2 2 0 01-2 2H5a2 2 0 01-2-2V5a2 2 0 012-2z"/>
            </svg>
        </div>

        <h1 class="text-4xl md:text-5xl lg:text-6xl font-extrabold text-white leading-tight max-w-4xl mx-auto mb-5">
            Public Transport Fare and Route Information System
        </h1>
        <p class="text-blue-100 text-lg md:text-xl max-w-xl mx-auto mb-12">
            Making commuting efficient, predictable, and user-friendly
        </p>

        <div class="flex flex-col sm:flex-row items-center justify-center gap-4">
            <a href="{{ route('login') }}"
               class="flex items-center gap-2 bg-white text-blue-700 font-semibold px-8 py-3.5 rounded-full shadow-lg hover:bg-blue-50 transition text-sm">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                Find Route
            </a>
            <a href="{{ route('login') }}"
               class="flex items-center gap-2 bg-green-500 text-white font-semibold px-8 py-3.5 rounded-full shadow-lg hover:bg-green-600 transition text-sm">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                View Fare
            </a>
        </div>
    </section>

    {{-- Feature Cards --}}
    <section class="px-8 pb-16 max-w-5xl mx-auto grid grid-cols-1 md:grid-cols-3 gap-5">
        @php
            $features = [
                ['icon' => 'M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z M15 11a3 3 0 11-6 0 3 3 0 016 0z', 'title' => 'Accurate Route Information', 'desc' => 'Get precise routes and stop information for your journey'],
                ['icon' => 'M8 7h8M8 11h8M5 3h14a2 2 0 012 2v14a2 2 0 01-2 2H5a2 2 0 01-2-2V5a2 2 0 012-2z', 'title' => 'Best Route Assistance', 'desc' => 'Find the optimal route based on time and convenience'],
                ['icon' => 'M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z', 'title' => 'Updated Fare Display', 'desc' => 'View real-time fare information with detailed breakdowns'],
            ];
        @endphp
        @foreach($features as $f)
        <div class="bg-white/10 backdrop-blur-sm border border-white/20 rounded-2xl p-6 hover:bg-white/15 transition">
            <div class="text-green-400 mb-4">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-7 h-7" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="{{ $f['icon'] }}"/>
                </svg>
            </div>
            <h3 class="font-semibold text-white text-base mb-2">{{ $f['title'] }}</h3>
            <p class="text-blue-100 text-sm leading-relaxed">{{ $f['desc'] }}</p>
        </div>
        @endforeach
    </section>

</body>
</html>
