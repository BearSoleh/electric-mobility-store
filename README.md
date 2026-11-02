# Electric Mobility Store — Academic Demo

Prototaip FYP individu berasaskan Laravel, Blade tersuai, Tailwind/Vite dan MySQL. Spesifikasi induk: [EFORGE_FYP_CODEX_MASTER_PROMPT.md](EFORGE_FYP_CODEX_MASTER_PROMPT.md).

**Skop semasa: Fasa 4 siap teknikal; QA dan kemasan Fasa 5 siap dalam skop diperiksa pada 2 November 2026.** Website English dengan **Shop**, katalog/CRUD admin, session cart, checkout akademik, sejarah pesanan sendiri dan pengurusan status pesanan admin. Home/About, authentication dan design Fasa 2/3 dikekalkan. Empat kategori/produk sintetik berlabel DEMO tersedia. Harga/stok rekaan; semua pesanan unpaid/demo tanpa pembayaran atau penghantaran sebenar. EFORGE masih calon klien. Video berizin kekal pending; Fasa 5 penuh belum selesai. Lihat [bukti dan batasan QA Fasa 5](docs/qa/PHASE_5_RESULTS.md).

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

Suite semasa: **112 tests, 1,122 assertions PASS**. Ujian DB memakai MySQL `emobility_fyp_testing` dengan guard/env+server override serta `DB_URL` kosong. Kebanyakan fixtures dirollback; 12 ujian proses serentak menggunakan fixtures committed milik run dan cleanup IDs tepat kerana connection berasingan mesti melihat data sama. Jangan jalankan suite serentak dengan browser QA atau suite lain pada schema ini. DB aplikasi `emobility_fyp` tidak digunakan sebagai fixture; jangan reset atau gunakan `migrate:fresh`/`RefreshDatabase`.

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

Arahan ini untuk terminal baharu tanpa override DB terdahulu. Jangan reset database yang sudah mengandungi data. Browser QA menggunakan server sementara pada DB ujian dan fixture sintetik yang telah dibersihkan; akaun sebenar tidak digunakan. MySQL locking/inventory dan session overlap telah dibuktikan12 kes proses sebenar Fasa4.

## Dokumentasi dan sumbangan pelajar

- [Keperluan](docs/REQUIREMENTS.md), [seni bina](docs/ARCHITECTURE.md), [schema/ERD](docs/DATABASE_SCHEMA.md).
- [Sitemap/wireframe](docs/SITEMAP.md), [aliran pengguna](docs/USER_FLOWS.md), [pelan pembangunan](docs/DEVELOPMENT_PLAN.md).
- [Rujukan produk](docs/PRODUCT_REFERENCE.md), [checklist pelajar/klien](docs/STUDENT_AND_CLIENT_CHECKLIST.md), [pelan ujian](docs/TEST_PLAN.md), [keputusan](docs/DECISIONS.md).
- [Pelan Fasa 1](docs/PHASE_1_PLAN.md), [audit dan hasil sebenar](docs/ENVIRONMENT.md).
- [Design Fasa 2](docs/PHASE_2_DESIGN.md), [pelan pelaksanaan](docs/PHASE_2_PLAN.md), [konteks produk](PRODUCT.md), [sistem design](DESIGN.md), [prompt/provenance media](docs/design/phase-2-media-provenance.md).

Dokumen ialah draf bantuan teknikal untuk semakan, bukan hasil akademik asal pelajar atau bukti penilaian yang telah disahkan. Pelajar bertanggungjawab pada reka bentuk asal, media/narasi sendiri, progress book sebenar, kebenaran klien/iFYP, ujian pengguna dan pembentangan. Bantuan AI/pembangun dibenarkan menurut pengesahan pengguna dalam chat.

Reka bentuk/pelan Fasa 3 diluluskan dengan "Alright boleh proceed" pada 18 Oktober 2026; lihat [design](docs/PHASE_3_DESIGN.md), [pelan](docs/PHASE_3_PLAN.md) dan [hasil QA](docs/qa/PHASE_3_RESULTS.md). Source dan SQL asal dibackup secara private dalam `.local/backups/phase-3/20261018-140121/`; tiada reset, commit, push atau deployment.

