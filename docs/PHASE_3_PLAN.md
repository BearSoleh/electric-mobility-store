# Phase 3 Implementation Plan

> **For agentic workers:** Pelaksanaan inline menggunakan superpowers:executing-plans selepas kelulusan pengguna. Checklist di bawah ialah rekod kerja sebenar; batasan pemeriksaan ditulis dalam qa/PHASE_3_RESULTS.md. Tiada delegasi implementasi; semakan bebas sahaja.

**Goal:** Katalog MySQL dan CRUD kategori/produk admin yang berfungsi, selamat, responsif dan jelas berlabel demo.

**Architecture:** Laravel monolith sedia ada; Blade/Tailwind tersuai, Form Requests/policies, Eloquent dan Vanilla JavaScript minimum. Tiga migrations additive; storage catalog private melalui route media, tanpa symlink Windows atau library imej baharu. Penulisan produk/media disatukan dalam service yang kecil untuk transaction/compensation.

**Tech Stack:** PHP8.3.8, Laravel13.37.0, MySQL8.4.9, Node24.14.1/npm11.11.0, Vite8/Tailwind4, PHPUnit12.

**Spec:** [PHASE_3_DESIGN.md](PHASE_3_DESIGN.md); master EFORGE_FYP_CODEX_MASTER_PROMPT.md kekal autoriti. **Status: DILULUSKAN / TASK1–4 SIAP**, 18 Oktober 2026. Pengguna "Alright boleh proceed" meluluskan design/pelan dan pelaksanaan inline. Hasil akhir66 tests/494 assertions PASS.

## Global Constraints

- Workspace hanya C:\Users\USER\Desktop\FYP Project Website; tiada worktree/projek kedua. Tiada commit/push/deployment.
- Website English, penerangan/dokumentasi BM; design Fasa2 dan label Shop dikekalkan. No theme/SPA/admin package baharu.
- Tiada cart/checkout/orders/contact/video/live payment/import/scraper. Preorder hanya standard sehingga polisi diluluskan.
- Jangan ubah master, migration asal, reset/drop DB atau gunakan RefreshDatabase/migrate:fresh. Backup source/SQL private sebelum perubahan.
- Fixtures hanya mysql/emobility_fyp_testing dengan TestDatabaseGuard dan UsesIsolatedDatabaseTransactions; disk Storage::fake('catalog'). Jangan guna akaun admin sebenar untuk test.
- Password admin diisi pengguna sendiri dalam CLI hidden prompt; tiada rahsia dalam chat/repo/log. Jangan run DatabaseSeeder skeleton yang mencipta Test User.
- Data awal empat kategori/produk sintetik tepat seperti spec, is_demo=true; media konsep tempatan dan provenance. Seeder eksplisit, create-only, tidak menimpa data sedia ada.

## Review Focus

1. Direct inactive-category/product/media URL atau produk archived mesti404 walaupun slug diketahui; semak di Task1/3.
2. Race delete category dengan child baru, duplicate slug/SKU atau disk write failure tidak boleh menyebabkan data separa/fail asal hilang; Task1/2.
3. Query array, sort injection, literal wildcard dan pagination gabungan mesti selamat serta tidak menyebabkan redirect loop; Task3.
4. Galeri ID produk lain, upload menyamar/SVG/oversize, main replacement dan hidden checkboxes mesti ditolak/ditafsir tepat; Task2.
5. Seeder diulang selepas admin edit, existing conflicting SKU/category, atau harga/stok demo mesti tidak overwrite/papar sebagai inventori sebenar; Task3.

## Task 1 — Model/schema dan kontrak data

**Files**
- Create: database/migrations/2026_10_18_000002_create_categories_table.php, 2026_10_18_000003_create_products_table.php, 2026_10_18_000004_create_product_images_table.php.
- Create: app/Models/Category.php, app/Models/Product.php, app/Models/ProductImage.php; database/factories/CategoryFactory.php, ProductFactory.php, ProductImageFactory.php.
- Create: app/Support/Money.php; tests/Unit/MoneyTest.php, tests/Feature/CatalogModelTest.php.
- Local only: .local/backups/phase-3/<unique-run>/ untuk source dan SQL; helper backup/migration bersasar jika diperlukan. Tidak menindih backup Fasa2.

**Interfaces**
- Consumes: User::isAdmin(), TestDatabaseGuard::assertSafe():void, UsesIsolatedDatabaseTransactions.
- Produces: Category::products():HasMany; Product::category():BelongsTo, images():HasMany, scopeVisible(Builder $query):void; ProductImage::product():BelongsTo. Product SoftDeletes, boolean casts dan price/compare_at_price cast decimal:2 (string).
- Produces: Money::toMinorUnits(string $amount):int dan Money::format(string $amount):string, contoh '1200.05' →120005/'RM 1,200.05'. Input helper mesti plain decimal dalam julat spec; invalid input melempar InvalidArgumentException, bukan silently coerce.

