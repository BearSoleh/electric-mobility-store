# Fasa 4 — cart, checkout akademik dan orders

18 Oktober 2026, Asia/Kuala_Lumpur. **DILULUSKAN dan diimplementasikan.** Pengguna "Alright proceed" meluluskan design/pelan dan pelaksanaan inline. Dokumen merekod kontrak diluluskan; bukti sebenar dan batasan dalam qa/PHASE_4_RESULTS.md. Autoriti: [master](../EFORGE_FYP_CODEX_MASTER_PROMPT.md), modul05–08, Seksyen7–11/15–18.

## Tujuan, asas dan sempadan

Pelanggan boleh melalui Shop → product → cart → login/register → checkout demo → confirmation → My Orders. Admin boleh menyemak dan mengubah status pesanan demo. Kejayaan bermaksud rekod MySQL sebenar, harga sejarah kekal, stok tidak negatif, penghantaran berganda tidak mencipta pesanan berganda, dan pengguna tidak membaca pesanan orang lain.

Asas dibaca: README/PRODUCT/DESIGN, docs Fasa3/schema/QA/decisions, routes, auth, models, Money, ProductWriter dan guard ujian. Baseline Git `b73d3cd`, branch `setup/phase-1`, clean sebelum perancangan. Rekod ujian terakhir sebelum push:66 tests/494 assertions, Pint/build PASS; tiada ujian Fasa4 dijalankan. PHP8.3.8/Laravel13.37/MySQL8.4.9 dan Blade/Vite/Tailwind dikekalkan. Master629 baris dibaca; hash asal kekal.

Website English; penjelasan/dokumen BM. Folder asal sahaja. Kekalkan hero, Outfit, token DESIGN.md dan label Shop. **Tiada implementasi, migration, seed order, reset database, install dependency, commit/push dokumen Fasa4 atau deployment dalam langkah perancangan ini.** Kebenaran GitHub terdahulu terhad snapshot sampai Fasa3.

EFORGE masih calon klien; produk/harga/stok ialah demo. Tiada gateway, butiran bank, QR bayaran, receipt upload, email/WhatsApp, shipping API, tax engine, coupon, preorder, persistent cart, profile editor, customer directory, contact/video atau restore/purge archived dalam fasa ini. Semua transaksi ini akademik; tiada pemprosesan pembayaran atau penghantaran sebenar didakwa.

## Pilihan pendekatan

| Pilihan | Trade-off |
|---|---|
| **Session cart + dua jadual orders/items + checkout transactional (dicadangkan)** | Menyambung Laravel sedia ada, tiada dependency baharu; cukup untuk demo hujung ke hujung dan boleh diterangkan pelajar |
| Database cart dan checkout-intent table | Membolehkan cart lintas peranti, tetapi menambah merge/expiry/cleanup dan schema yang MVP belum perlukan |
| Cart dahulu, orders pada fasa berasingan | Increment kecil tetapi belum membuktikan keseluruhan journey yang ditetapkan untuk Fasa4 |

Satu pelan dengan lima increment diuji berurutan. Cadangan pelaksanaan inline dalam chat sama; semakan bebas pada akhir. Pilihan ini belum kelulusan membina.

## 1. Cart dan sesi

- Session key `cart_v1`: `nonce` UUID, `version` integer bertambah pada setiap mutation, `items` map product_id integer → quantity integer. Simpan ID/quantity sahaja sebagai sumber cart; tiada harga, alamat atau model serialized dalam cart.
- Had20 jenis produk, quantity1–99 bagi setiap line dan tidak melebihi stok semasa. Add produk sama menjumlahkan quantity dalam line sama; update ialah quantity mutlak. Quantity0/negatif/fraction/exponent/array ditolak, bukan dianggap remove. Remove ialah tindakan berasingan; ID yang sudah tiada dalam cart boleh di-remove semula sebagai no-op.
- Paparan mengambil harga/visibility semasa DB. Main image melalui route private sedia ada. Produk/category inactive, archived, hilang atau stock0 tidak boleh ditambah. Stok tidak ditempah oleh cart; tiada timer reservasi.
- Line lama yang menjadi unavailable kekal dengan label generik “Unavailable product”, tanpa membocorkan nama/media produk tersembunyi; pengguna boleh remove. Stok berkurang dipaparkan dengan arahan update/remove, tanpa clamp quantity senyap. Checkout disekat sehingga semua line sah. Jika ada line tidak sah, label subtotal “Subtotal of available items”; jangan gambarkan ia total keseluruhan cart.
- Lifetime idle120 minit mengikut session sedia ada. Guest cart dikekalkan ketika login/register melalui session regeneration. Tiada cart akaun lain untuk merge. Logout mengosongkan sesi/cart/quote, menjaga pemisahan pengguna pada browser bersama. Sesi tamat memberi empty cart/419 yang boleh dipulihkan, bukan pesanan palsu.
- Cart boleh dicuba guest/customer/admin; **checkout dan My Orders hanya role customer**. Admin diberi penerangan menggunakan akaun pelanggan untuk demo checkout, bukan CTA yang berakhir403 tanpa penjelasan.
- Global session blocking dilaksanakan melalui StartLockedSession/OS flock pada private stable hashed session-ID file, held read→handle→save, wait10s/timeout503+Retry-After10. Lease120s asal digantikan selepas regression membuktikan stale save apabila checkout melepasi lease. OS melepaskan lock pada fclose/processdeath; stable lockfiles tidak diunlink ketika request aktif. Skop satu host/filesystem setempat; deployment multi-host/thread perlu reka bentuk baharu. DB transactions/unique constraints tetap wajib.

## 2. Checkout, harga dan hantar semula

GET checkout memerlukan cart tidak kosong/sah dan role customer. Prefill nama/email akaun; alamat tidak disimpan ke profil. Guest yang meminta checkout dihantar ke login dengan marker session boolean `checkout_after_auth` yang ditetapkan server sahaja. Login/register customer mengambil marker dan kembali ke route checkout tetap; login lain kekal account, admin kekal workspace. `url.intended` dibersihkan; jangan menerima redirect URL daripada input. Remember me/CSRF/throttling/bcrypt kekal.

GET checkout menyimpan satu `checkout_quote_v1` dalam session: UUID `key`, user_id, cart nonce/version, sorted lines (id/category_id/name/SKU/quantity/unit_price), shipping_fee dan `expires_at`20 minit. GET tidak menulis orders. Quote yang belum tamat digunakan semula hanya jika user/cart/signature/harga/fee sama; jika berubah keluarkan key baharu. Borang menghantar key sahaja bersama butiran penghantaran, bukan harga/stock/user/status yang dipercayai server.

POST diproses oleh CheckoutService:

1. Normalisasi butiran mengikut field tetap; hash SHA256 canonical JSON sebagai `request_fingerprint`. Query order milik customer dengan key tersebut dahulu. Jika sudah wujud dan fingerprint sama, pulangkan order asal walaupun quote/cart sudah habis; fingerprint berbeza →409, tiada write. Key milik pengguna lain tidak mendedahkan order.
2. Untuk order baharu, quote mesti wujud, belum tamat, terikat kepada customer/key/nonce/version semasa dan cart tidak kosong. Query/form key tidak boleh membina quote sendiri.
3. Dalam satu `DB::transaction(..., attempts:5)`, shared-lock kategori quote mengikut ID menaik (`sharedLock`), kemudian exclusive-lock produk mengikut ID menaik (`lockForUpdate`). Recheck order-key dengan locking read selepas menunggu locks: winner terdahulu mesti dipulangkan sebelum memeriksa stok yang sudah ditolaknya. Current/locking reads digunakan untuk keputusan write; jangan bergantung pada snapshot SELECT lama. Shared category locks membenarkan checkout produk berlainan dalam kategori sama, sambil menyekat perubahan kategori sehingga keputusan commit.
4. Pastikan kategori/produk masih aktif dan bukan archived, category_id/nama/SKU/harga masih seperti quote, stock mencukupi dan shipping config belum berubah. Semak expiry lagi selepas menunggu locks. Gagal →rollback semua, paparkan mesej review; jangan tukar harga/quantity secara senyap.
5. Kira line/subtotal/shipping/total dalam integer sen daripada DB; cipta order+item snapshots dan tolak setiap stok sekali dalam transaction yang sama. Set pending_payment/unpaid/manual_demo/is_demo dan stock_deducted_at. Tiada side effect email/file/external dalam closure yang boleh diulang.
6. `orders.checkout_key` unique ialah pagar terakhir. Tangkap hanya duplicate index checkout-key; selepas rollback buat lookup baharu, semak customer+fingerprint dan pulangkan winner. Jangan menelan konflik order_number, FK atau kegagalan SQL lain sebagai “berjaya”. Deadlock/lock failure selepas had retries beri ralat boleh dicuba semula, tiada order separa.
7. Selepas commit, kosongkan cart hanya jika nonce/version masih sepadan dengan order. Retry order lama tidak boleh memadam cart baharu, termasuk selepas edit quantity lalu tukar balik. Redirect303 ke confirmation milik customer. Refresh confirmation hanya GET; tiada deduction tambahan.

