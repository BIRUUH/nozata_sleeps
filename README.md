# NozataSleep

NozataSleep adalah personal sleep companion digital berbasis Laravel 12 dengan dua peran utama: `user` dan `admin`.
Fokus aplikasi ini adalah pengalaman malam yang tenang, bukan sekadar tracker medis.

## Fitur Utama

- Auth lengkap: register, login/logout, reset password, edit profil.
- RBAC: middleware `role:user` dan `role:admin`.
- Sleep tracking:
  - Start/stop sesi tidur manual.
  - Input manual waktu tidur/bangun.
  - Simpan durasi, target, delta target, gangguan, mood, catatan, sleep debt.
- Sleep score engine (0-100) dengan kategori:
  - `Excellent`, `Good`, `Fair`, `Poor`, `Critical`.
  - Komponen: durasi, konsistensi, gangguan, subjektif, streak.
  - Insight otomatis vs rata-rata minggu sebelumnya.
- Dashboard user:
  - Circular score animatif.
  - Insight harian.
  - Tren 7 hari.
- Soundscape:
  - Global sound (admin).
  - Personal preset (user), favorit, default preset, preview + fade.
  - Caching audio via service worker (`public/sw.js`).
- Alarm:
  - Multi alarm.
  - Smart wake window (simulasi parameter).
  - Batas snooze.
- Habit & Sleep Coach:
  - Evaluasi mingguan.
  - Streak badge 3/7/30 hari.
- Admin panel:
  - Dashboard agregat global.
  - Manajemen user.
  - Manajemen global sound (upload/edit/delete/featured/aktif).
  - Audit log admin.
  - Backup & restore SQLite.

## Struktur Data Inti

Tabel utama:

- `users`
- `sleep_sessions`
- `sleep_scores`
- `global_sounds`
- `user_sound_presets`
- `preset_details`
- `user_uploaded_sounds` (opsional)
- `notifications`
- `admin_logs`
- `alarms`
- `user_badges`
- `user_global_sound_favorites`

## Setup Lokal

1. Install dependency backend:
   ```bash
   composer install
   ```
2. Install dependency frontend:
   ```bash
   npm install
   ```
3. Siapkan environment:
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
4. Migrasi + seed:
   ```bash
   php artisan migrate --seed
   ```
5. Link storage:
   ```bash
   php artisan storage:link
   ```
6. Jalankan development:
   ```bash
   composer run dev
   ```

## Akun Admin Seed

Diambil dari `.env` (opsional):

- `ADMIN_EMAIL` (default: `admin@nozata.local`)
- `ADMIN_USERNAME` (default: `admin`)
- `ADMIN_PASSWORD` (default: `admin12345`)

## Testing

```bash
php artisan test
```

## Catatan

- Audio upload dibatasi:
  - Main audio: 15MB
  - Preview: 4MB
- Tema visual menggunakan midnight blue, lavender gradient, dan moonlight glow.
- Transisi halaman menggunakan animasi fade halus.
