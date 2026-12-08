# 🏥 Phòng Khám Thú Cưng - Website Quản Lý & Đặt Lịch Online

<p align="center">
  <img src="https://img.shields.io/badge/Laravel-11.x-FF2D20?style=for-the-badge&logo=laravel&logoColor=white" alt="Laravel 11">
  <img src="https://img.shields.io/badge/PHP-8.3+-777BB4?style=for-the-badge&logo=php&logoColor=white" alt="PHP 8.3">
  <img src="https://img.shields.io/badge/MariaDB-11.x-003545?style=for-the-badge&logo=mariadb&logoColor=white" alt="MariaDB 11">
  <img src="https://img.shields.io/badge/Tailwind_CSS-3.x-38B2AC?style=for-the-badge&logo=tailwind-css&logoColor=white" alt="Tailwind CSS">
  <img src="https://img.shields.io/badge/Alpine.js-3.x-8BC0D0?style=for-the-badge&logo=alpine.js&logoColor=white" alt="Alpine.js">
  <img src="https://img.shields.io/badge/Reverb-1.x-FF6B35?style=for-the-badge&logo=laravel&logoColor=white" alt="Laravel Reverb">
  <img src="https://img.shields.io/badge/Docker-Ready-2496ED?style=for-the-badge&logo=docker&logoColor=white" alt="Docker Ready">
</p>

<p align="center">
  <a href="https://github.com/taint310105/phong-kham-thu-cung/actions"><img src="https://github.com/taint310105/phong-kham-thu-cung/actions/workflows/ci-cd.yml/badge.svg" alt="CI/CD Status"></a>
  <img src="https://img.shields.io/badge/License-MIT-green.svg" alt="License">
  <img src="https://img.shields.io/badge/Tests-Passing-brightgreen.svg" alt="Tests">
  <img src="https://img.shields.io/badge/Production-Ready-blue.svg" alt="Production Ready">
</p>

---

## 📋 Tổng Quan Dự Án

**Phòng Khám Thú Cưng** là hệ thống quản lý phòng khám thú y toàn diện kết hợp giữa **Cổng thông tin SEO** và **Hệ thống quản lý nghiệp vụ** được xây dựng trên **Laravel 11** với **Laravel Breeze (Blade Stack)**.

### 🌐 Demo & Links
- **Production**: https://phongkhamthucung.nauto.io.vn
- **Repository**: https://github.com/taint310105/phong-kham-thu-cung
- **Documentation**: [PRODUCTION_CHECKLIST.md](deploy/PRODUCTION_CHECKLIST.md)

---

## ✨ Tính Năng Chính

### 🏠 Cổng Thông Tin Công Khai (SEO Portal)
- **Trang chủ**: Hero slider, giới thiệu, dịch vụ nổi bật, đội ngũ bác sĩ, thư viện ảnh, bài viết mới nhất
- **Dịch vụ**: Phân loại 3 nhóm (Khám bệnh, Tiêm phòng, Spa & Chăm sóc) với tabs, giá, thời gian
- **Đội ngũ bác sĩ**: Hồ sơ chi tiết, chuyên khoa, lịch làm việc, booking trực tiếp
- **Blog/Tin tức**: Phân trang, tìm kiếm, lọc danh mục, SEO schema.org (Article, BlogPosting)
- **Thư viện ảnh**: Banner slider + grid gallery, lightbox
- **SEO hoàn chỉnh**: Meta tags, Open Graph, Twitter Card, Canonical, Sitemap.xml, Robots.txt

### 👤 Khách Hàng (Customer Dashboard)
- **Hồ sơ thú cưng**: CRUD hoàn chỉnh (tên, loài, giống, tuổi, cân nặng, giới tính, ảnh, ghi chú)
- **Đặt lịch 4 bước**: Chọn thú cưng → Dịch vụ/Bác sĩ → Ngày/Giờ (AJAX realtime) → Xác nhận
- **Quản lý lịch hẹn**: Lọc theo trạng thái/ngày, xem chi tiết, sửa, hủy (trước 2h)
- **Lịch sử khám**: Bệnh án, đơn thuốc, thanh toán

