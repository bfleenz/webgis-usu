# Web GIS USU - Sistem Informasi Geografis Tempat Ibadah

Sistem Web GIS untuk pemetaan tempat ibadah di sekitar Universitas Sumatera Utara (USU) dengan REST API yang siap diintegrasikan dengan aplikasi mobile Flutter.

## 🚀 Fitur Utama

### Web Application
- ✅ Dashboard dengan statistik dan visualisasi data
- ✅ Peta interaktif dengan Leaflet.js
- ✅ Filter dan pencarian lokasi
- ✅ CRUD data tempat ibadah
- ✅ Upload foto lokasi
- ✅ Klik peta untuk ambil koordinat otomatis
- ✅ Detail informasi lengkap setiap lokasi
- ✅ Sistem login admin
- ✅ Activity logs
- ✅ Responsive design

### REST API
- ✅ Authentication dengan Laravel Sanctum
- ✅ Get semua lokasi (dengan filter & search)
- ✅ Get detail lokasi
- ✅ Pencarian lokasi terdekat (nearby)
- ✅ CRUD operations
- ✅ Statistik data
- ✅ GeoJSON output

### Database & GIS
- ✅ PostgreSQL dengan PostGIS extension
- ✅ Spatial data storage
- ✅ Geometry columns dan spatial index
- ✅ Auto-update geometry dari lat/lng
- ✅ Spatial queries (distance, nearby)

## 📋 Teknologi Stack

- **Backend**: Laravel 10
- **Database**: PostgreSQL + PostGIS
- **Frontend**: Blade Template + TailwindCSS
- **Maps**: Leaflet.js
- **API**: Laravel Sanctum
- **Icons**: Font Awesome

## 📦 Instalasi

### Prerequisites

1. PHP >= 8.1
2. Composer
3. PostgreSQL >= 12
4. PostGIS extension
5. Node.js & NPM (optional untuk asset compilation)

### Langkah Instalasi

1. **Extract file ZIP**
```bash
unzip webgis-usu.zip
cd webgis-usu
```

2. **Install dependencies**
```bash
composer install
```

3. **Setup environment**
```bash
cp .env.example .env
php artisan key:generate
```

4. **Konfigurasi Database**

Edit file `.env`:
```env
DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5432
DB_DATABASE=webgis_usu
DB_USERNAME=postgres
DB_PASSWORD=your_password
```

5. **Buat database PostgreSQL**
```sql
CREATE DATABASE webgis_usu;
```

6. **Enable PostGIS Extension**

Koneksi ke database dan jalankan:
```sql
CREATE EXTENSION IF NOT EXISTS postgis;
```

7. **Jalankan Migration & Seeder**
```bash
php artisan migrate --seed
```

8. **Create storage link**
```bash
php artisan storage:link
```

9. **Jalankan aplikasi**
```bash
php artisan serve
```

Aplikasi akan berjalan di: `http://localhost:8000`

## 👤 Akun Demo

**Admin Login:**
- Email: `admin@webgisusu.com`
- Password: `admin123`

## 📡 API Documentation

Base URL: `http://localhost:8000/api`

### Authentication

**Login**
```http
POST /api/login
Content-Type: application/json

{
  "email": "admin@webgisusu.com",
  "password": "admin123"
}

Response:
{
  "success": true,
  "message": "Login successful",
  "data": {
    "user": {...},
    "token": "your-access-token"
  }
}
```

**Logout** (Protected)
```http
POST /api/logout
Authorization: Bearer {token}

Response:
{
  "success": true,
  "message": "Logout successful"
}
```

### Worship Places (Public)

**Get All Places**
```http
GET /api/worship-places
Query Parameters:
- category: string (optional) - Filter by category
- search: string (optional) - Search by name/address
- latitude: float (optional) - For nearby search
- longitude: float (optional) - For nearby search
- radius: float (optional) - Radius in km (default: 5)

Response:
{
  "success": true,
  "data": [...],
  "geojson": {...}
}
```

**Get Place Detail**
```http
GET /api/worship-places/{id}

Response:
{
  "success": true,
  "data": {...},
  "geojson": {...}
}
```

**Get Nearby Places**
```http
GET /api/worship-places/nearby?latitude=3.5687&longitude=98.6572&radius=5&limit=10

Response:
{
  "success": true,
  "data": [...]
}
```

**Get Statistics**
```http
GET /api/worship-places/statistics

Response:
{
  "success": true,
  "data": {
    "total": 8,
    "by_category": {
      "Masjid": 3,
      "Gereja": 2,
      ...
    }
  }
}
```

### Worship Places (Protected - Require Authentication)

**Create Place**
```http
POST /api/worship-places
Authorization: Bearer {token}
Content-Type: multipart/form-data

Form Data:
- name: string (required)
- category: string (required)
- address: string (required)
- latitude: float (required)
- longitude: float (required)
- description: string (optional)
- contact: string (optional)
- operational_hours: string (optional)
- photo: file (optional)

Response:
{
  "success": true,
  "message": "Tempat ibadah berhasil ditambahkan",
  "data": {...}
}
```

**Update Place**
```http
PUT /api/worship-places/{id}
Authorization: Bearer {token}
Content-Type: multipart/form-data

Response:
{
  "success": true,
  "message": "Tempat ibadah berhasil diupdate",
  "data": {...}
}
```

**Delete Place**
```http
DELETE /api/worship-places/{id}
Authorization: Bearer {token}

Response:
{
  "success": true,
  "message": "Tempat ibadah berhasil dihapus"
}
```

## 🗺️ Integrasi dengan QGIS

### Export dari QGIS ke Database

