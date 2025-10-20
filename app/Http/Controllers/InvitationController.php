<?php
// app/Http/Controllers/InvitationController.php

namespace App\Http\Controllers;

use App\Models\InvitationLink;
use App\Models\Guest;
use App\Models\Gallery;
use App\Models\Guestbook;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log; // ✅ TAMBAHKAN INI

class InvitationController extends Controller
{
    // ✅ LIST LINKS - HALAMAN UTAMA ADMIN
    public function listLinks()
    {
        $links = InvitationLink::latest()->get();
        return view('admin.links', compact('links'));
    }

    // ✅ GENERATE LINKS - HANYA ADMIN
    public function generateLinks(Request $request)
    {
        try {
            $request->validate([
                'count' => 'required|integer|min:1|max:100',
                'guest_name' => 'required|string|max:255',
                'child_name' => 'required|string|max:255',
                'parent_names' => 'required|string|max:255',
                'event_date' => 'required|string|max:255',
                'event_time' => 'required|string|max:255',
                'event_location' => 'required|string|max:255',
                'event_address' => 'required|string|max:255',
                'maps_link' => 'required|url|max:255',
                'event_schedule' => 'required|string|max:1000'
            ]);

            $links = [];

            DB::beginTransaction();

            for ($i = 0; $i < $request->count; $i++) {
                $linkData = [
                    'unique_code' => Str::random(10),
                    'guest_name' => $request->guest_name,
                    'child_name' => $request->child_name,
                    'parent_names' => $request->parent_names,
                    'event_date' => $request->event_date,
                    'event_time' => $request->event_time,
                    'event_location' => $request->event_location,
                    'event_address' => $request->event_address,
                    'maps_link' => $request->maps_link,
                    'event_schedule' => $request->event_schedule,
                    'is_used' => true
                ];

                $link = InvitationLink::create($linkData);

                $links[] = [
                    'url' => $link->invitation_url,
                    'guest_name' => $link->guest_name,
                    'code' => $link->unique_code
                ];
            }

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Link undangan berhasil digenerate!',
                'links' => $links
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            
            // ✅ GUNAKAN Log FACADE YANG SUDAH DI-IMPORT
            Log::error('Error generating links: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'Terjadi error: ' . $e->getMessage(),
                'error_details' => $e->getMessage()
            ], 500);
        }
    }

    // ✅ EDIT DATA - HANYA ADMIN
    public function adminEdit($code)
    {
        $invitation = InvitationLink::where('unique_code', $code)->firstOrFail();

        return view('admin.edit-invitation', [
            'invitation' => $invitation,
            'code' => $code
        ]);
    }

    // ✅ UPDATE DATA - HANYA ADMIN
    public function adminUpdate(Request $request, $code)
    {
        $request->validate([
            'guest_name' => 'required|string|max:255',
            'child_name' => 'required|string|max:255',
            'parent_names' => 'required|string|max:255',
            'event_date' => 'required|string|max:255',
            'event_time' => 'required|string|max:255',
            'event_location' => 'required|string|max:255',
            'event_address' => 'required|string|max:255',
            'maps_link' => 'required|url|max:255',
            'event_schedule' => 'required|string|max:1000'
        ]);

        $invitation = InvitationLink::where('unique_code', $code)->firstOrFail();

        $invitation->update([
            'guest_name' => $request->guest_name,
            'child_name' => $request->child_name,
            'parent_names' => $request->parent_names,
            'event_date' => $request->event_date,
            'event_time' => $request->event_time,
            'event_location' => $request->event_location,
            'event_address' => $request->event_address,
            'maps_link' => $request->maps_link,
            'event_schedule' => $request->event_schedule,
            'is_used' => true
        ]);

        return redirect()->route('admin.links')
                         ->with('success', 'Data undangan berhasil diupdate!');
    }

    // ✅ MENAMPILKAN UNDANGAN - PUBLIC
    public function show($code)
{
    $invitation = InvitationLink::where('unique_code', $code)->firstOrFail();

    // ✅ Ambil foto galeri yang aktif
    $galleries = Gallery::active()->ordered()->get();

    $data = [
        'invitation' => $invitation, // ✅ INI YANG PENTING!
        'child_name' => $invitation->child_name,
        'parent_names' => $invitation->parent_names,
        'event_date' => $invitation->event_date,
        'event_time' => $invitation->event_time,
        'event_location' => $invitation->event_location,
        'event_address' => $invitation->event_address,
        'maps_link' => $invitation->maps_link,
        'guest_name' => $invitation->guest_name,
        'event_schedule' => $invitation->event_schedule,
        'galleries' => $galleries,
        'invitation_code' => $code,
        'is_custom_link' => true
    ];

    // DEBUG: Log data yang dikirim
    \Log::info('Invitation data sent to view:', [
        'code' => $code,
        'has_invitation' => !is_null($invitation),
        'photo_path' => $invitation->main_photo_path,
        'child_name' => $invitation->child_name
    ]);

    return view('invitation', $data);
}

    // ✅ DEFAULT INVITATION (TANPA CUSTOM LINK) - PUBLIC
   public function index()
{
    // ✅ Ambil foto galeri yang aktif untuk default invitation juga
    $galleries = Gallery::active()->ordered()->get();

    // Buat invitation object dummy untuk default view
    $invitation = new \stdClass();
    $invitation->main_photo_path = null;
    $invitation->main_photo_caption = null;

    $data = [
        'invitation' => $invitation, // ✅ TAMBAH INI
        'child_name' => 'Restya',
        'parent_names' => 'Bapak dan Ibu',
        'event_date' => 'Sabtu, 11 Maret 2026',
        'event_time' => '11:00 - 15:00 WIB',
        'event_location' => 'Pos Ronda Perum haidar',
        'event_address' => 'Jl. Garuda Kel. Sindangpalay Kota Sukabumi',
        'maps_link' => 'https://maps.app.goo.gl/DVVYmpAPdHERaX9J9',
        'event_schedule' => "11:00 - 11:30 : Sambutan dan Doa\n11:30 - 13:00 : Prosesi Khitanan\n13:00 - 15:00 : Ramah Tamah dan Makan Siang",
        'galleries' => $galleries,
        'is_custom_link' => false
    ];

    return view('invitation', $data);
}

    
    // ✅ RSVP - TAMU HANYA BISA KONFIRMASI KEHADIRAN - PUBLIC
    // Di InvitationController - method storeRSVP
