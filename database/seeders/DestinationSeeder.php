<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Destination;
use App\Models\VirtualTour;
use App\Models\TourSpot;
use App\Models\EducationalContent;

class DestinationSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Create or Update Pantai Carocok Destination
        // Kita cek berdasarkan 'slug' agar tidak duplikat
        $carocok = Destination::updateOrCreate(
            ['slug' => 'pantai-carocok-painan'],
            [
                'name' => 'Pantai Carocok Painan',
                'description' => 'Pantai Carocok adalah destinasi wisata pantai yang terkenal di Painan, Pesisir Selatan. Pantai ini menawarkan pemandangan laut yang indah dengan pasir putih dan air laut yang jernih.',
                'thumbnail' => 'destinations/1IXz7sJ61KuIj8SzygUIjtTdDf9g0CXIuZ0d0Rul.jpg',
                'full_description' => 'Pantai Carocok Painan merupakan salah satu destinasi wisata unggulan di Kabupaten Pesisir Selatan, Sumatera Barat. Pantai ini terletak di Kota Painan dan menawarkan pemandangan laut yang memukau dengan hamparan pasir putih yang bersih. 

Pengunjung dapat menikmati berbagai aktivitas seperti berenang, bermain pasir, atau sekadar menikmati sunset yang menakjubkan. Pantai Carocok juga dilengkapi dengan fasilitas yang memadai seperti gazebo, area parkir yang luas, dan warung-warung makanan yang menyajikan kuliner khas Minangkabau.

Keunikan Pantai Carocok terletak pada kombinasi antara keindahan alam dengan pelestarian lingkungan yang baik. Kawasan ini terus dikembangkan dengan konsep ekowisata berkelanjutan untuk menjaga kelestarian ekosistem pesisir.',
                'location' => 'Painan, Pesisir Selatan, Sumatera Barat',
                'latitude' => -1.3447,
                'longitude' => 100.5625,
                'status' => 'active',
                'view_count' => 125,
            ]
        );

        // 2. Create or Update Virtual Tour for Carocok
        $tour = VirtualTour::updateOrCreate(
            ['slug' => 'explore-pantai-carocok-360'],
            [
                'destination_id' => $carocok->id,
                'name' => 'Explore Pantai Carocok 360°',
                'description' => 'Jelajahi keindahan Pantai Carocok dengan tur virtual 360 derajat yang immersive. Rasakan sensasi berada di pantai dari kenyamanan rumah Anda.',
                'thumbnail' => 'virtual-tours/QY7cDpjsu6uMLogQoRUekz9FLT1DKut41bZIgwMF.jpg',
                'duration' => 15,
                'difficulty' => 'easy',
                'status' => 'active',
                'completion_count' => 48,
            ]
        );

        // 3. Create or Update Tour Spots
        // Kita cek berdasarkan ID tour dan Nama spot agar tidak duplikat
        TourSpot::updateOrCreate(
            [
                'virtual_tour_id' => $tour->id,
                'name' => 'Pintu Masuk Pantai'
            ],
            [
                'order' => 1,
                'description' => 'Selamat datang di Pantai Carocok Painan. Dari sini Anda dapat melihat gerbang masuk yang menuju ke area pantai.',
                'panorama_image' => 'virtual-tours/QY7cDpjsu6uMLogQoRUekz9FLT1DKut41bZIgwMF.jpg',
            ]
        );

        TourSpot::updateOrCreate(
            [
                'virtual_tour_id' => $tour->id,
                'name' => 'Area Pantai Utama'
            ],
            [
                'order' => 2,
                'description' => 'Area pantai utama dengan hamparan pasir putih dan pemandangan laut yang indah. Tempat favorit untuk bersantai dan menikmati suasana.',
                'panorama_image' => 'tours/spot2.jpg',
            ]
        );

        TourSpot::updateOrCreate(
            [
                'virtual_tour_id' => $tour->id,
                'name' => 'Spot Sunset'
            ],
            [
                'order' => 3,
                'description' => 'Lokasi terbaik untuk menikmati matahari terbenam. Pemandangan sunset di sini sangat memukau dan instagramable.',
                'panorama_image' => 'tours/spot3.jpg',
            ]
        );

        // 4. Create or Update Educational Contents
        EducationalContent::updateOrCreate(
            ['slug' => 'konservasi-terumbu-karang-pesisir-selatan'],
            [
                'destination_id' => $carocok->id,
                'title' => 'Konservasi Terumbu Karang di Pesisir Selatan',
                'type' => 'article',
                'thumbnail' => 'educational-contents/b5XIePA55CAWt0T4QiUMbhL2kfDj8f08tqVmO4WP.jpg',
                'content' => 'Terumbu karang merupakan ekosistem laut yang sangat penting bagi kehidupan biota laut. Di kawasan Pesisir Selatan, terumbu karang memiliki peran vital dalam menjaga keseimbangan ekosistem pesisir.

Program konservasi terumbu karang di Pantai Carocok melibatkan berbagai pihak termasuk masyarakat lokal, pemerintah daerah, dan organisasi lingkungan. Upaya konservasi meliputi:

1. Penanaman terumbu karang buatan
2. Edukasi masyarakat tentang pentingnya terumbu karang
3. Pengawasan ketat terhadap aktivitas yang merusak
4. Penelitian berkala tentang kesehatan terumbu karang

Partisipasi masyarakat sangat penting dalam menjaga kelestarian terumbu karang. Wisatawan diharapkan dapat ikut berkontribusi dengan tidak merusak terumbu karang saat beraktivitas di pantai.',
                'status' => 'published',
                'validation_status' => 'approved',
                'view_count' => 89,
            ]
        );

        EducationalContent::updateOrCreate(
            ['slug' => 'budaya-maritim-masyarakat-painan'],
            [
                'destination_id' => $carocok->id,
                'title' => 'Budaya Maritim Masyarakat Painan',
                'type' => 'article',
                'thumbnail' => 'educational-contents/eYZpTNfav2ViPK2FNlB4TrXzsjnHh0BC8G74ZQfi.jpg',
                'content' => 'Masyarakat Painan memiliki tradisi maritim yang kuat dan telah diwariskan turun-temurun. Kehidupan masyarakat sangat bergantung pada laut, baik sebagai sumber mata pencaharian maupun bagian dari identitas budaya mereka.

Tradisi melaut di Painan mencakup:

1. Teknik penangkapan ikan tradisional
2. Pembuatan perahu menggunakan metode tradisional
3. Ritual-ritual adat terkait aktivitas melaut
4. Kuliner khas berbahan dasar hasil laut

Pelestarian budaya maritim ini menjadi bagian penting dari pengembangan ekowisata di Pantai Carocok. Wisatawan dapat belajar langsung dari nelayan lokal tentang kehidupan maritim dan kearifan lokal dalam mengelola sumber daya laut.

Interaksi antara wisatawan dengan masyarakat lokal tidak hanya memberikan pengalaman autentik, tetapi juga membantu meningkatkan perekonomian masyarakat setempat.',
                'status' => 'published',
                'validation_status' => 'approved',
                'view_count' => 67,
            ]
        );

        EducationalContent::updateOrCreate(
            ['slug' => 'prinsip-ekowisata-berkelanjutan'],
            [
                'destination_id' => $carocok->id,
                'title' => 'Prinsip Ekowisata Berkelanjutan',
                'type' => 'article',
                'thumbnail' => 'educational-contents/GfbiwxJ3nUiMQriQsTTOFVX9aickPKtT9V7ySHFS.jpg',
                'content' => 'Ekowisata berkelanjutan adalah konsep pariwisata yang meminimalkan dampak negatif terhadap lingkungan dan budaya lokal, sambil memberikan manfaat ekonomi bagi masyarakat setempat.

Prinsip-prinsip ekowisata yang diterapkan di Pantai Carocok:

1. Konservasi Lingkungan
   - Menjaga kebersihan pantai
   - Melindungi flora dan fauna lokal
   - Mengelola sampah dengan baik

2. Pemberdayaan Masyarakat
   - Melibatkan masyarakat lokal dalam pengelolaan
   - Menciptakan lapangan kerja
   - Meningkatkan kesejahteraan ekonomi

3. Edukasi Pengunjung
   - Memberikan informasi tentang ekosistem pesisir
   - Mengajarkan perilaku wisata yang bertanggung jawab
   - Menumbuhkan kesadaran lingkungan

4. Pelestarian Budaya
   - Mempertahankan tradisi lokal
   - Menghormati nilai-nilai budaya masyarakat
   - Mempromosikan produk lokal

Dengan menerapkan prinsip-prinsip ini, Pantai Carocok dapat menjadi model ekowisata yang sukses dan berkelanjutan.',
                'status' => 'published',
                'validation_status' => 'approved',
                'view_count' => 103,
            ]
        );

        EducationalContent::updateOrCreate(
            ['slug' => 'pengelolaan-sampah-kawasan-wisata-pantai'],
            [
                'destination_id' => $carocok->id,
                'title' => 'Pengelolaan Sampah di Kawasan Wisata Pantai',
                'type' => 'article',
                'thumbnail' => 'educational-contents/Ijm7s2b4BIFFVkG22tDZpq1AREbQYV9bVPpW5Nqf.png',
                'content' => 'Pengelolaan sampah yang baik merupakan kunci keberhasilan ekowisata berkelanjutan. Di Pantai Carocok, sistem pengelolaan sampah telah diterapkan dengan melibatkan berbagai pihak.

Program pengelolaan sampah meliputi:

1. Penyediaan Tempat Sampah Terpisah
   - Sampah organik
   - Sampah non-organik
   - Sampah berbahaya

2. Bank Sampah
   Masyarakat dapat menukarkan sampah yang dapat didaur ulang dengan uang atau barang

3. Program Beach Clean-Up
   Kegiatan rutin membersihkan pantai yang melibatkan wisatawan dan masyarakat

4. Edukasi Zero Waste
   Mendorong wisatawan untuk mengurangi penggunaan plastik sekali pakai

5. Daur Ulang Kreatif
   Mengubah sampah menjadi kerajinan tangan dan produk bernilai ekonomi

Partisipasi wisatawan sangat penting. Setiap pengunjung diharapkan untuk:
- Tidak membuang sampah sembarangan
- Membawa tas belanja sendiri
- Menggunakan botol minum isi ulang
- Ikut serta dalam kegiatan beach clean-up

Dengan kesadaran kolektif, kita dapat menjaga Pantai Carocok tetap bersih dan indah untuk generasi mendatang.',
                'status' => 'published',
                'validation_status' => 'approved',
                'view_count' => 78,
            ]
        );
    }
}