- [x] Backup source/doc yang akan disentuh ke path baharu dan DB aplikasi dengan kelayakan private; rekod counts/hash sebelum/selepas, termasuk admin jika pengguna telah menciptanya. Tiada password/hash dicetak.
- [x] Tulis tests: visible hanya active+activecategory+nottrashed; inactive/outofstock rules; FK restrict termasuk child archived; duplicate slug/SKU DB constraint; nullable SKU lebih daripada satu diterima. Money tests 0, 1200.05, 9999999.99, integer/two-decimal, malformed/exponent/negative/>2 decimals ditolak.
- [x] Jalankan `php artisan test --filter="CatalogModelTest|MoneyTest"`; expected FAIL kerana model/helper belum tersedia. Implement migrations/factories/model/helper mengikut schema spec; tiada tambahan commerce lain.
- [x] Apply migrations **hanya DB ujian** dengan helper sedia ada yang memaksa env/server dan guard sebelum artisan migrate (bukan reset). Jalankan tests tadi dan suite; expected PASS, assertion counts sebenar direkod.
- [x] Setelah green dan backup sah, `php artisan migrate --no-interaction` pada DB aplikasi sedia ada. Expected hanya tiga migrations baharu; users/role/data lama kekal. Semak migrate:status dan counts. Jika konflik schema, berhenti audit; jangan auto-drop/rollback.

## Task 2 — CRUD admin serta media yang selamat

**Files**
- Create: app/Policies/CategoryPolicy.php, ProductPolicy.php.
- Create: app/Http/Requests/Admin/CategoryRequest.php, ProductRequest.php, CatalogIndexRequest.php.
- Create: app/Http/Controllers/Admin/CategoryController.php, ProductController.php, DashboardController.php.
- Create: app/Services/Catalog/ProductWriter.php, ProductMediaStorage.php; app/Http/Controllers/Storefront/ProductMediaController.php.
- Create: resources/views/layouts/admin.blade.php; resources/views/admin/categories/{index,show,create,edit,_form}.blade.php; resources/views/admin/products/{index,show,create,edit,_form}.blade.php; resources/views/components/{catalog-filters,catalog-image}.blade.php; public/images/placeholders/product-unavailable.svg.
- Create: resources/css/phase-three.css; resources/js/phase-three.js; tests/Feature/AdminCategoryTest.php, AdminProductTest.php, ProductMediaTest.php.
- Modify: routes/web.php, config/filesystems.php, resources/views/admin/index.blade.php, resources/css/app.css, resources/js/app.js; komponen form sedia ada hanya jika perlu tanpa memecahkan auth.

**Interfaces**
- Consumes: model/Money Task1, auth+admin alias dan layout/form components Fasa2.
- Resource controllers: index(CatalogIndexRequest):View, create():View, store(CategoryRequest|ProductRequest):RedirectResponse, show(Category|Product):View, edit(Category|Product):View, update(request, model):RedirectResponse, destroy(model):RedirectResponse. CategoryRequest/ProductRequest masing-masing mengendalikan create/update; policy mengesahkan admin di setiap action.
- DashboardController::__invoke():View menghasilkan counts kategori/produk daripada DB, bukan orders/revenue.
- ProductWriter::create(array $data, ?UploadedFile $mainImage, array $gallery):Product; update(Product $product,array $data,?UploadedFile $mainImage,array $gallery,array $removeGalleryIds):Product; archive(Product $product):void. Data ialah validated allowlist; is_demo dipaksa true, sale_status standard.
- ProductMediaStorage::store(UploadedFile $file,int $productId):string; response(string $storedPath):BinaryFileResponse; disk catalog private, hash filename dan prefix products/{id}/. response tidak menerima path request.
- ProductMediaController::main(Product $product):BinaryFileResponse; gallery(Product $product,ProductImage $image):BinaryFileResponse. Route GET /product-media/{product}/main (product id) dan /product-media/{product}/gallery/{image}; main/gallery names product-media.main/product-media.gallery. Gate visible atau admin; gallery belongs-to diperiksa; trashed product404.
- Routes admin resource memakai ID: admin.categories.*, admin.products.*; GET/POST/PATCH/DELETE standard. DELETE product bermaksud soft archive. Disk catalog root storage/app/private/catalog, throw=true; tidak membuat public/storage link.

