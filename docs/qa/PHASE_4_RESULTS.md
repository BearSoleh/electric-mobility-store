# Hasil QA Fasa 4

Pelaksanaan/QA utama18 Oktober2026; penutupan dan pemulihan19 Oktober2026, Asia/Kuala_Lumpur; Windows/PHP8.3.8/Laravel13.37/MySQL8.4.9/Chromium dalam aplikasi. Pengguna "Alright proceed" meluluskan design+plan dan implementasi inline. Ini bukti teknikal pembangunan, bukan UAT/progress book atau hasil akademik asal pelajar.

## Hasil dan bukti

| Pemeriksaan | Hasil sebenar |
|---|---|
| Baseline sebelum Fasa4 | 66 tests/494 assertions PASS |
| Schema/Money | RED missing API/classes→GREEN9/53; full73/531 |
| Cart/session | RED missing service/routes→GREEN7/95; full80/627 |
| Checkout/auth | RED missing routes/role default in-memory→GREEN12/200; full92/827 |
| History/admin status | RED missing routes→GREEN8/187; full100/1014 |
| Concurrency awal | 10 kes proses bebas; full110/1108 PASS |
| Review regression | Lease tamat dan proses mati direproduksi FAIL2/4 assertions→GREEN2/14 selepas OS lock |
| Concurrency akhir | **12 tests/108 assertions PASS**, dua proses sebenar, 13,993ms pada run targeted |
| Full suite selepas fix | **112 tests/1122 assertions PASS**; selepas format/cleanup/pemulihan akhir juga112/1122 PASS,21,900ms |
| Pint/build | Pint penuh membetulkan whitespace lima fail yang masih dilaporkan; recheck PASS. Vite8.3.4 build PASS, CSS37.85kB/JS2.10kB (gzip9.04/0.85kB) |
| PHP syntax/routes | PASS117 fail dan route:list --except-vendor |
| HTTP akhir | Home/Shop/Cart/About/product/CSS/JS200; guestcheckout/history/adminorders302; missingproduct/private.env/.git/.local404; POSTcart tanpaCSRF419. QA8001 tidak aktif; aplikasi8000/MySQL3306 kekal |
| Dependencies | composer validate --no-check-publish dan check-platform-reqs PASS; tiada pakej baharu |
| Schema | Tepat2 migrations additive test dahulu→aplikasi;9 migrations/14 jadual setiap schema |
| Data asal | users1/categories4/products4/product_images0; row hashes dibanding backup private: semua tidak berubah. orders0/items0 aplikasi; tiada QA sebenar |
| Cleanup | Semua fixture browser/race tepat dibersihkan; marker credentials dibuang. Tiada truncate/reset/purge data aplikasi |
| Review kod | Satu review bebas seluruh change; tiada Critical,1 Important lease gap dan1 Minor timestamp. Satu batch fix, regression+fullsuite; tiada code re-review didakwa |
| Review visual | **ship** pada10 captures sampel1280/768/360; satu Minor checkbox class dibaiki. Bounded recheck **resolved; ship at fix scope**, tiada finding berbaki dalam senarai fix itu |
| Design/Git | Master dan DESIGN byte/hash kekal; source/SQL backup private+ledger; tiada commit/push/deploy/Fasa5 |

Guard ujian memaksa APP_ENV=testing, mysql/emobility_fyp_testing serta DB_URL kosong pada env dan server sebelum bootstrap/query. Kebanyakan Feature fixtures outer-rollback. Race/browser fixtures committed hanya pada testDB kosong yang dimiliki, whitelist IDs+children cleanup finally, unknownrecords menolak cleanup. Suite tidak parallel pada schema sama. Tiada kata laluan/admin sebenar digunakan sebagai fixture.

## Liputan automatik

Money/OrderModel, Cart/SessionCartState, CheckoutAuth/Checkout, OrderAccess/AdminOrder dan CheckoutConcurrency, bersama semua baseline Fasa1–3. Meliputi quantity/cap/expiredsession/visibility/unavailable labels; auth return/login/register/logout; strict customer role; exact cents/large totals; immutable snapshots; quote/cart/fee/price/name/SKU/category/expiry recheck; replay samekey/same normalized details vs changed409; lostresponse/cartclear/newcart; atomic failure/logprivacy; foreign404/admin403; statusmatrix/stale/confirmation/idempotentcancel/currentstock/archive/ceiling rollback. Payment flags/user/totals tidak dipercayai daripada request.

