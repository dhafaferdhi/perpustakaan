# ITENAS Admin Setup Guide

## Cara Membuat Admin User

### Method 1: Menggunakan Token (Recommended)
```bash
# Menggunakan token dengan parameter lengkap
php artisan admin:create --token=ITENAS_ADMIN_2024 --email=admin@itenas.ac.id --name="Admin Name" --password=password123

# Atau interaktif dengan token
php artisan admin:create --token=ITENAS_ADMIN_2024
```

### Method 2: Mode Interaktif
```bash
php artisan admin:create
```

## Token yang Valid
- `ITENAS_ADMIN_2024`
- `SUPER_ADMIN_2024`

## Fitur Keamanan
- Admin emails otomatis terverifikasi
- Password minimal 8 karakter
- Email harus unik
- Token one-time untuk keamanan

## Login Admin
Setelah admin dibuat, login di: `http://127.0.0.1:8000/login`

## Catatan
- Admin registration tidak tersedia di web interface
- Hanya bisa dibuat melalui command line
- Token dapat diubah di file `app/Console/Commands/CreateAdminUser.php`