Cart mutation membatalkan quote. Price change selepas paparan checkout memberi error dan review dengan quote/key baharu; data alamat valid dikekalkan melalui old input. Hidden key sentiasa quote semasa, **bukan** `old('checkout_key')`. Jika cart kini tidak sah, redirect ke cart untuk pembetulan. Retry key berjaya dengan alamat sama tetap memaparkan order asal termasuk jika ia sudah cancelled; tidak membuka semula pesanan.

Wang: harga produk kekal decimal(12,2), input0–9,999,999.99. Had cart membolehkan total lebih besar daripada satu harga produk; orders/line totals menggunakan **decimal(14,2)**. Money mengekalkan default7 digit integer bagi produk, dengan parameter eksplisit12 digit untuk jumlah order dan `fromMinorUnits(int)` untuk serialization. Tiada float; PHP64-bit disahkan sebelum implementasi. Config fee decimal string default`0.00`, maksimum7 digit integer; subtotal+fee tidak boleh melebihi decimal(14,2).

## 3. Borang dan notis English

| Field | Validasi cadangan |
|---|---|
| Recipient name / Email | trim, required string100 / lowercase email254 |
| Phone | required string<=25; optional leading+, digit/spaces/()- sahaja, jumlah7–15 digit |
| Address line1 / line2 | required200 / nullable200, plain text |
| City / State | required city100; state daripada13 negeri + Kuala Lumpur/Labuan/Putrajaya, English labels |
| Postcode / Country | string tepat5 digit (simpan leading0); Malaysia ditetapkan server, nilai lain ditolak |
| Order notes | nullable plain text1000; escaped pada semua views |
| checkout_key / acknowledgement | UUID key / accepted checkbox “I understand this is an academic demo and no payment will be processed.” |

State values: Johor, Kedah, Kelantan, Melaka, Negeri Sembilan, Pahang, Penang, Perak, Perlis, Sabah, Sarawak, Selangor, Terengganu, Kuala Lumpur, Labuan, Putrajaya. Ini had lokasi demo, bukan janji penghantaran.

Copy tetap: **“Manual payment / academic demo checkout. No payment is collected and no real delivery is arranged.”** Shipping row **“Demo shipping — RM 0.00”** pada default; jika config diubah, angka server sebenar dipaparkan dengan label demo. CTA **“Place demo order”**; confirmation **“Demo order placed. No payment has been processed.”** Payment status kekal **“Unpaid · demo”**. Tiada label Paid, transaksi berjaya, invois rasmi atau maklumat bank rekaan.

## 4. Schema tambahan sahaja

Dua migration baharu selepas tiga migration katalog. Tiada perubahan users.role/phone atau migration lama. Proposed schema selepas apply:9 migrations/14 tables setiap DB (asal7/12). Jadual berikut **belum wujud** dalam kerja perancangan ini.

| Jadual | Kontrak kolum |
|---|---|
| orders | id; order_number varchar40 unique (`DEMO-`+ULID); user_id FK users restrict; checkout_key char36 unique; request_fingerprint char64; cart_nonce char36; cart_version unsigned bigint; customer_name100, customer_email254, phone25; shipping_address_line_1/2 varchar200 (line2 nullable); city100, state100, postcode5, country100 defaultMalaysia; currency char3 defaultMYR; subtotal/shipping_fee/total decimal(14,2); order_status20 indexed defaultpending_payment, payment_status20 defaultunpaid, payment_method20 defaultmanual_demo, is_demo bool defaulttrue; notes text nullable; stock_deducted_at/stock_restored_at nullable timestamps; confirmed_at/processing_at/completed_at/cancelled_at nullable timestamps; status_updated_by nullable FK users restrict; timestamps |
| order_items | id; order_id FK orders restrict; product_id FK products restrict; product_name_snapshot160, sku_snapshot64 nullable; unit_price decimal(12,2), quantity unsigned integer, line_total decimal(14,2); timestamps; unique(order_id,product_id) |

