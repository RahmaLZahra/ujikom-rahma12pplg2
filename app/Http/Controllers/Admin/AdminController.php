<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage; // Penting untuk mengelola file
use Illuminate\Support\Facades\Auth;
use App\Models\Foto; // Pastikan Anda mengimpor Model Foto
use App\Models\Kategori; // Pastikan Anda mengimpor Model Kategori
use App\Models\Post; // Tambahkan Post untuk total post
use App\Models\Profile;

class AdminController extends Controller
{
    /**
     * Show the admin dashboard.
     *
     * @return \Illuminate\View\View
     */
    public function dashboard()
    {
        $totalPhotos = Foto::count();
        // Di database status foto disimpan sebagai 'aktif' / 'nonaktif'
        $activePhotos = Foto::where('status', 'aktif')->count();
        $totalCategories = Kategori::count();
        $totalPosts = Post::count();

        $recentPhotos = Foto::with('kategori')
            ->latest()
            ->take(5)
            ->get();

        // Tabel kategori tidak punya kolom created_at, jadi urutkan berdasarkan id
        $recentCategories = Kategori::orderBy('id', 'desc')
            ->take(5)
            ->get();

        // Gabungkan aktivitas foto & kategori ke dalam satu list
        $activities = collect();

        foreach ($recentPhotos as $foto) {
            $activities->push([
                'type' => 'foto',
                'title' => 'Foto baru ditambahkan',
                'description' => $foto->judul_foto,
                'status_label' => 'COMPLETED',
                'status_class' => 'status-completed',
                'icon' => 'fas fa-image',
                'created_at' => $foto->created_at,
            ]);
        }

        foreach ($recentCategories as $kategori) {
            $activities->push([
                'type' => 'kategori',
                'title' => 'Kategori baru dibuat',
                'description' => $kategori->judul,
                'status_label' => 'COMPLETED',
                'status_class' => 'status-completed',
                'icon' => 'fas fa-folder',
                'created_at' => $kategori->created_at,
            ]);
        }

        $recentActivities = $activities
            ->sortByDesc('created_at')
            ->take(8);

        return view('admin.dashboard', [
            'totalPhotos' => $totalPhotos,
            'activePhotos' => $activePhotos,
            'totalCategories' => $totalCategories,
            'totalPosts' => $totalPosts,
            'recentActivities' => $recentActivities,
        ]);
    }

    public function manajemenFoto()
    {
        // Ambil semua data foto berserta relasi kategorinya
        $fotos = Foto::with('kategori')->orderBy('created_at', 'desc')->get();
        // Ambil semua kategori untuk dropdown di modal
        $kategori = Kategori::orderBy('judul', 'asc')->get();

        return view('admin.manajemen_foto_new', compact('fotos', 'kategori'));
    }

    /**
     * Menyimpan data foto baru, termasuk upload file ke storage.
     */
    public function storeFoto(Request $request)
    {
        // --- 1. VALIDASI DATA ---
        $request->validate([
            'judul' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'kategori_id' => 'required|exists:kategori,id',
            // frontend mengirim 'active'/'inactive'
            'status' => 'required|in:active,inactive',
            // Validasi File: Harus ada, berupa gambar, max 2MB
            // Naikkan batas menjadi 5MB (5120 KB) dan dukung format umum
            'foto' => 'required|image|mimes:jpeg,jpg,png,webp,gif|max:5120',
        ], [
            // Pesan error kustom untuk user
            'status.in' => 'Status yang dipilih tidak valid. Pilih Aktif atau Nonaktif.',
            'foto.required' => 'File foto harus diunggah.',
            'foto.image' => 'File harus berupa gambar.',
            'foto.max' => 'Ukuran foto maksimal 5MB.',
        ]);


        // --- 2. UPLOAD FILE ---
        if ($request->hasFile('foto')) {
            $file = $request->file('foto');
            // Membuat nama file unik (timestamp_namafileasli.ext)
            $fileName = time() . '_' . $file->getClientOriginalName();
            // Menyimpan file di folder 'public/storage/fotos'
            // Pastikan Anda sudah menjalankan `php artisan storage:link`
            $filePath = $file->storeAs('fotos', $fileName, 'public');
        } else {
            // Ini seharusnya tidak tercapai karena sudah divalidasi 'required',
            // namun ini adalah fallback yang baik.
            return redirect()->back()->withErrors(['foto' => 'Gagal mengunggah file foto.'])->withInput();
        }

        // --- 3. SIMPAN KE DATABASE ---
        try {
            // Map status frontend -> kolom DB
            $statusMap = [ 'active' => 'aktif', 'inactive' => 'nonaktif' ];
            $attributes = [
                'judul_foto' => $request->judul,
                'deskripsi_foto' => $request->deskripsi,
                'kategori_id' => $request->kategori_id,
                'status' => $statusMap[$request->status] ?? 'aktif',
                'file_foto' => $filePath, // Menyimpan path file di storage
            ];

            $created = Foto::create($attributes);

            // Return JSON response for AJAX requests
            if ($request->expectsJson()) {
                $created->load('kategori');
                // Normalisasi status untuk frontend
                $statusRev = $created->status === 'aktif' ? 'active' : 'inactive';
                return response()->json([
                    'success' => true,
                    'message' => 'Foto berhasil ditambahkan!',
                    'data' => [
                        'id' => $created->id,
                        'judul' => $created->judul_foto,
                        'deskripsi' => $created->deskripsi_foto,
                        'status' => $statusRev,
                        'kategori_id' => $created->kategori_id,
                        'kategori_judul' => optional($created->kategori)->judul,
                        'file_path' => Storage::url($created->file_foto), // URL publik: /storage/...
                        'created_at' => optional($created->created_at)->format('d M Y'),
                    ]
                ]);
            }

            return redirect()->route('admin.manajemen-foto')->with('success', 'Foto berhasil ditambahkan!');

        } catch (\Exception $e) {
            // Hapus file jika gagal menyimpan ke database
            Storage::disk('public')->delete($filePath);
            \Log::error('storeFoto failed: '.$e->getMessage());
            
            // Return JSON error response for AJAX requests
            if ($request->expectsJson()) {
                $message = 'Gagal menyimpan data foto ke database.';
                if (config('app.debug')) {
                    $message .= ' ('.$e->getMessage().')';
                }
                return response()->json([
                    'success' => false,
                    'message' => $message
                ], 500);
            }
            
            return redirect()->back()->with('error', 'Gagal menyimpan data foto ke database.')->withInput();
        }
    }

