# Sleepy Panda (Laravel 12)

Project ini dibuat mengikuti requirement di dokumen **UAS Web Enterprise** (mulai nomor 2–4) dan referensi UI dari Figma/screenshot yang kamu kirim.

## Fitur yang sudah dibuat

### 1) Auth (Login, Registrasi, Forgot Password)
- **Validasi Login**:
  - Username (email) & password tidak boleh kosong.
  - Username harus email valid dan **domain `ganteng.com` ditolak** → pesan: `username/password incorrect`.
  - Password harus **lebih dari 8 karakter** (>= 9) → pesan: `username/password incorrect`.
  - Jika format valid tapi akun tidak ditemukan / password salah → pesan: `username/password incorrect`.
- **Validasi Registrasi**:
  - Username & password tidak boleh kosong.
  - Username harus email valid & domain `ganteng.com` ditolak.
  - Password > 8 karakter.
  - Tombol **Daftar otomatis disabled** kalau input belum valid (client-side JS) + tetap divalidasi server-side.
- **Forgot Password**:
  - Email kosong → `email tidak boleh kosong`.
  - Email format salah / email tidak terdaftar → `Email Anda Salah`.
  - Mengirim **OTP + password (hasil decrypt)** via mailer Laravel.
    - Default `.env.example` menggunakan `MAIL_MAILER=log` → email bisa dilihat di `storage/logs/laravel.log`.

### 2) Admin UI (sesuai mockup)
- Dashboard
- Jurnal Tidur (Daily / Weekly / Monthly)
- Report Insomnia (Daily / Weekly / Monthly)
- Database User

> Grafik menggunakan **dummy data** supaya tampilan mirip mockup.

### 3) Database
- DB: `sleepypanda`
- Table: `users` dengan kolom: `id`, `email`, `hashed_password`, `created_at`, `reset_token`.
- Password disimpan di `hashed_password` menggunakan **encrypt (Crypt)** agar bisa **decrypt saat login** (sesuai requirement dokumen).

### 4) OAuth2 (Passport) + JWT HS256
- Dependency Passport sudah ditambahkan di `composer.json`.
- JWT HS256 dibuat manual (`App\Services\JwtService`) dengan **expired 30 menit**.
- API demo:
  - `POST /api/auth/register`
  - `POST /api/auth/login`
  - `GET /api/me` (butuh header Authorization: Bearer <token>)

## Cara menjalankan

1. Extract project
2. Install dependency:
   ```bash
   composer install
   ```
3. Copy env:
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
4. Buat database MySQL bernama `sleepypanda`.
5. Migrate:
   ```bash
   php artisan migrate
   ```
6. (Opsional, untuk OAuth2 Passport)
   ```bash
   php artisan passport:install
   ```
7. Jalankan:
   ```bash
   php artisan serve
   ```
8. Buka:
   - `http://localhost:8000/`

## Catatan
- UI menggunakan Bootstrap 5 via CDN + custom CSS (tanpa build Vite / npm).
- Logo sudah dipasang dari file yang kamu kirim (`public/assets/images/logo.png`).
