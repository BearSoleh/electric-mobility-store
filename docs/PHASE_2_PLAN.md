# Phase 2 Implementation Plan

> **For agentic workers:** REQUIRED SUB-SKILL: Use superpowers:executing-plans untuk pelaksanaan inline yang dicadangkan, atau superpowers:subagent-driven-development jika pengguna memilih delegasi. Laksanakan task mengikut urutan dan rekod hasil sebenar dengan checkbox. Jangan mulakan pelaksanaan sebelum semakan pelan pengguna.

**Goal:** Implementasikan UI asal yang diluluskan, menggunakan label Shop, serta authentication pelanggan/admin yang boleh diuji pada MySQL setempat.

**Architecture:** Laravel monolith sedia ada dengan Blade tersuai, komponen layout, Vanilla JavaScript dan Tailwind/Vite. Laravel session guard bersama Form Requests, throttling dan role middleware; migrations tambahan sahaja. Tiada starter theme/auth package baru.

**Tech Stack:** PHP 8.3.8, Laravel 13.37.0, MySQL 8.4.9, Node 24, Vite 8/Tailwind 4, PHPUnit 12.

**Spec:** [PHASE_2_DESIGN.md](PHASE_2_DESIGN.md), reka bentuk diluluskan pengguna pada 18 Oktober 2026 dengan Explore → Shop; master `../EFORGE_FYP_CODEX_MASTER_PROMPT.md` kekal autoriti utama.

## Global Constraints

- Folder sedia ada `C:\Users\USER\Desktop\FYP Project Website` sahaja; jangan cipta worktree/projek lain atau ubah master.
- Website dalam English; penjelasan/dokumentasi Bahasa Melayu.
- Brand sementara: Electric Mobility Store — Academic Demo; tiada aset EFORGE/Ferrari/Fellside, template atau hotlink.
- Nav **Shop**, CTA **Shop mobility**, destinasi `/#shop` yang berfungsi sebagai category preview; tiada katalog DB atau checkout dalam fasa ini.
- Tiada wipe/reset DB aplikasi, transaksi sebenar, contact pelanggan, deployment, commit/push atau Fasa 3 secara automatik.
- Tiada credential dalam chat/repo. Admin melalui CLI interaktif, bukan pendaftaran awam atau seed hard-coded.
- `.env`/`.local` kekal diabaikan Git. DB ujian berasingan; synthetic data sahaja, bukan akaun sebenar.
- Preserve baseline Fasa 1 dengan backup setempat di `.local/backups/phase-2/` sebelum fail app sedia ada diubah; jangan overwrite backup sedia ada.

## Review Focus

1. Environment shell/DB_URL salah: paksa kedua-dua env/server, guard nama/connection DB sebelum transaction test; tiada migrate:fresh atau wipe.
2. Registration role injection dan customer login pada admin endpoint: customer kekal customer, admin login menolak role salah dengan mesej umum, URL admin diprotek server-side.
3. Password/session/intended redirect/remember cookies: hashing, session regeneration, POST logout/CSRF dan destinasi role sesuai, termasuk intended admin URL untuk customer.
4. CLI provisioning: password hidden/confirmed, duplicate email gagal tanpa promote/overwrite user, invalid input gagal tanpa write separa.
5. Mobile/navigation/asset readiness: tiada link mati, menu keyboard/focus boleh digunakan, semua CTA Shop ke #shop yang wujud, imej konsep dilabel, font/media hanya setempat.

## Task 1 — Baseline dan pengasingan database ujian

**Files**
- Create: `tests/Support/TestDatabaseGuard.php`, `tests/Concerns/UsesIsolatedDatabaseTransactions.php`, `tests/Feature/TestDatabaseSafetyTest.php`.
- Modify: `phpunit.xml` hanya jika pengesahan memerlukan pengukuhan; nilai DB sedia ada mesti dikekalkan terasing.
- Local only: `.local/setup/Prepare-Test-Database.php`, `.local/backups/phase-2/` dan `.local/logs/`.

