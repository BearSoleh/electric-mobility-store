# Sitemap dan skrin semasa

Fasa4, 18 Oktober2026. Jadual berikut ialah routes sebenar; tiada pautan kepada modul masa depan. Design Fasa2/3 dan label Shop kekal. Wireframes diluluskan: PHASE_3_DESIGN.md dan PHASE_4_DESIGN.md; sistem visual ../DESIGN.md.

| Akses | Route | Skrin/tindakan |
|---|---|---|
| Public | GET /, /about | Homepage dan About |
| Public | GET /shop, /shop/category/{category:slug}, /products/{product:slug} | Katalog/search/filter/sort/pagination/detail |
| Public | GET /cart | Cart/live harga dan stok |
| Public | POST /cart/items/{product} | Add/merge quantity |
| Public | PATCH/DELETE /cart/items/{productId} | Update mutlak/Remove, termasuk unavailable line |
| Guest | GET/POST /register, /login, /admin/login | Authentication; register customer sahaja |
| Auth | POST /logout; GET /account | Logout dan account; profile editing tiada |
| Auth+customer | GET/POST /checkout | Review dan Place demo order |
| Auth+customer+owner | GET /checkout/confirmation/{order:order_number} | Confirmation, foreign404 |
| Auth+customer | GET /account/orders | Own history15/page/filter |
| Auth+customer+owner | GET /account/orders/{order:order_number} | Immutable snapshot/detail |
| Auth+admin | GET /admin | Overview+counts, bukan revenue |
| Auth+admin | /admin/categories, /admin/products | Resource index/create/store/show/edit/update/destroy |
| Auth+admin | GET /admin/orders, /admin/orders/{order} | Search/filter15/page dan detail |
| Auth+admin | PATCH /admin/orders/{order}/status | Allowed status+named confirmation |
| Visible atau admin | GET /product-media/{product}/main, /product-media/{product}/gallery/{image} | Private ID-based media, ownership/visibility |

Resource CRUD: GET index/create/show/edit, POST store, PUT/PATCH update, DELETE empty category/product soft archive. Semua writes CSRF, server validation/authorization; checkout10/min/customer, cart60/min/session+IP. Guest protected routes ke login sesuai; customer admin403; admin customercheckout/history403; foreign order404. Admin bindings ID, public product/category slug, customer order_number.

Skrin commerce menambah cart rows+summary, checkout satu halaman form+summary, confirmation, own order history/detail dan admin list/status. Desktop dua kolum commerce; tablet/telefon satu kolum; menu/fields/focus/status messages ikut komponen sedia ada. Screenshot sampel1280/768/360 di qa/PHASE_4_RESULTS.md, bukan semua kombinasi state/viewport.

Tiada routes contact/video/customer directory/profile editor/realpayment/shipping/restore/purge dalam Fasa4. Fasa5/deployment memerlukan pengesahan baharu. Draf teknikal ini bukan pengganti sitemap/storyboard asal pelajar.
