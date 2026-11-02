# Schema dan ERD sebenar

Fasa4, 18 Oktober2026. Sembilan migrations Ran dan14 jadual setiap schema: tiga standard Laravel, users.role, tiga katalog dan dua order additive. Schema aplikasi emobility_fyp; ujian emobility_fyp_testing. Tiada reset/drop/reinitialize. Pelajar menyemak dan menghasilkan diagram asal untuk penilaian.

| Jadual | Kolum sebenar |
|---|---|
| users | id, name, email unique, email_verified_at, password, remember_token, role string20 indexed defaultcustomer, timestamps; tiada phone/profile editor |
| categories | id, name100, slug120 unique, description nullable, is_active indexed defaulttrue, demo_key64 nullable unique internal, timestamps |
| products | id, category_id FK restrict, name160, slug180 unique, brand100 nullable, sku64 nullable unique, short_description300 nullable, description text, price/compare_at_price decimal12,2 (compare nullable), stock_quantity unsigned integer, sale_status20 standard, is_featured indexed defaultfalse, is_active indexed defaultfalse, is_demo defaulttrue, demo_key64 nullable unique, main_image_path nullable, timestamps, deleted_at |
| product_images | id, product_id FK restrict, image_path, alt_text160, sort_order unsigned smallint, timestamps |
| orders | id, order_number40 unique, user_id FK restrict, checkout_key char36 unique, request_fingerprint char64, cart_nonce char36, cart_version unsigned bigint, customer_name100, customer_email254, phone25, shipping_address_line_1/2 varchar200 (line2 nullable), city100, state100, postcode5, country100 defaultMalaysia, currency char3 defaultMYR, subtotal/shipping_fee/total decimal14,2, order_status20 indexed defaultpending_payment, payment_status20 defaultunpaid, payment_method20 defaultmanual_demo, is_demo defaulttrue, notes nullable text, stock_deducted_at/stock_restored_at/confirmed_at/processing_at/completed_at/cancelled_at nullable timestamps, status_updated_by nullable FK users restrict, timestamps |
| order_items | id, order_id FK restrict, product_id FK restrict, product_name_snapshot160, sku_snapshot64 nullable, unit_price decimal12,2, quantity unsigned integer, line_total decimal14,2, timestamps; unique(order_id,product_id) |

orders tambahan index(user_id,created_at) dan(order_status,created_at). FK produk/order/customer/actor tidak cascade; product_id **bukan nullable/SET NULL**. Product soft-delete mengekalkan referensi sejarah; OrderItem belongsTo Product dengan withTrashed. Order/items guarded; hanya service allowlist menulis. Tiada edit/delete snapshots/order routes.

```mermaid
erDiagram
    USERS ||--o{ ORDERS : places
    USERS o|--o{ ORDERS : updates_status
    CATEGORIES ||--o{ PRODUCTS : contains
    PRODUCTS ||--o{ PRODUCT_IMAGES : has
    ORDERS ||--|{ ORDER_ITEMS : contains
    PRODUCTS ||--o{ ORDER_ITEMS : snapshots
```

Harga produk input0–9,999,999.99; compare-at lebih besar; stok0–1,000,000. Semua wang decimal string/integer sen, bukan float. Total order memerlukan format eksplisit12 digit integer, tidak memperluas had harga produk. Quantity1–99 dan maksimum20 jenis dikuatkuasakan server. Malaysia16 negeri/wilayah, postcode string5digit memelihara leading zero.

Checkout menyimpan snapshot nama/SKU/harga/quantity/totals/alamat. Unique checkout key+fingerprint normalized details mencegah duplicate; changed details409, retry sama memulangkan order asal. Category shared locks→product locks tersusun dan atomic transaction memastikan semakan semasa serta deduction sekali. GET cart/checkout tidak mencipta order.

Status: pending_payment→confirmed/cancelled; confirmed→processing/cancelled; processing→completed; completed/cancelled terminal. Cancel lock order→produk termasuk archived, tambah quantity kepada **stok semasa** sekali, cap1,000,000 dan rollback seluruh transaksi jika satu line gagal. payment sentiasa unpaid/manual_demo/is_demo; tiada auto-expiry pending stocks.

Sebelum perubahan users1/categories4/products4/images0. Selepas QA data asal dibanding row hashes private dan kekal sama; orders0/order_items0 dalam aplikasi, tiada QA fixtures sebenar. Hanya MySQL ujian memakai fixtures sintetik/cleanup. Rahsia/backup SQL kekal private .local.

Fasa berikutnya belum diluluskan: contact_messages, profile phone/editing, video/specifications/source_url/preorder dan polisi restore/purge. Cadangan lama subtotal12,2 atau nullable product FK telah digantikan oleh schema Fasa4 diluluskan di atas. Rujuk PHASE_4_DESIGN.md dan qa/PHASE_4_RESULTS.md untuk bukti/batasan.
