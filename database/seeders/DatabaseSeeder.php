<?php

namespace Database\Seeders;

use App\Models\{AidProgram, Budget, Complaint, CropInfo, EmergencyContact, Event, Faq, Letter, MapPoint, News, Official, Poll, PollVote, Setting, Showcase, Statistic, User};
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

/**
 * Data contoh (dummy) Desa Marga Mulya. Semua isi dapat diubah lewat CMS (/admin).
 * Catatan: angka & nama adalah data fiktif untuk demonstrasi.
 */
class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        /* ---------- Akun ---------- */
        User::updateOrCreate(['email' => 'superadmin@desakita.id'], ['name' => 'Eurico Darline', 'role' => 'super_admin', 'password' => 'password123', 'is_active' => true]);
        User::updateOrCreate(['email' => 'admin@desakita.id'], ['name' => 'Siti Aminah', 'role' => 'admin', 'password' => 'password123', 'is_active' => true]);
        $w1 = User::updateOrCreate(['nik' => '3215010101900001'], ['name' => 'Agus Prasetyo', 'role' => 'warga', 'phone' => '081234567801', 'password' => 'warga1234', 'must_change_password' => false]);
        $w2 = User::updateOrCreate(['nik' => '3215010202920002'], ['name' => 'Dewi Lestari', 'role' => 'warga', 'phone' => '081234567802', 'password' => 'warga1234', 'must_change_password' => true]);

        /* ---------- Pengaturan / profil ---------- */
        $settings = [
            'village_name' => 'Desa Marga Mulya', 'tagline' => 'Jelas datanya, maju desanya',
            'district' => 'Kecamatan Mauk', 'regency' => 'Kabupaten Tangerang', 'province' => 'Banten', 'postal_code' => '15530',
            'hero_text' => 'Portal resmi informasi dan pelayanan Desa Marga Mulya. Temukan kabar terbaru, data desa yang transparan, potensi wisata dan UMKM, serta layanan surat dan pengaduan secara daring.',
            'history' => "Desa Marga Mulya dibentuk dari penggabungan beberapa kampung di tepi persawahan yang dahulu dikenal sebagai wilayah penghasil padi dan palawija. Nama \"Marga Mulya\" bermakna jalan menuju kemuliaan, mencerminkan harapan warga untuk hidup rukun, sejahtera, dan bermartabat.\n\nSeiring waktu, desa berkembang dengan pertanian, usaha rumahan, dan wisata alam yang dikelola warga. Kini pemerintah desa mengembangkan layanan digital agar informasi dan pelayanan dapat diakses semua warga dengan mudah.",
            'vision' => 'Mewujudkan desa agraris yang mandiri, transparan, dan berdaya saing digital.',
            'mission' => "Meningkatkan kualitas pelayanan publik yang cepat, mudah, dan transparan berbasis digital.\nMengembangkan ekonomi desa melalui pertanian, UMKM, dan wisata berbasis masyarakat.\nMeningkatkan kualitas infrastruktur, kesehatan, dan pendidikan warga.\nMenjaga kelestarian lingkungan dan kesiapsiagaan menghadapi bencana.\nMemperkuat partisipasi dan gotong royong seluruh warga dalam pembangunan.",
            'address' => 'Jl. Raya Marga Mulya No. 1, Desa Marga Mulya, Kec. Mauk, Kab. Tangerang, Banten',
            'phone' => '(021) 555-0123', 'whatsapp' => '0812-3456-7890', 'email' => 'info@margamulya.desa.id',
            'office_hours' => 'Sen - Sab 08.00 - 15.00', 'map_lat' => '-6.0250', 'map_lng' => '106.5750',
            'instagram' => '@desa.margamulya', 'youtube' => 'Desa Marga Mulya TV',
            'alert_active' => '0', 'alert_message' => 'Curah hujan tinggi. Warga di bantaran sungai diimbau waspada dan mengikuti arahan petugas desa.',
            'normal_status' => 'Kondisi desa aman', 'weather_temp' => '24', 'weather_condition' => 'Cerah berawan',
        ];
        foreach ($settings as $k => $v) Setting::put($k, $v);

        /* ---------- Aparatur ---------- */
        Official::query()->delete();
        foreach ([
            ['Eurico Darline', 'Kepala Desa', 1, 'p-kades.jpg', 1], ['Suprapto', 'Sekretaris Desa', 2, 'p-sekdes.jpg', 72], ['Subarjo', 'Wakil Kepala Desa', 3, 'p-wakil.jpg', 0],
            ['Dedi Kurniawan', 'Kaur Keuangan', 4, null, 5], ['Siti Aminah', 'Kaur Umum & Perencanaan', 5, null, 9], ['Joko Widodo', 'Kasi Pemerintahan', 6, null, 12],
            ['Ahmad Fauzi', 'Kasi Kesejahteraan', 7, null, 20], ['Lilis Suryani', 'Kasi Pelayanan', 8, null, 30],
        ] as [$n, $p, $o, $img, $hrs]) Official::create(['name' => $n, 'position' => $p, 'sort_order' => $o, 'photo' => $img ? 'img/'.$img : null, 'is_active' => true, 'last_active_at' => $hrs === 0 ? null : now()->subHours($hrs)]);

        /* ---------- Infografis (sumber: Dummy Desa.docx; angka SDGs & fasilitas peta bersifat dummy) ---------- */
        Statistic::query()->delete();
        $i = 0; $add = function ($c, $l, $v, $u = null, $y = null) use (&$i) { Statistic::create(['category' => $c, 'label' => $l, 'value' => $v, 'unit' => $u, 'year' => $y, 'sort_order' => $i++]); };
        $add('wilayah', 'Luas Wilayah', 345, 'Ha'); $add('wilayah', 'Jumlah Dusun', 4); $add('wilayah', 'Jumlah RW', 12); $add('wilayah', 'Jumlah RT', 36);
        foreach (['Pemukiman' => 85, 'Persawahan' => 130, 'Perkebunan / Lahan Terbuka' => 45, 'Tambak / Perikanan Air Payau' => 60, 'Pekarangan / Taman' => 12, 'Perkantoran & Prasarana Umum' => 9, 'Perkuburan Umum' => 4] as $l => $v) $add('lahan', $l, $v, 'Ha');
        $add('penduduk', 'Total Penduduk', 4720, 'jiwa'); $add('penduduk', 'Laki-laki', 2410, 'jiwa'); $add('penduduk', 'Perempuan', 2310, 'jiwa'); $add('penduduk', 'Kepala Keluarga', 1380, 'KK');
        foreach (['0-5 th' => 180, '6-12 th' => 500, '13-17 th' => 420, '18-24 th' => 500, '25-39 th' => 1200, '40-56 th' => 1450, '57+ th' => 470] as $l => $v) $add('umur', $l, $v, 'jiwa');
        foreach (['Belum sekolah / tidak tamat SD' => 420, 'Tamat SD' => 1650, 'Tamat SLTP' => 1180, 'Tamat SLTA' => 1100, 'Diploma / Perguruan Tinggi' => 370] as $l => $v) $add('pendidikan', $l, $v, 'orang');
        foreach (['Pelajar / Mahasiswa' => 920, 'Petani / Pekebun' => 650, 'Karyawan Swasta' => 540, 'Mengurus Rumah Tangga' => 520, 'Nelayan' => 420, 'Belum / Tidak Bekerja' => 367,
            'Buruh Tani' => 200, 'Petambak' => 200, 'Wiraswasta' => 130, 'Pedagang' => 120, 'Buruh Harian Lepas' => 100, 'Pensiunan' => 100, 'Pengrajin (UMKM)' => 88,
            'Tenaga Kesehatan' => 55, 'Guru' => 45, 'Sopir' => 40, 'Tukang Bangunan' => 35, 'PNS / ASN' => 35, 'Tukang Jahit' => 20, 'TNI / Polri' => 15, 'Lainnya' => 120] as $l => $v) $add('pekerjaan', $l, $v, 'orang', 2026);
        foreach ([['PAUD', 4], ['SD / MI', 3], ['SLTP / MTs', 1], ['PKBM & Kursus Keterampilan', 7], ['Puskesmas Pembantu', 1], ['Praktik Bidan', 3], ['Posyandu Aktif', 8], ['Apotek / Toko Obat', 2],
            ['Pos Polisi Pembantu', 1], ['Pos Kamling Aktif', 8], ['Kelompok Tani & Petambak', 6], ['Agen Bank Link / BRI Link', 4]] as [$l, $v]) $add('fasilitas', $l, $v, 'unit');
        foreach ([1 => 138, 2 => 166, 3 => 179, 4 => 207, 5 => 166, 6 => 138, 7 => 124, 8 => 110, 9 => 83, 10 => 69] as $d => $v) $add('desil', "Desil $d", $v, 'KK');
        foreach (['Sangat tinggi (desil 1-2)' => 304, 'Tinggi (desil 3-4)' => 386, 'Menengah (desil 5-6)' => 304, 'Rendah (desil 7-8)' => 234, 'Bukan prioritas utama (desil 9-10)' => 152] as $l => $v) $add('prioritas', $l, $v, 'KK');
        $sdgs = ['Desa Tanpa Kemiskinan' => 72.4, 'Desa Tanpa Kelaparan' => 88.1, 'Desa Sehat dan Sejahtera' => 90.2, 'Pendidikan Desa Berkualitas' => 85.0,
            'Keterlibatan Perempuan Desa' => 79.5, 'Desa Layak Air Bersih dan Sanitasi' => 83.3, 'Desa Berenergi Bersih dan Terbarukan' => 70.1, 'Pertumbuhan Ekonomi Desa Merata' => 86.7,
            'Infrastruktur dan Inovasi Desa Sesuai Kebutuhan' => 81.2, 'Desa Tanpa Kesenjangan' => 84.9, 'Kawasan Permukiman Desa Aman dan Nyaman' => 87.8, 'Konsumsi dan Produksi Desa Sadar Lingkungan' => 80.6,
            'Desa Tanggap Perubahan Iklim' => 82.0, 'Desa Peduli Lingkungan Laut' => 89.4, 'Desa Peduli Lingkungan Darat' => 91.0, 'Desa Damai dan Berkeadilan' => 92.3,
            'Kemitraan untuk Pembangunan Desa' => 85.5, 'Kelembagaan Desa Dinamis dan Budaya Desa Adaptif' => 88.9];
        foreach ($sdgs as $l => $v) $add('sdgs', $l, $v);

        // Koordinat perkiraan (dummy) wilayah pesisir utara Kab. Tangerang
        MapPoint::query()->delete();
        foreach ([
            ['Kantor Desa Marga Mulya', 'pemerintahan', -6.0250, 106.5750, 'Gedung Terpadu Lantai 1, pusat pelayanan desa.'],
            ['Balai Desa / Gedung Serbaguna', 'pemerintahan', -6.0262, 106.5768, 'Tempat musyawarah dan kegiatan warga.'],
            ['Pos Polisi Pembantu', 'pemerintahan', -6.0241, 106.5742, 'Pos keamanan lingkungan.'],
            ['SD Negeri Marga Mulya', 'pendidikan', -6.0275, 106.5790, 'Sekolah dasar negeri.'],
            ['PAUD Marga Ceria', 'pendidikan', -6.0231, 106.5730, 'Pendidikan anak usia dini.'],
            ['Puskesmas Pembantu (Dusun Cempaka)', 'kesehatan', -6.0220, 106.5780, 'Pelayanan kesehatan dasar.'],
            ['Posyandu Dusun Mawar', 'kesehatan', -6.0290, 106.5745, 'Layanan ibu dan balita.'],
            ['Pasar Desa Tradisional', 'ekonomi', -6.0258, 106.5722, 'Buka pukul 05.00-10.00.'],
            ['KUD Tani Makmur', 'ekonomi', -6.0268, 106.5712, 'Koperasi Unit Desa.'],
            ['Ekowisata Mangrove Pesisir Utara', 'wisata', -6.0120, 106.5760, 'Edukasi ekosistem mangrove dan penanaman bibit.'],
            ['Edukasi Tambak Bandeng & Udang Windu', 'wisata', -6.0165, 106.5810, 'Wisata edukasi budidaya perikanan, tambak 60 Ha.'],
        ] as [$n, $c, $la, $ln, $d]) MapPoint::create(['name' => $n, 'category' => $c, 'lat' => $la, 'lng' => $ln, 'description' => $d, 'status' => 'disetujui']);
        MapPoint::create(['name' => 'Usulan: Warung Pesisir Bu Tini', 'category' => 'ekonomi', 'lat' => -6.0200, 'lng' => 106.5740, 'description' => 'Menunggu moderasi admin.', 'status' => 'menunggu']);

        /* ---------- APBDes & Bansos ---------- */
        Budget::query()->delete();
        foreach ([
            [2026, 'pendapatan', 'Dana Desa', null, 700000000, 525000000], [2026, 'pendapatan', 'Alokasi Dana Desa', null, 400000000, 300000000], [2026, 'pendapatan', 'Pendapatan Asli Desa & Lainnya', null, 100000000, 75000000],
            [2026, 'belanja', 'Pembangunan desa', 'Jalan & drainase', 600000000, 450000000], [2026, 'belanja', 'Pemberdayaan warga', 'UMKM & pelatihan', 360000000, 270000000],
            [2026, 'belanja', 'Kesejahteraan sosial', 'BLT & layanan kesehatan', 240000000, 180000000],
            [2025, 'pendapatan', 'Dana Desa', null, 650000000, 650000000], [2025, 'belanja', 'Pembangunan desa', 'Jalan & drainase', 520000000, 520000000],
            [2025, 'belanja', 'Pemberdayaan warga', 'UMKM & pelatihan', 300000000, 300000000], [2025, 'belanja', 'Kesejahteraan sosial', 'BLT & layanan kesehatan', 200000000, 200000000],
        ] as [$y, $t, $d, $n, $p, $r]) Budget::create(['year' => $y, 'type' => $t, 'description' => $d, 'note' => $n, 'planned' => $p, 'realized' => $r]);

        AidProgram::query()->delete();
        foreach ([
            ['BLT Dana Desa', 'Triwulan I–IV 2025', 48, 300000, 'Bantuan langsung tunai bagi keluarga miskin ekstrem.'],
            ['Program Keluarga Harapan (PKH)', 'Tahap 1–4 2025', 112, 750000, 'Bantuan bagi keluarga penerima manfaat terdaftar.'],
            ['Bantuan Pangan Non Tunai', 'Bulanan 2025', 205, 200000, 'Bantuan sembako bagi keluarga kurang mampu.'],
            ['Bantuan Lansia & Disabilitas', 'Semester 1 2025', 36, 500000, 'Santunan bagi lansia dan penyandang disabilitas.'],
        ] as [$n, $p, $r, $a, $d]) AidProgram::create(['name' => $n, 'period' => $p, 'recipients' => $r, 'amount_per_recipient' => $a, 'description' => $d]);

        /* ---------- Berita, agenda, kontak darurat ---------- */
        News::query()->delete();
        foreach ([
            ['Gebrakan Baru Desa Marga Mulya: Layanan Digital DesaKita Resmi Diluncurkan', 'berita', 'Warga kini dapat mengajukan surat, melapor, dan memantau data desa dalam satu pintu.', "Pemerintah Desa Marga Mulya meluncurkan DesaKita, portal informasi dan pelayanan terpadu. Melalui satu pintu, warga dapat melihat infografis desa, transparansi dana desa, berita, potensi wisata dan UMKM, serta mengajukan surat dan pengaduan secara daring.\n\nPerangkat desa membuatkan akun warga dan memverifikasi data warga minimal setahun sekali.", 1],
            ['Gotong Royong untuk Lingkungan Desa yang Lebih Bersih', 'berita', 'Warga empat dusun membersihkan saluran air dan area pesisir.', "Warga Dusun Mawar, Melati, Kenanga, dan Cempaka bergotong royong membersihkan selokan, tepi tambak, dan area pesisir. Kegiatan ini juga menjadi persiapan menghadapi musim hujan dan pasang air laut.", 3],
            ['Informasi Layanan Administrasi Desa: Surat Kini Bisa Diajukan Daring', 'pengumuman', 'Ajukan surat keterangan dari rumah, pantau statusnya, dan ambil surat bertanda QR.', "Pengajuan surat kini dapat dilakukan lewat menu Pelayanan. Admin desa akan memverifikasi berkas, lalu Kepala Desa menerbitkan surat dengan tanda tangan elektronik dan QR Code.", 4],
            ['Ruang Aspirasi untuk Warga Marga Mulya', 'pengumuman', 'Sampaikan saran dan keluhan melalui menu Pengaduan dan Survei Kepuasan.', "Pemerintah desa membuka kanal pengaduan dan survei kepuasan warga untuk memperbaiki kualitas layanan. Setiap aduan mendapat nomor tiket dan dapat dipantau progresnya.", 6],
            ['Waspada Pasang Air Laut dan Cuaca Ekstrem di Wilayah Pesisir', 'bencana', 'Warga pesisir diimbau memantau tinggi air dan mengamankan perahu serta peralatan tambak.', "Wilayah pesisir utara berpotensi mengalami pasang air laut dan hujan lebat. Warga diimbau:\n\n1. Memantau informasi dari Satgas Bencana Desa.\n2. Mengamankan perahu, jaring, dan peralatan tambak.\n3. Menyiapkan tas siaga berisi dokumen penting dan obat.\n4. Menghubungi nomor darurat bila terjadi genangan.", 2],
            ['Posyandu Aktif di Empat Dusun: Cek Stunting dan Imunisasi Rutin', 'berita', 'Delapan posyandu melayani penimbangan balita, imunisasi, dan konsultasi gizi.', "Delapan posyandu aktif (dua di tiap dusun) melayani penimbangan, imunisasi, dan konsultasi gizi. Warga diimbau membawa buku KIA dan hadir sesuai jadwal dusun masing-masing.", 8],
            ['Pelatihan Pemasaran Digital untuk Pelaku UMKM Olahan Laut', 'berita', 'Pengrajin kerupuk, presto bandeng, dan terasi belajar memasarkan produk secara daring.', "Pelaku UMKM mengikuti pelatihan foto produk, penulisan deskripsi, dan strategi harga. Produk unggulan desa seperti kerupuk ikan dan udang, bandeng presto, serta terasi udang rebon siap menjangkau pasar lebih luas.", 10],
        ] as [$t, $c, $e, $b, $d]) News::create(['title' => $t, 'slug' => Str::slug($t).'-'.Str::lower(Str::random(4)), 'category' => $c, 'excerpt' => $e, 'body' => $b, 'is_published' => true, 'published_at' => now()->subDays($d)]);

        Event::query()->delete();
        foreach ([
            [2, 'Posyandu Dusun Mawar & Melati', 'Pos Posyandu Dusun Mawar', '08.00 WIB', 'posyandu', 'Bu Siti (0812-3456-0201)'],
            [4, 'Posyandu Dusun Kenanga & Cempaka', 'Pustu Dusun Cempaka', '08.00 WIB', 'posyandu', 'Bidan Desa (0812-3456-0202)'],
            [6, 'Rapat Koordinasi RT/RW', 'Balai Desa', '19.30 WIB', 'rapat', 'Sekretaris Desa (0812-3456-0203)'],
            [9, 'Kerja Bakti Bersih Pesisir', 'Pesisir Dusun Melati', '07.00 WIB', 'gotong-royong', 'Ketua Karang Taruna Marga Muda (0812-3456-0204)'],
            [14, 'Pelatihan Pemasaran Digital UMKM', 'Balai Desa', '09.00 WIB', 'kegiatan', 'Kasi Kesejahteraan (0812-3456-0205)'],
            [20, 'Musyawarah Perencanaan Pembangunan', 'Balai Desa', '09.00 WIB', 'rapat', 'Kepala Desa (0812-3456-0206)'],
            [25, 'Penanaman Mangrove Bersama', 'Ekowisata Mangrove Pesisir Utara', '07.30 WIB', 'kegiatan', 'KTNA (0812-3456-0207)'],
            [30, 'Pesta Laut Tahunan (Tradisi Pesisir)', 'Dermaga Desa', '08.00 WIB', 'kegiatan', 'Panitia Desa (0812-3456-0208)'],
        ] as [$d, $t, $l, $w, $ty, $cp]) Event::create(['title' => $t, 'event_date' => now()->startOfDay()->addDays($d), 'location' => $l, 'time' => $w, 'type' => $ty, 'contact_person' => $cp]);

        EmergencyContact::query()->delete();
        foreach ([['Kantor Desa Marga Mulya', '(021) 555-0123', 'Sen - Sab 08.00 - 15.00'], ['Pos Polisi Pembantu', '0812-3456-0110', 'Keamanan lingkungan'], ['Pemadam Kebakaran Terdekat', '113', 'Kebakaran & penyelamatan'],
            ['Satgas Bencana Desa', '0812-3456-0111', '24 jam'], ['Puskesmas Pembantu', '0812-3456-0119', 'Layanan kesehatan'],
            ['Ketua RW 01', '0812-3456-0301', 'Dusun Mawar'], ['Ketua RW 04', '0812-3456-0304', 'Dusun Melati'], ['Ketua RW 07', '0812-3456-0307', 'Dusun Kenanga'], ['Ketua RW 10', '0812-3456-0310', 'Dusun Cempaka']] as $i => [$n, $p, $no]) EmergencyContact::create(['name' => $n, 'phone' => $p, 'note' => $no, 'sort_order' => $i]);

        /* ---------- Galpot ---------- */
        Showcase::query()->delete();
        foreach ([
            ['wisata', 'Ekowisata Mangrove Pesisir Utara', 'Rintisan wisata edukasi ekosistem mangrove, konservasi pesisir, dan penanaman bibit mangrove bersama warga.', 'Paket edukasi Rp 35.000/orang', 'Pokdarwis Marga Mulya', '0812-3456-7001', 'Pesisir utara, Dusun Melati', 'tersedia', null],
            ['wisata', 'Edukasi Tambak Bandeng & Udang Windu', 'Kenali proses budidaya perikanan air payau di tambak seluas 60 Ha: tebar benih, pakan, hingga panen.', 'Paket keluarga Rp 150.000', 'Kelompok Petambak', '0812-3456-7002', 'Area tambak, Dusun Kenanga', 'tersedia', null],
            ['wisata', 'Paket Liburan Desa 2 Hari 1 Malam', 'Homestay warga, tur mangrove, edukasi tambak, dan makan malam hidangan laut lokal.', 'Rp 450.000/orang', 'Pokdarwis Marga Mulya', '0812-3456-7003', 'Marga Mulya', 'pre-order', null],
            ['umkm', 'Kerupuk Udang & Ikan Asli Marga Mulya', 'Kerupuk udang dan ikan renyah tanpa pengawet, diproduksi kelompok ibu-ibu PKK.', 'Rp 25.000 / 250 g', 'Kelompok PKK Marga Mulya', '0812-3456-7011', 'Dusun Mawar', 'tersedia', null],
            ['umkm', 'Bandeng Presto & Otak-Otak Beku', 'Olahan ikan bandeng presto (duri lunak) dan otak-otak ikan beku siap kukus/bakar.', 'Rp 45.000 / ekor presto', 'Ibu Rohimah', '0812-3456-7012', 'Dusun Melati', 'tersedia', null],
            ['umkm', 'Terasi Udang Rebon Asli Pesisir', 'Terasi udang rebon fermentasi alami dengan aroma kuat dan tekstur padat.', 'Rp 18.000 / 200 g', 'Bapak Sarmin', '0812-3456-7013', 'Dusun Kenanga', 'pre-order', null],
            ['umkm', 'Anyaman Bambu & Alat Tangkap Tradisional', 'Keranjang, tikar bambu, bubu, dan alat tangkap ikan tradisional buatan pengrajin desa.', 'Mulai Rp 35.000', 'Kelompok Pengrajin Cempaka', '0812-3456-7014', 'Dusun Cempaka', 'tersedia', null],
            ['supplier', 'Gapoktan "Mulia Tani"', 'Pemasok gabah kering ±650 ton per musim dari 130 Ha sawah.', 'Harga mengikuti pasar gabah', 'Gapoktan Mulia Tani', '0812-3456-7021', 'Dusun Melati', 'tersedia', 'Min. 500 kg'],
            ['supplier', 'Kelompok Petambak Bandeng', 'Bandeng segar hasil panen tambak payau, tersedia ukuran konsumsi dan umpan.', 'Rp 28.000 / kg', 'Kelompok Petambak', '0812-3456-7022', 'Dusun Kenanga', 'tersedia', 'Min. 20 kg'],
            ['supplier', 'Petambak Udang Windu', 'Udang windu segar kualitas ekspor lokal, panen berkala.', 'Rp 95.000 / kg', 'Kelompok Petambak', '0812-3456-7023', 'Dusun Kenanga', 'pre-order', 'Min. 10 kg'],
            ['galeri', 'Gotong Royong Bersih Pesisir', 'Dokumentasi kerja bakti warga empat dusun.', null, null, null, null, 'tersedia', null],
            ['galeri', 'Panen Raya Padi', 'Suasana panen padi kelompok tani desa.', null, null, null, null, 'tersedia', null],
            ['galeri', 'Pesta Laut Tahunan', 'Tradisi tahunan masyarakat pesisir yang melibatkan nelayan dan warga desa.', null, null, null, null, 'tersedia', null],
        ] as [$t, $n, $d, $p, $pr, $c, $a, $av, $mo]) Showcase::create(['type' => $t, 'name' => $n, 'description' => $d, 'price' => $p, 'producer' => $pr, 'contact' => $c, 'address' => $a, 'availability' => $av, 'min_order' => $mo, 'status' => 'disetujui']);
        Showcase::create(['type' => 'umkm', 'name' => 'Usulan: Keripik Pisang Pesisir', 'description' => 'Menunggu moderasi admin.', 'status' => 'menunggu', 'contact' => '0812-3456-7099']);

        CropInfo::query()->delete();
        foreach ([
            ['Padi (sawah irigasi & tadah hujan)', 'Nov - Des & Apr - Mei', 'Mar - Apr & Agu - Sep', '130 Ha', 'Hasil ±650 ton gabah kering per musim.'],
            ['Bandeng (tambak payau)', 'Sepanjang tahun (tebar bertahap)', '4-5 bulan setelah tebar', '60 Ha', 'Bersama udang windu: ±120 ton per tahun.'],
            ['Udang Windu (tambak payau)', 'Mar - Mei', 'Jul - Sep', '60 Ha', 'Pantau salinitas dan kualitas air.'],
            ['Palawija & Sayuran', 'Mei - Jun', 'Agu - Sep', '45 Ha', 'Perkebunan / lahan terbuka; ditanam setelah panen padi.'],
        ] as [$c, $t, $h, $a, $n]) CropInfo::create(['commodity' => $c, 'planting_period' => $t, 'harvest_period' => $h, 'area' => $a, 'note' => $n]);

        /* ---------- Si Deka (FAQ) ---------- */
        Faq::query()->delete();
        foreach ([
            ['Bagaimana cara mengurus surat keterangan?', "1) Masuk ke menu Pelayanan dengan akun warga.\n2) Pilih E-Surat, isi jenis surat dan keperluan.\n3) Admin desa memverifikasi, lalu Kepala Desa menyetujui dengan tanda tangan elektronik.\n4) Surat terbit dilengkapi QR Code untuk verifikasi.", 'surat,e-surat,domisili,keterangan,urus'],
            ['Bagaimana cara mendapatkan akun warga?', 'Akun warga dibuat oleh perangkat desa. Datang ke kantor desa dengan membawa KTP/KK, lalu Anda akan menerima NIK terdaftar dan kata sandi awal untuk diaktifkan.', 'akun,daftar,aktivasi,login,masuk'],
            ['Jam pelayanan kantor desa?', 'Kantor desa melayani Senin–Sabtu pukul 08.00–15.00 WIB. Pengajuan e-surat dan pengaduan dapat dikirim kapan saja.', 'jam,buka,pelayanan,kantor,waktu'],
            ['Bagaimana cara menyampaikan pengaduan?', 'Masuk ke menu Pelayanan → Pengaduan, isi kategori, judul, dan uraian. Anda akan mendapat nomor tiket dan dapat memantau statusnya (Diterima, Diproses, Selesai).', 'aduan,pengaduan,lapor,komplain,keluhan'],
            ['Apa saja syarat surat keterangan tidak mampu?', 'Siapkan fotokopi KTP & KK, surat pengantar RT/RW, dan keterangan keperluan. Pengajuan dilakukan melalui e-surat, berkas asli dibawa saat pengambilan bila diminta.', 'sktm,tidak mampu,syarat'],
            ['Apa nomor darurat desa?', 'Satgas Bencana Desa 0812-3456-0111 (24 jam), Pos Polisi Pembantu 0812-3456-0110, dan Pemadam Kebakaran 113. Daftar lengkap termasuk kontak Ketua RW ada di halaman Berita Desa.', 'darurat,bencana,ambulans,kebakaran,telepon'],
            ['Bagaimana cara berpartisipasi dalam voting?', 'Masuk dengan akun warga, buka Pelayanan → Voting & Survei, lalu pilih jawaban Anda. Setiap warga hanya dapat memberikan satu suara per topik.', 'voting,survei,suara,polling'],
        ] as [$q, $a, $k]) Faq::create(['question' => $q, 'answer' => $a, 'keywords' => $k]);

        /* ---------- Voting ---------- */
        Poll::query()->delete();
        $p1 = Poll::create(['question' => 'Prioritas pembangunan desa tahun 2026', 'description' => 'Pilih satu prioritas yang paling dibutuhkan.', 'options' => "Perbaikan jalan lingkungan\nNormalisasi saluran irigasi\nPenerangan jalan umum\nPengembangan wisata embung", 'is_open' => true]);
        Poll::create(['question' => 'Survei kepuasan pelayanan administrasi desa', 'description' => 'Seberapa puas Anda dengan layanan desa?', 'options' => "Sangat puas\nPuas\nCukup\nKurang puas", 'is_open' => true]);
        PollVote::create(['poll_id' => $p1->id, 'user_id' => $w1->id, 'option_index' => 0]);

        /* ---------- Contoh transaksi warga ---------- */
        Complaint::query()->delete();
        Complaint::create(['user_id' => $w1->id, 'ticket' => 'ADU-DEMO-0001', 'category' => 'Infrastruktur & Jalan', 'title' => 'Jalan berlubang di depan SD', 'body' => 'Terdapat lubang cukup dalam di jalan depan SD Negeri Marga Mulya 1, membahayakan pengendara.', 'location' => 'Depan SDN Marga Mulya 1', 'status' => 'diproses', 'assigned_to' => 'Joko Widodo', 'progress_note' => 'Survei lokasi dilakukan, material diajukan.']);
        Letter::query()->delete();
        Letter::create(['user_id' => $w1->id, 'ticket' => 'SRT-DEMO-0001', 'type' => 'Surat Keterangan Domisili', 'purpose' => 'Untuk persyaratan pendaftaran sekolah anak.', 'status' => 'diajukan']);
        Letter::create(['user_id' => $w1->id, 'ticket' => 'SRT-DEMO-0002', 'type' => 'Surat Keterangan Usaha', 'purpose' => 'Untuk pengajuan KUR usaha warung.', 'status' => 'diverifikasi']);

        \App\Models\ContactMessage::query()->delete();
        \App\Models\ContactMessage::create(['name' => 'Rudi Hartono', 'email' => 'rudi@example.com', 'subject' => 'Tanya jadwal posyandu', 'message' => 'Selamat siang, apakah posyandu bulan ini tetap dilaksanakan hari Rabu?']);
    }
}
