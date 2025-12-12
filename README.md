# AZCook Recipes

AZCook adalah platform resep masakan berbasis Laravel 12 yang menggabungkan kebutuhan backend dan frontend untuk mengelola master data bahan makanan, keanggotaan, hingga interaksi sosial (komentar, like, bookmark).

## Fitur Utama

### Backend & Admin
- Master data bahan makanan lengkap dengan status ketersediaan.
- Master data members dengan status aktif/suspend dan pencatatan admin.
- CRUD resep beserta bahan-bahannya, termasuk langkah memasak.
- Proses approval resep oleh admin sebelum resep tayang di website.
- Relasi bahan resep wajib memilih dari master bahan (contoh: 1 kg daging sapi, 5 butir telur, dll).

### Frontend & Membership
- Landing page daftar resep + filter pencarian judul/bahan.
- Pencarian resep berdasarkan bahan yang tersedia (menemukan resep yang mungkin dibuat).
- Sistem membership (register/login/logout) yang memungkinkan member menambah resep.
- Komentar resep ala Disqus (guest wajib isi nama & email), pemilik resep bisa menghapus komentar.
- Fitur like, bookmark, dan daftar resep milik member.

## Teknologi
- Laravel 12 + PHP 8.2
- Blade view sederhana tanpa framework JS tambahan
- Database menggunakan migrasi standar Laravel

## Persiapan Lokal

```bash
cp .env.example .env
composer install
php artisan key:generate
php artisan migrate --seed
npm install # atau bun install bila menggunakan Bun
php artisan serve
```

Seeder membuat akun contoh berikut:

| Peran  | Email              | Password |
|--------|-------------------|----------|
| Admin  | admin@azcook.com  | password |
| Member | auto generate lewat factory | password |

## Struktur Fitur Penting

- `app/Models` – Ingredient, Recipe, RecipeIngredient, Comment, RecipeLike, Bookmark dengan relasi lengkap.
- `app/Http/Controllers` – Home, Auth, Recipe, Comment, Bookmark, RecipeLike + Admin controllers.
- `app/Services/RecipeSearchService.php` – logika pencarian resep berdasarkan bahan yang dimiliki pengguna.
- `resources/views` – Blade untuk homepage, auth, resep, serta panel admin sederhana.
- `database/migrations` & `database/seeders` – skema & data awal master bahan, user, resep contoh.

## Testing

Jalankan seluruh pengujian (mencakup HTTP smoke test) dengan:

```bash
php artisan test
```

Selamat membangun fitur lanjutan untuk AZCook! 🎉
