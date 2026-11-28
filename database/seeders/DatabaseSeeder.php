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
        User::updateOrCreate(['email' => 'superadmin@desakita.id'], ['name' => 'Budi Santoso, S.Sos', 'role' => 'super_admin', 'password' => 'password123', 'is_active' => true]);
        User::updateOrCreate(['email' => 'admin@desakita.id'], ['name' => 'Siti Aminah', 'role' => 'admin', 'password' => 'password123', 'is_active' => true]);
        $w1 = User::updateOrCreate(['nik' => '3215010101900001'], ['name' => 'Agus Prasetyo', 'role' => 'warga', 'phone' => '081234567801', 'password' => 'warga1234', 'must_change_password' => false]);
        $w2 = User::updateOrCreate(['nik' => '3215010202920002'], ['name' => 'Dewi Lestari', 'role' => 'warga', 'phone' => '081234567802', 'password' => 'warga1234', 'must_change_password' => true]);

        /* ---------- Pengaturan / profil ---------- */
        $settings = [
            'village_name' => 'Desa Marga Mulya', 'tagline' => 'Maju, Mandiri, dan Sejahtera Bersama',
            'district' => 'Kecamatan Marga Jaya', 'regency' => 'Kabupaten Contoh', 'province' => 'Jawa Barat', 'postal_code' => '41361',
            'hero_text' => 'Portal resmi informasi dan pelayanan Desa Marga Mulya. Temukan kabar terbaru, data desa yang transparan, potensi wisata dan UMKM, serta layanan surat dan pengaduan secara daring.',
            'history' => "Desa Marga Mulya dibentuk dari penggabungan beberapa kampung di tepi persawahan yang dahulu dikenal sebagai wilayah penghasil padi dan palawija. Nama \"Marga Mulya\" bermakna jalan menuju kemuliaan, mencerminkan harapan warga untuk hidup rukun, sejahtera, dan bermartabat.\n\nSeiring waktu, desa berkembang dengan pertanian, usaha rumahan, dan wisata alam yang dikelola warga. Kini pemerintah desa mengembangkan layanan digital agar informasi dan pelayanan dapat diakses semua warga dengan mudah.",
            'vision' => 'Terwujudnya Desa Marga Mulya yang maju, mandiri, transparan, dan sejahtera melalui tata kelola pemerintahan yang baik dan pemberdayaan potensi warga.',
            'mission' => "Meningkatkan kualitas pelayanan publik yang cepat, mudah, dan transparan berbasis digital.\nMengembangkan ekonomi desa melalui pertanian, UMKM, dan wisata berbasis masyarakat.\nMeningkatkan kualitas infrastruktur, kesehatan, dan pendidikan warga.\nMenjaga kelestarian lingkungan dan kesiapsiagaan menghadapi bencana.\nMemperkuat partisipasi dan gotong royong seluruh warga dalam pembangunan.",
            'address' => 'Jl. Raya Marga Mulya No. 1, Desa Marga Mulya, Kec. Marga Jaya',
            'phone' => '(0267) 555-0123', 'whatsapp' => '0812-3456-7890', 'email' => 'info@margamulya.desa.id',
            'office_hours' => 'Senin–Jumat, 08.00–15.00 WIB', 'map_lat' => '-6.3200', 'map_lng' => '107.3000',
            'instagram' => '@desa.margamulya', 'youtube' => 'Desa Marga Mulya TV',
            'alert_active' => '0', 'alert_message' => 'Curah hujan tinggi. Warga di bantaran sungai diimbau waspada dan mengikuti arahan petugas desa.',
            'normal_status' => 'Cuaca cerah berawan · Kondisi desa aman',
        ];
        foreach ($settings as $k => $v) Setting::put($k, $v);

        /* ---------- Aparatur ---------- */
        foreach ([
            ['Budi Santoso, S.Sos', 'Kepala Desa', 1], ['Hj. Rina Marlina', 'Sekretaris Desa', 2], ['Dedi Kurniawan', 'Kaur Keuangan', 3],
            ['Siti Aminah', 'Kaur Umum & Perencanaan', 4], ['Joko Widodo', 'Kasi Pemerintahan', 5], ['Ahmad Fauzi', 'Kasi Kesejahteraan', 6],
            ['Lilis Suryani', 'Kasi Pelayanan', 7], ['Yusuf Hidayat', 'Kepala Dusun I', 8],
        ] as [$n, $p, $o]) Official::updateOrCreate(['name' => $n], ['position' => $p, 'sort_order' => $o, 'is_active' => true, 'last_active_at' => now()->subHours($o * 3)]);

        /* ---------- Infografis ---------- */
        Statistic::query()->delete();
        $rows = [
            ['wilayah', 'Luas Wilayah', 845.5, 'ha'], ['wilayah', 'Jumlah Dusun', 4, null], ['wilayah', 'Jumlah RW', 9, null], ['wilayah', 'Jumlah RT', 27, null],
            ['penduduk', 'Total Penduduk', 6842, 'jiwa'], ['penduduk', 'Kepala Keluarga', 2013, 'KK'], ['penduduk', 'Laki-laki', 3480, 'jiwa'], ['penduduk', 'Perempuan', 3362, 'jiwa'],
            ['pekerjaan', 'Petani', 1850, null], ['pekerjaan', 'Buruh', 1320, null], ['pekerjaan', 'Pedagang / Wirausaha', 840, null], ['pekerjaan', 'Pegawai / PNS', 310, null],
            ['pekerjaan', 'Pelajar / Mahasiswa', 1560, null], ['pekerjaan', 'Lainnya', 962, null],
            ['sdgs', 'Desa Tanpa Kemiskinan', 62.4, null], ['sdgs', 'Desa Tanpa Kelaparan', 71.8, null], ['sdgs', 'Desa Sehat & Sejahtera', 78.2, null],
            ['sdgs', 'Pendidikan Desa Berkualitas', 74.5, null], ['sdgs', 'Air Bersih & Sanitasi', 69.3, null], ['sdgs', 'Desa Peduli Lingkungan', 66.0, null],
        ];
        foreach ($rows as $i => [$c, $l, $v, $u]) Statistic::create(['category' => $c, 'label' => $l, 'value' => $v, 'unit' => $u, 'sort_order' => $i]);

        MapPoint::query()->delete();
        foreach ([
            ['Kantor Desa Marga Mulya', 'pemerintahan', -6.3200, 107.3000, 'Pusat pemerintahan dan pelayanan desa.'],
            ['SD Negeri Marga Mulya 1', 'pendidikan', -6.3225, 107.3032, 'Sekolah dasar negeri.'],
            ['Puskesmas Pembantu', 'kesehatan', -6.3178, 107.2965, 'Pelayanan kesehatan dasar & Posyandu.'],
            ['Pasar Desa', 'ekonomi', -6.3210, 107.3055, 'Pasar tradisional buka setiap hari.'],
            ['Embung Wisata Marga Asri', 'wisata', -6.3290, 107.2940, 'Embung dengan taman dan area pancing.'],
            ['Balai Pertemuan Warga', 'fasilitas', -6.3165, 107.3010, 'Tempat musyawarah dan kegiatan warga.'],
        ] as [$n, $c, $la, $ln, $d]) MapPoint::create(['name' => $n, 'category' => $c, 'lat' => $la, 'lng' => $ln, 'description' => $d, 'status' => 'disetujui']);
        MapPoint::create(['name' => 'Usulan: Pos Ronda RT 05', 'category' => 'fasilitas', 'lat' => -6.3188, 'lng' => 107.2990, 'description' => 'Menunggu moderasi admin.', 'status' => 'menunggu']);

        /* ---------- APBDes & Bansos ---------- */
        Budget::query()->delete();
        foreach ([
            ['pendapatan', 'Dana Desa', 920000000, 780000000], ['pendapatan', 'Alokasi Dana Desa', 610000000, 540000000],
            ['pendapatan', 'Bagi Hasil Pajak & Retribusi', 150000000, 96000000], ['pendapatan', 'Pendapatan Asli Desa', 85000000, 61000000],
            ['belanja', 'Penyelenggaraan Pemerintahan', 520000000, 455000000], ['belanja', 'Pembangunan Desa', 880000000, 690000000],
            ['belanja', 'Pembinaan Kemasyarakatan', 190000000, 150000000], ['belanja', 'Pemberdayaan Masyarakat', 240000000, 175000000],
            ['belanja', 'Penanggulangan Bencana & Darurat', 60000000, 22000000],
        ] as [$t, $d, $p, $r]) Budget::create(['year' => 2025, 'type' => $t, 'description' => $d, 'planned' => $p, 'realized' => $r]);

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
            ['Musyawarah Desa Bahas Rencana Pembangunan 2026', 'berita', 'Warga dan perangkat desa menyepakati prioritas pembangunan jalan lingkungan dan saluran air.', "Pemerintah Desa Marga Mulya menggelar Musyawarah Desa (Musdes) di Balai Pertemuan Warga yang dihadiri tokoh masyarakat, perwakilan RT/RW, dan kelompok tani.\n\nDalam forum tersebut disepakati prioritas pembangunan tahun 2026, yaitu perbaikan jalan lingkungan, normalisasi saluran irigasi, dan penambahan lampu penerangan jalan.\n\nKepala Desa mengajak seluruh warga ikut mengawasi pelaksanaan pembangunan agar tepat sasaran.", 2],
            ['Posyandu Balita dan Lansia Digelar Rutin Tiap Bulan', 'berita', 'Layanan penimbangan, imunisasi, dan pemeriksaan kesehatan gratis untuk warga.', "Posyandu Desa Marga Mulya kembali menyelenggarakan pemeriksaan kesehatan bagi balita dan lansia. Kegiatan meliputi penimbangan, pengukuran tinggi badan, imunisasi, serta pemeriksaan tekanan darah.\n\nWarga diimbau membawa buku KIA/KMS dan hadir tepat waktu.", 5],
            ['Waspada Cuaca Ekstrem: Imbauan Kesiapsiagaan Warga', 'bencana', 'Hujan lebat disertai angin diprakirakan terjadi sepekan ke depan. Berikut langkah antisipasi.', "BMKG memprakirakan hujan dengan intensitas sedang hingga lebat pada pekan ini. Warga diimbau:\n\n1. Membersihkan saluran air dan selokan di lingkungan masing-masing.\n2. Menyiapkan tas siaga berisi dokumen penting, obat, dan senter.\n3. Menghindari area bantaran sungai saat hujan deras.\n4. Menghubungi Satgas Desa di nomor darurat bila terjadi genangan atau pohon tumbang.", 1],
            ['Pelatihan Digital Marketing untuk Pelaku UMKM Desa', 'berita', 'Puluhan pelaku UMKM belajar memasarkan produk lewat media sosial dan marketplace.', "Pemerintah desa bersama pendamping UMKM mengadakan pelatihan pemasaran digital. Peserta belajar memotret produk, menulis deskripsi, dan membuka toko daring.\n\nProduk unggulan desa seperti keripik singkong, beras organik, dan anyaman bambu siap menjangkau pasar yang lebih luas.", 9],
            ['Pengumuman: Jadwal Pelayanan Administrasi Selama Libur Panjang', 'pengumuman', 'Kantor desa tetap melayani kebutuhan mendesak dan pengajuan e-surat daring.', "Selama libur panjang, pelayanan tatap muka di kantor desa dibatasi. Warga tetap dapat mengajukan surat melalui menu Pelayanan di situs ini, dan akan diproses pada hari kerja berikutnya.", 12],
            ['Kerja Bakti Massal Bersihkan Embung Marga Asri', 'berita', 'Ratusan warga bergotong royong membersihkan embung dan menanam pohon peneduh.', "Gotong royong dilaksanakan oleh warga empat dusun. Selain membersihkan sampah dan eceng gondok, warga menanam 200 bibit pohon di sekitar embung untuk menjaga kelestarian lingkungan.", 15],
        ] as [$t, $c, $e, $b, $d]) News::create(['title' => $t, 'slug' => Str::slug($t).'-'.Str::lower(Str::random(4)), 'category' => $c, 'excerpt' => $e, 'body' => $b, 'is_published' => true, 'published_at' => now()->subDays($d)]);

        Event::query()->delete();
        foreach ([
            [3, 'Posyandu Balita & Lansia', 'Balai Pertemuan Warga', '08.00 WIB', 'posyandu'], [6, 'Rapat Koordinasi RT/RW', 'Kantor Desa', '19.30 WIB', 'rapat'],
            [10, 'Kerja Bakti Lingkungan Dusun II', 'Dusun II', '07.00 WIB', 'gotong-royong'], [14, 'Pelatihan Kelompok Tani', 'Saung Tani', '09.00 WIB', 'kegiatan'],
            [20, 'Musyawarah Perencanaan Pembangunan', 'Balai Desa', '09.00 WIB', 'rapat'], [25, 'Bazar UMKM Desa', 'Lapangan Desa', '08.00 WIB', 'kegiatan'],
        ] as [$d, $t, $l, $w, $ty]) Event::create(['title' => $t, 'event_date' => now()->startOfDay()->addDays($d), 'location' => $l, 'time' => $w, 'type' => $ty, 'description' => null]);

        EmergencyContact::query()->delete();
        foreach ([['Satgas Bencana Desa', '0812-3456-0110', '24 jam'], ['Ambulans Desa', '0812-3456-0119', 'Pelayanan kesehatan darurat'], ['Polsek Setempat', '110', 'Layanan kepolisian'], ['Pemadam Kebakaran', '113', 'Kebakaran & penyelamatan'], ['Puskesmas', '(0267) 555-0188', 'Layanan kesehatan']] as $i => [$n, $p, $no]) EmergencyContact::create(['name' => $n, 'phone' => $p, 'note' => $no, 'sort_order' => $i]);

        /* ---------- Galpot ---------- */
        Showcase::query()->delete();
        foreach ([
            ['wisata', 'Embung Wisata Marga Asri', 'Embung dengan taman, gazebo, dan area pancing keluarga. Spot favorit melihat matahari terbit.', 'Tiket Rp 5.000', null, 'Dusun III, Marga Mulya'],
            ['wisata', 'Saung Tani & Edukasi Sawah', 'Wisata edukasi menanam padi, membajak sawah, dan menangkap ikan bersama petani.', 'Paket Rp 25.000/orang', '0812-3456-7001', 'Dusun I, Marga Mulya'],
            ['wisata', 'Jalur Sepeda Pematang', 'Jalur gowes sepanjang 8 km menembus hamparan sawah dan kebun.', 'Gratis', null, 'Dusun II – IV'],
            ['umkm', 'Keripik Singkong Bu Rina', 'Keripik singkong renyah aneka rasa, tanpa pengawet.', 'Rp 15.000 / bungkus', '0812-3456-7011', 'RT 03/RW 02'],
            ['umkm', 'Beras Organik Tani Makmur', 'Beras pandan wangi organik hasil kelompok tani desa.', 'Rp 16.000 / kg', '0812-3456-7012', 'RT 01/RW 01'],
            ['umkm', 'Anyaman Bambu Kreasi Mulya', 'Keranjang, tampah, dan hiasan dinding dari bambu.', 'Mulai Rp 20.000', '0812-3456-7013', 'RT 05/RW 03'],
            ['supplier', 'Kelompok Tani Subur Jaya', 'Pemasok gabah, jagung, dan sayuran segar untuk pasar dan katering.', 'Harga sesuai pasar', '0812-3456-7021', 'Dusun I'],
            ['supplier', 'Peternak Ayam Sejahtera', 'Pemasok telur dan ayam potong secara rutin.', 'Rp 28.000 / kg telur', '0812-3456-7022', 'Dusun IV'],
            ['galeri', 'Gotong Royong Membersihkan Embung', 'Dokumentasi kerja bakti warga empat dusun.', null, null, null],
            ['galeri', 'Panen Raya Padi', 'Suasana panen raya kelompok tani desa.', null, null, null],
            ['galeri', 'Posyandu Ceria', 'Kegiatan posyandu balita dan lansia.', null, null, null],
        ] as [$t, $n, $d, $p, $c, $a]) Showcase::create(['type' => $t, 'name' => $n, 'description' => $d, 'price' => $p, 'contact' => $c, 'address' => $a, 'status' => 'disetujui']);
        Showcase::create(['type' => 'umkm', 'name' => 'Usulan: Kedai Kopi Pematang', 'description' => 'Menunggu moderasi admin.', 'status' => 'menunggu', 'contact' => '0812-3456-7099']);

        CropInfo::query()->delete();
        foreach ([
            ['Padi', 'Nov – Des & Apr – Mei', 'Mar – Apr & Agu – Sep', '420 ha', 'Gunakan varietas tahan wereng; atur jadwal irigasi.'],
            ['Jagung', 'Mei – Jun', 'Agu – Sep', '85 ha', 'Ditanam setelah panen padi musim hujan.'],
            ['Cabai Rawit', 'Mar – Apr', 'Jun – Agu', '22 ha', 'Perhatikan hama patek saat musim hujan.'],
            ['Kangkung & Bayam', 'Sepanjang tahun', '25–30 hari setelah tanam', '12 ha', 'Cocok untuk lahan pekarangan.'],
            ['Singkong', 'Okt – Nov', 'Jul – Agu', '60 ha', 'Bahan baku olahan keripik UMKM.'],
        ] as [$c, $t, $h, $a, $n]) CropInfo::create(['commodity' => $c, 'planting_period' => $t, 'harvest_period' => $h, 'area' => $a, 'note' => $n]);

        /* ---------- Si Deka (FAQ) ---------- */
        Faq::query()->delete();
        foreach ([
            ['Bagaimana cara mengurus surat keterangan?', "1) Masuk ke menu Pelayanan dengan akun warga.\n2) Pilih E-Surat, isi jenis surat dan keperluan.\n3) Admin desa memverifikasi, lalu Kepala Desa menyetujui dengan tanda tangan elektronik.\n4) Surat terbit dilengkapi QR Code untuk verifikasi.", 'surat,e-surat,domisili,keterangan,urus'],
            ['Bagaimana cara mendapatkan akun warga?', 'Akun warga dibuat oleh perangkat desa. Datang ke kantor desa dengan membawa KTP/KK, lalu Anda akan menerima NIK terdaftar dan kata sandi awal untuk diaktifkan.', 'akun,daftar,aktivasi,login,masuk'],
            ['Jam pelayanan kantor desa?', 'Kantor desa melayani Senin–Jumat pukul 08.00–15.00 WIB. Pengajuan e-surat dan pengaduan dapat dikirim kapan saja.', 'jam,buka,pelayanan,kantor,waktu'],
            ['Bagaimana cara menyampaikan pengaduan?', 'Masuk ke menu Pelayanan → Pengaduan, isi kategori, judul, dan uraian. Anda akan mendapat nomor tiket dan dapat memantau statusnya (Diterima, Diproses, Selesai).', 'aduan,pengaduan,lapor,komplain,keluhan'],
            ['Apa saja syarat surat keterangan tidak mampu?', 'Siapkan fotokopi KTP & KK, surat pengantar RT/RW, dan keterangan keperluan. Pengajuan dilakukan melalui e-surat, berkas asli dibawa saat pengambilan bila diminta.', 'sktm,tidak mampu,syarat'],
            ['Apa nomor darurat desa?', 'Satgas Bencana Desa 0812-3456-0110 (24 jam) dan Ambulans Desa 0812-3456-0119. Daftar lengkap ada di halaman Informasi Desa.', 'darurat,bencana,ambulans,kebakaran,telepon'],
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
