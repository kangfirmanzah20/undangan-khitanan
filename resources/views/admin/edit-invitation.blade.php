<!-- resources/views/admin/edit-invitation.blade.php -->
@extends('layouts.app')

@section('title', 'Admin Edit Undangan - ' . $invitation->child_name)

@section('content')
<div class="min-h-screen bg-gray-900 p-8">
    <div class="max-w-4xl mx-auto">
        <div class="flex justify-between items-center mb-8">
            <h1 class="text-4xl title-font text-white">Edit Undangan</h1>
            <a href="{{ route('admin.links') }}" class="bg-gray-600 text-white px-4 py-2 rounded-lg hover:bg-gray-700">
                Kembali ke List
            </a>
        </div>

        @if(session('success'))
            <div class="bg-green-500 text-white p-4 rounded-lg mb-6">
                {{ session('success') }}
            </div>
        @endif

        <div class="bg-gray-800 rounded-xl p-6">
            <form action="{{ route('admin.update', $code) }}" method="POST">
                @csrf
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Data Tamu -->
                    <div class="md:col-span-2">
                        <h3 class="text-yellow-500 text-xl mb-4 border-b border-gray-700 pb-2">Data Tamu</h3>
                    </div>
                    <div class="md:col-span-2">
                        <label class="block text-gray-300 mb-2">Nama Tamu *</label>
                        <input type="text" name="guest_name" value="{{ old('guest_name', $invitation->guest_name) }}" required
                               class="w-full p-3 rounded-lg bg-gray-700 border border-gray-600 text-white">
                    </div>

                    <!-- Data Anak & Orang Tua -->
                    <div class="md:col-span-2 mt-4">
                        <h3 class="text-yellow-500 text-xl mb-4 border-b border-gray-700 pb-2">Data Anak & Orang Tua</h3>
                    </div>
                    <div>
                        <label class="block text-gray-300 mb-2">Nama Anak *</label>
                        <input type="text" name="child_name" value="{{ old('child_name', $invitation->child_name) }}" required
                               class="w-full p-3 rounded-lg bg-gray-700 border border-gray-600 text-white">
                    </div>
                    <div>
                        <label class="block text-gray-300 mb-2">Nama Orang Tua *</label>
                        <input type="text" name="parent_names" value="{{ old('parent_names', $invitation->parent_names) }}" required
                               class="w-full p-3 rounded-lg bg-gray-700 border border-gray-600 text-white">
                    </div>

                    <!-- Waktu & Tanggal -->
                    <div class="md:col-span-2 mt-4">
                        <h3 class="text-yellow-500 text-xl mb-4 border-b border-gray-700 pb-2">Waktu & Tanggal</h3>
                    </div>
                    <div>
                        <label class="block text-gray-300 mb-2">Tanggal Acara *</label>
                        <input type="text" name="event_date" value="{{ old('event_date', $invitation->event_date) }}" required
                               class="w-full p-3 rounded-lg bg-gray-700 border border-gray-600 text-white">
                    </div>
                    <div>
                        <label class="block text-gray-300 mb-2">Waktu Acara *</label>
                        <input type="text" name="event_time" value="{{ old('event_time', $invitation->event_time) }}" required
                               class="w-full p-3 rounded-lg bg-gray-700 border border-gray-600 text-white">
                    </div>

                    <!-- Lokasi -->
                    <div class="md:col-span-2 mt-4">
                        <h3 class="text-yellow-500 text-xl mb-4 border-b border-gray-700 pb-2">Lokasi Acara</h3>
                    </div>
                    <div>
                        <label class="block text-gray-300 mb-2">Nama Lokasi *</label>
                        <input type="text" name="event_location" value="{{ old('event_location', $invitation->event_location) }}" required
                               class="w-full p-3 rounded-lg bg-gray-700 border border-gray-600 text-white">
                    </div>
                    <div>
                        <label class="block text-gray-300 mb-2">Alamat Lengkap *</label>
                        <input type="text" name="event_address" value="{{ old('event_address', $invitation->event_address) }}" required
                               class="w-full p-3 rounded-lg bg-gray-700 border border-gray-600 text-white">
                    </div>
                    <div class="md:col-span-2">
                        <label class="block text-gray-300 mb-2">Google Maps Link *</label>
                        <input type="url" name="maps_link" value="{{ old('maps_link', $invitation->maps_link) }}" required
                               class="w-full p-3 rounded-lg bg-gray-700 border border-gray-600 text-white">
                    </div>

                    <!-- Susunan Acara -->
                    <div class="md:col-span-2 mt-4">
                        <h3 class="text-yellow-500 text-xl mb-4 border-b border-gray-700 pb-2">Susunan Acara</h3>
                    </div>
                    <div class="md:col-span-2">
                        <label class="block text-gray-300 mb-2">Jadwal Acara *</label>
                        <textarea name="event_schedule" rows="6" required
                                  class="w-full p-3 rounded-lg bg-gray-700 border border-gray-600 text-white">{{ old('event_schedule', $invitation->event_schedule) }}</textarea>
                    </div>
                </div>

                <div class="mt-8 flex space-x-4">
                    <button type="submit" 
                            class="px-8 py-3 bg-green-500 text-white font-semibold rounded-lg hover:bg-green-600 transition duration-300">
                        Update Undangan
                    </button>
                    
                    <a href="{{ $invitation->invitation_url }}" target="_blank"
                       class="px-8 py-3 bg-blue-500 text-white font-semibold rounded-lg hover:bg-blue-600 transition duration-300">
                        Lihat Undangan
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection