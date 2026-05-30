<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Password — Admin</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-charcoal min-h-screen flex items-center justify-center font-sans">
    <div class="relative z-10 w-full max-w-md px-4">
        <div class="text-center mb-8">
            <h1 class="text-3xl font-heading font-bold text-white">New Password</h1>
            <p class="text-cream/50 text-sm mt-1">Choose a strong new password</p>
        </div>
        <div class="bg-white/5 backdrop-blur border border-white/10 rounded-3xl p-8">
            @if($errors->any())
                <div class="mb-4 bg-red-500/10 border border-red-500/20 text-red-400 px-4 py-3 rounded-xl text-sm">{{ $errors->first() }}</div>
            @endif
            <form action="{{ route('admin.reset-password.post') }}" method="POST" class="space-y-5">
                @csrf
                <div>
                    <label class="block text-sm font-medium text-cream/70 mb-2">New Password</label>
                    <input type="password" name="password" required minlength="8"
                           class="w-full bg-white/10 border border-white/20 rounded-xl px-4 py-3 text-white placeholder-cream/30 focus:outline-none focus:ring-2 focus:ring-saffron/50 focus:border-saffron">
                </div>
                <div>
                    <label class="block text-sm font-medium text-cream/70 mb-2">Confirm Password</label>
                    <input type="password" name="password_confirmation" required
                           class="w-full bg-white/10 border border-white/20 rounded-xl px-4 py-3 text-white placeholder-cream/30 focus:outline-none focus:ring-2 focus:ring-saffron/50 focus:border-saffron">
                </div>
                <button type="submit" class="w-full bg-saffron hover:bg-ochre text-white font-bold py-4 rounded-xl transition-colors">
                    Reset Password
                </button>
            </form>
        </div>
    </div>
</body>
</html>
