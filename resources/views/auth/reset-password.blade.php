<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    
    <title>Reset Password - StudyForge AI</title>
    
    <script src="https://cdn.tailwindcss.com"></script>
    
    <style>
        body {
            background: linear-gradient(135deg, #0a0a0f 0%, #0f172a 100%);
            min-height: 100vh;
        }
        
        .gradient-text {
            background: linear-gradient(135deg, #8b5cf6, #00f3ff);
            background-clip: text;
            -webkit-background-clip: text;
            color: transparent;
        }
    </style>
    
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@100..900&display=swap" rel="stylesheet">
</head>
<body class="font-['Inter'] antialiased">
    <div class="min-h-screen flex items-center justify-center px-4">
        <div class="relative w-full max-w-md">
            <div class="bg-[#0f172a]/80 backdrop-blur-xl rounded-2xl border border-purple-500/30 p-8 shadow-2xl">
                <div class="text-center mb-8">
                    <div class="inline-flex items-center justify-center w-16 h-16 bg-gradient-to-r from-purple-600 to-blue-500 rounded-2xl mb-4">
                        <span class="text-3xl">🔐</span>
                    </div>
                    <h1 class="text-3xl font-bold gradient-text mb-2">Create New Password</h1>
                    <p class="text-gray-400">Enter your new password below</p>
                </div>
                
                <form method="POST" action="{{ route('password.update') }}" class="space-y-5">
                    @csrf
                    
                    <input type="hidden" name="token" value="{{ $token }}">
                    <input type="hidden" name="email" value="{{ $email }}">
                    
                    <div>
                        <label class="block text-gray-300 text-sm font-medium mb-2">New Password</label>
                        <input type="password" name="password" required
                               class="w-full px-4 py-3 bg-[#0a0a0f]/50 border border-purple-500/30 rounded-lg text-white focus:outline-none focus:border-purple-500 transition-all @error('password') border-red-500 @enderror">
                        @error('password')
                            <p class="mt-2 text-red-400 text-sm">{{ $message }}</p>
                        @enderror
                    </div>
                    
                    <div>
                        <label class="block text-gray-300 text-sm font-medium mb-2">Confirm Password</label>
                        <input type="password" name="password_confirmation" required
                               class="w-full px-4 py-3 bg-[#0a0a0f]/50 border border-purple-500/30 rounded-lg text-white focus:outline-none focus:border-purple-500 transition-all">
                    </div>
                    
                    <button type="submit" class="w-full py-3 bg-gradient-to-r from-purple-600 to-blue-500 text-white font-semibold rounded-lg hover:shadow-glow transition-all">
                        Reset Password
                    </button>
                </form>
            </div>
        </div>
    </div>
</body>
</html>