<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="light">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    
    <title>Reset Password - StudyForge AI</title>
    
    <script src="https://cdn.tailwindcss.com"></script>
    
    <style>
        body {
            background: linear-gradient(135deg, #f0fdf4 0%, #f3e8ff 100%);
            min-height: 100vh;
        }
        
        .gradient-text {
            background: linear-gradient(135deg, #22c55e, #8b5cf6);
            background-clip: text;
            -webkit-background-clip: text;
            color: transparent;
        }
        
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        .animate-fade-in-up {
            animation: fadeInUp 0.5s ease-out;
        }
        
        .hover-glow:hover {
            box-shadow: 0 0 20px rgba(34, 197, 94, 0.2);
        }
    </style>
    
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@100..900&display=swap" rel="stylesheet">
</head>
<body class="font-['Inter'] antialiased">
    <div class="min-h-screen flex items-center justify-center px-4">
        <div class="relative w-full max-w-md animate-fade-in-up">
            <div class="bg-white rounded-2xl border border-gray-200 p-8 shadow-xl">
                <div class="text-center mb-8">
                    <div class="inline-flex items-center justify-center w-16 h-16 bg-gradient-to-r from-green-500 to-purple-600 rounded-2xl mb-4 shadow-md">
                        <span class="text-3xl">🔐</span>
                    </div>
                    <h1 class="text-3xl font-bold gradient-text mb-2">Create New Password</h1>
                    <p class="text-gray-600">Enter your new password below</p>
                </div>
                
                <form method="POST" action="{{ route('password.update') }}" class="space-y-5">
                    @csrf
                    
                    <input type="hidden" name="token" value="{{ $token }}">
                    <input type="hidden" name="email" value="{{ $email }}">
                    
                    <div>
                        <label class="block text-gray-700 text-sm font-medium mb-2">New Password</label>
                        <input type="password" name="password" required
                               class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-lg text-gray-900 placeholder-gray-500 focus:outline-none focus:border-green-500 focus:ring-2 focus:ring-green-500/20 transition-all @error('password') border-red-500 @enderror"
                               placeholder="Enter your new password">
                        @error('password')
                            <p class="mt-2 text-red-600 text-sm">{{ $message }}</p>
                        @enderror
                    </div>
                    
                    <div>
                        <label class="block text-gray-700 text-sm font-medium mb-2">Confirm Password</label>
                        <input type="password" name="password_confirmation" required
                               class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-lg text-gray-900 placeholder-gray-500 focus:outline-none focus:border-green-500 focus:ring-2 focus:ring-green-500/20 transition-all"
                               placeholder="Confirm your new password">
                    </div>
                    
                    <button type="submit" class="w-full py-3 bg-gradient-to-r from-green-500 to-purple-600 text-white font-semibold rounded-lg hover:shadow-lg hover:scale-[1.02] transition-all duration-300">
                        Reset Password
                    </button>
                </form>
            </div>
        </div>
    </div>
</body>
</html>