# Pelan ujian

Kemas kini 28 Disember 2026 — [Katalog dan ujian](qa/CATALOG.md) · [Persediaan UAT](UAT.md). Catatan bertarikh sebelum ini ialah rekod sejarah.

Dikemas kini 2 November 2026. Hasil semasa dalam qa/PHASE_5_RESULTS.md: suite akhir **112 tests/1122 assertions PASS**, dengan 3 browser tests navigasi PASS berasingan selepas penutupan dua minor. Sejarah dalam ENVIRONMENT.md dan qa/PHASE_4_RESULTS.md. NOT_RUN/BLOCKED bukan PASS. MySQL emobility_fyp_testing sahaja, guard sebelum query; fixtures dirollback kecuali owned committed fixtures dengan cleanup tepat. Jangan jalankan suite/browser fixtures secara selari pada schema sama.

| ID | Senario positif / negatif | Fasa | Status |
|---|---|---|---|
| SETUP01 | PHP/extensions dan dependency platform checks | 1 | PASS; lihat ENVIRONMENT.md |
| SETUP02 | GET / 200, nama demo, notis akademik; tiada jenama klien | 1 | PASS; HomeTest + HTTP/browser |
| SETUP03 | Vite build menghasilkan CSS/JS dan manifest | 1 | PASS; asset HTTP 200 |
| SETUP04 | Sambungan MySQL dan migrations asas pada DB baharu | 1 | PASS; 3 migrations, 9 jadual standard |
| SETUP05 | Inherited DB_URL tidak mengatasi database ujian | 1 | PASS; uji env dummy, tiada sambungan DB |
| AUTH01 | Register/login/logout; validation dan session regeneration | 2 | PASS; Feature + browser QA sintetik, termasuk throttling, password byte limit, remember restore/logout invalidation |
| AUTH02 | Guest/customer ditolak dari admin; admin dibenarkan | 2 | PASS; Feature + browser customer403/admin200; role injection dan CLI duplicate/invalid diuji |
| AUTH03 | Pengguna tidak membaca order orang lain | 4 | PASS OrderAccessTest/CheckoutTest foreign404; profile editing belum dibina/diuji |
| CRUD01 | Admin create/read/update/delete kategori kosong; block kategori berproduk | 3 | PASS AdminCategoryTest/CatalogModelTest + browser sintetik |
| CRUD02 | CRUD/deactivate/archive produk; slug/SKU unik, harga/stok tidak negatif | 3 | PASS AdminProductTest/AdminFormRenderingTest + browser sintetik |
| CRUD03 | Upload sah diterima; jenis/saiz tidak sah ditolak | 3/5 | PASS ProductMediaTest binary JPEG/PNG/WebP; Fasa5 file chooser browser JPEG → save → private image PASS. Semua jenis/keadaan browser tidak didakwa diuji |
| CAT01 | Produk aktif sahaja; inactive/unknown tidak boleh dibuka | 3 | PASS CatalogBrowsingTest/CatalogModelTest/ProductMediaTest |
| CAT02 | Carian/penapis/sort/pagination dan hasil kosong | 3 | PASS CatalogBrowsingTest; browser carian Urban satu hasil, bukan semua kombinasi |
| CART01 | Add/update/remove; duplicate, invalid/missing/inactive, stok rendah, cap/expiry | 4 | PASS CartTest/SessionCartStateTest; browser add+login preserves; HttpKernel same/different sessions/timeout |
| ORD01 | Auth/customer checkout; satu order dan snapshots/totals tepat | 4 | PASS CheckoutAuthTest/CheckoutTest/OrderModelTest/MoneyTest; browser flow sintetik |
| ORD02 | Stok/harga/kategori berubah; tiada order separa atau stok negatif | 4 | PASS CheckoutTest + CheckoutConcurrencyTest locking read/laststock/atomicrollback; money besar dan fee change |
| ORD03 | Duplicate key, lost response retry dan dua request sebenar | 4 | PASS CheckoutTest same/different details409/new cart preserved; independentprocess samekey/laststock; long checkout vs cart mutation |
| ORD04 | Confirmation/history/detail hanya customer pemilik | 4 | PASS OrderAccessTest/CheckoutTest foreign404/admin403; history filter15/page; browser confirmation refresh/history |
| ORD05 | Transisi order sahaja; payment kekalunpaid/demo | 4 | PASS AdminOrderTest allowed/disallowed/stale/confirmation; browser pending→confirmed→processing→completed |
| ORD06 | Cancel restock stok semasa tepat sekali, termasuk concurrent retry | 4 | PASS AdminOrderTest archive/manualedit/ceiling rollback; real doublecancel/cancel-vs-processing; browser cancel+stok verified |
| NAV01 | Semua route/link/button/form yang ditawarkan berfungsi | Setiap modul | Feature tests Fasa1–4 + browser cart/auth/checkout/history/adminstatus; had file chooser Fasa3 kekal |
| SEC01 | CSRF, XSS escaping, invalid input, auth/contact rate limit | Setiap modul | Auth Fasa 2 PASS: escaped identity, invalid input/rate limit/role/session tests; HTTP POST register tanpa CSRF419. Contact belum dibina |
| SEC02 | .env tidak tracked/terhidang; tiada rahsia atau PII dalam fixture | Setiap fasa | PASS Fasa 2: Git ignore, private HTTP404, fixtures sintetik sahaja |
| UI01 | 360px telefon, 768px tablet, 1280px desktop; tiada overflow | Setiap UI | Fasa5:53 pemeriksaan paparan/keadaan tanpa overflow ditemui; nav JS-on/off pada3lebar PASS. Screenshot dan batasan dalam qa/PHASE_5_RESULTS.md; bukan semua peranti |
| UI02 | Keyboard/focus, label/error, kontras, reduced motion | Setiap UI | Fasa5 skip link/Escape/focus/error/native submit tanpaJS PASS, input label probe PASS pada sampel. Kontras/reduced-motion kekal buktiFasa2/source; bukan audit accessibility penuh |
| UI03 | Tajuk panjang, missing image, slow assets, empty/error state | 3/5 | Fasa5 long title/email layout probes, imej404 fallback, kelewatan imej700ms dan empty/error samples diperiksa; bukan semua jenis network failure |
| MEDIA01 | Video berizin dimainkan dengan controls/caption/fallback | Kemudian | PENDING aset |