1. **Buka layer di QGIS**
2. **Export ke PostgreSQL**:
   - Klik kanan layer → Export → Save Features As
   - Format: PostgreSQL
   - Connection: pilih koneksi ke database webgis_usu
   - Table name: worship_places
   - Geometry column: geom
   - SRID: 4326

3. **Import GeoJSON**:
```bash
# Jika punya file GeoJSON dari QGIS
# Gunakan script PHP atau command line untuk import
```

### Sync Data

Data yang ada di database dapat dibaca ulang di QGIS dengan:
1. Add Layer → Add PostGIS Layer
2. Pilih koneksi database
3. Pilih tabel worship_places
4. Add

## 📱 Integrasi dengan Flutter

### Setup di Flutter

1. **Install dependencies**
```yaml
dependencies:
  http: ^1.1.0
  flutter_map: ^6.0.0
  latlong2: ^0.9.0
```

2. **API Service Example**
```dart
class ApiService {
  static const String baseUrl = 'http://your-server.com/api';
  
  static Future<List<WorshipPlace>> getPlaces({
    String? category,
    String? search,
  }) async {
    final queryParams = {
      if (category != null) 'category': category,
      if (search != null) 'search': search,
    };
    
    final uri = Uri.parse('$baseUrl/worship-places')
        .replace(queryParameters: queryParams);
    
    final response = await http.get(uri);
    
    if (response.statusCode == 200) {
      final json = jsonDecode(response.body);
      return (json['data'] as List)
          .map((e) => WorshipPlace.fromJson(e))
          .toList();
    }
    throw Exception('Failed to load places');
  }
}
```

## 🔧 Konfigurasi Production

### Persiapan Hosting

1. **Update .env untuk production**
```env
APP_ENV=production
APP_DEBUG=false
APP_URL=https://your-domain.com
```

2. **Optimize Laravel**
```bash
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

3. **Setup HTTPS**
- Gunakan Let's Encrypt untuk SSL certificate
- Configure Nginx/Apache untuk HTTPS

4. **Database Optimization**
```sql
-- Create indexes for better performance
CREATE INDEX idx_worship_places_category ON worship_places(category);
CREATE INDEX idx_worship_places_active ON worship_places(is_active);
```

### Recommended VPS Setup

**Minimum Requirements:**
- 2 CPU Cores
- 2GB RAM
- 20GB Storage
- Ubuntu 22.04 LTS

**Stack:**
- Nginx
- PHP 8.1 FPM
- PostgreSQL 14+ with PostGIS
- Redis (for caching)

## 📊 Database Schema

### Table: users
- id: bigint (PK)
- name: varchar
- email: varchar (unique)
- password: varchar
- role: varchar
- timestamps

### Table: worship_places
- id: bigint (PK)
- name: varchar
- category: varchar (Masjid, Gereja, Vihara, Pura, Klenteng)
- address: text
- latitude: decimal(10,8)
- longitude: decimal(11,8)
- geom: geometry(Point, 4326) - Auto-generated dari lat/lng
- description: text (nullable)
- contact: varchar (nullable)
- operational_hours: varchar (nullable)
- photo: varchar (nullable)
- is_active: boolean
- created_by: bigint (FK users.id)
- timestamps

**Spatial Index:** GIST index on geom column

### Table: activity_logs
- id: bigint (PK)
- user_id: bigint (FK users.id)
- action: varchar
- model: varchar
- model_id: bigint
- description: text
- old_values: json
- new_values: json
- ip_address: varchar
- user_agent: text
- timestamps

## 🎨 Customization

### Mengubah Warna Tema

Edit `resources/views/layouts/app.blade.php`:
```html
<!-- Ubah gradient navbar -->
<nav class="bg-gradient-to-r from-emerald-800 to-teal-700">
```

### Menambah Kategori Baru

Edit array categories di:
- `app/Http/Controllers/WorshipPlaceController.php`
- `resources/views/worship_places/create.blade.php`
- `resources/views/worship_places/edit.blade.php`

### Custom Marker Icon

Edit fungsi `createCustomMarker()` di:
- `resources/views/map/index.blade.php`

## 🔐 Security

- ✅ CSRF Protection
- ✅ SQL Injection Prevention (Eloquent ORM)
- ✅ XSS Protection
- ✅ Authentication & Authorization
- ✅ API Token Authentication
- ✅ File Upload Validation
- ✅ Activity Logging

## 🐛 Troubleshooting

### PostGIS Extension Error
```bash
# Install PostGIS jika belum
sudo apt-get install postgresql-14-postgis-3

# Enable di database
psql -U postgres -d webgis_usu -c "CREATE EXTENSION postgis;"
```

### Storage Permission Error
```bash
chmod -R 775 storage bootstrap/cache
chown -R www-data:www-data storage bootstrap/cache
```

### Migration Error
```bash
# Drop dan recreate database jika perlu
php artisan migrate:fresh --seed
```

## 📝 To-Do / Future Development

- [ ] Export data ke Excel
- [ ] Export data ke PDF
- [ ] Generate QR Code untuk setiap lokasi
- [ ] Routing / Direction antara lokasi
- [ ] Multi-language support
- [ ] User roles & permissions
- [ ] Data import dari CSV/Excel
- [ ] Batch operations
- [ ] Advanced statistics & analytics
- [ ] Email notifications
- [ ] PWA support

## 📄 License

MIT License

## 👨‍💻 Developer

Developed for Universitas Sumatera Utara (USU)

## 📞 Support

Untuk pertanyaan atau bantuan, silakan hubungi administrator sistem.

---

**Catatan**: Pastikan PostgreSQL dan PostGIS sudah terinstall dengan benar sebelum menjalankan aplikasi. Sistem ini dirancang untuk production-ready dan siap diintegrasikan dengan aplikasi mobile Flutter.
