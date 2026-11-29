# DesaKita.id — Website & CMS Desa Marga Mulya

Portal informasi dan pelayanan **Desa Marga Mulya** dengan CMS (panel admin) berbasis **Laravel 11 (PHP 8.2+) + MySQL**.
Seluruh konten publik (profil, infografis, APBDes, berita, galpot, dll.) dibaca dari database dan dikelola lewat CMS — tidak ada data desa yang di-hardcode.

## Halaman publik (9)
Beranda (dengan welcome screen geser-ke-atas + 5 pintu bento grid) · Profil Desa · Infografis · Pemerintahan · Informasi Desa (Berita, Info Bencana, Kalender Agenda) · Galpot (Wisata, UMKM, Supplier, Galeri, Tanam-Panen) · Pelayanan (E-Surat, Pengaduan, Voting) · Masuk/Aktivasi Warga · Kontak. Ditambah halaman kecil verifikasi QR surat (`/verifikasi/{kode}`) dan asisten virtual **Si Deka** (widget chat di semua halaman).

## Peran (sesuai user flow)
| Peran | Akses |
|---|---|
| **Warga** | Login NIK (akun dibuat perangkat desa, wajib aktivasi/ganti sandi), e-surat, pengaduan + tracking, voting |
| **Admin Desa** | Akun warga, verifikasi e-surat (valid → teruskan / minta revisi), pengaduan, moderasi peta & galpot, berita, agenda, kontak darurat, FAQ Si Deka |
| **Super Admin** | Semua akses Admin + persetujuan & TTE e-surat (QR), APBDes/bansos/SDGs/infografis, himbauan & siaga bencana (banner darurat), voting/survei, manajemen admin, struktur aparatur, profil/visi-misi |

## Menjalankan di laptop (lokal)

Kebutuhan: **PHP ≥ 8.2** (diuji 8.2–8.4) (ekstensi `pdo_mysql`, `mbstring`, `xml`, `gd`/`fileinfo`), **Composer**, **MySQL/MariaDB** (XAMPP / Laragon / MySQL biasa). Node.js **tidak** diperlukan (CSS & JS sudah ada di `public/`).

```bash
git clone https://github.com/Atatron/DesaKita.id.git && cd DesaKita.id
composer install
cp .env.example .env          # Windows: copy .env.example .env
php artisan key:generate
```

1. Buat database kosong, mis. `desakita` (phpMyAdmin → *New*, atau `mysql -u root -e "CREATE DATABASE desakita CHARACTER SET utf8mb4"`).
2. Sesuaikan `DB_USERNAME` / `DB_PASSWORD` di `.env` bila perlu (bawaan XAMPP/Laragon: `root`, kosong).
3. Buat tabel + isi data contoh, lalu jalankan:

```bash
php artisan migrate --seed
php artisan storage:link      # agar foto upload tampil
php artisan serve             # buka http://localhost:8000
```

Mengulang dari awal: `php artisan migrate:fresh --seed`.

Deploy publik (Vercel): lihat [DEPLOY_VERCEL.md](DEPLOY_VERCEL.md).
- Server sendiri (VPS Ubuntu, satu skrip): lihat [DEPLOY_SERVER.md](DEPLOY_SERVER.md)

### Akun demo (dibuat seeder)
| Peran | Login | Kata sandi |
|---|---|---|
| Super Admin | `superadmin@desakita.id` di **/admin/login** | `password123` |
| Admin Desa | `admin@desakita.id` di **/admin/login** | `password123` |
| Warga (aktif) | NIK `3215010101900001` di **/masuk** | `warga1234` |
| Warga (belum aktivasi) | NIK `3215010202920002` di **/masuk** | `warga1234` (akan diminta membuat sandi baru) |

> Ganti semua kata sandi ini sebelum situs dipublikasikan.

## Catatan
- Desain UI mengikuti Figma (tema gelap hijau-lime, welcome "Go", bento grid, Infografis Peta/Profil/SDGs, Pemerintahan Struktur/Dana Desa/Bansos, Berita, Galpot).
- Data seeder berasal dari *Dummy Desa.docx* (luas wilayah, penduduk, pekerjaan, fasilitas, UMKM, tambak, desil bantuan, dst.). Angka SDGs, APBDes, koordinat peta, dan beberapa isi berita/agenda adalah **dummy**. Bagian agama pada dokumen sumber **sengaja tidak dimasukkan** karena aturan kompetisi melarang konten SARA. Semua dapat diubah lewat CMS atau `database/seeders/DatabaseSeeder.php`.
- Peta (Leaflet/OpenStreetMap), grafik (Chart.js), dan font dimuat dari CDN, jadi butuh koneksi internet saat melihat halaman Infografis.
- Si Deka bekerja berbasis basis pengetahuan (menu CMS *Basis Pengetahuan Si Deka*) dan data berita/agenda di database.
- Deployment Vercel belum disiapkan (fokus berjalan lokal).

## Struktur singkat
`config/cms.php` mendefinisikan semua resource CRUD CMS (kolom, field, peran) · `app/Http/Controllers/Admin/` (CRUD generik & operasional) · `resources/views/{public,admin,auth}` · `database/migrations` · `database/seeders/DatabaseSeeder.php`.
