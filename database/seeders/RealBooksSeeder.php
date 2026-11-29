<?php

namespace Database\Seeders;

use App\Models\Book;
use App\Models\Category;
use App\Models\Publisher;
use App\Models\Shelf;
use Illuminate\Database\Seeder;

class RealBooksSeeder extends Seeder
{
    /**
     * Seed 5 authentic physical books and 5 authentic digital books (ebooks).
     */
    public function run(): void
    {
        // Category references
        $catSastra = Category::firstOrCreate(['name' => 'Sastra & Puisi']);
        $catNovel = Category::firstOrCreate(['name' => 'Novel']);
        $catPengembanganDiri = Category::firstOrCreate(['name' => 'Pengembangan Diri']);
        $catBisnis = Category::firstOrCreate(['name' => 'Ekonomi & Bisnis']);
        $catSejarah = Category::firstOrCreate(['name' => 'Sejarah']);
        $catTeknologi = Category::firstOrCreate(['name' => 'Teknologi & Informatika']);

        // Publisher references
        $pubLentera = Publisher::firstOrCreate(['name' => 'Lentera Dipantara']);
        $pubBentang = Publisher::firstOrCreate(['name' => 'Bentang Pustaka']);
        $pubKompas = Publisher::firstOrCreate(['name' => 'Penerbit Buku Kompas']);
        $pubKpg = Publisher::firstOrCreate(['name' => 'Kepustakaan Populer Gramedia']);
        $pubGpu = Publisher::firstOrCreate(['name' => 'Gramedia Pustaka Utama']);
        $pubGrasindo = Publisher::firstOrCreate(['name' => 'Grasindo']);
        $pubBaca = Publisher::firstOrCreate(['name' => 'Penerbit Baca']);
        $pubPrentice = Publisher::firstOrCreate(['name' => 'Prentice Hall']);

        // Shelf references
        $shelfSastra = Shelf::firstOrCreate(['code' => 'RAK-SAS-01'], ['name' => 'Rak Sastra & Fiksi']);
        $shelfSains = Shelf::firstOrCreate(['code' => 'RAK-TEK-01'], ['name' => 'Rak Sains & Teknologi']);
        $shelfSosial = Shelf::firstOrCreate(['code' => 'RAK-SOS-01'], ['name' => 'Rak Sosial & Pengembangan Diri']);

        // 5 Real Physical Books
        $physicalBooks = [
            [
                'title' => 'Bumi Manusia',
                'author' => 'Pramoedya Ananta Toer',
                'category_id' => $catNovel->id,
                'publisher_id' => $pubLentera->id,
                'publisher' => $pubLentera->name,
                'shelf_id' => $shelfSastra->id,
                'publication_year' => 2005,
                'isbn' => '978-979-97312-3-4',
                'edition' => 'Edisi Cetak Ulang',
                'collection_type' => Book::COLLECTION_TYPE_PHYSICAL,
                'total_copies' => 5,
                'available_copies' => 5,
                'stock_total' => 5,
                'stock_available' => 5,
                'description' => 'Bumi Manusia merupakan mahakarya sastra Indonesia karya Pramoedya Ananta Toer yang mengisahkan pergulatan Minke, pemuda pribumi terpelajar yang menantang hegemoni kolonial Hindia Belanda pada pergantian abad ke-20. Melalui cintanya kepada Annelies Mellema dan kekagumannya terhadap keteguhan Nyai Ontosoroh, Minke menyaksikan langsung diskriminasi hukum dan ketidakadilan zaman feodal-kolonial.',
            ],
            [
                'title' => 'Laskar Pelangi',
                'author' => 'Andrea Hirata',
                'category_id' => $catNovel->id,
                'publisher_id' => $pubBentang->id,
                'publisher' => $pubBentang->name,
                'shelf_id' => $shelfSastra->id,
                'publication_year' => 2005,
                'isbn' => '978-979-3062-79-2',
                'edition' => 'Cetakan Pertama',
                'collection_type' => Book::COLLECTION_TYPE_PHYSICAL,
                'total_copies' => 6,
                'available_copies' => 6,
                'stock_total' => 6,
                'stock_available' => 6,
                'description' => 'Kisah nyata tentang perjuangan sepuluh anak di Pulau Belitung dari keluarga penambang timah miskin yang bertekad menuntut ilmu di SD Muhammadiyah Gantong. Di bawah asuhan penuh dedikasi dari Bu Muslimah dan Pak Harfan, anak-anak Laskar Pelangi membuktikan bahwa keterbatasan ekonomi bukanlah penghalang untuk bermimpi setinggi langit.',
            ],
            [
                'title' => 'Filosofi Teras',
                'author' => 'Henry Manampiring',
                'category_id' => $catPengembanganDiri->id,
                'publisher_id' => $pubKompas->id,
                'publisher' => $pubKompas->name,
                'shelf_id' => $shelfSosial->id,
                'publication_year' => 2018,
                'isbn' => '978-602-412-518-9',
                'edition' => 'Edisi Revisi',
                'collection_type' => Book::COLLECTION_TYPE_PHYSICAL,
                'total_copies' => 4,
                'available_copies' => 4,
                'stock_total' => 4,
                'stock_available' => 4,
                'description' => 'Penerapan praktis filsafat Stoisisme kuno dari Yunani-Romawi ke dalam dinamika kehidupan modern masyarakat urban. Buku ini membimbing pembaca untuk mengidentifikasi hal-hal yang berada di bawah kendali sendiri vs di luar kendali, sehingga dapat membebaskan diri dari kecemasan berlebih dan emosi negatif.',
            ],
            [
                'title' => 'Laut Bercerita',
                'author' => 'Leila S. Chudori',
                'category_id' => $catSastra->id,
                'publisher_id' => $pubKpg->id,
                'publisher' => $pubKpg->name,
                'shelf_id' => $shelfSastra->id,
                'publication_year' => 2017,
                'isbn' => '978-602-424-694-5',
                'edition' => 'Cetakan ke-12',
                'collection_type' => Book::COLLECTION_TYPE_PHYSICAL,
                'total_copies' => 5,
                'available_copies' => 5,
                'stock_total' => 5,
                'stock_available' => 5,
                'description' => 'Sebuah novel berlatar pergolakan politik aktivis reformasi 1998 yang diculik dan dihilangkan secara paksa. Bagian pertama bertutur dari suara Biru Laut yang disekap di dasar kegelapan laut, sementara bagian kedua menyuarakan kepedihan mendalam dan keteguhan Asmara Jati bersama keluarga korban dalam mencari keadilan dan kepastian.',
            ],
            [
                'title' => 'Gadis Kretek',
                'author' => 'Ratih Kumala',
                'category_id' => $catNovel->id,
                'publisher_id' => $pubGpu->id,
                'publisher' => $pubGpu->name,
                'shelf_id' => $shelfSastra->id,
                'publication_year' => 2012,
                'isbn' => '978-979-22-8141-5',
                'edition' => 'Cetakan Baru',
                'collection_type' => Book::COLLECTION_TYPE_PHYSICAL,
                'total_copies' => 4,
                'available_copies' => 4,
                'stock_total' => 4,
                'stock_available' => 4,
                'description' => 'Menelusuri sejarah perkembangan industri kretek di Jawa dari masa pendudukan Jepang hingga awal kemerdekaan. Lewat pencarian sosok misterius Jeng Yah oleh tiga bersaudara pewaris Kretek Djagad Raja, terkuak kisah cinta terlarang, persaingan bisnis racikan saus tembakau, dan rahasia masa lalu keluarga.',
            ],
        ];

        // 5 Real Digital Books (E-Books)
        $digitalBooks = [
            [
                'title' => 'Atomic Habits',
                'author' => 'James Clear',
                'category_id' => $catPengembanganDiri->id,
                'publisher_id' => $pubGpu->id,
                'publisher' => $pubGpu->name,
                'publication_year' => 2019,
                'isbn' => '978-602-06-3317-6',
                'edition' => 'Edisi Terjemahan Indonesia',
                'collection_type' => Book::COLLECTION_TYPE_EBOOK,
                'total_copies' => 1,
                'available_copies' => 1,
                'stock_total' => 1,
                'stock_available' => 1,
                'digital_license_count' => 10,
                'digital_lending_allowed' => true,
                'description' => 'Panduan komprehensif berbasis sains perilaku mengenai cara kerja pembentukan kebiasaan manusia. James Clear memaparkan 4 Hukum Perubahan Perilaku (Jadikan Terlihat, Menarik, Mudah, dan Memuaskan) untuk mengubah tindakan kecil harian sebesar 1% menjadi transformasi hidup yang eksponensial.',
            ],
            [
                'title' => 'Sebuah Seni untuk Bersikap Bodo Amat',
                'author' => 'Mark Manson',
                'category_id' => $catPengembanganDiri->id,
                'publisher_id' => $pubGrasindo->id,
                'publisher' => $pubGrasindo->name,
                'publication_year' => 2018,
                'isbn' => '978-602-05-2331-6',
                'edition' => 'Cetakan Populer',
                'collection_type' => Book::COLLECTION_TYPE_EBOOK,
                'total_copies' => 1,
                'available_copies' => 1,
                'stock_total' => 1,
                'stock_available' => 1,
                'digital_license_count' => 10,
                'digital_lending_allowed' => true,
                'description' => 'Buku pengembangan diri dengan pendekatan jujur, realistis, dan berani mendobrak ilusi positivitas beracun. Mark Manson mengajak pembaca menerima keterbatasan diri, memilih masalah apa yang pantas untuk diperjuangkan, dan melepaskan kecemasan pada hal-hal yang tidak esensial dalam hidup.',
            ],
            [
                'title' => 'The Psychology of Money',
                'author' => 'Morgan Housel',
                'category_id' => $catBisnis->id,
                'publisher_id' => $pubBaca->id,
                'publisher' => $pubBaca->name,
                'publication_year' => 2021,
                'isbn' => '978-602-6486-57-8',
                'edition' => 'Edisi Bahasa Indonesia',
                'collection_type' => Book::COLLECTION_TYPE_EBOOK,
                'total_copies' => 1,
                'available_copies' => 1,
                'stock_total' => 1,
                'stock_available' => 1,
                'digital_license_count' => 10,
                'digital_lending_allowed' => true,
                'description' => 'Melalui 19 cerita reflektif yang memukau, Morgan Housel membedah bagaimana perilaku emosional, ego, dan psikologi seseorang jauh lebih menentukan kesuksesan finansial daripada rumus matematika keuangan. Buku penting untuk memahami makna kekayaan dan kebebasan sejati.',
            ],
            [
                'title' => 'Sapiens: Riwayat Singkat Umat Manusia',
                'author' => 'Yuval Noah Harari',
                'category_id' => $catSejarah->id,
                'publisher_id' => $pubKpg->id,
                'publisher' => $pubKpg->name,
                'publication_year' => 2017,
                'isbn' => '978-602-424-416-3',
                'edition' => 'Edisi Bahasa Indonesia',
                'collection_type' => Book::COLLECTION_TYPE_EBOOK,
                'total_copies' => 1,
                'available_copies' => 1,
                'stock_total' => 1,
                'stock_available' => 1,
                'digital_license_count' => 10,
                'digital_lending_allowed' => true,
                'description' => 'Penjelajahan ambisius dan memikat tentang sejarah panjang Homo sapiens dari makhluk yang tidak signifikan di sabana Afrika menjadi penguasa planet bumi. Harari menguraikan peran imajinasi kolektif, uang, kekaisaran, dan sains dalam membentuk peradaban modern.',
            ],
            [
                'title' => 'Clean Code: A Handbook of Agile Software Craftsmanship',
                'author' => 'Robert C. Martin',
                'category_id' => $catTeknologi->id,
                'publisher_id' => $pubPrentice->id,
                'publisher' => $pubPrentice->name,
                'publication_year' => 2008,
                'isbn' => '978-013-235-088-4',
                'edition' => 'First International Edition',
                'collection_type' => Book::COLLECTION_TYPE_EBOOK,
                'total_copies' => 1,
                'available_copies' => 1,
                'stock_total' => 1,
                'stock_available' => 1,
                'digital_license_count' => 10,
                'digital_lending_allowed' => true,
                'description' => "Kitab rujukan utama bagi para rekayasawan perangkat lunak profesional. 'Uncle Bob' Martin membedah prinsip penamaan variabel, perancangan fungsi kecil, penanganan error, refactoring, dan pengujian unit untuk menghasilkan kode yang bersih, mudah dirawat, dan tahan uji waktu.",
            ],
        ];

        // Clean out test dummy books ('TEST', 'test', 'roki gerung') so they don't pollute the catalog
        Book::whereIn('title', ['TEST', 'test'])->orWhere('author', 'roki gerung')->forceDelete();

        // Upsert 5 Real Physical Books
        foreach ($physicalBooks as $data) {
            Book::updateOrCreate(
                ['isbn' => $data['isbn']],
                $data
            );
        }

        // Upsert 5 Real Digital Books
        foreach ($digitalBooks as $data) {
            Book::updateOrCreate(
                ['isbn' => $data['isbn']],
                $data
            );
        }
    }
}
