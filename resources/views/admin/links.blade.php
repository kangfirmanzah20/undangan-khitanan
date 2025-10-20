<!-- resources/views/admin/links.blade.php -->
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Management Link Undangan</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@100..900&family=Playfair+Display:ital,wght@0,400..900;1,400..900&display=swap');
        
        body {
            font-family: 'Inter', sans-serif;
            background-color: #1f2937;
            color: #f9fafb;
        }
        
        .title-font {
            font-family: 'Playfair Display', serif;
            font-weight: 700;
        }
    </style>
</head>
<body class="min-h-screen bg-gray-900">
    <div class="p-8">
        <div class="max-w-6xl mx-auto">
            <!-- Header -->
            <div class="flex justify-between items-center mb-8">
                <div>
                    <h1 class="text-4xl title-font text-white">Management Link Undangan</h1>
                    <p class="text-gray-400 mt-2">Selamat datang, {{ session('admin_name', 'Administrator') }}!</p>
                </div>
                <div class="flex space-x-4">
                    <a href="{{ route('admin.links') }}" class="bg-blue-500 text-white px-4 py-2 rounded-lg hover:bg-blue-600 transition duration-300">
                        Refresh
                    </a>
                   <form action="{{ route('admin.logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="bg-red-500 text-white px-4 py-2 rounded-lg hover:bg-red-600 transition duration-300">
                            Logout
                        </button>
                    </form>
                </div>
            </div>

            @if(session('success'))
                <div class="bg-green-500 text-white p-4 rounded-lg mb-6">
                    {{ session('success') }}
                </div>
            @endif

            <!-- Form Generate Links -->
            <div class="bg-gray-800 rounded-xl p-6 mb-8">
                <h2 class="text-2xl text-white mb-4">Generate Link Baru</h2>
                <form id="generate-links-form">
                    @csrf
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                        <!-- Data Tamu -->
                        <div class="md:col-span-2">
                            <h3 class="text-yellow-500 text-lg mb-3">Data Tamu</h3>
                        </div>
                        <div>
                            <label class="block text-gray-300 mb-2">Nama Tamu *</label>
                            <input type="text" name="guest_name" required
                                   class="w-full p-3 rounded-lg bg-gray-700 border border-gray-600 text-white"
                                   placeholder="Nama tamu yang diundang">
                        </div>
                        <div>
                            <label class="block text-gray-300 mb-2">Jumlah Link *</label>
                            <input type="number" name="count" value="1" min="1" max="100" required
                                   class="w-full p-3 rounded-lg bg-gray-700 border border-gray-600 text-white">
                        </div>

                        <!-- Data Anak & Orang Tua -->
                        <div class="md:col-span-2 mt-4">
                            <h3 class="text-yellow-500 text-lg mb-3">Data Anak & Orang Tua</h3>
                        </div>
                        <div>
                            <label class="block text-gray-300 mb-2">Nama Anak *</label>
                            <input type="text" name="child_name" value="Fauzan" required
                                   class="w-full p-3 rounded-lg bg-gray-700 border border-gray-600 text-white">
                        </div>
                        <div>
                            <label class="block text-gray-300 mb-2">Nama Orang Tua *</label>
                            <input type="text" name="parent_names" value="Bapak dan Ibu" required
                                   class="w-full p-3 rounded-lg bg-gray-700 border border-gray-600 text-white">
                        </div>

                        <!-- Waktu & Tanggal -->
                        <div class="md:col-span-2 mt-4">
                            <h3 class="text-yellow-500 text-lg mb-3">Waktu & Tanggal</h3>
                        </div>
                        <div>
                            <label class="block text-gray-300 mb-2">Tanggal Acara *</label>
                            <input type="text" name="event_date" value="Sabtu, 11 Maret 2026" required
                                   class="w-full p-3 rounded-lg bg-gray-700 border border-gray-600 text-white">
                        </div>
                        <div>
                            <label class="block text-gray-300 mb-2">Waktu Acara *</label>
                            <input type="text" name="event_time" value="11:00 - 15:00 WIB" required
                                   class="w-full p-3 rounded-lg bg-gray-700 border border-gray-600 text-white">
                        </div>

                        <!-- Lokasi -->
                        <div class="md:col-span-2 mt-4">
                            <h3 class="text-yellow-500 text-lg mb-3">Lokasi Acara</h3>
                        </div>
                        <div>
                            <label class="block text-gray-300 mb-2">Nama Lokasi *</label>
                            <input type="text" name="event_location" value="Pos Ronda Perum haidar" required
                                   class="w-full p-3 rounded-lg bg-gray-700 border border-gray-600 text-white">
                        </div>
                        <div>
                            <label class="block text-gray-300 mb-2">Alamat Lengkap *</label>
                            <input type="text" name="event_address" value="Jl. Garuda Kel. Sindangpalay Kota Sukabumi" required
                                   class="w-full p-3 rounded-lg bg-gray-700 border border-gray-600 text-white">
                        </div>
                        <div class="md:col-span-2">
                            <label class="block text-gray-300 mb-2">Google Maps Link *</label>
                            <input type="url" name="maps_link" value="https://maps.app.goo.gl/DVVYmpAPdHERaX9J9" required
                                   class="w-full p-3 rounded-lg bg-gray-700 border border-gray-600 text-white">
                        </div>

                        <!-- Susunan Acara -->
                        <div class="md:col-span-2 mt-4">
                            <h3 class="text-yellow-500 text-lg mb-3">Susunan Acara</h3>
                        </div>
                        <div class="md:col-span-2">
                            <label class="block text-gray-300 mb-2">Jadwal Acara *</label>
                            <textarea name="event_schedule" rows="4" required
                                      class="w-full p-3 rounded-lg bg-gray-700 border border-gray-600 text-white">11:00 - 11:30 : Sambutan dan Doa
