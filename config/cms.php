<?php

/*
 | Definisi resource CMS. Setiap resource otomatis mendapat daftar/tambah/ubah/hapus
 | di /admin/{key}. 'roles' = peran yang boleh mengakses.
 | Tipe field: text, textarea, number, date, select, checkbox, image, password, email
 */
$staff = ['admin', 'super_admin'];
$super = ['super_admin'];

return [

    'groups' => [
        'Profil & Pemerintahan' => ['officials', 'budgets', 'aid_programs', 'statistics'],
        'Informasi Desa'        => ['news', 'events', 'emergency_contacts', 'faqs'],
        'Galpot & Peta'         => ['showcases', 'crop_infos', 'map_points'],
        'Partisipasi Warga'     => ['polls'],
        'Akun'                  => ['warga', 'admins'],
    ],

    'resources' => [

        'officials' => [
            'model' => \App\Models\Official::class, 'title' => 'Struktur Aparatur', 'icon' => 'users', 'roles' => $super,
            'order' => ['sort_order', 'asc'],
            'columns' => ['name' => 'Nama', 'position' => 'Jabatan', 'is_active' => 'Aktif', 'last_active_at' => 'Terakhir Aktif'],
            'fields' => [
                'name' => ['text', 'Nama', 'required' => true],
                'position' => ['text', 'Jabatan', 'required' => true],
                'phone' => ['text', 'Telepon'],
                'photo' => ['image', 'Foto'],
                'sort_order' => ['number', 'Urutan', 'default' => 0],
                'is_active' => ['checkbox', 'Aktif bertugas', 'default' => 1],
            ],
        ],

        'budgets' => [
            'model' => \App\Models\Budget::class, 'title' => 'APBDes', 'icon' => 'wallet', 'roles' => $super,
            'order' => ['year', 'desc'],
            'columns' => ['year' => 'Tahun', 'type' => 'Jenis', 'description' => 'Uraian', 'planned' => 'Anggaran (Rp)', 'realized' => 'Realisasi (Rp)'],
            'fields' => [
                'year' => ['number', 'Tahun', 'required' => true, 'default' => 2025],
                'type' => ['select', 'Jenis', 'required' => true, 'options' => ['pendapatan' => 'Pendapatan', 'belanja' => 'Belanja']],
                'description' => ['text', 'Uraian', 'required' => true],
                'note' => ['text', 'Keterangan singkat (mis. Jalan & drainase)'],
                'planned' => ['number', 'Anggaran (Rp)', 'required' => true],
                'realized' => ['number', 'Realisasi (Rp)', 'required' => true],
            ],
        ],

        'aid_programs' => [
            'model' => \App\Models\AidProgram::class, 'title' => 'Data Bansos', 'icon' => 'heart', 'roles' => $super,
            'columns' => ['name' => 'Program', 'period' => 'Periode', 'recipients' => 'Penerima', 'amount_per_recipient' => 'Nominal/KPM'],
            'fields' => [
                'name' => ['text', 'Nama program', 'required' => true],
                'period' => ['text', 'Periode', 'required' => true],
                'recipients' => ['number', 'Jumlah penerima (KPM)', 'required' => true],
                'amount_per_recipient' => ['number', 'Nominal per penerima (Rp)'],
                'description' => ['textarea', 'Keterangan'],
            ],
        ],

        'statistics' => [
            'model' => \App\Models\Statistic::class, 'title' => 'Data Infografis', 'icon' => 'chart', 'roles' => $super,
            'order' => ['category', 'asc'],
            'columns' => ['category' => 'Kategori', 'year' => 'Tahun', 'label' => 'Label', 'value' => 'Nilai', 'unit' => 'Satuan'],
            'fields' => [
                'category' => ['select', 'Kategori', 'required' => true, 'options' => ['wilayah' => 'Profil Wilayah', 'penduduk' => 'Penduduk', 'lahan' => 'Penggunaan Lahan', 'umur' => 'Kelompok Umur', 'pendidikan' => 'Pendidikan', 'fasilitas' => 'Fasilitas & Layanan', 'desil' => 'Desil Kesejahteraan', 'prioritas' => 'Prioritas Bantuan', 'pekerjaan' => 'Pekerjaan', 'sdgs' => 'Indeks SDGs']],
                'label' => ['text', 'Label', 'required' => true],
                'year' => ['number', 'Tahun (untuk data pekerjaan)'],
                'value' => ['number', 'Nilai', 'required' => true],
                'unit' => ['text', 'Satuan'],
                'sort_order' => ['number', 'Urutan', 'default' => 0],
            ],
        ],

        'news' => [
            'model' => \App\Models\News::class, 'title' => 'Berita Desa', 'icon' => 'news', 'roles' => $staff,
            'order' => ['published_at', 'desc'],
            'columns' => ['title' => 'Judul', 'category' => 'Kategori', 'is_published' => 'Terbit', 'published_at' => 'Tanggal'],
            'fields' => [
                'title' => ['text', 'Judul', 'required' => true],
                'category' => ['select', 'Kategori', 'required' => true, 'options' => ['berita' => 'Berita', 'pengumuman' => 'Pengumuman', 'bencana' => 'Info Bencana']],
                'excerpt' => ['textarea', 'Ringkasan'],
                'body' => ['textarea', 'Isi berita', 'required' => true, 'rows' => 10],
                'image' => ['image', 'Gambar'],
                'published_at' => ['datetime', 'Tanggal terbit'],
                'is_published' => ['checkbox', 'Terbitkan', 'default' => 1],
            ],
        ],

        'events' => [
            'model' => \App\Models\Event::class, 'title' => 'Kalender Agenda', 'icon' => 'cal', 'roles' => $staff,
            'order' => ['event_date', 'desc'],
            'columns' => ['title' => 'Agenda', 'event_date' => 'Tanggal', 'type' => 'Jenis', 'location' => 'Lokasi'],
            'fields' => [
                'title' => ['text', 'Judul agenda', 'required' => true],
                'event_date' => ['date', 'Tanggal', 'required' => true],
                'time' => ['text', 'Waktu (mis. 08.00 WIB)'],
                'location' => ['text', 'Lokasi'],
                'contact_person' => ['text', 'Kontak person (nama & telepon)'],
                'type' => ['select', 'Jenis', 'required' => true, 'options' => ['kegiatan' => 'Kegiatan', 'posyandu' => 'Posyandu', 'rapat' => 'Rapat/Musyawarah', 'gotong-royong' => 'Gotong Royong']],
                'description' => ['textarea', 'Keterangan'],
            ],
        ],

        'emergency_contacts' => [
            'model' => \App\Models\EmergencyContact::class, 'title' => 'Kontak Darurat', 'icon' => 'phone', 'roles' => $staff,
            'order' => ['sort_order', 'asc'],
            'columns' => ['name' => 'Nama', 'phone' => 'Telepon', 'note' => 'Catatan'],
            'fields' => [
                'name' => ['text', 'Nama layanan', 'required' => true],
                'phone' => ['text', 'Telepon', 'required' => true],
                'note' => ['text', 'Catatan'],
                'sort_order' => ['number', 'Urutan', 'default' => 0],
            ],
        ],

        'faqs' => [
            'model' => \App\Models\Faq::class, 'title' => 'Basis Pengetahuan Si Deka', 'icon' => 'bot', 'roles' => $staff,
            'columns' => ['question' => 'Pertanyaan', 'keywords' => 'Kata kunci'],
            'fields' => [
                'question' => ['text', 'Pertanyaan', 'required' => true],
                'answer' => ['textarea', 'Jawaban', 'required' => true, 'rows' => 5],
                'keywords' => ['text', 'Kata kunci (pisahkan koma)'],
            ],
        ],

        'showcases' => [
            'model' => \App\Models\Showcase::class, 'title' => 'Galpot (Wisata, UMKM, Supplier, Galeri)', 'icon' => 'mountain', 'roles' => $staff,
            'columns' => ['type' => 'Jenis', 'name' => 'Nama', 'producer' => 'Produsen', 'availability' => 'Stok', 'status' => 'Status'],
            'fields' => [
                'type' => ['select', 'Jenis', 'required' => true, 'options' => ['wisata' => 'Galeri Wisata', 'umkm' => 'UMKM', 'supplier' => 'Supplier', 'galeri' => 'Galeri Kegiatan']],
                'name' => ['text', 'Nama / judul', 'required' => true],
                'description' => ['textarea', 'Deskripsi'],
                'image' => ['image', 'Foto'],
                'price' => ['text', 'Harga / kisaran'],
                'producer' => ['text', 'Nama produsen / pemilik'],
                'availability' => ['select', 'Status ketersediaan', 'options' => ['tersedia' => 'Tersedia', 'pre-order' => 'Pre-order', 'habis' => 'Habis']],
                'min_order' => ['text', 'Minimal pembelian (supplier)'],
                'contact' => ['text', 'Kontak pemesanan (WA/telepon)'],
                'address' => ['text', 'Alamat / lokasi'],
                'status' => ['select', 'Status moderasi', 'required' => true, 'options' => ['disetujui' => 'Disetujui (tayang)', 'menunggu' => 'Menunggu', 'ditolak' => 'Ditolak'], 'default' => 'disetujui'],
            ],
        ],

        'crop_infos' => [
            'model' => \App\Models\CropInfo::class, 'title' => 'Info Tanam-Panen', 'icon' => 'wheat', 'roles' => $staff,
            'columns' => ['commodity' => 'Komoditas', 'planting_period' => 'Masa Tanam', 'harvest_period' => 'Masa Panen', 'area' => 'Luas'],
            'fields' => [
                'commodity' => ['text', 'Komoditas', 'required' => true],
                'planting_period' => ['text', 'Masa tanam', 'required' => true],
                'harvest_period' => ['text', 'Masa panen', 'required' => true],
                'area' => ['text', 'Luas lahan'],
                'note' => ['textarea', 'Catatan'],
            ],
        ],

        'map_points' => [
            'model' => \App\Models\MapPoint::class, 'title' => 'Moderasi Peta Desa', 'icon' => 'pin', 'roles' => $staff,
            'columns' => ['name' => 'Lokasi', 'category' => 'Kategori', 'lat' => 'Lat', 'lng' => 'Lng', 'status' => 'Status'],
            'fields' => [
                'name' => ['text', 'Nama lokasi', 'required' => true],
                'category' => ['select', 'Kategori', 'required' => true, 'options' => ['pemerintahan' => 'Pemerintahan', 'pendidikan' => 'Pendidikan', 'kesehatan' => 'Kesehatan', 'wisata' => 'Wisata', 'ekonomi' => 'Ekonomi', 'fasilitas' => 'Fasilitas Umum']],
                'lat' => ['number', 'Latitude', 'required' => true, 'step' => 'any'],
                'lng' => ['number', 'Longitude', 'required' => true, 'step' => 'any'],
                'description' => ['textarea', 'Keterangan'],
                'status' => ['select', 'Status moderasi', 'required' => true, 'options' => ['disetujui' => 'Disetujui (tayang)', 'menunggu' => 'Menunggu', 'ditolak' => 'Ditolak'], 'default' => 'disetujui'],
            ],
        ],

        'polls' => [
            'model' => \App\Models\Poll::class, 'title' => 'Voting & Survei Warga', 'icon' => 'vote', 'roles' => $super,
            'columns' => ['question' => 'Pertanyaan', 'is_open' => 'Dibuka'],
            'fields' => [
                'question' => ['text', 'Pertanyaan / topik', 'required' => true],
                'description' => ['textarea', 'Penjelasan'],
                'options' => ['textarea', 'Pilihan jawaban (satu per baris)', 'required' => true, 'rows' => 5],
                'is_open' => ['checkbox', 'Buka voting', 'default' => 1],
            ],
        ],

        'warga' => [
            'model' => \App\Models\User::class, 'title' => 'Akun Warga', 'icon' => 'id', 'roles' => $staff,
            'scope' => ['role' => 'warga'], 'defaults' => ['role' => 'warga', 'must_change_password' => true],
            'columns' => ['name' => 'Nama', 'nik' => 'NIK', 'phone' => 'Telepon', 'is_active' => 'Aktif', 'last_login_at' => 'Login Terakhir'],
            'fields' => [
                'name' => ['text', 'Nama lengkap', 'required' => true],
                'nik' => ['text', 'NIK (16 digit)', 'required' => true, 'unique' => 'users,nik', 'rule' => 'digits:16'],
                'phone' => ['text', 'Telepon'],
                'password' => ['password', 'Kata sandi awal (warga wajib menggantinya saat aktivasi)'],
                'is_active' => ['checkbox', 'Akun aktif', 'default' => 1],
            ],
        ],

        'admins' => [
            'model' => \App\Models\User::class, 'title' => 'Manajemen Admin', 'icon' => 'lock', 'roles' => $super,
            'scope' => ['role' => 'admin'], 'defaults' => ['role' => 'admin'],
            'columns' => ['name' => 'Nama', 'email' => 'Email / NIP', 'is_active' => 'Aktif', 'last_login_at' => 'Login Terakhir'],
            'fields' => [
                'name' => ['text', 'Nama', 'required' => true],
                'email' => ['text', 'Email / NIP', 'required' => true, 'unique' => 'users,email'],
                'password' => ['password', 'Kata sandi'],
                'is_active' => ['checkbox', 'Akun aktif', 'default' => 1],
            ],
        ],
    ],

    /* Pengaturan situs: grup => [key => [tipe, label]] — semua teks publik dikelola dari sini. */
    'settings' => [
        'Identitas Desa' => [
            'village_name'   => ['text', 'Nama desa'],
            'tagline'        => ['text', 'Slogan'],
            'district'       => ['text', 'Kecamatan'],
            'regency'        => ['text', 'Kabupaten'],
            'province'       => ['text', 'Provinsi'],
            'postal_code'    => ['text', 'Kode pos'],
            'hero_text'      => ['textarea', 'Teks sambutan beranda'],
            'history'        => ['textarea', 'Sejarah desa'],
            'vision'         => ['textarea', 'Visi'],
            'mission'        => ['textarea', 'Misi (satu per baris)'],
        ],
        'Kontak & Lokasi' => [
            'address'        => ['textarea', 'Alamat kantor desa'],
            'phone'          => ['text', 'Telepon'],
            'whatsapp'       => ['text', 'WhatsApp'],
            'email'          => ['text', 'Email'],
            'office_hours'   => ['text', 'Jam pelayanan'],
            'map_lat'        => ['text', 'Latitude pusat peta'],
            'map_lng'        => ['text', 'Longitude pusat peta'],
            'instagram'      => ['text', 'Instagram'],
            'youtube'        => ['text', 'YouTube'],
        ],
        'Status Desa & Himbauan Bencana' => [
            'alert_active'   => ['checkbox', 'Aktifkan status SIAGA bencana (banner darurat)'],
            'alert_message'  => ['textarea', 'Isi himbauan siaga'],
            'normal_status'  => ['text', 'Status kondisi desa (saat normal)'],
            'weather_temp'   => ['text', 'Suhu (°C) di kartu cuaca beranda'],
            'weather_condition' => ['text', 'Kondisi cuaca (mis. Cerah berawan)'],
        ],
    ],
];
