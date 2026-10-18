# Sitemap dan wireframe awal

Status: DRAF untuk semakan pelajar. Route cadangan di bawah belum merupakan fungsi tersedia.

Route **sebenar Fasa 3**, 18 Oktober 2026: public GET /, /about, /shop, /shop/category/{category:slug}, /products/{product:slug}; guest GET/POST /register, /login, /admin/login; auth POST /logout dan GET /account; auth+admin GET /admin serta resource categories/products. Shop kini menuju /shop. Wireframe: PHASE_3_DESIGN.md; token visual kekal ../DESIGN.md. Jadual hala tuju di bawah turut mengandungi fungsi masa depan yang belum dibina.

Resource admin: GET /admin/categories|products (index), GET .../create, POST ... (store), GET .../{id} (show), GET .../{id}/edit, PUT/PATCH .../{id} (update), DELETE .../{id} (empty category delete/product soft archive). Media: GET /product-media/{product}/main dan /product-media/{product}/gallery/{image}; visible atau admin sahaja. Route menggunakan model ID pada admin/media dan slug pada public. Cart/checkout/orders/contact/video belum ditawarkan.

| Akses | Route cadangan | Tujuan |
|---|---|---|
| Public | `/` | Homepage placeholder Fasa 1; storefront penuh kemudian |
| Public | `/shop`, `/shop/category/{slug}`, `/products/{slug}` | Senarai, kategori, detail produk |
| Public | `/about`, `/contact`, `/cart` | Maklumat, pertanyaan, cart |
| Guest | `/login`, `/register` | Authentication pelanggan |
| Auth | `/checkout` GET/POST | Checkout manual/demo |
| Auth + owner | `/checkout/confirmation/{order}` | Pengesahan pesanan |
| Auth | `/account`, `/account/orders` | Profil dan senarai pesanan sendiri |
| Auth + owner | `/account/orders/{order}` | Detail pesanan sendiri |
| Auth + admin | `/admin` | Dashboard |
| Auth + admin | `/admin/products`, `/admin/categories` | CRUD |
| Auth + admin | `/admin/orders` | Senarai/detail/transisi status |
| Auth + admin | `/admin/customers` | Read-only |
| Auth + admin | `/admin/messages` | Fasa selepas pesanan teras |

Semua write route menggunakan CSRF dan authorization server-side. Route resource dan binding mengikuti Laravel; direct URL diuji 403/404 mengikut polisi akhir.

Wireframe cadangan, bukan reka bentuk penyerahan pelajar:

1. Fasa 1 homepage: nama demo, tajuk ringkas, notis prototaip akademik, ilustrasi placeholder tempatan dan status setup. Tiada CTA ke route yang belum wujud.
2. UI shell kemudian: header/nav -> kandungan utama -> footer, menu mudah alih dengan keyboard/focus yang jelas.
3. Homepage penuh: hero/Shop CTA -> empat kategori -> produk featured -> video berizin beserta caption/fallback.
4. Shop/detail: carian/penapis/sort -> grid -> pagination; detail dengan gambar, fakta disahkan, stok dan quantity/cart action.
5. Account/checkout: borang berlabel dengan error berdekatan input, ringkasan RM dan notis manual/demo yang jelas.
6. Admin: navigation konsisten, ringkasan, jadual berhalaman, borang validasi dan confirmation tindakan.

Gaya semasa: Outfit setempat, charcoal/forest/cream/lime mengikut DESIGN.md; layout diperiksa pada360/768/1280. Wireframe teknikal Fasa 3 diluluskan pengguna dan diimplementasikan. Kuantiti/cart/video pada cadangan masa depan di atas belum tersedia.
