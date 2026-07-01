# EVENT MANAGEMENT SYSTEM

## Deskripsi

Event Management System adalah aplikasi berbasis web yang dibuat menggunakan PHP Native dan MySQL untuk mengelola data pendaftaran peserta event. Aplikasi ini memiliki fitur login, registrasi, pengelolaan data event, laporan, serta export data ke PDF dan Excel.

---

## Identitas Mahasiswa

- **Nama** : EvanAngkasaPutra
- **NIM** : 251011700423
- **Program Studi** : Sistem Informasi
- **Fakultas** : Ilmu Komputer
- **Universitas** : Universitas Pamulang

---

## Teknologi yang Digunakan

- PHP Native
- MySQL / MariaDB
- Bootstrap 5
- JavaScript
- CSS
- FPDF

---

## Fitur Aplikasi

- Login User
- Register User
- Dashboard
- CRUD Data Pendaftaran Event
- Upload Bukti Pembayaran
- Pencarian Data
- Detail Data Event
- Laporan Data Event
- Export PDF
- Export Excel
- Logout

---

## Struktur Folder

```
WEB2
└── event_management_system
    ├── app
    │   ├── Controllers
    │   ├── Models
    │   └── Views
    ├── assets
    │   ├── css
    │   ├── img
    │   ├── js
    │   └── uploads
    ├── config
    ├── database
    ├── vendor
    ├── export_excel.php
    ├── export_pdf.php
    ├── index.php
    ├── logout.php
    └── README.md
```

---

## Database

Nama Database:

```
db_event_management
```

File Database:

```
database/db_event_management.sql
```

---

## Cara Menjalankan Aplikasi

1. Jalankan Apache dan MySQL pada XAMPP.
2. Import file `db_event_management.sql` ke phpMyAdmin.
3. Salin folder `event_management_system` ke dalam folder `WEB2`.
4. Simpan folder `WEB2` di dalam `htdocs` XAMPP.
5. Buka browser.
6. Jalankan aplikasi melalui alamat:

```
http://localhost/WEB2/event_management_system
```

---

## Akun Login

Silakan membuat akun baru melalui halaman Register, kemudian login menggunakan akun tersebut.

---

## Screenshot

Tambahkan screenshot aplikasi pada bagian ini apabila diperlukan.

---

## Lisensi

Project ini dibuat untuk memenuhi tugas UAS Mata Kuliah Pemrograman Web 2.

© 2026 Universitas Pamulang