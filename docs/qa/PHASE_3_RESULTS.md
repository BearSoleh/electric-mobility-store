# Hasil QA Fasa 3

18 Oktober 2026, Windows/Chromium dalam aplikasi. Bukti teknikal pembangunan; bukan UAT atau progress book asal pelajar. Kelulusan pelan/design dan pelaksanaan inline: pengguna "Alright boleh proceed".

| Pemeriksaan | Hasil sebenar |
|---|---|
| Baseline | 34 tests/182 assertions PASS |
| Task 1 model/Money | Reproducer FAIL sebelum implementation; full suite 41/204 PASS |
| Task 2 admin/media | Role/validation/upload/rollback tests FAIL sebelum implementation; full suite 56/376 PASS |
| Task 3 catalog/seed | Route/seeder tests FAIL sebelum implementation; full suite 63/473 PASS |
| Semakan kod bebas | Form input tidak memaparkan nilai edit/attributes dan memaksa optional menjadi required; submit marker hilang; nullable gallery/invalid old input boleh menyebabkan 500. Semuanya dibaiki dalam satu batch |
| Regression pembetulan | AdminFormRenderingTest: FAIL direproduksi, kemudian 3 tests/21 assertions PASS |
| Suite akhir selepas cleanup QA | **66 tests/494 assertions PASS**, 4520ms |
| Pint akhir | PASS |
| Build | PASS Vite8.3.4, CSS34.18kB/JS2.04kB, gzip8.39/0.83kB |
| Composer validate/platform | PASS |
| PHP syntax | PASS 70 fail app/bootstrap/routes/tests/database |
| HTTP | /, /shop, category dan product sah200; missing product404; guest admin routes302; private paths404; POST tanpa CSRF419 |
| MySQL | Tiga migrations additive, test dahulu kemudian aplikasi; 7 migrations dan 12 jadual setiap schema. Tiada reset/drop |
| Pemeliharaan | Perbandingan row users terhadap SQL backup: unchanged=true; admin1, aplikasi categories4/products4 |
| QA cleanup | Hanya IDs fixture/slug QA tepat dibersihkan, credential marker dibuang, server sementara8001 dihentikan. Server aplikasi8000 dan MySQL dikekalkan |
| Master | SHA256 asal kekal 47EB3B9261637558FB0F8A84A3A270DA757C5C724DDD980BC772951C7B03D7A4 |

## Liputan automatik

MoneyTest, CatalogModelTest, AdminCategoryTest, AdminProductTest, ProductMediaTest, CatalogBrowsingTest, DemoCatalogSeederTest dan AdminFormRenderingTest bersama baseline auth/isolation/public tests. Meliputi role matrix setiap route resource, confirmed delete/archive, FK termasuk archived children, slug/SKU, decimal/compare-at/stock, visibility direct URL/media/home, escaped content, literal wildcard, invalid array/sort/page, pagination, idempotent create-only seed, fail disk/DB compensation dan ownership/limit galeri. Binary JPEG/PNG/WebP sebenar digunakan tanpa GD; bukan hanya fake MIME.

## Browser yang benar-benar dilakukan

- Shop desktop1280: empat produk, gambar/font loaded, tiada overflow; carian Urban melalui borang menghasilkan satu scooter.
- Shop360: toolbar stack dan hasil terbaca; product scooter360: gambar/price/out-of-stock/demo notice tersedia, tiada overflow.
- Server8001 dengan DB ujian dan admin sintetik: login; create/read/edit kategori dengan optional description, delete kategori kosong; create produk dengan SKU/brand/compare-at kosong, compare-at tidak sah memaparkan error dan mengekalkan input; save produk, edit harga75.25, deactivate, confirmed archive.
- Borang edit memaparkan nilai tersimpan; Saving…/disabled ketika submit dan browser Back mengaktifkan Save semula; console semakan akhir tiada warning/error.
- Independent visual review menemui native file input melimpah pada360 dan capture tablet tidak sah. Satu CSS batch mengehadkan grid/file input. Bounded recheck: **ship dalam skop visual disemak**, tiada finding material berbaki.
- Selepas pembetulan: viewport360/document scroll349 sebelum dan selepas keyboard Tab ke checkbox; tablet768/body757/scroll757. Tiada horizontal overflow pada keadaan itu.

Screenshot viewport sebenar (bukan full-page atau mockup): [Shop desktop](phase-3-shop-desktop.jpg), [Shop360](phase-3-shop-mobile.jpg), [product360](phase-3-product-mobile.jpg), [admin edit desktop](phase-3-admin-edit-desktop.jpg), [admin mobile](phase-3-admin-edit-mobile.jpg), [keyboard focus mobile](phase-3-admin-images-mobile.jpg), [admin tablet akhir](phase-3-admin-products-tablet-final.jpg). Fail bertanda before dan tablet asal ialah bukti isu sebelum pembetulan, bukan hasil akhir.

## Batasan dan perkara ditangguh

- File chooser browser QA tidak memberikan event sebelum timeout; upload melalui UI **NOT_VERIFIED**. Multipart feature tests bagi upload sebenar/penolakan/rollback PASS. Manual upload boleh dicuba pengguna dengan media berizin.
- Filter/sort/pagination, missing image dan malformed inputs dibuktikan feature tests; bukan semua kombinasi diperiksa melalui browser. Slow network, Firefox/peranti fizikal, full-page visual coverage dan audit accessibility penuh belum dilakukan.
- Row lock/unique/FK dan rollback diuji; ujian parallel request sebenar/concurrency inventori checkout belum dilakukan. Tiada dakwaan concurrency checkout lulus.
- Produk archived tidak muncul dalam UI operasi. Restore/reassign archived belum tersedia, jadi kategori dengan archived child kekal dilindungi; deactivate kategori/produk jika perlu pengurusan lanjut. Fail lama private dikekalkan, cleanup storage ditangguh.
- Impeccable loader tidak tersedia kerana cache luar workspace; design sedia ada/spec/kod/screenshot diperiksa terus. Tiada engine atau pakej UI baharu dipasang.
- EFORGE/iFYP/dataset sah/media pelajar/UAT masih pending. Tiada cart, checkout, orders, payment atau deployment. Tiada commit/push.
