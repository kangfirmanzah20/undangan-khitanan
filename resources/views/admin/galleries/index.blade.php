<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Management Galleries - Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
</head>
<body class="min-h-screen bg-gray-900">
    <div class="p-8">
        <div class="max-w-7xl mx-auto">

            <!-- Header -->
            <div class="flex justify-between items-center mb-8">
                <div>
                    <h1 class="text-4xl title-font text-white">🎨 Management Galleries</h1>
                    <p class="text-gray-400 mt-2">Kelola foto-foto untuk undangan</p>
                </div>
                <div class="flex space-x-4">
                    <a href="{{ route('admin.galleries.create') }}" 
                       class="bg-green-500 text-white px-4 py-2 rounded-lg hover:bg-green-600 transition duration-300 flex items-center">
                        <i data-lucide="plus" class="w-4 h-4 mr-2"></i>
                        Tambah Gallery
                    </a>
                    <a href="{{ route('admin.dashboard') }}" 
                       class="bg-blue-500 text-white px-4 py-2 rounded-lg hover:bg-blue-600 transition duration-300 flex items-center">
                        <i data-lucide="layout-dashboard" class="w-4 h-4 mr-2"></i>
                        Dashboard
                    </a>
                    <form action="{{ route('admin.logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="bg-red-500 text-white px-4 py-2 rounded-lg hover:bg-red-600 transition duration-300 flex items-center">
                            <i data-lucide="log-out" class="w-4 h-4 mr-2"></i>
                            Logout
                        </button>
                    </form>
                </div>
            </div>

            <!-- Alert Messages -->
            @if(session('success'))
                <div class="bg-green-500 text-white p-4 rounded-lg mb-6">
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="bg-red-500 text-white p-4 rounded-lg mb-6">
                    {{ session('error') }}
                </div>
            @endif

            <!-- Galleries Grid -->
            <div class="bg-gray-800 rounded-xl p-6">
                <div class="flex justify-between items-center mb-6">
                    <h2 class="text-2xl text-white">Daftar Galleries</h2>
                    <span class="text-gray-400">Total: {{ $galleries->count() }} foto</span>
                </div>

                @if($galleries->count() > 0)
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach($galleries as $gallery)
                    <div class="bg-gray-700 rounded-lg overflow-hidden shadow-lg">
                        <!-- Image -->
                        <div class="relative">
                            <img src="{{ asset('storage/' . $gallery->image_path) }}" 
                                 alt="{{ $gallery->caption }}"
                                 class="w-full h-48 object-cover">
                            
                            <!-- Status Badge -->
                            <div class="absolute top-2 right-2">
                                @if($gallery->is_active)
                                    <span class="bg-green-500 text-white px-2 py-1 rounded text-xs">Aktif</span>
                                @else
                                    <span class="bg-red-500 text-white px-2 py-1 rounded text-xs">Nonaktif</span>
                                @endif
                            </div>

                            <!-- Order Badge -->
                            <div class="absolute top-2 left-2">
                                <span class="bg-blue-500 text-white px-2 py-1 rounded text-xs">#{{ $gallery->order }}</span>
                            </div>
                        </div>

                        <!-- Content -->
                        <div class="p-4">
                            <p class="text-white text-sm mb-2">{{ $gallery->caption ?: 'Tidak ada caption' }}</p>
                            <p class="text-gray-400 text-xs mb-4">
                                Dibuat: {{ $gallery->created_at->format('d/m/Y H:i') }}
                            </p>

                            <!-- Actions -->
                            <div class="flex space-x-2">
                                <a href="{{ route('admin.galleries.edit', $gallery) }}" 
                                   class="bg-yellow-500 text-white px-3 py-1 rounded text-sm hover:bg-yellow-600 transition duration-300 flex-1 text-center">
                                    Edit
                                </a>
                                
                                <form action="{{ route('admin.galleries.toggle-status', $gallery) }}" method="POST" class="flex-1">
                                    @csrf
                                    <button type="submit" 
                                            class="w-full {{ $gallery->is_active ? 'bg-orange-500 hover:bg-orange-600' : 'bg-green-500 hover:bg-green-600' }} text-white px-3 py-1 rounded text-sm transition duration-300">
                                        {{ $gallery->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                                    </button>
                                </form>
                                
                                <form action="{{ route('admin.galleries.destroy', $gallery) }}" method="POST" class="flex-1" 
                                      onsubmit="return confirm('Yakin hapus gallery ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" 
                                            class="w-full bg-red-500 text-white px-3 py-1 rounded text-sm hover:bg-red-600 transition duration-300">
                                        Hapus
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
                @else
                <div class="text-center py-12">
                    <i data-lucide="image" class="w-16 h-16 text-gray-500 mx-auto mb-4"></i>
                    <p class="text-gray-400 text-lg">Belum ada gallery.</p>
                    <a href="{{ route('admin.galleries.create') }}" 
                       class="inline-block mt-4 bg-green-500 text-white px-6 py-2 rounded-lg hover:bg-green-600 transition duration-300">
                        Tambah Gallery Pertama
                    </a>
                </div>
                @endif
            </div>

        </div>
    </div>

    <script>
        // Initialize Lucide icons
        lucide.createIcons();
    </script>
</body>
</html>