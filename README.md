# Lab10Web - PHP OOP dan Framework Modular

Praktikum 10 Pemrograman Web: Class, Object, Class Library (Form dan Database), Routing, dan Template.

**Nama:** Naysila Rahil Maulana
**NIM:** 312510143
**Kelas:** I253C

---

## 1. Deskripsi Project

Project ini adalah hasil Praktikum 10 yang mempelajari PHP OOP, lalu membangun aplikasi modular. Alurnya:

1. Membuat class dan object (`Mobil`, `Mahasiswa`).
2. Membuat class library yang bisa dipakai ulang: `Form` (pembuat form dinamis) dan `Database` (koneksi dan operasi data memakai MySQLi dan prepared statement).
3. Menyusun aplikasi modular dengan `index.php` sebagai front controller, folder `module/` untuk fitur, `template/` untuk layout bersama, dan `.htaccess` untuk URL bersih.
4. Memindahkan CRUD Data Barang dari praktikum sebelumnya ke struktur modular tersebut.

## 2. Kebutuhan Perangkat

- PHP 8 dan Apache (XAMPP)
- MySQL/MariaDB (phpMyAdmin)
- Browser
- Visual Studio Code
- Apache `mod_rewrite` aktif dan `AllowOverride All` pada folder `htdocs`

## 3. Instalasi

1. Salin folder `lab10_php_oop` ke `C:\xampp\htdocs\`.
2. Jalankan **Apache** dan **MySQL** dari XAMPP Control Panel.
3. Buat database sesuai bagian 4.
4. Buka `http://localhost/lab10_php_oop/barang/index` di browser.

## 4. Konfigurasi Database

Buat database dan tabel di phpMyAdmin (tab SQL):

```sql
CREATE DATABASE latihan_oop;
USE latihan_oop;

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    email VARCHAR(120) NOT NULL UNIQUE
);

CREATE TABLE data_barang (
    id_barang INT(10) AUTO_INCREMENT PRIMARY KEY,
    kategori VARCHAR(30),
    nama VARCHAR(30),
    gambar VARCHAR(100),
    harga_beli DECIMAL(10,0),
    harga_jual DECIMAL(10,0),
    stok INT(4)
);
```

Pengaturan koneksi ada di `config.php`:

| Pengaturan | Nilai |
|---|---|
| host | `localhost` |
| username | `root` |
| password | (kosong) |
| db_name | `latihan_oop` |

Sesuaikan jika MySQL memakai kredensial lain. Jangan unggah kredensial produksi ke repository publik.

## 5. Struktur Folder

```
lab10_php_oop/
├── .htaccess
├── config.php
├── index.php                  (front controller / router)
├── style.css
├── mobil.php                  (Langkah 2)
├── mahasiswa.php              (Latihan 1)
├── form_input.php             (Form dinamis)
├── terima.php                 (penerima POST)
├── test_koneksi.php           (uji koneksi database)
├── latihan3_database.php      (Latihan 3)
├── tambah_user.php            (integrasi Form + Database)
├── class/
│   ├── Form.php
│   └── Database.php
├── module/
│   ├── artikel/               (contoh kerangka routing)
│   │   ├── index.php
│   │   ├── tambah.php
│   │   └── ubah.php
│   └── barang/                (CRUD Data Barang)
│       ├── index.php
│       ├── tambah.php
│       ├── ubah.php
│       └── hapus.php
├── template/
│   ├── header.php
│   ├── sidebar.php
│   └── footer.php
├── gambar/
├── screenshots/
└── crud_lama/                 (arsip CRUD praktikum sebelumnya, tidak dipakai aplikasi)
```

| Bagian | Tanggung jawab |
|---|---|
| `index.php` | Gerbang utama dan pengelola routing |
| `config.php` | Konfigurasi koneksi database |
| `class/` | Class library yang dipakai ulang |
| `module/` | Halaman/fitur per modul |
| `template/` | Layout bersama (header, sidebar, footer) |
| `.htaccess` | Aturan URL rewrite Apache |

## 6. Daftar Route

URL dasar: `http://localhost/lab10_php_oop/`

| Route | Fungsi |
|---|---|
| `/artikel/index` | Contoh halaman daftar artikel (kerangka) |
| `/artikel/tambah` | Contoh form tambah artikel (kerangka) |
| `/artikel/ubah` | Contoh halaman ubah artikel (kerangka) |
| `/barang/index` | Daftar data barang |
| `/barang/tambah` | Form tambah barang |
| `/barang/ubah?id=ID` | Form ubah barang |
| `/barang/hapus?id=ID` | Hapus barang lalu kembali ke daftar |
| route lain | Menampilkan halaman 404 |

Router memakai **whitelist**: hanya route yang terdaftar di array `$routes` yang bisa dimuat.

---

## 7. Hasil Praktikum

### 7.1 Class dan Object (class Mobil)

File `mobil.php` berisi class `Mobil` dengan property `warna`, `merk`, `harga` (bersifat `private`), constructor `__construct()`, serta method `gantiWarna()` dan `tampilkanInfo()`. Dibuat dua object, `$mobilA` (nilai default) dan `$mobilB` (Toyota, Hijau). Setelah `$mobilA` diganti warnanya menjadi Merah, `$mobilB` tetap Hijau, sehingga terbukti bahwa object bersifat independen.

![Hasil class Mobil](screenshots/01-mobil-hasil.png)

### 7.2 Latihan 1 - Class Mahasiswa

File `mahasiswa.php` berisi class `Mahasiswa` dengan property `nim`, `nama`, `programStudi`, constructor, serta method `tampilkanData()` dan `ubahProgramStudi()`. Tiga object dibuat dengan data berbeda. Perubahan program studi pada satu object tidak mengubah dua object lainnya.

![Hasil class Mahasiswa](screenshots/02-mahasiswa-hasil.png)

### 7.3 Class Library Form

