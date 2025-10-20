@extends('layouts.app')

@section('title', 'Undangan Khitanan - ' . ($child_name ?? 'Fauzan'))

@section('content')
    <!-- Alert untuk database error -->
    @if(isset($database_error) && $database_error)
    <div class="fixed top-0 left-0 right-0 bg-yellow-500 text-black p-3 text-center z-50 text-sm md:text-base">
        ⚠️ Mode Demo: Database tidak tersedia. Menggunakan data default.
    </div>
    @endif

    <!-- Alert untuk error session -->
    @if(session('error'))
    <div class="fixed top-0 left-0 right-0 bg-red-500 text-white p-3 md:p-4 text-center z-50 text-sm md:text-base">
        {{ session('error') }}
        <a href="{{ url('/') }}" class="underline ml-2 md:ml-4">Kembali ke Home</a>
    </div>
    @endif

    <!-- Musik Latar -->
    <audio id="background-music" loop preload="auto">
        <source src="{{ asset('audio/sunatan.mp3') }}" type="audio/mpeg">
        Browser Anda tidak mendukung elemen audio.
    </audio>

    <!-- Tombol Audio Toggle -->
    <div id="music-toggle" class="fixed bottom-4 right-4 p-3 bg-yellow-500 rounded-full shadow-lg z-50 cursor-pointer">
        <i data-lucide="volume-2" id="music-icon" class="w-5 h-5 md:w-6 md:h-6 text-white"></i>
    </div>

    <!-- Halaman Pembuka (Cover Overlay) -->
    <div id="cover-overlay" class="fixed inset-0 bg-gradient-to-br from-gray-900 to-gray-800 z-40 flex items-center justify-center transition-opacity duration-1000 px-4">
        <div class="p-4 md:p-8 max-w-lg mx-auto transform transition duration-500 ease-in-out text-center">
            <!-- Personalisasi untuk tamu -->
            @if(isset($guest_name) && !empty($guest_name))
            <p class="text-base md:text-lg text-yellow-400 mb-2">Kepada Yth:</p>
            <h2 class="text-xl md:text-3xl text-white mb-3 md:mb-4 font-semibold">{{ $guest_name }}</h2>
            @endif
            
            <p class="text-lg md:text-xl text-yellow-400 mb-3 md:mb-4 animate-pulse leading-relaxed">
                Dengan Segala Kerendahan Hati,<br class="md:hidden"> Kami Mengundang Anda
            </p>
            
            <h1 class="text-4xl md:text-6xl lg:text-8xl title-font text-white mb-4 md:mb-6 leading-tight">
                {{ $child_name ?? 'Fauzan' }}
            </h1>
            
            <p class="text-lg md:text-xl text-gray-300 mb-6 md:mb-8 leading-relaxed">
                Acara Khitanan Putra dari<br class="md:hidden"> {{ $parent_names ?? 'Bapak dan Ibu' }}
            </p>
            
            <button id="open-invitation-btn" 
                    class="px-6 py-3 md:px-8 md:py-3 bg-yellow-500 text-gray-900 font-bold text-base md:text-lg rounded-full shadow-xl 
                           hover:bg-yellow-400 transition duration-300 transform hover:scale-105 flex items-center mx-auto">
                <i data-lucide="mail-open" class="w-4 h-4 md:w-5 md:h-5 mr-2"></i> 
                Buka Undangan
            </button>
        </div>
    </div>

    <!-- Konten Utama Undangan -->
    <main id="main-content" class="min-h-screen pt-8 md:pt-12 lg:pt-20 hidden">
        <div class="container mx-auto px-3 sm:px-4 md:px-6 max-w-4xl lg:max-w-6xl">

            <!-- Bagian 1: Detail Anak dan Sambutan -->
            <section class="text-center mb-12 md:mb-16 pt-8 md:pt-12 fade-in-up">
                <i data-lucide="handshake" class="w-10 h-10 md:w-12 md:h-12 mx-auto text-yellow-500 mb-3 md:mb-4"></i>
                <h2 class="text-2xl md:text-4xl lg:text-5xl title-font mb-3 md:mb-4">Walimatul Khitan</h2>
                <p class="text-gray-300 text-base md:text-lg lg:text-xl mb-6 md:mb-8 leading-relaxed px-2">
                    Assalamu'alaikum Warahmatullahi Wabarakatuh.<br class="hidden md:block">
                    Dengan memohon rahmat dan ridho Allah SWT, kami bermaksud menyelenggarakan acara Khitanan putra tercinta kami:
                </p>
                
                <!-- Foto Anak -->
                <div class="bg-gray-800 p-4 md:p-6 rounded-xl shadow-2xl inline-block w-full max-w-xs sm:max-w-sm md:max-w-md">
                    @if(isset($invitation) && $invitation->main_photo_path)
                        <!-- Gunakan foto utama jika ada -->
                        <img src="{{ $invitation->main_photo_url }}" 
                             alt="Foto Ananda {{ $child_name ?? 'Fauzan' }}" 
                             class="w-32 h-32 sm:w-40 sm:h-40 md:w-48 md:h-48 rounded-full mx-auto object-cover border-4 border-yellow-500 mb-3 md:mb-4"
                             onerror="console.error('❌ Photo failed to load:', this.src)">
                        @if($invitation->main_photo_caption)
                        <p class="text-gray-400 text-xs md:text-sm mt-1 md:mt-2 text-center px-2">{{ $invitation->main_photo_caption }}</p>
                        @endif
                    @else
                        <!-- Fallback ke placeholder -->
                        <img src="https://placehold.co/200x200/1f2937/f59e0b?text={{ urlencode($child_name ?? 'FAUZAN') }}" 
                             alt="Foto Ananda {{ $child_name ?? 'Fauzan' }}" 
                             class="w-32 h-32 sm:w-40 sm:h-40 md:w-48 md:h-48 rounded-full mx-auto object-cover border-4 border-yellow-500 mb-3 md:mb-4">
                        <p class="text-gray-400 text-xs md:text-sm mt-1 md:mt-2 text-center">
                            @if(isset($invitation) && !$invitation->main_photo_path)
                            ⚠️ Foto utama belum diupload
                            @else
                            📷 Foto default
                            @endif
                        </p>
                    @endif
                    
                    <h3 class="text-2xl sm:text-3xl md:text-4xl lg:text-5xl title-font text-yellow-500 mb-1 md:mb-2 leading-tight">
                        Ananda {{ $child_name ?? 'Fauzan' }}
                    </h3>
                    <p class="text-gray-400 text-sm md:text-base">Putra pertama dari {{ $parent_names ?? 'Bapak & Ibu' }}</p>
                </div>
            </section>

            <!-- Bagian 2: Waktu & Tempat Acara -->
            <section class="mb-12 md:mb-16 fade-in-up">
                <h2 class="text-2xl md:text-3xl title-font text-center mb-6 md:mb-8 border-b border-gray-700 pb-2 md:pb-3">Detail Acara</h2>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 md:gap-6 lg:gap-8">
                    <!-- Tanggal dan Waktu -->
                    <div class="bg-gray-800 p-4 md:p-6 rounded-xl shadow-xl text-center border-t-4 border-blue-500">
                        <i data-lucide="calendar" class="w-6 h-6 md:w-8 md:h-8 mx-auto text-blue-500 mb-2 md:mb-3"></i>
                        <p class="text-gray-400 text-sm md:text-lg">Hari, Tanggal</p>
                        <p class="text-xl md:text-2xl title-font text-white mb-1 leading-tight">{{ $event_date ?? 'Sabtu, 11 Maret 2026' }}</p>
                        <p class="text-lg md:text-xl text-yellow-500 leading-tight">{{ $event_time ?? 'Pukul 11:00 - 15:00 WIB' }}</p>
                    </div>

                    <!-- Lokasi -->
                    <div class="bg-gray-800 p-4 md:p-6 rounded-xl shadow-xl text-center border-t-4 border-blue-500">
                        <i data-lucide="map-pin" class="w-6 h-6 md:w-8 md:h-8 mx-auto text-blue-500 mb-2 md:mb-3"></i>
                        <p class="text-gray-400 text-sm md:text-lg">Lokasi Acara</p>
                        <p class="text-xl md:text-2xl title-font text-white mb-1 leading-tight">{{ $event_location ?? 'Gedung Serbaguna' }}</p>
                        <p class="text-gray-300 text-sm md:text-base leading-tight">{{ $event_address ?? 'Jl. Contoh No. 10, Jakarta Timur' }}</p>
                    </div>
                </div>

                <!-- Tombol Navigasi Google Maps -->
                <div class="text-center mt-6 md:mt-8">
                    <a href="{{ $maps_link ?? 'https://maps.app.goo.gl/CONTOH_MAPS_LINK' }}" target="_blank"
                       class="inline-flex items-center px-4 py-2 md:px-6 md:py-3 bg-blue-500 text-white font-semibold rounded-full shadow-lg 
                              hover:bg-blue-600 transition duration-300 text-sm md:text-base">
                        <i data-lucide="map" class="w-4 h-4 md:w-5 md:h-5 mr-2"></i> 
                        Lihat Peta Lokasi
                    </a>
                </div>
            </section>

            <!-- Bagian 3: Susunan Acara -->
            @if(isset($event_schedule) && !empty($event_schedule))
            <section class="mb-12 md:mb-16 fade-in-up">
                <h2 class="text-2xl md:text-3xl title-font text-center mb-6 md:mb-8 border-b border-gray-700 pb-2 md:pb-3">Susunan Acara</h2>
                <div class="bg-gray-800 p-4 md:p-6 rounded-xl shadow-xl">
                    <div class="text-gray-300 whitespace-pre-line text-center text-sm md:text-base leading-relaxed">{{ $event_schedule }}</div>
                </div>
            </section>
            @endif
            
            <!-- Bagian 4: Hitung Mundur -->
            <section class="mb-12 md:mb-16 text-center fade-in-up">
                <h2 class="text-2xl md:text-3xl title-font mb-4 md:mb-6">Hitung Mundur</h2>
                <div id="countdown" class="flex justify-center space-x-2 md:space-x-4 lg:space-x-8">
                    <div class="bg-gray-700 p-2 md:p-4 rounded-xl shadow-inner min-w-12 md:min-w-16">
                        <div id="days" class="text-2xl md:text-4xl lg:text-5xl font-extrabold text-yellow-500">00</div>
                        <div class="text-xs md:text-sm text-gray-400">Hari</div>
                    </div>
                    <div class="bg-gray-700 p-2 md:p-4 rounded-xl shadow-inner min-w-12 md:min-w-16">
                        <div id="hours" class="text-2xl md:text-4xl lg:text-5xl font-extrabold text-yellow-500">00</div>
                        <div class="text-xs md:text-sm text-gray-400">Jam</div>
                    </div>
                    <div class="bg-gray-700 p-2 md:p-4 rounded-xl shadow-inner min-w-12 md:min-w-16">
                        <div id="minutes" class="text-2xl md:text-4xl lg:text-5xl font-extrabold text-yellow-500">00</div>
                        <div class="text-xs md:text-sm text-gray-400">Menit</div>
                    </div>
                    <div class="bg-gray-700 p-2 md:p-4 rounded-xl shadow-inner min-w-12 md:min-w-16">
                        <div id="seconds" class="text-2xl md:text-4xl lg:text-5xl font-extrabold text-yellow-500">00</div>
                        <div class="text-xs md:text-sm text-gray-400">Detik</div>
                    </div>
                </div>
            </section>

            <!-- Bagian 5: Galeri Foto -->
            <section class="mb-12 md:mb-16 fade-in-up">
                <h2 class="text-2xl md:text-3xl title-font text-center mb-6 md:mb-8 border-b border-gray-700 pb-2 md:pb-3">📸 Gallery Kenangan</h2>
                <p class="text-center text-gray-400 text-sm md:text-base mb-6 md:mb-8 px-2">Momen-momen berharga keluarga kami</p>
                
                @if(isset($galleries) && $galleries->count() > 0)
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3 md:gap-4 lg:gap-6">
                    @foreach($galleries as $gallery)
                    <div class="group relative overflow-hidden rounded-lg shadow-lg hover:shadow-xl transition duration-300 bg-gray-800">
                        <img src="{{ $gallery->image_url }}" 
                             alt="{{ $gallery->title ?: 'Gallery Image' }}"
                             class="w-full h-48 sm:h-56 md:h-64 object-cover group-hover:scale-105 transition duration-300"
                             onerror="this.src='https://placehold.co/600x400/1f2937/f59e0b?text=Image+Not+Found'">
                        
                        @if($gallery->title || $gallery->description)
                        <div class="absolute inset-0 bg-black bg-opacity-0 group-hover:bg-opacity-40 transition duration-300 flex items-end">
                            <div class="p-3 md:p-4 text-white transform translate-y-full group-hover:translate-y-0 transition duration-300 w-full">
                                @if($gallery->title)
                                <h3 class="font-semibold text-sm md:text-lg mb-1">{{ $gallery->title }}</h3>
                                @endif
                                @if($gallery->description)
                                <p class="text-xs md:text-sm opacity-0 group-hover:opacity-100 transition duration-300">{{ Str::limit($gallery->description, 80) }}</p>
                                @endif
                            </div>
                        </div>
                        @endif
                    </div>
                    @endforeach
                </div>
                @else
                <!-- Fallback placeholder jika tidak ada gallery -->
                <div class="text-center py-6 md:py-8">
                    <div class="grid grid-cols-2 md:grid-cols-3 gap-3 md:gap-4 mb-4 md:mb-6">
                    @for($i = 1; $i <= 6; $i++)
                        <div class="bg-gray-800 rounded-lg overflow-hidden shadow-lg">
                            <img src="https://placehold.co/600x400/1f2937/f59e0b?text=Foto+{{ $i }}" 
                                 alt="Placeholder Foto {{ $i }}" 
                                 class="w-full h-32 sm:h-36 md:h-48 object-cover">
                            <div class="p-2 md:p-4">
                                <p class="text-gray-400 text-xs md:text-sm">Foto contoh {{ $i }}</p>
                            </div>
                        </div>
                    @endfor
                    </div>
                    <p class="text-gray-500 text-sm md:text-base">Belum ada gallery yang ditampilkan</p>
                </div>
                @endif
            </section>

            <!-- Bagian 6: RSVP dan Ucapan -->
            <section class="mb-16 md:mb-20 fade-in-up">
                <h2 class="text-2xl md:text-3xl title-font text-center mb-6 md:mb-8 border-b border-gray-700 pb-2 md:pb-3">Konfirmasi Kehadiran & Ucapan</h2>
                
                <div class="bg-gray-800 p-4 md:p-6 lg:p-10 rounded-xl shadow-2xl">
                    <form id="rsvp-form">
                        @csrf
                        <input type="hidden" name="invitation_code" value="{{ $invitation_code ?? '' }}">
                        
                        <div class="mb-3 md:mb-4">
                            <label for="name" class="block text-gray-300 font-medium mb-1 md:mb-2 text-sm md:text-base">Nama Anda</label>
                            <input type="text" id="name" name="name" required
                                   class="w-full p-2 md:p-3 rounded-lg bg-gray-700 border border-gray-600 focus:border-blue-500 focus:ring focus:ring-blue-500/50 text-white text-sm md:text-base"
                                   value="{{ $guest_name ?? '' }}">
                        </div>
                        <div class="mb-3 md:mb-4">
                            <label for="attendance" class="block text-gray-300 font-medium mb-1 md:mb-2 text-sm md:text-base">Konfirmasi Kehadiran</label>
                            <select id="attendance" name="attendance" required
                                    class="w-full p-2 md:p-3 rounded-lg bg-gray-700 border border-gray-600 focus:border-blue-500 focus:ring focus:ring-blue-500/50 text-white text-sm md:text-base appearance-none">
                                <option value="" disabled selected>Pilih Status</option>
                                <option value="hadir">Insya Allah Hadir</option>
                                <option value="tidak_hadir">Mohon Maaf Tidak Hadir</option>
                            </select>
                        </div>
                        <div class="mb-4 md:mb-6">
                            <label for="message" class="block text-gray-300 font-medium mb-1 md:mb-2 text-sm md:text-base">Tuliskan Ucapan & Doa</label>
                            <div class="relative">
                                <textarea id="message" name="message" rows="3" required
                                          class="w-full p-2 md:p-3 rounded-lg bg-gray-700 border border-gray-600 focus:border-blue-500 focus:ring focus:ring-blue-500/50 text-white text-sm md:text-base resize-none"></textarea>
                                
                                <button type="button" id="generate-ucapan-btn"
                                        class="absolute bottom-1 right-1 md:bottom-2 md:right-2 px-2 py-1 md:px-3 md:py-2 bg-blue-500 text-white text-xs md:text-sm font-semibold rounded-lg hover:bg-blue-600 transition duration-300 flex items-center">
                                    <span id="gemini-button-text">✨ Ide Ucapan</span>
                                    <div id="gemini-loading" class="spinner ml-1 md:ml-2 hidden"></div>
                                </button>
                            </div>
                        </div>
                        
                        <button type="submit" id="submit-rsvp-btn"
                                class="w-full px-4 py-2 md:px-6 md:py-3 bg-yellow-500 text-gray-900 font-bold rounded-lg shadow-lg 
                                       hover:bg-yellow-400 transition duration-300 text-sm md:text-base">
                            Kirim Konfirmasi & Ucapan
                        </button>
                    </form>
                    <div id="response-message" class="mt-3 md:mt-4 text-center hidden text-sm md:text-base"></div>
                </div>
            </section>

        </div>
    </main>

    <!-- Footer -->
    <footer class="text-center py-6 md:py-8 bg-gray-900 border-t border-gray-800 px-4">
        <p class="text-gray-500 text-xs md:text-sm leading-relaxed">Merupakan suatu kehormatan dan kebahagiaan bagi kami apabila Bapak/Ibu/Saudara/i berkenan hadir.</p>
        <p class="text-gray-400 mt-2 text-xs md:text-sm">&copy; {{ date('Y') }} Undangan Khitanan {{ $child_name ?? 'Fauzan' }}. Built with Laravel & Love.</p>
    </footer>
