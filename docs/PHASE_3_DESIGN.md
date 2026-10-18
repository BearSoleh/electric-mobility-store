# Fasa 3 — katalog dan CRUD kategori/produk

Tarikh: 18 Oktober 2026 (Asia/Kuala_Lumpur).
Status: **DILULUSKAN DAN DIIMPLEMENTASIKAN**. Selepas pengesahan admin siap dan penjelasan gate pelan, pengguna meluluskan design/pelan serta pelaksanaan inline dengan "Alright boleh proceed". Hasil sebenar dan batasan: qa/PHASE_3_RESULTS.md. Fasa 4 belum diluluskan.

Autoriti: EFORGE_FYP_CODEX_MASTER_PROMPT.md, khususnya modul04/08, Seksyen8–11/15–18. Konteks semasa: README.md, PRODUCT.md, DESIGN.md dan docs Fasa2 telah dibaca; master kekal SHA256 asal. Skop ini ialah subsistem baharu (architectural), dilaksanakan sebagai satu fasa dengan increment yang boleh diuji.

## Hasil yang hendak dicapai

Guest/customer dapat mencari, menapis dan membuka produk demo daripada MySQL. Admin dapat mencipta, membaca, mengedit serta memadam kategori kosong atau menyahaktif/mengarkib produk melalui UI yang dilindungi. Kejayaan dibuktikan dengan perubahan sebenar pada DB, ujian akses/validasi, media setempat dan navigasi yang berfungsi pada desktop/telefon.

Kekalkan hero, Outfit, charcoal/forest/cream/lime, English website dan label **Shop**. Tiada rebranding atau template. EFORGE belum klien disahkan; semua rekod awal dan harga/stok ialah data sintetik berlabel DEMO. Tiada cart, checkout, orders, pelanggan admin read-only, contact, video, import/scraper, transaksi, deployment atau perubahan auth di luar integrasi navigation.

## Pendekatan yang dipertimbangkan

| Pilihan | Kesan |
|---|---|
| **Katalog + CRUD Blade tersuai berperingkat (dicadangkan)** | Sambung Laravel/session/UI sedia ada; schema → CRUD → storefront → QA. Tiada dependency produk baharu. Paling sesuai untuk demonstrasi dan penerangan FYP |
| CRUD dahulu, katalog pada fasa lain | Increment lebih kecil tetapi pengguna belum dapat membuktikan browse-to-detail pada Fasa3 |
| Admin package atau SPA berasingan | Menambah dependency, dua pola UI dan beban pembelajaran; tidak diperlukan untuk skop ini |

Cadangan menggunakan satu pelan dengan empat task berurutan. Pelaksanaan terus dalam chat yang sama dicadangkan, dengan semakan kod/visual pada akhir. Tiada worktree, commit atau push.

## Schema tambahan sahaja

Tiga migration baharu; migrations/users sedia ada tidak diubah atau di-reset. FK/InnoDB dan unique indexes melindungi integriti. Nama table/kolum berikut ialah kontrak pelan:

| Jadual | Kolum dan peraturan |
|---|---|
| categories | id, name varchar100, slug varchar120 unique, description text nullable, is_active boolean defaulttrue, demo_key varchar64 nullable unique (internal), timestamps |
| products | id, category_id FK restrict delete, name varchar160, slug varchar180 unique, brand varchar100 nullable, sku varchar64 nullable unique, short_description varchar300 nullable, description text, price decimal(12,2), compare_at_price decimal(12,2) nullable, stock_quantity unsigned integer, sale_status varchar20 defaultstandard, is_featured defaultfalse, is_active defaultfalse, is_demo defaulttrue, demo_key varchar64 nullable unique (internal), main_image_path nullable, timestamps, deleted_at |
| product_images | id, product_id FK restrict delete, image_path, alt_text varchar160, sort_order unsigned smallint, timestamps |

Hubungan Category hasMany Product; Product belongsTo Category dan hasMany ProductImage. Produk menggunakan SoftDeletes. Main image disimpan pada products; maksimum dua gambar galeri tambahan di product_images. Indeks category_id/is_active/is_featured. Tiada phone/users/order migration.

Harga mesti string decimal biasa dengan maksimum dua tempat perpuluhan, julat0–9,999,999.99; stock integer0–1,000,000. Compare-at, jika ada, wajib lebih besar daripada price. Simpan decimal string, banding/format melalui integer sen; tiada aritmetik wang float. Mata wang MYR, contoh `RM 1,200.00`.

