# Fasa 2 — reka bentuk UI dan authentication

Tarikh: 18 Oktober 2026, Asia/Kuala_Lumpur.
Status: **DILULUSKAN DAN DIIMPLEMENTASIKAN**, 18 Oktober 2026. Pindaan Explore → Shop diterapkan; pengguna turut meluluskan pelan dan pelaksanaan dalam chat yang sama. Bukti QA: ENVIRONMENT.md dan qa/.

Pengguna telah meluluskan permulaan Fasa 2 dan meminta dua website sebagai rujukan visual. Skop Fasa 2 mengikut master dan pelan sedia ada: UI shell asal serta register/login/logout dan perlindungan admin. Semua teks website dalam English; penerangan teknikal dan dokumentasi kekal Bahasa Melayu. Folder projek asal dan master dikekalkan.

## Sumber dan tafsiran

Kedua-dua rujukan dibuka terus dalam browser pada 18 Oktober 2026. Pemerhatian ini berkenaan reka bentuk, bukan pengesahan fakta perniagaan.

| Rujukan | Yang diperhatikan | Yang diadaptasi |
|---|---|---|
| https://www.ferrari.com/en-MY | Hero video/foto memenuhi viewport, navigasi gelap yang ringkas, tajuk uppercase dan CTA padat, seksyen visual besar | Hero yang berani, fokus pada satu subjek, kontras dan hierarki yang jelas |
| https://resilient-rule-800081.framer.app/ | Fellside Cycles: latar krim, hijau gelap/lime, tajuk tebal, spacing luas, komposisi foto besar dan penerangan ringkas | Kejelasan kandungan, aksen lime terkawal dan rentak seksyen editorial |

Rujukan Framer menawarkan template, tetapi projek ini **tidak menggunakan template, source code atau builder Framer**. Tiada logo, foto, video, copy, harga, angka pelanggan, alamat atau perkhidmatan Ferrari/Fellside dipindahkan. EFORGE kekal calon klien; tiada asetnya digunakan.

## Pilihan arah dan cadangan

| Pilihan | Kelebihan | Trade-off |
|---|---|---|
| **Gabungan: cinematic hero + editorial content (dicadangkan)** | Menggabungkan kesan visual Ferrari dengan kejelasan Framer; boleh dikembangkan kepada shop kemudian | Perlu menjaga kontras teks hero dan konsistensi antara seksyen gelap/cerah |
| Cinematic sepenuhnya | Pengalaman lebih dramatik dan berfokus pada imej | Borang dan maklumat katalog boleh terasa tenggelam jika semua skrin terlalu gelap |
| Editorial cerah sepenuhnya | Sangat mudah dibaca, ringan dan sesuai untuk borang | Kurang menonjolkan arah visual Ferrari yang diminta |

Cadangan gabungan ialah reka bentuk baharu untuk mobiliti elektrik, bukan salinan halaman rujukan. Mockup raster yang disediakan ialah konsep untuk semakan; label/imej bukan inventori atau testimoni sebenar.

![Konsep homepage untuk semakan](design/phase-2-homepage-concept.png)

Mockup dijana menggunakan built-in imagegen, bukan screenshot website yang sudah diimplementasikan. Ringkasan brief penjanaan: premium cinematic electric-mobility homepage, hero e-bike graphite tanpa jenama dan headline "Move forward. Ride electric.", navigasi gelap, aksen lime dan seksyen kategori berwarna krim; semua teks English, tiada harga/stok/testimoni/jenama klien. Imej konsep bukan aset asal pelajar atau produk sebenar. Lihat provenance dalam [design/phase-2-concept-prompt.md](design/phase-2-concept-prompt.md).

## Sistem visual yang dicadangkan

- Charcoal `#101714`, forest `#153D2E`, warm cream `#F4F1E8`, lime `#CEF43B`, putih `#FFFFFF`.
- Hero gelap dengan imej konsep e-bike tanpa jenama, tajuk besar di kiri, satu primary CTA lime dan satu pautan sekunder. Teks kekal HTML sebenar dalam implementasi.
- Seks­yen bawah berwarna krim, teks gelap, divider nipis dan whitespace yang memberi ruang kepada kandungan. Tiada statistik, harga atau stok rekaan.
- Heading geometric sans tebal, body sans yang jelas. Font open-license akan disimpan setempat bersama lesen; tiada panggilan font pihak ketiga ketika website digunakan.
- CTA padat dengan radius sederhana; warna lime untuk tindakan utama sahaja. Icons SVG konsisten; focus ring jelas pada kedua-dua tema.
- Satu entrance transition ringkas, hover/focus dan menu interaction; hormati reduced motion. Hero statik dahulu, tanpa autoplay video atau carousel yang tiada tujuan.

