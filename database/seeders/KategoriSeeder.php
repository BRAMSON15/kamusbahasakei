<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Kategori;

class KategoriSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $kategoris = [
            [
                'nama' => 'Alam dan Lingkungan',
                'slug' => 'alam-dan-lingkungan',
                'deskripsi' => 'Kosakata tentang alam, laut, pantai, flora dan fauna di Kepulauan Kei',
                'icon' => 'fas fa-tree',
                'warna' => '#0284c7',
                'urutan' => 1,
                'is_active' => true
            ],
            [
                'nama' => 'Kehidupan Sehari-hari',
                'slug' => 'kehidupan-sehari-hari',
                'deskripsi' => 'Kata-kata umum percakapan dan aktivitas harian masyarakat Kei',
                'icon' => 'fas fa-comments',
                'warna' => '#10b981',
                'urutan' => 2,
                'is_active' => true
            ],
            [
                'nama' => 'Makanan dan Minuman',
                'slug' => 'makanan-dan-minuman',
                'deskripsi' => 'Istilah kuliner, makanan khas, dan hasil laut Kepulauan Kei',
                'icon' => 'fas fa-utensils',
                'warna' => '#f59e0b',
                'urutan' => 3,
                'is_active' => true
            ],
            [
                'nama' => 'Keluarga',
                'slug' => 'keluarga',
                'deskripsi' => 'Sebutan silsilah kekerabatan dan persaudaraan Kei',
                'icon' => 'fas fa-users',
                'warna' => '#8b5cf6',
                'urutan' => 4,
                'is_active' => true
            ],
            [
                'nama' => 'Pekerjaan',
                'slug' => 'pekerjaan',
                'deskripsi' => 'Profesi, mata pencaharian nelayan, petani, dan perajin Kei',
                'icon' => 'fas fa-briefcase',
                'warna' => '#3b82f6',
                'urutan' => 5,
                'is_active' => true
            ],
            [
                'nama' => 'Budaya dan Adat',
                'slug' => 'budaya-dan-adat',
                'deskripsi' => 'Istilah hukum adat Larvul Ngabal, tradisi Sasi, upacara dan kesenian Kei',
                'icon' => 'fas fa-landmark',
                'warna' => '#06b6d4',
                'urutan' => 6,
                'is_active' => true
            ],
            [
                'nama' => 'Lainnya',
                'slug' => 'lainnya',
                'deskripsi' => 'Kosakata pelengkap dan istilah umum lainnya',
                'icon' => 'fas fa-layer-group',
                'warna' => '#64748b',
                'urutan' => 7,
                'is_active' => true
            ]
        ];

        foreach ($kategoris as $kategori) {
            Kategori::updateOrCreate(['slug' => $kategori['slug']], $kategori);
        }
    }
}