File `class/Form.php` hanya berisi deklarasi class, sehingga tidak menampilkan apa pun jika dibuka langsung. Alur pemakaiannya: muat file dengan `require_once`, buat object `new Form(action, teks_tombol)`, tambahkan field dengan `addField()`, lalu tampilkan dengan `displayForm()`. Method private `e()` memakai `htmlspecialchars` untuk mencegah injeksi HTML. Tipe field yang didukung: text, textarea, select, radio, checkbox, password.

![Hasil class Form](screenshots/03-form-hasil.png)

### 7.4 Latihan 2 - Pengembangan Form

Class `Form` dikembangkan dengan tipe `date`, atribut `required` (ditandai `*` pada label), serta nilai default untuk select dan textarea. Halaman `terima.php` menerima data POST dan menampilkannya kembali dengan escaping HTML. Checkbox dikirim sebagai array sehingga beberapa nilai hobi dapat diterima. Password tidak ditampilkan ulang.

![Form lanjutan](screenshots/04-form-lanjutan-hasil.png)

![Hasil penerima POST](screenshots/05-terima-post-hasil.png)

### 7.5 Class Database dan Koneksi

Konfigurasi koneksi dipisahkan di `config.php`, dibaca oleh `class/Database.php` yang memakai MySQLi. Class ini menyediakan method `getAllUsers()`, `insertUser()`, `deleteUser()`, dan `close()`. Jika koneksi gagal, class melempar `RuntimeException` dan detail error hanya dicatat ke error log. File `test_koneksi.php` dipakai untuk menguji koneksi.

![Koneksi database berhasil](screenshots/06-koneksi-database-hasil.png)

### 7.6 Latihan 3 - Uji Operasi Database

Halaman `latihan3_database.php` menguji baca, tambah, dan hapus data user. Operasi insert dan delete memakai prepared statement, sehingga input yang mengandung tanda kutip (misalnya `O'Brien "Jr"`) tersimpan utuh. Email duplikat dan email tidak valid ditolak dengan pesan gagal.

**Mengapa input tidak boleh langsung digabung ke string SQL?** Karena dapat menyebabkan SQL injection: penyerang bisa menyisipkan perintah SQL lewat input sehingga data bocor, berubah, atau terhapus. Pada prepared statement, struktur SQL dikirim lebih dulu dengan tanda `?`, lalu nilainya diikat terpisah dan diperlakukan murni sebagai data.

![Latihan 3 database](screenshots/07-database-latihan3-hasil.png)

### 7.7 Integrasi Form dan Database

Halaman `tambah_user.php` menggabungkan kedua class. `Form` hanya membuat tampilan, `Database` hanya mengurus penyimpanan, dan halaman ini menghubungkan keduanya: membaca POST, memvalidasi (`trim`, `filter_var`), memanggil `Database`, lalu menampilkan form. Validasi dilakukan di sisi server.

![Integrasi Form dan Database](screenshots/08-integrasi-form-database-hasil.png)

### 7.8 Kerangka Modular, Template, dan Routing

- **Template** (`header.php`, `sidebar.php`, `footer.php`) membungkus konten semua halaman. `header.php` membuka tag `<main>`, `footer.php` menutupnya.
- **Module** berisi isi fitur per halaman tanpa tag `<html>`.
- **`.htaccess`** meneruskan semua URL yang bukan file/folder asli ke `index.php`, sehingga bagian setelahnya terbaca sebagai `PATH_INFO`.
- **`index.php`** adalah front controller: memuat class library, memecah path menjadi modul dan halaman, memeriksa whitelist `$routes`, memasang template, lalu memuat modul. Route yang tidak terdaftar menghasilkan HTTP 404.

Alur request: Browser -> Apache + `.htaccess` -> `index.php` -> template header -> modul -> template footer -> respons HTML.

![Routing artikel/tambah](screenshots/09-routing-artikel-tambah-hasil.png)

![Halaman 404](screenshots/10-routing-404-hasil.png)

### 7.9 Tugas Integrasi - CRUD Data Barang

CRUD Data Barang dari praktikum sebelumnya dipindahkan ke `module/barang/`. Perubahan utama:

- Koneksi dan query memakai class `Database` (method `getAllBarang()`, `getBarang()`, `insertBarang()`, `updateBarang()`, `deleteBarang()`) dengan prepared statement.
- Form tambah dan ubah dibuat dengan class `Form`, yang diperluas dengan tipe `number` dan `file` serta dukungan `enctype="multipart/form-data"` otomatis.
- Upload gambar divalidasi (ekstensi dan isi file harus gambar) dan nama file dibuat unik. Pada form ubah, gambar lama dipertahankan jika tidak memilih gambar baru.
- Seluruh halaman dibungkus template bersama dan diakses lewat route whitelist.
- Router memakai output buffering (`ob_start()`/`ob_end_flush()`) agar `header("Location: ...")` pada modul tetap berfungsi setelah template header dicetak.

**Daftar barang**

![Daftar barang](screenshots/11-barang-daftar-hasil.png)

**Form tambah barang**

![Form tambah barang](screenshots/12-barang-tambah-form-hasil.png)

**Hasil tambah barang**

![Tambah barang berhasil](screenshots/13-barang-tambah-berhasil-hasil.png)

**Form ubah barang (terisi data lama)**

![Form ubah barang](screenshots/14-barang-ubah-form-hasil.png)

**Hasil hapus barang**

![Hapus barang](screenshots/15-barang-hapus-hasil.png)

---

## 8. Langkah Pengujian

1. `localhost/lab10_php_oop/mobil.php` dan `mahasiswa.php`: object tampil dan independen.
2. `localhost/lab10_php_oop/form_input.php`: semua jenis input tampil, kirim form lalu cek `terima.php`.
3. `localhost/lab10_php_oop/test_koneksi.php`: muncul "Koneksi database berhasil."
4. `localhost/lab10_php_oop/latihan3_database.php`: uji tambah, tanda kutip, email duplikat, email tidak valid, dan hapus.
5. `localhost/lab10_php_oop/artikel/index` dan `artikel/tambah`: template dan routing tampil.
6. `localhost/lab10_php_oop/admin/rahasia`: menampilkan 404.
7. `localhost/lab10_php_oop/barang/index`: daftar barang tampil.
8. Tambah barang (dengan dan tanpa gambar), ubah barang (dengan dan tanpa gambar), hapus barang, lalu buka `barang/ubah?id=9999` untuk menguji data tidak ditemukan.