public function storeRSVP(Request $request)
{
    \Log::info('=== RSVP DEBUG START ===');
    \Log::info('Request Data:', $request->all());
    \Log::info('CSRF Token:', ['token' => $request->header('X-CSRF-TOKEN')]);

    $validated = $request->validate([
        'name' => 'required|string|max:255',
        'attendance' => 'required|in:hadir,tidak_hadir',
        'message' => 'required|string|max:1000',
        'invitation_code' => 'nullable|string|max:255'
    ]);

    \Log::info('Validated Data:', $validated);

    try {
        \Log::info('Attempting to create Guestbook record...');

        // ✅ SIMPAN KE GUESTBOOK
        $guestbook = Guestbook::create([
            'name' => $validated['name'],
            'attendance' => $validated['attendance'],
            'message' => $validated['message'],
            'invitation_code' => $validated['invitation_code'] ?? null,
            'is_approved' => true
        ]);

        \Log::info('Guestbook created successfully:', ['id' => $guestbook->id]);

        return response()->json([
            'success' => true,
            'message' => 'Terima kasih atas konfirmasi kehadiran dan ucapan Anda!'
        ]);

    } catch (\Exception $e) {
        \Log::error('RSVP Error Details:', [
            'message' => $e->getMessage(),
            'file' => $e->getFile(),
            'line' => $e->getLine(),
            'trace' => $e->getTraceAsString()
        ]);

        return response()->json([
            'success' => false,
            'message' => 'Terjadi kesalahan. Silakan coba lagi.',
            'debug_error' => $e->getMessage() // Hanya untuk development
        ], 500);
    }
    
}
     // ✅ MENAMPILKAN WALL/UCAPAN
public function showWall()
{
    $guestbooks = Guestbook::approved()
        ->latest()
        ->paginate(20);

    $stats = [
        'totalMessages' => Guestbook::approved()->count(),
        'attendingCount' => Guestbook::approved()->where('attendance', 'hadir')->count(),
        'notAttendingCount' => Guestbook::approved()->where('attendance', 'tidak_hadir')->count()
    ];

    return view('invitation.wall', array_merge([
        'guestbooks' => $guestbooks,
    ], $stats, [
        'child_name' => 'Fauzan', // Default
        'parent_names' => 'Bapak dan Ibu'
    ]));
}

// ✅ MENAMPILKAN WALL BERDASARKAN KODE
public function showWallByCode($code)
{
    $invitation = InvitationLink::where('unique_code', $code)->first();
    
    $guestbooks = Guestbook::approved()
        ->where('invitation_code', $code)
        ->latest()
        ->paginate(20);

    $stats = [
        'totalMessages' => Guestbook::approved()->where('invitation_code', $code)->count(),
        'attendingCount' => Guestbook::approved()->where('invitation_code', $code)->where('attendance', 'hadir')->count(),
        'notAttendingCount' => Guestbook::approved()->where('invitation_code', $code)->where('attendance', 'tidak_hadir')->count()
    ];

    return view('invitation.wall', array_merge([
        'guestbooks' => $guestbooks,
    ], $stats, [
        'child_name' => $invitation->child_name ?? 'Fauzan',
        'parent_names' => $invitation->parent_names ?? 'Bapak dan Ibu'
    ]));
}
}