12 kes proses sebenar:

1. Stok terakhir1, dua customer→satu order/deduction, stok0.
2. Key/customer/details sama selepas kedua-dua initial read kosong→orderID sama, deduction sekali.
3. Doublecancel→restoration sekali.
4. Confirmed cancel vs processing→satu outcome konsisten, tiada campuranstatus/stok.
5. Harga berubah semasa checkout menunggu product lock→ditolak oleh locking read terkini.
6. Category deactivated semasa menunggu lock→ditolak.
7. GET cart vs add pada cookie sama→serialized, mutation kekal.
8. Dua adds cookie sama→kedua-duanya kekal.
9. Cookie berbeza→tidak menunggu sesama sendiri.
10. Locktimeout sebenar→503 dan Retry-After10.
11. Checkout HttpKernel menunggu product row melepasi lease lama2s, cartadd HttpKernel cookie sama→add kekal menunggu; selepas checkoutcommit hanya cart baharu berisi add, satu order/stokdeduction.
12. Proses pemilik session lock ditamatkan→OS release, request seterusnya berjaya, bukan lock cache tertinggal.

DB::listen/beforeExecuting test-only barriers membuktikan lock attempt/held/wait/release; bukan sekadar request berturutan. Worker menjalankan services produksi atau HttpKernel/StartSession sebenar, tanpa production hook. Private JSONL timestamps/results disimpan .local/logs/phase4-concurrency.jsonl tanpa credentials/addresses/cookies. Dua kegagalan harness awal (nama helper result() bertembung PHPUnit dan PHP serialization berbanding session JSON) dibetulkan pada test harness; tiada workaround aplikasi untuk menutup failure.

## Browser yang dilakukan

Server sementara8001+testDB, customer/admin sintetik sahaja. Guest tambah2unit bicycle→cartRM2400→login→checkout dengan cart kekal. Phone123 ditolak, address/state/postcode05000 dikekalkan dan fokus summary error disahkan. Betulkanphone/acknowledgement→Place→confirmation→refresh→ownhistory/detail. Cart0 selepascommit. Pesanan kedua bike1unitRM1800→admincancel; stok bike kembali5. Bicycle pending→confirmed→processing→completed, stok8→6. Semua paymentsunpaid/demo. Filter cancelled memaparkan pesanan cancelled sahaja.

Selepas batchfix: guestcart/login/checkout diulang pada fixtures baharu, checkbox component/keyboardfocus disemak, pesanan303confirmation memaparkan MYT. Console semakan tiada warn/error. Semakan lebar checkout:360/client349/scroll349,768/client757/scroll757,1280/client1269/scroll1269; admin360/349,768/757. Source forms POST+CSRF, PATCH/DELETE method spoofing; tiada JavaScript fetch diperlukan. Native validasi dan serverfeedback diuji; loading/pageshow diperiksa source/Feature, bukan semua keadaan slowbrowser direkod.

QA router awal memberi200empty kepada static assets kerana returnfalse tidak dipulangkan oleh wrapper; itu helper QA sahaja. Dibetulkan sebelum screenshot akhir/visualreview, aset sebenar200dengan MIME/bytes sah. Captures awal tanpa CSS diasingkan private, bukan bukti design siap. Selepas Codex tertutup, MySQL/server turut berhenti; instance sedia ada dihidupkan semula tanpa initialize/reset, baki fixture dikenal melalui marker dan cleanup tepat berjaya, suite dijalankan semula.

Screenshot actual viewport, bukan fullpage/mockup: [Cart1280](phase-4-cart-desktop-final.jpg), [error1280](phase-4-checkout-error-desktop-final.jpg), [checkout form360](phase-4-checkout-mobile-final.jpg), [checkout summary768](phase-4-checkout-tablet.jpg), [order360](phase-4-order-mobile.jpg), [adminlist1280](phase-4-admin-orders-desktop.jpg), [adminlist768](phase-4-admin-orders-tablet.jpg), [adminstatus360/focus](phase-4-admin-status-mobile.jpg). Fix evidence: [checkbox1280](phase-4-checkout-checkbox-desktop-recheck.jpg), [checkbox360/CTAfocus](phase-4-checkout-checkbox-mobile-recheck.jpg), [confirmationMYT](phase-4-confirmation-desktop-recheck.jpg). Form/summary/status captures termasuk fragmen scroll; tiada dakwaan seluruh halaman disemak.

