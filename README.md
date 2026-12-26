# FlipPlay - REST API & Frontend

Aplikasi katalog dan manajemen konten media FlipPlay dengan autentikasi JWT, Role-Based Access Control (`user` & `creator`), serta upload file thumbnail.

## Akun Demo
- **Creator:** (sesuaikan dengan `database/seeders/CreatorSeeder.php`)
- **User:** Buat melalui halaman Register (`/register.html`)

## Cara Menjalankan Backend
1. `composer install`
2. `cp .env.example .env`
3. `php artisan key:generate`
4. `php artisan jwt:secret`
5. Sesuaikan konfigurasi database di `.env`
6. `php artisan migrate --seed`
7. `php artisan storage:link`
8. `php artisan serve`

## Cara Menjalankan Frontend
1. Buka folder `flipplay-frontend` di VS Code.
2. Jalankan `index.html` menggunakan ekstensi **Live Server**.
3. Pastikan `API_BASE_URL` di `config.js` mengarah ke `http://localhost:8000/api`.

## Dokumentasi Endpoint API
| Method | Endpoint | Auth | Role | Deskripsi |
| :--- | :--- | :--- | :--- | :--- |
| POST | `/api/auth/register` | Tidak | Publik | Mendaftarkan akun baru (role `user`) |
| POST | `/api/auth/login` | Tidak | Publik | Login dan mendapatkan token JWT |
| GET | `/api/auth/me` | Ya (Bearer) | User/Creator | Menampilkan profil user aktif |
| POST | `/api/auth/logout` | Ya (Bearer) | User/Creator | Logout dan menginvalidasi token |
| GET | `/api/media` | Tidak | Publik | Menampilkan daftar konten FlipPlay |
| POST | `/api/media` | Ya (Bearer) | Creator | Menambah konten baru (`FormData`) |
| PATCH | `/api/media/{id}` | Ya (Bearer) | Creator | Mengubah konten (`_method=PATCH`) |
| DELETE | `/api/media/{id}` | Ya (Bearer) | Creator | Menghapus konten |
