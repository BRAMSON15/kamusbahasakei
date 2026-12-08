<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Komentar;
use App\Models\Kata;
use App\Models\User;

class KomentarSeeder extends Seeder
{
    public function run(): void
    {
        if (Komentar::count() > 0) {
            return;
        }

        $laut = Kata::where('slug', 'laut')->first();
        $sasi = Kata::where('slug', 'sasi')->first();
        $nene = Kata::where('slug', 'nene')->first();
        $user = User::where('role', 'user')->first();

        $samples = [
            [
                'kata_id' => $laut?->id,
                'user_id' => $user?->id,
                'nama' => $user?->name ?? 'Maria Renhoran',
                'email' => $user?->email ?? 'maria@example.com',
                'isi' => 'Pelafalan "medan" dan "tahit" sangat membantu anak-anak kami mengenal kosakata pesisir Kei.',
                'status' => 'approved',
                'balasan_admin' => 'Terima kasih atas masukannya! Mari terus lestarikan Bahasa Kei bersama.',
            ],
            [
                'kata_id' => $sasi?->id,
                'user_id' => null,
                'nama' => 'Yohanes Rahayaan',
                'email' => 'yohanes@example.com',
                'isi' => 'Apakah ada istilah khusus untuk tanda sasi (Hawear) dari daun kelapa muda di daerah Kei Besar?',
                'status' => 'pending',
                'balasan_admin' => null,
            ],
            [
                'kata_id' => $nene?->id,
                'user_id' => null,
                'nama' => 'Siti Rahma',
                'email' => 'siti.rahma@example.com',
                'isi' => 'Sangat informatif! Di kampung kami sebutan Nene juga digunakan dengan penuh hormat.',
                'status' => 'approved',
                'balasan_admin' => null,
            ],
            [
                'kata_id' => null,
                'user_id' => null,
                'nama' => 'Andreas Ohoitimur',
                'email' => 'andreas@example.com',
                'isi' => 'Usul ditambahkan audio rekaman penutur asli Bahasa Kei untuk kata-kata adat.',
                'status' => 'pending',
                'balasan_admin' => null,
            ],
        ];

        foreach ($samples as $sample) {
            Komentar::create($sample);
        }
    }
}