Indexes orders(user_id,created_at) dan orders(order_status,created_at). Produk soft-deleted tetap dirujuk; tiada cascade yang memadam sejarah. Relationship User hasMany Order; Order belongsTo User/statusUpdater dan hasMany OrderItem; OrderItem belongsTo Product dengan withTrashed. Customer UI menggunakan order_number; authorization tetap wajib. Tidak menyimpan gambar snapshot: order detail berdasarkan teks snapshot, tanpa bergantung pada media aktif.

Order/items tidak public mass-fillable. Hanya service menulis trusted allowlist; request tidak boleh menetapkan user/total/status/payment flags. Tiada edit/delete order atau edit snapshots. Alamat kekal snapshot, bukan dikemas kini bila profil berubah. Hanya customer pemilik dan admin boleh membaca alamat itu; tiada PII dalam screenshot/log/fixtures sebenar. Backup SQL private mengandungi data sensitif dan tidak masuk Git.

Validation old input boleh berada dalam private session untuk pembetulan borang. Jangan log request body, quote key, alamat atau SQL bindings. Selepas rollback, SQL failure bukan duplicate-key yang sah dilaporkan dengan operasi+SQLSTATE+driver code sahaja, tanpa exception SQL asal/bindings atau previous exception yang mengandungi PII; pengguna menerima error gagal simpan/cuba semula dan cart kekal. Jangan menukar kegagalan itu menjadi success atau memaparkan butiran SQL.

## 5. Status admin dan stok

| Status semasa | Tindakan seterusnya |
|---|---|
| pending_payment | confirmed atau cancelled |
| confirmed | processing atau cancelled |
| processing | completed |
| completed / cancelled | terminal; tiada transisi lanjut |

Semua status berlabel demo. Confirmed bukan bukti pembayaran; payment_status tetapunpaid pada semua transisi Fasa4. Customer hanya view, tidak cancel sendiri. Admin memilih target yang dibenarkan, melihat akibat dan menandakan confirmation bernama order. Request membawa `expected_status`, target `status` dan confirmation; server recheck semuanya.

OrderStatusService lock row order, semak expected/current dan transition. Target sama dengan status semasa ialah retry no-op berjaya (termasuk cancel berulang); target lain dengan expected lama ditolak dengan error/refreshed detail. Set timestamp transisi/status_updated_by dalam transaction yang sama.

Cancel yang sah lock semua produk order mengikut ID menaik dengan withTrashed, termasuk produk/category inactive. Tambah quantity kepada **stok semasa**, bukan overwrite nilai lama; hanya jika stock_deducted_at ada dan stock_restored_at kosong. Set cancelled/stock_restored_at sekali. Jika mana-mana produk tiada atau restoration melebihi had stok1,000,000, rollback seluruh cancellation dan terangkan admin perlu membetulkan stok sebelum retry. Jangan tandakan cancelled tanpa restock. Tiada auto-expiry/cancel pesanan; stok ditahan sehingga admin cancel atau complete secara demo. ProductWriter sedia ada terus menggunakan row locks bagi edit stok.

```mermaid
stateDiagram-v2
    [*] --> pending_payment: Place demo order / deduct once
    pending_payment --> confirmed
    pending_payment --> cancelled: restore once
    confirmed --> processing
    confirmed --> cancelled: restore once
    processing --> completed
    completed --> [*]
    cancelled --> [*]
```

## 6. Skrin dan route untuk review — mode Operate

Visual authority ialah DESIGN.md dan skrin Fasa3. Tiada rebranding/new raster. Cadangan **cart dan checkout berasingan, checkout satu halaman**. Alternatif wizard alamat→review menambah state/backtracking; checkout dalam cart menyukarkan auth/error. Pemisahan ini memberi ruang semak harga tanpa mengganggu katalog. Wireframes teks berikut ialah design untuk kelulusan, bukan mockup siap.

