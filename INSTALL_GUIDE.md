# 📘 Panduan Instalasi Web GIS USU

Panduan lengkap instalasi sistem Web GIS USU step-by-step.

## 📋 Requirement

### Software yang Dibutuhkan:

1. **PHP 8.1 atau lebih tinggi**
   - Extension: OpenSSL, PDO, Mbstring, Tokenizer, XML, Ctype, JSON, BCMath, pgsql

2. **PostgreSQL 12 atau lebih tinggi**
   - Dengan extension PostGIS 3.0+

3. **Composer** (PHP Dependency Manager)

4. **Web Server**
   - Apache 2.4+ atau
   - Nginx 1.18+

## 🔧 Instalasi Step-by-Step

### 1. Install PostgreSQL dan PostGIS

#### Ubuntu/Debian:
```bash
# Install PostgreSQL
sudo apt update
sudo apt install postgresql postgresql-contrib

# Install PostGIS
sudo apt install postgis postgresql-14-postgis-3

# Start PostgreSQL service
sudo systemctl start postgresql
sudo systemctl enable postgresql
```

#### Windows:
1. Download PostgreSQL installer dari https://www.postgresql.org/download/windows/
2. Jalankan installer dan ikuti wizard
3. Saat instalasi, pastikan **PostGIS** dipilih di Stack Builder

#### macOS:
```bash
# Install menggunakan Homebrew
brew install postgresql@14
brew install postgis

# Start PostgreSQL
brew services start postgresql@14
```

### 2. Buat Database

```bash
# Login sebagai postgres user
sudo -u postgres psql

# Di dalam psql prompt:
CREATE DATABASE webgis_usu;
\c webgis_usu
CREATE EXTENSION postgis;
\q
```

Atau buat user khusus:
```sql
CREATE USER webgis_user WITH PASSWORD 'password_anda';
CREATE DATABASE webgis_usu OWNER webgis_user;
\c webgis_usu
CREATE EXTENSION postgis;
GRANT ALL PRIVILEGES ON DATABASE webgis_usu TO webgis_user;
```

### 3. Install PHP dan Extension

#### Ubuntu/Debian:
```bash
sudo apt install php8.1 php8.1-cli php8.1-fpm php8.1-pgsql php8.1-mbstring \
php8.1-xml php8.1-curl php8.1-zip php8.1-gd php8.1-bcmath
```

#### Windows:
1. Download PHP dari https://windows.php.net/download/
2. Extract ke folder (misal: C:\php)
3. Copy `php.ini-development` menjadi `php.ini`
4. Edit `php.ini`, uncomment extension yang dibutuhkan:
```ini
extension=pdo_pgsql
extension=pgsql
extension=mbstring
extension=openssl
extension=curl
```

### 4. Install Composer

#### Linux/macOS:
```bash
curl -sS https://getcomposer.org/installer | php
sudo mv composer.phar /usr/local/bin/composer
```

#### Windows:
Download dan install dari https://getcomposer.org/download/

### 5. Setup Project

```bash
# Extract ZIP file
unzip webgis-usu.zip
cd webgis-usu

# Install dependencies
composer install

# Copy environment file
cp .env.example .env

# Generate application key
php artisan key:generate
```

### 6. Konfigurasi Environment

Edit file `.env`:

```env
APP_NAME="Web GIS USU"
APP_ENV=local
APP_DEBUG=true
APP_URL=http://localhost:8000

DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5432
DB_DATABASE=webgis_usu
DB_USERNAME=postgres
DB_PASSWORD=your_password_here
```

### 7. Setup Database

```bash
# Jalankan migrations
php artisan migrate

# Seed data sample
php artisan db:seed
```

### 8. Setup Storage

```bash
# Buat symbolic link untuk storage
php artisan storage:link

# Set permission (Linux/macOS)
chmod -R 775 storage bootstrap/cache
```

### 9. Jalankan Aplikasi

```bash
# Development server
php artisan serve

# Aplikasi akan berjalan di: http://localhost:8000
```

## 🌐 Setup dengan Nginx (Production)

### 1. Install Nginx dan PHP-FPM

```bash
sudo apt install nginx php8.1-fpm
```

### 2. Buat Nginx Configuration

Buat file `/etc/nginx/sites-available/webgis-usu`:

```nginx
server {
    listen 80;
    server_name your-domain.com;
    root /var/www/webgis-usu/public;

    add_header X-Frame-Options "SAMEORIGIN";
    add_header X-Content-Type-Options "nosniff";

    index index.php;

    charset utf-8;

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location = /favicon.ico { access_log off; log_not_found off; }
    location = /robots.txt  { access_log off; log_not_found off; }

    error_page 404 /index.php;

    location ~ \.php$ {
        fastcgi_pass unix:/var/run/php/php8.1-fpm.sock;
        fastcgi_param SCRIPT_FILENAME $realpath_root$fastcgi_script_name;
        include fastcgi_params;
    }

    location ~ /\.(?!well-known).* {
        deny all;
    }
}
```