Preorder kekal tidak tersedia: sale_status hanya menerima standard. Video/specifications/source_url/editor JSON belum diperlukan tanpa dataset berizin; boleh ditambah secara additive apabila kandungan sah tiba. is_demo dipaksa true oleh penulisan Fasa3 selagi status klien/data belum berubah; tiada suis untuk menyembunyikan label demo dalam borang.

## Visibility, pemadaman dan ketekalan

- Public hanya melihat produk bukan trashed dengan is_active=true DAN kategori is_active=true. Produk stok0 kekal boleh dibaca dengan label Out of stock; tiada tindakan pembelian.
- URL produk/kategori inactive, trashed atau tidak wujud memberi404. Admin melihat inactive dalam workspace sahaja. URL slug stabil selepas nama diedit kecuali admin mengedit slug secara eksplisit; slug lama404, tiada redirect history dalam fasa ini.
- Category kosong boleh dipadam selepas confirmation. Category dengan produk, termasuk produk archived, ditolak dengan mesej untuk reassign dahulu; FK restrict turut melindungi concurrent insert. Menyahaktif kategori menyembunyikan produknya tanpa menukar flag aktif setiap produk; borang menerangkan kesan ini.
- Produk mempunyai tindakan Deactivate (boleh diaktifkan semula) dan Archive (soft delete, selepas confirmation). Tiada hard-delete produk, bulk-delete, restore-archive UI atau pemadaman akaun. Listing admin memisahkan active/inactive; archived tidak dipaparkan dalam listing operasi.
- Tiada data aplikasi sebenar dipadam oleh agent untuk QA. Semua test/QA yang menulis menggunakan schema ujian dan fixtures milik tugas sahaja.

## Borang, carian dan keselamatan

Name/category/description/price/stock required; description plain text maksimum10,000 aksara. Optional short description/brand/SKU mengikut had schema; SKU trim+uppercase, nilai kosong menjadi null. Slug lowercase berformat `a-z0-9` dan hyphen, unik; kosong ketika create dijana daripada nama, jika collision beri ralat field yang boleh dibetulkan. Update unique mengabaikan rekod sendiri sahaja; constraint race dipetakan kepada ralat sesuai tanpa write separa.

Semua resource admin berada dalam auth+admin middleware dan polisi role; setiap GET/write/URL langsung diuji. Form Requests hanya menggunakan allowlist validated fields; checkbox false dihantar secara jelas. CSRF/POST-PATCH-DELETE, escaped Blade, confirmation, success/error messages serta retained old input digunakan. Tiada perubahan password/login diperlukan.

Katalog menerima q stringtrim max100, category slug aktif, sort salah satu newest/price_asc/price_desc, page integer>=1. Query carian pada name/brand/SKU, dengan binding dan literal `%`/`_` di-escape. Sort dipetakan kepada kolum tetap; tie-break id. Filter digabung AND, pagination12 dan mengekalkan query valid. Query array/invalid ditolak dengan error dan redirect ke URL listing yang sama tanpa query, mengelakkan redirect loop. Category slug pada route yang tidak sah404. Admin listing pagination15, search q max100, status active/inactive/all dan category id sah; sort tetap newest.

## Media setempat dan had Windows/PHP

Audit: fileinfo tersedia; upload_max_filesize2M, post_max_size8M, GD tiada. Had setiap fail2,048KiB; maksimum main+dua galeri (tiga fail, sekitar6MiB), JPEG/PNG/WebP sebenar sahaja, dimensi1–6,000px. Tolak SVG/GIF/skrip, extension/MIME menyamar, fail oversize dan galeri melebihi had. Ujian menggunakan fixture binary sebenar/createWithContent, bukan fake()->image() yang memerlukan GD. Tiada image resize/processor/package baharu diperlukan.

Disk `catalog` baharu berakar `storage/app/private/catalog`; generated filenames/path `products/{id}/{uuid}.{ext}`, bukan nama/path request. Controller media menggunakan ID produk dan ID galeri yang benar-benar milik produk itu; tidak menerima raw path. Public media memerlukan visibility produk; admin boleh melihat media inactive. Fail hilang memberi404 dan UI fallback setempat; tiada file traversal atau script execution. Route controller mengelakkan keperluan symlink/Windows Developer Mode. Hanya image binary dengan Content-Type sebenar dan X-Content-Type-Options:nosniff dihidangkan.

