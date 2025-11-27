# 🖼️ Cara Ganti Background Hero Homepage

## ✅ Yang Sudah Dilakukan

Saya sudah mengupdate kode di `resources/views/guest/homepage.blade.php` untuk menggunakan gambar lokal.

## 📝 Langkah-langkah:

### Opsi 1: Pakai Gambar Lokal (RECOMMENDED)

1. **Download gambar mahasiswa Harvard** yang Anda inginkan
2. **Rename file** menjadi `harvard-students.jpg`
3. **Copy file** ke folder: `C:\xampp\htdocs\galeri_sekolah\public\images\`
4. **Refresh browser** (Ctrl + F5)
5. **SELESAI!** Background akan berubah

### Opsi 2: Pakai URL Gambar dari Internet

Jika Anda punya URL gambar (misalnya dari Unsplash atau website lain):

1. Buka file: `resources/views/guest/homepage.blade.php`
2. Cari line 130:
   ```css
   url('{{ asset("images/harvard-students.jpg") }}') center/cover;
   ```
3. Ganti dengan URL gambar:
   ```css
   url('https://url-gambar-anda.com/gambar.jpg') center/cover;
   ```
4. Save dan refresh browser

## 📁 Struktur Folder

```
galeri_sekolah/
└── public/
    └── images/
        └── harvard-students.jpg  ← Taruh gambar di sini
```

## 🎨 Tips Memilih Gambar Background

1. **Resolusi:** Minimal 1920x1080px (Full HD)
2. **Format:** JPG atau PNG
3. **Ukuran file:** Maksimal 500KB (agar loading cepat)
4. **Komposisi:** Gambar dengan ruang kosong di tengah (untuk text overlay)
5. **Brightness:** Tidak terlalu terang/gelap (sudah ada overlay gelap 30%)

## 🔧 Jika Gambar Tidak Muncul

### 1. Cek File Ada
```powershell
Test-Path "public\images\harvard-students.jpg"
```
Harus return: `True`

### 2. Cek Permission
```powershell
icacls "public\images\harvard-students.jpg"
```

### 3. Clear Cache Browser
- Chrome: Ctrl + Shift + Delete
- Atau buka Incognito mode

### 4. Cek Console Browser
- Tekan F12
- Tab "Console"
- Lihat ada error 404 atau tidak

## 🎯 Contoh URL Gambar Harvard Students

Jika Anda tidak punya gambar, bisa pakai URL ini (temporary):

```
https://images.unsplash.com/photo-1523050854058-8df90110c9f1?w=1920
```

Cara pakai:
1. Buka `resources/views/guest/homepage.blade.php`
2. Line 130, ganti dengan:
   ```css
   url('https://images.unsplash.com/photo-1523050854058-8df90110c9f1?w=1920') center/cover;
   ```

## 📸 Rekomendasi Gambar

Untuk galeri sekolah, gambar yang bagus biasanya:
- ✅ Mahasiswa/siswa yang ceria
- ✅ Aktivitas kampus/sekolah
- ✅ Gedung sekolah dengan siswa
- ✅ Kegiatan ekstrakurikuler
- ✅ Upacara/event sekolah

## 🚀 Setelah Ganti Background

Jangan lupa:
1. Test di berbagai ukuran layar (mobile, tablet, desktop)
2. Pastikan text masih terbaca dengan jelas
3. Cek loading speed (gambar tidak terlalu besar)

---

**Dibuat:** 20 Oktober 2025  
**File yang diubah:** `resources/views/guest/homepage.blade.php` line 130
