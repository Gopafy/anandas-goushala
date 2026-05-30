<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login — Anandas Goushala</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-charcoal min-h-screen flex items-center justify-center font-sans relative overflow-hidden">
    <!-- Background orbs -->
    <div class="absolute top-0 left-1/4 w-96 h-96 bg-saffron rounded-full opacity-10 blur-3xl"></div>
    <div class="absolute bottom-0 right-1/4 w-96 h-96 bg-ochre rounded-full opacity-10 blur-3xl"></div>

    <div class="relative z-10 w-full max-w-md px-4">
        <!-- Logo -->
        <div class="text-center mb-8 flex flex-col items-center">
            <img src="{{ asset('assets/images/logo.png') }}" alt="Anandas Goushala" class="h-24 w-auto mb-2 bg-white/10 rounded-2xl p-2 backdrop-blur">
            <p class="text-cream/50 text-sm mt-1">Admin Panel — Secure Access</p>
        </div>

        <div class="bg-white/5 backdrop-blur border border-white/10 rounded-3xl p-8 shadow-2xl">
            <h2 class="text-xl font-heading font-bold text-white mb-6">Sign In</h2>

            @if($errors->any())
                <div class="mb-4 bg-red-500/10 border border-red-500/20 text-red-400 px-4 py-3 rounded-xl text-sm">
                    {{ $errors->first() }}
                </div>
            @endif

            @if(session('success'))
                <div class="mb-4 bg-green-500/10 border border-green-500/20 text-green-400 px-4 py-3 rounded-xl text-sm">
                    {{ session('success') }}
                </div>
            @endif

            <form action="{{ route('admin.login.post') }}" method="POST" class="space-y-5">
                @csrf
                <div>
                    <label class="block text-sm font-medium text-cream/70 mb-2">Email Address</label>
                    <input type="email" name="email" value="{{ old('email') }}" required
                           class="w-full bg-white/10 border border-white/20 rounded-xl px-4 py-3 text-white placeholder-cream/30 focus:outline-none focus:ring-2 focus:ring-saffron/50 focus:border-saffron transition-colors"
                           placeholder="admin@anandasgoushala.org">
                </div>
                <div>
                    <label class="block text-sm font-medium text-cream/70 mb-2">Password</label>
                    <input type="password" name="password" required
                           class="w-full bg-white/10 border border-white/20 rounded-xl px-4 py-3 text-white placeholder-cream/30 focus:outline-none focus:ring-2 focus:ring-saffron/50 focus:border-saffron transition-colors"
                           placeholder="••••••••">
                </div>
                <button type="submit" class="w-full bg-saffron hover:bg-ochre text-white font-bold py-4 rounded-xl transition-colors shadow-lg">
                    Sign In to Admin Panel
                </button>
            </form>

            <div class="mt-6 text-center">
                <a href="{{ route('admin.forgot-password') }}" class="text-sm text-cream/50 hover:text-saffron transition-colors">
                    Forgot your password?
                </a>
            </div>
        </div>

        <p class="text-center text-xs text-cream/30 mt-6">
            &copy; {{ date('Y') }} Anandas Goushala. All rights reserved.
        </p>
    </div>
</body>
</html>
