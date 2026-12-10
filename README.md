# Praktikum Web Application Development (WAD) — Alvin (`102022430022`)

Kumpulan proyek praktikum mata kuliah **Web Application Development (WAD)** yang mencakup **4 Tugas Pendahuluan (`TPMODUL1` – `TPMODUL4`)** dan **4 Jurnal Praktikum (`JURNALMODUL1` – `JURNALMODUL4`)**. Materi berkembang bertahap dari dasar pengolahan & validasi formulir **PHP native**, operasi CRUD **PHP + MySQL**, pengenalan pola **MVC di Laravel** dengan Blade, hingga autentikasi, middleware berbasis peran (*role-based access*), serta pengelolaan data relasional.

### Cakupan Pembelajaran
- **Modul 1 — Validasi Formulir PHP Native:** penanganan request `POST`, sanitasi input, pengecekan field wajib, validasi format email (`filter_var`), dan validasi numerik.
- **Modul 2 — CRUD PHP Native & MySQL:** koneksi database MySQL beserta skema `.sql` bawaan, daftar data, halaman detail, tambah, ubah, dan hapus data.
- **Modul 3 — Dasar Laravel MVC & Blade Layout:** pemisahan *routing*, *controller*, *model*, migrasi database, serta pewarisan template Blade.
- **Modul 4 — Autentikasi & Middleware Role Laravel:** registrasi dan login pengguna, `Authenticate` & `RoleMiddleware`, seeder admin (`AdminSeeder`), serta CRUD terproteksi.

---

## Daftar Modul Praktikum

### Tugas Pendahuluan (TP)
| Folder | Teknologi | Topik & Komponen Utama |
| :--- | :---: | :--- |
| `TPMODUL1_ALVIN` | PHP Native | Form & validasi data mahasiswa (`nama`, `email`, `nim`, `jurusan`, `alasan`) |
| `TPMODUL2_ALVIN` | PHP + MySQL | CRUD katalog buku (`list_books.php`, `form_create/detail/update_book.php`, `db_tp_modul2.sql`) |
| `TPMODUL3_ALVIN` | Laravel | Katalog & detail data kucing (`KucingController`, model `Kucing`, `DaftarKucing` & `DetailKucing`) |
| `TPMODUL4_ALVIN` | Laravel | Autentikasi, `RoleMiddleware`, CRUD produk panel admin (`ProductController`), & ulasan (`ReviewController`) |

### Jurnal Praktikum
| Folder | Teknologi | Topik & Komponen Utama |
| :--- | :---: | :--- |
| `JURNALMODUL1_ALVIN` | PHP Native | Form & validasi pemesanan tiket (`nama`, `email`, `nomor`, `jenis`, `tiket`) |
| `JURNALMODUL2_ALVIN` | PHP + MySQL | CRUD daftar film (`list_movies.php`, `form_create/detail/update_movie.php`, `db_jurnal_modul2.sql`) |
| `JURNALMODUL3_ALVIN` | Laravel | Routing, controller, & layout Blade untuk `Dashboard` dan `Profile` |
| `JURNALMODUL4_ALVIN` | Laravel | Autentikasi, `RoleMiddleware`, `AdminSeeder`, & CRUD katalog buku (`BookController`) |

---

## Struktur Folder

```text
.
├── TPMODUL1_ALVIN/         # Form & validasi input PHP native (pendaftaran)
├── TPMODUL2_ALVIN/         # CRUD buku PHP native + MySQL (db_tp_modul2.sql)
├── TPMODUL3_ALVIN/         # Aplikasi Laravel katalog kucing (MVC & Blade)
├── TPMODUL4_ALVIN/         # Aplikasi Laravel produk & review dengan auth + role
├── JURNALMODUL1_ALVIN/     # Form & validasi input PHP native (pemesanan tiket)
├── JURNALMODUL2_ALVIN/     # CRUD film PHP native + MySQL (db_jurnal_modul2.sql)
├── JURNALMODUL3_ALVIN/     # Aplikasi Laravel dashboard & profil
├── JURNALMODUL4_ALVIN/     # Aplikasi Laravel manajemen buku dengan auth + role
└── README.md
```

---

## Cara Menjalankan di Lokal

1. **Clone repositori:**
   ```bash
   git clone https://github.com/alvinhibatullah/WAD-TOPS-ALVIN-102022430022.git
   cd WAD-TOPS-ALVIN-102022430022
   ```
2. **Untuk Modul 1 & Modul 2 (PHP Native):**
   - Simpan folder modul di direktori server lokal (misalnya `htdocs/` XAMPP atau `www/` Laragon), atau jalankan `php -S localhost:8000` di dalam folder modul yang dipilih.
   - Khusus **Modul 2**, impor file SQL masing-masing (`db_tp_modul2.sql` atau `db_jurnal_modul2.sql`) ke MySQL lalu sesuaikan konfigurasi koneksi pada `connect.php`.
3. **Untuk Modul 3 & Modul 4 (Laravel):**
   Masuk ke salah satu folder (`TPMODUL3_ALVIN`, `JURNALMODUL3_ALVIN`, `TPMODUL4_ALVIN`, atau `JURNALMODUL4_ALVIN`), lalu jalankan:
   ```bash
   composer install
   cp .env.example .env
   php artisan key:generate
   php artisan migrate --seed
   php artisan serve
   ```
   Sesuaikan pengaturan `DB_*` di `.env` sebelum menjalankan migrasi, lalu buka `http://127.0.0.1:8000` di browser.