| Akses | Route/nama cadangan | Skrin/tindakan |
|---|---|---|
| Public | GET /cart `cart.index`; POST /cart/items/{product} `cart.items.store`; PATCH/DELETE /cart/items/{productId} `cart.items.update/destroy` | Cart menggunakan ID; remove line unavailable tidak bergantung pada model binding aktif |
| Customer | GET/POST /checkout `checkout.index/store` | Auth+customer; POST CSRF, throttle checkout10/min/customer |
| Customer owner | GET /checkout/confirmation/{order:order_number} `checkout.confirmation` | Order sendiri; foreign/unknown404 |
| Customer owner | GET /account/orders `account.orders.index`; GET /account/orders/{order:order_number} `account.orders.show` | My Orders15/page, newest created_at+id desc, filter status allowlist |
| Admin | GET /admin/orders `admin.orders.index`; GET /admin/orders/{order} `admin.orders.show`; PATCH /admin/orders/{order}/status `admin.orders.status` | ID binding, auth+admin+policy; search order number/recipient/email max100 literal bound search, status filter,15/page |

Admin tidak dapat menggunakan customer routes (403). Guest checkout/order routes redirect login; guest admin redirect admin.login; customer admin403. Cart mutations60/min/session+IP. Search/filter/page invalid ditolak dengan error dan redirect canonical tanpa loop. Tiada route/button untuk contact/payment/customer directory/CSV/delete order. Dashboard tambah total orders dan pending_payment daripada DB, **bukan revenue**.

```text
PRODUCT DETAIL (sambung layout sekarang)
Demo price / availability / [Quantity 1] [Add to cart]
Out of stock: mesej jelas, tiada submit aktif
Success: Added to cart. [View cart] / Back to shop

CART /cart
Header: Shop | About | Cart (jumlah units) | Account/sign in
Your cart.                         Academic demo notice
[image] Name / unit RM / qty [Update] / line RM / [Remove]
[Unavailable product / explanation / Remove] jika perlu
Continue shopping                  Summary: subtotal + demo shipping + total
                                   [Continue to checkout] / [Sign in to checkout]

CHECKOUT /checkout
Breadcrumb Home / Cart / Checkout
Manual payment / academic demo checkout notice
Recipient + address form           Items/quantities, unit/line RM
Optional notes                     Subtotal + Demo shipping + Total
[Demo acknowledgement]             [Place demo order]
Back to cart                       No payment collected / no real delivery

CONFIRMATION / OWN ORDER DETAIL
Demo order placed / DEMO-order-number / date
Pending payment (demo) | Unpaid · demo
Snapshot items + RM totals / recipient address / status milestones
[View my orders] [Continue shopping]

ADMIN ORDERS
Overview | Categories | Products | Orders | View storefront
Search / Status / Apply / Clear → record list15/page
Order number / recipient / date / total / order status / View
Detail: snapshot items + address + payment notice
Allowed next status / named confirmation / [Update demo status]
Cancel explains stock restoration; terminal state shows explanation, no dead button
```

Desktop1280: cart lines utama dan summary kanan; checkout form kiri sekitar60%, summary kanan40%, tanpa sticky buy panel. Tablet768: satu kolum form→summary, dua field per baris hanya jika muat; cart/order record rows kekal terbaca. Telefon360: satu kolum, labels penuh, action wrap, totals jelas sebelum CTA; tiada horizontal table scrolling wajib. Long names/order numbers/addresses wrap. Reuse field/select/error/flash/button/nav/loading components, max-width/min-width0 dan boundaries Fasa3.

Cart kosong: “Your cart is empty.” + Shop. Order history kosong: “No demo orders yet.” + Shop. Validation summary role=alert dan field errors dengan label/hint; focus ke error ringkasan selepas submit. Loading disable hanya form submit itu, pageshow reset. Semua write ialah native forms+CSRF, berfungsi tanpa JS. 419/409/503 mempunyai mesej selamat dan pautan GET pemulihan; jangan auto-replay POST. Confirmation tidak mengulang alamat dalam toast/log. About/home/catalog notice “ordering is not available” hanya diganti apabila demo checkout benar-benar siap; notis harga/demo kekal.

## 7. Ujian, bukti dan gate

