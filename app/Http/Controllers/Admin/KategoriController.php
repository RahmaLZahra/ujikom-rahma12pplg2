<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Kategori;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Log; // Tambahkan untuk logging

class KategoriController extends Controller
{
    /**
     * Menampilkan daftar kategori dan menghitung jumlah foto terkait.
     * URL: /admin/manajemen-kategori (GET)
     */
    public function index()
    {
        try {
            // Mengambil data kategori, menghitung jumlah foto, dan melakukan paginasi.
            // Model Kategori tidak memakai timestamps, jadi jangan gunakan latest() (butuh created_at)
            $kategoris = Kategori::withCount('fotos')->orderBy('id', 'desc')->paginate(10);

            // Memastikan view yang dipanggil sudah benar
            return view('admin.manajemen-kategori', compact('kategoris'));

        } catch (\Exception $e) {
            Log::error('Error loading kategori index: ' . $e->getMessage());
            // Redirect ke dashboard jika terjadi error fatal
            return redirect()->route('admin.dashboard')->with('error', 'Gagal memuat halaman kategori.');
        }
    }

    /**
     * Menyimpan kategori baru.
     * URL: /admin/kategori/simpan (POST)
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            // Tabel sebenarnya adalah 'kategori' dan kolom nama adalah 'judul'
            'nama_kategori' => 'required|string|max:255|unique:kategori,judul',
        ]);

        try {
            $kategori = Kategori::create([
                'judul' => $validated['nama_kategori'],
            ]);
        } catch (\Exception $e) {
            Log::error('Gagal menyimpan kategori: ' . $e->getMessage());
            if ($request->ajax()) {
                return response()->json(['message' => 'Gagal menyimpan kategori. Silakan coba lagi.'], 422);
            }
            return redirect()->back()->with('error', 'Gagal menyimpan kategori. Silakan coba lagi.');
        }
        if ($request->ajax()) {
            return response()->json([
                'message' => 'Kategori berhasil ditambahkan.',
                'data' => $kategori,
            ]);
        }
        return redirect()->route('admin.manajemen-kategori')->with('success', 'Kategori berhasil ditambahkan.');
    }

    /**
     * Mengambil data kategori untuk form edit (melalui AJAX/Fetch).
     * URL: /admin/kategori/edit/{id} (GET) - Jika Anda ingin menambahkan rute ini
     * *Catatan: Meskipun rute PUT/update tidak memanggil ini, ini berguna untuk mengisi modal edit.*
     */
    public function show($id)
    {
        $kategori = Kategori::findOrFail($id);
        return response()->json($kategori);
    }

    /**
     * Mengupdate kategori.
     * URL: /admin/kategori/update/{id} (PUT)
     */
    public function update(Request $request, $id)
    {
        $kategori = Kategori::findOrFail($id);

        $validated = $request->validate([
            // Unik pada tabel 'kategori' kolom 'judul', abaikan ID saat ini
            'nama_kategori' => [
                'required', 'string', 'max:255',
                Rule::unique('kategori', 'judul')->ignore($kategori->id)
            ],
        ]);

        try {
            $kategori->update([
                'judul' => $validated['nama_kategori'],
            ]);
        } catch (\Exception $e) {
            Log::error('Gagal mengupdate kategori ID ' . $id . ': ' . $e->getMessage());
            if ($request->ajax()) {
                return response()->json(['message' => 'Gagal memperbarui kategori. Silakan coba lagi.'], 422);
            }
            return redirect()->back()->with('error', 'Gagal memperbarui kategori. Silakan coba lagi.');
        }
        if ($request->ajax()) {
            return response()->json(['message' => 'Kategori berhasil diperbarui.']);
        }
        return redirect()->route('admin.manajemen-kategori')->with('success', 'Kategori berhasil diperbarui.');
    }

    /**
     * Menghapus kategori.
     * URL: /admin/kategori/hapus/{id} (DELETE)
     */
    public function destroy($id)
    {
        $kategori = Kategori::findOrFail($id);

        // Cek apakah kategori memiliki foto terkait sebelum dihapus (Guard Clause)
        if ($kategori->fotos()->count() > 0) {
            return redirect()->back()
                ->with('error', 'Tidak dapat menghapus kategori karena memiliki ' . $kategori->fotos()->count() . ' foto terkait. Hapus foto tersebut terlebih dahulu.');
        }

        try {
            $kategori->delete();
        } catch (\Exception $e) {
            Log::error('Gagal menghapus kategori ID ' . $id . ': ' . $e->getMessage());
            return redirect()->back()
                ->with('error', 'Terjadi kesalahan saat menghapus kategori.');
        }

        return redirect()->route('admin.manajemen-kategori')
            ->with('success', 'Kategori berhasil dihapus.');
    }
}
