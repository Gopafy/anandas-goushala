<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Forgot Password — Admin</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-charcoal min-h-screen flex items-center justify-center font-sans">
    <div class="absolute top-0 left-1/4 w-96 h-96 bg-saffron rounded-full opacity-10 blur-3xl"></div>

    <div class="relative z-10 w-full max-w-md px-4">
        <div class="text-center mb-8">
            <h1 class="text-3xl font-heading font-bold text-white">Reset Password</h1>
            <p class="text-cream/50 text-sm mt-1">We'll send a 6-digit OTP to your email</p>
        </div>
        <div class="bg-white/5 backdrop-blur border border-white/10 rounded-3xl p-8">
            @if($errors->any())
                <div class="mb-4 bg-red-500/10 border border-red-500/20 text-red-400 px-4 py-3 rounded-xl text-sm">{{ $errors->first() }}</div>
            @endif
            <form action="{{ route('admin.forgot-password.post') }}" method="POST" class="space-y-5">
                @csrf
                <div>
                    <label class="block text-sm font-medium text-cream/70 mb-2">Registered Email</label>
                    <input type="email" name="email" required
                           class="w-full bg-white/10 border border-white/20 rounded-xl px-4 py-3 text-white placeholder-cream/30 focus:outline-none focus:ring-2 focus:ring-saffron/50 focus:border-saffron"
                           placeholder="admin@example.com">
                </div>
                <button type="submit" class="w-full bg-saffron hover:bg-ochre text-white font-bold py-4 rounded-xl transition-colors">
                    Send OTP
                </button>
            </form>
            <div class="mt-4 text-center">
                <a href="{{ route('admin.login') }}" class="text-sm text-cream/50 hover:text-saffron transition-colors">← Back to Login</a>
            </div>
        </div>
    </div>
</body>
</html>
