<div align="center">

# 📋 Pusat Kuesioner Penelitian

**Satu tempat buat nemuin semua kuesioner penelitian mahasiswa UIN Sultan Aji Muhammad Idris Samarinda.**


![Laravel](https://img.shields.io/badge/Laravel-FF2D20?style=flat&logo=laravel&logoColor=white)
![PHP](https://img.shields.io/badge/PHP-777BB4?style=flat&logo=php&logoColor=white)
![Vite](https://img.shields.io/badge/Vite-646CFF?style=flat&logo=vite&logoColor=white)
![Method](https://img.shields.io/badge/Method-Waterfall-blue)
![Testing](https://img.shields.io/badge/Black%20Box%20Test-10%2F10%20passed-brightgreen)
![License](https://img.shields.io/badge/License-MIT-lightgrey)

</div>

---

## 📖 Daftar Isi

- [Latar Belakang & Masalah](#-latar-belakang--masalah)
- [Solusi](#-solusi)
- [Fitur](#-fitur)
- [Alur Kerja](#-alur-kerja)
- [Tech Stack](#-tech-stack)
- [Perancangan Sistem](#-perancangan-sistem)
- [Instalasi](#-instalasi)
- [Pengujian](#-pengujian)
- [Batasan](#-batasan)
- [Roadmap](#-roadmap)
- [Tim Pengembang](#-tim-pengembang)

---

## 🔥 Latar Belakang & Masalah

Mahasiswa butuh responden buat skripsi dan tugas akademik, dan kuesioner biasanya disebar lewat grup WhatsApp. Di sinilah masalahnya mulai:

| # | Masalah | Dampak |
|---|---------|--------|
| 1 | Link kuesioner **tertimbun** chat lain di grup | Susah ditemukan lagi, calon responden keburu lupa |
| 2 | **Tidak ada wadah khusus** untuk kuesioner mahasiswa | Informasi tersebar di banyak grup dan media sosial |
| 3 | Tidak ada **kurasi** sebelum link dibagikan | Informasi kuesioner bercampur dan tidak terstruktur |
| 4 | Tidak ada info **batas waktu, target responden, estimasi durasi** | Responden tidak tahu apakah kuesioner masih relevan buat mereka |

> Temuan ini berasal dari observasi awal terhadap penyebaran tautan kuesioner mahasiswa di grup WhatsApp.

## 💡 Solusi

**Pusat Kuesioner** adalah sistem informasi berbasis web yang berfungsi sebagai **direktori terpusat** untuk kuesioner penelitian mahasiswa UINSI Samarinda.

- Mahasiswa **mendaftarkan** info kuesioner beserta link formulir eksternal (Google Forms, dsb.)
- **Admin memverifikasi** pengajuan sebelum dipublikasikan
- Kuesioner yang disetujui tampil di **halaman jelajah** dengan fitur **cari dan filter** (kategori, program studi)
- Responden tinggal klik, lalu diarahkan ke formulir eksternal

> ⚠️ **Penting:** sistem ini **bukan** form builder dan **tidak menyimpan jawaban responden**. Pembuatan pertanyaan dan pengumpulan jawaban tetap di platform eksternal. Fokus sistem ini cuma pengelolaan dan distribusi informasi kuesioner.

---

## ✨ Fitur

Sistem punya **3 jenis akses**:

### 👀 Pengunjung
- Menjelajahi daftar kuesioner yang sudah dipublikasikan
- Mencari kuesioner berdasarkan judul
- Memfilter berdasarkan **kategori** dan **program studi**
- Melihat detail kuesioner dan membuka tautan formulir eksternal

### 🎓 Mahasiswa
- Registrasi, login, dan kelola profil (dengan **verifikasi email**)
- Menambahkan informasi kuesioner + tautan formulir eksternal
- Menyimpan sebagai **draf**
- **Mengajukan verifikasi** ke admin
- Memperbaiki dan mengajukan ulang kalau ditolak (lengkap dengan alasan penolakan)
- Menutup kuesioner sendiri

### 🛡️ Admin
- Dashboard ringkasan (menunggu verifikasi, total kuesioner, kuesioner aktif, jumlah pengguna)
- **Menyetujui atau menolak** pengajuan (penolakan wajib disertai alasan)
- Mengelola data pengguna, kuesioner, dan kategori

### 📌 Informasi yang Ditampilkan per Kuesioner

Judul · Deskripsi · Kategori · Program studi · Target responden · Estimasi waktu pengisian · Batas waktu · Tautan formulir eksternal

---

## 🔄 Alur Kerja

### Pengajuan & Verifikasi

```mermaid
flowchart TD
    A([Mahasiswa login]) --> B[Isi info kuesioner + link eksternal]
    B --> C{Simpan}
    C -->|Draf| D[Status: draft]
    D --> B
    C -->|Ajukan| E[Status: pending]
    E --> F{Admin periksa}
    F -->|Setujui| G[Status: active<br/>Tampil di halaman jelajah]
    F -->|Tolak| H[Status: rejected<br/>Simpan alasan penolakan]
    H --> I[Mahasiswa perbaiki info]
    I --> E
    G --> J([Responden temukan & isi kuesioner])
    G --> K[Status: closed<br/>kuesioner ditutup / lewat batas waktu]
```

### Status Kuesioner

| Status | Arti |
|--------|------|
| `draft` | Masih disusun, belum diajukan |
| `pending` | Menunggu pemeriksaan admin |
| `active` | Disetujui dan tampil di halaman jelajah |
| `rejected` | Ditolak, ada alasan penolakan untuk diperbaiki |
| `closed` | Sudah ditutup |

### Pengalihan ke Formulir Eksternal

Saat pengguna klik **"Isi Kuesioner"**, sistem mengecek dulu status dan batas waktu. Akses **ditolak** kalau kuesioner tidak aktif, melewati batas waktu, atau milik mahasiswa itu sendiri. Kalau lolos, pengguna di-redirect ke `external_url`.

```mermaid
sequenceDiagram
    actor M as Mahasiswa
    participant B as Browser
    participant C as ResponseController
    participant Q as Questionnaire
    participant F as Formulir Eksternal

    M->>B: 1. Buka detail kuesioner
    B->>C: 2. Klik tombol "Isi Kuesioner"
    C->>Q: 3. Ambil data kuesioner
    Q-->>C: 4. status, deadline, owner, external_url
    C-->>B: 5. Redirect ke external_url
    B->>F: 6. Buka formulir eksternal
```

---



## 🛠️ Tech Stack

| Layer | Teknologi |
|-------|-----------|
| Backend | PHP, **Laravel** (pola MVC) |
| Frontend tooling | Vite, npm |
| Database | Relasional, via Eloquent ORM dan migrasi Laravel |
| Auth | Autentikasi Laravel + verifikasi email + role (`student` / `admin`) |
| Testing | PHPUnit (otomatis) + Black Box Testing (manual) |
| Pemodelan | UML via draw.io |
| Metode pengembangan | Waterfall |

> Versi PHP dan Laravel yang dipakai bisa dicek di [`composer.json`](./composer.json).

---

## 📐 Perancangan Sistem

Dimodelkan dengan UML: **Use Case**, **Activity**, **Sequence**, dan **Class Diagram**.

### Struktur Data

**`User`**

| Field | Tipe |
|-------|------|
| id | bigint |
| name, email, password | string |
| role | `student` \| `admin` |
| study_program, nim | string (nullable) |
| is_active | boolean |
| email_verified_at | datetime |

**`Questionnaire`**

| Field | Tipe |
|-------|------|
| id | bigint |
| user_id, category_id | foreign key |
| title, slug | string |
| share_code | char(8) |
| description | text |
| external_url | string |
| estimated_minutes | unsignedTinyInteger (nullable) |
| target_respondents | unsignedInteger (nullable) |
| deadline_at | datetime |
| status | enum `QuestionnaireStatus` |
| rejection_reason, closed_reason | text (nullable) |
| reviewed_by | foreign key (nullable) |
| reviewed_at, published_at, closed_at | datetime (nullable) |

**`Category`**: `id`, `name`, `slug`, `is_active`

**Relasi:**
- `User` 1 — 0..* `Questionnaire` (sebagai pemilik)
- `User` 1 — 0..* `Questionnaire` (sebagai admin pemeriksa, via `reviewed_by`)
- `Category` 1 — 0..* `Questionnaire`

---

## 🚀 Instalasi

### Prasyarat
- PHP dan Composer (versi sesuai `composer.json`)
- Node.js dan npm
- Database (MySQL / MariaDB / PostgreSQL / SQLite)

### Langkah

```bash
# 1. Clone repo
git clone https://github.com/itsflaid/sistem-informasi-pusat-kuisioner-penelitian.git
cd sistem-informasi-pusat-kuisioner-penelitian

# 2. Install dependency
composer install
npm install

# 3. Setup environment
cp .env.example .env
php artisan key:generate

# 4. Atur koneksi database di .env, lalu migrasi
php artisan migrate --seed   # hapus --seed kalau belum ada seeder

# 5. Jalankan
npm run dev
php artisan serve
```

Buka `http://localhost:8000`.

### ✉️ Konfigurasi Email

Karena ada verifikasi email, atur `MAIL_*` di `.env`. Untuk development lokal bisa pakai `MAIL_MAILER=log` (email ditulis ke `storage/logs`) atau layanan seperti Mailtrap.

### 👤 Akun Admin

Buat akun admin lewat seeder, atau ubah kolom `role` user menjadi `admin` lewat `php artisan tinker`.

---

## 🧪 Pengujian

Pengujian **Black Box** dilakukan internal oleh tim pengembang: setiap fungsi dijalankan sesuai skenario, lalu hasil aktual dibandingkan dengan hasil yang diharapkan.

| No | Fungsi yang Diuji | Hasil |
|----|-------------------|-------|
| 1 | Registrasi dan login | ✅ Berhasil |
| 2 | Pengelolaan profil mahasiswa | ✅ Berhasil |
| 3 | Penambahan informasi kuesioner | ✅ Berhasil |
| 4 | Penyimpanan draf | ✅ Berhasil |
| 5 | Pengajuan verifikasi | ✅ Berhasil |
| 6 | Verifikasi kuesioner oleh admin | ✅ Berhasil |
| 7 | Penjelajahan kuesioner | ✅ Berhasil |
| 8 | Penyaringan (kategori & prodi) | ✅ Berhasil |
| 9 | Detail dan tautan kuesioner | ✅ Berhasil |
| 10 | Pengelolaan pengguna dan kuesioner oleh admin | ✅ Berhasil |

Menjalankan test otomatis:

```bash
php artisan test
```

---

## ⚠️ Batasan

Transparan dulu biar gak salah ekspektasi:

- ❌ Bukan platform pembuat formulir, dan **tidak menyimpan jawaban responden**
- ❌ Pengujian baru sebatas **fungsional**, dilakukan internal oleh tim pengembang
- ❌ Belum ada pengujian **usability** dan evaluasi pengalaman pengguna, jadi tingkat kemudahan penggunaan dan kepuasan pengguna **belum bisa disimpulkan**
- 🎯 Lingkup khusus mahasiswa UIN Sultan Aji Muhammad Idris Samarinda



## 👨‍💻 Tim Pengembang

**Kelompok 6** · Program Studi Sistem Informasi, UIN Sultan Aji Muhammad Idris Samarinda

| Nama | Peran |
|------|-------|
| Siti Fathimah Az Zahra | Pengembang |
| Muhammad Raihan | Pengembang |
| Muhammad Fadil  | Pengembang |