- [x] Tulis role matrix bagi setiap resource GET/write: guest redirect admin.login, customer403 tanpa write, admin dibenarkan. Test create/read/update/delete kategori kosong; category berchild termasuk archived gagal delete; unique/id/notfound. Jalankan AdminCategoryTest → FAIL, implement category request/policy/controller/views/routes → PASS.
- [x] Tulis AdminProductTest: create defaultinactive/demo/standard; update checked→unchecked; category tidak wujud; duplicate/tukar slug/SKU; invalid negative/exponent/>2dec price, compare-at<=price, fractional/negative/oversized stock; XSS escaped; read inactive; deactivate/reactivate; archive soft + files kekal. Jalankan →FAIL, implement product CRUD + request/policy/transaction writer →PASS.
- [x] Tambah media tests sebelum service: PNG/JPEG/WebP binary sebenar berjaya; SVG/script disguised/invalid bytes/>2048KiB/>6000px ditolak; jumlah galeri akhir<=2; foreign gallery removal/id404; main replacement unik dan lama kekal; missing file404; failed disk/DB write tiada row separa atau pointer asal berubah. Gunakan UploadedFile::fake()->createWithContent dengan fixture data yang tidak memerlukan GD.
- [x] Implement private storage/media routes, gallery ownership dan compensation bagi fail baru sahaja; tidak memadam/menimpa media lama. Buang record galeri hanya selepas validasi ownership+confirmation borang. Pastikan true MIME/nosniff, tiada raw-path endpoint.
- [x] Bina admin subnav/dashboard/list/show/forms seperti wireframe spec; confirmation tindakan bernama rekod, cancel/back/empty/error/success states. Import phase-three CSS/JS; tiada global redesign atau motion dekoratif.
- [x] Run `php artisan test --filter="AdminCategoryTest|AdminProductTest|ProductMediaTest"`, full suite, Pint dan build. Expected PASS; ujian kegagalan menyemak integriti DB+filesystem, bukan sekadar response code.

## Task 3 — Shop, detail, home DB dan demo seed

**Files**
- Create: app/Http/Requests/Storefront/CatalogRequest.php; app/Http/Controllers/Storefront/{HomeController,ShopController,ProductController}.php; app/Queries/CatalogQuery.php.
- Create: resources/views/shop/index.blade.php, resources/views/products/show.blade.php; resources/views/components/product-card.blade.php; resources/views/errors/404.blade.php.
- Create: database/seeders/DemoCatalogSeeder.php; tests/Feature/{CatalogBrowsingTest,DemoCatalogSeederTest}.php.
- Modify: routes/web.php, resources/views/home.blade.php, resources/views/components/site-header.blade.php, site-footer.blade.php, resources/views/about.blade.php, account/index.blade.php, phase-three.css/js; tests/Feature/HomeTest.php, PublicPagesTest.php.

**Interfaces**
- Consumes: Product::visible(), Category relationship, Money formatting, media/card component and admin CRUD Task2.
- CatalogQuery::products(array $filters,?Category $category=null):Builder — whitelist q/category/sort, no dynamic SQL columns, visibility enforced first. CatalogRequest rules per spec; failedValidation redirect to own URL stripped of query with field errors. Admin CatalogIndexRequest uses q/status/category (sort newest), same safe failure behavior.
- HomeController::__invoke():View supplies active categories and up to4 visible featured products; ShopController::index(CatalogRequest):View and category(CatalogRequest,Category $category):View (slug binding) paginate12 with preserved validated query; ProductController::show(Product $product):View (slug binding) requires visible.
- Public route names shop.index=/shop, shop.category=/shop/category/{category:slug}, products.show=/products/{product:slug}. Product/card/media use route-generated URLs; id/slug never confused in binding.
- DemoCatalogSeeder::run():void creates only missing demo_key records and copies approved concept files to unique catalog paths; no User model/DatabaseSeeder invocation. Four records/values fixed in spec; newly seeded categories active, products active+featured, is_demo=true, compare-at null. Existing conflicts skipped with report; no refresh/updateOrCreate overwrite.

