<?php
// app/Http/Controllers/Admin/GalleryController.php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Gallery;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class GalleryController extends Controller
{
    // Menampilkan semua foto galeri
    public function index()
    {
        $galleries = Gallery::ordered()->get();
        return view('admin.galleries.index', compact('galleries'));
    }

    // Form tambah foto baru
    public function create()
    {
        return view('admin.galleries.create');
    }

    // Simpan foto baru
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'nullable|string|max:255',
            'description' => 'nullable|string|max:1000',
            'image' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
            'order' => 'nullable|integer'
        ]);

        try {
            // Upload gambar
            if ($request->hasFile('image')) {
                $imagePath = $request->file('image')->store('gallery', 'public');
                
                // Buat record gallery
                Gallery::create([
                    'title' => $request->title,
                    'description' => $request->description,
                    'image_path' => $imagePath,
                    'order' => $request->order ?? 0,
                    'is_active' => true
                ]);

                return redirect()->route('admin.galleries.index')
                                 ->with('success', 'Foto berhasil ditambahkan!');
            }

            return back()->with('error', 'Gagal mengupload gambar.');

        } catch (\Exception $e) {
            return back()->with('error', 'Terjadi error: ' . $e->getMessage());
        }
    }

    // Form edit foto
    public function edit($id)
    {
        $gallery = Gallery::findOrFail($id);
        return view('admin.galleries.edit', compact('gallery'));
    }

    // Update foto
    public function update(Request $request, $id)
    {
        $request->validate([
            'title' => 'nullable|string|max:255',
            'description' => 'nullable|string|max:1000',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'order' => 'nullable|integer',
            'is_active' => 'boolean'
        ]);

        try {
            $gallery = Gallery::findOrFail($id);
            $data = [
                'title' => $request->title,
                'description' => $request->description,
                'order' => $request->order ?? $gallery->order,
                'is_active' => $request->has('is_active')
            ];

            // Jika ada gambar baru, upload dan hapus yang lama
            if ($request->hasFile('image')) {
                // Hapus gambar lama
                if ($gallery->image_path && Storage::disk('public')->exists($gallery->image_path)) {
                    Storage::disk('public')->delete($gallery->image_path);
                }

                // Upload gambar baru
                $imagePath = $request->file('image')->store('gallery', 'public');
                $data['image_path'] = $imagePath;
            }

            $gallery->update($data);

            return redirect()->route('admin.galleries.index')
                             ->with('success', 'Foto berhasil diupdate!');

        } catch (\Exception $e) {
            return back()->with('error', 'Terjadi error: ' . $e->getMessage());
        }
    }

    // Hapus foto
    public function destroy($id)
    {
        try {
            $gallery = Gallery::findOrFail($id);

            // Hapus file gambar
            if ($gallery->image_path && Storage::disk('public')->exists($gallery->image_path)) {
                Storage::disk('public')->delete($gallery->image_path);
            }

            $gallery->delete();

            return redirect()->route('admin.galleries.index')
                             ->with('success', 'Foto berhasil dihapus!');

        } catch (\Exception $e) {
            return back()->with('error', 'Terjadi error: ' . $e->getMessage());
        }
    }

    // Update status aktif/tidak
    public function toggleStatus($id)
    {
        try {
            $gallery = Gallery::findOrFail($id);
            $gallery->update([
                'is_active' => !$gallery->is_active
            ]);

            $status = $gallery->is_active ? 'diaktifkan' : 'dinonaktifkan';
            return back()->with('success', "Foto berhasil $status!");

        } catch (\Exception $e) {
            return back()->with('error', 'Terjadi error: ' . $e->getMessage());
        }
    }

    // Update urutan foto
    public function updateOrder(Request $request)
    {
        try {
            foreach ($request->order as $order => $id) {
                Gallery::where('id', $id)->update(['order' => $order]);
            }

            return response()->json(['success' => true, 'message' => 'Urutan berhasil diupdate!']);

        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'Terjadi error: ' . $e->getMessage()], 500);
        }
    }
}