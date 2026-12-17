<?php

namespace Database\Seeders;

use App\Models\Blog;
use Illuminate\Database\Seeder;

class BlogSeeder extends Seeder
{
    /**
     * Artikel contoh (gambarnya ada di storage/app/public/blog).
     */
    public function run(): void
    {
        $artikel = [
            [
                'judul'    => '5 Tips Memilih Smartphone Terbaik Sesuai Kebutuhan',
                'kategori' => 'Smartphone',
                'gambar'   => 'blog-1.jpg',
                'isi'      => "Memilih smartphone tidak cukup hanya melihat merek dan harga. Tentukan dulu kebutuhan utamamu, apakah untuk bermain game, mengambil foto, atau sekadar komunikasi dan media sosial.\n\nPerhatikan prosesor dan kapasitas RAM agar aplikasi berjalan lancar. Untuk penggunaan sehari-hari, RAM 8GB sudah nyaman, sedangkan pengguna game sebaiknya memilih 12GB atau lebih.\n\nCek juga kapasitas baterai dan kecepatan pengisian daya, kualitas kamera, serta ukuran dan jenis layar. Layar AMOLED dengan refresh rate tinggi memberikan tampilan yang lebih halus.\n\nTerakhir, pastikan penyimpanan cukup. Pilihan 128GB sudah memadai bagi sebagian besar pengguna, tetapi 256GB lebih aman jika kamu sering merekam video.",
            ],
            [
                'judul'    => 'Rekomendasi Laptop untuk Kuliah, Kerja, dan Gaming',
                'kategori' => 'Laptop & Komputer',
                'gambar'   => 'blog-2.jpg',
                'isi'      => "Kebutuhan laptop setiap orang berbeda. Mahasiswa umumnya membutuhkan laptop yang ringan, baterainya awet, dan harganya terjangkau. Prosesor setara Intel Core i5 atau Ryzen 5 dengan RAM 8GB sudah cukup untuk mengetik, riset, dan presentasi.\n\nUntuk pekerja kreatif seperti desainer dan editor video, pilih laptop dengan RAM 16GB, penyimpanan SSD, dan layar dengan akurasi warna yang baik.\n\nSementara itu, pengguna gaming membutuhkan kartu grafis khusus dan sistem pendingin yang baik agar performa tetap stabil dalam waktu lama.\n\nApa pun pilihanmu, utamakan SSD karena membuat laptop menyala dan membuka aplikasi jauh lebih cepat.",
            ],
            [
                'judul'    => 'Perbedaan Tablet dan Laptop, Mana yang Lebih Cocok?',
                'kategori' => 'Tips Teknologi',
                'gambar'   => 'blog-3.jpg',
                'isi'      => "Tablet unggul dalam portabilitas. Bobotnya ringan, layarnya sentuh, dan cocok untuk membaca, menonton, mencatat dengan stylus, serta menggambar.\n\nLaptop lebih tepat untuk pekerjaan yang membutuhkan banyak aplikasi sekaligus, pengetikan panjang, dan pengolahan data. Keyboard dan sistem operasinya juga lebih fleksibel.\n\nJika kamu sering berpindah tempat dan kebutuhan utamamu hiburan serta catatan, tablet sudah cukup. Namun, jika tugasmu banyak berhubungan dengan dokumen dan perangkat lunak khusus, laptop tetap pilihan yang lebih aman.",
            ],
            [
                'judul'    => 'Tips Merawat Gadget agar Tetap Awet dan Optimal',
                'kategori' => 'Tips Teknologi',
                'gambar'   => 'blog-4.jpg',
                'isi'      => "Baterai adalah bagian yang paling cepat menurun kualitasnya. Hindari mengisi daya sampai 100 persen terus-menerus dan jangan biarkan baterai habis total terlalu sering.\n\nGunakan charger dan kabel yang sesuai standar agar pengisian aman. Hindari menggunakan gadget saat sedang diisi daya dalam waktu lama karena dapat membuat perangkat panas.\n\nBersihkan layar dan port secara berkala dengan kain lembut, dan pasang pelindung layar serta casing untuk mengurangi risiko goresan dan benturan.\n\nJangan lupa memperbarui sistem dan aplikasi agar perangkat tetap aman dan performanya terjaga.",
            ],
            [
                'judul'    => 'Rekomendasi TWS dan Headphone untuk Menemani Aktivitas',
                'kategori' => 'Aksesori Gadget',
                'gambar'   => 'blog-5.jpg',
                'isi'      => "TWS cocok untuk kamu yang aktif bergerak karena ringan dan praktis dibawa. Cari yang memiliki fitur peredam bising dan daya tahan baterai minimal 5 jam sekali pakai.\n\nHeadphone over-ear memberikan kenyamanan dan kualitas suara yang lebih baik untuk mendengarkan musik atau bekerja dalam waktu lama.\n\nBagi gamer, pilih headset dengan mikrofon yang jernih dan latensi rendah supaya komunikasi dengan tim tidak terganggu.\n\nPastikan juga perangkat mendukung koneksi Bluetooth versi terbaru agar sambungan stabil.",
            ],
        ];

        foreach ($artikel as $data) {
            Blog::create($data);
        }
    }
}
