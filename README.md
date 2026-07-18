# VAGO 2026

Website hội nghị song ngữ (EN/VI) — Laravel 12, Filament 5, Livewire wizards, OnePay mock.

## Stack

- PHP 8.2+ / Laravel 12 / Filament 5
- Vite + Tailwind CSS 4 + DESIGN.md tokens
- GSAP + Lenis + Alpine.js
- Dompdf (biên lai)

## Quick start

```bash
composer install
cp .env.example .env   # nếu chưa có
php artisan key:generate
php artisan migrate
php artisan db:seed
php artisan db:seed --class=AdminSeeder
php artisan storage:link
npm install
npm run build
php artisan serve
```

Dev (song song):

```bash
composer dev
# hoặc: php artisan serve + npm run dev
```

## URLs

| Path | Mô tả |
|------|--------|
| `/en`, `/vi` | Trang chủ |
| `/en/register`, `/vi/register` | Đăng ký đại biểu |
| `/en/abstract`, `/vi/abstract` | Nộp abstract |
| `/admin` | Filament admin |

Admin mặc định (sau `AdminSeeder`): `admin@vago2026.test` / `password`

## Guides

Xem thư mục [`AI/`](./AI/) — overview, bootstrap, design, Livewire, Filament, mail, OnePay, testing, AI conventions.

## Ghi chú

- `ONEPAY_MOCK=true` cho local
- `MAIL_MAILER=log` local; production dùng SMTP
- Đổi brand/fees/deadlines trong `config/conference.php` + `lang/{en,vi}/conference.php`
- Sửa UI tokens: `DESIGN.md` → `npm run design:export`
