# 📸 Panduan Upload Foto - Galeri Sekolah

## ❓ Masalah yang Terjadi

### Kenapa Gambar Tidak Muncul?
1. **File tidak tersimpan di folder yang benar**
   - File seharusnya tersimpan di: `storage/app/public/fotos/`
   - Browser mengakses file dari: `public/storage/fotos/`
   - Kedua folder ini harus terhubung dengan **symbolic link**

2. **Symbolic link belum dibuat**
   - Tanpa symbolic link, file tidak bisa diakses dari browser
   - Laravel butuh perintah khusus untuk membuat link ini

## ✅ Solusi yang Sudah Diterapkan

### 1. **Controller Diperbaiki** (`AdminController.php`)
Sekarang controller akan:
- ✅ **Otomatis membuat folder** `storage/app/public/fotos/` jika belum ada
- ✅ **Menyimpan file** dengan nama unik (timestamp + nama file)
- ✅ **Verifikasi** file benar-benar tersimpan
- ✅ **Menampilkan pesan error** jika ada masalah

### 2. **Alur Upload Foto**
```
1. User upload foto dari form
   ↓
2. Laravel validasi file (max 2MB, format: jpeg, png, jpg, gif)
   ↓
3. Buat nama file unik: timestamp_namafile.extension
   Contoh: 1729389728_gedung_sekolah.jpg
   ↓
4. Simpan ke: storage/app/public/fotos/1729389728_gedung_sekolah.jpg
   ↓
5. Simpan info ke database (hanya nama file, bukan full path)
   ↓
6. Browser akses via: public/storage/fotos/1729389728_gedung_sekolah.jpg
   (ini adalah symbolic link ke storage/app/public/fotos/)
```

## 🔧 Cara Mengecek Symbolic Link

### Windows (PowerShell):
```powershell
# Cek apakah symbolic link sudah ada
Get-Item public\storage | Select-Object -Property LinkType, Target

# Jika belum ada, buat dengan:
php artisan storage:link
```

### Hasil yang Benar:
```
LinkType Target
-------- ------
Junction {C:\xampp\htdocs\galeri_sekolah\storage\app\public}
```

## 📁 Struktur Folder

```
galeri_sekolah/
├── public/
│   └── storage/  ← Symbolic link (akses dari browser)
│       └── fotos/
│           └── 1729389728_gedung.jpg
│
└── storage/
    └── app/
        └── public/  ← Folder asli (file disimpan di sini)
            └── fotos/
                └── 1729389728_gedung.jpg
```

## 🚀 Cara Upload Foto (Setelah Perbaikan)

1. **Login ke Admin Panel**
   - Buka: `http://127.0.0.1:8000/admin/manajemen-foto`

2. **Klik "Tambah Foto"**

3. **Isi Form:**
   - Judul Foto: Nama foto (wajib)
   - Kategori: Pilih kategori (wajib)
   - Deskripsi: Keterangan foto (opsional)
   - File Foto: Upload gambar (wajib, max 2MB)
   - Status: Aktif/Tidak Aktif/Pending

4. **Klik "Simpan Foto"**

5. **Cek Hasil:**
   - Jika berhasil: Muncul pesan hijau "✅ Foto berhasil ditambahkan!"
   - Jika gagal: Muncul pesan merah "❌ Gagal menyimpan foto: [error]"

## 🔍 Troubleshooting

### Gambar Masih Tidak Muncul?

**1. Cek Symbolic Link:**
```powershell
php artisan storage:link
```

**2. Cek File Benar-benar Ada:**
```powershell
# Lihat isi folder
dir storage\app\public\fotos
```

**3. Cek Permission Folder:**
```powershell
# Pastikan folder bisa ditulis
icacls storage\app\public\fotos
```

**4. Hapus Cache Browser:**
- Tekan `Ctrl + Shift + R` untuk hard refresh
- Atau buka Incognito/Private mode

**5. Cek File di Database vs Folder:**
- Buka database `galeri_sekolah`
- Tabel `fotos`, kolom `file_foto`
- Pastikan nama file sama dengan file di folder

### Error "File Not Found"?

Kemungkinan:
1. **Symbolic link rusak** → Jalankan `php artisan storage:link`
2. **File tidak tersimpan** → Cek permission folder
3. **Nama file salah di database** → Cek database vs folder

### Error "Permission Denied"?

**Windows:**
```powershell
# Berikan full control ke folder storage
icacls storage /grant Everyone:F /t
```

## 📝 Catatan Penting

1. **Jangan hapus folder `storage/app/public/fotos/`** - File foto tersimpan di sini
2. **Jangan hapus symbolic link `public/storage/`** - Browser butuh ini untuk akses file
3. **Backup file foto** sebelum hapus data dari database
4. **Ukuran maksimal file: 2MB** - Bisa diubah di `AdminController.php` line 85

## 🎯 File yang Diubah

1. **`app/Http/Controllers/Admin/AdminController.php`**
   - Method `storeFoto()` - Tambah error handling & verifikasi
   - Method `destroyFoto()` - Hapus file dari storage

2. **`resources/views/admin/manajemen_foto.blade.php`**
   - Tambah alert error (merah)
   - Tambah CSS untuk alert-danger

## 💡 Tips

1. **Gunakan nama file yang deskriptif** - Mudah dicari nanti
2. **Kompres gambar sebelum upload** - Agar loading lebih cepat
3. **Gunakan format JPEG untuk foto** - Ukuran lebih kecil
4. **Gunakan format PNG untuk logo/grafis** - Kualitas lebih baik

## 🆘 Butuh Bantuan?

Jika masih ada masalah:
1. Cek pesan error di alert merah
2. Cek log Laravel di `storage/logs/laravel.log`
3. Cek console browser (F12) untuk error JavaScript
4. Pastikan XAMPP Apache sudah running

---

**Dibuat:** 20 Oktober 2025  
**Versi:** 1.0  
**Status:** ✅ Sudah diperbaiki dan siap digunakan
