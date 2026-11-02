# Hasil QA dan kemasan Fasa 5

Tarikh: 2 November 2026, Asia/Kuala_Lumpur. Pengguna meluluskan PHASE_5_REVIEW.md dengan "Proceed". Aset belum tersedia; pengguna memilih "Belum ada; dahulukan QA dan kemasan".

**Status: QA dan kemasan teknikal siap dalam skop diperiksa. Multimedia berizin masih PENDING; Fasa 5 penuh belum selesai.** Ini bukti pembangunan, bukan UAT klien atau progress book pelajar.

## Perubahan

- resources/css/phase-two.css: navigasi mobile dipaparkan dalam aliran halaman secara lalai. Pautan boleh digunakan tanpa JavaScript; tiada butang menu yang tidak berfungsi.
- resources/js/phase-two.js: selepas handler menu dipasang, header menerima data-navigation-ready supaya CSS menggunakan menu boleh lipat. Desktop, Escape/focus return dan breakpoint handler sedia ada dikekalkan.
- tests/Browser/navigation.cjs: regression browser sebenar dengan JavaScript hidup/mati pada 360/768/1280px, pautan Shop sebenar, visibility, Escape/focus dan overflow selepas aset dimuatkan.
- Dokumentasi status, pelan, batasan dan langkah demo dikemas kini. Tiada perubahan backend/schema atau dependency baharu. Pengguna kemudian membenarkan pembaikan dua minor serta commit/push Fasa4/5 pada 2 November 2026; deployment tidak termasuk.

## Bukti ujian

| Pemeriksaan | Hasil sebenar |
|---|---|
| Baseline PHP sebelum perubahan | **112 tests / 1,122 assertions PASS**, 23,972ms |
| Navigasi sebelum fix | JS-off FAIL pada 360px: "Navigation reachable"; JS-on PASS |
| Navigasi selepas penutupan minor | **3 browser tests PASS**, JS-on/off pada 360/540/541/768/1280 dan mutation overlap; 18,997ms. Run awal sebelum penutupan minor ialah 2 tests PASS |
| Suite PHP akhir selepas penutupan minor | **112 tests / 1,122 assertions PASS**, 23,093ms; run sebelum penutupan minor juga PASS |
| Vite build selepas penutupan minor | PASS; CSS 38.19kB / JS 2.15kB, gzip 9.09/0.86kB |
| Format/platform/routes | Pint --test PASS; composer check-platform-reqs PASS; 42 routes |
| HTTP aplikasi akhir | Home/Shop/About/Cart/login/produk/aset 200; guest checkout/history/admin orders 302; private paths 404; POST cart tanpa CSRF 419; QA 8001 ditutup dan aplikasi 8000 tersedia |
| Audit browser akhir | 53 pemeriksaan paparan/keadaan; tiada overflow atau input tanpa label ditemui probe pada sampel itu |
| Keyboard | Skip link ke main, Escape ke butang menu, submit native tanpa JS dan fokus error checkout dengan JS PASS; bukan audit semua kawalan |
| JS-on customer | Login → product → add → cart update → invalid phone → postcode 05000 dikekalkan → checkout → confirmation refresh → own history/detail PASS |
| JS-off customer | Aliran sama dengan submit keyboard native PASS pada 360px; tiada overflow pada cart/checkout/confirmation/detail yang diperiksa |
| Empty/stock/media | Empty search/cart/order views, out-of-stock tanpa Add, recovery imej 404 dan kelewatan imej konsep 700ms diperiksa |
| Admin | Dashboard/product/category/order list pada 360/768/1280; editor pada tiga lebar; order cancel dan label Cancelled (demo) PASS |
| Upload browser | File chooser sebenar → tests/Fixtures/pixel.jpg → Save product → imej private terhidang PASS; batasan chooser Fasa 3 ditutup bagi kes JPEG ini sahaja |
| Reflow | 640px sebagai simulasi ruang layout pada zoom 200% desktop 1280: tiada overflow; bukan ujian butang zoom browser sebenar |
| Console | Tiada pageerror JavaScript pada context audit yang dipantau; bukan audit console semua request/context |
| Data asal | Row hashes users/categories/products/product_images sepadan backup asal Fasa 4; 1 user/4 kategori/4 produk, 0 orders/items; 9 migrations/14 jadual |
| Cleanup | Server QA 8001 dihentikan; fixture sintetik pengguna/produk/kategori/order/media dibersihkan mengikut ownership IDs; test DB kosong |
| Autoriti | Master SHA256 47eb3b… dan DESIGN 056d9e… kekal |

Runtime: Windows/PHP 8.3.8/Laravel 13.37/MySQL 8.4.9/Chrome 156.0.8078.79. Playwright disediakan runtime Codex; tiada dependency projek ditambah. QA menggunakan server loopback 8001 dengan APP_ENV=testing dan emobility_fyp_testing sahaja, bukan akaun admin sebenar.

## Kegagalan harness dan pembetulan

Rekod FAIL asal dikekalkan private:

