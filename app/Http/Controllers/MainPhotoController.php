<?php

namespace App\Http\Controllers;

use App\Models\InvitationLink;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

class MainPhotoController extends Controller
{
    // ✅ ALGORITMA: Menampilkan form upload foto utama
    public function create($code)
    {
        $invitation = InvitationLink::where('unique_code', $code)->firstOrFail();
        
        return view('admin.main-photo.create', compact('invitation'));
    }

    // ✅ ALGORITMA: Menyimpan foto utama
    public function store(Request $request, $code)
{
    $invitation = InvitationLink::where('unique_code', $code)->firstOrFail();

    // Validasi input
    $validator = Validator::make($request->all(), [
        'main_photo' => 'required|image|mimes:jpeg,png,jpg,gif,webp|max:5120',
        'main_photo_caption' => 'nullable|string|max:255'
    ]);

    if ($validator->fails()) {
        return redirect()->back()
            ->withErrors($validator)
            ->withInput();
    }

    try {
        \Log::info('Starting photo upload for: ' . $invitation->child_name);

        // Hapus foto lama jika ada
        if ($invitation->main_photo_path && Storage::disk('public')->exists($invitation->main_photo_path)) {
            Storage::disk('public')->delete($invitation->main_photo_path);
            \Log::info('Deleted old photo: ' . $invitation->main_photo_path);
        }

        // Upload foto baru
        if ($request->hasFile('main_photo')) {
            $imageFile = $request->file('main_photo');
            $imageName = 'main_photo_' . time() . '_' . uniqid() . '.' . $imageFile->getClientOriginalExtension();
            $imagePath = $imageFile->storeAs('main_photos', $imageName, 'public');
            
            \Log::info('Photo uploaded to: ' . $imagePath);
            \Log::info('File exists: ' . (Storage::disk('public')->exists($imagePath) ? 'YES' : 'NO'));
        }

        // ✅ CEK DULU apakah kolom ada sebelum update
        $table = (new InvitationLink())->getTable();
        $columns = \Schema::getColumnListing($table);
        
        \Log::info('Available columns: ' . implode(', ', $columns));
        
        if (!in_array('main_photo_path', $columns)) {
            throw new \Exception('Kolom main_photo_path tidak ada di database. Jalankan php artisan migrate');
        }

        // Update data invitation
        $invitation->update([
            'main_photo_path' => $imagePath,
            'main_photo_caption' => $request->main_photo_caption
        ]);

        \Log::info('Database updated with photo path: ' . $imagePath);

        return redirect()->route('admin.links')
            ->with('success', 'Foto utama berhasil diupload!');

    } catch (\Exception $e) {
        // Error handling: hapus file jika upload gagal
        if (isset($imagePath) && Storage::disk('public')->exists($imagePath)) {
            Storage::disk('public')->delete($imagePath);
            \Log::info('Cleaned up uploaded file due to error');
        }

        \Log::error('Photo upload error: ' . $e->getMessage());

        return redirect()->back()
            ->with('error', 'Terjadi kesalahan: ' . $e->getMessage())
            ->withInput();
    }
}

    // ✅ ALGORITMA: Menampilkan form edit foto utama
    public function edit($code)
    {
        $invitation = InvitationLink::where('unique_code', $code)->firstOrFail();
        
        return view('admin.main-photo.edit', compact('invitation'));
    }

    // ✅ ALGORITMA: Update foto utama
    public function update(Request $request, $code)
    {
        $invitation = InvitationLink::where('unique_code', $code)->firstOrFail();

        // Validasi input
        $validator = Validator::make($request->all(), [
            'main_photo' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:5120',
            'main_photo_caption' => 'nullable|string|max:255'
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        try {
            $oldImagePath = $invitation->main_photo_path;
            $newImagePath = $oldImagePath;

            // ALGORITMA UPDATE FOTO UTAMA:
            // 1. Jika ada file gambar baru
            if ($request->hasFile('main_photo')) {
                // Upload gambar baru
                $imageFile = $request->file('main_photo');
                $imageName = 'main_photo_' . time() . '_' . uniqid() . '.' . $imageFile->getClientOriginalExtension();
                $newImagePath = $imageFile->storeAs('main_photos', $imageName, 'public');

                // Hapus gambar lama jika ada
                if ($oldImagePath && Storage::disk('public')->exists($oldImagePath)) {
                    Storage::disk('public')->delete($oldImagePath);
                }
            }

            // 2. Update data
            $updateData = ['main_photo_caption' => $request->main_photo_caption];
            
            if ($request->hasFile('main_photo')) {
                $updateData['main_photo_path'] = $newImagePath;
            }

            $invitation->update($updateData);

            return redirect()->route('admin.links')
                ->with('success', 'Foto utama berhasil diupdate!');

        } catch (\Exception $e) {
            // Rollback: hapus gambar baru jika upload gagal
            if (isset($newImagePath) && $newImagePath !== $oldImagePath) {
                if (Storage::disk('public')->exists($newImagePath)) {
                    Storage::disk('public')->delete($newImagePath);
                }
            }

            return redirect()->back()
                ->with('error', 'Terjadi kesalahan: ' . $e->getMessage())
                ->withInput();
        }
    }

    // ✅ ALGORITMA: Hapus foto utama
    public function destroy($code)
    {
        $invitation = InvitationLink::where('unique_code', $code)->firstOrFail();

        try {
            // ALGORITMA HAPUS FOTO UTAMA:
            // 1. Simpan path untuk dihapus
            $imagePath = $invitation->main_photo_path;
            
            // 2. Update data menjadi null
            $invitation->update([
                'main_photo_path' => null,
                'main_photo_caption' => null
            ]);

            // 3. Hapus file fisik
            if ($imagePath && Storage::disk('public')->exists($imagePath)) {
                Storage::disk('public')->delete($imagePath);
            }

            return redirect()->route('admin.links')
                ->with('success', 'Foto utama berhasil dihapus!');

        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    // ✅ ALGORITMA: Preview foto utama
    public function show($code)
    {
        $invitation = InvitationLink::where('unique_code', $code)->firstOrFail();
        
        if (!$invitation->main_photo_path) {
            return redirect()->back()
                ->with('error', 'Tidak ada foto utama untuk undangan ini.');
        }

        return view('admin.main-photo.show', compact('invitation'));
    }
}