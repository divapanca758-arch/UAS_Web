# UAS_Web
# Portal Artikel
**Project UAS Pemrograman Web**

# Diva Oktiana Panca Ramadani
# 312510313
# I253C

## 1. Deskripsi
Portal Artikel adalah aplikasi web sederhana untuk mengelola dan membaca artikel. Aplikasi dibangun dengan PHP berorientasi objek, struktur modular, routing melalui `.htaccess`, Tailwind CSS, dan MySQL.

Ada dua role. **Admin** mengelola artikel, sedangkan **user** membaca dan mencari artikel.

## 2. Fitur
| Fitur | Admin | User |
|---|---|---|
| Login dan logout | Ya | Ya |
| Melihat daftar artikel | Ya | Ya |
| Pencarian, filter, urutan, pagination | Ya | Ya |
| Tambah, ubah, hapus artikel | Ya | Tidak |

Daftar menampilkan cuplikan isi (150 karakter pertama), 5 artikel per halaman.

## 3. Teknologi
- PHP 8.1 ke atas (`mysqli`, `mbstring`)
- MySQL atau MariaDB
- Apache dengan `mod_rewrite`
- Tailwind CSS 3.4.17 lewat CDN (perlu internet)
- JavaScript Fetch API

## 4. Struktur direktori
```
lab10_uas/
├── .htaccess                 # rewrite URL dan blokir file sensitif
├── index.php                 # front controller: routing, sesi, role
├── config.php                # pengaturan database
├── database.sql              # skema dan data awal
├── class/
│   ├── Database.php          # koneksi dan prepared statement
│   └── Artikel.php           # cari, ambil, simpan, hapus artikel
├── module/
│   ├── auth/login.php        # form dan proses login
│   └── artikel/
│       ├── index.php         # daftar artikel
│       ├── form.php          # tambah dan ubah
│       └── hapus.php         # hapus
├── template/
│   ├── header.php
│   └── footer.php
├── api/artikel-list.php      # data JSON
└── assets/js/artikel-list.js # pencarian dan pagination
```

## 5. Instalasi di XAMPP
1. Salin folder `lab10_uas` ke `xampp/htdocs`.
2. Jalankan Apache dan MySQL.
3. Buka `http://localhost/phpmyadmin`, lalu impor `database.sql`.
4. Sesuaikan `config.php` jika username atau password MySQL berbeda.
5. Buka `http://localhost/lab10_uas/`.

Jika halaman selain beranda menampilkan 404, pastikan `mod_rewrite` aktif dan `AllowOverride All` pada konfigurasi Apache.

### Akun demo
| Role | Username | Password |
|---|---|---|
| Admin | `admin` | `admin123` |
| User | `user` | `user123` |

## 6. Database
**users**
| Kolom | Tipe | Keterangan |
|---|---|---|
| id | INT | Primary key |
| username | VARCHAR(50) | Unik |
| password | VARCHAR(255) | Hash bcrypt |
| role | ENUM | `admin` atau `user` |

**artikel**
| Kolom | Tipe | Keterangan |
|---|---|---|
| id | INT | Primary key |
| judul | VARCHAR(150) | Judul artikel |
| kategori | VARCHAR(30) | Teknologi, Pendidikan, Olahraga |
| isi | TEXT | Isi artikel |

## 7. Routing
`.htaccess` mengarahkan request yang bukan file ke `index.php`. Alamat kemudian dipecah menjadi modul, aksi, dan id. Contoh: `/artikel/ubah/3` berarti modul `artikel`, aksi `ubah`, id `3`.

| Rute | Metode | Fungsi | Akses |
|---|---|---|---|
| `/login` | GET, POST | Masuk | Semua |
| `/logout` | POST | Keluar | Login |
| `/artikel` | GET | Daftar | Login |
| `/artikel/tambah` | GET, POST | Tambah | Admin |
| `/artikel/ubah/{id}` | GET, POST | Ubah | Admin |
| `/artikel/hapus` | POST | Hapus | Admin |
| `/api/artikel` | GET | Data JSON | Login |

## 8. Penjelasan program
**Alur request:** browser → `.htaccess` → `index.php` → pemeriksaan token dan sesi → pemeriksaan role → modul → tampilan.

**OOP:** `Database` membungkus koneksi `mysqli` dan method `run()` untuk prepared statement. `Artikel` menerima objek `Database` lewat constructor dan menyediakan `cari()`, `find()`, `simpan()`, dan `hapus()`. Method `simpan()` melakukan INSERT jika id kosong dan UPDATE jika id ada.

**Login:** password diperiksa dengan `password_verify()`. Setelah berhasil, ID sesi dibuat ulang dan username serta role disimpan di sesi.

**Role:** tombol admin disembunyikan dari user. Server juga menolak rute admin dengan status 403, sehingga akses langsung lewat URL tidak bisa.

**Pencarian dan filter:** kata kunci dicocokkan dengan judul atau isi. Hasil dapat disaring per kategori dan diurutkan terbaru atau terlama. Request dikirim 350 ms setelah pengguna berhenti mengetik (debounce).

**Pagination:** memakai `LIMIT` dan `OFFSET`, dengan `offset = (halaman - 1) × 5`.

**Responsif:** tampilan dirancang mobile first. Filter tersusun satu kolom di ponsel dan empat kolom di layar lebih lebar.

## 9. Keamanan
- Prepared statement untuk mencegah SQL injection
- `htmlspecialchars()` dan `textContent` untuk mencegah XSS
- Token CSRF pada setiap request POST
- Password disimpan sebagai hash
- Folder `class`, `module`, `template`, serta `config.php` dan file `.sql` tidak bisa dibuka langsung

## 10. Screenshot
Simpan gambar di folder `screenshots/` dengan nama berikut.

### Login
![Login](screenshots/login.png)
### Daftar artikel admin
![Admin](screenshots/admin.png)
### Daftar artikel user
![User](screenshots/user.png)
### Tambah artikel
![Tambah](screenshots/tambah.png)
### Ubah artikel
![Ubah](screenshots/ubah.png)
### Konfirmasi hapus
![Hapus](screenshots/hapus.png)
### Pencarian dan filter
![Cari](screenshots/cari.png)
### Pagination
![Pagination](screenshots/pagination.png)
### Tampilan ponsel
![Mobile](screenshots/mobile.png)

## 11. Pengujian
| Skenario | Hasil yang diharapkan | Status |
|---|---|---|
| Login benar | Masuk ke daftar | |
| Password salah | Muncul pesan error | |
| Buka `/artikel` tanpa login | Dialihkan ke login | |
| User membuka `/artikel/tambah` | Ditolak (403) | |
| Tambah, ubah, hapus oleh admin | Data berubah sesuai aksi | |
| Cari kata kunci | Hanya data cocok | |
| Filter kategori | Hanya kategori terpilih | |
| Pindah halaman | Data berikutnya tampil | |
| Logout | Kembali ke login | |

## 12. Keterbatasan
Belum ada registrasi, pengelolaan akun, halaman detail artikel, dan unggah gambar.

## 13. Tautan
- Repository: (isi)
- Video demo (maks. 10 menit): (isi link YouTube)
- Demo aplikasi: (isi link hosting)
- Dokumentasi PDF: (isi)
