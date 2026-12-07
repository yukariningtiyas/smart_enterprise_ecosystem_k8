# Panduan Lengkap Deploy: Git Commit → Supabase → Vercel

Lokasi project aktif: `c:\laragon\www\smart-enterprise-ecosystem\smart_enterprise_ecosystem_k8`  
Repository GitHub: `https://github.com/yukariningtiyas/smart_enterprise_ecosystem_k8.git`

---

## Tahap 1: Commit & Push ke GitHub

Pastikan Anda berada di folder `smart_enterprise_ecosystem_k8`, lalu jalankan:

```bash
cd /c/laragon/www/smart-enterprise-ecosystem/smart_enterprise_ecosystem_k8
git add .
git commit -m "chore: setup deploy config, env.example, and realistic seeders"
git branch -M main
git push -u origin main
```

> File `.env` **tidak** akan ikut ter-push karena sudah diblokir di `.gitignore` (hanya `.env.example` yang masuk ke GitHub).

---

## Tahap 2: Buat Database di Supabase

1. Buka [Supabase Dashboard](https://supabase.com/dashboard) → login (bisa pakai **Continue with GitHub**) → klik **New Project**.
2. Isi form:
   - **Name**: `smart-enterprise-ecosystem`
   - **Database Password**: buat password kuat dan **simpan/catat**.
   - **Region**: **Southeast Asia (Singapore)**.
3. Tunggu ±1–2 menit hingga status project **Active**.
4. Klik tombol **Connect** di bagian atas (atau **Project Settings → Database**).
5. Pilih tab **Connection String** → ubah **Method** menjadi **Session pooler** (port `5432`, mendukung IPv4 untuk Vercel).
6. Catat nilai koneksi berikut:
   - `DB_HOST` (contoh: `aws-0-ap-southeast-1.pooler.supabase.com`)
   - `DB_PORT` = `5432`
   - `DB_DATABASE` = `postgres`
   - `DB_USERNAME` (contoh: `postgres.xxxxxxxxxxxx`)
   - `DB_PASSWORD` = password database yang Anda buat

---

## Tahap 3: Isi Kredensial Supabase di `.env` & Jalankan Migrasi + Seeder

1. Buka file `.env` di folder `smart_enterprise_ecosystem_k8` dan sesuaikan 3 bagian ini dengan data Supabase Anda:
   - `DB_HOST` *(sesuai yang tampil di Supabase Session Pooler)*
   - `DB_USERNAME=postgres.<PROJECT_REF_ANDA>`
   - `DB_PASSWORD=<PASSWORD_DATABASE_SUPABASE>`
2. Pastikan ekstensi `pdo_pgsql` dan `pgsql` aktif di PHP Laragon (`php -m`).
3. Jalankan migrasi dan pengisian data asli ke Supabase dari terminal:
   ```bash
   php artisan migrate --seed
   ```
4. Cek **Table Editor** di Supabase Dashboard untuk memastikan semua tabel (`users`, `roles`, `crm_customers`, `escm_inventory`, `erp_finance`, dll.) dan datanya sudah masuk.

---

## Tahap 4: Deploy ke Vercel & Atur Environment Variables

1. Buka [Vercel Dashboard](https://vercel.com/dashboard) → login dengan **Continue with GitHub** (paket **Hobby / Gratis**).
2. Klik **Add New... → Project** → pilih repository **`smart_enterprise_ecosystem_k8`** → klik **Import**.
3. Pada **Framework Preset**, pilih **Other** (build Vite & runtime `vercel-php` sudah diatur otomatis di `vercel.json`).
4. Buka bagian **Environment Variables** dan masukkan semua variabel berikut (salin dari `.env` Anda):

   | Key | Value |
   | --- | --- |
   | `APP_NAME` | `Smart Enterprise Ecosystem` |
   | `APP_ENV` | `production` |
   | `APP_KEY` | `base64:groQMAOlufelaZYo9Qn8CHWTcTLIE8EnBhDppIHnORQ=` |
   | `APP_DEBUG` | `false` |
   | `APP_URL` | `https://smart-enterprise-ecosystem-k8.vercel.app` |
   | `APP_LOCALE` | `id` |
   | `LOG_CHANNEL` | `stderr` |
   | `DB_CONNECTION` | `pgsql` |
   | `DB_HOST` | *(isi sesuai Session Pooler Supabase)* |
   | `DB_PORT` | `5432` |
   | `DB_DATABASE` | `postgres` |
   | `DB_USERNAME` | *(isi `postgres.<PROJECT_REF_ANDA>`)* |
   | `DB_PASSWORD` | *(isi password database Supabase)* |
   | `DB_SSLMODE` | `require` |
   | `SESSION_DRIVER` | `database` |
   | `CACHE_STORE` | `database` |
   | `VIEW_COMPILED_PATH` | `/tmp/views` |

5. Klik **Deploy** dan tunggu proses build selesai.
6. Setelah deploy selesai, cek URL domain yang diberikan Vercel. Jika berbeda dengan `APP_URL` di atas, ubah `APP_URL` di **Settings → Environment Variables** Vercel lalu klik **Redeploy**.

---

## Tahap 5: Verifikasi Akhir

1. Buka URL Vercel Anda di browser.
2. Pastikan tampilan halaman login termuat rapi (CSS/JS Vite berjalan).
3. Login dengan salah satu akun seeder (password: `password123`):
   - **Admin**: `raka.pratama@nusantaraniaga.co.id`
   - **Sales**: `nadia.kusuma@nusantaraniaga.co.id`
   - **Gudang**: `bagus.santoso@nusantaraniaga.co.id`
   - **Keuangan**: `siti.rahmawati@nusantaraniaga.co.id`
   - **Pimpinan**: `hendra.wijaya@nusantaraniaga.co.id`
4. Jika muncul error `500`, buka **Vercel Dashboard → Project → Logs** untuk melihat pesan error dari `stderr`.
