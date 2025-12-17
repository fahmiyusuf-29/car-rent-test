# Rent Car - Car Rental Management System

A complete car rental management system built with Laravel 11, Livewire 3.5, and Bootstrap 5.

---

## Project Overview

This application provides a comprehensive solution for managing car rentals with features including:
- Car inventory management with CarAPI integration
- Transaction & booking management
- Invoice generation (PDF)
- User management (Admin & Customer roles)
- Revenue tracking & analytics
- Profile & settings management

---

## Tech Stack

- **Backend:** Laravel 11
- **Frontend:** Livewire 3.5, Bootstrap 5, Chart.js
- **Database:** MySQL
- **PDF:** DomPDF
- **External API:** CarAPI.app (car specifications)

---

## Prerequisites

Before running this project, ensure you have:

1. **PHP >= 8.2**
2. **Composer** (latest version)
3. **Node.js & NPM** (v18 or higher)
4. **MySQL/MariaDB**
5. **Git**

### Recommended Development Environments:
- **Laragon** (Windows) - https://laragon.org
- **XAMPP/WAMP** (Windows)
- **Laravel Valet/Herd** (macOS)
- **Docker** (All platforms)

---

## Installation Steps

### 1. Clone the Repository
```bash
git clone <repository-url>
cd "Jaki - Coding"
```

### 2. Install Dependencies
```bash
# Install PHP dependencies
composer install

# Install Node dependencies  
npm install
```

### 3. Environment Setup
```bash
# Copy environment file
cp .env.example .env

# Windows Command Prompt
copy .env.example .env
```

### 4. Configure Database
Edit `.env` file with your database credentials:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=rent_car
DB_USERNAME=root
DB_PASSWORD=
```

### 5. Generate Application Key
```bash
php artisan key:generate
```

### 6. Create Database
Create a MySQL database named `rent_car`:
```sql
CREATE DATABASE rent_car CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

### 7. Run Migrations
```bash
php artisan migrate
```

This will create all necessary tables:
- users
- mobils
- transaksis
- password_reset_tokens
- sessions

### 8. Seed Database (Create Default Users)
```bash
php artisan db:seed
```

This will create:
- **Admin Account:** admin@admin.com / admin123
- **Test Customer:** customer@test.com / customer123

### 9. Create Storage Link
```bash
php artisan storage:link
```

### 10. Build Frontend Assets
```bash
# For production
npm run build

# For development (with hot reload)
npm run dev
```

### 11. Start Development Server
```bash
php artisan serve
```

Access the application at: **http://127.0.0.1:8000**

---

## Default Login Credentials

After running `php artisan db:seed`, you can login with:

### Admin Account
- **Email:** admin@admin.com
- **Password:** admin123

### Customer Account
- **Email:** customer@test.com
- **Password:** customer123

### Register New Customer
Navigate to: `http://127.0.0.1:8000/register`

All new registrations automatically receive **"pelanggan"** (customer) role.

---

## Key Features

### For Admin:
- Dashboard with revenue charts & statistics  
- Car management with CarAPI integration (Year → Make → Model → Trim)  
- Auto-fill car details from API  
- Transaction management (approve/complete/view)  
- Invoice generation (PDF download)  
- User management  
- Reports & exports  
- Profile & password management  
- Search functionality  

### For Customers:
- Browse available cars with search  
- Book cars with detailed form  
- View transaction history  
- Cancel pending orders (WAIT status only)  
- Download invoices for approved bookings  
- Profile management with avatar upload  
- Password change  
- Forgot password feature  

---

## Project Structure

```
├── app/
│   ├── Http/Controllers/      # Request handlers
│   ├── Livewire/             # Livewire components
│   ├── Models/               # Eloquent models
│   └── Services/             # CarAPI service
├── database/
│   ├── migrations/           # Database schema
│   └── seeders/              # Test data
├── public/
│   ├── assets/               # CSS, JS, images
│   └── storage/              # Symlink to storage
├── resources/
│   ├── views/                # Blade templates
│   └── css/js/               # Source assets
├── routes/
│   └── web.php               # Application routes
└── storage/
    └── app/public/           # File uploads
```