@endsection

@push('styles')
<style>
    /* Responsive font sizes for extra small devices */
    @media (max-width: 360px) {
        .text-4xl { font-size: 1.75rem; }
        .text-2xl { font-size: 1.5rem; }
        .text-xl { font-size: 1.25rem; }
        .text-lg { font-size: 1.125rem; }
    }
    
    /* Smooth animations */
    .fade-in-up {
        opacity: 0;
        transform: translateY(20px);
        transition: all 0.6s ease-out;
    }
    
    .fade-in-up.show {
        opacity: 1;
        transform: translateY(0);
    }
    
    /* Improved spacing for mobile */
    @media (max-width: 640px) {
        .container {
            padding-left: 0.75rem;
            padding-right: 0.75rem;
        }
    }

    /* Spinner untuk loading */
    .spinner {
        border: 2px solid #f3f3f3;
        border-top: 2px solid #3498db;
        border-radius: 50%;
        width: 16px;
        height: 16px;
        animation: spin 1s linear infinite;
        display: inline-block;
    }
    
    @keyframes spin {
        0% { transform: rotate(0deg); }
        100% { transform: rotate(360deg); }
    }
</style>
@endpush

@push('scripts')
<script>
    // ✅ DEKLARASI FUNGSI DI LEVEL GLOBAL DULU
    function checkFadeIns() {
        const fadeElements = document.querySelectorAll('.fade-in-up');
        fadeElements.forEach(element => {
            if (element.getBoundingClientRect().top < window.innerHeight * 0.85) {
                element.classList.add('show');
            }
        });
    }

    function initializeCountdown() {
        const eventDate = new Date("March 11, 2026 11:00:00").getTime();
        const countdownFunction = setInterval(updateCountdown, 1000);

        function updateCountdown() {
            const now = new Date().getTime();
            const distance = eventDate - now;

            const days = Math.floor(distance / (1000 * 60 * 60 * 24));
            const hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
            const minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
            const seconds = Math.floor((distance % (1000 * 60)) / 1000);
            
            const format = num => String(num).padStart(2, '0');

            const daysEl = document.getElementById("days");
            const hoursEl = document.getElementById("hours");
            const minutesEl = document.getElementById("minutes");
            const secondsEl = document.getElementById("seconds");
            
            if (daysEl) daysEl.innerHTML = format(days);
            if (hoursEl) hoursEl.innerHTML = format(hours);
            if (minutesEl) minutesEl.innerHTML = format(minutes);
            if (secondsEl) secondsEl.innerHTML = format(seconds);

            if (distance < 0) {
                clearInterval(countdownFunction);
                const countdownEl = document.getElementById("countdown");
                if (countdownEl) {
                    countdownEl.innerHTML = "<p class='text-xl md:text-2xl text-yellow-500'>Acara Sedang Berlangsung!</p>";
                }
            }
        }
        updateCountdown();
    }

    function initializeUcapanGenerator() {
        const generateUcapanBtn = document.getElementById('generate-ucapan-btn');
        const messageTextarea = document.getElementById('message');

        if (!generateUcapanBtn || !messageTextarea) {
            console.error('❌ Element generate ucapan tidak ditemukan!');
            return;
        }

        console.log('✅ Fungsi generate ucapan siap!');

        generateUcapanBtn.addEventListener('click', async function() {
            console.log('🎯 Tombol ide ucapan diklik!');
            
            const buttonText = document.getElementById('gemini-button-text');
            const loadingSpinner = document.getElementById('gemini-loading');
            const childName = "{{ $child_name ?? 'Fauzan' }}";
            const parentNames = "{{ $parent_names ?? 'Bapak dan Ibu' }}";

            // Show loading state
            buttonText.textContent = 'Membuat ucapan...';
            loadingSpinner.classList.remove('hidden');
            generateUcapanBtn.disabled = true;

            try {
                // Simulasi delay untuk efek loading
                await new Promise(resolve => setTimeout(resolve, 1500));

                // Daftar ucapan-ucapan template
                const ucapanTemplates = [
                    `Selamat atas khitanan Ananda ${childName}! Semoga menjadi anak yang sholih, sehat selalu, dan menjadi kebanggaan ${parentNames}. Doa kami menyertai. 🎉`,

                    `Taqabbalallahu minna wa minkum. Selamat menjalani khitanan untuk ${childName}. Semoga menjadi momentum untuk lebih dekat dengan Allah dan menjadi anak yang berbakti. 👍`,

                    `Masya Allah, tabarakallah! Selamat ya untuk ${childName} atas khitanannya. Semoga menjadi anak yang sholih, cerdas, dan selalu dalam lindungan Allah. Aamiin. ✨`,

                    `Selamat atas khitanan putra tercinta ${parentNames}, ${childName}. Semoga menjadi anak yang sholih, sehat wal afiat, dan membawa kebahagiaan untuk keluarga. 🎊`,

                    `Barakallahu fiik. Selamat untuk ${childName} yang telah mengikuti sunnah Rasulullah. Semoga menjadi anak yang sholih, berakhlak mulia, dan sukses dunia akhirat. 🌟`,

                    `Selamat menjalani khitanan untuk ${childName}! Semoga menjadi anak yang kuat imannya, sehat jasmani rohaninya, dan selalu membawa kebanggaan untuk ${parentNames}. 💫`,

                    `Alhamdulillah, selamat atas khitanan Ananda ${childName}. Semoga menjadi anak yang sholih, pintar, dan selalu dalam keberkahan Allah SWT. Doa kami menyertai. 🕌`,

                    `Taqabbalallahu minna wa minkum shalihal a'mal. Selamat untuk ${childName}, semoga khitanan ini membawa berkah dan menjadi anak yang selalu dalam kebaikan. 🌙`
                ];

                // Pilih ucapan random
                const randomUcapan = ucapanTemplates[Math.floor(Math.random() * ucapanTemplates.length)];
                
                console.log('✅ Ucapan generated:', randomUcapan);
                
                // Set value ke textarea dengan efek ketik
                messageTextarea.value = '';
                let index = 0;
                const typingEffect = setInterval(() => {
                    if (index < randomUcapan.length) {
                        messageTextarea.value += randomUcapan[index];
                        index++;
                        // Auto scroll ke bottom
                        messageTextarea.scrollTop = messageTextarea.scrollHeight;
                    } else {
                        clearInterval(typingEffect);
                    }
                }, 30);

            } catch (error) {
                console.error('Error generating ucapan:', error);
                // Fallback ucapan sederhana
                messageTextarea.value = `Selamat atas khitanan ${childName}! Semoga menjadi anak yang sholih dan membahagiakan ${parentNames}. Doa kami menyertai.`;
            } finally {
                // Reset button state
                buttonText.textContent = '✨ Ide Ucapan';
                loadingSpinner.classList.add('hidden');
                generateUcapanBtn.disabled = false;
            }
        });
    }

    function initializeRSVPForm() {
        const rsvpForm = document.getElementById('rsvp-form');
        if (!rsvpForm) return;

        rsvpForm.addEventListener('submit', async function(e) {
            e.preventDefault();
            
            const submitBtn = document.getElementById('submit-rsvp-btn');
            const responseMessage = document.getElementById('response-message');
            
            if (!submitBtn || !responseMessage) return;

            const originalText = submitBtn.innerHTML;
            submitBtn.innerHTML = '<div class="spinner"></div> Mengirim...';
            submitBtn.disabled = true;

            try {
                const formData = new FormData(rsvpForm);
                const response = await fetch('/rsvp', {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                        'Accept': 'application/json'
                    },
                    body: formData
                });

                const result = await response.json();
                responseMessage.textContent = result.message;
                responseMessage.classList.remove('hidden');
                responseMessage.className = result.success ? 
                    'mt-3 md:mt-4 text-center text-green-400 text-sm md:text-base' : 
                    'mt-3 md:mt-4 text-center text-red-400 text-sm md:text-base';
                
                if (result.success) rsvpForm.reset();
                
                setTimeout(() => responseMessage.classList.add('hidden'), 5000);
                
            } catch (error) {
                responseMessage.className = 'mt-3 md:mt-4 text-center text-red-400 text-sm md:text-base';
                responseMessage.textContent = 'Terjadi kesalahan. Silakan coba lagi.';
                responseMessage.classList.remove('hidden');
            } finally {
                submitBtn.innerHTML = originalText;
                submitBtn.disabled = false;
            }
        });
    }

    // ✅ MAIN INITIALIZATION
    document.addEventListener('DOMContentLoaded', function() {
        console.log('🚀 DOM Content Loaded - Initializing invitation...');

        // Inisialisasi Lucide Icons
        if (typeof lucide !== 'undefined') {
            lucide.createIcons();
            console.log('✅ Lucide icons initialized');
        }

        // Element references
        const coverOverlay = document.getElementById('cover-overlay');
        const mainContent = document.getElementById('main-content');
        const openBtn = document.getElementById('open-invitation-btn');
        const music = document.getElementById('background-music');
        const musicToggle = document.getElementById('music-toggle');

        // Debug element existence
        console.log('🔍 Element check:');
        console.log('- Cover Overlay:', coverOverlay);
        console.log('- Main Content:', mainContent);
        console.log('- Open Button:', openBtn);
        console.log('- Music:', music);
        console.log('- Music Toggle:', musicToggle);

        // Jika elemen penting tidak ditemukan, show error
        if (!coverOverlay) {
            console.error('❌ Cover overlay tidak ditemukan!');
            return;
        }
        if (!mainContent) {
            console.error('❌ Main content tidak ditemukan!');
            return;
        }
        if (!openBtn) {
            console.error('❌ Open button tidak ditemukan!');
            return;
        }

        console.log('✅ Semua elemen utama ditemukan');

        // 1. Cover & Music Logic - FIXED
        openBtn.addEventListener('click', function() {
            console.log('🎯 Tombol "Buka Undangan" diklik!');
            
            // Hide cover dengan fade effect
            coverOverlay.style.opacity = '0';
            console.log('🎯 Cover opacity di-set ke 0');
            
            setTimeout(function() {
                console.log('🎯 Menampilkan main content...');
                coverOverlay.classList.add('hidden');
                mainContent.classList.remove('hidden');
                console.log('✅ Cover hidden, Main content shown');
                
                // Coba play musik
                if (music) {
                    music.play().then(() => {
                        console.log('🎵 Musik berhasil diputar');
                    }).catch(function(error) {
                        console.log('🎵 Autoplay blocked:', error);
                    });
                }
                
                // Trigger initial animations
                checkFadeIns();
                window.addEventListener('scroll', checkFadeIns);
                console.log('✅ Animations initialized');
                
            }, 1000);
        });

        // 2. Music Toggle Logic
        if (musicToggle && music) {
            let isPlaying = false;
            const musicIcon = document.getElementById('music-icon');
            
            musicToggle.addEventListener('click', function() {
                if (isPlaying) {
                    music.pause();
                    if (musicIcon) musicIcon.setAttribute('data-lucide', 'volume-x');
                    console.log('🔇 Musik di-pause');
                } else {
                    music.play().catch(console.log);
                    if (musicIcon) musicIcon.setAttribute('data-lucide', 'volume-2');
                    console.log('🔊 Musik di-play');
                }
                isPlaying = !isPlaying;
                lucide.createIcons();
            });
        }

        // Initialize semua fungsi
        console.log('🚀 Initializing semua fungsi...');
        initializeCountdown();
        initializeUcapanGenerator();
        initializeRSVPForm();
        
        // Initial fade in check
        setTimeout(checkFadeIns, 100);
        console.log('✅ Semua fungsi di-initialize!');

        // Auto-hide cover setelah 5 detik (optional)
        setTimeout(() => {
            if (coverOverlay && !coverOverlay.classList.contains('hidden')) {
                console.log('⏰ Auto-opening invitation...');
                openBtn.click();
            }
        }, 5000);
    });

    // ✅ FALLBACK: Jika DOMContentLoaded gagal, coba dengan event lain
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initializeAll);
    } else {
        // DOM sudah siap, initialize langsung
        setTimeout(initializeAll, 100);
    }

    function initializeAll() {
        // Re-run initialization jika diperlukan
        const openBtn = document.getElementById('open-invitation-btn');
        if (openBtn) {
            openBtn.addEventListener('click', handleOpenInvitation);
        }
    }

    function handleOpenInvitation() {
        const coverOverlay = document.getElementById('cover-overlay');
        const mainContent = document.getElementById('main-content');
        
        if (coverOverlay && mainContent) {
            coverOverlay.style.opacity = '0';
            setTimeout(() => {
                coverOverlay.classList.add('hidden');
                mainContent.classList.remove('hidden');
            }, 1000);
        }
    }
</script>
@endpush

<!-- Tambahkan di bagian manapun, misalnya di footer: -->
<footer class="text-center py-6 md:py-8 bg-gray-900 border-t border-gray-800 px-4">
    <p class="text-gray-500 text-xs md:text-sm leading-relaxed">Merupakan suatu kehormatan dan kebahagiaan bagi kami apabila Bapak/Ibu/Saudara/i berkenan hadir.</p>
    
    <!-- Link ke Wall Ucapan -->
    <div class="mt-4">
        <a href="{{ route('wall') }}" 
           class="inline-flex items-center bg-amber-500 text-white px-4 py-2 rounded-lg hover:bg-amber-600 transition duration-300">
            <i data-lucide="message-circle" class="w-4 h-4 mr-2"></i>
            Lihat Wall Ucapan Tamu
        </a>
    </div>
    
    <p class="text-gray-400 mt-4 text-xs md:text-sm">&copy; {{ date('Y') }} Undangan Khitanan {{ $child_name ?? 'Fauzan' }}. Built with Laravel & Love.</p>
</footer>