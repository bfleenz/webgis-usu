# 📱 Flutter Integration Guide - Web GIS USU

Panduan lengkap untuk mengintegrasikan aplikasi Flutter dengan backend Web GIS USU.

## 📋 Prerequisites

- Flutter SDK 3.0+
- Dart 3.0+
- Android Studio / VS Code
- Emulator atau Device fisik

## 🚀 Setup Project Flutter

### 1. Create New Flutter Project

```bash
flutter create webgis_usu_mobile
cd webgis_usu_mobile
```

### 2. Add Dependencies

Edit `pubspec.yaml`:

```yaml
dependencies:
  flutter:
    sdk: flutter
  
  # HTTP & API
  http: ^1.1.0
  dio: ^5.4.0
  
  # State Management
  provider: ^6.1.1
  
  # Storage
  shared_preferences: ^2.2.2
  
  # Maps
  flutter_map: ^6.1.0
  latlong2: ^0.9.0
  
  # Location
  geolocator: ^11.0.0
  geocoding: ^2.1.1
  
  # UI Components
  cached_network_image: ^3.3.1
  shimmer: ^3.0.0
  
  # Utils
  intl: ^0.19.0
  url_launcher: ^6.2.4
```

Jalankan:
```bash
flutter pub get
```

## 📁 Project Structure

```
lib/
├── main.dart
├── config/
│   └── api_config.dart
├── models/
│   ├── worship_place.dart
│   └── user.dart
├── services/
│   ├── api_service.dart
│   └── auth_service.dart
├── providers/
│   ├── auth_provider.dart
│   └── worship_place_provider.dart
├── screens/
│   ├── splash_screen.dart
│   ├── login_screen.dart
│   ├── home_screen.dart
│   ├── map_screen.dart
│   ├── detail_screen.dart
│   └── add_place_screen.dart
└── widgets/
    ├── worship_place_card.dart
    └── custom_marker.dart
```

## 🔧 Configuration

### API Configuration

Create `lib/config/api_config.dart`:

```dart
class ApiConfig {
  // Change this to your server URL
  static const String baseUrl = 'http://192.168.1.100:8000/api';
  
  // For Android Emulator connecting to localhost
  // static const String baseUrl = 'http://10.0.2.2:8000/api';
  
  // For iOS Simulator connecting to localhost
  // static const String baseUrl = 'http://127.0.0.1:8000/api';
  
  static const String loginEndpoint = '/login';
  static const String logoutEndpoint = '/logout';
  static const String meEndpoint = '/me';
  static const String worshipPlacesEndpoint = '/worship-places';
  static const String nearbyEndpoint = '/worship-places/nearby';
  static const String statisticsEndpoint = '/worship-places/statistics';
  
  // Timeout
  static const Duration connectTimeout = Duration(seconds: 30);
  static const Duration receiveTimeout = Duration(seconds: 30);
}
```

## 📦 Models

### Worship Place Model

Create `lib/models/worship_place.dart`:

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
  final DateTime createdAt;
  final DateTime updatedAt;
  final double? distance;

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
    required this.createdAt,
    required this.updatedAt,
    this.distance,
  });

  factory WorshipPlace.fromJson(Map<String, dynamic> json) {
    return WorshipPlace(
      id: json['id'],
      name: json['name'],
      category: json['category'],
      address: json['address'],
      latitude: double.parse(json['latitude'].toString()),
      longitude: double.parse(json['longitude'].toString()),
      description: json['description'],
      contact: json['contact'],
      operationalHours: json['operational_hours'],
      photo: json['photo'],
      isActive: json['is_active'] ?? true,
      createdAt: DateTime.parse(json['created_at']),
      updatedAt: DateTime.parse(json['updated_at']),
      distance: json['distance'] != null 
          ? double.parse(json['distance'].toString()) 
          : null,
    );
  }

  Map<String, dynamic> toJson() {
    return {
      'id': id,
      'name': name,
      'category': category,
      'address': address,
      'latitude': latitude,
      'longitude': longitude,
      'description': description,
      'contact': contact,
      'operational_hours': operationalHours,
      'is_active': isActive,
    };
  }
}
```

### User Model

Create `lib/models/user.dart`:

```dart
class User {
  final int id;
  final String name;
  final String email;
  final String role;

