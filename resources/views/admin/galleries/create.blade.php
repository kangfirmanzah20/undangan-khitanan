<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Gallery - Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
</head>
<body class="min-h-screen bg-gray-900">
    <div class="p-8">
        <div class="max-w-2xl mx-auto">

            <!-- Header -->
            <div class="flex justify-between items-center mb-8">
                <div>
                    <h1 class="text-3xl title-font text-white">➕ Tambah Gallery Baru</h1>
                    <p class="text-gray-400 mt-2">Tambah foto baru ke galeri undangan</p>
                </div>
                <div class="flex space-x-4">
                    <a href="{{ route('admin.galleries.index') }}" 
                       class="bg-blue-500 text-white px-4 py-2 rounded-lg hover:bg-blue-600 transition duration-300 flex items-center">
                        <i data-lucide="arrow-left" class="w-4 h-4 mr-2"></i>
                        Kembali
                    </a>
                </div>
            </div>

            <!-- Form -->
            <div class="bg-gray-800 rounded-xl p-6">
                <form action="{{ route('admin.galleries.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    
                    <div class="space-y-6">
                        <!-- Image Upload -->
                        <div>
                            <label class="block text-gray-300 mb-2">🖼️ Foto</label>
                            <input type="file" name="image" accept="image/*" required
                                   class="w-full p-3 rounded-lg bg-gray-700 border border-gray-600 text-white file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-blue-500 file:text-white hover:file:bg-blue-600">
                            <p class="text-gray-400 text-sm mt-1">Format: JPEG, PNG, JPG, GIF | Maks: 2MB</p>
                        </div>

                        <!-- title -->
                        <div>
                            <label class="block text-gray-300 mb-2">📝 title (Opsional)</label>
                            <input type="text" name="title" 
                                   class="w-full p-3 rounded-lg bg-gray-700 border border-gray-600 text-white"
                                   placeholder="Deskripsi singkat foto...">
                        </div>

                        <!-- Order -->
                        <div>
                            <label class="block text-gray-300 mb-2">🔢 Urutan</label>
                            <input type="number" name="order" value="0" min="0"
                                   class="w-32 p-3 rounded-lg bg-gray-700 border border-gray-600 text-white">
                            <p class="text-gray-400 text-sm mt-1">Angka lebih kecil = tampil lebih awal</p>
                        </div>

                        <!-- Status -->
                        <div class="flex items-center">
                            <input type="checkbox" name="is_active" id="is_active" checked
                                   class="h-4 w-4 text-green-500 focus:ring-green-500 border-gray-600 bg-gray-700 rounded">
                            <label for="is_active" class="ml-2 block text-gray-300">
                                Aktif (tampil di undangan)
                            </label>
                        </div>

                        <!-- Submit Buttons -->
                        <div class="flex space-x-4 pt-4">
                            <button type="submit" 
                                    class="bg-green-500 text-white px-6 py-3 rounded-lg hover:bg-green-600 transition duration-300 flex items-center font-semibold">
                                <i data-lucide="save" class="w-5 h-5 mr-2"></i>
                                Simpan Gallery
                            </button>
                            
                            <a href="{{ route('admin.galleries.index') }}" 
                               class="bg-gray-600 text-white px-6 py-3 rounded-lg hover:bg-gray-700 transition duration-300 flex items-center">
                                <i data-lucide="x" class="w-5 h-5 mr-2"></i>
                                Batal
                            </a>
                        </div>
                    </div>
                </form>
            </div>

        </div>
    </div>

    <script>
        // Initialize Lucide icons
        lucide.createIcons();
    </script>
</body>
</html>