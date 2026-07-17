# Panduan Instalasi NutriMenu di Laptop Baru

Panduan ini untuk laptop yang **belum pernah** install Laragon/PHP/MySQL sama sekali.
Ikuti urut dari atas ke bawah.

---

## 0. Pilih cara ambil source code

Ada 2 cara. **Pilih salah satu.**

| | Dari Flashdisk (disarankan) | Dari GitHub |
|---|---|---|
| Butuh internet? | Tidak | Ya |
| Perlu install Git & Composer di laptop user? | **Tidak** | Ya |
| Perlu install Node.js di laptop user? | Tidak | Ya (kalau mau build ulang tampilan) |
| Kerumitan | Paling gampang | Lebih teknis |

**Kenapa flashdisk lebih gampang:** folder project yang dicopy dari flashdisk sudah lengkap termasuk folder `vendor` (library PHP) dan `public/build` (tampilan yang sudah jadi) — jadi di laptop user **cukup install Laragon saja**, tidak perlu install Composer atau Node.js segala. Kalau dari GitHub, folder `vendor` dan `public/build` tidak ikut ter-download (memang sengaja tidak disertakan), jadi harus di-generate ulang pakai Composer & Node di laptop user.

Kalau tidak yakin, **pakai cara Flashdisk**.

---

## 1. Install Laragon di laptop user

1. Download installer Laragon (Laragon Full, sudah termasuk Apache, MySQL, PHP) dari laptop yang ada internetnya, taruh installer-nya juga di flashdisk kalau laptop user tidak ada internet
2. Jalankan installer, next-next sampai selesai (default location `C:\laragon` — biarkan default)
3. Buka Laragon sekali untuk memastikan Apache & MySQL bisa jalan (klik **Start All**, pastikan indikator jadi hijau/aktif)

---

## 2. Siapkan folder project

### Cara A — dari Flashdisk

Di laptop dev (laptop kamu), **sebelum** ke laptop user, siapkan paket instalasi:

1. Pastikan project sudah jalan normal di laptop kamu
2. Jalankan sekali di project ini supaya folder `public/build` (tampilan) ke-generate:
   ```
   npm install
   npm run build
   ```
3. Copy **seluruh folder project** (`c:\laragon\www\nutrimenu`) ke flashdisk — pastikan folder `vendor`, `public/build`, dan `node_modules` ikut tercopy (untuk `node_modules` sebenarnya tidak wajib, boleh dihapus dulu dari flashdisk biar ringan, karena tidak dipakai saat aplikasi jalan)
4. Di laptop user: paste folder tadi ke `C:\laragon\www\nutrimenu` (nama folder harus sama persis: `nutrimenu`, huruf kecil semua)

### Cara B — dari GitHub

Di laptop user:

1. Install [Git for Windows](https://git-scm.com/download/win) dan [Composer](https://getcomposer.org/download/) (perlu internet)
2. Buka **Cmd** dari Laragon (tombol "Terminal" di jendela Laragon), lalu jalankan:
   ```
   cd C:\laragon\www
   git clone <url-repo-github-nutrimenu> nutrimenu
   cd nutrimenu
   composer install
   ```
3. Kalau mau tampilan ikut ter-build (opsional, hasil akhirnya sama saja kalau `public/build` sudah dicopy manual):
   ```
   npm install
   npm run build
   ```

---

## 3. Buat file `.env`

1. Di dalam folder `C:\laragon\www\nutrimenu`, cari file `.env.example`
2. Copy file itu, rename hasil copy-annya jadi `.env`
3. Buka file `.env` pakai Notepad, pastikan bagian database seperti ini:
   ```
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=nutrimenu
   DB_USERNAME=root
   DB_PASSWORD=
   ```
   (default MySQL Laragon memang user `root` tanpa password, tidak perlu diubah kecuali di laptop user beda setting)
4. Simpan file

> Kalau pakai cara Flashdisk, sebenarnya lebih gampang: tinggal copy langsung file `.env` yang **sudah ada dan sudah jalan** dari laptop kamu, tidak perlu bikin dari `.env.example` lagi.

---

## 4. Generate key aplikasi & buat database

Buka **Terminal** dari Laragon (klik kanan Laragon → Tools → cari "Terminal", atau tombol Terminal di jendela utama), lalu:

```
cd C:\laragon\www\nutrimenu
php artisan key:generate
```

Buat database-nya. Cara termudah lewat Laragon:
1. Di jendela Laragon, klik tombol **Database** (ini buka HeidiSQL)
2. Klik kanan di panel kiri → **Create New** → **Database**
3. Nama database: `nutrimenu` (harus sama persis dengan `DB_DATABASE` di `.env`)

Lalu jalankan migrasi + isi data awal:
```
php artisan migrate --seed
```

Kalau proses ini sukses tanpa error merah, database sudah siap.

---

## 5. Cek aplikasi bisa dibuka

Buka browser, akses:
```
http://localhost/nutrimenu/public
```
(atau `http://nutrimenu.test` kalau virtual host Laragon aktif dengan pola `{name}.test`)

Harus muncul halaman login. Login pakai akun default:
- **Username**: `admin`
- **Password**: `nutrimenu123`

> Sarankan langsung ganti password ini setelah instalasi selesai, dari menu profil di dalam aplikasi (kalau tersedia).

---

## 6. Setting auto-start (biar tidak perlu buka Laragon manual)

Di jendela Laragon → menu (☰) → **Preferences** → tab **General**:
- ✅ **Run Laragon when Windows starts**
- ✅ **Start All automatically**
- ✅ **Run minimized** (opsional, biar jendela Laragon tidak nongol tiap boot)
- ☐ **Auto Update** — sarankan **dimatikan**, supaya versi PHP/MySQL tidak berubah sendiri dan bikin aplikasi tiba-tiba error

---

## 7. Buat shortcut "aplikasi" di Desktop

1. Klik kanan Desktop → **New → Shortcut**
2. Isi lokasi (sesuaikan browser yang terpasang):
   ```
   "C:\Program Files\Google\Chrome\Application\chrome.exe" --app=http://localhost/nutrimenu/public/login
   ```
3. Beri nama **"NutriMenu"**
4. Klik kanan shortcut → **Properties** → **Change Icon** → pilih file:
   ```
   C:\laragon\www\nutrimenu\public\branding\nutrimenu-icon.ico
   ```

---

## 8. Tes akhir

1. **Restart laptop**
2. Tunggu ~15 detik setelah login Windows
3. Klik shortcut **NutriMenu** di Desktop
4. Pastikan halaman login langsung muncul tanpa perlu buka Laragon manual

Kalau semua lancar, instalasi selesai — user tinggal pakai shortcut itu setiap hari.

---

## Troubleshooting singkat

| Masalah | Kemungkinan penyebab |
|---|---|
| Shortcut dibuka tapi browser bilang "tidak bisa diakses" | Apache/MySQL belum nyala — cek Laragon, pastikan Start All automatically sudah dicentang |
| Halaman login muncul tapi error 500 | Cek file `.env` sudah dibuat & database `nutrimenu` sudah ada |
| `php` / `composer` "not recognized" di Terminal | Pastikan buka Terminal **dari dalam Laragon**, bukan Cmd/PowerShell biasa dari Windows |
| Login gagal padahal email/password benar | Pastikan `php artisan migrate --seed` sudah selesai tanpa error |
