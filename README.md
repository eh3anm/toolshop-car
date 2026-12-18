<div align="center">

# 🚗 ToolShop Car — Automotive Spare Parts E-Commerce

**A full-stack RTL Persian automotive spare-parts store built with Laravel 12, Blade, Tailwind CSS v4, Intervention Image, and Iranian validation rules.**

**فروشگاه آنلاین لوازم یدکی خودرو با طراحی راست‌چین، ساخته‌شده با لاراول ۱۲، Blade، Tailwind CSS v4، پردازش تصویر Intervention Image و قوانین اعتبارسنجی اختصاصی ایران.**

[![Laravel](https://img.shields.io/badge/Laravel-12.x-FF2D20?style=for-the-badge&logo=laravel&logoColor=white)](https://laravel.com/)
[![PHP](https://img.shields.io/badge/PHP-8.2%2B-777BB4?style=for-the-badge&logo=php&logoColor=white)](https://www.php.net/)
[![Tailwind CSS](https://img.shields.io/badge/Tailwind%20CSS-4.0-06B6D4?style=for-the-badge&logo=tailwindcss&logoColor=white)](https://tailwindcss.com/)
[![Vite](https://img.shields.io/badge/Vite-6.x-646CFF?style=for-the-badge&logo=vite&logoColor=white)](https://vitejs.dev/)
[![License: MIT](https://img.shields.io/badge/License-MIT-22C55E?style=for-the-badge)](LICENSE)

[English](#-english-documentation) • [فارسی](#-مستندات-فارسی)

</div>

---

## 📸 Visual Showcase / پیش‌نمایش تصویری

<p align="center">
  <img src="assets/screenshots/landing.png" alt="ToolShop Car Landing & Auth Page" width="88%" />
</p>

<p align="center">
  <img src="assets/screenshots/catalog.png" alt="ToolShop Car Product Catalog" width="88%" />
</p>

<details>
  <summary>🛒 View Product Detail, Shopping Cart & Admin Dashboard / مشاهده جزئیات محصول، سبد خرید و پنل ادمین</summary>
  <p align="center">
    <img src="assets/screenshots/product-detail.png" alt="Product Detail Page" width="88%" />
  </p>
  <p align="center">
    <img src="assets/screenshots/shopping-cart.png" alt="Shopping Cart & Checkout" width="88%" />
  </p>
  <p align="center">
    <img src="assets/screenshots/admin-dashboard.png" alt="Admin Dashboard" width="88%" />
  </p>
</details>

---

## 🇬🇧 English Documentation

### Overview & Key Features

**ToolShop Car** is a role-based automotive parts e-commerce web application built on **Laravel 12**, offering a complete customer shopping experience alongside an integrated store administration panel.

- **Role-Based Access & Security:**
  - Customer registration, login, session regeneration on logout, profile completion, password updates, and cropped avatar uploads (`Intervention Image v3`).
  - Strict authorization guards preventing IDOR across user profiles, comments, cart items, and admin-only actions (product/brand/category creation & user banning).
- **Custom Iranian Validation Rules (`app/Rules/`):**
  - `IranianNationalCode`: Checksum-verified 10-digit national code validation.
  - `IranianMobileNumber`: Mobile format validation (`09xxxxxxxxx`).
  - `IranianPostalCode`: 10-digit Iranian postal code validation.
- **Catalog, Search & Reviews:**
  - Paginated product catalog with brand, category, compatible vehicle models, and cropped product thumbnails.
  - Search by keyword (title, specs, vehicle), brand, or category.
  - Customer reviews with create, edit, delete, and profanity filter validation.
- **Shopping Cart & Transactional Checkout:**
  - Add/remove items with real-time total fee calculation.
  - Atomic database checkout (`DB::transaction`) that records purchased items in `purchasehistories` and clears the active cart.
- **Admin Moderation & Store Management:**
  - Manage brands, categories, products, product images, and banned users (`/ban-list`).
- **Demo Seeder & Feature Tests:**
  - Run `php artisan migrate --seed` for instant Persian demo data (`admin@toolshop.ir` / `Admin1234!` and `customer@toolshop.ir` / `Customer1234!`).
  - Backed by PHPUnit feature tests (`tests/Feature/ToolshopTest.php`).

### Tech Stack

- **Backend:** PHP 8.2+, Laravel 12, Eloquent ORM, Intervention Image v3 (GD driver)
- **Database:** SQLite (default out-of-the-box) or MySQL / MariaDB
- **Frontend:** Blade components, Tailwind CSS v4, Bootstrap RTL utilities, Vite 6
- **Testing:** PHPUnit 11 + Laravel Feature Tests

### Getting Started

#### Prerequisites
- PHP **8.2+** with `pdo_sqlite` / `pdo_mysql`, `gd`, `mbstring`, `xml` extensions
- Composer **2.x**
- Node.js **20+** & npm

#### Installation & Running Locally

```bash
# 1. Clone the repository
git clone https://github.com/eh3anm/toolshop-car.git
cd toolshop-car

# 2. Install PHP & JavaScript dependencies
composer install
npm install

# 3. Configure environment & application key
cp .env.example .env
php artisan key:generate

# 4. Prepare database (SQLite default) & seed demo data
touch database/database.sqlite
php artisan migrate --seed
php artisan storage:link

# 5. Build frontend assets & start the development server
npm run build
php artisan serve
```

Open `http://127.0.0.1:8000` in your browser.

#### Demo Accounts (after `php artisan migrate --seed`)

| Role | Email | Password |
| :--- | :--- | :--- |
| **Admin** | `admin@toolshop.ir` | `Admin1234!` |
| **Customer** | `customer@toolshop.ir` | `Customer1234!` |

### Testing

```bash
php artisan test
```

### Project Structure

```text
toolshop-car/
├── app/
│   ├── Http/
│   │   ├── Controllers/      # Admin, Brand, Category, Comment, Customer, Order, Product, User
│   │   └── Requests/         # CreateProfileRequest, UserLoginRequest, UserRegisterRequest
│   ├── Models/               # User, Admin, Customer, Profile, Product, Brand, Category, Order, Comment, Ban, ...
│   └── Rules/                # IranianNationalCode, IranianMobileNumber, IranianPostalCode
├── assets/
│   └── screenshots/          # UI showcase screenshots
├── database/
│   ├── migrations/           # 16 relational schema migrations
│   └── seeders/              # DatabaseSeeder (Persian automotive demo dataset)
├── resources/
│   ├── css/ & js/            # Tailwind v4 & Vite frontend entry points
│   └── views/                # Blade layouts, storefront, cart, search & admin forms
├── routes/web.php            # Authenticated storefront & admin routes
├── tests/Feature/
│   └── ToolshopTest.php      # Auth, RBAC/IDOR, catalog & checkout feature tests
├── .env.example
├── LICENSE                   # MIT License
└── README.md
```

---

<div dir="rtl">

## 🇮🇷 مستندات فارسی

### معرفی و ویژگی‌های کلیدی

پروژه **ToolShop Car** یک فروشگاه آنلاین لوازم یدکی خودرو با رابط کاربری راست‌چین است که با **Laravel 12**، **Blade** و **Tailwind CSS v4** توسعه داده شده و شامل پنل مشتری و پنل مدیریت است.

- **احراز هویت و کنترل دسترسی (RBAC):**
  - ثبت‌نام، ورود، خروج ایمن با بازتولید Session، تکمیل پروفایل، تغییر رمز عبور و آپلود آواتار با برش خودکار (`Intervention Image v3`).
  - کنترل دقیق مجوزها برای جلوگیری از دسترسی غیرمجاز به پروفایل دیگران، دیدگاه‌ها، سبد خرید و مسیرهای مدیریتی.
- **قوانین اعتبارسنجی بومی ایران (`app/Rules/`):**
  - اعتبارسنجی الگوریتمی کد ملی (`IranianNationalCode`)، شماره موبایل (`IranianMobileNumber`) و کد پستی ۱۰ رقمی (`IranianPostalCode`).
- **کاتالوگ محصولات، جستجو و نظرات:**
  - نمایش صفحه‌بندی‌شده لوازم یدکی با برند، دسته‌بندی، خودروی سازگار و تصویر محصول.
  - جستجوی پیشرفته بر اساس عنوان، مشخصات، نام خودرو، برند و دسته‌بندی.
  - ثبت، ویرایش و حذف نظرات مشتریان با فیلتر کلمات نامناسب.
- **سبد خرید و ثبت سفارش تراکنشی:**
  - افزودن و حذف محصولات در سبد خرید با محاسبه جمع کل و ثبت نهایی سفارش درون تراکنش دیتابیس (ذخیره در `purchasehistories`).
- **پنل مدیریت:** تعریف برند، دسته‌بندی، افزودن/حذف محصول و مدیریت لیست کاربران مسدودشده (`/ban-list`).
- **داده نمونه و تست‌های خودکار:** شامل `DatabaseSeeder` با قطعات نمونه فارسی و تست‌های PHPUnit (`ToolshopTest`).

### راه‌اندازی و اجرا

</div>

```bash
# ۱. کلون کردن مخزن
git clone https://github.com/eh3anm/toolshop-car.git
cd toolshop-car

# ۲. نصب وابستگی‌های PHP و Node.js
composer install
npm install

# ۳. تنظیم فایل محیطی و کلید برنامه
cp .env.example .env
php artisan key:generate

# ۴. اجرای مایگریشن‌ها و داده‌های نمونه
touch database/database.sqlite
php artisan migrate --seed
php artisan storage:link

# ۵. بیلد فایل‌های فرانت‌اند و اجرای سرور
npm run build
php artisan serve

# اجرای تست‌های خودکار
php artisan test
```

---

## 📄 License & Author / مجوز و نویسنده

- **License:** Distributed under the **MIT License**. See [`LICENSE`](LICENSE) for full details.
- **مجوز:** این پروژه تحت مجوز **MIT** منتشر شده است. برای جزئیات بیشتر فایل [`LICENSE`](LICENSE) را مطالعه کنید.
- **Author / نویسنده:** [Ehsan Khodadust (`@eh3anm`)](https://github.com/eh3anm)
