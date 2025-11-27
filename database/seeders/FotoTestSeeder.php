<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Foto;

class FotoTestSeeder extends Seeder
{
    public function run()
    {
        // Pastikan folder fotos ada
        $folderPath = storage_path('app/public/fotos');
        if (!file_exists($folderPath)) {
            mkdir($folderPath, 0755, true);
        }

        // Buat file dummy untuk testing (file kosong dengan nama .jpg)
        $dummyImages = [
            'test_gedung_kampus.jpg',
            'test_perpustakaan.jpg',
            'test_laboratorium.jpg',
        ];

        foreach ($dummyImages as $fileName) {
            $filePath = $folderPath . '/' . $fileName;
            
            // Buat file dummy (file text dengan ekstensi jpg)
            file_put_contents($filePath, "Dummy image file for testing - $fileName");
            
            echo "✅ Created: $fileName (" . filesize($filePath) . " bytes)\n";
        }

        echo "\n📸 Total files created: " . count($dummyImages) . "\n";
        echo "📁 Location: $folderPath\n";
        
        // List semua file di folder
        echo "\n📋 Files in folder:\n";
        $files = scandir($folderPath);
        foreach ($files as $file) {
            if ($file != '.' && $file != '..') {
                echo "   - $file\n";
            }
        }
    }
}