**Interfaces**
- Consumes: `.env` aplikasi, local MySQL recovery record tanpa output secrets, `emobility_fyp` dan guard env/server sedia ada.
- Produces: MySQL `emobility_fyp_testing`; `TestDatabaseGuard::assertSafe(): void` dan trait `UsesIsolatedDatabaseTransactions` untuk semua DB tests kemudian.

- [x] Jalankan baseline `php artisan test`, `npm.cmd run build`, `composer check-platform-reqs`, `php artisan migrate:status`. Expected: baseline lulus; jika servis berhenti, gunakan `scripts/Start-Database.ps1` tanpa menginisialisasi semula.
- [x] Backup fail tracked/source yang akan diubah ke path baharu dalam `.local/backups/phase-2/`; semak SHA256 master asal. Expected: tiada file asal hilang/backup ditindih.
- [x] Sediakan DB ujian baharu/sintetik dan permission akaun projek untuk DB itu sahaja. Jika DB tersebut sudah wujud, audit dahulu dan berhenti jika ia mengandungi data yang tidak dikenal pasti. Credentials hanya setempat.
- [x] Tulis ujian guard sebelum implementasi: `test_rejects_application_database_before_any_query()` menjangka RuntimeException bagi `emobility_fyp`; `test_accepts_only_mysql_testing_database()` menerima mysql + emobility_fyp_testing + testing environment. Ujian guard tidak query DB aplikasi.
- [x] Jalankan `php artisan test --filter=TestDatabaseSafetyTest`. Expected: FAIL kerana guard belum tersedia.
- [x] Implement guard yang membaca resolved connection database tanpa menyambung, mewajibkan environment testing, connection mysql dan database tepat emobility_fyp_testing. Trait membungkus `DatabaseTransactions::beginDatabaseTransaction()` dengan guard sebelum transaction; rollback semua fixture selepas test. Tiada RefreshDatabase/migrate:fresh.
- [x] Jalankan guard tests dan migration standard terhadap DB ujian secara eksplisit. Expected: guard PASS, database aplikasi/data sedia ada kekal, DB ujian bersedia. Rekod hasil dalam audit.

## Task 2 — Authentication dan authorization yang lengkap

**Files**
- Create: `database/migrations/2026_10_18_000001_add_role_to_users_table.php`.
- Create: `app/Http/Controllers/Auth/RegisteredUserController.php`, `app/Http/Controllers/Auth/AuthenticatedSessionController.php`.
- Create: `app/Http/Requests/Auth/RegisterRequest.php`, `app/Http/Requests/Auth/LoginRequest.php`, `app/Http/Middleware/EnsureUserIsAdmin.php`.
- Create: `app/Console/Commands/CreateAdmin.php`.
- Create: `resources/views/layouts/app.blade.php`, `resources/views/layouts/auth.blade.php`, `resources/views/components/site-header.blade.php`, `resources/views/components/site-footer.blade.php`, `resources/views/components/form-input.blade.php`.
- Create: `resources/views/auth/login.blade.php`, `resources/views/auth/register.blade.php`, `resources/views/account/index.blade.php`, `resources/views/admin/index.blade.php`, `resources/views/errors/403.blade.php`.
- Create: `tests/Feature/AuthenticationTest.php`, `tests/Feature/AdminAccessTest.php`, `tests/Feature/AdminProvisioningTest.php`.
- Modify: `app/Models/User.php`, `bootstrap/app.php`, `app/Providers/AppServiceProvider.php`, `routes/web.php`.

**Interfaces**
- Consumes: guard/transaction trait dan DB ujian Task 1; Laravel User/session auth standard.
- Produces: route names `register`, `register.store`, `login`, `login.store`, `logout`, `account`, `admin.login`, `admin.login.store`, `admin.dashboard`; middleware alias `admin`; `User::isAdmin(): bool`; command `app:create-admin`.
- Controllers: register `create(): View`, `store(RegisterRequest): RedirectResponse`; session `create(): View`, `store(LoginRequest): RedirectResponse`, `createAdmin(): View`, `storeAdmin(LoginRequest): RedirectResponse`, `destroy(Request): RedirectResponse`.
- Requests: `RegisterRequest::rules(): array` dan email normalization; `LoginRequest::authenticate(bool $adminOnly = false): void` dengan normalized email, password, remember, throttling; adminOnly hanya ditetapkan controller, bukan input user.