## Wireframe setiap skrin

### Home `/`

```text
HEADER: Electric Mobility Store | Shop | About | Sign in | Create account
HERO GELAP: "Move forward. Ride electric."
             intro ringkas + Shop mobility -> #shop
             pautan About this demo -> /about
             imej konsep e-bike tanpa jenama + label concept/demo
SHOP PREVIEW (#shop): "Find your way to move."
             empat kategori sebagai seksyen maklumat statik
             Electric Bicycle / Electric Bike / Electric Scooter / Electric Motorcycle
ABOUT STRIP: tujuan prototaip + CTA Create account
FOOTER: Academic Demo + Home/About/account links yang benar-benar tersedia
```

Kategori dalam Fasa 2 bukan katalog database. Boleh dibuka sebagai detail/accordion penerangan neutral di halaman sama; tiada harga, model sebenar, availability, Add to Cart atau route shop kosong. Label demo jelas tetapi tidak menguasai visual.

Pindaan pengguna: semua label navigasi "Explore" diganti "Shop", dan CTA "Explore mobility" menjadi "Shop mobility". Pautan Fasa 2 menuju seksyen `/#shop` yang mengandungi pengenalan empat kategori; Fasa 3 kelak memperkenalkan route katalog `/shop` sebenar. Ini mengekalkan destinasi berfungsi tanpa menyamar sebagai katalog/inventori siap. Mockup PNG asal masih memaparkan label sebelum pindaan; spesifikasi bertulis dan implementasi mesti menggunakan "Shop".

### About `/about`

Header/footer yang sama; intro tujuan projek, empat jenis mobiliti, notis academic demo dan status kandungan berizin. Tiada kisah perniagaan, testimoni, lokasi atau client partnership direka.

### Register `/register`

Layout dua lajur pada desktop: panel visual konsep di kiri, borang krim di kanan. Mobile: borang didahulukan, panel visual dikecilkan atau disembunyikan. Fields Name, Email, Password, Confirm password; butang Create account; link Sign in; error validation dekat field. Tiada pemilihan role atau pendaftaran admin.

### Customer sign in `/login`

Bahasa dan susun atur konsisten dengan register. Email, Password, Remember me, Sign in, pautan Create account. Tiada pautan forgot password sehingga aliran emel/reset benar-benar disediakan. Boleh toggle password visibility dengan label aksesibiliti dan type=button.

### Admin sign in `/admin/login`

Visual lebih ringkas dalam sistem yang sama; jelas "Administrator sign in". Email/password; tiada pautan daftar admin. Berkongsi Laravel session guard, tetapi endpoint hanya menerima role admin. Credential salah atau role salah menggunakan mesej umum.

### Account `/account`

Halaman asas pengguna yang telah login: nama/email sendiri, status academic demo dan logout. Menu akaun menunjukkan sesi sebenar. Tiada butang orders/profile editing yang belum berfungsi. Pengurusan profil/order penuh kemudian.

### Admin `/admin`

Landing admin asas dilindungi auth dan role; identiti admin, pengesahan akses dan logout. Tiada statistik jualan palsu atau CRUD button mati. CRUD/dashboard operasi menunggu Fasa 3 dan fasa pesanan.

### Forbidden 403

Paparan ringkas yang konsisten: Access denied, penerangan neutral dan pautan Home/account. Customer yang membuka URL admin ditolak server-side.

## Reka bentuk authentication

