# 🖥️ Raihan — Portfolio Website (Tugas 2 — Dinamis)

Website portofolio pribadi berbasis **PHP + MySQL** dengan frontend **Bootstrap 5** dan **Vue JS 3**. Data ditampilkan secara dinamis — diambil dari database MySQL melalui API endpoint PHP.

---

## 🗂️ Struktur Direktori

```
portfolio/
├── index.php               # Halaman utama (PHP)
├── style.css               # Styling dan theming (CSS variables)
├── script.js               # Vue JS app — fetch data dari API
├── database.sql            # Script SQL untuk buat tabel + isi data
├── AyanamiSeriusNjir.jpg   # Foto profil
├── api/
│   ├── db.php              # Konfigurasi koneksi database
│   ├── profile.php         # Endpoint → data profil
│   ├── skills.php          # Endpoint → data skills
│   ├── projects.php        # Endpoint → data projects
│   ├── experiences.php     # Endpoint → data pengalaman
│   └── certificates.php    # Endpoint → data sertifikat
└── README.md
```

---

## 🔌 API Endpoints

| Endpoint | Method | Data yang Dikembalikan |
|---|---|---|
| `api/profile.php` | GET | Data profil (nama, role, kontak, foto) |
| `api/skills.php` | GET | Array skills + persentase |
| `api/projects.php` | GET | Array proyek/organisasi |
| `api/experiences.php` | GET | Array pengalaman & pendidikan |
| `api/certificates.php` | GET | Array sertifikasi |

Semua endpoint mengembalikan **JSON**.

---

## 🛠️ Teknologi yang Digunakan

| Teknologi | Kegunaan |
|---|---|
| **PHP** | Server-side scripting, API endpoint, koneksi MySQL |
| **MySQL** | Database penyimpanan data portofolio |
| **HTML5** | Struktur halaman |
| **CSS3** | Styling, theming dengan CSS variables |
| **Bootstrap 5** | Navbar, Grid, Progress Bar, Button, Responsive |
| **Vue JS 3** | `fetch()` API, `data()`, `computed`, `mounted()`, `v-for`, `{{ }}` |
| **Bootstrap Icons** | Icon pada certificate card |
| **Google Fonts** | Font Fira Code & Inter |

---

## ⚙️ Cara Menjalankan Project

### 1. Install Laragon

Download dan install Laragon dari [https://laragon.org/download](https://laragon.org/download), lalu jalankan **Apache** dan **MySQL** dari Laragon.

### 2. Clone Repository

```bash
git clone https://github.com/Rafanov/portfolio.git
```

### 3. Pindahkan ke Folder Laragon

```bash
# Pindahkan folder hasil clone ke www
xcopy portfolio C:\laragon\www\portfolio /E /I

# Atau manual: cut/paste folder portfolio ke C:\laragon\www\
```

### 4. Import Database

Buka **phpMyAdmin** — klik tombol **Database** di Laragon, atau akses:

```
http://localhost/phpmyadmin
```

Kemudian:
1. Klik **New** di sidebar kiri
2. Buat database baru bernama `portfolio_rafanov`
3. Klik tab **Import**
4. Pilih file `database.sql` dari folder project
5. Klik **Go**

### 5. Sesuaikan Konfigurasi Database

Buka file `api/db.php`, sesuaikan jika perlu:

```php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');   // default Laragon: root
define('DB_PASS', '');       // default Laragon: kosong
define('DB_NAME', 'portfolio_rafanov');
```

### 6. Jalankan Website

Buka browser dan akses:

```
http://portfolio.test
```

> Laragon otomatis membuat virtual host untuk setiap folder di `C:\laragon\www\`, sehingga bisa diakses langsung via `http://portfolio.test` tanpa perlu menulis `/index.php`.

---

## 👤 Author

**Raihan Fariz N** — Mulawarman University, Information System  
