<p align="center"><img src="public/brand/fintrack-app-icon.svg" width="96" alt="Logo FinTrack AI"></p>

<h1 align="center">FinTrack AI</h1>

<p align="center">Catat keuangan lewat obrolan. Kamu ketik satu kalimat, FinTrack yang merapikan bukunya.</p>

<p align="center"><a href="https://fintrack-ai-silk.vercel.app">fintrack-ai-silk.vercel.app</a></p>

---

FinTrack AI adalah aplikasi keuangan pribadi berbasis Laravel 10. Kamu cukup menulis "makan siang 35rb" atau mengirim foto struk, lalu AI (Gemini) mengubahnya menjadi transaksi lengkap dengan kategori, tanggal, dan rincian item. Semua data tetap bisa kamu catat, ubah, dan hapus secara manual.

## Fitur

- **Asisten chat**: catat pemasukan dan pengeluaran dengan bahasa sehari-hari. Kirim foto struk untuk mencatat belanja beserta rincian itemnya. Kalau kalimatmu kurang jelas, asisten menanyakan detailnya.
- **Buku kas**: daftar transaksi per tanggal dengan total harian, pencarian, serta halaman detail bergaya struk.
- **Kategori**: kategori bawaan untuk pemasukan dan pengeluaran, plus kategori buatanmu sendiri.
- **Anggaran dan target tabungan**: tetapkan batas belanja per periode dan pantau progres target tabungan.
- **Analitik**: ringkasan pemasukan, pengeluaran, saldo bersih, rasio tabungan, dan peringkat kategori pengeluaran bulan ini.
- **Akun pribadi**: setiap pengguna hanya bisa melihat dan mengubah datanya sendiri.

## Teknologi

| Bagian | Pilihan |
|---|---|
| Backend | Laravel 10, PHP 8.1+ |
| Tampilan | Blade, Tailwind CSS 3 (dikompilasi ke `public/css/app.css`), font Bricolage Grotesque dan Geist yang disajikan dari `public/fonts` |
| Database | MySQL/MariaDB (lokal), PostgreSQL/Neon (Vercel) |
| AI | Google Gemini lewat REST API |
| Hosting | Vercel dengan runtime `vercel-php` |

## Menjalankan secara lokal

Siapkan PHP 8.1+, Composer, dan MySQL. Laragon di Windows sudah menyediakan ketiganya.

1. Pasang dependensi dan salin konfigurasi:

   ```powershell
   composer install
   Copy-Item .env.example .env
   php artisan key:generate
   ```

2. Buat database `fintrack_ai`, lalu isi `DB_DATABASE`, `DB_USERNAME`, dan `DB_PASSWORD` di `.env`.

3. Jalankan migrasi beserta data contoh, lalu nyalakan server:

   ```powershell
   php artisan migrate --seed
   php artisan serve
   ```

4. Buka http://localhost:8000 dan masuk dengan akun demo `demo@example.com` / `password`. Ganti password akun ini sebelum memakai data asli.

## Mengubah tampilan

Kelas Tailwind dikompilasi dari `resources/css/app.css` dan `tailwind.config.js`. Setelah mengubah Blade atau CSS, jalankan:

```powershell
npm install
npm run build:css
```

Commit juga `public/css/app.css` yang dihasilkan, karena runtime PHP di Vercel tidak menjalankan npm.

## Mengaktifkan AI

Ambil API key Gemini di [Google AI Studio](https://aistudio.google.com/apikey), lalu isi `.env`:

```dotenv
AI_API_KEY=isi-key-kamu
AI_PROVIDER=gemini
AI_MODEL=gemini-3-flash-preview
AI_FALLBACK_MODEL=gemini-3.6-flash
AI_THINKING_LEVEL=medium
AI_API_URL=https://generativelanguage.googleapis.com/v1beta
```

Kalau `AI_MODEL` sedang sibuk atau tidak merespons, chat otomatis mencoba `AI_FALLBACK_MODEL`. Kosongkan nilainya untuk mematikan fitur ini.

Tanpa `AI_API_KEY`, chat tetap menyimpan pesanmu dan menampilkan pesan "AI belum dikonfigurasi". FinTrack tidak pernah mengarang transaksi. Pencatatan manual tetap berjalan normal.

## Deploy ke Vercel

Repo ini sudah siap untuk Vercel:

- `api/index.php` meneruskan setiap request ke `public/index.php`.
- `vercel.json` memakai runtime `vercel-php`, mengarahkan cache dan view Laravel ke `/tmp`, menyimpan sesi di cookie, menyimpan cache (termasuk batas percobaan login) di tabel `cache`, dan menyajikan ikon, `public/brand`, `public/css/app.css`, serta `public/fonts` secara langsung.
- Migrasi berjalan di MySQL maupun PostgreSQL.

Langkah pertama kali:

1. Impor repo ini di Vercel, atau jalankan `vercel link` dari folder proyek.
2. Tambahkan database Postgres dari Vercel Marketplace (misalnya Neon). Integrasi ini mengisi `DATABASE_URL` dan variabel `PG*` secara otomatis.
3. Tambahkan environment variable berikut untuk Production dan Preview:

   | Variabel | Isi |
   |---|---|
   | `APP_KEY` | hasil `php artisan key:generate --show --no-ansi` |
   | `AI_API_KEY` | API key Gemini |

4. Jalankan migrasi ke database Vercel dari komputermu. Isi `DB_HOST`, `DB_DATABASE`, `DB_USERNAME`, dan `DB_PASSWORD` dengan nilai `PGHOST`, `PGDATABASE`, `PGUSER`, dan `PGPASSWORD` dari dashboard Vercel:

   ```powershell
   $env:DB_CONNECTION="pgsql"; $env:DB_PORT="5432"
   php artisan migrate --force
   ```

5. Push ke branch `master` untuk deploy production. Branch lain otomatis menjadi preview.

Catatan: foto struk di Vercel hanya tersimpan sementara di `/tmp`. Pakai Vercel Blob atau S3 kalau kamu butuh menyimpannya permanen.

## Pengujian

```powershell
php artisan test
```

`tests/Feature/AppFlowTest.php` menguji semua halaman, registrasi dan login, CRUD transaksi, pembatasan akses antarpengguna, kategori, anggaran, target tabungan, serta chat (dengan parser AI tiruan). Test memakai `DatabaseTransactions`, jadi data di database lokalmu tidak terhapus.

## Struktur singkat

```
app/Http/Controllers/   Auth, Dashboard, Chat, Transaction, Finance
app/Services/AI/        TransactionParser (Gemini)
resources/views/        Blade: layouts, partials, dan halaman per fitur
public/brand/           Logo FinTrack dalam SVG (hitam, putih, navy, kuningan, ikon aplikasi)
api/index.php           Entry point Vercel
```

## Logo

Logo FinTrack berupa huruf F yang dilubangi di selembar struk. Warna merek: navy `#101B33` dan kuningan `#B8892B` / `#E2C27A`. Semua varian tersedia di `public/brand/`.