## 9. Kendala dan Solusi

| Kendala | Solusi |
|---|---|
| phpMyAdmin menampilkan "Error #1046 No database selected" saat menjalankan SQL | Bukan error dari query. Perintah `CREATE DATABASE`, `USE`, dan `CREATE TABLE` tetap berhasil (centang hijau). Tabel diperiksa langsung di panel kiri. |
| Tabel CRUD lama ada di database `latihan1`, sedangkan `config.php` mengarah ke `latihan_oop` | Tabel disalin dengan `CREATE TABLE ... LIKE` dan `INSERT ... SELECT`, sehingga `config.php` tidak perlu diubah. |
| VS Code menampilkan `module\artikel` dengan tanda `\` | Itu fitur Compact Folders, hanya tampilan. Struktur folder tetap benar. |
| Tampilan CSS masih polos | File yang diedit tertukar dengan `style.css` di `crud_lama/`, dan cache browser. Diperbaiki dengan mengedit `style.css` di folder utama dan refresh dengan Ctrl + F5. |
| Gambar barang tidak tampil | File gambar belum ada di `lab10_php_oop/gambar/`. Disalin dari folder CRUD lama dengan nama file yang sama persis dengan kolom `gambar`. |
| Field gambar dan angka tampil sebagai kotak teks biasa | Tipe `file` dan `number` belum ada di daftar `$allowed` pada `Form.php`, sehingga dianggap `text`. Ditambahkan ke `$allowed` beserta `case` di `switch`. |
| Klik Hapus menampilkan halaman kosong dan data tidak terhapus | File `module/barang/hapus.php` masih kosong. Diisi dengan pemanggilan `deleteBarang()` lalu redirect ke daftar. |
| Redirect `header("Location: ...")` gagal ("headers already sent") | Template header sudah dicetak sebelum modul. Diatasi dengan `ob_start()` dan `ob_end_flush()` di `index.php`. |
| Data artikel yang disimpan tidak muncul di daftar artikel | Modul `artikel` hanya kerangka contoh routing (tanpa database). Fitur CRUD sebenarnya ada di modul `barang`. |
| Risiko "Class not found" di Linux/GitHub karena huruf besar-kecil | Nama file class diseragamkan menjadi `Form.php` dan `Database.php`. |

## 10. Catatan

- Folder `crud_lama/` hanya arsip CRUD praktikum sebelumnya dan tidak dipakai aplikasi.
- Modul `artikel` adalah contoh kerangka routing dan template sesuai modul.
- Semua query yang menerima input memakai prepared statement, dan semua teks yang dicetak di-escape dengan `htmlspecialchars`.



---

# Praktikum 11 - Autentikasi dan Manajemen Sesi PHP

Melanjutkan project Lab10Web (Praktikum 10) pada branch `praktikum-11`. Fitur yang ditambahkan: registrasi dengan password hash, login, logout, session, pembatasan akses route berdasarkan status login, dan hak akses berdasarkan role.

## 1. Fitur

- Registrasi pengguna dengan validasi server (nama, email valid, password minimal 8 karakter, konfirmasi password, email unik) dan password disimpan dengan `password_hash()`.
- Login memakai `password_verify()`, `session_regenerate_id(true)`, dan pesan gagal yang umum.
- Dashboard dan halaman profil yang hanya bisa dibuka setelah login.
- Logout yang menghapus data session dan cookie session.
- Menu sidebar yang berubah sesuai status login dan role.
- Pembatasan tambah, ubah, dan hapus barang hanya untuk pengguna yang sudah login.
- Route admin (`/admin/users`) yang hanya bisa dibuka role `admin` (pengguna lain mendapat 403).
- Role admin tidak bisa dipilih pada registrasi publik; role diberikan manual lewat phpMyAdmin.

## 2. Perubahan Skema Database

Tabel `users` pada database `latihan_oop` ditambah kolom `password_hash` dan `role`.

Migrasi dari tabel Praktikum 10 (tabel yang sudah berisi data):

```sql
ALTER TABLE users
    ADD COLUMN password_hash VARCHAR(255) NULL,
    ADD COLUMN role VARCHAR(20) NOT NULL DEFAULT 'user';

DELETE FROM users;   -- akun uji lama tidak punya password

ALTER TABLE users MODIFY password_hash VARCHAR(255) NOT NULL;
```

Untuk instalasi baru (tabel dibuat dari awal):

```sql
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    email VARCHAR(120) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    role VARCHAR(20) NOT NULL DEFAULT 'user'
);
```

| Kolom | Tipe | Keterangan |
|---|---|---|
| `id` | INT, auto increment | Primary key |
| `nama` | VARCHAR(100) | Nama pengguna |
| `email` | VARCHAR(120) | Unique |
| `password_hash` | VARCHAR(255) | Hasil `password_hash()`, bukan password asli |
| `role` | VARCHAR(20), default `user` | `user` atau `admin` |

Menjadikan satu akun sebagai admin (lewat phpMyAdmin, tab SQL):

```sql
UPDATE users SET role = 'admin' WHERE email = 'email_akun@contoh.com';
```

Setelah role diubah, akun tersebut harus logout lalu login ulang karena role disimpan di session saat login.

## 3. Struktur Direktori (Praktikum 11)

```
lab10_php_oop/
├── .htaccess
├── config.php
├── index.php                  [DIUBAH] session_start, route auth, route terlindungi
├── style.css                  [DIUBAH] gaya form login/registrasi
├── class/
│   ├── Database.php           [DIPERLUAS] findUserByEmail(), registerUser()
│   ├── Form.php
│   └── Auth.php               [BARU]
├── module/
│   ├── artikel/
│   ├── barang/                (tambah, ubah, hapus kini terlindungi)
│   ├── auth/                  [BARU]
│   │   ├── register.php
│   │   ├── login.php
│   │   ├── logout.php
│   │   └── profil.php
│   ├── dashboard/             [BARU]
│   │   └── index.php
│   └── admin/                 [BARU]
│       └── users.php
├── template/
│   ├── header.php
│   ├── sidebar.php            [DIUBAH] menu sesuai status login dan role
│   └── footer.php
├── gambar/
└── screenshots/
```

## 4. Class Auth

| Method | Fungsi |
|---|---|
| `check()` | `true` jika sudah login |
| `user()` | Mengambil data user dari session, atau `null` |
| `requireLogin()` | Jika belum login, alihkan ke `/auth/login` |
| `requireRole($role)` | Wajib login dan role cocok, jika tidak HTTP 403 |

Class `Database` diperluas dengan dua method berprepared statement: `findUserByEmail($email)` dan `registerUser($nama, $email, $passwordHash)` (role selalu `user`).

## 5. Daftar Route

URL dasar: `http://localhost/lab10_php_oop/`

