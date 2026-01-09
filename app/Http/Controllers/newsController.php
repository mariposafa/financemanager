<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\News;
use Illuminate\Support\Facades\Storage;

class NewsController extends Controller
{
    // 👀 Untuk user: hanya melihat berita (read-only)
    public function indexUser()
    {
        $news = News::latest()->paginate(6);
        return view('user.news', compact('news'));
    }

    // 👑 Untuk admin: halaman utama kelola berita (tambah + lihat + hapus)
    public function indexAdmin()
    {
        $news = News::latest()->get();
        return view('admin.news', compact('news'));
    }

    // 🧱 (opsional) kalau nanti mau form tambah di halaman sendiri
    public function create()
    {
        return view('admin.news.create');
    }

    // ➕ Simpan berita baru
    public function store(Request $request)
    {
        $request->validate([
            'title'   => 'required|string|max:255',
            'content' => 'required|string',
            'image'   => 'nullable|image|mimes:jpg,jpeg,png,gif|max:2048',
        ]);

        $path = null;
        if ($request->hasFile('image')) {
            // Simpan ke storage/public/news_images
            $path = $request->file('image')->store('news_images', 'public');
        }

        News::create([
            'title'   => $request->title,
            'content' => $request->content,
            'image'   => $path,
        ]);

        return redirect()->route('admin.news.index')->with('success', '✅ News added successfully!');
    }

    // 🗑️ Hapus berita
    public function destroy($id)
    {
        $news = News::findOrFail($id);

        // Hapus file gambar dari storage/public
        if ($news->image && Storage::exists('public/'.$news->image)) {
            Storage::delete('public/'.$news->image);
        }

        $news->delete();

        return back()->with('success', '🗑️ News deleted successfully.');
    }

    // 🔍 Tampilkan detail berita untuk user
    public function show($id)
    {
        $news = News::findOrFail($id);
        return view('user.news-show', compact('news'));
    }

    // ✏️ Update berita (edit judul, isi, dan gambar)
    public function update(Request $request, $id)
    {
        $news = News::findOrFail($id);

        $validated = $request->validate([
            'title'   => 'required|string|max:255',
            'content' => 'required|string',
            'image'   => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        // Jika ada gambar baru diupload
        if ($request->hasFile('image')) {
            if ($news->image && Storage::exists('public/'.$news->image)) {
                Storage::delete('public/'.$news->image);
            }
            $validated['image'] = $request->file('image')->store('news_images', 'public');
        }

        $news->update($validated);

        return redirect()->route('admin.news.index')->with('success', '✅ News updated successfully!');
    }
}
