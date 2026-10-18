# Cadangan schema dan ERD

Status: users dan katalog Fasa 3 sudah tersedia; orders/contact dan kolum masa depan dalam jadual cadangan di bawah belum dibina. Schema sebenar dihuraikan dahulu. Pelajar mesti menyemak dan menghasilkan diagram asal untuk penilaian.

## Schema sebenar Fasa 3, 18 Oktober 2026

Tujuh migrations Ran pada setiap schema: tiga standard Laravel, users.role dan tiga jadual katalog additive. Setiap schema mempunyai12 jadual termasuk migrations/framework. Aplikasi mempunyai satu admin ciptaan pengguna, empat kategori dan empat produk demo; fixtures ujian dibersihkan. Tiada reset/drop atau perubahan migration asal.

| Jadual aplikasi | Kolum sebenar |
|---|---|
| users | id, name, email unique, email_verified_at, password, remember_token, role string20 indexed defaultcustomer, timestamps; tiada phone |
| categories | id, name100, slug120 unique, description nullable, is_active defaulttrue indexed, demo_key64 nullable unique internal, timestamps |
| products | id, category_id FK restrict, name160, slug180 unique, brand100 nullable, sku64 nullable unique, short_description300 nullable, description text, price decimal12,2, compare_at_price decimal12,2 nullable, stock_quantity unsigned integer, sale_status20 standard, is_featured defaultfalse indexed, is_active defaultfalse indexed, is_demo defaulttrue, demo_key64 nullable unique internal, main_image_path nullable, timestamps, deleted_at |
| product_images | id, product_id FK restrict, image_path, alt_text160, sort_order unsigned smallint, timestamps |

Harga input0–9,999,999.99 sehingga dua decimal; compare-at mesti lebih besar, stok integer0–1,000,000. Wang dikendalikan sebagai string decimal/integer sen. Produk baru defaultinactive; seeder eksplisit sahaja menyediakan empat active+featured demo. Public memerlukan active category+product, bukan archived. Nullable SKU berganda dibenarkan. Gallery maksimumdua dikuatkuasakan request+writer row lock; FK/unique ialah constraint DB. sale_status hanya standard dalam Fasa 3; video/specifications/source_url/phone/orders belum ada.

```mermaid
erDiagram
    CATEGORIES ||--o{ PRODUCTS : contains
    PRODUCTS ||--o{ PRODUCT_IMAGES : has
```

## Cadangan fasa berikutnya — belum diluluskan

```mermaid
erDiagram
    USERS ||--o{ ORDERS : places
    CATEGORIES ||--o{ PRODUCTS : contains
    PRODUCTS ||--o{ PRODUCT_IMAGES : has
    ORDERS ||--|{ ORDER_ITEMS : contains
    PRODUCTS o|--o{ ORDER_ITEMS : references
```

Semua jadual mempunyai `id` bigint unsigned primary key dan timestamps kecuali pelarasan rangka kerja yang didokumenkan kelak.

| Jadual | Kolum cadangan |
|---|---|
| users | name, email unique, password hash, role customer/admin, phone nullable; kolum auth standard Laravel |
| categories | name, slug unique, description nullable, is_active boolean |
| products | category_id FK, name, slug unique, brand nullable, sku unique nullable, short_description nullable, description, price decimal(12,2), compare_at_price nullable, stock_quantity unsigned integer, sale_status standard/preorder, is_featured, is_active, main_image_path nullable, video_url nullable, specifications JSON nullable, source_url nullable, deleted_at nullable |
| product_images | product_id FK, image_path, alt_text, sort_order |
| orders | order_number unique, user_id FK, customer_name, customer_email, phone, shipping_address_line_1, shipping_address_line_2 nullable, city, state, postcode, country default Malaysia, subtotal/shipping_fee/total decimal(12,2), order_status, payment_status, payment_method manual_demo, notes nullable |
| order_items | order_id FK, product_id FK nullable, product_name_snapshot, sku_snapshot nullable, unit_price/line_total decimal(12,2), quantity unsigned integer |
| contact_messages | name, email, message, status new/reviewed; selepas aliran pesanan teras |

Hubungan Eloquent: Category hasMany Product; Product belongsTo Category dan hasMany ProductImage; User hasMany Order; Order belongsTo User dan hasMany OrderItem; OrderItem belongsTo Product secara nullable.

Constraint dan polisi cadangan:

- Harga/stok >=0; quantity >=1; compare_at_price, jika ada, melebihi price. Indeks category_id, is_active, user_id dan order_status.
- Block pemadaman kategori berproduk. Product dinyahaktif/soft-delete; hard-delete kelak tidak boleh memadam sejarah order. FK order_items.product_id boleh SET NULL sambil mengekalkan snapshot.
- `users` yang mempunyai pesanan tidak dipadam secara cascade; pemadaman/anonymization akaun memerlukan polisi berasingan.
- Tolak stok sekali ketika pesanan sah diletakkan; cancellation memulangkan stok tepat sekali dalam transaction. Status dan stok dikunci sebelum perubahan.
- Cadangan state: pending_payment -> confirmed/cancelled; confirmed -> processing/cancelled; processing -> completed. completed/cancelled terminal. Ini perlu semakan sebelum implementasi checkout.
- Status pembayaran berasingan daripada order. Demo tidak menetapkan `paid` atau mendakwa pemprosesan bayaran sebenar.
- Token checkout unik berasaskan pengguna dan penanda stock deduction/restoration diperlukan dalam reka bentuk terperinci Fasa checkout; nama/struktur akhir diluluskan ketika itu.
- Preorder dimatikan dalam MVP sehingga peraturan klien disahkan.

Rekod sejarah Fasa 2: empat migrations/9 jadual, users0 sebelum pengguna mencipta admin. Keadaan semasa ialah schema Fasa 3 di bahagian atas; orders/order_items/contact dan kolum tambahan pada cadangan kekal belum dibina.
