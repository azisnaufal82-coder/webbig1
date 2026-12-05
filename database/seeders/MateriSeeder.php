<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class MateriSeeder extends Seeder
{
    public function run()
    {
        // Disable foreign key checks for truncate
        Schema::disableForeignKeyConstraints();
        DB::table('materis')->truncate();
        Schema::enableForeignKeyConstraints();

        $data = [
            [
                'judul' => 'Pengantar Geospasial & Peran BIG',
                'kategori' => 'Dasar Geospasial',
                'ringkasan' => 'Eksplorasi mendalam tentang apa itu ruang kebumian, sejarah dan peran Badan Informasi Geospasial (BIG), serta urgensi Kebijakan Satu Peta di Indonesia.',
                'isi' => '
                    <p class="mb-4 text-lg">Informasi geospasial telah menjadi tulang punggung dalam perencanaan pembangunan suatu negara. Tanpa data geospasial yang akurat, pembangunan akan menjadi buta arah.</p>
                    
                    <h3 class="text-xl font-bold text-blue-900 mb-3 mt-8 border-b pb-2">1. Definisi Geospasial Secara Fundamental</h3>
                    <p class="mb-4">Geospasial atau ruang kebumian adalah aspek keruangan yang menunjukkan lokasi, letak, dan posisi suatu objek atau kejadian yang berada di bawah, pada, atau di atas permukaan bumi yang dinyatakan dalam sistem koordinat tertentu. Berbeda dengan data biasa, data geospasial selalu memiliki "koordinat" yang mengikatnya ke dunia nyata.</p>
                    
                    <blockquote class="border-l-4 border-blue-500 bg-blue-50 p-4 rounded-r-lg mb-6 italic text-slate-700">
                        "Segala sesuatu berhubungan dengan segala sesuatu yang lain, tetapi hal-hal yang dekat lebih berhubungan daripada hal-hal yang jauh." — Hukum Pertama Geografi (Tobler)
                    </blockquote>

                    <h3 class="text-xl font-bold text-blue-900 mb-3 mt-8 border-b pb-2">2. Urgensi & Peran Badan Informasi Geospasial (BIG)</h3>
                    <p class="mb-4">Di Indonesia, penyelenggaraan informasi geospasial diatur secara resmi. <strong>BIG (Badan Informasi Geospasial)</strong> adalah lembaga pemerintah non-kementerian yang mengemban tugas ini (sebelumnya bernama Bakosurtanal). BIG memastikan seluruh peta yang dibuat oleh kementerian atau lembaga lain memiliki standar yang sama.</p>
                    
                    <h3 class="text-xl font-bold text-blue-900 mb-3 mt-8 border-b pb-2">3. Kebijakan Satu Peta (One Map Policy)</h3>
                    <p class="mb-4">Mengapa Indonesia butuh Kebijakan Satu Peta? Pada masa lalu, Kementerian Kehutanan, Badan Pertanahan, dan Pemerintah Daerah sering membuat peta dengan standar atau koordinat yang berbeda. Akibatnya:</p>
                    <ul class="list-disc pl-6 mb-6 space-y-2 text-slate-700">
                        <li>Terjadi tumpang tindih perizinan lahan (misal: area konservasi ternyata diterbitkan izin tambang).</li>
                        <li>Kebingungan dalam menentukan batas administrasi desa/kabupaten.</li>
                        <li>Sengketa lahan antar warga dan perusahaan.</li>
                    </ul>
                    <p>Dengan <em>One Map Policy</em>, seluruh instansi merujuk pada satu referensi tunggal yang dikelola oleh BIG.</p>
                ',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'judul' => 'Kartografi: Seni dan Ilmu Membuat Peta',
                'kategori' => 'Peta & Koordinat',
                'ringkasan' => 'Mempelajari anatomi peta, jenis-jenis proyeksi, serta bagaimana skala dan legenda membantu kita menerjemahkan dunia nyata ke atas selembar kertas.',
                'isi' => '
                    <p class="mb-4 text-lg">Peta bukan sekadar gambar, melainkan instrumen komunikasi visual. <strong>Kartografi</strong> adalah ilmu, seni, dan teknologi dalam pembuatan peta.</p>

                    <h3 class="text-xl font-bold text-blue-900 mb-3 mt-8 border-b pb-2">1. Anatomi dan Komponen Peta</h3>
                    <p class="mb-4">Sebuah peta yang baik dan berstandar harus memiliki elemen-elemen berikut agar tidak menyesatkan pembacanya:</p>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
                        <div class="bg-slate-50 p-5 rounded-xl border border-slate-200 shadow-sm">
                            <strong class="text-blue-700 block mb-2">A. Skala</strong>
                            <p class="text-sm text-slate-600">Perbandingan jarak di peta dengan jarak di lapangan. Skala 1:100.000 berarti 1 cm di peta mewakili 100.000 cm (1 km) di dunia nyata.</p>
                        </div>
                        <div class="bg-slate-50 p-5 rounded-xl border border-slate-200 shadow-sm">
                            <strong class="text-blue-700 block mb-2">B. Legenda</strong>
                            <p class="text-sm text-slate-600">Kamus peta. Legenda menjelaskan arti dari berbagai warna dan simbol (misalnya garis merah tebal untuk jalan tol).</p>
                        </div>
                        <div class="bg-slate-50 p-5 rounded-xl border border-slate-200 shadow-sm">
                            <strong class="text-blue-700 block mb-2">C. Orientasi (Arah Mata Angin)</strong>
                            <p class="text-sm text-slate-600">Petunjuk arah utara. Sangat vital untuk navigasi agar pembaca tidak tersesat.</p>
                        </div>
                        <div class="bg-slate-50 p-5 rounded-xl border border-slate-200 shadow-sm">
                            <strong class="text-blue-700 block mb-2">D. Sistem Koordinat/Grid</strong>
                            <p class="text-sm text-slate-600">Garis lintang dan bujur di tepi peta yang membantu menentukan posisi absolut suatu lokasi.</p>
                        </div>
                    </div>

                    <h3 class="text-xl font-bold text-blue-900 mb-3 mt-8 border-b pb-2">2. Peta Dasar vs Peta Tematik</h3>
                    <ul class="list-disc pl-6 mb-6 space-y-3 text-slate-700">
                        <li><strong>Peta Dasar (Base Map):</strong> Peta yang menampilkan kondisi fisik umum bumi seperti garis pantai, jalan, sungai, dan kontur tanah. Ini adalah fondasi (kanvas kosong) sebelum membuat peta lain.</li>
                        <li><strong>Peta Tematik:</strong> Peta yang menceritakan satu tema spesifik. Peta ini dibangun di atas peta dasar. Contoh: Peta Kepadatan Penduduk, Peta Curah Hujan, Peta Zona Bahaya Gunung Berapi.</li>
                    </ul>
                ',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'judul' => 'Sistem Koordinat & Navigasi GPS',
                'kategori' => 'Peta & Koordinat',
                'ringkasan' => 'Membongkar cara kerja garis bujur dan lintang, serta bagaimana konstelasi satelit di luar angkasa membantu ponsel Anda mengetahui lokasi saat ini.',
                'isi' => '
                    <p class="mb-4 text-lg">Bagaimana Google Maps atau aplikasi ojek online tahu persis di mana Anda berdiri? Jawabannya ada pada perpaduan Sistem Koordinat Geografis dan teknologi GPS.</p>

                    <h3 class="text-xl font-bold text-blue-900 mb-3 mt-8 border-b pb-2">1. Jaring Imajiner Bumi: Lintang dan Bujur</h3>
                    <p class="mb-4">Bumi dibungkus oleh garis imajiner yang membentuk sistem koordinat global:</p>
                    <ul class="list-disc pl-6 mb-6 space-y-3 text-slate-700">
                        <li><strong>Garis Lintang (Latitude):</strong> Melingkari bumi secara horizontal. Garis Khatulistiwa (Equator) bernilai 0°. Jika ke utara nilainya positif (+), jika ke selatan nilainya negatif (-).</li>
                        <li><strong>Garis Bujur (Longitude):</strong> Membentang vertikal dari Kutub Utara ke Kutub Selatan. Titik nolnya berada di Greenwich, Inggris. Bagian timur bernilai positif (+), bagian barat bernilai negatif (-).</li>
                    </ul>
                    <div class="bg-blue-50 p-4 rounded-xl border border-blue-100 text-blue-800 mb-6 font-medium">
                        🌍 <strong>Fakta Geografi:</strong> Indonesia membentang di sekitar 6° LU (Lintang Utara) hingga 11° LS (Lintang Selatan) dan 95° BT hingga 141° BT (Bujur Timur). Karena sebagian besar wilayah kita ada di selatan khatulistiwa, koordinat lintang Indonesia (seperti Jakarta atau Bali) di peta digital umumnya bernilai negatif (contoh: -6.200000).
                    </div>

                    <h3 class="text-xl font-bold text-blue-900 mb-3 mt-8 border-b pb-2">2. Global Positioning System (GPS)</h3>
                    <p class="mb-4">GPS adalah sistem navigasi satelit yang dioperasikan oleh Amerika Serikat. Ia bekerja dengan memancarkan sinyal ke alat penerima (seperti *chip* GPS di smartphone Anda).</p>
                    <p class="mb-4">Agar smartphone Anda tahu lokasinya secara akurat, ia harus menerima sinyal dari <strong>minimal 4 satelit</strong> secara bersamaan. Proses matematika pelacakan jarak dari satelit ke bumi ini disebut <em>Trilaterasi</em>.</p>
                ',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'judul' => 'Sistem Informasi Geografis (SIG) & Anatomi Data',
                'kategori' => 'SIG & Data',
                'ringkasan' => 'Beralih dari peta kertas ke era digital. Memahami konsep Layering, serta pembedahan mendalam tentang data spasial (Vektor & Raster) dan data atribut.',
                'isi' => '
                    <p class="mb-4 text-lg"><strong>Sistem Informasi Geografis (SIG)</strong> atau <em>Geographic Information System (GIS)</em> adalah sistem komputer cerdas yang tidak hanya menampilkan gambar peta, tetapi juga menyimpan data dan melakukan perhitungan matematis keruangan.</p>

                    <h3 class="text-xl font-bold text-blue-900 mb-3 mt-8 border-b pb-2">1. Konsep Layer (Lapisan)</h3>
                    <p class="mb-4">Kekuatan utama SIG ada pada manajemen <strong>Layer</strong>. SIG memecah realitas dunia menjadi beberapa lembaran transparan. Misalnya: lembar pertama hanya berisi sungai, lembar kedua berisi jalan, lembar ketiga batas desa. Peneliti bisa mematikan/menghidupkan layer ini untuk melihat pola atau hubungan antar objek.</p>

                    <h3 class="text-xl font-bold text-blue-900 mb-3 mt-8 border-b pb-2">2. Data Spasial vs Data Atribut</h3>
                    <p class="mb-4">Di dalam SIG, satu objek selalu memiliki dua nyawa data:</p>
                    <ul class="list-disc pl-6 mb-6 space-y-2 text-slate-700">
                        <li><strong>Data Spasial:</strong> Data tentang geometrinya (koordinatnya, bentuknya).</li>
                        <li><strong>Data Atribut:</strong> Data tekstual/angka yang menempel pada bentuk tersebut (misalnya nama jalan, lebar jalan, tahun aspal diperbarui).</li>
                    </ul>

                    <h3 class="text-xl font-bold text-blue-900 mb-3 mt-8 border-b pb-2">3. Vektor vs Raster</h3>
                    <div class="space-y-4 mb-6">
                        <div class="p-4 border border-slate-200 rounded-xl bg-white shadow-sm">
                            <h4 class="font-bold text-blue-700">A. Data Vektor</h4>
                            <p class="text-slate-600 mb-2">Merepresentasikan objek menggunakan koordinat pasti. Tidak akan pecah meski di-zoom maksimal. Terdiri dari 3 bentuk dasar:</p>
                            <ul class="list-disc pl-5 text-sm text-slate-600">
                                <li><strong>Titik (Point):</strong> Objek tanpa dimensi luas. <em>Contoh: Lokasi Rumah Sakit, Tiang Listrik, Pos Pemadam.</em></li>
                                <li><strong>Garis (Line):</strong> Objek linear. <em>Contoh: Jaringan pipa PDAM, Rel Kereta Api, Sungai.</em></li>
                                <li><strong>Area (Polygon):</strong> Wilayah berbatas tertutup. <em>Contoh: Sertifikat luas tanah, Danau, Batas Kecamatan.</em></li>
                            </ul>
                        </div>
                        <div class="p-4 border border-slate-200 rounded-xl bg-white shadow-sm">
                            <h4 class="font-bold text-blue-700">B. Data Raster</h4>
                            <p class="text-slate-600">Merepresentasikan bumi dalam bentuk kumpulan grid / kotak (piksel). Semakin kecil pikselnya, semakin tajam gambarnya. <em>Contoh: Foto udara dari Drone, Citra Satelit, Model Elevasi Digital (DEM).</em></p>
                        </div>
                    </div>
                ',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'judul' => 'Penerapan Geospasial: Solusi Masalah Nyata',
                'kategori' => 'Penerapan',
                'ringkasan' => 'Melihat bagaimana teknologi spasial diaplikasikan secara nyata untuk menyelamatkan nyawa, merencanakan kota masa depan, hingga revolusi pertanian.',
                'isi' => '
                    <p class="mb-4 text-lg">Ilmu geospasial bukanlah sekadar teori akademis. Di era modern, analisis keruangan digunakan di hampir semua sektor pemerintahan dan bisnis.</p>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6 mt-8">
                        <div class="bg-gradient-to-br from-red-50 to-white p-6 rounded-2xl border border-red-100">
                            <h4 class="font-bold text-red-700 text-lg mb-2">🚨 Mitigasi Bencana</h4>
                            <p class="text-slate-700 text-sm leading-relaxed">Peta rawan bencana membantu pemerintah memprediksi area yang akan tenggelam jika bendungan jebol atau jika tsunami terjadi. Analisis jaringan SIG digunakan untuk merencanakan <strong>jalur evakuasi</strong> tercepat agar masyarakat aman.</p>
                        </div>
                        
                        <div class="bg-gradient-to-br from-emerald-50 to-white p-6 rounded-2xl border border-emerald-100">
                            <h4 class="font-bold text-emerald-700 text-lg mb-2">🌾 Pertanian Presisi</h4>
                            <p class="text-slate-700 text-sm leading-relaxed">Penggunaan Citra Satelit inframerah dapat mendeteksi daun tanaman yang kekurangan klorofil. Petani dapat memetakan kesehatan lahan, mengatur irigasi pintar, dan memprediksi masa panen raya di tingkat nasional.</p>
                        </div>

                        <div class="bg-gradient-to-br from-indigo-50 to-white p-6 rounded-2xl border border-indigo-100">
                            <h4 class="font-bold text-indigo-700 text-lg mb-2">🏙️ Tata Ruang & Smart City</h4>
                            <p class="text-slate-700 text-sm leading-relaxed">Kota yang baik dirancang menggunakan peta tata ruang. Pemerintah menggunakan SIG untuk memastikan area pembuangan sampah berjarak aman dari permukiman, dan area perumahan memiliki jarak yang dekat dengan halte bus atau rumah sakit.</p>
                        </div>

                        <div class="bg-gradient-to-br from-orange-50 to-white p-6 rounded-2xl border border-orange-100">
                            <h4 class="font-bold text-orange-700 text-lg mb-2">📦 Logistik & Transportasi</h4>
                            <p class="text-slate-700 text-sm leading-relaxed">Perusahaan seperti Gojek, Grab, dan ekspedisi JNE/J&T menggunakan analisis jarak tempuh (Routing Analysis) untuk mencari jalur terpendek, menghindari kemacetan, dan menghemat biaya bahan bakar kurir secara drastis.</p>
                        </div>
                    </div>
                ',
                'created_at' => now(),
                'updated_at' => now(),
            ]
        ];

        // Add user_id (admin user) to each record
        $adminUser = DB::table('users')->first();
        if ($adminUser) {
            foreach ($data as &$materi) {
                $materi['user_id'] = $adminUser->id;
            }
        }

        unset($materi); // lepas referensi dari foreach (&$materi) di atas

        foreach (array_values($data) as $i => $baris) {
            $baris['slug'] = \Illuminate\Support\Str::slug($baris['judul']);
            $baris['urutan'] = $i + 1;
            DB::table('materis')->insert($baris);
        }
    }
}