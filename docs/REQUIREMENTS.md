# Keperluan dan kebolehkesanan

Tarikh: 17 Oktober 2026. Status: DRAF teknikal untuk semakan pelajar.
Sumber induk: `../EFORGE_FYP_CODEX_MASTER_PROMPT.md`, Seksyen 0–18.
PDF `OCT2026 FYP1 Week 1 Pre Sem Briefing.pdf` belum dibekalkan; keperluan universiti di bawah bersumberkan ringkasan dalam spesifikasi, belum disahkan terus dengan PDF.

| ID | Keperluan | Modul / hasil | Ujian atau bukti dirancang | Status |
|---|---|---|---|---|
| R01 | Klien sebenar, iFYP bertandatangan dan bercop pada Minggu 3 Jumaat | Dokumen pelajar/klien | Borang rasmi dan kebenaran bertulis | PENDING |
| R02 | Login pelanggan dan pentadbir | Authentication + middleware/policies | AUTH01–02 PASS; AUTH03 kemudian | Fasa 2 siap |
| R03 | CRUD berpangkalan data | Categories/products; demo orders create/read/status | CRUD01–03, ORD01/05 PASS | Fasa4 siap; profil/contact belum |
| R04 | Katalog empat kategori, carian, penapis, pagination | Storefront | CAT01–02 PASS | Fasa 3 siap |
| R05 | Cart dan checkout manual/demo | Cart + checkout service | CART01, ORD01–06 PASS | Fasa4 siap; unpaid/demo sahaja |
| R06 | Pesanan milik pengguna sahaja | Customer account + policies | AUTH03, ORD04 PASS | Owner sahaja; asing404/admin customerroute403 |
| R07 | Navigation dan butang berfungsi | Layout dan semua halaman sebenar | NAV01 | Fasa 3 Feature+browser; had di QA results |
| R08 | Responsif dan boleh guna dengan keyboard | Blade/Tailwind tersuai | UI01–02 pada 360/768/1280px | QA Fasa 2/3 dibuat; audit penuh/peranti lain belum |
| R09 | Video promosi/instruksi berizin | Homepage/product media | MEDIA01; pelajar merekod narasi sendiri jika ada | PENDING aset |
| R10 | Reka bentuk asal; tiada theme siap/Wix/WordPress/Shopify | Wireframe dan komponen tersuai | Semakan reka bentuk pelajar | PENDING wireframe |
| R11 | Sitemap, flowchart, ERD, storyboard dan progress book | Draf teknikal + hasil asal pelajar | Semakan pelajar/penyelia, bukti sebenar bertarikh | DRAF sahaja |
| R12 | Sekurang-kurangnya 80% fungsi siap untuk pembentangan | MVP hujung ke hujung | UAT; bukan kiraan halaman semata-mata | Belum dicapai |
| R13 | Keselamatan, validasi, harga/stok daripada server | Requests/policies/transactions | SEC01–02, ORD02–06 PASS | Fasa4 transactional locks/idempotency/restock dan session concurrency diuji |

Fasa1–4 diluluskan dan siap secara teknikal pada18 Oktober2026. Fasa4 menambah cart/checkout/history/adminstatus kepada katalog/CRUD/private media Fasa3. Suite112/1122 PASS; rujuk qa/PHASE_4_RESULTS.md untuk liputan, concurrency sebenar dan batasan. Fasa5 belum diluluskan. R10: reka bentuk bantuan teknikal diluluskan dalam chat; pelajar masih menghasilkan/mendokumenkan sumbangan asal dan UAT untuk penilaian. Tiada dakwaan80% atau hasil akademik asal direka.

Tiada pembayaran sebenar, butiran bank rekaan, testimoni rekaan, deployment awam, scraping atau penggunaan aset EFORGE. Mata wang sistem dicadangkan MYR, format `RM 1,999.00`.
