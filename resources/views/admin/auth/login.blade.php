<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login - Undangan Khitanan</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body {
            background: linear-gradient(135deg, #1f2937 0%, #374151 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
    </style>
</head>
<body>
    <div class="min-h-screen flex items-center justify-center w-full px-4">
        <div class="bg-gray-800 rounded-2xl shadow-2xl p-8 w-full max-w-md border border-gray-700">
            <!-- Header -->
            <div class="text-center mb-8">
                <div class="w-16 h-16 bg-yellow-500 rounded-full flex items-center justify-center mx-auto mb-4">
                    <span class="text-2xl">🔒</span>
                </div>
                <h1 class="text-2xl font-bold text-white mb-2">Admin Access Only</h1>
                <p class="text-gray-400">Sistem Management Undangan Khitanan</p>
            </div>

            <!-- Alert Messages -->
            @if(session('success'))
                <div class="bg-green-900 border border-green-700 text-green-300 px-4 py-3 rounded mb-4">
                    {{ session('success') }}
                </div>
            @endif

            @if($errors->any())
                <div class="bg-red-900 border border-red-700 text-red-300 px-4 py-3 rounded mb-4">
                    <ul class="list-disc list-inside text-sm">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- Login Form -->
            <form method="POST" action="{{ route('admin.login') }}">
                @csrf
                
                <div class="space-y-4">
                    <!-- Email Field -->
                    <div>
                        <label for="email" class="block text-sm font-medium text-gray-300 mb-2">
                            📧 Email Administrator
                        </label>
                        <input type="email" 
                               id="email" 
                               name="email" 
                               value="{{ old('email') }}"
                               required 
                               autofocus
                               class="w-full px-4 py-3 bg-gray-700 border border-gray-600 rounded-lg text-white placeholder-gray-400 focus:ring-2 focus:ring-yellow-500 focus:border-transparent transition duration-200"
                               placeholder="admin@undangan.com">
                        @error('email')
                            <p class="text-red-400 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Password Field -->
                    <div>
                        <label for="password" class="block text-sm font-medium text-gray-300 mb-2">
                            🗝️ Password
                        </label>
                        <input type="password" 
                               id="password" 
                               name="password" 
                               required
                               class="w-full px-4 py-3 bg-gray-700 border border-gray-600 rounded-lg text-white placeholder-gray-400 focus:ring-2 focus:ring-yellow-500 focus:border-transparent transition duration-200"
                               placeholder="••••••••">
                        @error('password')
                            <p class="text-red-400 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Remember Me -->
                    <div class="flex items-center">
                        <input type="checkbox" 
                               id="remember" 
                               name="remember"
                               class="h-4 w-4 text-yellow-500 focus:ring-yellow-500 border-gray-600 bg-gray-700 rounded">
                        <label for="remember" class="ml-2 block text-sm text-gray-300">
                            Ingat saya
                        </label>
                    </div>

                    <!-- Submit Button -->
                    <button type="submit" 
                            class="w-full bg-yellow-500 text-gray-900 py-3 px-4 rounded-lg hover:bg-yellow-400 focus:ring-4 focus:ring-yellow-300 transition duration-200 font-semibold text-lg">
                        🚀 Login sebagai Admin
                    </button>
                </div>
            </form>

            <!-- Security Notice -->
            <div class="mt-6 p-4 bg-gray-900 rounded-lg border border-gray-700">
                <p class="text-xs text-gray-400 text-center">
                    ⚠️ Hanya administrator yang berwenang yang dapat mengakses sistem ini.
                    <br>Akses tidak sah akan diblokir.
                </p>
            </div>

            <!-- Demo Credentials -->
            <div class="mt-4 p-4 bg-blue-900 rounded-lg border border-blue-700">
                <p class="text-xs text-blue-300 text-center">
                    <strong>Demo Credentials:</strong><br>
                    📧 Email: admin@undangan.com<br>
                    🗝️ Password: admin123
                </p>
            </div>
        </div>
    </div>

    <script>
        // Focus pada input email saat page load
        document.addEventListener('DOMContentLoaded', function() {
            document.getElementById('email').focus();
        });

        // Enter key submit form
        document.addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                document.querySelector('form').submit();
            }
        });
    </script>
</body>
</html>