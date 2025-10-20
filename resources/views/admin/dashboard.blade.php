<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - Undangan Khitanan</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">
    <div class="min-h-screen">
        <!-- Header -->
        <header class="bg-white shadow">
            <div class="max-w-7xl mx-auto px-4 py-4 sm:px-6 lg:px-8 flex justify-between items-center">
                <h1 class="text-xl font-semibold text-gray-900">Dashboard Admin</h1>
                <form method="POST" action="{{ route('admin.logout') }}">
                    @csrf
                    <button type="submit" class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded">
                        Logout
                    </button>
                </form>
            </div>
        </header>

        <!-- Main Content -->
        <main class="max-w-7xl mx-auto py-6 sm:px-6 lg:px-8">
            <div class="px-4 py-6 sm:px-0">
                <div class="border-4 border-dashed border-gray-200 rounded-lg p-6">
                    <h2 class="text-lg font-semibold mb-4">Selamat datang di Dashboard Admin!</h2>
                    <p class="text-gray-600">Anda berhasil login sebagai admin.</p>
                    
                    <div class="mt-6 grid grid-cols-1 md:grid-cols-2 gap-4">
                        <a href="{{ route('admin.links') }}" 
                           class="bg-blue-600 hover:bg-blue-700 text-white p-4 rounded-lg text-center">
                            Kelola Link Undangan
                        </a>
                    </div>
                </div>
            </div>
        </main>
    </div>
</body>
</html><!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Undangan Khitanan</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
</head>
<body class="bg-gray-100 min-h-screen">
    <!-- Navigation -->
    <nav class="bg-gray-800 text-white shadow-lg">
        <div class="max-w-7xl mx-auto px-4">
            <div class="flex justify-between items-center py-4">
                <div class="flex items-center space-x-4">
                    <div class="w-8 h-8 bg-yellow-500 rounded-full flex items-center justify-center">
                        <span class="text-sm">🔒</span>
                    </div>
                    <div>
                        <h1 class="text-xl font-bold">Admin Panel</h1>
                        <p class="text-gray-400 text-sm">Undangan Khitanan</p>
                    </div>
                </div>
                
                <div class="flex items-center space-x-4">
                    <span class="text-gray-300">Halo, {{ $admin->name }}</span>
                    <form method="POST" action="{{ route('admin.logout') }}">
                        @csrf
                        <button type="submit" 
                                class="bg-red-600 hover:bg-red-700 px-4 py-2 rounded-lg text-sm transition duration-200 flex items-center">
                            <i data-lucide="log-out" class="w-4 h-4 mr-2"></i>
                            Logout
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="max-w-7xl mx-auto px-4 py-8">
        <!-- Welcome Section -->
        <div class="bg-white rounded-2xl shadow-lg p-8 mb-8">
            <h1 class="text-3xl font-bold text-gray-800 mb-2">Selamat Datang, {{ $admin->name }}! 👋</h1>
            <p class="text-gray-600">Anda login sebagai <span class="bg-yellow-100 text-yellow-800 px-2 py-1 rounded text-sm font-medium">Administrator</span></p>
        </div>

        <!-- Stats Cards -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
            <div class="bg-white rounded-2xl shadow-lg p-6 border-l-4 border-blue-500">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-500 text-sm">Total Users</p>
                        <p class="text-3xl font-bold text-gray-800">{{ $totalUsers }}</p>
                    </div>
                    <div class="w-12 h-12 bg-blue-100 rounded-full flex items-center justify-center">
                        <i data-lucide="users" class="w-6 h-6 text-blue-500"></i>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-2xl shadow-lg p-6 border-l-4 border-green-500">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-500 text-sm">Active Users</p>
                        <p class="text-3xl font-bold text-gray-800">{{ $activeUsers }}</p>
                    </div>
                    <div class="w-12 h-12 bg-green-100 rounded-full flex items-center justify-center">
                        <i data-lucide="user-check" class="w-6 h-6 text-green-500"></i>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-2xl shadow-lg p-6 border-l-4 border-purple-500">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-500 text-sm">Admin Users</p>
                        <p class="text-3xl font-bold text-gray-800">{{ $adminUsers }}</p>
                    </div>
                    <div class="w-12 h-12 bg-purple-100 rounded-full flex items-center justify-center">
                        <i data-lucide="shield" class="w-6 h-6 text-purple-500"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <!-- Manage Invitation Links -->
            <div class="bg-white rounded-2xl shadow-lg p-6">
                <h3 class="text-xl font-semibold text-gray-800 mb-4 flex items-center">
                    <i data-lucide="link" class="w-5 h-5 mr-2 text-blue-500"></i>
                    Management Undangan
                </h3>
                <p class="text-gray-600 mb-4">Kelola link undangan khusus untuk tamu</p>
                <a href="{{ route('admin.links') }}" 
                   class="bg-blue-500 text-white px-6 py-2 rounded-lg hover:bg-blue-600 transition duration-200 inline-flex items-center">
                    <i data-lucide="external-link" class="w-4 h-4 mr-2"></i>
                    Kelola Links
                </a>
            </div>

            <div class="bg-white rounded-2xl shadow-lg p-6">
    <h3 class="text-xl font-semibold text-gray-800 mb-4 flex items-center">
        <i data-lucide="image" class="w-5 h-5 mr-2 text-purple-500"></i>
        Management Galleries
    </h3>
    <p class="text-gray-600 mb-4">Kelola foto-foto untuk undangan</p>
    <a href="{{ route('admin.galleries.index') }}" 
       class="bg-purple-500 text-white px-6 py-2 rounded-lg hover:bg-purple-600 transition duration-200 inline-flex items-center">
        <i data-lucide="images" class="w-4 h-4 mr-2"></i>
        Kelola Galleries
    </a>
</div>

            <!-- System Info -->
            <div class="bg-white rounded-2xl shadow-lg p-6">
                <h3 class="text-xl font-semibold text-gray-800 mb-4 flex items-center">
                    <i data-lucide="settings" class="w-5 h-5 mr-2 text-gray-500"></i>
                    Informasi Sistem
                </h3>
                <div class="space-y-2 text-sm text-gray-600">
                    <p>🟢 Status: <span class="text-green-600 font-medium">Online</span></p>
                    <p>👤 Admin: {{ $admin->username }}</p>
                    <p>📧 Email: {{ $admin->email }}</p>
                    <p>🕐 Login: {{ now()->format('d M Y H:i') }}</p>
                </div>
            </div>
        </div>

        <!-- Security Notice -->
        <div class="mt-8 bg-yellow-50 border border-yellow-200 rounded-2xl p-6">
            <h3 class="text-lg font-semibold text-yellow-800 mb-2 flex items-center">
                <i data-lucide="shield-alert" class="w-5 h-5 mr-2"></i>
                Keamanan Sistem
            </h3>
            <p class="text-yellow-700 text-sm">
                🔒 Sistem ini hanya dapat diakses oleh administrator yang berwenang. 
                Pastikan untuk logout setelah menggunakan sistem.
            </p>
        </div>
    </div>

    <script>
        // Initialize Lucide icons
        lucide.createIcons();
    </script>
</body>
</html>