### 🩺 Bác Sĩ (Doctor Dashboard)
- **Dashboard**: Thống kê hôm nay, ca làm việc, lịch hẹn theo trạng thái
- **Quản lý lịch hẹn**: Lọc, tìm kiếm, cập nhật trạng thái (pending→confirmed→in_progress→completed)
- **Bệnh án điện tử**: Tạo/sửa/xem, triệu chứng, chẩn đoán, lời dặn
- **Đơn thuốc động**: Thêm/xóa thuốc realtime (Alpine.js) với đầy đủ thông tin

### 🛠️ Quản Trị (Admin Panel)
- **Dashboard**: Biểu đồ doanh thu (Chart.js line chart), trạng thái lịch hẹn (doughnut chart), realtime updates
- **CMS Bài viết**: TinyMCE editor, upload ảnh, SEO fields, toggle publish, slug auto-generate
- **Quản lý hình ảnh**: Banner/Thư viện, sắp xếp thứ tự, toggle hiển thị
- **Quản lý dịch vụ**: CRUD, toggle active, phân loại
- **Quản lý người dùng**: CRUD, phân quyền (customer/doctor/admin), avatar
- **Lịch hẹn & Thanh toán**: Xem, sửa, ghi nhận thanh toán (tiền mặt/chuyển khoản)

### ⚡ Realtime (Laravel Reverb)
- **Events**: `AppointmentStatusChanged`, `NewAppointmentCreated`
- **Channels**: `appointments.{id}`, `appointment-status.{id}`, `doctor.{id}.appointments`, `admin.dashboard`
- **Auto-refresh**: Dashboard stats, appointment status badges, toast notifications

### 📧 Tự Động Hóa
- **Nhắc lịch tiêm**: Command `reminders:send-vaccines` chạy hàng ngày 08:00
- **Email template**: Responsive HTML với thông tin chi tiết, CTA booking
- **Scheduler**: Laravel Scheduler + Supervisor

### 💳 Thanh Toán
- **Ghi nhận tại quầy**: Tiền mặt / Chuyển khoản
- **Cấu trúc mở**: Sẵn sàng tích hợp VNPay/MoMo (Phase sau)

---

## 🏗️ Kiến Trúc & Tech Stack

| Layer | Technology |
|-------|------------|
| **Backend** | Laravel 11.x, PHP 8.3+ |
| **Frontend** | Blade Templates, Tailwind CSS 3.x, Alpine.js 3.x |
| **Authentication** | Laravel Breeze (Blade Stack) |
| **Database** | MariaDB 11.x (utf8mb4_unicode_ci) |
| **Cache/Queue** | Redis 7+, Database Queue |
| **Realtime** | Laravel Reverb (WebSocket) |
| **Broadcasting** | Private Channels, Presence Channels |
| **Email** | Laravel Mail (SMTP) |
| **Scheduler** | Laravel Scheduler + Supervisor |
| **Search/SEO** | Eloquent Scopes, Schema.org JSON-LD |
| **Editor** | TinyMCE 7 (Admin CMS) |
| **Charts** | Chart.js 4.x |
| **Container** | Docker, Docker Compose |
| **CI/CD** | GitHub Actions |
| **Web Server** | Nginx + PHP-FPM 8.3 |
| **Process Manager** | Supervisor |
| **SSL** | Let's Encrypt (Certbot) |

---

## 🗄️ Cơ Sở Dữ Liệu (10 Bảng)

| Bảng | Mô Tả |
|------|-------|
| `users` | Mở rộng Breeze: phone, address, role, avatar, specialty, bio |
| `pets` | Hồ sơ thú cưng: species, breed, age, weight, gender, image |
| `services` | 6 dịch vụ: Khám, Tiêm phòng, Spa (3 nhóm) |
| `doctor_schedules` | Lịch làm việc bác sĩ (ngày, giờ, available) |
| `appointments` | Đặt lịch: customer, pet, doctor, service, date, time, status, payment |
| `medical_records` | Bệnh án: symptoms, diagnosis, notes, next_vaccine_date, is_reminded |
| `prescriptions` | Đơn thuốc động: medicine, quantity, unit, dosage, instructions |
| `posts` | Blog SEO: category, title, slug, content, thumbnail, meta tags |
| `galleries` | Banner/Thư viện: title, image, type, link, sort_order |
| `payments` | Thanh toán: method, amount, transaction_code, status |

