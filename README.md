# SIMUTANI

SIMUTANI adalah aplikasi berbasis web untuk membantu pencatatan kegiatan dan keuangan pertanian. Aplikasi menyediakan pengelolaan siklus tanam, biaya, stok gudang, penjualan, laporan, serta pengaturan akun.

## Cara Menjalankan

### Persyaratan

- PHP 8.3 atau lebih baru
- MySQL/MariaDB dan ekstensi PHP `mysqli`
- Composer

### Instalasi dan konfigurasi

1. Buka terminal pada folder proyek SIMUTANI.
2. Pasang dependensi PHP:

   ```bash
   composer install
   ```

3. Siapkan database MySQL bernama `simutani` (atau nama lain sesuai konfigurasi).
4. Siapkan file `.env` di folder proyek. Jika tersedia file template `env`, salin menjadi `.env`; jika belum ada, buat `.env` dan isi konfigurasi aplikasi serta database berikut:

   ```ini
   CI_ENVIRONMENT = development
   app.baseURL = 'http://localhost:8080/'

   database.default.hostname = localhost
   database.default.database = simutani
   database.default.username = root
   database.default.password =
   database.default.DBDriver = MySQLi
   database.default.port = 3306
   ```

   Sesuaikan nama database, username, password, dan port dengan pengaturan lokal.

5. Buat tabel aplikasi dengan menjalankan migration:

   ```bash
   php spark migrate
   ```

6. Jalankan server pengembangan:

   ```bash
   php spark serve
   ```

7. Buka `http://localhost:8080` di browser. Halaman utama akan mengarahkan pengguna ke login atau dashboard sesuai status autentikasi.

## Struktur Aplikasi SITAMI

```text
├── app/
│   ├── Config/          # Konfigurasi aplikasi, database, route, dan filter
│   ├── Controllers/     # Alur fitur: login, dashboard, siklus tanam, biaya, stok, penjualan, laporan
│   ├── Database/
│   │   └── Migrations/  # Struktur tabel dan trigger database
│   ├── Filters/         # Filter autentikasi dan akses tamu
│   ├── Helpers/         # Fungsi bantu aplikasi
│   ├── Models/          # Akses dan pengolahan data
│   └── Views/           # Tampilan auth, layout, error, dan halaman fitur
├── public/
│   └── assets/          # CSS, JavaScript, dan gambar
├── tests/               # Pengujian aplikasi
├── writable/            # Cache, log, session, dan file unggahan
├── vendor/              # Dependensi Composer
├── .env                 # Konfigurasi lokal (jangan dibagikan ke repositori publik)
├── composer.json        # Dependensi dan skrip Composer
└── spark                # CLI CodeIgniter
```

### Modul utama

- **Dashboard** : ringkasan informasi aplikasi.
- **Siklus Tanam** : pencatatan musim atau siklus tanam.
- **Catat Biaya** : pencatatan biaya kegiatan.
- **Stok Gudang** : pengelolaan persediaan.
- **Penjualan** : pencatatan hasil penjualan.
- **Laporan** : melihat rangkuman data.
- **Profil dan Pengaturan** : mengelola profil, kata sandi, dan pengaturan keamanan.

Route aplikasi dapat dilihat di `app/Config/Routes.php`.