- [x] Tulis tests sebelum controller/middleware: registration sah -> auth + DB customer/password hash; invalid/duplicate email/password confirmation -> validation errors; payload role=admin -> stored customer.
- [x] Tambah tests login sah/salah, email mixed case, remember cookie, login throttle selepas 5 gagal/60s, registration rate-limit, logout sesi tamat dan guest redirect dari account.
- [x] Tambah tests guest /admin -> /admin/login, customer /admin ->403, customer credential pada admin login -> tidak login, admin boleh login/dashboard; customer tidak boleh menyelinap melalui intended admin URL. Assert halaman tidak mendedahkan password.
- [x] Tambah tests CLI input hidden/confirmation, user admin sah, email duplicate/invalid -> nonzero exit tanpa perubahan role atau write separa. Jangan cipta admin sebenar dalam DB aplikasi sebagai sebahagian tests.
- [x] Jalankan `php artisan test --filter="AuthenticationTest|AdminAccessTest|AdminProvisioningTest"`. Expected: FAIL kerana route/role/command belum tersedia.
- [x] Tambah migration role string default customer dengan indeks; `User::isAdmin()` membandingkan role tepat admin. Role tidak dimasukkan dalam public fillable fields. Tiada perubahan migration asal.
- [x] Implement Form Requests/controllers dengan Laravel hashing/session guard, password min:8+confirmed, email lowercase/trim/unique, session regeneration dan safe role-aware redirects. Kegagalan credential/role menggunakan mesej umum.
- [x] Implement named rate limits: login 5 failed attempts/60s berasaskan normalized email+IP; registration 5 requests/minute per IP. Logout POST+CSRF, invalidate session, regenerate token. Tiada email/reset/social auth.
- [x] Implement alias admin dan guest/auth redirect rules dalam bootstrap. Provisioning CLI menggunakan hidden password/confirmation, validation dahulu, transaction, duplicate abort; tiada role upgrade senyap.
- [x] Bina skrin auth/account/admin/403 dan shell asas berdasarkan spec diluluskan, dengan input labels/error, password toggle yang berfungsi dan navigation mengikut role. Tiada fake dashboard counters atau dead links.
- [x] Jalankan tests berkaitan dan suite penuh. Expected: PASS. Jalankan migration tambahan pada DB aplikasi hanya selepas suite lulus dan audit backup; tiada drop/reset jadual/data. Jangan provision admin sebenar tanpa tindakan pengguna.

## Task 3 — Homepage, Shop preview dan shared visual system

**Files**
- Modify: `resources/views/home.blade.php`, `resources/css/app.css`, `resources/js/app.js`, `routes/web.php` dan komponen/layout Task 2.
- Create: `resources/views/about.blade.php`, `public/images/demo/` assets dan provenance, `public/fonts/` dengan license, `tests/Feature/PublicPagesTest.php`.
- Modify: `tests/Feature/HomeTest.php` mengikut perubahan UI sebenar, bukan membuang label academic demo.
- Create: `PRODUCT.md`, `DESIGN.md` untuk konteks dan token visual yang telah diluluskan.

**Interfaces**
- Consumes: layout/navigation/route names Task 2 dan mockup `docs/design/phase-2-homepage-concept.png` dengan pindaan label Shop.
- Produces: `home`, `about` routes; `/#shop` section dengan empat kategori; mobile menu dan password toggle JavaScript accessible, tanpa framework tambahan.