| Route | Fungsi | Akses |
|---|---|---|
| `/auth/register` | Form registrasi | Publik |
| `/auth/login` | Form login | Publik |
| `/auth/logout` | Logout | Publik |
| `/auth/profil` | Profil dari session | Login |
| `/dashboard/index` | Dashboard | Login |
| `/artikel/index` | Daftar artikel (kerangka) | Publik |
| `/artikel/tambah`, `/artikel/ubah` | Kerangka artikel | Login |
| `/barang/index` | Daftar barang (tombol aksi hanya saat login) | Publik |
| `/barang/tambah`, `/barang/ubah`, `/barang/hapus` | CRUD barang | Login |
| `/admin/users` | Kelola pengguna | Login dan role `admin` |
| route lain | Halaman 404 | - |

Router memakai whitelist `$routes`, daftar `$protectedRoutes` untuk route yang wajib login, dan `$adminRoutes` untuk route khusus admin. `session_start()` dipanggil di baris paling awal `index.php`.

## 6. Akun Uji

Password tidak dicantumkan di repository. Buat akun lewat halaman registrasi dengan password sendiri (minimal 8 karakter).

| Akun | Cara membuat | Role |
|---|---|---|
| Pengguna biasa | Registrasi di `/auth/register` | `user` |
| Admin | Registrasi, lalu ubah role lewat phpMyAdmin (SQL di bagian 2) | `admin` |

## 7. Langkah Menjalankan

1. Salin folder project ke `C:\xampp\htdocs\lab10_php_oop\`.
2. Jalankan Apache dan MySQL di XAMPP.
3. Siapkan database `latihan_oop` beserta tabel `users` dan `data_barang` (lihat bagian 2 dan bagian Konfigurasi Database Praktikum 10).
4. Pastikan `mod_rewrite` aktif dan `AllowOverride All` pada folder `htdocs`.
5. Buka `http://localhost/lab10_php_oop/auth/register`, buat akun, lalu login.

## 8. Hasil dan Screenshot

### 8.1 Registrasi

Form memvalidasi nama, email, panjang password, dan konfirmasi password di sisi server, lalu menyimpan password dalam bentuk hash.

![Registrasi berhasil](screenshots/p11-01-registrasi-berhasil-hasil.png)

### 8.2 Login

Login memakai `password_verify()`. Jika email atau password salah, ditampilkan pesan umum agar tidak membocorkan email yang terdaftar.

![Login gagal](screenshots/p11-02-login-gagal-hasil.png)

### 8.3 Dashboard

Setelah login berhasil, session dibuat (dengan `session_regenerate_id(true)`) dan pengguna diarahkan ke dashboard yang menampilkan nama, email, dan role dari session.

![Dashboard](screenshots/p11-03-dashboard-hasil.png)

### 8.4 Akses Tanpa Login

Setelah logout, membuka `dashboard/index` langsung dialihkan ke halaman login karena route dilindungi `Auth::requireLogin()` di router.

![Akses tanpa login](screenshots/p11-04-akses-tanpa-login-hasil.png)

### 8.5 Hash Password di Database

Kolom `password_hash` berisi hash berawalan `$2y$`, bukan password asli. Kolom `role` berisi `user` untuk akun hasil registrasi.

![Hash password](screenshots/p11-05-hash-password-hasil.png)

### 8.6 Pengujian Role

Pengguna dengan role `user` yang membuka `/admin/users` ditolak dengan HTTP 403.

![Akses ditolak 403](screenshots/p11-06-role-ditolak-403-hasil.png)

Pengguna dengan role `admin` dapat membuka halaman Kelola Pengguna.

![Halaman admin](screenshots/p11-07-admin-users-hasil.png)

### 8.7 Proteksi CRUD Barang

Pengunjung yang belum login hanya dapat melihat daftar barang, tanpa tombol Tambah dan tanpa kolom Aksi. Route tambah, ubah, dan hapus dialihkan ke login.

![Daftar barang untuk tamu](screenshots/p11-08-barang-tamu-hasil.png)

### 8.8 Halaman Profil

![Halaman profil](screenshots/p11-09-profil-hasil.png)

## 9. Skenario Pengujian

| No | Skenario | Hasil yang diharapkan |
|---|---|---|
| 1 | Akses `/auth/register` | Form registrasi tampil |
| 2 | Registrasi data kosong atau email tidak valid | Validasi menolak data |
| 3 | Password kurang dari 8 karakter | Registrasi ditolak |
| 4 | Email sudah digunakan | Pesan email sudah terdaftar |
| 5 | Registrasi valid | Data tersimpan, password berupa hash |
| 6 | Login password salah | Ditolak dengan pesan umum |
| 7 | Login benar | Session dibuat, dashboard terbuka |
| 8 | Akses dashboard tanpa login | Dialihkan ke login |
| 9 | Refresh dashboard | Status login tetap aktif |
| 10 | Logout lalu akses dashboard | Session berakhir, akses ditolak |
| 11 | Akses route tidak terdaftar | Router menampilkan 404 |
| 12 | Role `user` membuka route admin | Server menolak dengan 403 |

## 10. Kendala dan Solusi