---

## Configuration

### CarAPI Integration
- API: https://carapi.app/api
- Caching: 24 hours
- Location: `app/Services/CarApiService.php`

### File Upload Settings
Maximum file size: **2MB**  
Allowed types: Images only  
Location: `config/livewire.php`

### Storage Paths
- Car photos: `public/storage/mobil/`
- User avatars: `public/assets/img/`

---

## Database Schema

### Main Tables:

**users**
- Stores admin and customer accounts
- Fields: id, name, email, password, role, ponsel, alamat, avatar

**mobils**
- Car inventory with detailed specifications
- Fields: id, nopolisi, merk, model, year, trim, jenis, kapasitas, harga, foto, engine, transmission, fuel_type

**transaksis**
- Rental transactions and bookings
- Fields: id, user_id, mobil_id, nama, ponsel, alamat, tgl_pesan, lama, total, status
- Status values: **WAIT**, **PROSES**, **SELESAI**, **BATAL**

---

## Production Deployment

### 1. Update Environment
```env
APP_ENV=production
APP_DEBUG=false
APP_URL=https://yourdomain.com
```

### 2. Optimize Application
```bash
php artisan config:cache
php artisan route:cache
php artisan view:cache
php artisan optimize
```

### 3. Build Assets
```bash
npm run build
```

### 4. Set Permissions (Linux/Mac)
```bash
chmod -R 755 storage bootstrap/cache
chown -R www-data:www-data storage bootstrap/cache
```

### 5. Web Server Configuration
Point document root to `/public` directory

**Nginx example:**
```nginx
location / {
    try_files $uri $uri/ /index.php?$query_string;
}
```

---

## Troubleshooting

### Permission Errors
```bash
chmod -R 775 storage bootstrap/cache
```

### Class Not Found
```bash
composer dump-autoload
php artisan optimize:clear
```

### Images Not Showing
```bash
php artisan storage:link
```

### Livewire Not Working
- Clear browser cache
- Check @livewireStyles and @livewireScripts in layouts
- Run: `php artisan livewire:publish --config`

### CarAPI Requests Failing
- Check internet connection
- Verify SSL settings in `CarApiService.php`
- Clear cache: `php artisan cache:clear`

---

## Main Dependencies

**PHP:**
- laravel/framework: ^11.0
- livewire/livewire: ^3.5
- barryvdh/laravel-dompdf: PDF generation
- guzzlehttp/guzzle: HTTP client

**JavaScript:**
- bootstrap: ^5.0
- chart.js: Charts
- font-awesome: Icons

---

## Security Checklist

- [ ] Change default passwords in production
- [ ] Never commit `.env` to version control
- [ ] Use HTTPS in production
- [ ] Keep dependencies updated
- [ ] Set proper file permissions
- [ ] Enable CSRF protection (enabled by default)
- [ ] Validate all user inputs

---

## Quick Start Checklist

- [ ] PHP 8.2+ installed
- [ ] Composer installed
- [ ] Node.js & NPM installed
- [ ] MySQL running
- [ ] Repository cloned
- [ ] `composer install` completed
- [ ] `npm install` completed
- [ ] `.env` configured
- [ ] Database created
- [ ] `php artisan migrate` completed
- [ ] `php artisan storage:link` completed
- [ ] `npm run build` completed
- [ ] Server started with `php artisan serve`
- [ ] Can access http://127.0.0.1:8000
- [ ] Can register new account
- [ ] Can login successfully

---

## Support & Documentation

- Laravel Docs: https://laravel.com/docs
- Livewire Docs: https://livewire.laravel.com
- Error Logs: `storage/logs/laravel.log`

---

## License

This project is proprietary. All rights reserved.

---

Built with Laravel 11 & Livewire 3