1. Sandbox menolak soket localhost dan is_readable PHPUnit walaupun autoload wujud. Command yang diluluskan di luar sandbox berjaya; vendor tidak diubah.
2. Server QA pertama menggunakan cwd root sedangkan router Laravel menjangka public. Working directory server dibetulkan; source aplikasi tidak diubah untuk menutup error 500 ini.
3. Locator nama "Open navigation" tidak lagi sepadan selepas click. Test ditukar ke data-menu-toggle. Selepas itu regression benar-benar FAIL kerana pautan no-JS tersembunyi sebelum fix.
4. Overflow diperiksa terlalu awal selepas klik Shop sebelum CSS selesai loading. Test menunggu networkidle; diagnosis selepas load mengesahkan tiada overflow pada tiga lebar.
5. Upload diassert sebelum imej selesai loading, dan label status dijangka "Cancelled" sedangkan UI ialah "Cancelled (demo)". Assertion harness dibetulkan; pengesahan akhir PASS.
6. Pointer automation no-JS tersangkut menunggu elemen stabil ketika smooth-scroll. Audit umum masih merekod FAIL kes itu. Probe bersasar dengan submit keyboard native kemudian membuktikan login/cart/invalid+valid checkout/history berfungsi tanpa JS. Semua interaksi pointer no-JS tidak didakwa diuji.

Baseline selesai sebelum fixture browser dibuat. Fixture dibersihkan sebelum suite akhir; suite dan fixture browser tidak dijalankan serentak pada schema sama.

## Review dan keputusan

Review kod bebas secara read-only pada dua fail production dan regression test: **tiada Critical/Important**. Reviewer tidak menjalankan browser atau suite; keputusan runtime datang daripada pelaksana.

Kedua-dua minor yang asalnya ditangguh kini diselesaikan atas arahan pengguna:

- Padding horizontal menu enhanced pada <=540px dipulihkan kepada20px dengan override yang mempunyai specificity sepadan; >540px kekal36px. Regression pada360/540/541/768/1280 mengesahkan nilai computed sebenar.
- Assertion overlap no-JS kini membandingkan box nav serta header dengan main. Mutation test mengubah nav kepada position:absolute yang menindih kandungan, dan membuktikan guard menolaknya. Guard lama gagal mengesan mutation itu; guard baharu lulus ujian.

Penutupan minor: sebelum fix,2browsertests FAIL (padding36px vs20px dan missing expected rejection); selepas fix,**3browsertests PASS** pada lima lebar denganJS on/off,18,997ms. Build PASS: CSS38.19kB/JS2.15kB, gzip9.09/0.86kB. Suntikan stylesheet melalui addStyleTag tersangkut dalam context no-JS; harness menukar style elemen secara terus untuk mutation test, tanpa mengubah source produk bagi menutup isu harness. Tiada minor review yang berbaki dalam senarai ini.

Keputusan pelaksana:

- Kekal dalam checkout asal mengikut arahan folder pengguna; perubahan Fasa4 dipelihara dan pengguna kini membenarkan commit/push Fasa4/5 ke repository sedia ada. Backup setempat kekal private.
- Runtime yang tidak dijalankan reviewer dipenuhi bukti browser pelaksana; tiada dakwaan rerun bebas kedua.
- Baseline sokongan browser kekal Chromium semasa. Pelayar lama tanpa MediaQueryList.addEventListener belum dibuktikan; enhancement mungkin gagal pada engine itu. Firefox/peranti fizikal belum diuji.

## Screenshot sebenar

- [Home mobile](phase-5-final-public-0-360.png), [Home desktop](phase-5-final-public-0-1280.png), [Home no-JS](phase-5-final-home-nojs-360.png).
- [Cart mobile](phase-5-final-cart-js.png), [checkout error/focus](phase-5-final-checkout-error-js.png), [checkout no-JS](phase-5-final-checkout-nojs-360.png), [confirmation](phase-5-final-confirmation-js.png).
- [Admin orders mobile](phase-5-final-admin-orders-360.png), [desktop](phase-5-final-admin-orders-1280.png), [editor mobile](phase-5-final-admin-editor-360.png), [cancelled](phase-5-final-admin-cancelled-1280.png).

Sampel viewport, bukan mockup atau dakwaan semua bahagian halaman/peranti diperiksa. Capture awal dipindahkan ke backup private. Dua pusingan paparan dibuat; recheck tambahan bersasar hanya bagi kegagalan no-JS yang belum selesai.

## Langkah demo dan baki

1. Buka aplikasi localhost 8000. Cuba menu mobile dengan JS aktif dan dimatikan: Shop/Cart/auth kekal boleh dicapai.
2. Gunakan customer sendiri: Shop → produk in stock → cart/update → checkout. Phone 123 menunjukkan error; betulkan dengan nombor sah dan alamat demo Malaysia.
3. Place demo order → refresh confirmation → My Orders/detail. Pesanan kekal unpaid/demo, tanpa bayaran atau delivery sebenar.
4. Gunakan admin sendiri: Orders → order → transisi dibenarkan/Cancel sebelum Processing. Pembatalan memulangkan stok sekali. Admin tidak boleh checkout sebagai customer.

**Pending:** video/gambar/data berizin dan narasi pelajar; izin/iFYP/UAT/progress book/pembentangan sebenar; Firefox/peranti fizikal/audit WCAG menyeluruh; race authentication old/new session IDs daripada Fasa4. Profile edit, Contact dan customer directory belum dibina dan bukan tambahan skop polish ini. Hosting/deployment/Fasa6 tidak dilaksanakan. Commit/push Fasa4/5 diluluskan melalui arahan susulan pengguna; tiada deployment tersirat.
