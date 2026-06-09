# 📡 API Documentation - Web GIS USU

Complete REST API documentation for mobile app integration.

## Base URL

```
Development: http://localhost:8000/api
Production: https://your-domain.com/api
```

## Response Format

All API responses follow this format:

### Success Response
```json
{
  "success": true,
  "message": "Operation successful",
  "data": {...}
}
```

### Error Response
```json
{
  "success": false,
  "message": "Error message",
  "errors": {...}
}
```

## Authentication

The API uses Laravel Sanctum for token-based authentication.

### Login

**Endpoint:** `POST /login`

**Request Body:**
```json
{
  "email": "admin@webgisusu.com",
  "password": "admin123"
}
```

**Success Response (200):**
```json
{
  "success": true,
  "message": "Login successful",
  "data": {
    "user": {
      "id": 1,
      "name": "Administrator",
      "email": "admin@webgisusu.com",
      "role": "admin"
    },
    "token": "1|randomTokenString..."
  }
}
```

**Error Response (422):**
```json
{
  "message": "The provided credentials are incorrect.",
  "errors": {
    "email": ["The provided credentials are incorrect."]
  }
}
```

### Logout

**Endpoint:** `POST /logout`

**Headers:**
```
Authorization: Bearer {token}
```

**Success Response (200):**
```json
{
  "success": true,
  "message": "Logout successful"
}
```

### Get Current User

**Endpoint:** `GET /me`

**Headers:**
```
Authorization: Bearer {token}
```

**Success Response (200):**
```json
{
  "success": true,
  "data": {
    "id": 1,
    "name": "Administrator",
    "email": "admin@webgisusu.com",
    "role": "admin"
  }
}
```

## Worship Places (Public Endpoints)

### Get All Worship Places

**Endpoint:** `GET /worship-places`

**Query Parameters:**
- `category` (optional): Filter by category (Masjid, Gereja, Vihara, Pura, Klenteng)
- `search` (optional): Search by name or address
- `latitude` (optional): User's current latitude for nearby search
- `longitude` (optional): User's current longitude for nearby search
- `radius` (optional): Search radius in kilometers (default: 5)

**Example Request:**
```
GET /worship-places?category=Masjid&search=Al-Ikhlas
```

**Success Response (200):**
```json
{
  "success": true,
  "data": [
    {
      "id": 1,
      "name": "Masjid Al-Ikhlas USU",
      "category": "Masjid",
      "address": "Jl. Universitas No.9, Padang Bulan...",
      "latitude": "3.56870000",
      "longitude": "98.65720000",
      "description": "Masjid kampus di USU",
      "contact": "061-8213737",
      "operational_hours": "Setiap hari, 24 jam",
      "photo": "http://localhost:8000/storage/worship_places/photo.jpg",
      "is_active": true,
      "created_at": "2024-01-01T00:00:00.000000Z",
      "updated_at": "2024-01-01T00:00:00.000000Z"
    }
  ],
  "geojson": {
    "type": "FeatureCollection",
    "features": [...]
  }
}
```

### Get Worship Place Detail

**Endpoint:** `GET /worship-places/{id}`

**Example Request:**
```
GET /worship-places/1
```

**Success Response (200):**
```json
{
  "success": true,
  "data": {
    "id": 1,
    "name": "Masjid Al-Ikhlas USU",
    "category": "Masjid",
    "address": "Jl. Universitas No.9, Padang Bulan...",
    "latitude": "3.56870000",
    "longitude": "98.65720000",
    "description": "Masjid kampus di USU",
    "contact": "061-8213737",
    "operational_hours": "Setiap hari, 24 jam",
    "photo": "http://localhost:8000/storage/worship_places/photo.jpg",
    "is_active": true,
    "created_by": 1,
    "created_at": "2024-01-01T00:00:00.000000Z",
    "updated_at": "2024-01-01T00:00:00.000000Z",
    "creator": {
      "id": 1,
      "name": "Administrator"
    }
  },
  "geojson": {
    "type": "Feature",
    "geometry": {
      "type": "Point",
      "coordinates": [98.6572, 3.5687]
    },
    "properties": {...}
  }
}
```

**Error Response (404):**
```json
{
  "success": false,
  "message": "Tempat ibadah tidak ditemukan"
}
```

### Get Nearby Places

**Endpoint:** `GET /worship-places/nearby`

**Query Parameters:**
- `latitude` (required): User's latitude
- `longitude` (required): User's longitude
- `radius` (optional): Search radius in km (default: 5, max: 50)
- `limit` (optional): Maximum results (default: 10, max: 100)

**Example Request:**
```
GET /worship-places/nearby?latitude=3.5687&longitude=98.6572&radius=2&limit=5
```

**Success Response (200):**
```json
{
  "success": true,
  "data": [
    {
      "id": 1,
      "name": "Masjid Al-Ikhlas USU",
      "category": "Masjid",
      "address": "Jl. Universitas No.9, Padang Bulan...",
      "latitude": "3.56870000",
      "longitude": "98.65720000",
      "photo": "http://localhost:8000/storage/worship_places/photo.jpg",
      "distance": 0.15
    },
    {
      "id": 2,
      "name": "Gereja HKBP",
      "distance": 1.23
    }
  ]
}
```

