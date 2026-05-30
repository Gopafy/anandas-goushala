<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verify OTP — Admin</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-charcoal min-h-screen flex items-center justify-center font-sans">
    <div class="relative z-10 w-full max-w-md px-4">
        <div class="text-center mb-8">
            <h1 class="text-3xl font-heading font-bold text-white">Enter OTP</h1>
            <p class="text-cream/50 text-sm mt-1">OTP sent to <strong class="text-saffron">{{ $email }}</strong></p>
        </div>
        <div class="bg-white/5 backdrop-blur border border-white/10 rounded-3xl p-8">
            @if($errors->any())
                <div class="mb-4 bg-red-500/10 border border-red-500/20 text-red-400 px-4 py-3 rounded-xl text-sm">{{ $errors->first() }}</div>
            @endif
            @if(session('info'))
                <div class="mb-4 bg-blue-500/10 border border-blue-500/20 text-blue-400 px-4 py-3 rounded-xl text-sm">{{ session('info') }}</div>
            @endif
            <form action="{{ route('admin.verify-otp.post') }}" method="POST" class="space-y-5">
                @csrf
                <input type="hidden" name="email" value="{{ $email }}">
                <div>
                    <label class="block text-sm font-medium text-cream/70 mb-2">6-Digit OTP</label>
                    <input type="text" name="otp" maxlength="6" required
                           class="w-full bg-white/10 border border-white/20 rounded-xl px-4 py-4 text-white text-center text-2xl font-bold tracking-widest placeholder-cream/20 focus:outline-none focus:ring-2 focus:ring-saffron/50 focus:border-saffron"
                           placeholder="000000">
                </div>
                <button type="submit" class="w-full bg-saffron hover:bg-ochre text-white font-bold py-4 rounded-xl transition-colors">
                    Verify OTP
                </button>
            </form>
            <div class="mt-4 text-center">
                <a href="{{ route('admin.forgot-password') }}" class="text-sm text-cream/50 hover:text-saffron transition-colors">Resend OTP</a>
            </div>
        </div>
    </div>
</body>
</html>
