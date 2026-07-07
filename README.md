# Inventory Paradise Perkasa

Sistem **pendataan barang** internal multi-perusahaan & multi-divisi (bukan sistem penjualan — tanpa harga jual, margin, atau pembayaran). Berbasis Laravel 12 + Livewire
(dikustomisasi dari [fajarghifar/inventory-management-system](https://github.com/fajarghifar/inventory-management-system)).

## Login & hak akses

- Login pakai **username** (bukan email). Register publik **ditutup** — akun hanya dibuat oleh Admin lewat menu **Users**.
- Setiap user tergabung di **satu divisi**:
  - **Divisi Admin** → akses penuh: semua divisi, kelola Users & Settings.
  - **Divisi lain** (HR, Marketing, dst.) → hanya bisa melihat & mengelola barang divisinya sendiri.
- Akun awal: `admin` / `password` — **ganti password segera** lewat menu Profile.
- Akun uji lokal: `marketing1` / `password` (staf divisi Marketing).

## Alur pemakaian sehari-hari

1. **Login** → mendarat di halaman **Pilih Divisi** (staf hanya melihat divisinya; Admin melihat 7 divisi).
2. Klik divisi → tampil semua barang divisi itu **lintas perusahaan**, dengan **chips perusahaan** (logo) untuk menyaring.
3. Tiap baris barang: **foto**, perusahaan (logo), divisi, **Sisa Stok**, **Tgl Masuk/Keluar** terakhir.

## Catat barang masuk / keluar

- Di baris barang ada tombol **+ (hijau) = Barang Masuk** dan **− (oranye) = Barang Keluar**.
- Isi jumlah, tanggal, keterangan, dan foto bukti (opsional) → stok ter-update otomatis.
- **Barang keluar ditolak kalau stok tidak cukup.**
- Semua pencatatan terekam di menu **Riwayat Barang** (bisa difilter & di-export Excel/CSV; staf hanya melihat riwayat divisinya).

## Tambah barang

1. Menu **Products** → **Create Product**.
2. Isi nama, kategori, unit, **foto produk** (opsional), harga beli, lalu pilih **Company** — untuk staf, divisi otomatis terkunci ke divisinya.

## Tambah perusahaan baru

1. Taruh file logo (PNG/JPG/SVG/WebP) di folder `Company_Logo/` — **nama file = nama perusahaan**
   (contoh: `PT_Maju_Jaya.png` → "PT Maju Jaya").
2. Jalankan `php artisan companies:sync-logos` (idempotent — aman diulang).

## Tambah user baru

Menu **Users** (Admin saja) → Create User → isi data + **pilih divisi**. Divisi menentukan hak aksesnya.

## Setup lokal (developer)

```bash
composer install && npm install
cp .env.example .env && php artisan key:generate   # set kredensial MySQL di .env
php artisan migrate --seed                          # seed lengkap dengan data contoh
php artisan companies:sync-logos
php artisan storage:link                            # wajib: foto produk & bukti tersimpan di storage
npm run build && php artisan serve
```

## Deploy ke cPanel

Lihat **[DEPLOY_CPANEL.md](DEPLOY_CPANEL.md)** — termasuk paket `inventory-ims-deploy.zip`
dan seeder produksi tanpa data demo (`php artisan db:seed --class=ProductionSeeder --force`).

## Catatan teknis

- Modul jual-beli bawaan (Purchases, Sales/POS, Customers, Suppliers, Finance) **dinonaktifkan**:
  route dikomentari di `routes/web.php`, menu dihapus. Kode file masih ada, tapi kolom `selling_price`
  & `min_stock` sudah di-drop dari tabel `products` — kalau mau mengaktifkan lagi, kolom itu harus
  dikembalikan dulu.
- Pergerakan stok tercatat di tabel `stock_movements` (jenis in/out, jumlah, tanggal, bukti, pencatat).
- Repo basis tidak berlisensi eksplisit — dipakai internal saja, jangan didistribusikan ulang.