| Kendala | Solusi |
|---|---|
| Registrasi dengan konfirmasi password berbeda tetap berhasil | Penyebabnya autofill browser yang mengisi kedua kolom password dengan nilai sama. Pengujian diulang di jendela InPrivate dengan mengetik manual, dan pesan "Konfirmasi password tidak sama." muncul sesuai kode. |
| Tabel `users` sudah berisi data sehingga kolom `NOT NULL` tidak bisa langsung ditambahkan | Migrasi bertahap: kolom `password_hash` ditambah sebagai `NULL`, akun uji lama (tanpa password) dihapus, lalu kolom diubah menjadi `NOT NULL`. |
| Form registrasi tampil berjejer ke samping | CSS `.form-auth` belum terbaca karena file `style.css` yang diedit tertukar dan cache browser. Diperbaiki dengan mengedit `style.css` di folder utama dan refresh Ctrl + F5. |
| Role admin tidak langsung berlaku setelah diubah di phpMyAdmin | Role disimpan di session saat login, sehingga akun harus logout lalu login ulang. |
| Menu Profil dan tampilan tamu belum berubah | File `template/sidebar.php` dan `module/barang/index.php` belum diganti dengan versi terbaru. Setelah diganti dan disimpan, tampilan sesuai. |
| Halaman `latihan3_database.php` dan `tambah_user.php` (Praktikum 10) tidak bisa menambah user lagi | Kolom `password_hash` kini wajib diisi (`NOT NULL`). Pembuatan user dilakukan lewat registrasi, sehingga halaman lama dibiarkan sebagai arsip latihan. |

## 11. Catatan Keamanan

- Password tidak disimpan sebagai teks biasa; hanya hasil `password_hash()`.
- Semua query yang menerima input memakai prepared statement.
- Data pengguna yang ditampilkan di-escape dengan `htmlspecialchars()`.
- Session ID diperbarui setelah login dan session dihapus total saat logout.
- Pemeriksaan login dan role dilakukan di sisi server (router), bukan hanya dengan menyembunyikan menu.
- Logout lewat link (GET) cukup untuk latihan; pada aplikasi produksi sebaiknya memakai POST dan token CSRF.

---

# Praktikum 12 - Integrasi API dan Web Dinamis

Praktikum ini melanjutkan project Praktikum 10 dan 11 (folder `lab10_php_oop`, branch `praktikum-12`). Ditambahkan REST API sederhana untuk resource **artikel** yang mengirim dan menerima **JSON**, serta halaman yang memanggilnya dengan **Fetch API (AJAX)** tanpa reload halaman. Operasi yang mengubah data dilindungi autentikasi dari Praktikum 11.

**Identitas**

| | |
|---|---|
| Nama | Naysila Rahil Maulana |
| NIM | 312510143 |
| Kelas | I253C |

## Fitur

- Endpoint JSON `api/artikel.php` dengan method GET, POST, PUT, PATCH, dan DELETE.
- Halaman `artikel/api-demo` yang menampilkan daftar artikel dari API dengan status loading, data kosong, dan error.
- Form tambah artikel yang dikirim dengan Fetch (POST, body JSON) dan langsung memperbarui daftar tanpa reload.
- Validasi di server, prepared statement, status HTTP yang tepat, dan pesan error umum.
- Operasi tulis (POST, PUT, PATCH, DELETE) hanya untuk pengguna yang sudah login.

## Struktur Tambahan

```text
lab10_php_oop/
├── api/
│   └── artikel.php            [BARU] endpoint REST
├── assets/
│   └── js/
│       └── artikel-api.js     [BARU] Fetch: tampil dan tambah artikel
├── class/
│   └── Database.php           [DIPERLUAS] method artikel
├── module/
│   └── artikel/
│       └── api-demo.php       [BARU] halaman pemanggil API
├── index.php                  [DIUBAH] route artikel/api-demo
└── style.css                  [DIUBAH] gaya halaman API
```

## Database

Tabel baru `artikel` pada database `latihan_oop`:

```sql
CREATE TABLE artikel (
    id INT AUTO_INCREMENT PRIMARY KEY,
    judul VARCHAR(150) NOT NULL,
    isi TEXT NOT NULL
);

INSERT INTO artikel (judul, isi) VALUES
('Belajar API', 'API adalah antarmuka komunikasi antarperangkat lunak.'),
('Pengenalan JSON', 'JSON adalah format pertukaran data berbentuk teks.'),
('Uji Karakter HTML', '<b>Tebal</b> dan <script>alert("x")</script> harus tampil sebagai teks biasa.');
```

Data ketiga sengaja berisi tag HTML untuk menguji bahwa konten ditampilkan sebagai teks, bukan dieksekusi.

## Dokumentasi API

Base URL: `http://localhost/lab10_php_oop/api/artikel.php`

| Method | URL | Login | Body JSON | Respons sukses | Respons gagal |
|---|---|---|---|---|---|
| GET | `api/artikel.php` | Tidak | - | 200 dan daftar artikel | 500 |
| POST | `api/artikel.php` | Ya | `judul`, `isi` | 201 dan `id` | 400, 401, 500 |
| PUT | `api/artikel.php?id=N` | Ya | `judul`, `isi` | 200 | 400, 401, 404, 500 |
| PATCH | `api/artikel.php?id=N` | Ya | `judul` dan/atau `isi` | 200 | 400, 401, 404, 500 |
| DELETE | `api/artikel.php?id=N` | Ya | - | 200 | 400, 401, 404, 500 |
| Method lain | - | - | - | - | 405 (header `Allow`) |

### Format request dan response

GET:

```http
GET /lab10_php_oop/api/artikel.php
```

```json
{
  "success": true,
  "data": [
    { "id": "6", "judul": "Harga MCD Murah", "isi": "..." }
  ]
}
```

POST:

```http
POST /lab10_php_oop/api/artikel.php
Content-Type: application/json

{"judul": "Fetch API Praktikum 12", "isi": "Artikel ini dikirim lewat form."}
```

```json
{ "success": true, "message": "Artikel berhasil ditambahkan", "id": 7 }
```

Contoh respons error:

```json
{ "success": false, "message": "Silakan login terlebih dahulu" }
```

