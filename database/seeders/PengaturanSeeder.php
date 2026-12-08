<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Pengaturan;

class PengaturanSeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            ['key' => 'site_name', 'value' => 'Kamus Bahasa Kei', 'group' => 'general', 'label' => 'Nama Situs'],
            ['key' => 'site_tagline', 'value' => 'Bahasa Kei Warisan Budaya Kita', 'group' => 'general', 'label' => 'Tagline / Semboyan'],
            ['key' => 'site_description', 'value' => 'Platform kamus digital interaktif untuk mendokumentasikan, melestarikan, dan menyebarluaskan kekayaan bahasa serta kearifan budaya Kepulauan Kei bagi generasi penerus.', 'group' => 'general', 'label' => 'Deskripsi Situs'],
            ['key' => 'contact_email', 'value' => 'info@kamuskei.id', 'group' => 'general', 'label' => 'Email Kontak'],
            ['key' => 'contact_address', 'value' => 'Kepulauan Kei, Maluku Tenggara', 'group' => 'general', 'label' => 'Alamat'],
            ['key' => 'footer_text', 'value' => 'Lestarikan Bahasa Kei untuk Generasi Mendatang.', 'group' => 'general', 'label' => 'Teks Footer'],
            ['key' => 'items_per_page', 'value' => '12', 'group' => 'display', 'label' => 'Jumlah Kata Per Halaman'],
            ['key' => 'enable_comments', 'value' => '1', 'group' => 'features', 'label' => 'Aktifkan Komentar Publik'],
            ['key' => 'auto_approve_comments', 'value' => '0', 'group' => 'features', 'label' => 'Setujui Komentar Otomatis'],
            ['key' => 'enable_registration', 'value' => '1', 'group' => 'features', 'label' => 'Aktifkan Registrasi Pengguna'],
            ['key' => 'maintenance_mode', 'value' => '0', 'group' => 'features', 'label' => 'Mode Pemeliharaan'],
        ];

        foreach ($items as $item) {
            Pengaturan::firstOrCreate(
                ['key' => $item['key']],
                $item
            );
        }
    }
}
