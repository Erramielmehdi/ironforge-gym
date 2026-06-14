# 🏋️ IronForge Gym — Membership Management System

A full-stack gym membership management system built with **Laravel 11**, **MySQL**, and **Bootstrap 5**.
Features a dark, modern gym aesthetic with a black/red color palette.

---

## 🚀 Quick Start

### Prerequisites
- PHP 8.2+
- Composer
- MySQL 8.0+
- Node.js (optional, for asset compilation)

---

## ⚙️ Installation Steps

### 1. Extract & Navigate
```bash
unzip ironforge-gym.zip
cd ironforge-gym
```

### 2. Install PHP Dependencies
```bash
composer install
```

### 3. Environment Setup
```bash
cp .env.example .env
php artisan key:generate
```

### 4. Configure Database
Edit `.env` with your MySQL credentials:
```env
DB_DATABASE=ironforge_gym
DB_USERNAME=your_username
DB_PASSWORD=your_password
```

### 5. Create the Database
```sql
CREATE DATABASE ironforge_gym CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

### 6. Run Migrations & Seed Demo Data
```bash
php artisan migrate --seed
```

### 7. Start the Development Server
```bash
php artisan serve
```

Visit: **http://localhost:8000**

---

## 🔑 Demo Login Credentials

| Role  | Email                   | Password   |
|-------|-------------------------|------------|
| Admin | admin@ironforge.com     | admin123   |

---

## 📁 Project Structure

```
ironforge-gym/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Admin/
│   │   │   │   ├── DashboardController.php   ← Admin dashboard + stats
│   │   │   │   ├── MemberController.php      ← Member CRUD
│   │   │   │   ├── PaymentController.php     ← Payment management
│   │   │   │   ├── PlanController.php        ← Membership plans
│   │   │   │   └── WorkoutController.php     ← Workout programs
│   │   │   ├── AuthController.php            ← Login / Register / Logout
│   │   │   └── HomeController.php            ← Public homepage
│   │   └── Middleware/
│   │       └── AdminMiddleware.php           ← Protects /admin routes
│   ├── Models/
│   │   ├── User.php
│   │   ├── Member.php
│   │   ├── MembershipPlan.php
│   │   ├── Subscription.php
│   │   ├── Payment.php
│   │   ├── WorkoutPlan.php
│   │   └── ContactMessage.php
│   └── Providers/
│       └── AppServiceProvider.php
├── bootstrap/
│   └── app.php                               ← Laravel 11 app bootstrap + middleware
├── config/
│   ├── app.php
│   └── database.php
├── database/
│   ├── migrations/
│   │   └── 2024_01_01_000001_create_all_tables.php
│   └── seeders/
│       └── DatabaseSeeder.php                ← 8 demo members + plans + workouts
├── public/
│   ├── index.php
│   └── .htaccess
├── resources/
│   └── views/
│       ├── layouts/
│       │   ├── app.blade.php                 ← Public layout (navbar + footer)
│       │   └── admin.blade.php               ← Admin layout (sidebar + topbar)
│       ├── home/
│       │   └── index.blade.php               ← Public homepage
│       ├── auth/
│       │   ├── login.blade.php
│       │   └── register.blade.php
│       └── admin/
│           ├── dashboard.blade.php
│           ├── members/ (index, create, edit, show)
│           ├── plans/   (index, create, edit)
│           ├── payments/(index, create)
│           └── workouts/(index, create, edit, show)
├── routes/
│   ├── web.php
│   └── console.php
├── .env.example
├── artisan
└── composer.json
```

---

## 🗄️ Database Schema

| Table                | Description                             |
|----------------------|-----------------------------------------|
| `users`              | Admin + member user accounts            |
| `members`            | Member profiles (name, email, age, etc.)|
| `membership_plans`   | Monthly / 3-Month / Yearly plans        |
| `subscriptions`      | Member-to-plan assignments with dates   |
| `payments`           | Payment records with status tracking    |
| `workout_plans`      | Beginner / Intermediate / Advanced      |
| `member_workout_plans`| Many-to-many: member ↔ workout         |
| `contact_messages`   | Homepage contact form submissions       |

---

## ✨ Features

### 🌐 Public Homepage
- Hero section with animated stats
- Membership plans section (auto-loaded from DB)
- About section with feature highlights
- Contact form with validation
- Sticky navbar, responsive footer with social links

### 🔐 Authentication
- User registration & login
- Admin login (role-based)
- Password hashing with bcrypt
- Remember me functionality
- Logout with session invalidation

### 📊 Admin Dashboard
- Total members count
- Active / expired subscription counts
- Monthly revenue (auto-calculated)
- 6-month revenue bar chart
- Pending payments alert
- Expiring subscriptions this week
- Recent members & payments tables

### 👥 Member Management
- Add / edit / delete members
- Full member profile (name, email, phone, age, gender, weight)
- Membership plan assignment on creation
- Workout plan assignment on creation
- Subscription history
- Payment history per member
- Search by name, email, phone
- Status filter (active / inactive)
- Pagination (10 per page)

### 💳 Membership Plans
- Create / edit / delete plans
- Card-based UI showing price, duration, features
- Active/inactive toggle
- Subscriber count per plan

### 💰 Payment Management
- Record new payments
- Payment status: Paid / Pending / Failed
- Inline status updates (dropdown → auto-submit)
- Filter by status & member search
- Total revenue & pending count summary
- Pagination (15 per page)

### 🏋️ Workout Plans
- Beginner / Intermediate / Advanced levels
- Weekly schedule builder (per day)
- Assign members to workout plans
- View assigned members per plan
- Duration tracking

---

## 🎨 Design

- **Color palette:** Black (`#0a0a0a`) + Red (`#e63946`) + Gold accents
- **Fonts:** Bebas Neue (headings) + Rajdhani + Inter
- **Components:** Bootstrap 5.3 + Bootstrap Icons
- **Admin sidebar:** Fixed, collapsible on mobile
- **Responsive:** Mobile-first, works on all screen sizes
- **Animations:** Fade-up hero, hover transitions, bar chart

---

## 🛡️ Security

- CSRF protection on all forms
- Password hashing (bcrypt)
- Admin middleware protecting all `/admin` routes
- Form validation (server-side) with error display
- Soft deletes on members (data preservation)

---

## 📦 Seeded Demo Data

After running `php artisan migrate --seed`:
- **1 Admin** account
- **3 Membership Plans** (Monthly / 3-Month / Yearly)
- **3 Workout Plans** (Beginner / Intermediate / Advanced)
- **8 Demo Members** with subscriptions and payments

---

## 🔧 Common Commands

```bash
# Fresh install with seed data
php artisan migrate:fresh --seed

# Clear all caches
php artisan optimize:clear

# Run development server
php artisan serve --port=8000

# Access Tinker REPL
php artisan tinker
```

---

## 📝 License

MIT License — free to use and modify.

---

Built with ❤️ using Laravel 11 + Bootstrap 5 + MySQL
