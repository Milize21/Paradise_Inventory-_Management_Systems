# Checklist Deploy ke cPanel — Inventory Paradise Perkasa

> Prasyarat (sudah dicek): PHP **8.2+** di cPanel, MySQL, akses **Terminal**, document root bisa diarahkan.

## 1. Siapkan paket (di komputer lokal)

Paket ZIP sudah dibuat: `inventory-ims-deploy.zip` (berisi `vendor/` + `public/build/`, tanpa `node_modules/`, `.git`, `.env`).

Kalau perlu build ulang paketnya:

```bash
npm run build
composer install --optimize-autoloader --no-dev
# zip semua KECUALI: node_modules, .git, .env, *.zip
composer install   # kembalikan dev-dependencies untuk kerja lokal
```

## 2. Database di cPanel

1. **MySQL Databases** → buat database baru (mis. `user_inventory`).
2. Buat user DB + password kuat, **Add User To Database** dengan **ALL PRIVILEGES**.
3. Catat: nama DB, user, password.

## 3. Upload & extract

1. **File Manager** → upload `inventory-ims-deploy.zip` ke folder aplikasi, mis. `/home/USER/inventory` (JANGAN langsung di `public_html`).
2. Extract di sana.

## 4. Arahkan document root ke `public/`

- **Domain/subdomain baru**: cPanel → **Domains** → set document root ke `/home/USER/inventory/public`.
- **Fallback kalau wajib `public_html`**: pindahkan isi `public/` ke `public_html/`, lalu edit `public_html/index.php` — ubah dua path `require`/`maintenance` dari `__DIR__.'/../'` ke lokasi folder aplikasi (mis. `__DIR__.'/../inventory/'`).

## 5. Konfigurasi `.env`

1. Copy `.env.production.example` menjadi `.env` di root aplikasi (bukan di `public/`).
2. Isi `APP_URL` + kredensial DB dari langkah 2.
3. Terminal:

```bash
cd /home/USER/inventory
php artisan key:generate
```

> Kalau ada beberapa versi PHP, pakai path lengkap mis. `/usr/local/bin/php` atau `ea-php83` sesuai hosting.

## 6. Migrasi & seed (Terminal cPanel)

```bash
php artisan migrate --force
php artisan db:seed --class=ProductionSeeder --force   # admin + settings + 7 divisi (TANPA data demo)
php artisan companies:sync-logos                        # perusahaan dari folder Company_Logo/
php artisan storage:link
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

Login awal: username `admin`, password `password` → **SEGERA ganti password** lewat menu Profile setelah login pertama.

## 7. Permission

```bash
chmod -R 775 storage bootstrap/cache
```

## 8. HTTPS

- cPanel → **SSL/TLS Status** → jalankan **AutoSSL** untuk domain.
- Pastikan `APP_URL` memakai `https://`.

## 9. Verifikasi akhir

- [ ] Domain terbuka tanpa error 500
- [ ] Login berhasil (lalu password admin sudah diganti)
- [ ] Logo & favicon tampil (asset `public/build` termuat)
- [ ] Landing "Pilih Divisi" muncul, 7 divisi tampil (login sebagai admin)
- [ ] Klik divisi → filter perusahaan (chips + logo) jalan
- [ ] Tombol **+ / −** di baris barang → catat masuk/keluar → Sisa Stok berubah benar
- [ ] Upload foto produk & foto bukti jalan (butuh `php artisan storage:link`)
- [ ] Buat user staf (menu Users, pilih divisi) → login staf hanya melihat divisinya
- [ ] `/register` mati (404) — register publik memang ditutup
- [ ] `APP_DEBUG=false` (error tidak bocor detail)

## Operasional rutin

- **Tambah perusahaan baru**: upload logo ke folder `Company_Logo/` di server → `php artisan companies:sync-logos`.
- **Setelah update kode**: ulangi `config:cache`, `route:cache`, `view:cache`.
- **Backup**: export DB via phpMyAdmin sebelum migrasi/update apa pun.
