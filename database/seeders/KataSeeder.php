<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Kata;
use App\Models\Kategori;

class KataSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $alam = Kategori::where('slug', 'alam-dan-lingkungan')->first();
        $sehari = Kategori::where('slug', 'kehidupan-sehari-hari')->first();
        $kuliner = Kategori::where('slug', 'makanan-dan-minuman')->first();
        $keluarga = Kategori::where('slug', 'keluarga')->first();
        $pekerjaan = Kategori::where('slug', 'pekerjaan')->first();
        $budaya = Kategori::where('slug', 'budaya-dan-adat')->first();

        $katas = [
            [
                'kata' => 'Laut',
                'slug' => 'laut',
                'pelafalan' => 'me-dan / ta-hit',
                'arti' => 'Laut atau perairan samudera di sekitar Kepulauan Kei yang kaya akan terumbu karang dan ikan.',
                'contoh' => 'I kut medan fo naha ohoiw (Dia pergi ke laut untuk mencari ikan).',
                'sinonim' => 'Medan, Tahit',
                'antonim' => 'Darat (Vaha)',
                'etimologi' => 'Bahasa Kei: Medan / Tahit',
                'kategori_id' => $alam->id,
                'views' => 1245,
                'is_active' => true
            ],
            [
                'kata' => 'Rumah',
                'slug' => 'rumah',
                'pelafalan' => 'ra-han',
                'arti' => 'Tempat tinggal keluarga atau rumah hunian dalam masyarakat Kei.',
                'contoh' => 'Am tuik na rahan (Kami tinggal di dalam rumah).',
                'sinonim' => 'Rahan',
                'antonim' => null,
                'etimologi' => 'Bahasa Kei: Rahan',
                'kategori_id' => $sehari->id,
                'views' => 982,
                'is_active' => true
            ],
            [
                'kata' => 'Kelapa',
                'slug' => 'kelapa',
                'pelafalan' => 'ni-yer',
                'arti' => 'Buah kelapa dan pohon kelapa yang tumbuh subur di pesisir pantai Kepulauan Kei.',
                'contoh' => 'Niyer weran bok (Air kelapa sangat manis).',
                'sinonim' => 'Niyer',
                'antonim' => null,
                'etimologi' => 'Bahasa Kei: Niyer',
                'kategori_id' => $kuliner->id,
                'views' => 876,
                'is_active' => true
            ],
            [
                'kata' => 'Saudara',
                'slug' => 'saudara',
                'pelafalan' => 'wa-vur',
                'arti' => 'Saudara kandung, kerabat, atau sesama warga dalam falsafah persaudaraan Ain ni Ain.',
                'contoh' => 'Ita wavur ain ni ain (Kita bersaudara satu sama lain).',
                'sinonim' => 'Wavur',
                'antonim' => null,
                'etimologi' => 'Bahasa Kei: Wavur',
                'kategori_id' => $keluarga->id,
                'views' => 742,
                'is_active' => true
            ],
            [
                'kata' => 'Tari Cakalale',
                'slug' => 'tari-cakalale',
                'pelafalan' => 'ta-ri ca-ka-la-le',
                'arti' => 'Tarian perang tradisional Maluku yang mengekspresikan keberanian, persatuan, dan kehormatan adat.',
                'contoh' => 'Masyarakat menampilkan Tari Cakalale untuk menyambut tamu kehormatan.',
                'sinonim' => 'Tari Perang Maluku',
                'antonim' => null,
                'etimologi' => 'Kesenian tradisional Maluku & Kepulauan Kei',
                'kategori_id' => $budaya->id,
                'views' => 698,
                'is_active' => true
            ],
            [
                'kata' => 'Nene',
                'slug' => 'nene',
                'pelafalan' => 'ne-ne',
                'arti' => 'Nenek, ibu dari orang tua, sosok sesepuh perempuan yang sangat dihormati dalam keluarga.',
                'contoh' => 'Nene naha yan fo nyan (Nenek memasak makanan yang lezat).',
                'sinonim' => 'Nenek, Opu',
                'antonim' => null,
                'etimologi' => 'Sebutan kekerabatan Kei',
                'kategori_id' => $keluarga->id,
                'views' => 620,
                'is_active' => true
            ],
            [
                'kata' => 'Sasi',
                'slug' => 'sasi',
                'pelafalan' => 'sa-si',
                'arti' => 'Aturan hukum adat dan kearifan lokal untuk melarang pengambilan hasil alam dalam periode tertentu demi menjaga kelestarian.',
                'contoh' => 'Desa memberlakukan Sasi laut agar populasi teripang dan lola terjaga.',
                'sinonim' => 'Hawear (tanda sasi)',
                'antonim' => null,
                'etimologi' => 'Hukum adat Maluku / Kei (Larvul Ngabal)',
                'kategori_id' => $budaya->id,
                'views' => 1100,
                'is_active' => true
            ],
            [
                'kata' => 'Ohoiw',
                'slug' => 'ohoiw',
                'pelafalan' => 'o-ho-iw',
                'arti' => 'Ikan laut, santapan utama masyarakat kepulauan Kei.',
                'contoh' => 'Nelayan membawa ohoiw segar dari laut Ngurbloat.',
                'sinonim' => 'Ikan',
                'antonim' => null,
                'etimologi' => 'Bahasa Kei: Ohoiw / Ian',
                'kategori_id' => $kuliner->id,
                'views' => 840,
                'is_active' => true
            ],
            [
                'kata' => 'Tere',
                'slug' => 'tere',
                'pelafalan' => 'te-re',
                'arti' => 'Hutan belantara dan rimbun di Kepulauan Kei.',
                'contoh' => 'Kayu besi banyak ditemukan di dalam tere.',
                'sinonim' => 'Hutan, Rimba',
                'antonim' => 'Pantai',
                'etimologi' => 'Bahasa Kei: Tere',
                'kategori_id' => $alam->id,
                'views' => 520,
                'is_active' => true
            ],
            [
                'kata' => 'Fatan',
                'slug' => 'fatan',
                'pelafalan' => 'fa-tan',
                'arti' => 'Petani, penggarap kebun ubi enbal dan kelapa.',
                'contoh' => 'Fatan mulai menanam saat musim hujan tiba.',
                'sinonim' => 'Petani',
                'antonim' => 'Nelayan',
                'etimologi' => 'Bahasa Kei: Fatan',
                'kategori_id' => $pekerjaan->id,
                'views' => 490,
                'is_active' => true
            ],
            [
                'kata' => 'Cinta',
                'slug' => 'cinta',
                'pelafalan' => 'fang-na-nan',
                'arti' => 'Kasih sayang yang mendalam, dasar persaudaraan Ain ni Ain (kita semua bersaudara satu tubuh).',
                'contoh' => 'Fangnanan membimbing setiap tindakan dalam masyarakat adat Kei.',
                'sinonim' => 'Fangnanan',
                'antonim' => null,
                'etimologi' => 'Bahasa Kei: Fangnanan',
                'kategori_id' => $sehari->id,
                'views' => 950,
                'is_active' => true
            ],
            [
                'kata' => 'Pohon',
                'slug' => 'pohon',
                'pelafalan' => 'a-i',
                'arti' => 'Pohon kayu atau tumbuhan besar yang rindang.',
                'contoh' => 'Duduk beristirahat di bawah ai yang rindang.',
                'sinonim' => 'Ai',
                'antonim' => null,
                'etimologi' => 'Bahasa Kei: Ai',
                'kategori_id' => $alam->id,
                'views' => 410,
                'is_active' => true
            ]
        ];

        foreach ($katas as $kata) {
            Kata::updateOrCreate(['slug' => $kata['slug']], $kata);
        }
    }
}