**Error Response (422):**
```json
{
  "success": false,
  "message": "Validation error",
  "errors": {
    "latitude": ["The latitude field is required."],
    "longitude": ["The longitude field is required."]
  }
}
```

### Get Statistics

**Endpoint:** `GET /worship-places/statistics`

**Success Response (200):**
```json
{
  "success": true,
  "data": {
    "total": 8,
    "by_category": {
      "Masjid": 3,
      "Gereja": 2,
      "Vihara": 1,
      "Pura": 1,
      "Klenteng": 1
    }
  }
}
```

## Worship Places (Protected Endpoints)

All protected endpoints require authentication token in header:
```
Authorization: Bearer {token}
```

### Create Worship Place

**Endpoint:** `POST /worship-places`

**Headers:**
```
Authorization: Bearer {token}
Content-Type: multipart/form-data
```

**Form Data:**
```
name: Masjid Baru
category: Masjid
address: Jl. Contoh No.123
latitude: 3.5687
longitude: 98.6572
description: Deskripsi tempat ibadah (optional)
contact: 061-1234567 (optional)
operational_hours: Setiap hari, 05.00-22.00 WIB (optional)
photo: [image file] (optional, max 2MB, jpg/png)
```

**Success Response (201):**
```json
{
  "success": true,
  "message": "Tempat ibadah berhasil ditambahkan",
  "data": {
    "id": 9,
    "name": "Masjid Baru",
    "category": "Masjid",
    ...
  }
}
```

**Error Response (422):**
```json
{
  "success": false,
  "message": "Validation error",
  "errors": {
    "name": ["The name field is required."],
    "latitude": ["The latitude must be between -90 and 90."]
  }
}
```

### Update Worship Place

> [!NOTE]
> **Penting untuk Mobile (Flutter):**
> PHP/Laravel memiliki batasan bawaan di mana request `PUT` tidak dapat memproses data `multipart/form-data` (upload file/foto) secara langsung. Oleh karena itu, untuk kebutuhan integrasi Flutter (yang menyertakan upload file/foto), **sangat disarankan** menggunakan endpoint `POST` sebagai berikut:
>
> 1. **Metode Utama (Direct POST):** `POST /worship-places/{id}`
> 2. **Metode Spoofing:** `POST /worship-places/{id}` dengan menambahkan parameter body `_method` bernilai `"PUT"`.
> 
> Endpoint `PUT /worship-places/{id}` tetap dapat digunakan untuk request dengan format `application/json` atau `application/x-www-form-urlencoded` tanpa upload file baru.

**Endpoint:** `POST /worship-places/{id}` atau `PUT /worship-places/{id}`

**Headers:**
```
Authorization: Bearer {token}
Content-Type: multipart/form-data
```

**Form Data:** (Semua field bersifat opsional, hanya kirim yang ingin diubah)
- `_method`: `"PUT"` (Opsional, jika ingin menggunakan method spoofing pada request POST)
- `name`: Nama tempat ibadah (string)
- `category`: Kategori (Masjid, Gereja, Vihara, Pura, Klenteng)
- `address`: Alamat lengkap (string)
- `latitude`: Koordinat lintang (numeric, e.g. `3.5687`)
- `longitude`: Koordinat bujur (numeric, e.g. `98.6572`)
- `description`: Deskripsi tempat ibadah (string, opsional)
- `contact`: Kontak pengurus (string, opsional)
- `operational_hours`: Jam operasional (string, opsional)
- `photo`: File foto baru (image file, max 2MB, jpg/png, opsional)
- `is_active`: Status aktif (boolean/string `"true"` atau `"false"`, opsional)

**Success Response (200):**
```json
{
  "success": true,
  "message": "Tempat ibadah berhasil diupdate",
  "data": {
    "id": 1,
    "name": "Masjid Al-Ikhlas USU",
    "category": "Masjid",
    "address": "Jl. Universitas No.9, Padang Bulan",
    "latitude": "3.56870000",
    "longitude": "98.65720000",
    "description": "Masjid kampus di USU",
    "contact": "061-8213737",
    "operational_hours": "Setiap hari, 24 jam",
    "photo": "worship_places/updated_photo.jpg",
    "photo_url": "http://localhost:8000/storage/worship_places/updated_photo.jpg",
    "is_active": true,
    "created_at": "2024-01-01T00:00:00.000000Z",
    "updated_at": "2026-05-20T13:25:00.000000Z"
  }
}
```

**Error Response (404):**
```json
{
  "success": false,
  "message": "Tempat ibadah tidak ditemukan"
}
```

### Delete Worship Place

**Endpoint:** `DELETE /worship-places/{id}`

**Headers:**
```
Authorization: Bearer {token}
```

**Success Response (200):**
```json
{
  "success": true,
  "message": "Tempat ibadah berhasil dihapus"
}
```

**Error Response (404):**
```json
{
  "success": false,
  "message": "Tempat ibadah tidak ditemukan"
}
```

