# Semakan pelan Fasa 5

Tarikh: 2 November 2026, Asia/Kuala_Lumpur.
Status: skop QA/kemasan diluluskan pengguna dengan "Proceed" dan dilaksanakan pada 2 November 2026. Hasil serta checklist penutupan semasa mengatasi jangkaan pelan di bawah: [PHASE_5_RESULTS.md](qa/PHASE_5_RESULTS.md). Multimedia berizin masih pending. Checklist asal di bawah ialah rekod perancangan, bukan status ujian semasa.

## Keputusan skop

Pengguna menyasarkan siap hari ini dan memilih: "Belum ada; dahulukan QA dan kemasan" bagi aset/video klien. Fokus yang dicadangkan ialah menutup jurang QA dan membaiki masalah pada perjalanan sedia ada. Rupa forest/paper/lime, font Outfit, Laravel/Blade dan aliran demo dikekalkan.

Pilihan yang dinilai:

1. QA dan kemasan dahulu: boleh bergerak tanpa aset klien, tetapi multimedia kekal pending. Ini pilihan pengguna.
2. Multimedia dan QA serentak: melengkapkan skop asal Minggu 5 apabila video, gambar dan izin tersedia; tidak sesuai sebagai prasyarat kerja hari ini kerana input belum ada.

Semakan ini menggunakan spesifikasi master Seksyen 0, 6, 11–16; PRODUCT.md; DESIGN.md; docs/DEVELOPMENT_PLAN.md; docs/TEST_PLAN.md; docs/STUDENT_AND_CLIENT_CHECKLIST.md; rekod qa/PHASE_4_RESULTS.md; serta source halaman, route, navigasi dan JavaScript yang dibaca pada tarikh ini.

## Penemuan yang menentukan pelan

| Penemuan | Bukti | Implikasi |
|---|---|---|
| Tiada pemain video pada Home | resources/views/home.blade.php; carian MP4/WebM/VTT/MOV dalam public tidak memulangkan fail | MEDIA01 kekal PENDING; jangan mendakwa Fasa 5 penuh selesai |
| Navigasi mobile bergantung pada JavaScript | resources/css/phase-two.css menyembunyikan .site-nav:not(.is-open) pada <=900px; resources/js/phase-two.js mengawal toggle; header tiada fallback no-JS | Baiki kebolehcapaian pautan mobile tanpa JS dan uji menu dengan JS; penemuan source, belum reproduksi browser baharu |
| Liputan QA lama terhad pada sampel | docs/TEST_PLAN.md dan qa/PHASE_4_RESULTS.md | Tambah pemeriksaan no-JS, imej gagal, aset lambat, keyboard, teks panjang dan zoom; jangan ulang audit tanpa had |
| Ruang cakera pulih selepas kegagalan awal | Bacaan awal 2,424,832 bait; bacaan semula 23:17 MYT: 2,359,803,904 bait, kira-kira 2.2 GiB | Halangan ruang awal tidak lagi aktif; semak lagi sebelum backup/build. Tiada fail dipadam oleh agen |
| Servis belum disahkan tersedia | Pemeriksaan listener 8000/3306 tidak memulangkan listener pada masa semakan | Semak dan hidupkan instance sedia ada selepas ruang pulih; jangan initialize atau reset database |
| Profile edit, Contact dan customer directory belum dibina | routes/web.php dan account/index.blade.php; dokumen Fasa 4 | Catat jurang keseluruhan projek; jangan menambah modul ini secara senyap ke kerja polish |

112 tests / 1,122 assertions PASS ialah bukti Fasa 4 pada 18–19 Oktober, bukan hasil rerun semasa semakan ini. Tiada skor accessibility atau dakwaan WCAG diberikan tanpa pemeriksaan runtime.

## Urutan kerja yang dicadangkan

### 1. Pulihkan keupayaan menjalankan QA

- [x] Semak ruang cakera; bacaan terkini kira-kira 2.2 GiB kosong. Kekalkan sasaran praktikal sekurang-kurangnya 1 GB kosong sebelum kerja runtime; ini anggaran operasi, bukan had framework.
- [ ] Semak status Git; simpan perubahan Fasa 4 yang belum commit dan fail untracked dalam rekod/backup bersasar selepas ruang tersedia. Jangan menimpa backup lama.
- [ ] Semak PHP, dependencies, MySQL sedia ada dan boot aplikasi; guna scripts/Start-Database.ps1 mengikut docs/ENVIRONMENT.md jika perlu.
- [ ] Sahkan ujian menggunakan emobility_fyp_testing sahaja, APP_ENV=testing dan DB_URL kosong seperti phpunit.xml. Jangan migrate:fresh/reset atau gunakan data aplikasi untuk QA.
- [ ] Jalankan baseline suite sekali; jika gagal, rekod sebab sebelum perubahan UI.

### 2. Audit satu pusingan yang meliputi perjalanan pengguna

