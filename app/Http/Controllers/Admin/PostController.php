<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kategori;
use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class PostController extends Controller
{
    public function index()
    {
        $posts = Post::with(['kategori', 'petugas'])
            ->orderBy('created_at', 'desc')
            ->paginate(12);

        $kategori = Kategori::orderBy('judul', 'asc')->get();
        $statusOptions = Post::getStatusOptions();

        return view('admin.manajemen_post', compact('posts', 'kategori', 'statusOptions'));
    }

    public function store(Request $request)
    {
        $validated = $this->validatePayload($request);
        if ($request->hasFile('gambar')) {
            $validated['gambar'] = $request->file('gambar')->store('berita', 'public');
        }
        $validated['petugas_id'] = Auth::guard('petugas')->id();

        try {
            Post::create($validated);
        } catch (\Exception $e) {
            Log::error('Gagal menyimpan berita: '.$e->getMessage());
            return redirect()->back()->with('error', 'Gagal menyimpan berita. Silakan coba lagi.')->withInput();
        }

        return redirect()->route('admin.manajemen-post')->with('success', 'Berita berhasil ditambahkan.');
    }

    public function update(Request $request, Post $post)
    {
        $validated = $this->validatePayload($request);
        if ($request->hasFile('gambar')) {
            if ($post->gambar) {
                Storage::disk('public')->delete($post->gambar);
            }
            $validated['gambar'] = $request->file('gambar')->store('berita', 'public');
        }

        try {
            $post->update($validated);
        } catch (\Exception $e) {
            Log::error('Gagal memperbarui berita ID '.$post->id.': '.$e->getMessage());
            return redirect()->back()->with('error', 'Gagal memperbarui berita. Silakan coba lagi.')->withInput();
        }

        return redirect()->route('admin.manajemen-post')->with('success', 'Berita berhasil diperbarui.');
    }

    public function destroy(Post $post)
    {
        try {
            $post->delete();
        } catch (\Exception $e) {
            Log::error('Gagal menghapus berita ID '.$post->id.': '.$e->getMessage());
            return redirect()->back()->with('error', 'Gagal menghapus berita.');
        }

        return redirect()->route('admin.manajemen-post')->with('success', 'Berita berhasil dihapus.');
    }

    protected function validatePayload(Request $request): array
    {
        $statusKeys = array_keys(Post::getStatusOptions());

        return $request->validate([
            'judul' => 'required|string|max:255',
            'kategori_id' => 'required|exists:kategori,id',
            'isi' => 'required|string',
            'status' => ['required', Rule::in($statusKeys)],
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);
    }
}
