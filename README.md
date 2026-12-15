# Staylo - Sistem Reservasi Hotel

Staylo adalah aplikasi web reservasi hotel untuk mengelola tipe kamar, data kamar, dan reservasi tamu, mulai dari pemesanan sampai check-out. Project ini dibuat sebagai **Ujian Praktik Pemrograman Web (Berbasis Project)**.

| | |
|---|---|
| **Nama** | NAMA_LENGKAP |
| **NIM** | NIM |
| **Mata Kuliah** | Pemrograman Web |

## Video Demo

Tonton demo aplikasi di YouTube: **[https://youtu.be/zpopYzMUdOw](https://youtu.be/zpopYzMUdOw?is=pFfqb0w3H62cwkOC)**

## Teknologi

| Bagian | Teknologi |
|---|---|
| Front End | HTML, CSS, JavaScript, Bootstrap 5 |
| Back End | PHP Native (PDO) |
| Database | MySQL |
| Tools | VS Code, XAMPP, Browser |

## Fitur

- **Autentikasi:** login dan logout, password disimpan dengan `password_hash()` dan dicek dengan `password_verify()`.
- **Dashboard:** total kamar, kamar terisi, check-in hari ini, pendapatan, dan reservasi terbaru.
- **CRUD lengkap** untuk tiga modul: Tipe Kamar, Kamar, dan Reservasi.
- **Pencarian** di setiap modul, ditambah filter status pada reservasi.
- **Alur status reservasi:** Dipesan, Check-in, Check-out, atau Batal.
- **Cek bentrok tanggal**, sehingga kamar yang sama tidak bisa dipesan dua kali pada tanggal yang tumpang tindih.
- **Cek kapasitas kamar** dan **perhitungan total otomatis** (jumlah malam x harga per malam).
- **Validasi form** di JavaScript dan di sisi server.
- **Responsive**, tampil baik di desktop dan HP.
- **Keamanan:** prepared statements (PDO), proteksi CSRF, dan output di-escape dengan `htmlspecialchars()`.

## Struktur Folder

```
staylo/
├── assets/
│   ├── css/style.css
│   └── js/app.js
├── database/
│   └── UAS_PemrogramanWeb_NIM_Nama.sql
├── includes/
│   ├── header.php
│   └── footer.php
├── config.php
├── index.php
├── login.php
├── logout.php
├── dashboard.php
├── tipe.php / tipe_form.php
├── kamar.php / kamar_form.php
├── reservasi.php / reservasi_form.php
├── status.php
├── hapus.php
└── README.md
```

## Struktur Database

```
tipe_kamar (1) ──< kamar (1) ──< reservasi
users (data akun login)
```

| Tabel | Fungsi |
|---|---|
| `users` | Akun untuk login |
| `tipe_kamar` | Jenis kamar, kapasitas, dan harga per malam |
| `kamar` | Nomor kamar, lantai, tipe, dan status (Tersedia / Maintenance) |
| `reservasi` | Data tamu, kamar, tanggal, total, dan status reservasi |

## Cara Instalasi (Localhost dengan XAMPP)

### 1. Siapkan XAMPP
Install XAMPP, buka **XAMPP Control Panel**, lalu klik **Start** pada **Apache** dan **MySQL**.

### 2. Ekstrak dan letakkan project
1. Ekstrak file `UAS_PemrogramanWeb_5025251248_Maulana Bagas Rizqi Pratama`.
2. Pastikan nama foldernya `staylo`, lalu salin ke `C:\xampp\htdocs\`.
3. Hasil akhirnya: `C:\xampp\htdocs\staylo\login.php` harus ada.

### 3. Ganti file database
Setelah mengekstrak ZIP, lakukan langkah ini pada folder `staylo/database/`:

1. **Hapus semua isi** folder `database`.
2. **Letakkan** file `UAS_PemrogramanWeb_5025251248_Maulana Bagas Rizqi Pratama.sql` ke dalam folder `database` tersebut.

> File `.sql` ini adalah hasil export database final dari phpMyAdmin, jadi pastikan hanya file ini yang ada di folder `database`.

### 4. Import database
1. Buka `http://localhost/phpmyadmin`.
2. Jika file `.sql` **tidak** berisi perintah `CREATE DATABASE`, buat dulu database kosong bernama **`staylo`** (menu **New**, isi nama `staylo`, pilih collation `utf8mb4_general_ci`, klik **Create**) lalu pilih database tersebut.
3. Klik tab **Import**, pilih `database/UAS_PemrogramanWeb_NIM_Nama.sql`, lalu klik **Import**.
4. Pastikan database `staylo` berisi 4 tabel: `users`, `tipe_kamar`, `kamar`, `reservasi`.

### 5. Cek konfigurasi
Koneksi database ada di `config.php`. Pengaturan bawaan XAMPP:

```php
host     : localhost
database : staylo
username : root
password : (kosong)
```

### 6. Jalankan aplikasi
Buka browser dan akses:

```
http://localhost/staylo/
```

## Akun Login

| Username | Password |
|---|---|
| `admin` | `admin123` |

## Cara Penggunaan Singkat

1. Login dengan akun di atas.
2. Tambahkan **Tipe Kamar** (misalnya Standard, Deluxe), lalu tambahkan **Kamar** dengan tipe tersebut.
3. Buka menu **Reservasi** dan klik **Buat reservasi**. Total biaya dihitung otomatis.
4. Ubah status lewat tombol di kolom kanan tabel reservasi:
   - **Dipesan** -> klik **Check-in** atau **Batalkan**
   - **Check-in** -> klik **Check-out**
5. Pantau ringkasan di **Dashboard**.

## Troubleshooting

| Masalah | Solusi |
|---|---|
| Halaman tidak bisa dibuka | Pastikan Apache sudah Start. Jika port 80 bentrok, ubah port Apache di XAMPP |
| "Koneksi database gagal" | Pastikan MySQL sudah Start dan database `staylo` sudah diimport |
| Error 404 | Pastikan `login.php` berada langsung di `htdocs/staylo/`, bukan di dalam folder bersarang |
| Tampilan tanpa gaya | Bootstrap dimuat dari CDN, jadi perangkat harus terhubung ke internet |

## Lisensi

Project ini dibuat untuk keperluan akademik.
