<?php

// Script untuk copy sample image ke storage
$sourceUrl = 'https://images.unsplash.com/photo-1523050854058-8df90110c9f1?w=800&h=600&fit=crop';
$targetPath = __DIR__ . '/storage/app/public/fotos/sample_harvard.jpg';

// Pastikan folder ada
$folderPath = dirname($targetPath);
if (!file_exists($folderPath)) {
    mkdir($folderPath, 0755, true);
}

// Download dan simpan gambar
$imageContent = file_get_contents($sourceUrl);
if ($imageContent !== false) {
    file_put_contents($targetPath, $imageContent);
    echo "✅ Sample image berhasil disimpan ke: $targetPath\n";
    echo "📁 File size: " . filesize($targetPath) . " bytes\n";
} else {
    echo "❌ Gagal download gambar\n";
}
