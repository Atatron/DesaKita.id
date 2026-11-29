# Deploy ke Vercel (URL publik) dengan PHP 8.2+ dan MySQL

Aplikasi Laravel berjalan di Vercel lewat runtime komunitas `vercel-php` (PHP 8.3). Vercel tidak punya
database dan disk tulis permanen, jadi dibutuhkan **MySQL eksternal** dan **penyimpanan foto eksternal**.

## 1. MySQL gratis
Pilih salah satu: **TiDB Cloud Serverless** (MySQL-compatible, tanpa kartu) atau **Aiven for MySQL** (paket gratis).
Buat database kosong, catat host, port, user, password, nama database.

## 2. Penyimpanan foto (S3-compatible)
Contoh: **Supabase Storage** (Settings > Storage > S3 Connection) atau **Cloudflare R2**.
Buat bucket publik, buat access key, catat endpoint, region, nama bucket, dan URL publik bucket.

## 3. Isi database dari laptop
Ubah `.env` lokal agar `DB_*` menunjuk ke MySQL di atas (plus `MYSQL_ATTR_SSL_CA` ke berkas CA bila perlu), lalu:

```
php artisan migrate:fresh --seed --force
```

## 4. Hubungkan ke Vercel
1. Push repo ini ke GitHub (sudah di `Atatron/DesaKita.id`).
2. vercel.com > Add New > Project > impor repo, Framework Preset: **Other**.
3. Isi Environment Variables dari `.env.vercel.example` (`APP_KEY` dari `php artisan key:generate --show`).
4. Deploy. URL publik: `https://NAMA-PROYEK.vercel.app`.

Setelah URL dibuat, isi `APP_URL` dengan URL itu lalu Redeploy.

## Catatan
- Sesi memakai cookie dan cache memakai memori (tidak butuh Redis).
- Ganti kata sandi demo sebelum URL dibagikan.
- Runtime `vercel-php` dikelola komunitas, bukan Vercel resmi.
