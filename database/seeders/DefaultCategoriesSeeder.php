<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class DefaultCategoriesSeeder extends Seeder
{
    /**
     * Seed the 20 standard hybrid library categories idempotently.
     */
    public function run(): void
    {
        $categories = [
            ['name' => 'Novel', 'description' => 'Karya sastra fiksi naratif panjang, prosa kontemporer, dan novel berseri.'],
            ['name' => 'Sastra & Puisi', 'description' => 'Koleksi antologi puisi, prosa klasik, drama, dan kritik sastra.'],
            ['name' => 'Pendidikan', 'description' => 'Buku teks pedagogi, kurikulum, manajemen pendidikan, dan metode pengajaran.'],
            ['name' => 'Teknologi & Informatika', 'description' => 'Literatur rekayasa perangkat lunak, sistem informasi, kecerdasan buatan, dan jaringan komputer.'],
            ['name' => 'Sains & Matematika', 'description' => 'Kajian ilmu alam terapan, fisika kuantum, biologi molekuler, kimia, dan analisis matematika.'],
            ['name' => 'Ekonomi & Bisnis', 'description' => 'Studi makro-mikro ekonomi, keuangan korporat, perdagangan internasional, dan pasar modal.'],
            ['name' => 'Manajemen & Akuntansi', 'description' => 'Tata kelola organisasi, akuntansi manajerial, audit keuangan, dan kepemimpinan strategis.'],
            ['name' => 'Sejarah', 'description' => 'Dokumentasi sejarah Nusantara, peradaban kuno dunia, dan dinamika geopolitik global.'],
            ['name' => 'Sosial & Budaya', 'description' => 'Kajian antropologi, sosiologi masyarakat urban, studi gender, dan warisan budaya.'],
            ['name' => 'Psikologi', 'description' => 'Studi perilaku manusia, psikologi kognitif, klinis, dan konseling perkembangan.'],
            ['name' => 'Pengembangan Diri', 'description' => 'Panduan produktivitas pribadi, manajemen emosi, komunikasi efektif, dan pembentukan kebiasaan unggul.'],
            ['name' => 'Kesehatan & Kedokteran', 'description' => 'Referensi medis klinis, kesehatan masyarakat, farmakologi, dan kebugaran holistik.'],
            ['name' => 'Hukum & Politik', 'description' => 'Kajian hukum ketatanegaraan, hukum pidana, teori demokrasi, dan kebijakan publik.'],
            ['name' => 'Agama & Filsafat', 'description' => 'Studi teologi, epistemologi, etika moral, dan filsafat ilmu.'],
            ['name' => 'Seni & Desain', 'description' => 'Prinsip desain visual, estetika arsitektur, seni rupa, dan fotografi.'],
            ['name' => 'Bahasa & Linguistik', 'description' => 'Tata bahasa komparatif, leksikografi, semantik, dan panduan kemahiran bahasa asing.'],
            ['name' => 'Teknik & Rekayasa', 'description' => 'Literatur teknik sipil, mesin, elektro, dan inovasi manufaktur industri.'],
            ['name' => 'Biografi & Autobiografi', 'description' => 'Memoar tokoh sejarah, pemimpin bangsa, saintis, dan perintis peradaban.'],
            ['name' => 'Referensi & Penelitian', 'description' => 'Ensiklopedi akademik, metodologi riset ilmiah, kamus istilah, dan panduan sitasi.'],
            ['name' => 'Anak & Remaja', 'description' => 'Buku fiksi edukatif, literasi bergambar, dan bacaan sains interaktif untuk usia muda.'],
        ];

        foreach ($categories as $cat) {
            Category::firstOrCreate(
                ['name' => $cat['name']],
                ['description' => $cat['description']]
            );
        }
    }
}