### 3. Enable Site

```bash
sudo ln -s /etc/nginx/sites-available/webgis-usu /etc/nginx/sites-enabled/
sudo nginx -t
sudo systemctl restart nginx
```

### 4. Set Permission

```bash
sudo chown -R www-data:www-data /var/www/webgis-usu
sudo chmod -R 755 /var/www/webgis-usu
sudo chmod -R 775 /var/www/webgis-usu/storage
sudo chmod -R 775 /var/www/webgis-usu/bootstrap/cache
```

### 5. Optimize untuk Production

```bash
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

## 🔐 Setup SSL dengan Let's Encrypt

```bash
# Install Certbot
sudo apt install certbot python3-certbot-nginx

# Dapatkan SSL certificate
sudo certbot --nginx -d your-domain.com

# Auto-renewal akan diatur otomatis
```

## 📊 Verifikasi PostGIS

Cek apakah PostGIS berfungsi:

```sql
-- Login ke database
psql -U postgres -d webgis_usu

-- Cek versi PostGIS
SELECT PostGIS_Version();

-- Cek extension
SELECT * FROM pg_extension WHERE extname = 'postgis';

-- Test spatial query
SELECT ST_AsText(ST_MakePoint(98.6572, 3.5687));
```

## 🧪 Testing

### Test Database Connection

```bash
php artisan tinker
```

```php
// Di tinker
DB::connection()->getPdo();
// Seharusnya return PDO object

use App\Models\WorshipPlace;
WorshipPlace::count();
// Seharusnya return jumlah data
```

### Test API

```bash
# Test public endpoint
curl http://localhost:8000/api/worship-places

# Test dengan authentication
curl -X POST http://localhost:8000/api/login \
  -H "Content-Type: application/json" \
  -d '{"email":"admin@webgisusu.com","password":"admin123"}'
```

## ❗ Troubleshooting

### Error: "Could not find driver"

**Solusi:**
```bash
# Install PHP PostgreSQL extension
sudo apt install php8.1-pgsql

# Restart PHP-FPM
sudo systemctl restart php8.1-fpm
```

### Error: PostGIS extension tidak ditemukan

**Solusi:**
```bash
# Install PostGIS
sudo apt install postgresql-14-postgis-3

# Enable di database
sudo -u postgres psql -d webgis_usu -c "CREATE EXTENSION postgis;"
```

### Permission Denied pada Storage

**Solusi:**
```bash
# Set permission yang benar
sudo chown -R $USER:www-data storage bootstrap/cache
chmod -R 775 storage bootstrap/cache
```

### Error 500 setelah deploy

**Solusi:**
```bash
# Clear cache
php artisan cache:clear
php artisan config:clear
php artisan route:clear
php artisan view:clear

# Regenerate cache
php artisan config:cache
php artisan route:cache
```

### Database Connection Refused

**Solusi:**
1. Pastikan PostgreSQL berjalan:
```bash
sudo systemctl status postgresql
```

2. Cek konfigurasi di `postgresql.conf`:
```bash
sudo nano /etc/postgresql/14/main/postgresql.conf
# Pastikan: listen_addresses = 'localhost'
```

3. Cek `pg_hba.conf`:
```bash
sudo nano /etc/postgresql/14/main/pg_hba.conf
# Tambahkan jika belum ada:
# local   all             all                                     md5
```

4. Restart PostgreSQL:
```bash
sudo systemctl restart postgresql
```

## 📝 Checklist Instalasi

- [ ] PostgreSQL terinstall dan berjalan
- [ ] PostGIS extension aktif
- [ ] Database `webgis_usu` dibuat
- [ ] PHP 8.1+ terinstall dengan extension lengkap
- [ ] Composer terinstall
- [ ] Dependencies terinstall (`composer install`)
- [ ] File `.env` dikonfigurasi dengan benar
- [ ] Application key di-generate
- [ ] Migration berhasil (`php artisan migrate`)
- [ ] Seeder berhasil (`php artisan db:seed`)
- [ ] Storage link dibuat
- [ ] Permission storage sudah benar
- [ ] Aplikasi berjalan tanpa error
- [ ] Login admin berhasil
- [ ] Peta dapat ditampilkan
- [ ] CRUD data berfungsi
- [ ] API endpoint response dengan benar

## 🎉 Selesai!

Jika semua langkah diikuti dengan benar, aplikasi Web GIS USU sekarang sudah berjalan!

**Login Admin:**
- URL: http://localhost:8000/login
- Email: admin@webgisusu.com
- Password: admin123

## 📞 Bantuan Lebih Lanjut

Jika masih ada masalah:
1. Cek log Laravel di `storage/logs/laravel.log`
2. Cek log PostgreSQL di `/var/log/postgresql/`
3. Cek error log Nginx/Apache
4. Pastikan semua service berjalan dengan benar
