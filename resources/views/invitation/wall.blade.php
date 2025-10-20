<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Wall Ucapan - {{ $child_name ?? 'Fauzan' }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
</head>
<body class="min-h-screen bg-gradient-to-br from-amber-50 to-yellow-100">
    <div class="container mx-auto px-4 py-8 max-w-4xl">
        <!-- Header -->
        <div class="text-center mb-12">
            <a href="{{ url('/') }}" class="inline-flex items-center text-amber-600 hover:text-amber-700 mb-4">
                <i data-lucide="arrow-left" class="w-4 h-4 mr-2"></i>
                Kembali ke Undangan
            </a>
            <h1 class="text-4xl md:text-5xl font-bold text-amber-800 mb-4">📝 Wall Ucapan</h1>
            <p class="text-lg text-amber-600">Ucapan dan doa dari para tamu undangan</p>
            <div class="mt-4 bg-white rounded-lg p-4 shadow-lg inline-block">
                <p class="text-amber-800 font-semibold">Untuk: {{ $child_name ?? 'Fauzan' }}</p>
                <p class="text-amber-600 text-sm">Putra dari {{ $parent_names ?? 'Bapak dan Ibu' }}</p>
            </div>
        </div>

        <!-- Stats -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-8">
            <div class="bg-white rounded-xl p-6 text-center shadow-lg">
                <div class="text-3xl font-bold text-amber-600">{{ $totalMessages }}</div>
                <div class="text-amber-800">Total Ucapan</div>
            </div>
            <div class="bg-white rounded-xl p-6 text-center shadow-lg">
                <div class="text-3xl font-bold text-green-600">{{ $attendingCount }}</div>
                <div class="text-green-800">Konfirmasi Hadir</div>
            </div>
            <div class="bg-white rounded-xl p-6 text-center shadow-lg">
                <div class="text-3xl font-bold text-red-600">{{ $notAttendingCount }}</div>
                <div class="text-red-800">Tidak Hadir</div>
            </div>
        </div>

        <!-- Guestbook Messages -->
        <div class="space-y-6">
            @forelse($guestbooks as $guestbook)
            <div class="bg-white rounded-xl p-6 shadow-lg border-l-4 
                {{ $guestbook->attendance === 'hadir' ? 'border-green-500' : 'border-red-500' }}">
                <div class="flex flex-col md:flex-row md:items-start md:justify-between mb-4">
                    <div class="flex items-start space-x-3">
                        <div class="w-12 h-12 bg-amber-100 rounded-full flex items-center justify-center flex-shrink-0">
                            <span class="text-amber-600 font-semibold text-lg">
                                {{ strtoupper(substr($guestbook->name, 0, 1)) }}
                            </span>
                        </div>
                        <div>
                            <h3 class="font-semibold text-gray-800 text-lg">{{ $guestbook->name }}</h3>
                            <div class="flex items-center space-x-2 mt-1">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium 
                                    {{ $guestbook->attendance === 'hadir' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                    <i data-lucide="{{ $guestbook->attendance === 'hadir' ? 'check-circle' : 'x-circle' }}" 
                                       class="w-3 h-3 mr-1"></i>
                                    {{ $guestbook->attendance_status }}
                                </span>
                                <span class="text-gray-500 text-sm">
                                    {{ $guestbook->created_at->diffForHumans() }}
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="bg-gray-50 rounded-lg p-4 mt-3">
                    <p class="text-gray-700 leading-relaxed whitespace-pre-line">{{ $guestbook->message }}</p>
                </div>
            </div>
            @empty
            <div class="text-center py-12">
                <i data-lucide="message-circle" class="w-16 h-16 text-gray-400 mx-auto mb-4"></i>
                <h3 class="text-xl font-semibold text-gray-600 mb-2">Belum ada ucapan</h3>
                <p class="text-gray-500">Jadilah yang pertama mengirimkan ucapan dan doa!</p>
            </div>
            @endforelse
        </div>

        <!-- Pagination -->
        @if($guestbooks->hasPages())
        <div class="mt-8">
            {{ $guestbooks->links() }}
        </div>
        @endif

        <!-- Floating Action Button -->
        <a href="{{ url('/') }}" 
           class="fixed bottom-6 right-6 bg-amber-500 text-white p-4 rounded-full shadow-lg hover:bg-amber-600 transition duration-300 z-50">
            <i data-lucide="heart" class="w-6 h-6"></i>
        </a>
    </div>

    <script>
        // Initialize Lucide icons
        lucide.createIcons();
    </script>
</body>
</html>