11:30 - 13:00 : Prosesi Khitanan
13:00 - 15:00 : Ramah Tamah dan Makan Siang</textarea>
                        </div>
                    </div>

                    <button type="submit" 
                            class="px-6 py-3 bg-green-500 text-white font-semibold rounded-lg hover:bg-green-600 transition duration-300">
                        Generate Links
                    </button>
                </form>
            </div>

            <!-- List Links -->
            <div class="bg-gray-800 rounded-xl p-6">
                <h2 class="text-2xl text-white mb-4">Daftar Link Undangan</h2>
                
                @if($links->count() > 0)
                <div class="overflow-x-auto">
                    <table class="w-full text-white">
                        <thead>
                            <tr class="border-b border-gray-700">
                                <th class="text-left p-3">Kode</th>
                                <th class="text-left p-3">Nama Tamu</th>
                                <th class="text-left p-3">Nama Anak</th>
                                <th class="text-left p-3">Link Undangan</th>
                                <th class="text-left p-3">Status</th>
                                <th class="text-left p-3">Dibuat</th>
                                <th class="text-left p-3">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($links as $link)
                            <tr class="border-b border-gray-700">
                                <td class="p-3 font-mono text-sm">{{ $link->unique_code }}</td>
                                <td class="p-3">
                                    @if($link->guest_name)
                                        <span class="text-green-400">{{ $link->guest_name }}</span>
                                    @else
                                        <span class="text-gray-500">- Belum diisi -</span>
                                    @endif
                                </td>
                                <td class="p-3">{{ $link->child_name }}</td>
                                <td class="p-3">
                                    <a href="{{ $link->invitation_url }}" target="_blank" 
                                       class="text-blue-400 hover:text-blue-300 break-all text-sm">
                                        {{ $link->invitation_url }}
                                    </a>
                                </td>
                                <td class="p-3">
                                    @if($link->is_used)
                                        <span class="bg-green-500 text-white px-2 py-1 rounded text-sm">Used</span>
                                    @else
                                        <span class="bg-yellow-500 text-white px-2 py-1 rounded text-sm">Unused</span>
                                    @endif
                                </td>
                                <td class="p-3 text-sm">{{ $link->created_at->format('d/m/Y H:i') }}</td>
                                <td class="p-3">
                                    <a href="{{ route('invitation.edit', $link->unique_code) }}"
   class="bg-yellow-500 text-white px-3 py-1 rounded text-sm hover:bg-yellow-600 transition duration-300">
    Edit
</a>
                                </td>
                            </tr>

<!-- Dalam loop foreach links, tambahkan: -->
<td class="px-6 py-4 whitespace-nowrap">
    <div class="flex space-x-2">
        <!-- Existing buttons... -->
        
        <!-- Main Photo Management -->
        @if($link->has_main_photo)
        <a href="{{ route('admin.main-photo.edit', $link->unique_code) }}" 
           class="bg-yellow-500 text-white px-3 py-1 rounded text-sm hover:bg-yellow-600 transition">
            Edit Foto
        </a>
        <a href="{{ route('admin.main-photo.show', $link->unique_code) }}" 
           target="_blank"
           class="bg-blue-500 text-white px-3 py-1 rounded text-sm hover:bg-blue-600 transition">
            Lihat Foto
        </a>
        @else
        <a href="{{ route('admin.main-photo.create', $link->unique_code) }}" 
           class="bg-green-500 text-white px-3 py-1 rounded text-sm hover:bg-green-600 transition">
            + Upload Foto
        </a>
        @endif
    </div>
</td>

                            @endforeach
                        </tbody>
                    </table>
                </div>
                @else
                <div class="text-center py-8">
                    <p class="text-gray-400 text-lg">Belum ada link undangan. Generate link baru di atas.</p>
                </div>
                @endif
            </div>
        </div>
    </div>

    <script>
        document.getElementById('generate-links-form').addEventListener('submit', async function(e) {
            e.preventDefault();
            
            const formData = new FormData(this);
            const submitBtn = this.querySelector('button[type="submit"]');
            const originalText = submitBtn.innerHTML;
            
            submitBtn.innerHTML = 'Generating...';
            submitBtn.disabled = true;

            try {
                const response = await fetch('{{ route("admin.generate-links") }}', {
                    method: 'POST',
                    body: formData,
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json'
                    }
                });

                const result = await response.json();
                
                if (result.success) {
                    alert('Berhasil generate ' + result.links.length + ' link! Page akan reload.');
                    location.reload();
                } else {
                    alert('Error generating links: ' + (result.message || 'Unknown error'));
                }
            } catch (error) {
                console.error('Error:', error);
                alert('Error generating links');
            } finally {
                submitBtn.innerHTML = originalText;
                submitBtn.disabled = false;
            }
        });

        // Initialize Lucide Icons
        document.addEventListener('DOMContentLoaded', function() {
            if (typeof lucide !== 'undefined') {
                lucide.createIcons();
            }
        });
    </script>
</body>
</html>