  User({
    required this.id,
    required this.name,
    required this.email,
    required this.role,
  });

  factory User.fromJson(Map<String, dynamic> json) {
    return User(
      id: json['id'],
      name: json['name'],
      email: json['email'],
      role: json['role'],
    );
  }

  Map<String, dynamic> toJson() {
    return {
      'id': id,
      'name': name,
      'email': email,
      'role': role,
    };
  }
}
```

## 🌐 API Service

Create `lib/services/api_service.dart`:

```dart
import 'dart:convert';
import 'dart:io';
import 'package:http/http.dart' as http;
import '../config/api_config.dart';
import '../models/worship_place.dart';

class ApiService {
  static String? _token;

  static void setToken(String token) {
    _token = token;
  }

  static void clearToken() {
    _token = null;
  }

  static Map<String, String> _getHeaders({bool isMultipart = false}) {
    final headers = <String, String>{};
    
    if (!isMultipart) {
      headers['Content-Type'] = 'application/json';
    }
    
    if (_token != null) {
      headers['Authorization'] = 'Bearer $_token';
    }
    
    return headers;
  }

  // Login
  static Future<Map<String, dynamic>> login(String email, String password) async {
    final url = Uri.parse('${ApiConfig.baseUrl}${ApiConfig.loginEndpoint}');
    
    final response = await http.post(
      url,
      headers: _getHeaders(),
      body: jsonEncode({
        'email': email,
        'password': password,
      }),
    );

    if (response.statusCode == 200) {
      final data = jsonDecode(response.body);
      if (data['success']) {
        _token = data['data']['token'];
        return data;
      }
    }
    
    throw Exception('Login failed: ${response.body}');
  }

  // Logout
  static Future<void> logout() async {
    final url = Uri.parse('${ApiConfig.baseUrl}${ApiConfig.logoutEndpoint}');
    
    await http.post(url, headers: _getHeaders());
    clearToken();
  }

  // Get all worship places
  static Future<List<WorshipPlace>> getWorshipPlaces({
    String? category,
    String? search,
  }) async {
    final queryParams = <String, String>{};
    if (category != null && category.isNotEmpty) {
      queryParams['category'] = category;
    }
    if (search != null && search.isNotEmpty) {
      queryParams['search'] = search;
    }

    final url = Uri.parse('${ApiConfig.baseUrl}${ApiConfig.worshipPlacesEndpoint}')
        .replace(queryParameters: queryParams.isEmpty ? null : queryParams);

    final response = await http.get(url, headers: _getHeaders());

    if (response.statusCode == 200) {
      final data = jsonDecode(response.body);
      if (data['success']) {
        final List<dynamic> placesJson = data['data'];
        return placesJson.map((json) => WorshipPlace.fromJson(json)).toList();
      }
    }

    throw Exception('Failed to load worship places');
  }

  // Get worship place detail
  static Future<WorshipPlace> getWorshipPlaceDetail(int id) async {
    final url = Uri.parse('${ApiConfig.baseUrl}${ApiConfig.worshipPlacesEndpoint}/$id');

    final response = await http.get(url, headers: _getHeaders());

    if (response.statusCode == 200) {
      final data = jsonDecode(response.body);
      if (data['success']) {
        return WorshipPlace.fromJson(data['data']);
      }
    }

    throw Exception('Failed to load worship place detail');
  }

  // Get nearby places
  static Future<List<WorshipPlace>> getNearbyPlaces({
    required double latitude,
    required double longitude,
    double radius = 5.0,
    int limit = 10,
  }) async {
    final url = Uri.parse('${ApiConfig.baseUrl}${ApiConfig.nearbyEndpoint}')
        .replace(queryParameters: {
      'latitude': latitude.toString(),
      'longitude': longitude.toString(),
      'radius': radius.toString(),
      'limit': limit.toString(),
    });

    final response = await http.get(url, headers: _getHeaders());

    if (response.statusCode == 200) {
      final data = jsonDecode(response.body);
      if (data['success']) {
        final List<dynamic> placesJson = data['data'];
        return placesJson.map((json) => WorshipPlace.fromJson(json)).toList();
      }
    }

    throw Exception('Failed to load nearby places');
  }

