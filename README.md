# Tugas Akhir - Sistem Algoritma Pencarian dan Optimasi

Aplikasi web berbasis Laravel yang mengimplementasikan berbagai algoritma pencarian dan optimasi, termasuk Linear Search, Binary Search, Genetic Algorithm, dan Particle Swarm Optimization.

## 📋 Daftar Isi

- [Tentang Proyek](#tentang-proyek)
- [Fitur Utama](#fitur-utama)
- [Teknologi yang Digunakan](#teknologi-yang-digunakan)
- [Persyaratan Sistem](#persyaratan-sistem)
- [Instalasi](#instalasi)
- [Konfigurasi](#konfigurasi)
- [Penggunaan](#penggunaan)
- [Struktur Proyek](#struktur-proyek)
- [Algoritma yang Diimplementasikan](#algoritma-yang-diimplementasikan)
- [API Routes](#api-routes)
- [Testing](#testing)
- [Troubleshooting](#troubleshooting)
- [Kontribusi](#kontribusi)
- [Lisensi](#lisensi)

## 🎯 Tentang Proyek

Proyek ini merupakan implementasi tugas akhir yang mengembangkan sistem berbasis web untuk mendemonstrasikan berbagai algoritma pencarian dan optimasi. Aplikasi ini dibangun menggunakan framework Laravel 9 dan menyediakan antarmuka interaktif untuk memahami cara kerja algoritma-algoritma tersebut.

### Tujuan Proyek

- Mengimplementasikan algoritma pencarian (Linear Search, Binary Search)
- Mengimplementasikan algoritma optimasi (Genetic Algorithm, Particle Swarm Optimization)
- Menyediakan visualisasi dan demonstrasi interaktif untuk setiap algoritma
- Memberikan pemahaman praktis tentang kompleksitas dan efisiensi algoritma

## ✨ Fitur Utama

### 1. **Linear Search**
- Pencarian elemen dalam array menggunakan metode linear
- Input array dinamis melalui form
- Menampilkan posisi index elemen yang ditemukan
- Feedback real-time untuk hasil pencarian

### 2. **Binary Search**
- Implementasi algoritma pencarian biner
- Efisien untuk array yang sudah terurut
- Performa lebih cepat dibanding linear search

### 3. **Genetic Algorithm**
- Simulasi algoritma genetika dengan 100 generasi
- Tracking fitness untuk setiap generasi
- Visualisasi evolusi populasi
- Implementasi operasi: seleksi, crossover, dan mutasi

### 4. **Particle Swarm Optimization (PSO)**
- Optimasi menggunakan algoritma swarm intelligence
- 100 iterasi pembaruan partikel
- Tracking fitness setiap iterasi
- Pembaruan kecepatan dan posisi partikel

## 🛠 Teknologi yang Digunakan

### Backend
- **Laravel Framework**: ^9.0
- **PHP**: ^8.0
- **MySQL**: Database management

### Frontend
- **Blade Template Engine**: View rendering
- **JavaScript**: Interaktivitas
- **CSS**: Styling

### Dependencies
- **Guzzle HTTP**: ^7.2 - HTTP client
- **Laravel Sanctum**: ^2.14 - API authentication
- **Laravel Tinker**: ^2.7 - REPL untuk Laravel
- **CORS**: ^2.0.5 - Cross-Origin Resource Sharing

### Development Tools
- **PHPUnit**: ^9.5.10 - Unit testing
- **Laravel Sail**: ^1.0.1 - Docker development environment
- **Faker**: ^1.9.1 - Generate fake data
- **Spatie Laravel Ignition**: ^1.0 - Error page

## 💻 Persyaratan Sistem

Sebelum menginstal aplikasi, pastikan sistem Anda memenuhi persyaratan berikut:

- **PHP**: >= 8.0
- **Composer**: Latest version
- **MySQL**: >= 5.7 atau MariaDB >= 10.3
- **Web Server**: Apache/Nginx
- **Node.js & NPM**: (Optional, untuk asset compilation)
- **Git**: Untuk version control

### Extensions PHP yang Diperlukan
- OpenSSL PHP Extension
- PDO PHP Extension
- Mbstring PHP Extension
- Tokenizer PHP Extension
- XML PHP Extension
- Ctype PHP Extension
- JSON PHP Extension
- BCMath PHP Extension

## 📥 Instalasi

### 1. Clone Repository

```bash
git clone <repository-url>
cd tugasakhirsa
```

### 2. Install Dependencies

```bash
# Install PHP dependencies
composer install

# Install Node dependencies (optional)
npm install
```

### 3. Setup Environment

```bash
# Copy file environment
cp .env.example .env

# Generate application key
php artisan key:generate
```

### 4. Konfigurasi Database

Edit file `.env` dan sesuaikan konfigurasi database:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=tugasakhir_db
DB_USERNAME=root
DB_PASSWORD=your_password
```

### 5. Migrasi Database

```bash
# Buat database terlebih dahulu, kemudian jalankan migrasi
php artisan migrate
```

### 6. Jalankan Aplikasi

```bash
# Development server
php artisan serve
```

Aplikasi akan berjalan di `http://localhost:8000`

## ⚙️ Konfigurasi

### Konfigurasi Environment

File `.env` berisi konfigurasi penting untuk aplikasi:

#### Aplikasi
```env
APP_NAME="Algoritma Pencarian dan Optimasi"
APP_ENV=local
APP_DEBUG=true
APP_URL=http://localhost:8000
```

#### Database
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=tugasakhir_db
DB_USERNAME=root
DB_PASSWORD=
```

#### Cache & Session
```env
CACHE_DRIVER=file
SESSION_DRIVER=file
SESSION_LIFETIME=120
```

### Konfigurasi Web Server

#### Apache
Pastikan `mod_rewrite` aktif dan `.htaccess` dikonfigurasi dengan benar.

#### Nginx
Contoh konfigurasi Nginx:

```nginx
server {
    listen 80;
    server_name localhost;
    root /path/to/tugasakhirsa/public;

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
        fastcgi_pass unix:/var/run/php/php8.0-fpm.sock;
        fastcgi_param SCRIPT_FILENAME $realpath_root$fastcgi_script_name;
        include fastcgi_params;
    }

    location ~ /\.(?!well-known).* {
        deny all;
    }
}
```

## 🚀 Penggunaan

### Linear Search

1. Akses halaman utama: `http://localhost:8000`
2. Masukkan array angka yang dipisahkan koma (contoh: `1,5,3,8,2,9`)
3. Masukkan nilai yang ingin dicari
4. Klik tombol "Cari"
5. Sistem akan menampilkan index posisi elemen atau pesan jika tidak ditemukan

**Contoh:**
- Array: `10,20,30,40,50`
- Cari: `30`
- Hasil: "Data berada di array index ke 2 dari array [10, 20, 30, 40, 50]"

### Binary Search

1. Akses endpoint binary search
2. Pastikan array sudah terurut
3. Input nilai yang dicari
4. Sistem akan melakukan pencarian dengan metode binary search

### Genetic Algorithm

1. Akses: `http://localhost:8000/genetik-algoritma`
2. Sistem akan menjalankan simulasi 100 generasi
3. Lihat hasil fitness untuk setiap generasi
4. Analisis evolusi populasi

### Particle Swarm Optimization

1. Akses: `http://localhost:8000/particle-swarm-optimization`
2. Sistem akan menjalankan 100 iterasi
3. Lihat tracking fitness setiap iterasi
4. Analisis pergerakan partikel

## 📁 Struktur Proyek

```
tugasakhirsa/
├── app/
│   ├── Console/              # Console commands
│   ├── Exceptions/           # Exception handlers
│   ├── Http/
│   │   ├── Controllers/      # Application controllers
│   │   │   ├── BineriSearchController.php
│   │   │   ├── GenetikAlgoritmaController.php
│   │   │   ├── LinearSearchController.php
│   │   │   └── ParticleSwarmOptimizationController.php
│   │   └── Middleware/       # HTTP middleware
│   ├── Models/               # Eloquent models
│   │   ├── BineriSearch.php
│   │   ├── GenetikAlgoritma.php
│   │   ├── linearSearch.php
│   │   ├── ParticleSwarmOptimization.php
│   │   └── User.php
│   └── Providers/            # Service providers
├── bootstrap/                # Bootstrap files
├── config/                   # Configuration files
├── database/
│   ├── factories/            # Model factories
│   ├── migrations/           # Database migrations
│   └── seeders/              # Database seeders
├── lang/                     # Language files
├── public/                   # Public assets
│   ├── index.php             # Entry point
│   ├── favicon.ico
│   └── robots.txt
├── resources/
│   ├── css/                  # CSS files
│   ├── js/                   # JavaScript files
│   └── views/                # Blade templates
│       ├── LS.blade.php
│       ├── genetik_algoritma.blade.php
│       ├── particle_swarm_optimization.blade.php
│       └── welcome.blade.php
├── routes/
│   ├── api.php               # API routes
│   ├── channels.php          # Broadcast channels
│   ├── console.php           # Console routes
│   └── web.php               # Web routes
├── storage/                  # Storage files
├── tests/                    # Test files
├── vendor/                   # Composer dependencies
├── .env                      # Environment configuration
├── .env.example              # Environment example
├── artisan                   # Artisan CLI
├── composer.json             # Composer dependencies
├── package.json              # NPM dependencies
├── phpunit.xml               # PHPUnit configuration
└── README.md                 # Documentation
```

## 🧮 Algoritma yang Diimplementasikan

### 1. Linear Search

**Kompleksitas:**
- Time Complexity: O(n)
- Space Complexity: O(1)

**Cara Kerja:**
1. Iterasi melalui setiap elemen array
2. Bandingkan setiap elemen dengan nilai yang dicari
3. Jika ditemukan, return index
4. Jika tidak ditemukan, return -1

**Implementasi:**
```php
public function linearSearch($arr, $x) {
    $n = count($arr);
    for ($i = 0; $i < $n; $i++) {
        if ($arr[$i] == $x) {
            return $i;
        }
    }
    return -1;
}
```

### 2. Binary Search

**Kompleksitas:**
- Time Complexity: O(log n)
- Space Complexity: O(1)

**Cara Kerja:**
1. Array harus terurut terlebih dahulu
2. Bandingkan elemen tengah dengan nilai yang dicari
3. Jika sama, return index
4. Jika lebih kecil, cari di bagian kanan
5. Jika lebih besar, cari di bagian kiri
6. Ulangi hingga ditemukan atau array habis

### 3. Genetic Algorithm

**Komponen Utama:**
- **Populasi**: Kumpulan solusi kandidat
- **Fitness Function**: Evaluasi kualitas solusi
- **Seleksi**: Memilih individu terbaik
- **Crossover**: Mengkombinasikan dua individu
- **Mutasi**: Mengubah individu secara acak

**Proses:**
1. Inisialisasi populasi awal
2. Evaluasi fitness setiap individu
3. Seleksi individu terbaik
4. Crossover untuk menghasilkan offspring
5. Mutasi untuk variasi genetik
6. Ulangi untuk generasi berikutnya

### 4. Particle Swarm Optimization

**Komponen Utama:**
- **Partikel**: Solusi kandidat dengan posisi dan kecepatan
- **Personal Best**: Posisi terbaik setiap partikel
- **Global Best**: Posisi terbaik di seluruh swarm
- **Velocity Update**: Pembaruan kecepatan partikel
- **Position Update**: Pembaruan posisi partikel

**Proses:**
1. Inisialisasi partikel dengan posisi dan kecepatan acak
2. Evaluasi fitness setiap partikel
3. Update personal best dan global best
4. Update kecepatan berdasarkan personal dan global best
5. Update posisi partikel
6. Ulangi hingga konvergen atau mencapai iterasi maksimal

## 🛣 API Routes

### Web Routes

| Method | URI | Controller | Action | Nama Route |
|--------|-----|------------|--------|------------|
| GET | `/` | LinearSearchController | index | home |
| POST | `/` | LinearSearchController | cari | cari |
| PUT | `/` | BineriSearchController | search | search |
| GET | `/genetik-algoritma` | GenetikAlgoritmaController | index | - |
| GET | `/particle-swarm-optimization` | ParticleSwarmOptimizationController | index | - |

### Contoh Request

#### Linear Search
```bash
curl -X POST http://localhost:8000/ \
  -H "Content-Type: application/x-www-form-urlencoded" \
  -d "array=1,5,3,8,2,9&cari=8"
```

## 🧪 Testing

### Menjalankan Tests

```bash
# Run all tests
php artisan test

# Run specific test file
php artisan test --filter LinearSearchTest

# Run with coverage
php artisan test --coverage
```

### Unit Testing

Buat test untuk setiap algoritma:

```php
// tests/Unit/LinearSearchTest.php
public function test_linear_search_finds_element()
{
    $controller = new LinearSearchController();
    $result = $controller->linearSearch([1,2,3,4,5], 3);
    $this->assertEquals(2, $result);
}

public function test_linear_search_returns_negative_when_not_found()
{
    $controller = new LinearSearchController();
    $result = $controller->linearSearch([1,2,3,4,5], 10);
    $this->assertEquals(-1, $result);
}
```

## 🔧 Troubleshooting

### Masalah Umum dan Solusi

#### 1. Error: "No application encryption key has been specified"

**Solusi:**
```bash
php artisan key:generate
```

#### 2. Error: "SQLSTATE[HY000] [1049] Unknown database"

**Solusi:**
- Buat database terlebih dahulu di MySQL
- Pastikan nama database di `.env` sesuai

```sql
CREATE DATABASE tugasakhir_db;
```

#### 3. Error: "Class 'App\Http\Controllers\...' not found"

**Solusi:**
```bash
composer dump-autoload
```

#### 4. Permission Denied pada storage/

**Solusi:**
```bash
# Linux/Mac
chmod -R 775 storage bootstrap/cache

# Atau
sudo chown -R www-data:www-data storage bootstrap/cache
```

#### 5. Error 500 - Internal Server Error

**Solusi:**
- Cek log di `storage/logs/laravel.log`
- Pastikan `APP_DEBUG=true` di `.env` untuk melihat error detail
- Periksa permission folder storage dan bootstrap/cache

#### 6. Composer Install Error

**Solusi:**
```bash
# Update composer
composer self-update

# Clear cache
composer clear-cache

# Install ulang
composer install --no-cache
```

## 📊 Database Schema

### Tabel: linear_searches

```sql
CREATE TABLE linear_searches (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL
);
```

### Tabel: users

```sql
CREATE TABLE users (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    email VARCHAR(255) UNIQUE NOT NULL,
    email_verified_at TIMESTAMP NULL,
    password VARCHAR(255) NOT NULL,
    remember_token VARCHAR(100) NULL,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL
);
```

## 🤝 Kontribusi

Kontribusi sangat diterima! Berikut cara berkontribusi:

1. **Fork** repository ini
2. **Buat branch** untuk fitur baru (`git checkout -b feature/AmazingFeature`)
3. **Commit** perubahan (`git commit -m 'Add some AmazingFeature'`)
4. **Push** ke branch (`git push origin feature/AmazingFeature`)
5. **Buat Pull Request**

### Guidelines

- Ikuti PSR-12 coding standard untuk PHP
- Tulis unit test untuk fitur baru
- Update dokumentasi jika diperlukan
- Pastikan semua test passing sebelum submit PR

## 📝 Changelog

### Version 1.0.0 (Current)
- ✅ Implementasi Linear Search
- ✅ Implementasi Binary Search
- ✅ Implementasi Genetic Algorithm
- ✅ Implementasi Particle Swarm Optimization
- ✅ UI/UX untuk semua algoritma
- ✅ Database migration setup

## 📄 Lisensi

Proyek ini menggunakan lisensi [MIT License](https://opensource.org/licenses/MIT).

```
MIT License

Copyright (c) 2024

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
FITNESS FOR A PARTICULAR PURPOSE AND NONINFRINGEMENT. IN NO EVENT SHALL THE
AUTHORS OR COPYRIGHT HOLDERS BE LIABLE FOR ANY CLAIM, DAMAGES OR OTHER
LIABILITY, WHETHER IN AN ACTION OF CONTRACT, TORT OR OTHERWISE, ARISING FROM,
OUT OF OR IN CONNECTION WITH THE SOFTWARE OR THE USE OR OTHER DEALINGS IN THE
SOFTWARE.
```

## 👥 Tim Pengembang

- **Developer**: [Nama Anda]
- **Pembimbing**: [Nama Pembimbing]
- **Institusi**: [Nama Institusi]

## 📞 Kontak

Untuk pertanyaan atau saran, silakan hubungi:

- **Email**: your.email@example.com
- **GitHub**: [@yourusername](https://github.com/yourusername)
- **LinkedIn**: [Your Name](https://linkedin.com/in/yourprofile)

## 🙏 Acknowledgments

- Laravel Framework - [https://laravel.com](https://laravel.com)
- Dokumentasi Algoritma - [GeeksforGeeks](https://www.geeksforgeeks.org)
- Komunitas Laravel Indonesia

---

**Dibuat dengan ❤️ untuk Tugas Akhir**

*Last Updated: 2 Januari 2026*
