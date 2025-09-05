# Asset Risk Management System

Sistem manajemen aset dan risiko yang dibangun dengan Laravel 12 dan React 18.

## Fitur Utama

### 🏢 Manajemen Aset
- Daftar dan kategorisasi aset
- Tracking nilai dan status aset
- Jadwal maintenance
- Lokasi dan informasi detail aset

### ⚠️ Manajemen Risiko
- Identifikasi dan penilaian risiko
- Kategorisasi berdasarkan level risiko
- Mitigasi dan monitoring risiko
- Assessment berkala

### 📊 Dashboard & Laporan
- Dashboard real-time dengan statistik
- Laporan komprehensif
- Analisis trend dan performa
- Export data

### 🔧 Maintenance Management
- Jadwal maintenance preventif
- Tracking maintenance history
- Notifikasi maintenance
- Cost tracking

## Teknologi yang Digunakan

### Backend
- **Laravel 12** - PHP Framework
- **SQLite** - Database (dapat diganti dengan MySQL/PostgreSQL)
- **Laravel Sanctum** - API Authentication
- **Laravel Vite** - Asset bundling

### Frontend
- **React 18** - UI Framework
- **TypeScript** - Type safety
- **Tailwind CSS** - Styling
- **Lucide React** - Icons
- **Vite** - Build tool

## Instalasi

### Prerequisites
- PHP 8.2 atau lebih tinggi
- Composer
- Node.js 18+ dan npm
- SQLite (atau MySQL/PostgreSQL)

### Langkah Instalasi

1. **Clone repository**
```bash
git clone <repository-url>
cd asset-risk-management
```

2. **Install dependencies PHP**
```bash
composer install
```

3. **Install dependencies Node.js**
```bash
npm install
```

4. **Setup environment**
```bash
cp .env.example .env
php artisan key:generate
```

5. **Setup database**
```bash
# Untuk SQLite (default)
touch database/database.sqlite

# Atau untuk MySQL/PostgreSQL, update .env file
# DB_CONNECTION=mysql
# DB_HOST=127.0.0.1
# DB_PORT=3306
# DB_DATABASE=asset_risk_management
# DB_USERNAME=your_username
# DB_PASSWORD=your_password
```

6. **Run migrations**
```bash
php artisan migrate
```

7. **Seed database (opsional)**
```bash
php artisan db:seed
```

8. **Build assets**
```bash
npm run build
```

9. **Start development server**
```bash
# Terminal 1 - Laravel server
php artisan serve

# Terminal 2 - Vite dev server
npm run dev
```

## Struktur Database

### Tabel Utama
- `users` - Data pengguna
- `assets` - Data aset
- `risks` - Data risiko
- `maintenance_records` - Riwayat maintenance
- `risk_assessments` - Penilaian risiko

### Relasi
- User dapat memiliki banyak aset dan risiko
- Asset dapat memiliki banyak risiko dan maintenance records
- Risk dapat memiliki banyak assessments

## API Endpoints

### Assets
- `GET /api/assets` - List semua aset
- `POST /api/assets` - Tambah aset baru
- `GET /api/assets/{id}` - Detail aset
- `PUT /api/assets/{id}` - Update aset
- `DELETE /api/assets/{id}` - Hapus aset
- `GET /api/assets/statistics` - Statistik aset

### Risks
- `GET /api/risks` - List semua risiko
- `POST /api/risks` - Tambah risiko baru
- `GET /api/risks/{id}` - Detail risiko
- `PUT /api/risks/{id}` - Update risiko
- `DELETE /api/risks/{id}` - Hapus risiko
- `GET /api/risks/statistics` - Statistik risiko

### Dashboard
- `GET /api/dashboard` - Data dashboard
- `GET /api/dashboard/asset-performance` - Performa aset
- `GET /api/dashboard/risk-analysis` - Analisis risiko

## Development

### Menjalankan Tests
```bash
php artisan test
```

### Code Style
```bash
./vendor/bin/pint
```

### Frontend Development
```bash
npm run dev
```

### Production Build
```bash
npm run build
```

## Deployment

### Production Setup
1. Update `.env` untuk production
2. Set `APP_DEBUG=false`
3. Set database credentials
4. Run migrations
5. Build assets: `npm run build`
6. Set proper file permissions
7. Configure web server (Apache/Nginx)

### Environment Variables
```env
APP_ENV=production
APP_DEBUG=false
APP_URL=https://yourdomain.com

DB_CONNECTION=mysql
DB_HOST=your-db-host
DB_DATABASE=your-db-name
DB_USERNAME=your-db-user
DB_PASSWORD=your-db-password
```

## Kontribusi

1. Fork repository
2. Buat feature branch (`git checkout -b feature/AmazingFeature`)
3. Commit changes (`git commit -m 'Add some AmazingFeature'`)
4. Push ke branch (`git push origin feature/AmazingFeature`)
5. Buat Pull Request

## Lisensi

Distributed under the MIT License. See `LICENSE` for more information.

## Support

Untuk pertanyaan atau dukungan, silakan buat issue di repository ini.

## Changelog

### v1.0.0
- Initial release
- Asset management
- Risk management
- Dashboard
- Reports
- Settings