Demo sudah disediakan pada komputer ini. Pada database baharu yang telah dimigrate, seeder pilihan ialah `php artisan db:seed --class=DemoCatalogSeeder`. Ia create-only berdasarkan internal demo_key, tidak menimpa edit atau mencipta pengguna. Jangan jalankan seeder umum `DatabaseSeeder` skeleton yang mencipta Test User. Jangan salin database atau rahsia setempat untuk submission awam.

Fasa 4 diluluskan dengan "Alright proceed" dan dilaksanakan inline. Lihat [reka bentuk](docs/PHASE_4_DESIGN.md), [pelan](docs/PHASE_4_PLAN.md) dan [hasil QA serta batasan](docs/qa/PHASE_4_RESULTS.md). Backup source+SQL private sebelum perubahan ada dalam `.local/backups/phase-4/20261018-221821/`. Dua migration additive telah dijalankan pada database ujian dahulu, kemudian aplikasi; 9 migrations/14 jadual setiap schema. Akaun admin dan katalog asal kekal. Izin klien/iFYP, media pelajar dan UAT sebenar masih pending.

## Cuba demo Fasa 4

1. Buka [Shop](http://127.0.0.1:8000/shop), pilih produk In stock, tentukan quantity dan Add to cart. [Cart](http://127.0.0.1:8000/cart) menyokong Update/Remove; maksimum20 jenis dan99 unit setiap produk, tertakluk stok. Sesi idle120 minit; logout mengosongkan cart.
2. Sign in/register sebagai **customer** untuk checkout. Cart dikekalkan selepas authentication. Masukkan butiran demo Malaysia dan acknowledgement, kemudian Place demo order. Semakan harga/stok dilakukan server; review sah20 minit. Shipping demo defaultRM0 melalui `DEMO_SHIPPING_FEE` dalam konfigurasi setempat.
3. Lihat confirmation dan My account → My Orders. Pesanan sendiri sahaja boleh dibaca. Retry key yang berjaya dengan butiran sama memulangkan pesanan asal; refresh confirmation tidak membuat pesanan baharu.
4. Sign in sebagai admin pada [Admin Orders](http://127.0.0.1:8000/admin/orders). Admin tidak boleh checkout sebagai customer. Pilih transisi yang ditawarkan dan tandakan confirmation bernama pesanan.

Pending payment → Confirmed/Cancelled; Confirmed → Processing/Cancelled; Processing → Completed. Completed/Cancelled terminal. Cancel memulangkan stok kepada nilai semasa sekali sahaja, termasuk produk archived. Payment **sentiasa unpaid/manual_demo**. Pending stock tidak luput automatik; admin perlu cancel pesanan demo yang tidak diteruskan. Tiada gateway, bank/QR, email, receipt, shipping API atau checkout sebenar.

Session blocking menggunakan OS file lock pada host/fail sistem setempat yang sama sehingga session disimpan, dengan masa menunggu10 saat dan respons503/Retry-After. Fail lock private stabil tidak dipadam ketika request mungkin masih berjalan. Multi-host/multithreaded deployment memerlukan reka bentuk lock dan ujian baharu; tiada deployment diluluskan.

## Simpanan kod di GitHub

Repository: [BearSoleh/electric-mobility-store](https://github.com/BearSoleh/electric-mobility-store), branch `setup/phase-1`. Simpanan awal sehingga Fasa3 dibenarkan pada18Oktober2026. Pada2November2026, pengguna membenarkan pembaikan dua minor Fasa5 serta commit/push perubahan Fasa4/5 untuk kemas kini klien. Larangan commit/push dalam rekod lama ialah status sejarah sebelum kelulusan ini. Video berizin/UAT masih pending; kelulusan simpanan kod tidak meliputi deployment.

Git menyimpan source, migrations, demo seeder, aset konsep sumber dan dokumentasi. `.env`, `.local`, SQL backup, media private yang diupload, runtime storage, vendor/node_modules dan build tidak dimasukkan. Clone repo tidak memulihkan akaun admin atau data MySQL. Pemulihan mesin lain memerlukan setup dependencies/environment serta backup database/media berasingan; jangan reset database sedia ada atau menyalin rahsia ke GitHub.