- [x] Tulis tests active-only listing/category/detail/home/media; inactivecategory/trashed404; stock0 visible; q name/brand/SKU and literalwildcards; combined filters, all3sorts including equalprice tie; 13records→2pages; preservedquery; noresults; malformed array/sort/page redirect once to canonical path then200/errors. Jalankan CatalogBrowsingTest →FAIL.
- [x] Implement requests/query/controllers/routes dan English screens. Product demo label/notice sentiasa hadir, no Buy/Add to cart/quantity. Main+gallery fallback accessible tanpa loop; description plain/escaped, RM formatting konsisten. Form/toolbar responsive tanpa JS dependency untuk search/filter.
- [x] Ubah Shop header/footer/hero ke shop.index, category tiles ke route aktif DB sambil kekalkan #shop anchor lama. Home featured hanya jika ada. Update tests home/link kepada tingkah laku DB sebenar dengan trait transaksi/fixtures; jangan buang academic/English/access assertions.
- [x] Seeder tests: run twice menghasilkan4kategori/4produk tanpa duplicates; edit harga/name/slug/SKU/is_active/description kemudian run lagi tidak menimpa atau mencipta semula; archived demo juga tidak dicipta semula. Gunakan demo_key stabil/internal spec, bukan SKU/slug sebagai identiti seeding. ConflictingSKU/category tanpa key sesuai tidak diubah/digabung; users/admin counts sama; media setempat wujud. Implement seeder selepas reproducerFAIL dan run →PASS dengan fake catalog disk.
- [x] Run full suite/build. Selepas tests green dan backup DB sah, jalankan eksplisit `php artisan db:seed --class=DemoCatalogSeeder` pada DB aplikasi sahaja; bukan db:seed umum dan bukan migrate --seed. Rekod counts sebenar tanpa credentials/PII. Jika pengguna menolak demo dataset dalam review, jangan seed dan kekalkan empty-state.

## Task 4 — QA, semakan bebas dan handover

**Files**
- Update: README.md, PRODUCT.md, docs/{ARCHITECTURE,DATABASE_SCHEMA,SITEMAP,USER_FLOWS,REQUIREMENTS,TEST_PLAN,ENVIRONMENT,DECISIONS,DEVELOPMENT_PLAN,STUDENT_AND_CLIENT_CHECKLIST}.md dan pelan ini selepas backup.
- Create: docs/qa/phase-3-* screenshots/results, media provenance tambahan jika aset baharu diperlukan. DESIGN.md hanya jika user meluluskan perubahan token kekal; extensions menggunakan sistem sedia ada.

**Interfaces**
- Consumes: CRUD/public routes, fixtures+fake disk, baseline auth tests, actual screenshots.
- Produces: bukti teknikal sebenar, senarai keterbatasan/pending, panduan demo admin dan cadangan Fasa4 tanpa memulakannya.

- [x] Run `php artisan test`, `npm.cmd run build`, `composer validate --no-check-publish`, `composer check-platform-reqs`, `php vendor/bin/pint --test`, lint PHP baharu dan route:list. Expected exit0, rekod counts sebenar. Tiada baselinePASS dianggap bukti Fasa3.
- [x] Uji HTTP public/routes/404/private paths/CSRF dan browser1280/768/360 untuk skrin/flow yang direkod dalam qa/PHASE_3_RESULTS.md. Search/detail/admin create/edit/validation/deactivate/archive dan focus diperiksa browser; filter/sort/pagination/missing image dan role matrix melalui Feature tests. File chooser browser NOT_VERIFIED; slow network/full visual matrix/UAT belum dibuat. CRUD browser menggunakan fixtures sintetik testDB sahaja; cleanup tepat dan server QA dihentikan.
- [x] Satu independent code review dan visual review dengan spec/screenshots sebenar; fix isu penting dalam batch, regression bagi bug behavior, rerun checks relevan. Browser/detector unavailable dilaporkan, bukan dilabelPASS. Tiada approval tambahan untuk routine fix yang dalam skop diluluskan.
- [x] Kemas kini docs/crosswalk/schema sebenar dan prompt/provenance media; pastikan masterhash sama, secrets/backups ignored, admin pengguna/data asal kekal, semua pautan/action ditawarkan resolve. Jangan commit/push/deploy.
- [x] Lapor dalam BM apa berubah, cara demo, tests sebenar dan pending klien/UAT; berhenti Fasa3. Cadangkan Fasa4 cart+checkout/orders untuk pengesahan baharu.

## Self-review dan handoff

Coverage: schema/Money/visibility Task1; CRUD/media/security Task2; storefront/home/seed Task3; QA/docs Task4. Semua5ReviewFocus mempunyai tests yang dinamakan pada task pemilik. Tiga migrations sahaja, role/auth sedia ada dipakai semula. Tiada reset, accountseed, orphan-file cleanup automatik atau commerce creep.

Pelan dan design disediakan bersama untuk review sebelum code; pengguna memilih meneruskan inline dalam chat yang sama. Empat increment selesai dengan RED→GREEN, semakan bebas kod/visual, satu batch pembetulan setiap semakan dan bounded recheck. Tiada commit/worktree/push/deployment. Kekurangan bukti browser upload/slow network/peranti lain direkod jelas; fasa seterusnya masih memerlukan pengesahan.
