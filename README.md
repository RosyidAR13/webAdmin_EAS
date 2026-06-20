# SIM Alumni Career Tracker

Sistem Manajemen Hubungan Alumni dan Pelacakan Kerja berbasis PHP Native + MySQL. Tampilan memakai tema dashboard adminHMD dari file template yang diberikan.

## Fitur Utama

1. Login admin berbasis session.
2. Dashboard ringkasan alumni, status kerja, lowongan aktif, dan aktivitas hubungan alumni.
3. CRUD Data Alumni.
4. CRUD Perusahaan Mitra.
5. CRUD Lowongan Kerja.
6. CRUD Pelacakan Kerja/Lamaran Alumni.
7. CRUD Hubungan Alumni: WhatsApp, Email, Telepon, Tracer Study, Event, dan Konseling Karier.
8. Laporan status kerja, lamaran, follow up, dan export CSV alumni.
9. Kelola admin user.

## Kebutuhan

- XAMPP dengan Apache dan MySQL aktif.
- PHP 8.x direkomendasikan.
- Browser modern.

## Cara Instalasi di XAMPP

1. Ekstrak folder `alumni-career-tracker` ke:
   `C:/xampp/htdocs/`
2. Jalankan XAMPP Control Panel.
3. Start `Apache` dan `MySQL`.
4. Buka browser, masuk ke:
   `http://localhost/phpmyadmin`
5. Import database:
   - Klik menu **Import**.
   - Pilih file: `alumni-career-tracker/database/alumni_career_tracker.sql`
   - Klik **Go/Kirim**.
6. Buka aplikasi:
   `http://localhost/alumni-career-tracker/login.php`

## Akun Login Demo

- Email: `admin@kampus.ac.id`
- Password: `admin123`

Akun tambahan:
- Email: `bkk@kampus.ac.id`
- Password: `admin123`

## Konfigurasi Database

File konfigurasi ada di:
`config/database.php`

Default XAMPP:

```php
$host = 'localhost';
$dbname = 'sim_alumni_career';
$username = 'root';
$password = '';
```

Ubah bagian tersebut bila MySQL lokal memakai username/password berbeda.

## Struktur Folder

```text
alumni-career-tracker/
├── assets/                     # Asset CSS, JS, icon, dan gambar tema
├── config/                     # Koneksi database dan helper
├── database/                   # File SQL MySQL
├── partials/                   # Header, sidebar, footer
├── index.php                   # Dashboard
├── login.php                   # Login admin
├── alumni.php                  # Daftar alumni
├── alumni_form.php             # Tambah/edit alumni
├── alumni_view.php             # Detail alumni
├── companies.php               # Daftar perusahaan
├── jobs.php                    # Lowongan kerja
├── applications.php            # Pelacakan kerja/lamaran
├── interactions.php            # Hubungan alumni
├── reports.php                 # Laporan dan export CSV
└── users.php                   # Kelola admin
```

## Catatan

- Sistem ini memakai PHP Native agar mudah dijalankan di XAMPP tanpa Composer.
- Database sudah berisi data contoh agar dashboard langsung menampilkan isi setelah import SQL.
- Semua proses tambah, edit, hapus, pencarian, filter, dan laporan mengambil data dari MySQL.