    /**
     * Update data foto (judul, kategori, status) dan opsional ganti file foto.
     */
    public function updateFoto($id, Request $request)
    {
        $foto = Foto::findOrFail($id);

        $request->validate([
            'judul' => 'required|string|max:255',
            'kategori_id' => 'required|exists:kategori,id',
            'status' => 'required|in:active,inactive',
            'file_foto' => 'nullable|image|mimes:jpeg,jpg,png,webp,gif|max:5120',
        ], [
            'file_foto.max' => 'Ukuran foto maksimal 5MB.',
        ]);

        try {
            $statusMap = [ 'active' => 'aktif', 'inactive' => 'nonaktif' ];
            $update = [
                'judul_foto' => $request->judul,
                'kategori_id' => $request->kategori_id,
                'status' => $statusMap[$request->status] ?? $foto->status,
            ];

            // Ganti file jika ada unggahan baru
            if ($request->hasFile('file_foto')) {
                // hapus file lama jika ada
                if ($foto->file_foto) {
                    \Storage::disk('public')->delete($foto->file_foto);
                }
                $file = $request->file('file_foto');
                $fileName = time() . '_' . $file->getClientOriginalName();
                $filePath = $file->storeAs('fotos', $fileName, 'public');
                $update['file_foto'] = $filePath;
            }

            $foto->update($update);

            if ($request->expectsJson()) {
                $foto->load('kategori');
                $statusRev = $foto->status === 'aktif' ? 'active' : 'inactive';
                return response()->json([
                    'success' => true,
                    'message' => 'Foto berhasil diperbarui.',
                    'data' => [
                        'id' => $foto->id,
                        'judul' => $foto->judul_foto,
                        'status' => $statusRev,
                        'kategori_id' => $foto->kategori_id,
                        'kategori_judul' => optional($foto->kategori)->judul,
                        'file_path' => $foto->file_foto ? \Storage::url($foto->file_foto) : null,
                        'created_at' => optional($foto->created_at)->format('d M Y'),
                    ]
                ]);
            }

            return redirect()->back()->with('success', 'Foto berhasil diperbarui.');

        } catch (\Exception $e) {
            \Log::error('updateFoto failed: '.$e->getMessage());
            if ($request->expectsJson()) {
                $msg = 'Gagal memperbarui foto.';
                if (config('app.debug')) { $msg .= ' ('.$e->getMessage().')'; }
                return response()->json(['success' => false, 'message' => $msg], 500);
            }
            return redirect()->back()->with('error', 'Gagal memperbarui foto.');
        }
    }

    // ... (method lain: updateFoto, hapusFoto, updateStatus) ...

    /**
     * Hapus foto: hapus file fisik dan soft-delete record.
     */
    public function hapusFoto(Foto $foto, Request $request)
    {
        try {
            // Hapus file fisik jika ada
            if ($foto->file_foto) {
                Storage::disk('public')->delete($foto->file_foto);
            }

            // Hapus permanen dari database
            $foto->forceDelete();

            if ($request->expectsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Foto berhasil dihapus.'
                ]);
            }

            return redirect()->back()->with('success', 'Foto berhasil dihapus.');
        } catch (\Exception $e) {
            \Log::error('hapusFoto failed: '.$e->getMessage());
            if ($request->expectsJson()) {
                $msg = 'Gagal menghapus foto.';
                if (config('app.debug')) { $msg .= ' ('.$e->getMessage().')'; }
                return response()->json(['success' => false, 'message' => $msg], 500);
            }
            return redirect()->back()->with('error', 'Gagal menghapus foto.');
        }
    }

    /**
     * Tampilkan halaman pengaturan admin.
     */
    public function pengaturan()
    {
        $mapsProfile = Profile::firstOrCreate(
            ['judul' => 'maps'],
            ['isi' => '']
        );

        return view('admin.pengaturan', [
            'maps' => $mapsProfile,
        ]);
    }

    /**
     * Perbarui pengaturan, termasuk embed maps.
     */
    public function updatePengaturan(Request $request)
    {
        $validated = $request->validate([
            'maps_embed' => 'nullable|string',
        ]);

        $mapsProfile = Profile::firstOrCreate(
            ['judul' => 'maps'],
            ['isi' => '']
        );

        $mapsProfile->isi = $validated['maps_embed'] ?? '';
        $mapsProfile->save();

        return redirect()->route('admin.pengaturan')->with('success', 'Pengaturan lokasi/maps berhasil disimpan.');
    }
}