---

## 🚀 Quick Start

### Yêu Cầu Hệ Thống
- PHP 8.3+, Composer 2.6+, Node.js 20+, MariaDB 10.6+, Redis 7+
- PHP Extensions: bcmath, ctype, curl, dom, fileinfo, gd, iconv, mbstring, openssl, pdo, pdo_mysql, tokenizer, xml, xmlwriter, zip, redis, imagick

### Cài Đặt Local

```bash
# 1. Clone repository
git clone https://github.com/taint310105/phong-kham-thu-cung.git
cd phong-kham-thu-cung

# 2. Cài đặt dependencies
composer install
npm install

# 3. Cấu hình môi trường
cp .env.example .env
php artisan key:generate

# 4. Cấu hình .env (database, mail, redis, reverb)
# DB_CONNECTION=mariadb
# DB_HOST=127.0.0.1
# DB_PORT=3306
# DB_DATABASE=phong_kham_thu_cung
# DB_USERNAME=root
# DB_PASSWORD=
# REDIS_HOST=127.0.0.1
# REDIS_PASSWORD=null
# REVERB_SERVER_HOST=0.0.0.0
# REVERB_SERVER_PORT=8080
# REVERB_APP_KEY=your-key
# REVERB_APP_SECRET=your-secret
# REVERB_APP_ID=1

# 4. Database & Storage
php artisan migrate:fresh --seed
php artisan storage:link

# 5. Build assets
npm run build

# 6. Chạy server
php artisan serve

# 7. Chạy Reverb (terminal riêng)
php artisan reverb:start --host=0.0.0.0 --port=8080

# 8. Chạy Queue Worker (terminal riêng)
php artisan queue:work

# 9. Chạy Scheduler (terminal riêng)
php artisan schedule:work
```

### Tài Khoản Mặc Định (Sau Seeder)
| Role | Email | Password |
|------|-------|----------|
| Admin | admin@phongkhamthucung.nauto.io.vn | 12345678 |
| Bác sĩ | bs.khang@phongkhamthucung.nauto.io.vn | 12345678 |
| Khách hàng | lananh.vo@gmail.com | 12345678 |

---

## 🐳 Docker Deployment

```bash
# Production
docker-compose -f docker-compose.prod.yml up -d --build

# Check logs
docker-compose -f docker-compose.prod.yml logs -f app
```

---

## 🚀 Production Deployment

### 1. Server Requirements
- Ubuntu 22.04/24.04 LTS, 2+ vCPU, 4GB+ RAM, 50GB+ SSD
- Domain: `phongkhamthucung.nauto.io.vn` (A record → Server IP)

### 2. Quick Deploy
```bash
# Trên server production
curl -fsSL https://raw.githubusercontent.com/taint310105/phong-kham-thu-cung/main/deploy/scripts/deploy.sh | sudo bash
```

### 3. Chi Tiết Triển Khai
Xem hướng dẫn đầy đủ tại: [DEPLOYMENT_CHECKLIST.md](deploy/PRODUCTION_CHECKLIST.md)

### 4. SSL & Nginx
```bash
# Tự động setup SSL + Nginx
sudo bash deploy/scripts/setup-ssl.sh
```

### 5. Verification
```bash
# Kiểm tra toàn bộ hệ thống
bash deploy/scripts/verify-deployment.sh
```

---

## 🧪 Testing

```bash
# Chạy test suite
php artisan test --parallel

# Coverage report
php artisan test --coverage-clover=coverage.xml

# Browser testing (Dusk)
php artisan dusk
```

---

## 📁 Cấu Trúc Thư Mục Quan Trọng

