# Pelan ujian

Dikemas kini 18 Oktober 2026. Hasil sebenar direkod dalam ENVIRONMENT.md dan qa/PHASE_3_RESULTS.md; suite Fasa 3 **66 tests/494 assertions PASS**. NOT_RUN/BLOCKED tidak boleh dianggap PASS. Fixtures sintetik menggunakan MySQL emobility_fyp_testing dan transaction rollback dengan guard.

| ID | Senario positif / negatif | Fasa | Status |
|---|---|---|---|
| SETUP01 | PHP/extensions dan dependency platform checks | 1 | PASS; lihat ENVIRONMENT.md |
| SETUP02 | GET / 200, nama demo, notis akademik; tiada jenama klien | 1 | PASS; HomeTest + HTTP/browser |
| SETUP03 | Vite build menghasilkan CSS/JS dan manifest | 1 | PASS; asset HTTP 200 |
| SETUP04 | Sambungan MySQL dan migrations asas pada DB baharu | 1 | PASS; 3 migrations, 9 jadual standard |
| SETUP05 | Inherited DB_URL tidak mengatasi database ujian | 1 | PASS; uji env dummy, tiada sambungan DB |
| AUTH01 | Register/login/logout; validation dan session regeneration | 2 | PASS; Feature + browser QA sintetik, termasuk throttling, password byte limit, remember restore/logout invalidation |
| AUTH02 | Guest/customer ditolak dari admin; admin dibenarkan | 2 | PASS; Feature + browser customer403/admin200; role injection dan CLI duplicate/invalid diuji |
| AUTH03 | Pengguna tidak boleh mengubah profil atau membaca order orang lain | Kemudian | NOT_RUN |
| CRUD01 | Admin create/read/update/delete kategori kosong; block kategori berproduk | 3 | PASS AdminCategoryTest/CatalogModelTest + browser sintetik |
| CRUD02 | CRUD/deactivate/archive produk; slug/SKU unik, harga/stok tidak negatif | 3 | PASS AdminProductTest/AdminFormRenderingTest + browser sintetik |
| CRUD03 | Upload sah diterima; jenis/saiz tidak sah ditolak | 3 | PASS ProductMediaTest binary JPEG/PNG/WebP, ownership/limits/compensation; file chooser browser NOT_VERIFIED |
| CAT01 | Produk aktif sahaja; inactive/unknown tidak boleh dibuka | 3 | PASS CatalogBrowsingTest/CatalogModelTest/ProductMediaTest |
| CAT02 | Carian/penapis/sort/pagination dan hasil kosong | 3 | PASS CatalogBrowsingTest; browser carian Urban satu hasil, bukan semua kombinasi |
| CART01 | Add/update/remove; duplicate, 0/negatif, missing/inactive, stok rendah | Kemudian | NOT_RUN |
| ORD01 | Checkout memerlukan auth; satu order dan snapshot harga tepat | Kemudian | NOT_RUN |
| ORD02 | Stok tidak cukup/harga berubah; tiada order separa atau stok negatif | Kemudian | NOT_RUN |
| ORD03 | Double-click dan dua permintaan serentak tidak menghasilkan duplicate | Kemudian | NOT_RUN |
| ORD04 | Confirmation/history/detail hanya pemilik | Kemudian | NOT_RUN |
| ORD05 | Hanya transisi order yang dibenarkan; tiada bayaran sebenar dipalsukan | Kemudian | NOT_RUN |
| ORD06 | Cancellation mengembalikan stok tepat sekali, termasuk concurrent retry | Kemudian | NOT_RUN |
| NAV01 | Semua route/link/button/form yang ditawarkan berfungsi | Setiap modul | Feature tests Fasa 3 + browser Shop/detail/admin CRUD; had file chooser di atas |
| SEC01 | CSRF, XSS escaping, invalid input, auth/contact rate limit | Setiap modul | Auth Fasa 2 PASS: escaped identity, invalid input/rate limit/role/session tests; HTTP POST register tanpa CSRF419. Contact belum dibina |
| SEC02 | .env tidak tracked/terhidang; tiada rahsia atau PII dalam fixture | Setiap fasa | PASS Fasa 2: Git ignore, private HTTP404, fixtures sintetik sahaja |
| UI01 | 360px telefon, 768px tablet, 1280px desktop; tiada overflow | Setiap UI | PASS bagi skrin diperiksa Fasa 2/3 selepas pembetulan mobile file input; bounded independent visual recheck ship; Firefox/peranti fizikal belum |
| UI02 | Keyboard/focus, label/error, kontras, reduced motion | Setiap UI | Menu Escape/focus, password toggle/error, contrast border dan reduced-motion CSS disemak; bukan audit accessibility penuh |
| UI03 | Tajuk panjang, missing image, slow assets, empty/error state | 3 | Validation/empty/missing media fallback diuji Feature; error/retained input browser; slow assets/full visual matrix NOT_RUN |
| MEDIA01 | Video berizin dimainkan dengan controls/caption/fallback | Kemudian | PENDING aset |

Arahan setelah aplikasi tersedia: `php artisan test`, `npm.cmd run build`, `composer check-platform-reqs`, `vendor/bin/pint --test`, `php artisan route:list`. Semak HTTP sebenar juga; ujian Feature tidak membuktikan browser berjaya memuatkan asset.

Ujian checkout/inventory mesti menggunakan MySQL/InnoDB; SQLite tidak membuktikan row locking atau concurrency MySQL. DB ujian berasingan dan sintetik; jangan guna DB yang mengandungi data sebenar atau migrate:fresh tanpa kelulusan.

Pelajar menambah bukti UAT sendiri: tarikh sebenar, build/commit diuji, input, expected/actual, PASS/FAIL, screenshot sebenar, pelayar/viewport, pelaksana dan rujukan requirement. Jangan menulis ujian belum dijalankan sebagai lulus.