## Keputusan review, mengikut urutan

1. Folder/branch asal dikekalkan, tanpa worktree/commit/push. Kos: source+private SQL backup dan ledger setempat perlu dikekalkan untuk pemulihan; GitHub masih snapshot Fasa3b73d3cd.
2. User model defaultcustomer ditambah selaras defaultDB bagi model yang baru register/create. Role bukan publicfillable. Kos: default model/schema mesti diselaraskan jika polisi role berubah.
3. Finite cachelease120s diganti OS flock hingga session save, acquisitionwait10s, stable private hashed lockfiles. Regression membuktikan isu asal dan fix termasuk processdeath. Kos: satu host/local filesystem yang menyokong flock, semua PHP request memakai middleware sama; fail lock kosong kekal dan maintenance hanya ketika semua requests berhenti. Multi-host/multithreaded deployment perlu pelan baharu. [PHP flock manual](https://www.php.net/manual/en/function.flock.php) menyokong semantics filehandle; ujian runtime membuktikan kes setempat.
4. Reviewer kod tidak menjalankan browserlayout/accessibility kerana seat visual berasingan: diterima sebagai pemisahan bukti, visualreview+native browser dilakukan parent. Kos: hanya sampel yang dibekalkan, bukan audit semua skrin.
5. Reviewer kod tidak mengulangi tests/DB/migrations/preservation kerana read-only ketika QA fixtures aktif: diterima; parent menjalankan freshsuite/cleanup/audit. Kos: hasil test bukan independent rerun oleh reviewer.
6. Concurrent auth regeneration old/new sessionIDs tidak direproduksi reviewer: **NOT_VERIFIED**, tidak digabung dalam claim same-cookie/cart concurrency. Sequential login/register/logout dan overlap satu sessionID diuji. Kos: tiada jaminan untuk race authentication merentas identiti sesi.
7. Shipping config hotreload dalam request yang sudah berjalan di luar model config perrequest: diterima; perubahan fee antara review dan submit diuji. Kos: request sedang berjalan menggunakan loadedconfig.
8. Multi-host, realpayment/delivery/profile/customer-directory/Fasa5 ditolak daripada scope: diterima mengikut arahan pengguna. Kos: fungsi/deployment itu belum tersedia dan perlu approval/reka bentuk sendiri.
9. Draft doc labels/transitional copy tidak dinilai reviewer semasa Task5: diterima sementara, kini dibetulkan dalam closeoutdocs/copy. Tiada kos tertangguh bagi label itu; rekod sejarah planning kekal berlabel sejarah.

Timestamp dan checkbox minor telah dibaiki, tiada Minor finding senarai reviewer yang ditangguh. Bounded visualrecheck hanya menskor fix itu; bukan review penuh kedua.

## Batasan dan langkah demo

No-JS browsermode, slow network, physical devices/Firefox, fullpage coverage/full accessibility/contrast audit, concurrent old/new auth sessionIDs dan UAT sebenar **NOT_VERIFIED**. Source/Feature membuktikan nativeforms/CSRF/labels/fallbacks; bukan alasan menukar no-JSbrowser menjadi PASS. Prior Fasa3upload chooserUI kekal NOT_VERIFIED walaupun multipart binarytests PASS. Impeccable launcher/detector gagal pada cache luar workspace; tiada engine/pakej dipasang, spec/source/screenshots dan independentreview digunakan.

Gunakan customer untuk Shop→cart→checkout→My Orders; adminuntuk /admin/orders dan named statusconfirmation. Admin tidak boleh checkout sebagai customer. Pending stock tiada autoexpiry; cancel sebelum processing jika demo tidak diteruskan. Data pesanan/address disimpan pada MySQL setempat, jadi guna butiran demo semasa demonstrasi. Tiada bayaran/penghantaran/paidflag. Fasa5/deployment/commitpush Fasa4 memerlukan pengesahan baharu. Izin klien/iFYP/aset/narasi/UAT dan pembentangan pelajar tetap pending.