  // Create worship place
  static Future<WorshipPlace> createWorshipPlace({
    required String name,
    required String category,
    required String address,
    required double latitude,
    required double longitude,
    String? description,
    String? contact,
    String? operationalHours,
    File? photo,
  }) async {
    final url = Uri.parse('${ApiConfig.baseUrl}${ApiConfig.worshipPlacesEndpoint}');
    
    final request = http.MultipartRequest('POST', url);
    request.headers.addAll(_getHeaders(isMultipart: true));
    
    // Add fields
    request.fields['name'] = name;
    request.fields['category'] = category;
    request.fields['address'] = address;
    request.fields['latitude'] = latitude.toString();
    request.fields['longitude'] = longitude.toString();
    
    if (description != null) request.fields['description'] = description;
    if (contact != null) request.fields['contact'] = contact;
    if (operationalHours != null) {
      request.fields['operational_hours'] = operationalHours;
    }
    
    // Add photo
    if (photo != null) {
      request.files.add(
        await http.MultipartFile.fromPath('photo', photo.path),
      );
    }
    
    final streamedResponse = await request.send();
    final response = await http.Response.fromStream(streamedResponse);

    if (response.statusCode == 201) {
      final data = jsonDecode(response.body);
      if (data['success']) {
        return WorshipPlace.fromJson(data['data']);
      }
    }

    throw Exception('Failed to create worship place');
  }

  // Update worship place (Mendukung upload foto baru lewat Flutter dengan POST multipart)
  static Future<WorshipPlace> updateWorshipPlace({
    required int id,
    String? name,
    String? category,
    String? address,
    double? latitude,
    double? longitude,
    String? description,
    String? contact,
    String? operationalHours,
    File? photo,
    bool? isActive,
  }) async {
    // POST request ke /api/worship-places/{id} digunakan untuk melewati batasan PHP PUT dalam memproses multipart file
    final url = Uri.parse('${ApiConfig.baseUrl}${ApiConfig.worshipPlacesEndpoint}/$id');
    
    final request = http.MultipartRequest('POST', url);
    request.headers.addAll(_getHeaders(isMultipart: true));
    
    // Kirim parameter yang ingin diubah saja
    if (name != null) request.fields['name'] = name;
    if (category != null) request.fields['category'] = category;
    if (address != null) request.fields['address'] = address;
    if (latitude != null) request.fields['latitude'] = latitude.toString();
    if (longitude != null) request.fields['longitude'] = longitude.toString();
    if (description != null) request.fields['description'] = description;
    if (contact != null) request.fields['contact'] = contact;
    if (operationalHours != null) {
      request.fields['operational_hours'] = operationalHours;
    }
    if (isActive != null) {
      request.fields['is_active'] = isActive.toString();
    }
    
    // Upload foto baru jika ada
    if (photo != null) {
      request.files.add(
        await http.MultipartFile.fromPath('photo', photo.path),
      );
    }
    
    final streamedResponse = await request.send();
    final response = await http.Response.fromStream(streamedResponse);

    if (response.statusCode == 200) {
      final data = jsonDecode(response.body);
      if (data['success']) {
        return WorshipPlace.fromJson(data['data']);
      }
    }

    throw Exception('Failed to update worship place: ${response.body}');
  }

  // Get statistics
  static Future<Map<String, dynamic>> getStatistics() async {
    final url = Uri.parse('${ApiConfig.baseUrl}${ApiConfig.statisticsEndpoint}');

    final response = await http.get(url, headers: _getHeaders());

    if (response.statusCode == 200) {
      final data = jsonDecode(response.body);
      if (data['success']) {
        return data['data'];
      }
    }

    throw Exception('Failed to load statistics');
  }
}
```

## 🗺️ Map Screen Example

Create `lib/screens/map_screen.dart`:

```dart
import 'package:flutter/material.dart';
import 'package:flutter_map/flutter_map.dart';
import 'package:latlong2/latlong.dart';
import '../models/worship_place.dart';
import '../services/api_service.dart';

class MapScreen extends StatefulWidget {
  const MapScreen({Key? key}) : super(key: key);

  @override
  State<MapScreen> createState() => _MapScreenState();
}

class _MapScreenState extends State<MapScreen> {
  final MapController _mapController = MapController();
  List<WorshipPlace> _places = [];
  bool _isLoading = true;
  String? _selectedCategory;

