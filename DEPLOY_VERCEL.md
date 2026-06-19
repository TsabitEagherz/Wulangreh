# Deploy ke Vercel

Project ini adalah CodeIgniter 3, jadi Vercel dijalankan lewat community runtime `vercel-php`.

## Kebutuhan

- Akun Vercel.
- Repository sudah dipush ke GitHub/GitLab/Bitbucket.
- MySQL eksternal, misalnya Aiven, PlanetScale, Railway, atau hosting MySQL lain.
- Database production sudah memiliki tabel `game_story` dan `game_choice`.

## Environment Variables

Set variable berikut di Vercel Project Settings:

```text
APP_BASE_URL=https://domain-kamu.vercel.app/
CI_ENCRYPTION_KEY=ganti-dengan-string-random-panjang
DB_HOST=host-mysql
DB_PORT=3306
DB_USER=user-mysql
DB_PASS=password-mysql
DB_NAME=wulangreh
```

## Deploy

1. Import repository ke Vercel.
2. Framework Preset: `Other`.
3. Build Command: kosongkan.
4. Output Directory: kosongkan.
5. Tambahkan Environment Variables di atas.
6. Deploy.

## Seed Data

Seeder hanya bisa dijalankan dari CLI:

```bash
php index.php game_seed run
```

Jalankan perintah ini dari mesin lokal atau server yang dapat terhubung ke MySQL production dengan env database yang sama. Setelah seed selesai, deploy Vercel akan membaca story dari database tersebut.

## Catatan

- Vercel tidak menyediakan MySQL bawaan, jadi jangan memakai `localhost` untuk production.
- Session di Vercel disimpan di `/tmp` melalui konfigurasi CodeIgniter. Ini cukup untuk alur game sederhana, tetapi data session serverless bisa hilang saat function dingin/berganti instance.
- Jika session perlu benar-benar stabil, pindahkan session driver ke database/Redis.