- [ ] Semak 360px, 768px dan 1280px: Home, Shop/empty search, product, auth, account, cart, checkout/error, My Orders, admin list/detail dan editor produk.
- [ ] Semak keyboard: skip link, menu mobile, Escape/focus return, password toggle, susunan fokus, input/error dan tindakan pesanan.
- [ ] Cuba no-JS pada mobile dan desktop untuk navigasi serta borang cart/auth/checkout; pastikan semua pautan penting masih boleh dicapai.
- [ ] Cuba tajuk produk dan email panjang, zoom 200%, imej hilang, stok habis/produk unavailable, cart kosong, pesanan kosong dan validasi alamat.
- [ ] Semak aset lambat, loading/submit, Back/pageshow dan refresh confirmation tanpa membuat pesanan berganda. Gunakan rekod sintetik pada database ujian sahaja.
- [ ] Selesaikan semakan file chooser upload browser yang belum dibuktikan pada Fasa 3 jika runtime membenarkan; catat NOT_VERIFIED jika tidak dijalankan.
- [ ] Rekod isu mengikut impak: menghalang demo, menyukarkan penggunaan, atau kemasan kecil. Screenshot hanya keadaan yang memberi bukti berguna.

### 3. Baiki dalam satu batch

Fail sasaran dijangka: resources/views/components/site-header.blade.php, resources/css/phase-two.css, resources/js/phase-two.js bagi navigasi; resources/css/phase-three.css dan phase-four.css serta Blade berkaitan hanya apabila audit menemui isu sebenar.

- [ ] Jadikan pautan navigasi mobile tersedia tanpa JS; dengan JS, kekalkan menu tertutup awal, toggle, aria-expanded, Escape dan fokus yang berfungsi.
- [ ] Baiki masalah overflow, fokus, label/error, loading, imej fallback atau salinan English yang benar-benar ditemui; jangan reka semula keseluruhan UI.
- [ ] Untuk perubahan tingkah laku, tambah regression test yang membuktikan hasil pengguna dan semakan browser yang relevan. Perubahan spacing/copy sahaja cukup dengan pemeriksaan visual bersasar.
- [ ] Kekalkan demo notices, server validation, pemilikan order, stok/transaksi, idempotency dan payment unpaid/manual_demo. Tiada perubahan schema dijangka.
- [ ] Hadkan kepada satu batch pembaikan dan satu pusingan pengesahan bersasar; jika blocker baharu ditemui, rekod skop dan anggaran semula.

### 4. Buktikan hasil dan serahkan rekod

- [ ] Jalankan php artisan test, npm.cmd run build, vendor/bin/pint --test, composer check-platform-reqs dan php artisan route:list selepas perubahan selesai; guna kaedah Windows sedia ada untuk Pint.
- [ ] Semak HTTP aset sebenar dan console, bersama aliran customer Shop → cart → auth → checkout → confirmation → history serta admin status/cancel menggunakan fixture sintetik terasing.
- [ ] Ulang semakan browser hanya pada pembaikan dan aliran yang terjejas, pada viewport berkaitan. Bersihkan fixture milik QA secara tepat.
- [ ] Tulis docs/qa/PHASE_5_RESULTS.md dengan PASS/FAIL/NOT_RUN, screenshot, fail berubah, keputusan command dan batasan sebenar.
- [ ] Kemas kini docs/TEST_PLAN.md, docs/DEVELOPMENT_PLAN.md dan README.md berdasarkan hasil, bukan jangkaan. Sediakan langkah demo untuk pengguna; UAT sebenar kekal milik pelajar/klien.

## Takrif siap dan baki

"QA dan kemasan Fasa 5 siap" memerlukan tiada blocker demo berbaki dalam skop, navigasi/borang utama boleh digunakan dengan keyboard dan no-JS, tiada overflow tidak disengajakan pada viewport diperiksa, suite/build lulus baharu, serta keputusan dan batasan didokumenkan.

"Fasa 5 penuh siap" turut memerlukan video promosi/instruksi berizin yang boleh dimainkan dengan controls, caption/transkrip yang sesuai dan poster/fallback. Aset, izin dan narasi pelajar belum tersedia; perkara ini kekal PENDING. Jangan isi dengan video/jenama klien yang tidak diizinkan atau suara AI.

Anggaran awal selepas ruang dan servis tersedia: 10–15 minit baseline; 20–30 minit audit; 20–40 minit pembaikan; 15–25 minit pengesahan/dokumentasi. Jumlah 65–110 minit, berubah mengikut isu sebenar. Oleh sebab semakan bermula sekitar 23:14 MYT, siap keseluruhan sebelum tengah malam 2 November tidak boleh dijanjikan.

Pelaksanaan, commit/push dan deployment ialah keputusan berasingan. Semakan ini tidak membuat commit/push/deploy atau mengubah database. Skop pembaikan konkrit dalam dokumen ini disediakan untuk semakan sebelum pelaksanaan menurut gate fasa projek.
