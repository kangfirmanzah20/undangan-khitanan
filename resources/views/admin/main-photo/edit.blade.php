<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Foto Utama - Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
</head>
<body class="min-h-screen bg-gray-900">
    <div class="p-8">
        <div class="max-w-2xl mx-auto">

            <!-- Header -->
            <div class="flex justify-between items-center mb-8">
                <div>
                    <h1 class="text-3xl title-font text-white">✏️ Edit Foto Utama</h1>
                    <p class="text-gray-400 mt-2">Edit foto utama untuk undangan {{ $invitation->child_name }}</p>
                </div>
                <div class="flex space-x-4">
                    <a href="{{ route('admin.links') }}" 
                       class="bg-blue-500 text-white px-4 py-2 rounded-lg hover:bg-blue-600 transition duration-300 flex items-center">
                        <i data-lucide="arrow-left" class="w-4 h-4 mr-2"></i>
                        Kembali
                    </a>
                </div>
            </div>

            <!-- Form -->
            <div class="bg-gray-800 rounded-xl p-6">
                <form action="{{ route('admin.main-photo.update', $invitation->unique_code) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    
                    <div class="space-y-6">
                        <!-- Current Photo -->
                        <div>
                            <label class="block text-gray-300 mb-2">🖼️ Foto Saat Ini</label>
                            <div class="bg-gray-700 p-4 rounded-lg">
                                <img src="{{ $invitation->main_photo_url }}" 
                                     alt="{{ $invitation->main_photo_caption }}"
                                     class="max-w-full h-64 object-contain mx-auto rounded">
                                <p class="text-gray-400 text-sm mt-2 text-center">
                                    {{ $invitation->main_photo_caption ?: 'Tidak ada keterangan' }}
                                </p>
                            </div>
                        </div>

                        <!-- New Photo Upload -->
                        <div>
                            <label class="block text-gray-300 mb-2">🔄 Ganti Foto (Opsional)</label>
                            <input type="file" name="main_photo" accept="image/*"
                                   class="w-full p-3 rounded-lg bg-gray-700 border border-gray-600 text-white file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-blue-500 file:text-white hover:file:bg-blue-600">
                            <p class="text-gray-400 text-sm mt-1">Kosongkan jika tidak ingin mengganti foto</p>
                        </div>

                        <!-- Caption -->
                        <div>
                            <label class="block text-gray-300 mb-2">📝 Keterangan Foto</label>
                            <input type="text" name="main_photo_caption" 
                                   value="{{ old('main_photo_caption', $invitation->main_photo_caption) }}"
                                   class="w-full p-3 rounded-lg bg-gray-700 border border-gray-600 text-white"
                                   placeholder="Keterangan untuk foto utama">
                        </div>

                        <!-- Action Buttons -->
                        <div class="flex space-x-4 pt-4">
                            <button type="submit" 
                                    class="bg-green-500 text-white px-6 py-3 rounded-lg hover:bg-green-600 transition duration-300 flex items-center font-semibold">
                                <i data-lucide="save" class="w-5 h-5 mr-2"></i>
                                Update Foto Utama
                            </button>
                            
                            <a href="{{ route('admin.links') }}" 
                               class="bg-gray-600 text-white px-6 py-3 rounded-lg hover:bg-gray-700 transition duration-300 flex items-center">
                                <i data-lucide="x" class="w-5 h-5 mr-2"></i>
                                Batal
                            </a>
                            
                            <button type="button" 
                                    onclick="confirmDelete()"
                                    class="bg-red-500 text-white px-6 py-3 rounded-lg hover:bg-red-600 transition duration-300 flex items-center">
                                <i data-lucide="trash-2" class="w-5 h-5 mr-2"></i>
                                Hapus Foto
                            </button>
                        </div>
                    </div>
                </form>

                <!-- Delete Form -->
                <form id="delete-form" 
                      action="{{ route('admin.main-photo.destroy', $invitation->unique_code) }}" 
                      method="POST" 
                      class="hidden">
                    @csrf
                    @method('DELETE')
                </form>
            </div>

        </div>
    </div>

    <script>
        // Initialize Lucide icons
        lucide.createIcons();

        // Confirm delete function
        function confirmDelete() {
            if (confirm('Yakin ingin menghapus foto utama? Tindakan ini tidak dapat dibatalkan.')) {
                document.getElementById('delete-form').submit();
            }
        }

        // Image preview for new photo
        document.querySelector('input[name="main_photo"]').addEventListener('change', function(e) {
            const file = e.target.files[0];
            if (file) {
                // Bisa tambahkan preview functionality di sini
                console.log('File selected:', file.name);
            }
        });
    </script>
</body>
</html>