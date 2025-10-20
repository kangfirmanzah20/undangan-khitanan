<!-- resources/views/edit-invitation.blade.php -->
@extends('layouts.app')

@section('title', 'Edit Undangan - ' . ($invitation->child_name ?? ''))

@section('content')
<div class="min-h-screen bg-gray-900 flex items-center justify-center px-4 py-8">
    <div class="max-w-md w-full bg-gray-800 rounded-xl shadow-2xl p-8">
        <div class="text-center mb-8">
            <i data-lucide="edit" class="w-12 h-12 mx-auto text-yellow-500 mb-4"></i>
            <h1 class="text-3xl title-font text-white mb-2">Personalisasi Undangan</h1>
            <p class="text-gray-400">Silakan isi nama Anda untuk personalisasi undangan</p>
        </div>

        @if(session('success'))
            <div class="bg-green-500 text-white p-4 rounded-lg mb-6">
                {{ session('success') }}
            </div>
        @endif

        <form action="{{ route('invitation.update', $code) }}" method="POST">
            @csrf
            @method('POST')
            
            <div class="space-y-6">
                <!-- Nama Tamu - HANYA INI YANG BISA DIEDIT -->
                <div>
                    <label for="guest_name" class="block text-gray-300 font-medium mb-2">
                        Nama Anda *
                    </label>
                    <input type="text" id="guest_name" name="guest_name" 
                           value="{{ old('guest_name', $invitation->guest_name) }}"
                           required
                           class="w-full p-3 rounded-lg bg-gray-700 border border-gray-600 focus:border-blue-500 focus:ring focus:ring-blue-500/50 text-white"
                           placeholder="Masukkan nama lengkap Anda">
                    @error('guest_name')
                        <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- INFO DETAIL ACARA (READ-ONLY) -->
                <div class="bg-gray-700 p-4 rounded-lg">
                    <h3 class="text-yellow-500 font-semibold mb-2">Detail Acara:</h3>
                    <p class="text-gray-300 text-sm">
                        <strong>Nama Anak:</strong> {{ $invitation->child_name }}<br>
                        <strong>Orang Tua:</strong> {{ $invitation->parent_names }}<br>
                        <strong>Tanggal:</strong> {{ $invitation->event_date }}<br>
                        <strong>Waktu:</strong> {{ $invitation->event_time }}<br>
                        <strong>Lokasi:</strong> {{ $invitation->event_location }}
                    </p>
                </div>

                <!-- Preview Undangan -->
                <div class="bg-gray-700 p-4 rounded-lg">
                    <h3 class="text-yellow-500 font-semibold mb-2">Preview Undangan:</h3>
                    <p class="text-gray-300 text-sm">
                        "Kepada Yth: <strong class="text-white">{{ old('guest_name', $invitation->guest_name) ?: 'Nama Anda' }}</strong>,<br>
                        Anda diundang untuk menghadiri khitanan <strong class="text-white">{{ $invitation->child_name }}</strong>, 
                        putra dari <strong class="text-white">{{ $invitation->parent_names }}</strong>"
                    </p>
                </div>

                <!-- Action Buttons -->
                <div class="flex space-x-4">
                    <button type="submit" 
                            class="flex-1 px-6 py-3 bg-blue-500 text-white font-semibold rounded-lg hover:bg-blue-600 transition duration-300">
                        Simpan & Lihat Undangan
                    </button>
                    
                    <a href="{{ route('invitation.show', $code) }}" 
                       class="flex-1 px-6 py-3 bg-gray-600 text-white font-semibold rounded-lg hover:bg-gray-700 transition duration-300 text-center">
                        Lihat Tanpa Edit
                    </a>
                </div>

                <p class="text-gray-500 text-sm text-center">
                    * Hanya nama Anda yang dapat disimpan untuk personalisasi undangan
                </p>
            </div>
        </form>
    </div>
</div>

<script>
    // Live preview update
    document.addEventListener('DOMContentLoaded', function() {
        const guestNameInput = document.getElementById('guest_name');
        
        if (guestNameInput) {
            guestNameInput.addEventListener('input', updatePreview);
        }

        function updatePreview() {
            const guestName = document.getElementById('guest_name').value || 'Nama Anda';
            
            // Update preview text
            const previewElement = document.querySelector('.bg-gray-700 p');
            if (previewElement) {
                previewElement.innerHTML = `
                    "Kepada Yth: <strong class="text-white">${guestName}</strong>,<br>
                    Anda diundang untuk menghadiri khitanan <strong class="text-white">{{ $invitation->child_name }}</strong>, 
                    putra dari <strong class="text-white">{{ $invitation->parent_names }}</strong>"
                `;
            }
        }
    });
</script>
@endsection