Baseline66 tests kekal. Tambah Money/model, CartTest, CheckoutAuthTest, CheckoutTest, OrderAccessTest, AdminOrderTest dan CheckoutConcurrencyTest. Ujian telah dijalankan: full112/1122 PASS, termasuk12 concurrency cases108 assertions; lihat QA untuk batasan browser. Uji: quantity/cap/visibility/expired session; safe return login/register; money besar/rounding; current-price review; stale quote/key/nonce/version; duplicate key same/different address; foreign ownership; atomic failure/stock; every status edge; archived restock/currentstock/ceiling; browser back/refresh/empty/error.

Concurrency mesti dua proses PHP/connection MySQL berasingan: stock1 dua customer→satu order sahaja; key sama→satu order/deduction; cancel sama→satu restoration; cancel vs processing dari confirmed→satu transisi sahaja; quoted product/category ditukar semasa checkout menunggu lock→ditolak. Synchronization barrier bersasar, timeout dan evidence overlap diperlukan; sekadar menghantar dua request berturutan bukan bukti race selamat.

Kebanyakan tests memakai TestDatabaseGuard + UsesIsolatedDatabaseTransactions/fake storage. Race tests perlu fixture **committed** yang tidak dibalut outer transaction supaya kedua-dua proses boleh melihatnya: guard ketat testDB, whitelist ID milik run, cleanup children/order/item/product/category/user tepat dalam finally, refuse unknown data, tiada truncate/reset. Child memaksa env+server testing/mysql/emobility_fyp_testing/DB_URL kosong sebelum bootstrap dan guard sebelum query. Worker tidak membawa password dalam argumen/log. Harness source boleh versioned; run markers/temp results private .local sahaja.

Selepas kelulusan: backup source+SQL private baharu; baseline/preservation; migrations test dahulu→suite green→app additive. Tiada user/order seed aplikasi atau QA menggunakan admin sebenar. Browser end-to-end pada server sementara dengan DB ujian/synthetic data; screenshot360/768/1280, keyboard, no-JS form fallback dan console. Code/visual review, satu batch fix, bounded recheck; stop jika concurrency belum boleh dibuktikan, jangan labelPASS. Kemas kini crosswalk/schema/flows/test evidence dan handover sebelum meminta Fasa5. Tiada deployment atau commit/push automatik.

## Rujukan teknikal dan andaian untuk kelulusan

- [Laravel13 sessions](https://laravel.com/framework/docs/13.x/session#session-blocking): session blocking memerlukan atomic cache locks; file disokong. Config global blocking disemak terus pada vendor SessionManager/StartSession13.37; tiada Redis diperlukan untuk demo satu host.
- [Laravel transactions](https://laravel.com/framework/docs/database/config#database-transactions): rollback dan bounded deadlock retry menjadi asas service; [MySQL locking reads](https://dev.mysql.com/doc/refman/8.4/en/innodb-locking-reads.html) untuk latest locked rows.
- [MySQL deadlock handling](https://dev.mysql.com/doc/refman/8.4/en/innodb-deadlocks-handling.html): susunan lock konsisten mengurangkan konflik; retries masih diperlukan. Ini rujukan reka bentuk, bukan bukti tests sudah berjalan.

Cadangan untuk pengguna semak: shipping demo RM0/Malaysia sahaja, cart20 jenis/quantity99, review20 minit/session120 minit, stock deduct semasa place order tanpa auto-expiry, cancel admin sahaja sebelum processing, payment kekalunpaid/demo, tiada profil/real payment. Kelulusan design+pelan bertulis diperlukan sebelum implementation; andaian ini boleh diubah melalui review. Pelajar/client tetap mengesahkan prosedur sebenar, izin/iFYP dan UAT; tiada dakwaan siap80% atau hasil akademik asal direka.


## Rekod pelaksanaan dan pembetulan

Kelulusan inline diterima selepas draf; larangan implementation dalam perenggan asas di atas ialah rekod langkah planning sahaja. Dua migration additive test→app, data asal terpelihara dan tiada app QA order. Ruling tambahan: User model defaultcustomer selaras schema supaya newly registered model mempunyai role dalam memori; role tidakfillable. Review lease gap dibaiki OS lock sepanjang lifecycle, bukan hanya elapsed-check service; kos stable private lockfiles/single-host. Confirmation/history/milestones MYT dan checkbox ikut komponen sedia ada. Tiada perubahan DESIGN/master, pakej baharu, Gitcommit/push atau Fasa5/deployment.
