# 🚌 PO CAN Travel - Sistem Pemesanan Tiket Bus Online

[![Laravel](https://img.shields.io/badge/Laravel-10.x-red.svg)](https://laravel.com)
[![PHP](https://img.shields.io/badge/PHP-8.1+-blue.svg)](https://php.net)
[![TailwindCSS](https://img.shields.io/badge/TailwindCSS-3.x-38B2AC.svg)](https://tailwindcss.com)
[![License](https://img.shields.io/badge/License-MIT-green.svg)](LICENSE)

Sistem pemesanan tiket bus online modern dengan fitur lengkap, dibangun menggunakan Laravel 10, Laravel Breeze, dan TailwindCSS. Aplikasi ini menyediakan pengalaman pengguna yang intuitif dengan desain responsif dan UI/UX yang menarik.

## 📋 Daftar Isi

- [Fitur Utama](#-fitur-utama)
- [Teknologi](#-teknologi)
- [Persyaratan Sistem](#-persyaratan-sistem)
- [Instalasi](#-instalasi)
- [Konfigurasi](#-konfigurasi)
- [Menjalankan Aplikasi](#-menjalankan-aplikasi)
- [Struktur Database](#-struktur-database)
- [Fitur Detail](#-fitur-detail)
- [Testing](#-testing)
- [Validasi Input](#-validasi-input)
- [Security](#-security)
- [Alpine.js Usage](#-alpinejs-usage)

## ✨ Fitur Utama

### 🔐 Autentikasi
- **Register** - Pendaftaran user baru dengan validasi lengkap
- **Login** - Sistem login dengan remember me
- **Logout** - Keluar dari sistem dengan aman
- **Profile Management** - Edit profil pengguna

### 🎫 Pemesanan Tiket
- **Lihat Jadwal** - Daftar jadwal bus dengan informasi lengkap
- **Search Jadwal** - Pencarian berdasarkan kota asal dan tujuan
- **Visual Seat Selection** - Pilih kursi dengan grid interaktif
- **Booking Tiket** - Pemesanan tiket dengan validasi real-time
- **E-Ticket** - Tampilan tiket elektronik yang profesional
- **Riwayat Pesanan** - Lihat semua pesanan dengan status


## 🛠️ Teknologi

### Backend
- **Laravel 10.49.1** - PHP Framework
- **Laravel Breeze** - Authentication scaffolding
- **Eloquent ORM** - Database relationships
- **MySQL** - Database management

### Frontend
- **Blade Templates** - Laravel templating engine
- **TailwindCSS 3.x** - Utility-first CSS framework
- **Alpine.js** - Lightweight JavaScript framework untuk interaktivitas
  - Mobile navigation (hamburger menu)
  - Dropdown menu user
  - Modal dialogs
  - Flash messages (auto-hide)
  - Form interactions
- **Vite** - Modern build tool

### Tools
- **Composer** - PHP dependency manager
- **NPM** - Node package manager
- **Git** - Version control

## 📦 Persyaratan Sistem

- PHP >= 8.1
- Composer >= 2.0
- Node.js >= 18.x
- NPM >= 9.x
- MySQL >= 8.0
- Git

## 🚀 Instalasi

### 1. Clone Repository

```bash
git clone https://github.com/username/po-can-travel.git
cd po-can-travel
```

### 2. Install Dependencies

```bash
# Install PHP dependencies
composer install

# Install Node dependencies
npm install
```

### 3. Setup Environment

```bash
# Copy file .env
cp .env.example .env

# Generate application key
php artisan key:generate
```

### 4. Konfigurasi Database

Edit file `.env` dan sesuaikan dengan konfigurasi database :

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=po_can_travel
DB_USERNAME=root
DB_PASSWORD=
```

### 5. Migrasi Database & Seeder

```bash
# Jalankan migrasi
php artisan migrate

# Jalankan seeder (opsional - untuk data dummy)
php artisan db:seed
```

### 6. Build Assets

```bash
# Development
npm run dev

# Production
npm run build
```

## ⚙️ Konfigurasi

### App Name

Edit file `.env`:

```env
APP_NAME="PO CAN Travel"
APP_ENV=local
APP_DEBUG=true
APP_URL=http://localhost:8000
```


## 🎯 Menjalankan Aplikasi

### Development Mode

```bash
# Terminal 1 - Laravel Server
php artisan serve

# Terminal 2 - Vite Dev Server
npm run dev
```

Akses aplikasi di: `http://127.0.0.1:8000`

### Production Mode

```bash
# Build assets
npm run build

# Serve dengan web server (Apache/Nginx)
# atau gunakan Laravel Octane untuk performa tinggi
```

## 🗄️ Struktur Database

### Tabel Utama

#### users
- id, name, email, phone, password, timestamps

#### bus_companies
- id, name, description, logo, timestamps

#### routes
- id, origin, destination, distance, timestamps

#### buses
- id, company_id, name, plate_number, type, total_seats, timestamps

#### schedules
- id, bus_id, route_id, departure_time, arrival_time, price, timestamps

#### seats
- id, bus_id, seat_number, is_available, timestamps

#### orders
- id, user_id, schedule_id, order_code, total_price, status, order_date, timestamps

#### order_details
- id, order_id, seat_id, passenger_name, passenger_id_card, timestamps

### Relationships

```
User -> hasMany -> Order
BusCompany -> hasMany -> Bus
Bus -> hasMany -> Schedule, Seat
Route -> hasMany -> Schedule
Schedule -> hasMany -> Order
Order -> hasMany -> OrderDetail
Seat -> hasOne -> OrderDetail
```

## 🎨 Fitur Detail

### 1. Landing Page
- Hero section dengan CTA yang jelas
- Statistik dan benefit
- Responsive navigation
- Modern gradient design

### 2. Halaman Jadwal
- Card layout untuk setiap jadwal
- Search form (origin & destination)
- Info lengkap: bus, rute, harga, waktu
- Empty state ketika tidak ada jadwal

### 3. Halaman Booking
- Two-column layout (info + form)
- Visual seat grid dengan color coding:
  - 🟢 Hijau = Tersedia
  - ⚪ Abu-abu = Terisi
  - 🔵 Biru = Dipilih
- Form validasi real-time
- Error messages yang jelas

### 4. Halaman Pesanan
- Table dengan status badges
- Filter dan sorting (future)
- Detail button untuk setiap order
- Empty state dengan CTA

### 5. E-Ticket
- Status banner (Lunas/Pending/Dibatalkan)
- Kode pesanan prominent
- Route visualization
- Info penumpang dan kursi
- Payment summary
- Print-friendly design

## 📸 Screenshot

### Landing Page
![Landing Page](docs/screenshots/landing.png)

### Jadwal Bus
![Schedules](docs/screenshots/schedules.png)

### Booking Form
![Booking](docs/screenshots/booking.png)

### E-Ticket
![E-Ticket](docs/screenshots/ticket.png)

## 🧪 Testing

### Akun Demo

Gunakan akun berikut untuk testing:

```
Email: byan@example.com
Password: password
```

### Test Data

Seeder menyediakan data dummy:
- 2 Bus Companies (PO CAN Travel, PO Sinar Jaya)
- 2 Routes (Semarang-Jakarta, Semarang-Surabaya)
- 2 Buses dengan 20 kursi masing-masing
- 2 Schedules
- 1 Sample order

### Manual Testing

1. **Register** - Buat akun baru
2. **Login** - Masuk dengan akun yang dibuat
3. **Search** - Cari jadwal berdasarkan rute
4. **Book** - Pilih kursi dan pesan tiket
5. **View Order** - Lihat e-ticket dan riwayat

## 📝 Validasi Input

### Register
- Name: required, string, max 255
- Email: required, email, unique
- Phone: required, string
- Password: required, min 8, confirmed

### Booking
- Schedule ID: required, exists
- Passengers: required, array, min 1
- Seat ID: required, exists
- Passenger Name: required, string, max 255
- ID Card: required, 16 digits

## 🔒 Security

- CSRF Protection pada semua form
- Password hashing dengan bcrypt
- SQL Injection prevention (Eloquent ORM)
- XSS Protection (Blade escaping)
- Authentication middleware
- Input validation