  final List<String> _categories = [
    'Semua',
    'Masjid',
    'Gereja',
    'Vihara',
    'Pura',
    'Klenteng',
  ];

  @override
  void initState() {
    super.initState();
    _loadPlaces();
  }

  Future<void> _loadPlaces({String? category}) async {
    setState(() => _isLoading = true);
    
    try {
      final places = await ApiService.getWorshipPlaces(
        category: category == 'Semua' ? null : category,
      );
      
      setState(() {
        _places = places;
        _isLoading = false;
      });
    } catch (e) {
      setState(() => _isLoading = false);
      ScaffoldMessenger.of(context).showSnackBar(
        SnackBar(content: Text('Error: ${e.toString()}')),
      );
    }
  }

  Color _getCategoryColor(String category) {
    switch (category) {
      case 'Masjid':
        return Colors.blue;
      case 'Gereja':
        return Colors.purple;
      case 'Vihara':
        return Colors.orange;
      case 'Pura':
        return Colors.red;
      case 'Klenteng':
        return Colors.yellow;
      default:
        return Colors.green;
    }
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: AppBar(
        title: const Text('Peta Tempat Ibadah'),
        backgroundColor: Colors.teal[700],
      ),
      body: Stack(
        children: [
          FlutterMap(
            mapController: _mapController,
            options: MapOptions(
              initialCenter: LatLng(3.5687, 98.6572), // USU coordinates
              initialZoom: 13.0,
            ),
            children: [
              TileLayer(
                urlTemplate: 'https://tile.openstreetmap.org/{z}/{x}/{y}.png',
                userAgentPackageName: 'com.example.webgis_usu_mobile',
              ),
              MarkerLayer(
                markers: _places.map((place) {
                  return Marker(
                    width: 40.0,
                    height: 40.0,
                    point: LatLng(place.latitude, place.longitude),
                    child: GestureDetector(
                      onTap: () {
                        _showPlaceBottomSheet(place);
                      },
                      child: Icon(
                        Icons.location_on,
                        color: _getCategoryColor(place.category),
                        size: 40.0,
                      ),
                    ),
                  );
                }).toList(),
              ),
            ],
          ),
          
          // Category Filter
          Positioned(
            top: 16,
            left: 16,
            right: 16,
            child: Card(
              child: Padding(
                padding: const EdgeInsets.symmetric(horizontal: 12.0),
                child: DropdownButton<String>(
                  value: _selectedCategory ?? 'Semua',
                  isExpanded: true,
                  underline: Container(),
                  items: _categories.map((category) {
                    return DropdownMenuItem(
                      value: category,
                      child: Text(category),
                    );
                  }).toList(),
                  onChanged: (value) {
                    setState(() => _selectedCategory = value);
                    _loadPlaces(category: value);
                  },
                ),
              ),
            ),
          ),
          
          if (_isLoading)
            const Center(
              child: CircularProgressIndicator(),
            ),
        ],
      ),
    );
  }

  void _showPlaceBottomSheet(WorshipPlace place) {
    showModalBottomSheet(
      context: context,
      builder: (context) {
        return Container(
          padding: const EdgeInsets.all(16.0),
          child: Column(
            mainAxisSize: MainAxisSize.min,
            crossAxisAlignment: CrossAxisAlignment.start,
            children: [
              Text(
                place.name,
                style: const TextStyle(
                  fontSize: 20,
                  fontWeight: FontWeight.bold,
                ),
              ),
              const SizedBox(height: 8),
              Text(place.category),
              const SizedBox(height: 8),
              Text(place.address),
              const SizedBox(height: 16),
              ElevatedButton(
                onPressed: () {
                  Navigator.pop(context);
                  // Navigate to detail screen
                },
                child: const Text('Lihat Detail'),
              ),
            ],
          ),
        );
      },
    );
  }
}
```

## 🔐 Authentication Provider

Create `lib/providers/auth_provider.dart`:

```dart
import 'package:flutter/foundation.dart';
import 'package:shared_preferences/shared_preferences.dart';
import '../models/user.dart';
import '../services/api_service.dart';

class AuthProvider with ChangeNotifier {
  User? _user;
  bool _isAuthenticated = false;
  bool _isLoading = true;