### Kode status yang dipakai

| Status | Arti | Contoh pada project |
|---|---|---|
| 200 | OK | GET, PUT, PATCH, DELETE berhasil |
| 201 | Created | POST berhasil dan data tersimpan |
| 400 | Bad Request | Judul atau isi kosong, `id` bukan angka |
| 401 | Unauthorized | POST, PUT, PATCH, DELETE tanpa login |
| 404 | Not Found | `id` artikel tidak ada |
| 405 | Method Not Allowed | Method di luar daftar yang didukung |
| 500 | Internal Server Error | Database tidak tersedia (pesan dibuat umum) |

## Autentikasi

- GET bersifat publik.
- POST, PUT, PATCH, dan DELETE memakai **session login** dari Praktikum 11. `api/artikel.php` memanggil `session_start()` sendiri karena dibuka langsung oleh Apache (tidak lewat `index.php`), lalu memeriksa `Auth::check()`.
- Jika belum login, server membalas **401 dalam bentuk JSON** (bukan redirect ke halaman login HTML), sehingga mudah ditangani oleh JavaScript.

## Cara Menjalankan

1. Jalankan **Apache** dan **MySQL** di XAMPP.
2. Pastikan project berada di `C:\xampp\htdocs\lab10_php_oop`.
3. Buat tabel `artikel` dengan SQL di atas (phpMyAdmin, database `latihan_oop`, tab SQL).
4. Buka `http://localhost/lab10_php_oop/api/artikel.php` untuk melihat JSON.
5. Login di `http://localhost/lab10_php_oop/auth/login` (daftar dulu di `/auth/register` jika belum punya akun).
6. Buka halaman demo: `http://localhost/lab10_php_oop/artikel/api-demo`.

## Penjelasan Kode

### `api/artikel.php`

- `header('Content-Type: application/json; charset=utf-8')` menandai bahwa respons berupa JSON.
- Method di luar GET, POST, PUT, PATCH, dan DELETE dibalas **405**.
- Body JSON dibaca dengan `file_get_contents('php://input')` lalu `json_decode()`, karena data JSON tidak masuk ke `$_POST`.
- `judul` dan `isi` dipangkas dengan `trim()` dan dibalas **400** jika kosong.
- `id` pada PUT, PATCH, DELETE divalidasi dengan `filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT)`, lalu keberadaan data dicek dengan `getArticle()` (dibalas **404** jika tidak ada).
- Semua query memakai **prepared statement** melalui class `Database`.
- `try ... catch` menangkap error tak terduga: detail dicatat dengan `error_log()`, sedangkan client hanya menerima pesan umum dengan status **500**.

### `assets/js/artikel-api.js`

- `loadArtikel()` memanggil API dengan `fetch()`, menampilkan "Memuat data...", memeriksa `response.ok` dan `result.success`, menampilkan "Belum ada artikel." jika data kosong, dan menampilkan pesan error jika gagal.
- Data dirender dengan `textContent` (bukan `innerHTML`) sehingga karakter HTML tampil sebagai teks dan aman dari XSS.
- `kirimArtikel()` menangani submit form: `event.preventDefault()`, kirim dengan `method: 'POST'`, header `Content-Type: application/json`, dan body `JSON.stringify(...)`. Setelah berhasil, form dikosongkan dan daftar dimuat ulang. Tombol dinonaktifkan selama request berjalan.

### Method baru pada `class/Database.php`

`getAllArticles()`, `getArticle($id)`, `insertArticle($judul, $isi)`, `updateArticle($id, $judul, $isi)`, dan `deleteArticle($id)`. Method publik ini dibuat karena properti `$conn` bersifat `protected`.

## Hasil dan Screenshot

### Respons JSON endpoint GET

![JSON GET](screenshots/p12-01-json-get-hasil.png)

### Halaman demo menampilkan daftar artikel dari API

Artikel "Uji Karakter HTML" tampil sebagai teks biasa dan script tidak dijalankan.

![Halaman demo](screenshots/p12-02-api-demo-daftar.png)

### Form Fetch berhasil menambah artikel tanpa reload

![Form Fetch berhasil](screenshots/p12-03-form-fetch-berhasil.png)

### DevTools Network: GET berstatus 200

![Network GET 200](screenshots/p12-04-network-get-200.png)

### POST tanpa login ditolak (401)

![POST tanpa login](screenshots/p12-05-post-tanpa-login-401.png)

### Input kosong ditolak server (400)

Kolom berisi spasi lolos atribut `required` di browser, tetapi ditolak oleh server.

![Validasi input kosong](screenshots/p12-06-validasi-input-kosong-400.png)

### Bukti data tersimpan di database

![Bukti database](screenshots/p12-07-bukti-database-artikel.png)

### Kegagalan jaringan menampilkan pesan error

![Gagal jaringan](screenshots/p12-08-gagal-jaringan.png)

### Tabel kosong menampilkan empty state

![Tabel kosong](screenshots/p12-09-tabel-kosong.png)

### Database tidak tersedia (500 dengan pesan umum)

![Error 500](screenshots/p12-10-error-500-db-mati.png)

### Pengayaan PUT, PATCH, DELETE

![PUT PATCH DELETE](screenshots/p12-11-api-put-patch-delete.png)

## Skenario Pengujian

| No | Skenario | Hasil |
|---|---|---|
| 1 | GET endpoint artikel | 200 dan JSON daftar artikel |
| 2 | GET saat tabel kosong | `data` berupa array kosong, halaman menampilkan "Belum ada artikel." |
| 3 | POST tanpa judul/isi | 400 dan pesan validasi |
| 4 | POST tanpa login | 401 dan JSON, bukan redirect HTML |
| 5 | POST valid setelah login | 201 dan data tersimpan di database |
| 6 | Method tidak didukung | 405 |
| 7 | Database tidak tersedia | 500 dengan pesan umum |
| 8 | Fetch gagal jaringan | Pesan error tampil di halaman |
| 9 | Data berisi karakter HTML | Tampil sebagai teks, script tidak dijalankan |
| 10 | PUT dan PATCH id valid | 200, data berubah |
| 11 | DELETE id valid | 200, data terhapus |
| 12 | DELETE id tidak ada | 404 |
| 13 | id tidak valid (`abc`) | 400 |
| 14 | Login dan CRUD barang Praktikum 10-11 | Tetap berfungsi |

