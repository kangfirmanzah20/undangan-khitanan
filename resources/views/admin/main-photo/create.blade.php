<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Upload Foto Utama - Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
</head>
<body class="min-h-screen bg-gray-900">
    <div class="p-8">
        <div class="max-w-2xl mx-auto">

            <!-- Header -->
            <div class="flex justify-between items-center mb-8">
                <div>
                    <h1 class="text-3xl title-font text-white">📸 Upload Foto Utama</h1>
                    <p class="text-gray-400 mt-2">Foto utama untuk undangan {{ $invitation->child_name }}</p>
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
                <form action="{{ route('admin.main-photo.store', $invitation->unique_code) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    
                    <div class="space-y-6">
                        <!-- Current Info -->
                        <div class="bg-gray-700 p-4 rounded-lg">
                            <h3 class="text-white font-semibold mb-2">Informasi Undangan</h3>
                            <p class="text-gray-300">Nama Anak: <span class="text-yellow-400">{{ $invitation->child_name }}</span></p>
                            <p class="text-gray-300">Kode Undangan: <span class="text-green-400">{{ $invitation->unique_code }}</span></p>
                        </div>

                        <!-- Photo Upload -->
                        <div>
                            <label class="block text-gray-300 mb-2">🖼️ Pilih Foto Utama</label>
                            <input type="file" name="main_photo" accept="image/*" required
                                   class="w-full p-3 rounded-lg bg-gray-700 border border-gray-600 text-white file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-blue-500 file:text-white hover:file:bg-blue-600">
                            <p class="text-gray-400 text-sm mt-1">Format: JPEG, PNG, JPG, GIF, WebP | Maksimal: 5MB</p>
                        </div>

                        <!-- Caption -->
                        <div>
                            <label class="block text-gray-300 mb-2">📝 Keterangan Foto (Opsional)</label>
                            <input type="text" name="main_photo_caption" 
                                   class="w-full p-3 rounded-lg bg-gray-700 border border-gray-600 text-white"
                                   placeholder="Contoh: Foto terbaru Ananda {{ $invitation->child_name }}"
                                   value="{{ old('main_photo_caption') }}">
                        </div>

                        <!-- Preview Area -->
                        <div id="image-preview" class="hidden">
                            <label class="block text-gray-300 mb-2">👁️ Preview Foto</label>
                            <div class="bg-gray-700 p-4 rounded-lg">
                                <img id="preview-image" class="max-w-full h-64 object-contain mx-auto rounded">
                            </div>
                        </div>

                        <!-- Submit Buttons -->
                        <div class="flex space-x-4 pt-4">
                            <button type="submit" 
                                    class="bg-green-500 text-white px-6 py-3 rounded-lg hover:bg-green-600 transition duration-300 flex items-center font-semibold">
                                <i data-lucide="upload" class="w-5 h-5 mr-2"></i>
                                Upload Foto Utama
                            </button>
                            
                            <a href="{{ route('admin.links') }}" 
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

        // Image preview functionality
        document.querySelector('input[name="main_photo"]').addEventListener('change', function(e) {
            const file = e.target.files[0];
            const preview = document.getElementById('preview-image');
            const previewContainer = document.getElementById('image-preview');
            
            if (file) {
                const reader = new FileReader();
                
                reader.onload = function(e) {
                    preview.src = e.target.result;
                    previewContainer.classList.remove('hidden');
                }
                
                reader.readAsDataURL(file);
            } else {
                previewContainer.classList.add('hidden');
            }
        });
    </script>
</body>
</html>