Arahan setelah aplikasi tersedia: `php artisan test`, `npm.cmd run build`, `composer check-platform-reqs`, `vendor/bin/pint --test`, `php artisan route:list`. Semak HTTP sebenar juga; ujian Feature tidak membuktikan browser berjaya memuatkan asset.

Ujian checkout/inventory mesti menggunakan MySQL/InnoDB; SQLite tidak membuktikan row locking atau concurrency MySQL. DB ujian berasingan dan sintetik; jangan guna DB yang mengandungi data sebenar atau migrate:fresh tanpa kelulusan.

Pelajar menambah bukti UAT sendiri: tarikh sebenar, build/commit diuji, input, expected/actual, PASS/FAIL, screenshot sebenar, pelayar/viewport, pelaksana dan rujukan requirement. Jangan menulis ujian belum dijalankan sebagai lulus.

Fasa4: input malformed/quote expiry/cart nonce-version/totals tamper/privacy safe SQL log/order ownership/status matrix/atomic failure mempunyai Feature tests. Concurrency12/108 menggunakan PHP processes bebas, MySQL row locks dan barriers; session tests melalui HttpKernel/file handler sebenar termasuk wait503, formerlease2s dilepasi checkout sambil cart add menunggu, serta ownerprocessdeath. Full suite112/1122 selepas pembetulan.

Batasan Fasa4 ditambah bukti Fasa5 pada 2 November 2026: navigasi tanpaJS dan customer journey dengan submit keyboard native telah PASS; pointer automation checkout tanpaJS masih mempunyai had smooth-scroll. Kelewatan imej700ms diperiksa, bukan audit seluruh slow-network. Firefox/peranti fizikal, full accessibility/contrast dan concurrent authentication old/new session IDs kekal NOT_VERIFIED. Shipping hotreload/multi-host/realpayment bukan skop. Lihat qa/PHASE_5_RESULTS.md untuk hasil semasa dan qa/PHASE_4_RESULTS.md untuk sejarah.

## Regression browser Fasa 5

Ujian tests/Browser/navigation.cjs memerlukan Playwright tersedia kepada Node dan server QA loopback pada port8001 dengan database ujian. Dalam runtime Codex komputer ini, NODE_PATH boleh menunjuk C:/Users/USER/.cache/codex-runtimes/codex-primary-runtime/dependencies/node/node_modules, kemudian jalankan node --test tests/Browser/navigation.cjs. Tiada pakej baharu dipasang ke projek. QA_BASE_URL pilihan mesti menggunakan host127.0.0.1. Pastikan Playwright/Chrome yang sesuai tersedia pada mesin lain; ujian ini tidak memasang browser secara automatik.

Suite PHP akhir 2 November: 112 tests/1122 assertions PASS; 3 browser tests tambahan PASS pada 360/540/541/768/1280, dikira berasingan. Guard overlap juga diuji terhadap mutation yang sengaja menindih kandungan. MEDIA01 kekal PENDING. Jangan jalankan browser writes atau fixture bersama suite DB pada schema sama.
