# Terra Travel

Aplikasi agen perjalanan berbasis Laravel: katalog paket wisata, pemesanan,
pembayaran, dan dashboard terpisah untuk admin, manager, tour guide, dan user/customer.

## Kebutuhan

- PHP 8.1+ dengan ekstensi `gd` (dipakai untuk mengecilkan foto contoh)
- Composer
- Node.js 18+ dan npm
- MySQL

## Instalasi

```bash
composer install
npm install

cp .env.example .env
php artisan key:generate
```

Sesuaikan koneksi database di `.env`, lalu:

```bash
php artisan migrate:fresh --seed
php artisan storage:link
npm run build
php artisan serve
```

`php artisan storage:link` **wajib** dijalankan. Gambar contoh halaman utama
sudah disimpan dan dilacak di Git pada `storage/app/public`, sehingga setelah
clone perintah ini membuatnya dapat diakses lewat `/storage/...`.

## Membuka aplikasi melalui ngrok

Letakkan executable ngrok di `bin/ngrok.exe` (Windows) atau `bin/ngrok`
(macOS/Linux). Binary ngrok tidak disertakan di Git; unduh dari situs resmi
ngrok dan jangan commit binary atau authtoken ke repository. Konfigurasikan
authtoken satu kali menggunakan executable tersebut:

```powershell
.\bin\ngrok.exe config add-authtoken YOUR_NGROK_AUTHTOKEN
```

Jalankan Laravel dan tunnel publik dalam satu perintah:

```bash
php artisan serve:public
```

Untuk memakai port lain, tambahkan `--port=8080`. Perintah ini juga dapat
dijalankan dari luar folder project dengan PHP dan path artisan absolut, contoh:

```powershell
php C:\laravel10\travel_agent_website\artisan serve:public
```

URL tunnel HTTPS akan ditampilkan di terminal. Domain tetap bersifat opsional;
isi `NGROK_DOMAIN` di `.env` jika domain tersebut sudah tersedia di akun ngrok.
Jangan gunakan server development ini untuk production.

## Email reset password

Fitur **Lupa password?** mengirim tautan reset ke alamat email akun melalui
SMTP. Untuk menggunakan Gmail, atur nilai berikut di `.env`:

```dotenv
MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=alamat-gmail-anda@gmail.com
MAIL_PASSWORD=app-password-google
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=alamat-gmail-anda@gmail.com
MAIL_FROM_NAME="${APP_NAME}"
```

`MAIL_PASSWORD` harus berupa **Google App Password**, bukan password login Gmail.
App Password tersedia setelah Verifikasi 2 Langkah diaktifkan pada akun Google.
Jangan simpan kredensial Gmail ke Git. Pastikan juga `APP_URL` di `.env`
mengarah ke alamat aplikasi yang dapat dibuka pengguna. Setelah mengubah `.env`,
jalankan `php artisan config:clear`.

## Cara foto ditangani

Seluruh berkas unggahan (foto destinasi, foto paket, avatar, bukti pembayaran)
disimpan pada disk `public` → `storage/app/public`, dan dibaca browser lewat
`/storage/...` melalui symlink `public/storage`.

- `FILESYSTEM_DISK` diatur ke `public` di `.env.example`, dan disk `public`
  memakai URL relatif `/storage` (lihat `config/filesystems.php`) sehingga tetap
  benar walau dijalankan di port atau domain berbeda.
- Path tersimpan di database (`destinations.thumbnail`, `package_images.path`)
  diubah menjadi URL lewat `App\Support\Media::url()`.
- Gambar contoh hero, destinasi, dan paket tersedia di
  `storage/app/public/hero.jpg`, `destinations/`, dan `packages/`.
- Seeder menghubungkan gambar contoh ke destinasi dan paket; jalankan
  `php artisan migrate:fresh --seed` untuk mengisi data demo pada database baru.

### Foto contoh

Foto contoh dalam ukuran web disimpan langsung di Git pada
`storage/app/public`; tidak perlu mengunggah atau menyalin foto secara manual.
Pastikan menjalankan `php artisan storage:link` agar browser dapat membacanya.
Daftar nama berkas yang digunakan seeder ada di `app/Support/DemoGallery.php`.

## Akun hasil seeder

Semua akun hasil seeder memakai kata sandi `SEED_PASSWORD` (default `password`).
Di luar production, menjalankan ulang `UserSeeder` akan mereset akun demo ke kata sandi tersebut.
Password admin production yang sudah ada tidak diubah saat seeder dijalankan ulang.

| Email                | Peran          |
| -------------------- | -------------- |
| admin@gmail.com      | Admin          |
| tourguide@gmail.com  | Tour Guide     |
| manager@gmail.com    | Manager        |
| user@example.com     | User/Customer  |
| rina@example.com     | User/Customer  |

Akun contoh hanya dibuat di luar production; di production hanya akun admin. Data role
`agent` dan `vendor` yang sudah ada akan diperbarui menjadi `tourguide` dan `manager`
oleh migrasi role.

## Perintah berguna

```bash
php artisan test              # jalankan pengujian
php artisan optimize:clear    # bersihkan cache config, route, dan view
php artisan route:list        # daftar seluruh route
```

## Lisensi

Dirilis di bawah [lisensi MIT](https://opensource.org/licenses/MIT).
