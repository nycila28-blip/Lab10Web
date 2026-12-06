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