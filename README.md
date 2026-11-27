# CargoTrace — Platform Visibilitas & Pelacakan Kargo Global

[![Laravel Version](https://img.shields.io/badge/Laravel-8.83-FF2D20?style=flat&logo=laravel)](https://laravel.com)
[![PHP Version](https://img.shields.io/badge/PHP-7.4%20%7C%208.x-777BB4?style=flat&logo=php)](https://php.net)
[![Database](https://img.shields.io/badge/MySQL-8.0-4479A1?style=flat&logo=mysql)](https://mysql.com)
[![Tests](https://img.shields.io/badge/PHPUnit-12%20Passed-brightgreen?style=flat&logo=checkmarx)](https://phpunit.de)
[![License](https://img.shields.io/badge/License-MIT-green.svg)](LICENSE)

> **Proyek Portofolio Akademik:** Ujian Akhir Semester (UAS) Pemrograman Web 2  
> **Arsitektur Sistem:** Service Layer Pattern &bull; Role-Based Access Control (RBAC) &bull; Leaflet.js Geolocation &bull; Open-Meteo Weather API &bull; REST API dengan Laravel Sanctum

---

## 1. Masalah & Solusi Bisnis

### Permasalahan yang Dihadapi (Problem)
- Informasi pelacakan kargo dan rantai pasok maritim seringkali tersebar di berbagai sistem ekspedisi yang terpisah, sehingga menyulitkan pemantauan menyeluruh.
- Pelanggan (*Customer*) kesulitan mengetahui posisi barang terkini, riwayat perjalanan yang transparan, serta estimasi waktu tiba (*Estimated Time of Arrival* / ETA) yang terprediksi secara akurat.
- Keterlambatan dan kendala operasional (*logistics exceptions* seperti cuaca ekstrem, penahanan bea cukai, atau kepadatan pelabuhan) seringkali tidak terdeteksi sejak awal, menyebabkan keterlambatan penanganan dan kerugian operasional.

### Solusi CargoTrace (Solution)
- **Siklus Hidup Kargo Terstandarisasi:** Menggunakan *State Machine* terpusat yang memvalidasi setiap tahapan pengiriman (`CREATED -> BOOKED -> PICKED_UP -> IN_TRANSIT -> OUT_FOR_DELIVERY -> DELIVERED`) serta mengunci status terminal (`DELIVERED`) dari manipulasi.
- **Linimasa Kronologis Append-Only:** Riwayat pergerakan kargo bersifat historis dan auditabel, menjamin pencatatan waktu tidak pernah mendahului kejadian sebelumnya (`occurred_at >= last_event`).
- **Mesin Kalkulasi Deterministik ETA & Delay:** Perhitungan keterlambatan matematis otomatis berdasarkan ambang batas waktu (*threshold* default 12 jam) lengkap dengan pembagian tingkat keparahan (*Severity: LOW, MEDIUM, HIGH*).
- **Visualisasi Geospasial Interaktif & Efek 3D:** Integrasi peta interaktif **Leaflet.js + OpenStreetMap** dengan visualisasi rute maritim berdimensi (*3D Perspective Radar View*), garis koordinat bercahaya (*glow polyline*), dan titik checkpoint dinamis.
- **Integrasi Cuaca Maritim Real-Time:** Panggilan langsung ke **Open-Meteo REST API** untuk menyajikan data suhu, kecepatan angin, dan kondisi cuaca di titik koordinat kapal terkini.
- **Manajemen Kendala Logistik (Exceptions):** Alur kerja terstruktur untuk pelaporan, eskalasi status, dan penyelesaian hambatan operasional (`OPEN -> INVESTIGATING -> RESOLVED`).

---

## 2. Tumpukan Teknologi & Layanan Eksternal

| Lapisan (Layer) | Teknologi | Detail Implementasi |
| :--- | :--- | :--- |
| **Backend Framework** | Laravel 8.83.29 (PHP 7.4 / 8.x) | Eloquent ORM, Service Layer, Laravel Sanctum, Form Requests |
| **Basis Data** | MySQL 8.0+ | InnoDB Engine, Relasi Foreign Key, Composite Indexing |
| **Antarmuka (Frontend)** | Blade + Tailwind CSS (CDN) | Palet Maritim (`#F8F3EA`, `#0B1957`, `#9ECCFA`, `#D1E8FF`), Desain Responsif Bento Grid |
| **Mesin Pemetaan** | Leaflet.js + OpenStreetMap | Visualisasi Rute Polylines, Layer Relief Satelit, Efek 3D Perspektif |
| **Analitik Grafik** | Chart.js | Diagram Distribusi Status Kargo (Doughnut) & Beban Ekspedisi (Bar Chart) |
| **API Cuaca Eksternal** | Open-Meteo REST API | Suhu, Kecepatan & Arah Angin, Status Cuaca Real-Time |
| **API Geocoding** | Nominatim OpenStreetMap | Konversi Alamat/Pelabuhan ke Koordinat Lintang & Bujur |
| **Pengujian Otomatis** | PHPUnit 9.6 | Feature Tests untuk Autentikasi, Hak Akses RBAC, dan Aturan Bisnis |

---

## 3. Arsitektur Sistem: Pola Service Layer

CargoTrace menerapkan prinsip **Thin Controller, Fat Service** agar alur logika bisnis terisolasi dari lapisan HTTP:

```mermaid
flowchart TD
    Client["Browser / REST Client"] --> MW["Middleware: RoleMiddleware & Sanctum"]
    MW --> Ctrl["Controllers (Entry Point HTTP)"]
    Ctrl --> Svc["Service Layer (Pusat Logika Bisnis)"]
    
    subgraph Services ["app/Services/"]
        S1["ShipmentService\n(Validasi State Machine & DB Transactions)"]
        S2["EtaService\n(Kalkulasi Deterministik Delay & Severity)"]
        S3["TrackingService\n(Validasi Kronologis Append-Only Timeline)"]
        S4["ExceptionService\n(Eskalasi & Resolusi Kendala Kargo)"]
        S5["ExternalApiService\n(Integrasi Open-Meteo Weather & Geocoding)"]
    end
    
    Svc --> Services
    Services --> Models["Model Eloquent ORM & Basis Data MySQL"]
```

---

## 4. Diagram Relasi Entitas (ERD & Data Dictionary)

Struktur tabel database dirancang dengan relasi integritas referensial yang kuat sesuai panduan UAS:

```mermaid
erDiagram
    users ||--o{ shipments : "membuat / memiliki"
    users ||--o{ tracking_events : "mencatat"
    users ||--o{ shipment_exceptions : "melaporkan / menyelesaikan"
    users ||--o{ notifications : "menerima"
    users ||--o{ audit_logs : "memicu aktivitas"

    carriers ||--o{ shipments : "ditugaskan ke"
    locations ||--o{ shipments : "asal / tujuan"
    locations ||--o{ tracking_events : "lokasi checkpoint"

    shipments ||--|{ shipment_items : "memuat komoditas"
    shipments ||--o{ tracking_events : "riwayat kronologis"
    shipments ||--o{ shipment_exceptions : "kendala operasional"
    shipments ||--o{ notifications : "peringatan otomatis"

    users {
        bigint id PK
        string name
        string email UK
        enum role "admin, operator, customer"
        string phone
        boolean is_active
    }

    shipments {
        bigint id PK
        string shipment_number UK
        string tracking_number UK
        bigint user_id FK
        bigint carrier_id FK
        bigint origin_id FK
        bigint destination_id FK
        enum cargo_type "general, dangerous_goods, reefer, liquid_bulk, dry_bulk"
        enum status "created, booked, picked_up, in_transit, out_for_delivery, delivered, exception, cancelled"
        timestamp expected_departure_at
        timestamp expected_arrival_at
        timestamp estimated_delivery_at
        boolean is_delayed
        decimal delay_hours
        enum delay_severity "LOW, MEDIUM, HIGH"
    }

    tracking_events {
        bigint id PK
        bigint shipment_id FK
        bigint location_id FK
        enum status_update
        string title
        decimal latitude
        decimal longitude
        timestamp occurred_at
    }

    shipment_exceptions {
        bigint id PK
        bigint shipment_id FK
        enum exception_type "customs_hold, weather_delay, port_congestion, damaged, misrouted, documentation_issue"
        enum severity "LOW, MEDIUM, HIGH, CRITICAL"
        enum status "OPEN, INVESTIGATING, RESOLVED"
        timestamp detected_at
        timestamp resolved_at
    }
```

---

## 5. Matriks Hak Akses Pengguna (Role-Based Access Control)

Aplikasi memiliki 3 peran dengan proteksi otorisasi di level server:

| Fitur & Modul | Administrator | Logistics Operator | Customer |
| :--- | :---: | :---: | :---: |
| **Lihat Dashboard Publik & Global Live Map** | ✅ | ✅ | ✅ |
| **Lihat Semua Daftar Pengiriman (All Shipments)**| ✅ | ✅ | ❌ *(Hanya milik sendiri)* |
| **Buat Pengiriman Baru (Booking Shipment)** | ✅ | ✅ | ❌ |
| **Tambah Riwayat Perjalanan (Tracking Event)** | ✅ | ✅ | ❌ |
| **Lapor & Selesaikan Kendala (Exceptions)** | ✅ | ✅ | ❌ |
| **Kelola Mitra Ekspedisi (Carriers Management)** | ✅ | ❌ | ❌ |
| **Kelola Pelabuhan & Hub (Locations Hub)** | ✅ | ❌ | ❌ |
| **Lihat Catatan Aktivitas Sistem (Audit Logs)** | ✅ | ❌ | ❌ |
| **Menerima Peringatan Notifikasi Keterlambatan**| ✅ | ✅ | ✅ |

---

## 6. Skenario Uji Demo Langsung (Panduan Ujian UAS)

Gunakan skenario teruji berikut saat mempresentasikan aplikasi di hadapan dosen:

### Skenario 1: Halaman Depan & Peta Dunia Interaktif (Global Live Map)
1. Buka browser di alamat `http://127.0.0.1:8000`.
2. Tunjukkan **Peta Dunia Live Pergerakan Kargo** berdimensi 3D perspektif yang dapat di-toggle (*Mode 3D ON/OFF*).
3. Klik tombol resi demo **`CT-20261107-JKTSBY001`**:
   - Tunjukkan garis rute linier pelayaran dari Pelabuhan Tanjung Priok ke Tanjung Perak.
   - Tunjukkan **Widget Cuaca Real-Time Open-Meteo** pada koordinat kapal saat ini.
4. Klik tombol resi demo **`CT-20261108-SGSUB999`**:
   - Tunjukkan indikator keterlambatan otomatis: **`DELAY 32.00h (HIGH)`**.
   - Tunjukkan titik penanda merah di Selat Karimun akibat kendala cuaca buruk (*Weather Delay*).

### Skenario 2: Login Multi-Role (Gunakan Tombol Quick Demo UAS)
Buka menu `/login`, gunakan tombol cepat:
- **Role Operator:** Buka menu *Shipments*, pilih kargo, lalu klik *Tambah Tracking Event*. Buktikan bahwa riwayat hanya bisa bertambah ke urutan terbawah (*append-only*).
- **Role Admin:** Buka menu *Carriers*, *Locations*, serta *Audit Trail Logs* (`/dashboard/audit-logs`) untuk membuktikan pencatatan aktivitas, waktu, dan IP pengguna.
- **Role Customer:** Perhatikan bahwa tata letak antarmuka otomatis berubah menjadi **Topbar Penuh** yang lapang. Customer hanya dapat melihat kargo miliknya sendiri.

---

## 7. Instalasi & Cara Menjalankan Lokal

### Prasyarat Sistem
- PHP versi 7.4.x atau 8.x
- Composer
- Basis Data MySQL (via XAMPP atau MySQL Service)

### Langkah Pemasangan:
1. **Clone repositori dan masuk ke direktori:**
   ```bash
   git clone https://github.com/USERNAME/cargotrace.git
   cd cargotrace
   ```
2. **Pasang paket dependensi PHP:**
   ```bash
   composer install
   ```
3. **Salin konfigurasi lingkungan (.env):**
   ```bash
   copy .env.example .env
   php artisan key:generate
   ```
4. **Konfigurasikan database pada file `.env`:**
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=cargotrace
   DB_USERNAME=root
   DB_PASSWORD=
   ```
5. **Jalankan migrasi tabel dan seed data demo resmi:**
   ```bash
   php artisan migrate:fresh --seed
   ```
6. **Jalankan server aplikasi:**
   ```bash
   php artisan serve
   ```
   Akses di browser melalui: `http://127.0.0.1:8000`

---

## 8. Menjalankan Pengujian Otomatis (Automated Tests)

Aplikasi dilengkapi dengan rangkaian pengujian fitur integrasi otomatis (*automated feature tests*) menggunakan **PHPUnit**:

```bash
./vendor/bin/phpunit tests/Feature
```

Pengujian mencakup:
- **`AuthTest.php`**: Validasi login, proteksi rute, dan token API Sanctum.
- **`ShipmentAuthorizationTest.php`**: Pencegahan akses silang data customer (*IDOR protection* 403 Forbidden).
- **`BusinessRulesTest.php`**: Pengujian validasi *State Machine*, *Append-Only Tracking*, kalkulasi deterministik keterlambatan, dan eskalasi kendala operasional.

---

## 9. Akun Demonstrasi (Default Seed Credentials)

| Role | Nama Pengguna | Alamat Email | Kata Sandi |
| :--- | :--- | :--- | :--- |
| **Administrator** | Budi Santoso (Admin) | `admin@cargotrace.com` | `password` |
| **Logistics Operator** | Hendra Wijaya (Operator) | `operator@cargotrace.com` | `password` |
| **Customer** | Siti Nurhaliza (Customer) | `customer@toko.com` | `password` |

*(Tersedia tombol pintas 1-Click Quick Demo Login pada halaman masuk untuk kemudahan pengujian).*

---

## 10. Lisensi & Hak Cipta
Dibuat sebagai pemenuhan Proyek Ujian Akhir Semester (UAS) mata kuliah Pemrograman Web 2.  
Lisensi di bawah **MIT License**.
