# Deploy DesaKita ke server sendiri (VPS Ubuntu)

Cara paling mudah untuk Laravel + MySQL: satu server, satu skrip. Tidak perlu TiDB, Supabase, atau Vercel.

## 1. Beli server
- VPS Ubuntu **22.04 atau 24.04**, minimal **1 vCPU / 1 GB RAM / 20 GB disk** (cukup untuk lomba).
- Catat **IP publik** server. Jika punya domain, arahkan record **A** domain ke IP itu (tunggu beberapa menit).

## 2. Masuk ke server
Dari Cmder / terminal: `ssh root@IP_SERVER`

## 3. Jalankan skrip (satu kali)
```bash
curl -fsSL https://raw.githubusercontent.com/Atatron/DesaKita.id/main/deploy/setup.sh -o setup.sh
sudo bash setup.sh NAMA-DOMAIN-ANDA.com     # dengan domain: HTTPS otomatis
# atau tanpa domain:
sudo bash setup.sh IP_SERVER                # HTTP saja
```
> Repo harus **public** agar perintah `curl` dan `git clone` berjalan tanpa login.

Skrip akan memasang Nginx, PHP, MySQL, Composer, membuat database, mengisi data demo, dan menyalakan situs. Selesai dalam ±5 menit.

## 4. Cek
- Buka `https://NAMA-DOMAIN-ANDA.com` (atau `http://IP_SERVER`).
- Admin: `/admin/login`. Akun demo ada di README. **Ganti kata sandi demo** setelah masuk.

## Memperbarui situs setelah ada perubahan di GitHub
Jalankan ulang perintah `sudo bash setup.sh ...` yang sama. Data tidak terhapus.

## Jika ada masalah
- Lihat log: `tail -n 50 /var/www/desakita/storage/logs/laravel.log` dan `tail -n 50 /var/log/nginx/error.log`
- HTTPS gagal: pastikan DNS domain sudah mengarah ke IP server, lalu jalankan ulang skrip.
- Unggah foto gagal: pastikan `storage` dimiliki `www-data` (`chown -R www-data:www-data /var/www/desakita/storage`).
