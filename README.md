# Complaint Management System

A full-featured web-based CRM/ERP complaint management system built with Laravel, MySQL (dual database), Bootstrap, HTML, and CSS.

---

## Tech Stack
- **Frontend:** HTML, CSS, Bootstrap 5
- **Backend:** Laravel 10+
- **Database:** MySQL (Two separate databases)

---

## Database Architecture

| Database | Purpose |
|---|---|
| `cms_auth` | Stores users, managers, co-managers (login credentials) |
| `cms_complaints` | Stores all complaint records, updates, statuses, categories |

---

## Roles

| Role | Access |
|---|---|
| **User** | Register, login, submit complaints, track own complaints |
| **Manager** | Login, view all complaints, assign/resolve, view reports & analytics |
| **Co-Manager** | Login, view complaints assigned to them, update resolution status |

---

## Setup Instructions

### 1. Clone / Place the project
```bash
# Place all files into your Laravel project root
```

### 2. Install Laravel (if fresh project)
```bash
composer create-project laravel/laravel complaint-management
cd complaint-management
```

### 3. Copy all provided files into appropriate directories

### 4. Configure Environment

Edit your `.env` file:

```env
APP_NAME="Complaint Management System"
APP_ENV=local
APP_KEY=base64:YOUR_KEY_HERE
APP_DEBUG=true
APP_URL=http://localhost

# --- Primary DB (Auth) ---
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=cms_auth
DB_USERNAME=root
DB_PASSWORD=your_password

# --- Secondary DB (Complaints) ---
DB_HOST_COMPLAINTS=127.0.0.1
DB_PORT_COMPLAINTS=3306
DB_DATABASE_COMPLAINTS=cms_complaints
DB_USERNAME_COMPLAINTS=root
DB_PASSWORD_COMPLAINTS=your_password
```

### 5. Create Both Databases in MySQL
```sql
CREATE DATABASE cms_auth;
CREATE DATABASE cms_complaints;
```

### 6. Run Migrations
```bash
# Run auth migrations (default connection)
php artisan migrate --path=database/migrations/auth

# Run complaint migrations (complaints connection)
php artisan migrate --path=database/migrations/complaints --database=complaints
```

### 7. Seed default manager account
```bash
php artisan db:seed --class=ManagerSeeder
```

### 8. Serve the application
```bash
php artisan serve
```

Visit: `http://localhost:8000`

---

## Default Manager Credentials (after seeding)
- **Email:** manager@cms.com  
- **Password:** Manager@123

---

## File Structure Overview

```
app/
  Http/
    Controllers/
      Auth/
        UserAuthController.php       ← User login/register
        ManagerAuthController.php    ← Manager/Co-Manager login
      User/
        ComplaintController.php      ← Submit & track complaints
        DashboardController.php      ← User dashboard
      Manager/
        DashboardController.php      ← Manager dashboard
        ComplaintController.php      ← View, assign, resolve
        ReportController.php         ← Analytics & reports
  Models/
    User.php                         ← Auth DB model
    Manager.php                      ← Auth DB model  
    Complaint.php                    ← Complaints DB model
    ComplaintUpdate.php              ← Complaints DB model

database/
  migrations/
    auth/                            ← Migrations for cms_auth DB
    complaints/                      ← Migrations for cms_complaints DB

resources/views/
  layouts/
    app.blade.php                    ← Main layout
  auth/
    user-login.blade.php
    user-register.blade.php
    manager-login.blade.php
  user/
    dashboard.blade.php
    complaints/
      index.blade.php
      create.blade.php
      show.blade.php
  manager/
    dashboard.blade.php
    complaints/
      index.blade.php
      show.blade.php
    reports/
      index.blade.php

routes/
  web.php
```