## Error Codes

| Code | Description |
|------|-------------|
| 200 | Success |
| 201 | Created |
| 400 | Bad Request |
| 401 | Unauthorized |
| 403 | Forbidden |
| 404 | Not Found |
| 422 | Validation Error |
| 500 | Internal Server Error |

## Rate Limiting

- Public endpoints: 60 requests per minute
- Authenticated endpoints: 120 requests per minute

## Flutter Integration Example

### Setup HTTP Client

```dart
import 'package:http/http.dart' as http;
import 'dart:convert';

class ApiService {
  static const String baseUrl = 'http://your-domain.com/api';
  static String? _token;

  // Login
  static Future<Map<String, dynamic>> login(String email, String password) async {
    final response = await http.post(
      Uri.parse('$baseUrl/login'),
      headers: {'Content-Type': 'application/json'},
      body: jsonEncode({
        'email': email,
        'password': password,
      }),
    );

    if (response.statusCode == 200) {
      final data = jsonDecode(response.body);
      _token = data['data']['token'];
      return data;
    } else {
      throw Exception('Login failed');
    }
  }

  // Get worship places
  static Future<List<dynamic>> getWorshipPlaces({
    String? category,
    String? search,
  }) async {
    final queryParams = <String, String>{};
    if (category != null) queryParams['category'] = category;
    if (search != null) queryParams['search'] = search;

    final uri = Uri.parse('$baseUrl/worship-places').replace(
      queryParameters: queryParams.isEmpty ? null : queryParams,
    );

    final response = await http.get(uri);

    if (response.statusCode == 200) {
      final data = jsonDecode(response.body);
      return data['data'];
    } else {
      throw Exception('Failed to load worship places');
    }
  }

  // Get nearby places
  static Future<List<dynamic>> getNearbyPlaces(
    double latitude,
    double longitude, {
    double radius = 5,
  }) async {
    final uri = Uri.parse('$baseUrl/worship-places/nearby').replace(
      queryParameters: {
        'latitude': latitude.toString(),
        'longitude': longitude.toString(),
        'radius': radius.toString(),
      },
    );

    final response = await http.get(uri);

    if (response.statusCode == 200) {
      final data = jsonDecode(response.body);
      return data['data'];
    } else {
      throw Exception('Failed to load nearby places');
    }
  }

  // Create worship place (authenticated)
  static Future<Map<String, dynamic>> createWorshipPlace(
    Map<String, dynamic> data,
  ) async {
    final request = http.MultipartRequest(
      'POST',
      Uri.parse('$baseUrl/worship-places'),
    );

    request.headers['Authorization'] = 'Bearer $_token';

    // Add fields
    data.forEach((key, value) {
      if (value != null && key != 'photo') {
        request.fields[key] = value.toString();
      }
    });

    // Add photo if exists
    if (data['photo'] != null) {
      request.files.add(
        await http.MultipartFile.fromPath('photo', data['photo']),
      );
    }

    final streamedResponse = await request.send();
    final response = await http.Response.fromStream(streamedResponse);

    if (response.statusCode == 201) {
      return jsonDecode(response.body);
    } else {
      throw Exception('Failed to create worship place');
    }
  }
}
```

### Model Class

```dart
class WorshipPlace {
  final int id;
  final String name;
  final String category;
  final String address;
  final double latitude;
  final double longitude;
  final String? description;
  final String? contact;
  final String? operationalHours;
  final String? photo;
  final bool isActive;

  WorshipPlace({
    required this.id,
    required this.name,
    required this.category,
    required this.address,
    required this.latitude,
    required this.longitude,
    this.description,
    this.contact,
    this.operationalHours,
    this.photo,
    required this.isActive,
  });

  factory WorshipPlace.fromJson(Map<String, dynamic> json) {
    return WorshipPlace(
      id: json['id'],
      name: json['name'],
      category: json['category'],
      address: json['address'],
      latitude: double.parse(json['latitude']),
      longitude: double.parse(json['longitude']),
      description: json['description'],
      contact: json['contact'],
      operationalHours: json['operational_hours'],
      photo: json['photo'],
      isActive: json['is_active'],
    );
  }
}
```

## Testing with cURL

### Test Login
```bash
curl -X POST http://localhost:8000/api/login \
  -H "Content-Type: application/json" \
  -d '{"email":"admin@webgisusu.com","password":"admin123"}'
```

### Test Get Places
```bash
curl http://localhost:8000/api/worship-places
```

### Test Get Nearby
```bash
curl "http://localhost:8000/api/worship-places/nearby?latitude=3.5687&longitude=98.6572&radius=5"
```

### Test Create (Authenticated)
```bash
curl -X POST http://localhost:8000/api/worship-places \
  -H "Authorization: Bearer YOUR_TOKEN" \
  -F "name=Test Masjid" \
  -F "category=Masjid" \
  -F "address=Jl. Test No.1" \
  -F "latitude=3.5687" \
  -F "longitude=98.6572"
```

## Support

For API issues or questions, contact the backend development team.