```
├── app/
│   ├── Http/Controllers/          # Controllers (Customer, Doctor, Admin, Public)
│   ├── Models/                    # Eloquent Models (10 models)
│   ├── Events/                    # Broadcasting Events
│   ├── Console/Commands/          # Artisan Commands (reminders)
│   └── Policies/                  # Authorization Policies
├── resources/views/
│   ├── layouts/                   # Master, Admin, Navigation, Footer
│   ├── home.blade.php             # Trang chủ
│   ├── customer/                  # Customer Dashboard
│   ├── doctor/                    # Doctor Dashboard
│   ├── admin/                     # Admin Panel
│   └── booking/                   # Booking Flow (4 steps)
├── routes/
│   ├── web.php                    # Public + Auth + Admin routes
│   ├── console.php                # Scheduler commands
│   └── channels.php               # Broadcasting channels
├── database/
│   ├── migrations/                # 12 migration files
│   ├── seeders/                   # 11 seeder classes
│   └── sql/phong_kham_thu_cung.sql # Full SQL dump
├── deploy/
│   ├── nginx/                     # Nginx config
│   ├── supervisor/                # Supervisor config
│   ├── scripts/                   # Deploy, SSL, Cron, Verify scripts
│   └── PRODUCTION_CHECKLIST.md    # Full deployment guide
├── docker-compose.prod.yml        # Production Docker Compose
├── Dockerfile.prod                # App Dockerfile
├── Dockerfile.reverb              # Reverb Dockerfile
└── .github/workflows/ci-cd.yml    # GitHub Actions CI/CD
```

---

## 🔐 Bảo Mật

- [x] HTTPS Only (SSL/TLS 1.2+)
- [x] Security Headers (CSP, HSTS, X-Frame-Options, etc.)
- [x] CSRF Protection (Laravel built-in)
- [x] SQL Injection Prevention (Eloquent ORM)
- [x] XSS Prevention (Blade escaping, TinyMCE sanitization)
- [x] Rate Limiting (Login, API)
- [x] Password Hashing (Bcrypt/Argon2)
- [x] Role-based Authorization (Middleware + Policies)
- [x] Concurrency Control (DB Locks for booking)
- [x] Input Validation (Form Requests)

---

## 📊 Monitoring & Logs

```bash
# Application logs
tail -f storage/logs/laravel.log

# Queue worker logs
tail -f storage/logs/queue-worker.log

# Reverb logs
tail -f storage/logs/reverb.log

# Scheduler logs
tail -f storage/logs/scheduler.log

# Nginx logs
tail -f /var/log/nginx/phongkhamthucung.nauto.io.vn.access.log
```

---

## 🤝 Contributing

1. Fork repository
2. Create feature branch (`git checkout -b feature/amazing-feature`)
3. Commit changes (`git commit -m 'Add amazing feature'`)
4. Push to branch (`git push origin feature/amazing-feature`)
5. Open Pull Request

---

## 📄 License

Distributed under the MIT License. See `LICENSE` for more information.

---

## 📞 Contact & Support

- **Repository**: https://github.com/taint310105/phong-kham-thu-cung
- **Issues**: https://github.com/taint310105/phong-kham-thu-cung/issues
- **Production**: https://phongkhamthucung.nauto.io.vn
- **Email**: admin@phongkhamthucung.nauto.io.vn

---

## 🙏 Acknowledgments

- [Laravel](https://laravel.com) - The PHP Framework for Web Artisans
- [Laravel Breeze](https://laravel.com/docs/starter-kits#laravel-breeze) - Minimal Authentication Scaffolding
- [Tailwind CSS](https://tailwindcss.com) - A Utility-First CSS Framework
- [Alpine.js](https://alpinejs.dev) - A Rugged, Minimal Frontend Framework
- [Laravel Reverb](https://reverb.laravel.com) - First-Party WebSocket Server for Laravel
- [Chart.js](https://www.chartjs.org) - Simple yet flexible JavaScript charting
- [TinyMCE](https://www.tiny.cloud) - The World's Most Popular Rich Text Editor
- [MariaDB](https://mariadb.org) - Community-Developed Relational Database

---

<p align="center">
  <strong>Made with ❤️ for Phòng Khám Thú Cưng</strong><br>
  <sub>Built on Laravel 11 • Deployed with Docker • Powered by Reverb</sub>
</p>