# Ampera Keuangan

Aplikasi pencatatan dan pelaporan keuangan cabang Ampera.

## Kebutuhan

- PHP 8.3+
- Composer
- Node.js dan npm
- Ekstensi PHP `pdo_sqlite` jika memakai SQLite

## Menjalankan lokal

```bash
composer install
Copy-Item .env.example .env
php artisan key:generate
php artisan migrate --seed
npm install
npm run build
php artisan serve
```

Untuk pengembangan frontend, jalankan `npm run dev` di terminal terpisah.

## Pemeriksaan

```bash
composer run test
npm run build
```

## Catatan Git

`.env`, database lokal, dependency, dan hasil build tidak disimpan di Git. `composer.lock` dan `package-lock.json` dipakai untuk instalasi yang konsisten.
