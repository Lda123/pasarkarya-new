<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        // Karena gambar sudah disiapkan manual di public/images/categories/
        // Kita cukup simpan nama filenya saja (harus sama persis dengan nama file aslinya)
        
        Category::create([
            'nama_kategori' => 'Kerajinan', 
            'deskripsi' => 'Produk kerajinan tangan dan dekorasi',
            'gambar' => 'kerajinan.png' // Sesuaikan dengan nama file di folder
        ]);
        
        Category::create([
            'nama_kategori' => 'Alat Sederhana', 
            'deskripsi' => 'Alat bantu dan perkakas hasil rancangan mahasiswa',
            'gambar' => 'alat-sederhana.png'
        ]);
        
        Category::create([
            'nama_kategori' => 'Prototipe', 
            'deskripsi' => 'Prototipe produk atau perangkat',
            'gambar' => 'prototipe.png'
        ]);
        
        Category::create([
            'nama_kategori' => 'Media Pembelajaran', 
            'deskripsi' => 'Alat peraga dan media belajar',
            'gambar' => 'media-pembelajaran.png'
        ]);
        
        Category::create([
            'nama_kategori' => 'Produk Kreatif', 
            'deskripsi' => 'Produk kreatif lainnya',
            'gambar' => 'produk-kreatif.png'
        ]);
    }
}