## Keamanan API

| Praktik | Penerapan |
|---|---|
| Validasi di server | `judul`, `isi`, dan `id` diperiksa ulang di PHP |
| Prepared statement | Semua query artikel memakai `bind_param` |
| Status HTTP tepat | 200, 201, 400, 401, 404, 405, 500 |
| Pesan error umum | Detail exception hanya masuk `error_log` |
| Autentikasi | Operasi tulis wajib login, 401 berupa JSON |
| Anti-XSS | Data ditampilkan dengan `textContent` |
| Data sensitif | API hanya mengirim `id`, `judul`, `isi`; tidak ada password atau hash |
| CSRF | **Belum diimplementasikan.** Karena API memakai session cookie, perlindungan yang direncanakan adalah token CSRF, cookie `SameSite`, dan pemeriksaan header `Origin` |

## Kendala dan Solusi

| Kendala | Solusi |
|---|---|
| Endpoint menghasilkan 403 Forbidden | URL di address bar tertempel ganda (`artikel.phphttp://localhost/...`). Alamat diketik ulang dengan benar |
| `$conn` pada `Database` bersifat `protected` | Ditambah method publik pada class `Database` |
| CSS halaman API belum terbaca | Memastikan blok CSS ada di `style.css` folder utama, memeriksa lewat URL langsung, lalu refresh keras (Ctrl + F5) |
| Ada dua deklarasi `public function close()` di `Database.php` | Baris sisa salinan dihapus sehingga hanya satu `close()` |
| Console menampilkan `net::ERR_INTERNET_DISCONNECTED` | Mode Offline DevTools masih aktif dari tes jaringan; dikembalikan ke No throttling |
| Tulisan merah 404/400 di Console | Itu pencatatan otomatis browser untuk status 4xx, respons JSON dari server tetap benar |
| Menguji tabel kosong dan database mati | Tabel diganti nama jadi cadangan lalu dipulihkan; MySQL dimatikan sementara lalu dinyalakan lagi |

## Praktikum 13: Pengujian, Debugging, Audit Performa, dan Evaluasi Usability

Praktikum ini melanjutkan project Lab10Web (folder `lab10_php_oop`) pada branch `praktikum-13`. Aplikasi diuji secara fungsional, keamanan, performa, dan usability. Sebagai bahan uji ditambahkan fitur daftar artikel dengan pagination dan pencarian AJAX.

### Identitas

| Keterangan | Isi |
|---|---|
| Nama | Naysila Rahil Maulana |
| NIM | 312510143 |
| Kelas | I253C |
| Mata kuliah | Pemrograman Web, S1 Teknik Informatika, Universitas Pelita Bangsa |

### Lingkungan Pengujian

| Komponen | Versi |
|---|---|
| Sistem operasi | Windows 11 Home Single Language 26H2 (OS Build 26300.10251) |
| Browser | Microsoft Edge 159.0.4402.78 (Chromium 159.0.8154.113) |
| Web server | Apache 2.4.65 (XAMPP) |
| PHP | 8.5.12 (mysqli, mbstring) |
| Database | MariaDB 10.11.16, phpMyAdmin 5.2.3 |
| Alamat | `http://localhost/lab10_php_oop/` |

### Fitur dan File yang Ditambahkan atau Diubah

| File | Perubahan |
|---|---|
| `api/artikel-list.php` | Baru. Endpoint GET dengan parameter `q` dan `page`; mengembalikan `data` dan `pagination` (10 data per halaman) |
| `class/Database.php` | Ditambah `countArticles()`, `searchArticles()`, dan `likePattern()` (prepared statement) |
| `module/artikel/index.php` | Diganti menjadi halaman daftar artikel dengan kotak cari dan pagination |
| `assets/js/artikel-list.js` | Baru. Fetch, debounce 350 ms, render dengan `textContent` |
| `style.css` | Ditambah gaya daftar artikel |
| `template/header.php` | CSS dipanggil dengan versi otomatis: `style.css?v=<filemtime>` |

Contoh respons `GET /lab10_php_oop/api/artikel-list.php?q=PHP&page=1`:

```json
{
  "success": true,
  "data": [{ "id": 15, "judul": "Belajar PHP bagian 9", "isi": "..." }],
  "pagination": { "current_page": 1, "per_page": 10, "total": 9, "total_pages": 1 }
}
```

### Hasil Pengujian (15 Test Case)

| ID | Skenario | Status |
|---|---|---|
| TC-01 | Login valid | PASS |
| TC-02 | Login dengan password salah | PASS |
| TC-03 | Akses halaman terlindungi tanpa sesi | PASS |
| TC-04 | Logout lalu tombol Back | PASS |
| TC-05 | Validasi registrasi (password 7 karakter) | PASS |
| TC-06 | Tambah barang | PASS |
| TC-07 | Ubah barang (stok 3 menjadi 77) | PASS |
| TC-08 | Hapus barang | PASS |
| TC-09 | API berhasil (`q=PHP`) | PASS |
| TC-10 | API gagal (DELETE id tidak ada, 404) | PASS |
| TC-11 | Pembatasan role (403 pada `admin/users`) | PASS |
| TC-12 | Route tidak terdaftar (404) | PASS |
| TC-13 | Karakter khusus pencarian `%` dan `_` | FAIL, lalu PASS setelah perbaikan |
| TC-14 | Keamanan tampilan (tag HTML tampil sebagai teks) | PASS |
| TC-15 | Pagination dan pencarian AJAX (AJ-01 sampai AJ-08) | PASS |

Skenario tambahan yang diuji: data kosong, kata kunci `<b>`, `<script>alert(1)</script>`, dan `' OR '1'='1`, `page=99`, `page=0`, `page=-5`, serta server gagal (MySQL dimatikan).

### Temuan Debugging

