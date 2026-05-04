<div align="center">

# 📚 SIM-KP

<h3>✨ Sistem Informasi Manajemen Kerja Praktik ✨</h3>

[![Laravel](https://img.shields.io/badge/Laravel-12.x-FF2D20?style=for-the-badge&logo=laravel&logoColor=white)](https://laravel.com)
[![Vue.js](https://img.shields.io/badge/Vue.js-3.x-4FC08D?style=for-the-badge&logo=vue.js&logoColor=white)](https://vuejs.org)
[![Inertia](https://img.shields.io/badge/Inertia.js-2.x-9553E9?style=for-the-badge&logo=inertia&logoColor=white)](https://inertiajs.com)
[![TypeScript](https://img.shields.io/badge/TypeScript-5.x-3178C6?style=for-the-badge&logo=typescript&logoColor=white)](https://www.typescriptlang.org)
[![Tailwind CSS](https://img.shields.io/badge/Tailwind_CSS-4.x-06B6D4?style=for-the-badge&logo=tailwind-css&logoColor=white)](https://tailwindcss.com)
[![Bootstrap](https://img.shields.io/badge/Bootstrap-5.3-7952B3?style=for-the-badge&logo=bootstrap&logoColor=white)](https://getbootstrap.com)

<p align="center">
  <strong>Platform manajemen kerja praktik yang modern dan intuitif</strong><br>
  untuk memudahkan administrasi dan monitoring KP mahasiswa
</p>

[📖 Dokumentasi Arsitektur](./ARCHITECTURE.md) • [🚀 Demo](#) • [📝 Lisensi](#)

</div>

---

**SIM-KP** adalah sistem informasi berbasis web untuk mengelola proses kerja praktik mahasiswa secara komprehensif. Dibangun dengan teknologi modern dan arsitektur yang scalable untuk memberikan pengalaman pengguna yang optimal.

## 🛠️ Tech Stack

<table>
<tr>
<td width="50%" valign="top">

### 🔴 Backend

- ![Laravel](https://img.shields.io/badge/Laravel_12-FF2D20?style=flat&logo=laravel&logoColor=white) - PHP Framework yang powerful
- ![Sanctum](https://img.shields.io/badge/Sanctum-4.x-FF2D20?style=flat) - API authentication
- ![Spatie](https://img.shields.io/badge/Spatie_Permission-6.x-2D9CDB?style=flat) - Role & permission
- ![Pest](https://img.shields.io/badge/Pest_PHP-3.x-41B883?style=flat) - Testing framework

</td>
<td width="50%" valign="top">

### 🟢 Frontend

- ![Vue](https://img.shields.io/badge/Vue.js_3-4FC08D?style=flat&logo=vue.js&logoColor=white) - Progressive framework
- ![Inertia](https://img.shields.io/badge/Inertia.js_2-9553E9?style=flat) - Modern monolith
- ![TypeScript](https://img.shields.io/badge/TypeScript_5-3178C6?style=flat&logo=typescript&logoColor=white) - Type safety
- ![Tailwind](https://img.shields.io/badge/Tailwind_4.0-06B6D4?style=flat&logo=tailwind-css&logoColor=white) - Utility-first CSS
- ![Bootstrap](https://img.shields.io/badge/Bootstrap_5.3-7952B3?style=flat&logo=bootstrap&logoColor=white) - CSS framework (Base)

</td>
</tr>
</table>

### 📦 Libraries & Tools

| Kategori             | Libraries                                                   |
| -------------------- | ----------------------------------------------------------- |
| **State Management** | Pinia                                                       |
| **Visualization**    | Chart.js, Swiper, Lightgallery                              |
| **UI Components**    | SweetAlert2, Vue3 Toastify, Vue Multiselect, Vue Datepicker |
| **Data Tables**      | DataTables.net with Bootstrap 5                             |
| **Form Controls**    | Vue Draggable, NoUISlider, Vue3 Dropzone                    |
| **Build Tool**       | Vite 5.x                                                    |

## 🚀 Quick Start

### Prerequisites

```bash
PHP >= 8.2
Composer
Node.js >= 18
MySQL
```

## Instalasi

1. Clone repository

```
git clone https://github.com/aidilsaputrakirsan/sim-kp.git
cd sim-kp
```

2. Install dependencies & setup

```
composer setup
```

Script ini akan menjalankan:

- composer install - Install PHP dependencies
- Copy .env.example ke .env
- php artisan key:generate - Generate app key
- php artisan migrate - Migrasi database
- npm install - Install Node dependencies
- npm run build - Build frontend assets

3. Konfigurasi environment

```
cp .env.example .env
# Edit .env sesuai konfigurasi database Anda
```

Sesuaikan konfigurasi berikut:

```text
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=sim_kp
DB_USERNAME=root
DB_PASSWORD=
```

4. Jalankan development server

```
composer dev
```

Server akan berjalan di: http://localhost:8000 🎉

5.  Alternatif Command

```
# Manual installation
composer install && npm install

# Build untuk production
npm run build

# Jalankan tests
composer test
php artisan test

# Code formatting dengan Pint
./vendor/bin/pint

# Database operations
php artisan migrate
php artisan db:seed
php artisan migrate:fresh --seed

```

## 📁 Struktur Proyek

```text
sim-kp/
│
├── 📂 app/                          # Core application
│   ├── Enums/                       # Enum classes (Status, Roles, etc.)
│   ├── Exports/                     # Excel Export classes
│   ├── Imports/                     # Excel Import classes
│   ├── Http/
│   │   ├── Controllers/             # HTTP controllers
│   │   ├── Middleware/              # Custom middleware
│   │   └── Requests/                # Form requests
│   ├── Models/                      # Eloquent models
│   ├── Observers/                   # Model Observers (Notifications, logging)
│   ├── Providers/                   # Service providers
│   └── Services/                    # Business logic layer (Service classes)
│
├── 📂 resources/                    # Frontend assets
│   ├── css/                         # Stylesheets (Tailwind & CSS)
│   ├── js/
│   │   ├── Components/              # Vue reusable components
│   │   ├── Composables/             # Vue composition functions (Logic abstraction)
│   │   ├── Layouts/                 # Page layouts
│   │   ├── Pages/                   # Inertia pages (Domain-based folders)
│   │   ├── Utils/                   # Helper utilities
│   │   ├── stores/                  # Pinia stores
│   │   ├── types/                   # TypeScript definitions (Interfaces & Types)
│   │   └── app.ts                   # Main app entry
│   └── views/                       # Blade templates
│
├── 📂 database/                     # Database files
│   ├── factories/                   # Model factories
│   ├── migrations/                  # Database migrations
│   └── seeders/                     # Data seeders
│
├── 📂 routes/                       # Route definitions
│   ├── modules/                     # Modular routes (Pendaftaran, Bimbingan, etc.)
│   ├── web.php                      # Web entry routes
│   └── api.php                      # API routes
│
├── 📂 public/                       # Public assets & entry
├── 📂 storage/                      # Generated files & logs
├── 📂 tests/                        # Test suites (Pest)
└── 📂 config/                       # Configuration files
│
├── 📄 composer.json                 # PHP dependencies
├── 📄 package.json                  # Node dependencies
├── 📄 vite.config.js                # Vite configuration
├── 📄 tsconfig.json                 # TypeScript config
└── 📄 .env.example                  # Environment template

```

## 🎨 Fitur Utama

Aplikasi ini mencakup seluruh siklus hidup Kerja Praktik mahasiswa:

- 📊 **Dashboard Interaktif**: Statistik real-time untuk Mahasiswa, Dosen, dan Koordinator Prodi.
- 👥 **Manajemen Data Master**: Pengelolaan data Mahasiswa & Dosen dengan sistem Import/Export Excel yang canggih.
- 📝 **Pendaftaran & Pengajuan**: Alur pendaftaran KP, pengajuan surat permohonan, hingga surat pengantar resmi.
- 🤝 **Sistem Bimbingan**: Monitoring aktivitas bimbingan mingguan (logbook) dengan verifikasi dosen pembimbing.
- 📂 **Manajemen Dokumen**: Pengelolaan dan verifikasi bertingkat untuk Proposal dan Laporan KP.
- 🏆 **Penilaian & Kelulusan**: Proses penilaian komprehensif, pendaftaran seminar hasil, hingga status kelulusan.
- 📖 **Sumber Daya & Katalog**: Pusat informasi panduan KP dan arsip proyek KP mahasiswa terdahulu.
- 📄 **PDF Engine Otomatis**: Pembuatan dokumen formal (KP-001 s/d KP-006) secara instan sesuai template resmi.
- 🔔 **Notifikasi Real-time**: Pemberitahuan otomatis untuk setiap perubahan status pendaftaran dan verifikasi.

## 🤝 Kontribusi

Kontribusi sangat diterima! Silakan buat pull request atau buka issue untuk diskusi fitur baru.

## 📄 Lisensi

Project ini dilisensikan under MIT License

<div align="center"> <h3>💖 Dikembangkan dengan sepenuh hati untuk kemudahan manajemen Kerja Praktik</h3>

[![GitHub](https://img.shields.io/badge/GitHub-paylays-181717?style=for-the-badge&logo=github&logoColor=white)](https://github.com/paylays)
[![Repository](https://img.shields.io/badge/Repository-sim--kp-blue?style=for-the-badge&logo=git&logoColor=white)](https://github.com/aidilsaputrakirsan/sim-kp)

<sub>Built with Laravel 12 • Vue.js 3 • TypeScript • Tailwind v4 • Bootstrap 5</sub>

</div>