Create/update DB transactional, dengan pampasan fail baharu jika write gagal. Replacement tidak menimpa fail lama. Fail lama yang tidak lagi dirujuk disimpan private untuk pemulihan, bukan dipadam automatik; archived product mengekalkan media. Cleanup storage bukan skop ini. Field gallery removal hanya menerima ID kepunyaan produk dan mengeluarkan pautan DB selepas confirmation borang; fail sumber kekal.

## Data demo dan akaun admin

Empat kategori awal kekal berasingan: Electric Bicycle, Electric Bike, Electric Scooter, Electric Motorcycle. Satu produk sintetik per kategori dicadangkan:

| Nama | SKU | Demo price | Demo stock |
|---|---|---|---|
| DEMO City Bicycle | DEMO-BICYCLE-001 | RM1,200.00 | 8 |
| DEMO Compact Electric Bike | DEMO-BIKE-001 | RM1,800.00 | 5 |
| DEMO Urban Scooter | DEMO-SCOOTER-001 | RM900.00 | 0 |
| DEMO Electric Motorcycle | DEMO-MOTORCYCLE-001 | RM4,500.00 | 3 |

Ini nilai ujian rekaan sahaja; tiada specs/range/road-legality/perniagaan didakwa. Gunakan semula cutout konsep Fasa2 secara salinan ke storage, dengan attribution/provenance sedia ada. Notis listing/detail menyatakan prices/availability are fictional demo data; badge DEMO pada setiap card. Compare-at kosong; tiada promosi/testimoni palsu.

Seeder mencipta keempat-empat kategori sebagai aktif dan keempat-empat produk sebagai active+featured supaya browse/home boleh didemonstrasikan, termasuk scooter stock0. Ini berbeza daripada default borang produk baharu yang inactive. Record sedia ada tidak diaktifkan semula oleh seeder.

Seeder khusus DemoCatalogSeeder dipanggil eksplisit sahaja selepas migrations/approval. Tidak menggunakan DatabaseSeeder skeleton yang kini mencipta Test User; tidak mencipta users/admin. demo_key ialah identiti seed yang stabil dan tidak boleh dihantar borang: kategori bicycle/bike/scooter/motorcycle dan produk bicycle-001/bike-001/scooter-001/motorcycle-001. Seeder mencari key dahulu (termasuk produk archived), maka edit slug/SKU/name tidak mencipta semula produk. Idempotent create-only: rekod sedia ada tidak diubah, dipromote, diaktifkan semula atau ditimpa. Slug/SKU yang berkonflik pada rekod tanpa key yang sesuai dilaporkan dan rekod berkaitan dilangkau, bukan digabung senyap. Running twice mesti tidak menambah pendua atau mengembalikan edit pengguna kepada nilai asal.

Admin sebenar dibuat oleh pengguna melalui `php artisan app:create-admin` dalam terminal interaktif. Password tidak masuk chat/argumen/log/repo, minimum8 aksara/maksimum72bait. Pengguna mengesahkan admin siap; sebelum implementasi users1/admin1. Perbandingan akhir dengan SQL backup mengesahkan row users asal tidak berubah.

## Reka bentuk skrin yang diluluskan

### Shop `/shop` dan kategori `/shop/category/{slug}` — Operate

```text
HEADER FASA2: Electric Mobility | Shop(active) | About | account/sign in
Shop electric mobility.           notis academic/demo ringkas
[Search name/brand/SKU...] [Category v] [Sort v] [Apply] [Clear filters]
12 results / category title
  [image contain]   [image contain]   [image contain]
  DEMO              DEMO              DEMO
  Name              Name              Name
  Demo price · RM…  Demo price · RM…  Demo price · RM…
  In stock          Out of stock      In stock
  View details →    View details →    View details →
Pagination (query kekal) / empty state + Clear filters
FOOTER FASA2
```

Tiga lajur desktop1280, dua tablet768, satu telefon360 supaya nama/harga/status terbaca. Toolbar menjadi stack pada telefon; guna input/select native, label jelas. Tiada Add to cart, quantity selector, buy atau CTA mati. Image linked yang lengkap dan name menjadi pautan details, bukan nested interactive controls. Empty message menerangkan langkah seterusnya.

### Product `/products/{slug}` — Operate/Read