  User? get user => _user;
  bool get isAuthenticated => _isAuthenticated;
  bool get isLoading => _isLoading;

  AuthProvider() {
    _loadToken();
  }

  Future<void> _loadToken() async {
    final prefs = await SharedPreferences.getInstance();
    final token = prefs.getString('token');
    
    if (token != null) {
      ApiService.setToken(token);
      _isAuthenticated = true;
      // Optionally load user data
    }
    
    _isLoading = false;
    notifyListeners();
  }

  Future<bool> login(String email, String password) async {
    try {
      final response = await ApiService.login(email, password);
      
      final prefs = await SharedPreferences.getInstance();
      await prefs.setString('token', response['data']['token']);
      
      _user = User.fromJson(response['data']['user']);
      _isAuthenticated = true;
      
      notifyListeners();
      return true;
    } catch (e) {
      debugPrint('Login error: $e');
      return false;
    }
  }

  Future<void> logout() async {
    try {
      await ApiService.logout();
    } catch (e) {
      debugPrint('Logout error: $e');
    }
    
    final prefs = await SharedPreferences.getInstance();
    await prefs.remove('token');
    
    _user = null;
    _isAuthenticated = false;
    
    notifyListeners();
  }
}
```

## 🎯 Main App Setup

Update `lib/main.dart`:

```dart
import 'package:flutter/material.dart';
import 'package:provider/provider.dart';
import 'providers/auth_provider.dart';
import 'screens/splash_screen.dart';
import 'screens/login_screen.dart';
import 'screens/home_screen.dart';

void main() {
  runApp(const MyApp());
}

class MyApp extends StatelessWidget {
  const MyApp({Key? key}) : super(key: key);

  @override
  Widget build(BuildContext context) {
    return MultiProvider(
      providers: [
        ChangeNotifierProvider(create: (_) => AuthProvider()),
      ],
      child: MaterialApp(
        title: 'Web GIS USU Mobile',
        theme: ThemeData(
          primarySwatch: Colors.teal,
          useMaterial3: true,
        ),
        home: Consumer<AuthProvider>(
          builder: (context, auth, _) {
            if (auth.isLoading) {
              return const SplashScreen();
            }
            
            return auth.isAuthenticated 
                ? const HomeScreen() 
                : const LoginScreen();
          },
        ),
        debugShowCheckedModeBanner: false,
      ),
    );
  }
}
```

## 📱 Android Configuration

Update `android/app/src/main/AndroidManifest.xml`:

```xml
<manifest xmlns:android="http://schemas.android.com/apk/res/android">
    <!-- Add permissions -->
    <uses-permission android:name="android.permission.INTERNET"/>
    <uses-permission android:name="android.permission.ACCESS_FINE_LOCATION"/>
    <uses-permission android:name="android.permission.ACCESS_COARSE_LOCATION"/>
    
    <application
        android:label="Web GIS USU"
        android:name="${applicationName}"
        android:icon="@mipmap/ic_launcher"
        android:usesCleartextTraffic="true">
        <!-- rest of config -->
    </application>
</manifest>
```

## 🍎 iOS Configuration

Update `ios/Runner/Info.plist`:

```xml
<key>NSLocationWhenInUseUsageDescription</key>
<string>App membutuhkan lokasi untuk menampilkan tempat ibadah terdekat</string>
<key>NSLocationAlwaysUsageDescription</key>
<string>App membutuhkan lokasi untuk menampilkan tempat ibadah terdekat</string>
```

## 🧪 Testing

```bash
# Run app
flutter run

# Build APK
flutter build apk --release

# Build iOS
flutter build ios --release
```

## 📝 Notes

- Ganti `ApiConfig.baseUrl` dengan URL server Anda
- Untuk testing di emulator, gunakan IP yang sesuai
- Pastikan server API dapat diakses dari device/emulator
- Tambahkan error handling yang lebih robust untuk production

## 🎨 UI/UX Recommendations

- Gunakan shimmer loading untuk better UX
- Implement pull-to-refresh
- Add offline mode dengan local database
- Implement image caching
- Add dark mode support

---

Untuk pertanyaan lebih lanjut, lihat dokumentasi API di `API_DOCUMENTATION.md`
