# Tugas Instalasi Auth Breeze Laravel

## Cara Menjalankan Project

### 1. Clone Repository

Buka terminal (cmd/PowerShell/Git Bash), lalu jalankan:

```bash
git clone https://github.com/amelianiisrina/Tugas_Auth_Breeze
cd auth-breeze
```

### 2. Install Dependency

```bash
composer install
npm install
```

### 3. Buat File Environment

`copy .env.example .env`
   
### 4. Generate Application Key

`php artisan key:generate`

### 5. Konfigurasi Database

Buat database MySQL baru, kemudian sesuaikan konfigurasi database file .env.

```env
DB_DATABASE=auth_db
DB_USERNAME=root
DB_PASSWORD=
```

### 6. Jalankan Migrate dan Seeder

`php artisan migrate:fresh --seed`

### 7. Jalankan Aplikasi

*Terminal 1:*

`php artisan serve`

*Terminal 2:*

`npm run dev`

Aplikasi dapat diakses melalui 

```text
http://127.0.0.1:8000
```

## Akun Pengujian

### Admin

Email: admin@gmail.com

Password: admin123

### User

Email: user@gmail.com

Password: user1234