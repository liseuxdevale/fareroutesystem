<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login — Transit Info System</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-gradient-to-br from-blue-500 via-blue-600 to-blue-800 font-sans flex flex-col items-center justify-start pt-6 px-4">

    <div class="w-full max-w-md">
        <a href="{{ route('landing') }}" class="flex items-center gap-2 text-white text-sm mb-8 hover:text-blue-100 transition">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
            Back to Home
        </a>

        <div class="text-center mb-8">
            <div class="w-16 h-16 bg-white/20 rounded-full flex items-center justify-center mx-auto mb-4">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-8 h-8 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8 7h8M8 11h8M5 3h14a2 2 0 012 2v14a2 2 0 01-2 2H5a2 2 0 01-2-2V5a2 2 0 012-2z"/>
                </svg>
            </div>
            <h1 class="text-3xl font-bold text-white">Welcome Back</h1>
            <p class="text-blue-100 text-sm mt-1">Login to access your account</p>
        </div>

        <div class="bg-white rounded-2xl shadow-2xl p-8">
            <h2 class="text-xl font-bold text-gray-800 mb-1">Login</h2>
            <p class="text-gray-400 text-sm mb-6">Choose your role and login</p>

            @if($errors->any())
                <div class="bg-red-50 border border-red-200 text-red-600 px-4 py-3 rounded-lg text-sm mb-5">
                    {{ $errors->first() }}
                </div>
            @endif

            {{-- Role Selector --}}
            <div class="relative flex bg-gray-100 rounded-full p-1 mb-6">
                <div id="roleSlider"
                     class="absolute top-1 left-1 h-[calc(100%-8px)] bg-white rounded-full shadow transition-all duration-300 ease-in-out"
                     style="width: calc(33.33% - 4px);"></div>
                @foreach(['user', 'admin', 'moderator'] as $r)
                <button type="button" onclick="setRole('{{ $r }}')"
                        data-role="{{ $r }}"
                        class="role-tab relative z-10 flex-1 py-2 text-sm font-medium text-center transition-colors duration-200 rounded-full"
                        style="color: {{ $r === 'user' ? '#1a2f4e' : '#9ca3af' }}">
                    {{ ucfirst($r) }}
                </button>
                @endforeach
            </div>

            <form method="POST" action="{{ route('login') }}">
                @csrf
                <input type="hidden" name="role" id="roleInput" value="user">

                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Email</label>
                    <input type="email" name="email" value="{{ old('email') }}" required
                           class="w-full bg-gray-50 border border-gray-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition">
                </div>
                <div class="mb-6">
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Password</label>
                    <input type="password" name="password" required
                           class="w-full bg-gray-50 border border-gray-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition">
                </div>

                <button type="submit" id="loginBtn"
                        class="w-full bg-[#1a2f4e] text-white py-3.5 rounded-xl text-sm font-semibold hover:bg-[#243d5c] transition">
                    Login as User
                </button>
            </form>

            <p class="text-center text-sm text-gray-500 mt-5">
                Don't have an account?
                <a href="{{ route('register') }}" class="text-blue-600 font-semibold hover:underline">Sign Up</a>
            </p>
        </div>
    </div>

    <script>
        const roles = ['user', 'admin', 'moderator'];

        function setRole(role) {
            const idx = roles.indexOf(role);
            const slider = document.getElementById('roleSlider');
            const pct = idx * 33.33;
            slider.style.left = `calc(${pct}% + 4px)`;

            document.getElementById('roleInput').value = role;
            document.getElementById('loginBtn').textContent = `Login as ${role.charAt(0).toUpperCase() + role.slice(1)}`;

            document.querySelectorAll('.role-tab').forEach(btn => {
                btn.style.color = btn.dataset.role === role ? '#1a2f4e' : '#9ca3af';
                btn.style.fontWeight = btn.dataset.role === role ? '700' : '500';
            });
        }

        // Initialize
        setRole('user');
    </script>
</body>
</html>