- [x] Tulis/update public tests: GET / dan /about ->200; hero English, academic label dan header Shop ditemui; CTA href menuju /#shop yang wujud; keempat-empat kategori ada; tiada harga/stock/checkout atau brand klien. Semua link yang ditawarkan mesti resolve.
- [x] Jalankan `php artisan test --filter="HomeTest|PublicPagesTest"`. Expected: FAIL pada route/copy/Shop section yang belum tersedia.
- [x] Jana hero/photo konsep dan category images original tanpa text baked-in/jenama; simpan setempat, label concept/demo dan rekod prompt/provenance. Jangan jadikan screenshot mockup sebagai seluruh UI. Simpan font geometric sans open-license bersama license. Tiada remote image/font runtime.
- [x] Bina hero gelap, heading “Move forward. Ride electric.”, CTA **Shop mobility**, navigation **Shop**, dan section #shop krim berdasarkan mockup. Empat kategori hanya overview/accordion berfungsi; tiada fake item/price/cart action.
- [x] Bina About neutral dan footer sebenar, shared auth visuals, mobile menu dengan aria-expanded/Escape/focus return, input error/password visibility, reduced motion dan focus states. Jangan tambah kandungan business yang tidak disahkan.
- [x] Jalankan frontend build dan public/full tests. Expected: build exit0, suite PASS. Semak media/font boleh dimuatkan melalui localhost.

## Task 4 — QA, semakan bebas dan handover Fasa 2

**Files**
- Update: `README.md`, `docs/ENVIRONMENT.md`, `docs/TEST_PLAN.md`, `docs/STUDENT_AND_CLIENT_CHECKLIST.md`, `docs/DEVELOPMENT_PLAN.md`, `docs/DECISIONS.md`, pelan ini.

**Interfaces**
- Consumes: app penuh Fasa 2, fixture tests terasing, hasil build dan visual system.
- Produces: bukti verifikasi sebenar, arahan demo selamat, blocker/pending dan cadangan tunggal Fasa 3 untuk kelulusan.

- [x] Jalankan `php artisan test`, `npm.cmd run build`, `composer validate --no-check-publish`, `composer check-platform-reqs`, `php vendor/bin/pint --test` dan syntax checks PHP baharu. Expected: exit0; laporkan tests/count sebenar, bukan ramalan.
- [x] Semak browser desktop/tablet/mobile 1280/768/360px dalam satu batch: home, shop anchor, about, register, login/admin login, validation errors, keyboard/menu/toggle dan account/admin/403 pada role yang betul. Uji app dengan synthetic browser account pada DB ujian sahaja, atau dokumentasi manual jika memerlukan akaun pengguna sebenar; jangan cipta credential hard-coded.
- [x] Semak contrast/readability, local image/font loading, console errors, overflow, links dan CSRF/role gates; fix semua isu material dalam satu batch, rebuild dan sahkan satu round lagi.
- [x] Semakan kod bebas dengan scope spec dan screenshot sebenar. Tindak isu penting, tambah regression test bagi bug behavior dan jalankan semula suite. Jangan merge/push/commit automatik.
- [x] Pastikan .env/.local/test logs tidak tracked, fail rahsia HTTP404, master hash sama dan tiada data aplikasi/klien dipadam.
- [x] Update docs dan laporan BM: apa berubah/kenapa, fail utama, ujian sebenar, limitations dan cara menjalankan/provision admin tanpa berkongsi password. Tiada claim klien atau evidence pelajar direka.
- [x] Berhenti selepas Fasa 2. Cadangkan Fasa 3 katalog/admin CRUD dan tunggu pengesahan pengguna.

## Semakan pelan

Plan self-review: semua skrin dan auth requirements spec dipetakan; Shop ialah pindaan diluluskan; tiada commerce creep. Test transaction dipilih berbanding schema reset untuk menghormati larangan wipe. Migration users role bersifat additive. Dependency task: guard+test DB -> auth/roles -> visual shell penuh -> QA.

**Kaedah dicadangkan:** saya melaksanakan terus dalam chat ini, task demi task, kemudian satu semakan kod bebas. Ini mengekalkan konteks fail yang saling bergantung dan mengurangkan pertukaran ejen. Alternatif jika pengguna mahu: delegasi task dengan reviewer berasingan setiap task.

**Status:** SELESAI, 18 Oktober 2026. Pengguna meluluskan pelan dan pelaksanaan inline. Task1–4 dilaksanakan; suite34/182 PASS, build/platform/Pint/PHP syntax PASS. Browser QA sintetik dan semakan kod/visual bebas dibuat; isu penting dibetulkan dan root mengesahkan render akhir. Bukti/limitations dalam ENVIRONMENT.md. Fasa3 belum dimulakan dan menunggu pengesahan pengguna.
