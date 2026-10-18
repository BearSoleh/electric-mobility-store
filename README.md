# Electric Mobility Store — Academic Demo

Prototaip FYP individu berasaskan Laravel, Blade tersuai, Tailwind/Vite dan MySQL. Spesifikasi induk: [EFORGE_FYP_CODEX_MASTER_PROMPT.md](EFORGE_FYP_CODEX_MASTER_PROMPT.md).

**Skop semasa: Fasa 3 siap.** Website English dengan **Shop**, katalog MySQL, carian/penapis/sort/pagination, halaman produk dan CRUD kategori/produk admin. Home/About dan authentication Fasa 2 dikekalkan. Empat kategori dan empat produk sintetik berlabel DEMO tersedia; harga/stok bukan inventori sebenar. EFORGE masih calon klien. Cart, checkout dan orders menunggu kelulusan fasa seterusnya.

## Jalankan pada komputer ini

Dalam PowerShell:

```powershell
Set-Location 'C:\Users\USER\Desktop\FYP Project Website'
.\scripts\Start-Database.ps1
php artisan serve --host=127.0.0.1 --port=8000
```

Buka [localhost](http://127.0.0.1:8000/). Asset menggunakan hasil `npm.cmd run build`; tiada npm server diperlukan untuk melihat build. Untuk menyunting CSS/JS secara langsung, jalankan `npm.cmd run dev` dalam terminal kedua. `composer run dev` boleh menjalankan kedua-duanya.

MySQL pada komputer ini menggunakan instance baharu `C:\ProgramData\MySQL\EMobilityFYP`, loopback sahaja, dan dimulakan sebagai proses pengguna. Pendaftaran servis ditolak Windows; selepas reboot jalankan skrip di atas. Skrip tidak menghentikan atau mengganti server sedia ada.

`.env` mengandungi APP_KEY dan kelayakan akaun DB khusus projek. Rekod pemulihan pentadbir MySQL setempat ada dalam `.local/mysql/admin.json`; kedua-duanya diabaikan Git. Jangan hantar kandungannya dalam chat, screenshot, submission awam atau commit. Akaun pentadbir MySQL berbeza daripada akaun admin website.

## Cuba fungsi semasa

- `/` dan `/about`: halaman public dengan design Fasa 2. **Shop** menuju `/shop`; kategori dan featured products mengambil data aktif daripada MySQL.
- `/shop`: cari nama/brand/SKU, tapis kategori dan susun harga/newest; 12 produk setiap halaman. Klik produk untuk detail. Produk/kategori inactive atau archived tidak tersedia kepada public.
- `/register`: daftar pelanggan; kemudian `/account` memaparkan identiti sendiri. `/login` menyokong Remember me; logout ialah POST ber-CSRF.
- `/admin/login`: login admin sahaja. Guest pada `/admin` diarahkan ke sini; pelanggan menerima 403 apabila membuka `/admin`.
- `/admin/categories` dan `/admin/products`: tambah, lihat, edit, aktif/nyahaktif. Kategori kosong boleh dipadam dengan confirmation; kategori berproduk termasuk archived dilindungi. Archive produk ialah soft delete. UI restore/reassign produk archived belum tersedia; guna deactivate jika mahu mengeditnya kemudian.
- Borang produk menerima JPEG/PNG/WebP sehingga 2MB setiap satu, maksimum 6000px setiap sisi, satu main image dan dua galeri. Gunakan media berizin sahaja. Fail tersimpan private; penggantian tidak menimpa fail lama. Cleanup fail lama belum dilaksanakan.

Untuk mencipta admin website, buka terminal interaktif dalam folder projek dan jalankan:

```powershell
php artisan app:create-admin
```

Masukkan nama, email baharu serta password dan confirmation yang tersembunyi. Password minimum 8 aksara, maksimum 72 bait (aksara berbilang bait menggunakan lebih ruang). Command menolak email sedia ada dan tidak menaik taraf pelanggan secara senyap. **Pengguna sudah mencipta satu admin website sebenar melalui CLI.** Tiada password lalai; akaun itu tidak digunakan sebagai fixture atau dicetak dalam laporan.

## Prasyarat dan pemasangan semula

PHP >=8.3 dengan extensions Laravel termasuk fileinfo dan pdo_mysql; Composer; Node yang menyokong Vite 8 (Node 24 digunakan ketika setup); npm; MySQL 8-compatible; Git. Versi sebenar dan hasil ujian: [docs/ENVIRONMENT.md](docs/ENVIRONMENT.md).

Pada checkout baharu, sediakan DB kosong dan akaun setempat khusus. Jangan sambungkan ujian ke data sebenar. Kemudian:

```powershell
composer install
Copy-Item .env.example .env
# Isi DB_DATABASE/DB_USERNAME/DB_PASSWORD secara setempat.
php artisan key:generate
npm.cmd ci --ignore-scripts
npm.cmd run build
# Hanya pada database baharu/kosong yang telah disahkan:
php artisan migrate
```

Jangan salin `.env.example` ke atas `.env` yang sudah wujud. `composer run setup` menyediakan dependencies/build tetapi sengaja tidak menjalankan migrations secara automatik. APP_DEBUG=true hanya untuk pembangunan localhost; deployment memerlukan kelulusan dan konfigurasi berasingan.

## Semak

```powershell
php artisan test
composer check-platform-reqs
npm.cmd run build
php vendor/bin/pint --test
php artisan route:list --except-vendor
php -d extension=intl artisan db:show
```

`intl` dimuatkan bagi arahan ringkasan DB sahaja kerana extension itu belum aktif secara global; `php.ini` tidak diubah oleh setup ini.

Suite semasa: **66 tests, 494 assertions PASS**. Ujian DB memakai MySQL `emobility_fyp_testing`, sudah tersedia pada komputer ini, dengan transaction rollback setiap fixture dan guard sebelum query. PHPUnit memaksa kedua-dua env/server serta mengosongkan inherited `DB_URL`; DB aplikasi `emobility_fyp` tidak digunakan untuk fixtures. Jangan gunakan `migrate:fresh` atau `RefreshDatabase` terhadap data aplikasi.

Pada komputer/checkout baharu, pentadbir MySQL perlu menyediakan database sintetik bernama tepat `emobility_fyp_testing` dan memberi akaun aplikasi hak pada schema itu sahaja. Gunakan host/user/password setempat yang betul; jangan salin kelayakan ke dokumentasi. Selepas memastikan database tersebut milik ujian sahaja, jalankan migration tambahan secara eksplisit:

```powershell
$env:DB_CONNECTION = 'mysql'
$env:DB_DATABASE = 'emobility_fyp_testing'
$env:DB_URL = ''
php artisan migrate --env=testing
Remove-Item Env:DB_DATABASE
Remove-Item Env:DB_CONNECTION
Remove-Item Env:DB_URL
php artisan test
```

Arahan ini untuk terminal baharu tanpa override DB terdahulu. Jangan reset database yang sudah mengandungi data. Browser QA menggunakan server sementara pada DB ujian dan fixture sintetik yang telah dibersihkan; akaun sebenar tidak digunakan. MySQL locking/inventory akan diuji pada fasa checkout.

## Dokumentasi dan sumbangan pelajar

- [Keperluan](docs/REQUIREMENTS.md), [seni bina](docs/ARCHITECTURE.md), [schema/ERD](docs/DATABASE_SCHEMA.md).
- [Sitemap/wireframe](docs/SITEMAP.md), [aliran pengguna](docs/USER_FLOWS.md), [pelan pembangunan](docs/DEVELOPMENT_PLAN.md).
- [Rujukan produk](docs/PRODUCT_REFERENCE.md), [checklist pelajar/klien](docs/STUDENT_AND_CLIENT_CHECKLIST.md), [pelan ujian](docs/TEST_PLAN.md), [keputusan](docs/DECISIONS.md).
- [Pelan Fasa 1](docs/PHASE_1_PLAN.md), [audit dan hasil sebenar](docs/ENVIRONMENT.md).
- [Design Fasa 2](docs/PHASE_2_DESIGN.md), [pelan pelaksanaan](docs/PHASE_2_PLAN.md), [konteks produk](PRODUCT.md), [sistem design](DESIGN.md), [prompt/provenance media](docs/design/phase-2-media-provenance.md).

Dokumen ialah draf bantuan teknikal untuk semakan, bukan hasil akademik asal pelajar atau bukti penilaian yang telah disahkan. Pelajar bertanggungjawab pada reka bentuk asal, media/narasi sendiri, progress book sebenar, kebenaran klien/iFYP, ujian pengguna dan pembentangan. Bantuan AI/pembangun dibenarkan menurut pengesahan pengguna dalam chat.

Reka bentuk/pelan Fasa 3 diluluskan dengan "Alright boleh proceed" pada 18 Oktober 2026; lihat [design](docs/PHASE_3_DESIGN.md), [pelan](docs/PHASE_3_PLAN.md) dan [hasil QA](docs/qa/PHASE_3_RESULTS.md). Source dan SQL asal dibackup secara private dalam `.local/backups/phase-3/20261018-140121/`; tiada reset, commit, push atau deployment.

Demo sudah disediakan pada komputer ini. Pada database baharu yang telah dimigrate, seeder pilihan ialah `php artisan db:seed --class=DemoCatalogSeeder`. Ia create-only berdasarkan internal demo_key, tidak menimpa edit atau mencipta pengguna. Jangan jalankan seeder umum `DatabaseSeeder` skeleton yang mencipta Test User. Jangan salin database atau rahsia setempat untuk submission awam.

**Fasa 4 belum diluluskan atau dimulakan.** Izin klien/iFYP, media pelajar dan UAT sebenar masih pending.

## Simpanan kod di GitHub

Repository: [BearSoleh/electric-mobility-store](https://github.com/BearSoleh/electric-mobility-store). Pengguna membenarkan commit dan push keadaan sehingga Fasa 3 pada 18 Oktober 2026; larangan commit/push dalam rekod terdahulu merujuk sesi pembangunan sebelum kebenaran ini. Kelulusan ini tidak memulakan Fasa 4 atau deployment.

Git menyimpan source, migrations, demo seeder, aset konsep sumber dan dokumentasi. `.env`, `.local`, SQL backup, media private yang diupload, runtime storage, vendor/node_modules dan build tidak dimasukkan. Clone repo tidak memulihkan akaun admin atau data MySQL. Pemulihan mesin lain memerlukan setup dependencies/environment serta backup database/media berasingan; jangan reset database sedia ada atau menyalin rahsia ke GitHub.