Breadcrumb Home / Shop / Category / Name → dua lajur imej besar contain dan maklumat (DEMO, nama, category/brand/SKU jika ada, demo price, compare-at jika valid, availability, short description). Bawah: description plain text dan galeri maksimumdua. Pada telefon imej diikuti maklumat; tiada sticky purchase panel. Notis "Academic demo. Prices and availability are fictional; ordering is not available." Pautan Back to shop mengekalkan kategori; tiada janji spesifikasi/video kosong.

### Admin workspace `/admin` — Operate

Header shared + subnav Overview | Categories | Products | View storefront. Tajuk Administrator workspace, ringkasan kategori dan produk active/inactive daripada DB sebenar, pautan Manage categories/Manage products. Tiada angka orders/revenue/pelanggan kerana modul itu belum tersedia.

### Admin categories — index/create/show/edit

`/admin/categories`: heading+Add category, search/status, table Name / Slug / Status / Products / View / Edit. Show membaca semua field serta bilangan produk; Edit/Create guna Name, Slug, Description, Active. Delete hanya pada halaman show dengan panel confirmation bernama kategori; kategori berproduk menerangkan sebab ditolak. Mobile table beralih kepada senarai rekod berlabel, tindakan kekal jelas.

### Admin products — index/create/show/edit

`/admin/products`: heading+Add product, search/category/status, table thumbnail/name/category/demo price/stock/status/View/Edit. Show ialah bacaan admin termasuk inactive dan media; Create/Edit borang disusun kepada Details → Pricing & stock → Images → Visibility. Desktop dua lajur hanya untuk kumpulan ringkas, mobile satu lajur; labels/errors seragam Fasa2. Save product dan Cancel ialah tindakan nyata. Deactivate/Archive berada pada show/edit dengan akibat dan confirmation; tiada bulk actions.

### Home dan navigasi

Hero/palet/wordmark tidak berubah. Header/footer/hero CTA **Shop** menuju route `/shop` sebenar setelah tersedia. Section id=shop dikekalkan untuk pautan lama; empat tile memaut ke category DB aktif. Kategori inactive tidak diberi link public. Tambah Featured demo products maksimum4 daripada DB aktif dan is_featured, sembunyikan seksyen jika kosong. About/account/admin copy dikemas kini setakat fungsi yang benar-benar siap. Error404 tersuai mempunyai Back to shop/Home; validation/session feedback boleh digunakan dengan keyboard.

## Kriteria penerimaan dan ujian

1. Baseline34/182 masih lulus; tests home/link boleh diubah bagi tingkah laku Shop baharu tanpa membuang notis demo atau ujian akses.
2. DB ujian hanya mysql/emobility_fyp_testing dengan guard sedia ada, transaction rollback dan fake disk catalog. Tiada RefreshDatabase/migrate:fresh.
3. CRUD kategori/produk positif+negatif; duplicate/race constraints, slug/SKU, price decimals, compare-at, negative/fractional stock, inactive categories, foreign gallery IDs, forbidden role dan confirmed archive.
4. Visibility pada listing/category/detail/media/home termasuk inactive/archived; search/filter/sort/pagination/empty/invalid query; safe escape script text; RM formatting tanpa float.
5. Media sah/tidak sah/missing, replacement tanpa menindih fail lama, rollback DB/write failure dan gallery ownership/max limits.
6. Seeder dua kali, modified existing demo kekal, conflicting existing records tidak ditimpa; users/admin tidak berubah.
7. Build/Pint/platform/PHP syntax, HTTP/private files/CSRF dan browser360/768/1280. Browser CRUD sintetik pada DB ujian berasingan; admin sebenar pengguna tidak dipakai sebagai fixture. Screenshot sebenar, semakan kod dan visual, batasan browser direkod.

## Gate dan self-review

Schema, wireframe, visibility, media lifecycle, demo dataset dan anti-goals dipetakan kepada PHASE_3_PLAN.md. Kelulusan diperoleh sebelum Task1–4. Tiga migrations additive dan seeder eksplisit telah dijalankan selepas ujian hijau/backup. Code review menemui isu form/submit/nullable gallery yang dibaiki dengan regression; visual review menemui overflow file input yang dibaiki dan bounded recheck diluluskan. Tiada cart/checkout/orders atau scope fasa seterusnya.

Ruling pelaksanaan: kategori dengan archived child kekal dilindungi FK. Tiada restore/reassign archived UI; guna deactivate untuk rekod yang masih mahu diurus. Fail media lama private dikekalkan, cleanup ditangguh. Ujian parallel concurrency sebenar, browser upload chooser dan UAT penuh tidak didakwa PASS; lihat laporan QA.