- Laravel auth primitives/session guard; tiada starter UI atau package auth baru tanpa keperluan sebenar.
- Migration tambahan sahaja untuk `users.role`, string default `customer` dengan indeks. Migration asal tidak ditulis semula atau di-rollback; tiada reset data.
- Registration hanya mencipta `customer` walaupun request menghantar role lain. Role tidak mass-assignable daripada borang awam.
- Email unik dan dinormalisasi lowercase; password sekurang-kurangnya 8 aksara, maksimum 72 bait serta confirmation, hashed melalui Laravel. Had bait shared register/login/CLI mengelakkan truncation bcrypt; regression ASCII/multibait lulus.
- Successful login/registration regenerate session; logout menggunakan POST + CSRF, invalidate session dan regenerate CSRF token.
- Login customer/admin menggunakan throttling berasaskan email ternormal + IP, cadangan 5 percubaan gagal dalam 60 saat. Pendaftaran juga rate-limited. Session/cache file sedia ada mencukupi untuk localhost.
- Guest pada account diarahkan login; guest pada admin diarahkan admin login. Customer yang cuba admin menerima 403, bukan hanya menu disembunyikan.
- Admin diwujudkan melalui command interaktif `app:create-admin`: name/email dan hidden password/confirmation. Tiada credential dalam seed/repo/chat; jangan silently promote akaun sedia ada.
- Remember me hanya jika diimplementasi dan diuji. Tiada emel sebenar, password reset, social login atau email verification dalam skop ini.

## Laluan dan akses

| Method | Route | Akses / tujuan |
|---|---|---|
| GET | /, /about | Public, shell asal |
| GET/POST | /register | Guest, customer registration |
| GET/POST | /login | Guest, customer sign in |
| POST | /logout | Auth + CSRF |
| GET | /account | Auth, akaun sendiri |
| GET/POST | /admin/login | Guest, admin authentication |
| GET | /admin | Auth + admin middleware |

Selepas login Fasa 2, customer ke account dan admin ke admin landing, iaitu satu-satunya protected landing yang tersedia bagi setiap role. Intended URL dibersihkan supaya external/wrong-role redirect tidak diterima. Return-to-checkout diperkenalkan ketika checkout dibina. Pautan navigation bergantung pada role/sesi sebenar.

## Skop fail dijangka

Views layout/components dan auth/account/admin baharu; homepage, CSS/JS dan web routes sedia ada diubah dalam skop Fasa 2. Controllers, Form Requests, admin middleware, console provisioning command, migration role, tests dan dokumentasi ditambah. Master tidak berubah. Tiada worktree/projek lain atau commit/push automatik.

Imej konsep akan dijana atau menggunakan aset pelajar berizin dan disimpan setempat; provenance direkod. Ia bukan gambar produk jualan atau hasil asal pelajar. Tiada salinan/hotlink aset rujukan. PHP/Node dependencies tambahan tidak dijangka.

## Pelan verifikasi dan kriteria penerimaan

1. Jalankan baseline suite/build sebelum implementasi; pastikan MySQL tersedia tanpa reset data.
2. Wujudkan DB MySQL **emobility_fyp_testing** berasingan. Jangan sambungkan RefreshDatabase kepada DB aplikasi. Paksa nama DB dan DB_URL dalam kedua-dua env/server sources; tambah guard supaya suite destructive tidak boleh menyentuh nama DB lain.
3. Ujian register/login/logout, invalid/duplicate email/password, session security, intended redirects, rate limit, role injection, guest/customer/admin access dan provisioning CLI. Tiada admin sebenar perlu dicipta untuk ujian; fixtures sintetik pada DB ujian sahaja.
4. Test views/route yang disediakan dan navigation sebenar. Home/About/auth/account/admin/403 berbahasa English.
5. Build Vite, PHP lint/style, suite penuh dan semakan dependency relevan. Hanya rekod PASS apabila command dijalankan.
6. Browser pada 360/768/1280px: tiada horizontal overflow, form readable, keyboard/focus, mobile menu, error dan password toggle. Warna/overlay diuji kontras; reduced motion dihormati.
7. Semakan kod bebas dan satu batch pembetulan isu material; laporkan batasan/pending.

## Had fasa

Tiada katalog DB, products/categories CRUD, cart, checkout, orders, contact submissions, video berizin, deployment atau transaksi sebenar dalam Fasa 2. Empat kategori hanya pengenalan visual sehingga Fasa 3. Fasa seterusnya tetap memerlukan pengesahan pengguna.

## Gate kelulusan

Master Seksyen 10 menyatakan: "Create original page wireframe descriptions in docs first; obtain student's approval before building every screen."

Pengguna menyemak design dan menyatakan: "Ok aku setuju dengan design yang hg suggest tu cuma tukar explore ke Shop." Pengguna kemudian meluluskan pelan dan berkata "Alright proceed buat dalam chat ni". Gate reka bentuk/pelan telah dipenuhi; [PHASE_2_PLAN.md](PHASE_2_PLAN.md) dilaksanakan. Tiada Fasa 3 dimulakan.
