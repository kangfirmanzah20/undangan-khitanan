<?php
// app/Http/Controllers/GalleryController.php

namespace App\Http\Controllers;

use App\Models\Gallery;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class GalleryController extends Controller
{
    // ✅ MENAMPILKAN DAFTAR GALLERIES
    public function index()
    {
        $galleries = Gallery::orderBy('order')->orderBy('created_at', 'desc')->get();
        
        return view('admin.galleries.index', compact('galleries'));
    }

    // ✅ MENAMPILKAN FORM TAMBAH GALLERY
    public function create()
    {
        return view('admin.galleries.create');
    }

    // ✅ MENYIMPAN GALLERY BARU
    public function store(Request $request)
    {
        $request->validate([
            'image' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
            'title' => 'nullable|string|max:255',        // ✅ GUNAKAN title
            'description' => 'nullable|string',          // ✅ GUNAKAN description
            'order' => 'nullable|integer',
        ]);

        // Upload image
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('galleries', 'public');
        }

        // Create gallery
        Gallery::create([
            'image_path' => $imagePath,
            'title' => $request->title,                  // ✅ GUNAKAN title
            'description' => $request->description,      // ✅ GUNAKAN description
            'order' => $request->order ?? 0,
            'is_active' => $request->has('is_active'),
        ]);

        return redirect()->route('admin.galleries.index')
                         ->with('success', 'Gallery berhasil ditambahkan!');
    }

    // ✅ MENAMPILKAN FORM EDIT GALLERY
    public function edit(Gallery $gallery)
    {
        return view('admin.galleries.edit', compact('gallery'));
    }

    // ✅ UPDATE GALLERY (HANYA SATU METHOD INI)
    public function update(Request $request, Gallery $gallery)
    {
        $request->validate([
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'title' => 'nullable|string|max:255',        // ✅ GUNAKAN title
            'description' => 'nullable|string',          // ✅ GUNAKAN description
            'order' => 'nullable|integer',
        ]);

        // Update image jika ada file baru
        if ($request->hasFile('image')) {
            // Hapus image lama
            if ($gallery->image_path && Storage::disk('public')->exists($gallery->image_path)) {
                Storage::disk('public')->delete($gallery->image_path);
            }
            
            $imagePath = $request->file('image')->store('galleries', 'public');
            $gallery->image_path = $imagePath;
        }

        // Update data lainnya
        $gallery->title = $request->title;                // ✅ GUNAKAN title
        $gallery->description = $request->description;    // ✅ GUNAKAN description
        $gallery->order = $request->order ?? $gallery->order;
        $gallery->is_active = $request->has('is_active');
        $gallery->save();

        return redirect()->route('admin.galleries.index')
                         ->with('success', 'Gallery berhasil diupdate!');
    }

    // ✅ HAPUS GALLERY
    public function destroy(Gallery $gallery)
    {
        // Hapus file image
        if ($gallery->image_path && Storage::disk('public')->exists($gallery->image_path)) {
            Storage::disk('public')->delete($gallery->image_path);
        }

        $gallery->delete();

        return redirect()->route('admin.galleries.index')
                         ->with('success', 'Gallery berhasil dihapus!');
    }

    // ✅ TOGGLE STATUS AKTIF/NON-AKTIF
    public function toggleStatus(Gallery $gallery)
    {
        $gallery->update([
            'is_active' => !$gallery->is_active
        ]);

        return response()->json([
            'success' => true,
            'is_active' => $gallery->is_active,
            'message' => 'Status gallery berhasil diubah!'
        ]);
    }

    // ✅ REORDER GALLERIES
    public function reorder(Request $request)
    {
        $orderData = $request->input('order');
        
        foreach ($orderData as $item) {
            Gallery::where('id', $item['id'])->update(['order' => $item['position']]);
        }

        return response()->json(['success' => true, 'message' => 'Urutan gallery berhasil diupdate!']);
    }
}