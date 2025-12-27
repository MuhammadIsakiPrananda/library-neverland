<div align="center">

# 📚 Library Neverland

### Sistem Manajemen Perpustakaan Modern

*Solusi lengkap untuk mengelola perpustakaan Anda dengan teknologi terkini*

[![Laravel](https://img.shields.io/badge/Laravel-12.0-FF2D20?style=for-the-badge&logo=laravel&logoColor=white)](https://laravel.com)
[![PHP](https://img.shields.io/badge/PHP-8.2+-777BB4?style=for-the-badge&logo=php&logoColor=white)](https://php.net)
[![TailwindCSS](https://img.shields.io/badge/Tailwind-4.1-38B2AC?style=for-the-badge&logo=tailwind-css&logoColor=white)](https://tailwindcss.com)
[![SQLite](https://img.shields.io/badge/SQLite-3-003B57?style=for-the-badge&logo=sqlite&logoColor=white)](https://sqlite.org)
[![License](https://img.shields.io/badge/License-MIT-green.svg?style=for-the-badge)](LICENSE)

</div>

---

## 📋 Daftar Isi

- [Tentang Proyek](#-tentang-proyek)
- [Fitur Utama](#-fitur-utama)
- [Tech Stack](#-tech-stack)
- [Persyaratan Sistem](#-persyaratan-sistem)
- [Instalasi](#-instalasi)
- [Konfigurasi](#️-konfigurasi)
- [Penggunaan](#-penggunaan)
- [Struktur Database](#-struktur-database)
- [API Documentation](#-api-documentation)
- [Fitur Frontend](#-fitur-frontend)
- [Testing](#-testing)
- [Deployment](#-deployment)
- [Contributing](#-contributing)
- [License](#-license)
- [Kontak](#-kontak)

---

## 🎯 Tentang Proyek

**Library Neverland** adalah sistem manajemen perpustakaan modern yang dirancang untuk mempermudah pengelolaan buku, anggota, dan peminjaman. Dibangun dengan Laravel 12 dan menggunakan teknologi web terkini, sistem ini menawarkan antarmuka yang intuitif, responsif, dan fitur-fitur lengkap untuk kebutuhan perpustakaan modern.

### 🌟 Keunggulan

- **Modern & Responsive** - UI/UX yang clean dengan dark mode support
- **Real-time Updates** - Notifikasi toast yang elegant dan informatif
- **Advanced Search** - Pencarian dengan autocomplete dan filter dinamis
- **User-Friendly** - Interface yang mudah digunakan untuk semua kalangan
- **Scalable** - Arsitektur yang dapat dikembangkan sesuai kebutuhan
- **Secure** - Implementasi best practices untuk keamanan

---

## ✨ Fitur Utama

### 📖 Manajemen Buku
- ✅ **CRUD Buku** - Tambah, edit, hapus, dan lihat detail buku
- 🔍 **Advanced Search** - Pencarian dengan autocomplete real-time
- 🏷️ **Kategorisasi** - Organisasi buku berdasarkan kategori
- 📊 **Statistik Buku** - Dashboard dengan insight lengkap
- 📸 **Upload Cover** - Support untuk gambar cover buku
- 📋 **ISBN Tracking** - Validasi dan tracking ISBN

### 👥 Manajemen Anggota
- ✅ **CRUD Anggota** - Kelola data anggota perpustakaan
- 🎫 **Kartu Anggota** - Generate kartu anggota otomatis
- 📞 **Kontak Detail** - Simpan informasi kontak lengkap
- 📈 **Riwayat Peminjaman** - Track aktivitas anggota
- ⚠️ **Status Anggota** - Monitor status aktif/non-aktif

### 📚 Sistem Peminjaman
- ✅ **CRUD Peminjaman** - Proses peminjaman yang mudah
- ⏰ **Tracking Tenggat** - Monitor batas waktu pengembalian
- 💰 **Sistem Denda** - Kalkulasi denda otomatis
- 📅 **Kalendar Peminjaman** - Visualisasi timeline peminjaman
- 🔔 **Notifikasi** - Alert untuk peminjaman jatuh tempo
- 📊 **Laporan** - Generate laporan peminjaman

### 🎨 UI/UX Features
- 🌓 **Dark Mode** - Toggle dark/light theme
- 🎯 **Toast Notifications** - Notifikasi yang elegant
- ⚡ **Loading States** - Skeleton loaders dan spinners
- 🔄 **Animated Counters** - Counter dinamis di dashboard
- 🎭 **Confirmation Dialogs** - Modal konfirmasi untuk aksi penting
- 📱 **Fully Responsive** - Optimized untuk semua device

### 🔐 Keamanan & Autentikasi
- 🔑 **User Authentication** - Login/logout system
- 🛡️ **Authorization** - Role-based access control
- 🔒 **Session Management** - Secure session handling
- 🚪 **Middleware Protection** - Route protection

---

## 🛠️ Tech Stack

### Backend
| Technology | Version | Purpose |
|------------|---------|---------|
| **Laravel** | 12.0 | PHP Framework untuk backend logic |
| **PHP** | 8.2+ | Server-side programming language |
| **SQLite** | 3.x | Database untuk development |
| **Laravel Tinker** | 2.10+ | REPL untuk debugging |
| **Laravel Pail** | 1.2+ | Log viewer terminal yang elegant |

### Frontend
| Technology | Version | Purpose |
|------------|---------|---------|
| **Tailwind CSS** | 4.1 | Utility-first CSS framework |
| **Vite** | 7.0 | Modern build tool & dev server |
| **Axios** | 1.11 | HTTP client untuk AJAX requests |
| **Lucide Icons** | Latest | Icon library yang modern |
| **Alpine.js** | Latest | Lightweight JavaScript framework |

### Development Tools
| Tool | Version | Purpose |
|------|---------|---------|
| **Laravel Pint** | 1.24+ | PHP code style fixer |
| **PHPUnit** | 11.5+ | Testing framework |
| **Faker** | 1.23+ | Generate fake data untuk testing |
| **Concurrently** | 9.0+ | Run multiple commands simultaneously |

---

## 💻 Persyaratan Sistem

### Minimum Requirements

```
✅ PHP >= 8.2
✅ Composer >= 2.0
✅ Node.js >= 18.0
✅ NPM >= 9.0
✅ SQLite 3
✅ Git
```

### Recommended

```
⭐ PHP 8.3
⭐ Composer 2.7+
⭐ Node.js 20.x LTS
⭐ NPM 10.x
⭐ 2GB RAM minimum
⭐ Modern browser (Chrome, Firefox, Safari, Edge)
```

### PHP Extensions Required

```php
- BCMath
- Ctype
- Fileinfo
- JSON
- Mbstring
- OpenSSL
- PDO
- SQLite3
- Tokenizer
- XML
```

---

## 🚀 Instalasi

### Method 1: Quick Setup (Recommended)

Gunakan script setup otomatis yang sudah disediakan:

```bash
# Clone repository
git clone https://github.com/username/library-neverland.git
cd library-neverland

# Install dependencies dan setup project
composer setup
```

Script ini akan otomatis:
1. Install Composer dependencies
2. Copy `.env.example` ke `.env`
3. Generate application key
4. Run database migrations
5. Install NPM dependencies
6. Build frontend assets

### Method 2: Manual Setup

#### Step 1: Clone Repository

```bash
git clone https://github.com/username/library-neverland.git
cd library-neverland
```

#### Step 2: Install Dependencies

```bash
# Install PHP dependencies
composer install

# Install Node.js dependencies
npm install
```

#### Step 3: Environment Setup

```bash
# Copy file environment
cp .env.example .env

# Generate application key
php artisan key:generate
```

#### Step 4: Database Setup

```bash
# Buat file database SQLite (jika belum ada)
touch database/database.sqlite

# Run migrations
php artisan migrate

# (Optional) Seed database dengan sample data
php artisan db:seed
```

#### Step 5: Build Assets

```bash
# Development build
npm run dev

# Production build
npm run build
```

#### Step 6: Start Server

```bash
# Method A: Laravel development server
php artisan serve

# Method B: Development mode dengan hot reload
composer dev
```

Aplikasi akan berjalan di: **http://localhost:8000**

---

## ⚙️ Konfigurasi

### Environment Variables

Edit file `.env` untuk konfigurasi aplikasi:

#### Application Settings

```env
APP_NAME="Library Neverland"
APP_ENV=local
APP_KEY=base64:your-key-here
APP_DEBUG=true
APP_URL=http://localhost:8000

APP_LOCALE=id
APP_FALLBACK_LOCALE=en
APP_FAKER_LOCALE=id_ID
```

#### Database Configuration

```env
# SQLite (Default)
DB_CONNECTION=sqlite

# Atau gunakan MySQL/PostgreSQL
# DB_CONNECTION=mysql
# DB_HOST=127.0.0.1
# DB_PORT=3306
# DB_DATABASE=library_neverland
# DB_USERNAME=root
# DB_PASSWORD=
```

#### Session & Cache

```env
SESSION_DRIVER=database
SESSION_LIFETIME=120

CACHE_STORE=database
QUEUE_CONNECTION=database
```

#### Mail Configuration (Optional)

```env
MAIL_MAILER=smtp
MAIL_HOST=smtp.mailtrap.io
MAIL_PORT=2525
MAIL_USERNAME=your-username
MAIL_PASSWORD=your-password
MAIL_FROM_ADDRESS="noreply@library-neverland.com"
MAIL_FROM_NAME="${APP_NAME}"
```

### Storage Configuration

Buat symbolic link untuk storage:

```bash
php artisan storage:link
```

### Permissions (Linux/Mac)

```bash
chmod -R 775 storage bootstrap/cache
chown -R www-data:www-data storage bootstrap/cache
```

---

## 📖 Penggunaan

### Development Mode

Untuk development dengan hot reload dan concurrent services:

```bash
composer dev
```

Ini akan menjalankan:
- 🌐 **Laravel Server** di `http://localhost:8000`
- ⚡ **Vite Dev Server** untuk hot reload
- 📊 **Queue Worker** untuk background jobs
- 📝 **Laravel Pail** untuk real-time logs

### Akses Dashboard

1. Buka browser dan akses `http://localhost:8000`
2. Login dengan kredensial default (jika sudah seed):
   - Email: `admin@library.com`
   - Password: `password`
3. Dashboard akan menampilkan statistik dan quick actions

### Quick Actions

Dashboard menyediakan quick action untuk:
- ➕ **Tambah Buku Baru**
- 👤 **Registrasi Anggota**
- 📚 **Proses Peminjaman**
- 🔍 **Pencarian Cepat**

---

## 🗄️ Struktur Database

### ERD Diagram

```mermaid
erDiagram
    users ||--o{ borrowings : creates
    books ||--o{ borrowings : "is borrowed in"
    members ||--o{ borrowings : borrows
    
    users {
        bigint id PK
        string name
        string email UK
        string password
        timestamp created_at
        timestamp updated_at
    }
    
    books {
        bigint id PK
        string title
        string author
        string isbn UK
        string publisher
        integer year
        string category
        integer stock
        integer available
        text description
        string cover_image
        timestamp created_at
        timestamp updated_at
    }
    
    members {
        bigint id PK
        string member_code UK
        string name
        string email UK
        string phone
        text address
        date join_date
        enum status
        timestamp created_at
        timestamp updated_at
    }
    
    borrowings {
        bigint id PK
        bigint member_id FK
        bigint book_id FK
        bigint user_id FK
        date borrow_date
        date due_date
        date return_date
        enum status
        decimal fine_amount
        text notes
        timestamp created_at
        timestamp updated_at
    }
```

### Table Descriptions

#### 📗 `users`
Menyimpan data pengguna/admin sistem.

| Column | Type | Description |
|--------|------|-------------|
| id | bigint | Primary key |
| name | string | Nama lengkap user |
| email | string | Email (unique) |
| password | string | Hashed password |

#### 📘 `books`
Menyimpan data koleksi buku perpustakaan.

| Column | Type | Description |
|--------|------|-------------|
| id | bigint | Primary key |
| title | string | Judul buku |
| author | string | Nama pengarang |
| isbn | string | ISBN (unique) |
| publisher | string | Nama penerbit |
| year | integer | Tahun terbit |
| category | string | Kategori buku |
| stock | integer | Total stok |
| available | integer | Stok tersedia |
| description | text | Deskripsi buku |
| cover_image | string | Path gambar cover |

#### 📙 `members`
Menyimpan data anggota perpustakaan.

| Column | Type | Description |
|--------|------|-------------|
| id | bigint | Primary key |
| member_code | string | Kode anggota (unique) |
| name | string | Nama lengkap |
| email | string | Email (unique) |
| phone | string | Nomor telepon |
| address | text | Alamat lengkap |
| join_date | date | Tanggal bergabung |
| status | enum | active/inactive |

#### 📕 `borrowings`
Menyimpan transaksi peminjaman buku.

| Column | Type | Description |
|--------|------|-------------|
| id | bigint | Primary key |
| member_id | bigint | FK to members |
| book_id | bigint | FK to books |
| user_id | bigint | FK to users (yang proses) |
| borrow_date | date | Tanggal pinjam |
| due_date | date | Tanggal jatuh tempo |
| return_date | date | Tanggal kembali (nullable) |
| status | enum | borrowed/returned/overdue |
| fine_amount | decimal | Jumlah denda |
| notes | text | Catatan tambahan |

---

## 🔌 API Documentation

### Authentication Endpoints

#### Login
```http
POST /api/login
Content-Type: application/json

{
  "email": "admin@library.com",
  "password": "password"
}
```

**Response:**
```json
{
  "success": true,
  "token": "1|abc123...",
  "user": {
    "id": 1,
    "name": "Admin",
    "email": "admin@library.com"
  }
}
```

### Books Endpoints

#### Get All Books
```http
GET /api/books
Authorization: Bearer {token}
```

**Query Parameters:**
- `search` - Search by title/author
- `category` - Filter by category
- `available` - Filter available books only
- `per_page` - Items per page (default: 15)

#### Search Books (Autocomplete)
```http
GET /api/books/search?q={query}
```

**Response:**
```json
[
  {
    "id": 1,
    "title": "Laravel Best Practices",
    "subtitle": "John Doe • 2024",
    "url": "/books/1"
  }
]
```

#### Get Book Detail
```http
GET /api/books/{id}
```

#### Create Book
```http
POST /api/books
Content-Type: application/json

{
  "title": "Book Title",
  "author": "Author Name",
  "isbn": "1234567890",
  "publisher": "Publisher",
  "year": 2024,
  "category": "Technology",
  "stock": 10,
  "description": "Book description"
}
```

#### Update Book
```http
PUT /api/books/{id}
```

#### Delete Book
```http
DELETE /api/books/{id}
```

### Members Endpoints

#### Get All Members
```http
GET /api/members
```

#### Get Member Detail
```http
GET /api/members/{id}
```

#### Create Member
```http
POST /api/members

{
  "name": "Member Name",
  "email": "member@email.com",
  "phone": "08123456789",
  "address": "Member Address"
}
```

### Borrowings Endpoints

#### Get All Borrowings
```http
GET /api/borrowings?status={status}
```

**Status values:** `borrowed`, `returned`, `overdue`

#### Create Borrowing
```http
POST /api/borrowings

{
  "member_id": 1,
  "book_id": 2,
  "borrow_date": "2024-12-17",
  "due_date": "2024-12-24"
}
```

#### Return Book
```http
POST /api/borrowings/{id}/return

{
  "return_date": "2024-12-20"
}
```

---

## 🎨 Fitur Frontend

Lihat [FEATURES.md](FEATURES.md) untuk dokumentasi lengkap fitur frontend.

### Toast Notification System

```javascript
// Success notification
window.toast.success('Buku berhasil ditambahkan!');

// Error notification
window.toast.error('Gagal menghapus data');

// Warning
window.toast.warning('Stok buku hampir habis');

// Info
window.toast.info('Pembaruan tersedia');

// Loading with update
const loading = window.toast.loading('Menyimpan...');
loading.success('Berhasil!');
```

### Dark Mode Toggle

```javascript
// Toggle theme
window.darkMode.toggle();

// Set specific theme
window.darkMode.setTheme('dark');

// Get current theme
const theme = window.darkMode.getTheme();
```

### Confirmation Dialog

```javascript
const confirmed = await ConfirmDialog.show({
    title: 'Hapus Buku',
    message: 'Yakin ingin menghapus buku ini?',
    confirmText: 'Ya, Hapus',
    cancelText: 'Batal',
    type: 'danger'
});

if (confirmed) {
    // Proceed with deletion
}
```

### Advanced Search

```javascript
const search = new AdvancedSearch({
    input: document.getElementById('search'),
    url: '/api/books/search',
    minChars: 2,
    onSelect: (item) => {
        window.location.href = item.url;
    }
});
```

---

## 🧪 Testing

### Run Tests

```bash
# Run all tests
composer test

# Run specific test
php artisan test --filter BookTest

# Run with coverage
php artisan test --coverage
```

### Test Structure

```
tests/
├── Feature/           # Integration tests
│   ├── BookTest.php
│   ├── MemberTest.php
│   └── BorrowingTest.php
└── Unit/              # Unit tests
    ├── Models/
    └── Services/
```

### Writing Tests

```php
<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\Book;

class BookTest extends TestCase
{
    public function test_can_create_book()
    {
        $response = $this->post('/books', [
            'title' => 'Test Book',
            'author' => 'Test Author',
            'isbn' => '1234567890',
            'stock' => 5
        ]);

        $response->assertStatus(201);
        $this->assertDatabaseHas('books', [
            'title' => 'Test Book'
        ]);
    }
}
```

---

## 🚢 Deployment

### Production Build

```bash
# Build assets untuk production
npm run build

# Optimize autoloader
composer install --optimize-autoloader --no-dev

# Cache configuration
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

### Environment Production

Update `.env` untuk production:

```env
APP_ENV=production
APP_DEBUG=false
APP_URL=https://your-domain.com

# Gunakan database production
DB_CONNECTION=mysql
DB_HOST=your-db-host
DB_DATABASE=your-database
DB_USERNAME=your-username
DB_PASSWORD=your-password

# Session & Cache
SESSION_DRIVER=redis
CACHE_STORE=redis
QUEUE_CONNECTION=redis
```

### Server Requirements

- **Web Server:** Nginx atau Apache
- **PHP:** 8.2+ dengan PHP-FPM
- **Database:** MySQL 8.0+ atau PostgreSQL 13+
- **Redis:** Untuk cache dan queue (recommended)
- **SSL Certificate:** Let's Encrypt atau commercial

### Nginx Configuration

```nginx
server {
    listen 80;
    server_name your-domain.com;
    root /var/www/library-neverland/public;

    add_header X-Frame-Options "SAMEORIGIN";
    add_header X-Content-Type-Options "nosniff";

    index index.php;

    charset utf-8;

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location = /favicon.ico { access_log off; log_not_found off; }
    location = /robots.txt  { access_log off; log_not_found off; }

    error_page 404 /index.php;

    location ~ \.php$ {
        fastcgi_pass unix:/var/run/php/php8.2-fpm.sock;
        fastcgi_param SCRIPT_FILENAME $realpath_root$fastcgi_script_name;
        include fastcgi_params;
    }

    location ~ /\.(?!well-known).* {
        deny all;
    }
}
```

### Deployment Checklist

- [ ] Update `.env` dengan konfigurasi production
- [ ] Set `APP_DEBUG=false`
- [ ] Run `composer install --optimize-autoloader --no-dev`
- [ ] Run `npm run build`
- [ ] Run `php artisan migrate --force`
- [ ] Cache configuration files
- [ ] Set proper file permissions
- [ ] Configure SSL certificate
- [ ] Setup backup automation
- [ ] Configure monitoring & logging

---

## 🤝 Contributing

Kontribusi sangat diterima! Berikut cara berkontribusi:

### Fork & Clone

```bash
# Fork repository ini
# Clone fork Anda
git clone https://github.com/your-username/library-neverland.git
cd library-neverland
```

### Create Branch

```bash
# Buat branch baru untuk fitur
git checkout -b feature/amazing-feature

# Atau untuk bug fix
git checkout -b fix/bug-description
```

### Commit Changes

```bash
# Stage changes
git add .

# Commit dengan message yang jelas
git commit -m "feat: add amazing feature"
```

**Commit Message Convention:**
- `feat:` - Fitur baru
- `fix:` - Bug fix
- `docs:` - Perubahan dokumentasi
- `style:` - Styling (tidak mengubah logic)
- `refactor:` - Refactoring code
- `test:` - Menambah/update test
- `chore:` - Maintenance tasks

### Push & Pull Request

```bash
# Push ke fork Anda
git push origin feature/amazing-feature

# Buat Pull Request di GitHub
```

### Code Style

Gunakan Laravel Pint untuk code formatting:

```bash
# Format code
./vendor/bin/pint

# Check tanpa fix
./vendor/bin/pint --test
```

---

## 📝 License

Proyek ini dilisensikan di bawah [MIT License](LICENSE).

```
MIT License

Copyright (c) 2024 Muhammad Isaki Prananda

Permission is hereby granted, free of charge, to any person obtaining a copy
of this software and associated documentation files (the "Software"), to deal
in the Software without restriction, including without limitation the rights
to use, copy, modify, merge, publish, distribute, sublicense, and/or sell
copies of the Software, and to permit persons to whom the Software is
furnished to do so, subject to the following conditions:

The above copyright notice and this permission notice shall be included in all
copies or substantial portions of the Software.

THE SOFTWARE IS PROVIDED "AS IS", WITHOUT WARRANTY OF ANY KIND, EXPRESS OR
IMPLIED, INCLUDING BUT NOT LIMITED TO THE WARRANTIES OF MERCHANTABILITY,
FITNESS FOR A PARTICULAR PURPOSE AND NONINFRINGEMENT.
```

---

## 📞 Kontak

**Muhammad Isaki Prananda**

- 📧 Email: your.email@example.com
- 💼 LinkedIn: [Your LinkedIn](https://linkedin.com/in/yourprofile)
- 🐙 GitHub: [@yourusername](https://github.com/yourusername)
- 🌐 Portfolio: [your-portfolio.com](https://your-portfolio.com)

**Project Link:** [https://github.com/yourusername/library-neverland](https://github.com/yourusername/library-neverland)

---

## 🙏 Acknowledgments

Terima kasih kepada:

- [Laravel](https://laravel.com) - Framework PHP yang amazing
- [Tailwind CSS](https://tailwindcss.com) - Utility-first CSS framework
- [Lucide Icons](https://lucide.dev) - Beautiful icon library
- [Vite](https://vitejs.dev) - Next generation frontend tooling
- Semua kontributor open source yang membuat proyek ini possible

---

<div align="center">

### ⭐ Star this repository if you find it helpful!

**Built with ❤️ by Muhammad Isaki Prananda**

[Report Bug](https://github.com/yourusername/library-neverland/issues) · [Request Feature](https://github.com/yourusername/library-neverland/issues)

</div>
