# 📅 SitPlaner

---

## 🇮🇷 فارسی

### معرفی پروژه

SitPlaner یک پروژه برنامه‌ریزی و مدیریت روزانه است که با استفاده از Laravel توسعه داده شده.
هدف پروژه ساخت یک سیستم برنامه‌ریزی ماژولار، تمیز و قابل توسعه برای مدیریت روزها، برنامه‌ها و چرخه‌های زمانی است.

---

## ✨ ویژگی‌ها

* سیستم مدیریت روزها (Day System)
* همگام‌سازی خودکار روزها
* معماری تمیز و قابل توسعه
* استفاده از Service Layer
* زمان‌بندی خودکار با Laravel Scheduler
* طراحی شده برای توسعه به SaaS در آینده

---

## 🛠️ تکنولوژی‌ها

* PHP
* Laravel
* MySQL
* Blade
* HTML / CSS / JavaScript
* Git & GitHub

---

## 📦 پیش‌نیازها

قبل از اجرای پروژه، این موارد باید روی سیستم نصب باشند:

* PHP 8.2+
* Composer
* MySQL
* Node.js
* NPM
* Git

---

## ⚙️ مراحل نصب پروژه

### 1. کلون کردن پروژه

```bash
git clone https://github.com/your-username/sitplaner.git
```

### 2. ورود به پوشه پروژه

```bash
cd sitplaner
```

### 3. نصب وابستگی‌های PHP

```bash
composer install
```

### 4. نصب وابستگی‌های فرانت

```bash
npm install
```

### 5. ساخت فایل تنظیمات

```bash
cp .env.example .env
```

### 6. ساخت Application Key

```bash
php artisan key:generate
```

### 7. تنظیم دیتابیس

اطلاعات دیتابیس را داخل فایل `.env` وارد کنید:

```env
DB_DATABASE=your_database
DB_USERNAME=your_username
DB_PASSWORD=your_password
```

### 8. اجرای Migration ها

```bash
php artisan migrate
```

### 9. اجرای پروژه

```bash
php artisan serve
```

---

## 🚀 وضعیت پروژه

پروژه در حال توسعه است و امکانات بیشتری به مرور اضافه خواهد شد.

---

# 🇺🇸 English

## Project Introduction

SitPlaner is a Laravel-based planner and daily management system.
The goal of this project is to build a clean, modular, and scalable planning platform for managing days, schedules, and automated daily cycles.

---

## ✨ Features

* Day management system
* Automatic day synchronization
* Clean and scalable architecture
* Service Layer structure
* Automated scheduling using Laravel Scheduler
* Designed for future SaaS expansion

---

## 🛠️ Tech Stack

* PHP
* Laravel
* MySQL
* Blade
* HTML / CSS / JavaScript
* Git & GitHub

---

## 📦 Requirements

Before running the project, make sure these are installed:

* PHP 8.2+
* Composer
* MySQL
* Node.js
* NPM
* Git

---

## ⚙️ Installation

### 1. Clone the repository

```bash
git clone https://github.com/your-username/sitplaner.git
```

### 2. Navigate to project directory

```bash
cd sitplaner
```

### 3. Install PHP dependencies

```bash
composer install
```

### 4. Install frontend dependencies

```bash
npm install
```

### 5. Create environment file

```bash
cp .env.example .env
```

### 6. Generate application key

```bash
php artisan key:generate
```

### 7. Configure database

Update your `.env` file:

```env
DB_DATABASE=your_database
DB_USERNAME=your_username
DB_PASSWORD=your_password
```

### 8. Run migrations

```bash
php artisan migrate
```

### 9. Start development server

```bash
php artisan serve
```

---

## 🚧 Project Status

This project is currently under active development and more features will be added over time.