1. **Wildcard LIKE pada pencarian (diperbaiki).** Mencari `%` menampilkan 30 data (semua), seharusnya 1 data. Penyebabnya kata kunci langsung disambung ke pola `LIKE`, sehingga `%` dan `_` bekerja sebagai wildcard. Perbaikan: method `likePattern()` yang menetralkan karakter tersebut dengan `addcslashes()`. Setelah perbaikan, pencarian `%` menghasilkan 1 data dan uji regresi pencarian lain tetap benar.
2. **CSS baru tidak terbaca karena cache (diperbaiki).** Alamat CSS diberi versi otomatis dengan `filemtime()` pada `template/header.php`.
3. Rekomendasi tanpa perubahan kode: `page` di luar rentang membalas `success: true` dengan data kosong; tipe `id` berbeda antara `api/artikel.php` (string) dan `api/artikel-list.php` (integer).

Kode perbaikan pada `class/Database.php`:

```php
private function likePattern($keyword)
{
    // Netralkan karakter khusus LIKE (\, %, _) agar dicari sebagai teks biasa.
    return '%' . addcslashes($keyword, '\\%_') . '%';
}
```

### Audit Performa

Kondisi pengukuran: jendela InPrivate, Network dengan Disable cache, tanpa throttling, Lighthouse mode Navigation, Desktop, kategori Performance.

| Indikator | Login | Barang (sebelum) | Barang (sesudah) |
|---|---|---|---|
| Request | 3 | 9 | 9 |
| Transferred | 37,0 kB | 307 kB | 166 kB |
| Finish | 84 ms | 96 ms | 91 ms |
| Load | - | 75 ms | 75 ms |
| Skor Lighthouse | 100 | 100 | 100 |

Optimasi yang diterapkan: gambar barang terbesar (`brg_6b1d7f13e233a0.06343512.jpg`) diperkecil dari 1600x1600 (179 kB) menjadi 600x600 (37,2 kB). Transfer halaman barang turun sekitar 46%. Karena diuji di localhost, waktu muat tidak berubah berarti. Rekomendasi lanjutan: Cache-Control untuk file statis dan memperkecil `favicon.ico` (31,2 kB).

### Evaluasi Usability

Dilakukan pada 3 responden (R1, R2, R3) dengan 5 tugas (login, mencari menu, tambah data, ubah data, logout). Seluruh 15 pengerjaan berhasil tanpa bantuan.

| Tugas | Berhasil | Rata-rata waktu |
|---|---|---|
| U-01 Login | 3 dari 3 | 10,0 detik |
| U-02 Cari menu daftar barang | 3 dari 3 | 3,0 detik |
| U-03 Tambah barang | 3 dari 3 | 21,0 detik |
| U-04 Ubah stok | 3 dari 3 | 12,0 detik |
| U-05 Logout | 3 dari 3 | 3,0 detik |

Rata-rata kuesioner (skala 1 sampai 5): 3,67. Nilai tertinggi: form mudah diisi dan kemudahan secara keseluruhan (4,33). Nilai terendah: halaman login mudah dipahami dan kejelasan pesan berhasil atau gagal (3,00). Karena n = 3, hasil bersifat indikatif dan tidak digeneralisasi. Identitas responden tidak dicantumkan.

### Screenshot

| No | Keterangan | File |
|---|---|---|
| 1 | Respons JSON endpoint pagination | `screenshots/p13-01-json-endpoint-pagination.png` |
| 2 | Daftar artikel halaman 1 | `screenshots/p13-02-daftar-halaman-1.png` |
| 3 | Daftar artikel halaman 2 | `screenshots/p13-03-daftar-halaman-2.png` |
| 4 | Pencarian yang cocok | `screenshots/p13-04-cari-php-cocok.png` |
| 5 | Pencarian tanpa hasil | `screenshots/p13-05-cari-tidak-ditemukan.png` |
| 6 | Network: Fetch dan JSON | `screenshots/p13-06-network-fetch-json.png` |
| 7 | Bug `%` sebelum perbaikan | `screenshots/p13-07-kata-kunci-persen.png` |
| 8 | Server gagal | `screenshots/p13-08-server-gagal.png` |
| 9 | TC-03 akses tanpa sesi | `screenshots/p13-09-tc03-akses-tanpa-sesi.png` |
| 10 | TC-02 login gagal | `screenshots/p13-10-tc02-login-gagal.png` |
| 11 | TC-12 route 404 | `screenshots/p13-11-tc12-route-404.png` |
| 12 | TC-05 validasi registrasi | `screenshots/p13-12-tc05-validasi-registrasi.png` |
| 13 | TC-11 role 403 | `screenshots/p13-13-tc11-role-403.png` |
| 14 | TC-06 barang tersimpan | `screenshots/p13-14-tc06-barang-tersimpan.png` |
| 15 | TC-10 API 404 di Console | `screenshots/p13-15-tc10-api-404-console.png` |
| 16 | TC-04 Back setelah logout | `screenshots/p13-16-tc04-back-setelah-logout.png` |
| 17 | Perbaikan `%` sesudah | `screenshots/p13-17-perbaikan-persen-sesudah.png` |
| 18 | Error log koneksi | `screenshots/p13-18-error-log-koneksi.png` |
| 19 | `page` di luar rentang | `screenshots/p13-19-page-di-luar-rentang.png` |
| 20 | Network barang sebelum | `screenshots/p13-20-network-barang-sebelum.png` |
| 21 | Lighthouse login | `screenshots/p13-21-lighthouse-login.png` |
| 22 | Lighthouse barang sebelum | `screenshots/p13-22-lighthouse-barang-sebelum.png` |
| 23 | Network barang sesudah | `screenshots/p13-23-network-barang-sesudah.png` |
| 24 | Lighthouse barang sesudah | `screenshots/p13-24-lighthouse-barang-sesudah.png` |

### Cara Menjalankan

1. Jalankan Apache dan MySQL pada XAMPP.
2. Buka `http://localhost/lab10_php_oop/artikel/index` untuk halaman daftar artikel.
3. Endpoint: `http://localhost/lab10_php_oop/api/artikel-list.php?q=PHP&page=1`