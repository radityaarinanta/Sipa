# SIPA (Sistem Pelacakan Alumni) 

SIPA adalah platform dashboard berbasis web yang dirancang untuk mengelola, melacak, dan memvisualisasikan data alumni secara profesional. Sistem ini memungkinkan administrator untuk memverifikasi data pekerjaan alumni, memantau statistik sebaran lulusan, dan melakukan pencarian data secara efisien.

## Fitur Utama

- **Dashboard Statistik Real-time**: Menampilkan jumlah alumni tervalidasi, perlu validasi, dan data yang belum jelas menggunakan grafik interaktif (Chart.js).
- **Sistem Validasi Ganda**: Proses validasi alumni yang aman dengan verifikasi NIM untuk memastikan integritas data.
- **Pencarian & Filter Canggih**: Filter data berdasarkan status validasi dan pencarian global (Nama, NIM, Fakultas, Prodi) yang responsif.
- **Data Enrichment (Lazy Loading)**: Secara otomatis menghasilkan estimasi profil profesional (LinkedIn, Perusahaan, Posisi) untuk data yang belum divalidasi guna mempermudah proses pelacakan.
- **Keamanan Sesi**: Dilengkapi sistem login administrator yang aman dengan manajemen token sesi.

## Tech Stack

- **Frontend**: HTML5, Vanilla JavaScript (ES6+), Tailwind CSS (Styling), Chart.js (Visualisasi).
- **Backend**: PHP 8.x (API-based).
- **Database**: MySQL
- **Library**: PapaParse (CSV Processing), XLSX (Excel Support), FontAwesome (Icons).

## Struktur Proyek

```text
├── api/
│   ├── alumni.php      # Endpoint untuk mengambil data alumni dengan filter
│   ├── stats.php       # Endpoint untuk kalkulasi statistik dashboard
│   ├── login.php       # Handler autentikasi administrator
│   ├── validate.php    # Handler proses validasi alumni
│   └── db.php          # Koneksi database & konfigurasi CORS
├── js/
│   ├── config.js       # Konfigurasi global & mapping kolom
│   └── utils.js        # Fungsi pembantu (Formatting, Shuffling, Sanitasi)
├── css/
│   └── styles.css      # Custom styling & efek visual (Glassmorphism)
├── img/                # Aset gambar & branding
├── sql/
│   ├── create_table.sql # Script pembuatan tabel & query optimasi
│   └── import_csv.py    # Script otomasi import data dari CSV ke MySQL
├── .env                # Manajemen kredensial (Database & Admin)
├── index.html          # Halaman utama aplikasi
└── data.csv            # Sumber data mentah (untuk mode fallback)
```

## Panduan Instalasi Lengkap

Ikuti langkah-langkah di bawah ini untuk menjalankan project SIPA di lingkungan lokal (Localhost):

### 1. Persiapan Lingkungan (Local Server)
- Pastikan Anda sudah menginstal **XAMPP** (atau Laragon/WAMP).
- Aktifkan modul **Apache** dan **MySQL** pada XAMPP Control Panel.
- Pindahkan folder project `SIPA` ke dalam direktori `C:\xampp\htdocs\`.

### 2. Konfigurasi Database (via phpMyAdmin)
- Buka browser dan akses `http://localhost/phpmyadmin`.
- Buat database baru dengan nama `alumni` (atau nama lain).
- Pilih database tersebut, lalu klik tab **SQL**.
- Buka file `sql/create_table.sql` di editor teks, salin seluruh kodenya, dan tempelkan ke kolom SQL di phpMyAdmin, lalu klik **Go**.
- Tabel `alumni` akan otomatis terbuat dengan struktur yang benar.

### 3. Konfigurasi File .env
- Buka file `.env` di folder project.
- Pastikan pengaturannya sesuai dengan database Anda:
  ```env
  DB_HOST=localhost
  DB_NAME=alumni
  DB_USER=root
  DB_PASS=
  ADMIN_USERNAME=admin
  ADMIN_PASSWORD=password
  ```
- *Catatan*: `DB_USER` default XAMPP adalah `root` dan `DB_PASS` biasanya dikosongkan.

### 4. Proses Import Data (Pilih salah satu cara)

#### Opsi A: Menggunakan phpMyAdmin (Mudah)
1. Buka database `alumni` di phpMyAdmin, pilih tabel `alumni`.
2. Klik tab **Import**.
3. Pilih file `data.csv` dari folder project.
4. Pada bagian format, pilih **CSV**.
5. Centang opsi **"Ignore first line of file"** (agar header tidak ikut masuk).
6. Klik **Import** di bagian bawah.

#### Opsi B: Menggunakan Script Python (Otomatis)
1. Pastikan Python sudah terinstal di komputer Anda.
2. Buka terminal/CMD di folder project dan instal dependensi:
   `pip install pandas sqlalchemy pymysql`
3. Jalankan script import:
   `python sql/import_csv.py`
4. Script ini akan otomatis membersihkan duplikat dan mengisi status data.

### 5. Menjalankan Aplikasi
- Buka browser dan akses: `http://localhost/SIPA/`
- Masukkan `Username` dan `Password` sesuai yang Anda atur di file `.env`.
- Selamat! SIPA Dashboard kini siap digunakan.

## Penjelasan 



### 1. Status Data
Sistem membagi alumni ke dalam 3 kategori:
- **Tervalidasi**: Data yang sudah diverifikasi oleh admin atau memiliki data pekerjaan lengkap.
- **Perlu Divalidasi**: Data yang baru diimport dan belum diperiksa.
- **Data Belum Jelas**: Data yang masuk adalah data yang memerlukan perhatian khusus karena informasi yang minim atau belum jelas.

### 2. Keamanan Validasi
Saat admin menekan tombol "Validasi", sistem akan meminta konfirmasi berupa pengetikan ulang **NIM Alumni**. Hal ini mencegah kesalahan klik dan memastikan admin benar-benar sedang memproses profil yang dimaksud.

---

**SIPA Dashboard**
