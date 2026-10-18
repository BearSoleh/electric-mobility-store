# Phase 1 Implementation Plan

> **For agentic workers:** Laksanakan langkah satu per satu dalam sesi ini menggunakan superpowers:executing-plans, dengan spesifikasi induk dan arahan pengguna sebagai autoriti. Tiada projek/worktree lain; tiada commit/push atau Fasa 2 secara automatik.

**Goal:** Sediakan asas Laravel yang boleh diuji dan didokumentasi dalam folder asal, dengan homepage akademik placeholder sahaja.

**Architecture:** Laravel monolith, Blade tersuai, Tailwind melalui Vite dan MySQL. File sessions/cache dan sync queue untuk smoke test tanpa bergantung pada jadual commerce.

**Tech Stack:** PHP 8.3+, Laravel 13, Composer, Node/npm, Vite/Tailwind, MySQL 8.4, Git.

**Spec:** `../EFORGE_FYP_CODEX_MASTER_PROMPT.md`, khususnya Seksyen 17; `ARCHITECTURE.md` dan `SITEMAP.md` ialah draf terbitan.

## Global Constraints

- Gunakan folder FYP Project Website sedia ada sahaja; pelihara master dan fail sedia ada.
- Fasa 1 sahaja; bantuan AI diluluskan menurut pengguna, aset EFORGE belum berizin.
- Nama paparan tepat: Electric Mobility Store — Academic Demo.
- Tiada modul authentication/CRUD/cart/checkout atau pembayaran sebenar sekarang.
- Tiada database wipe, deployment atau rahsia dalam repo/output.

## Review Focus

- Root tidak kosong: semakan semua path archive sebelum tulis; master hash mesti sama.
- MySQL lama/data lama: audit dahulu; jangan reset/uninstall; konfigurasi baharu sahaja.
- Rahsia: .env/.local diabaikan Git, APP_KEY dan passwords tidak dicetak.
- MySQL tiada: app placeholder tetap boot dengan file sessions/cache; DB tests ditanda BLOCKED jika perlu.
- UI kecil: nama/notis demo jelas, tiada link mati, CSS/JS dibina dan tiada overflow pada 360/768/1280px.

## Task 1: Prasyarat dan dokumentasi

**Files:** docs/*.md; README.md selepas skeleton ditambah.
**Consumes:** folder/master sedia ada dan kelulusan pengguna dalam chat.
**Produces:** audit sebenar, docs draf dan konfigurasi asas yang boleh disemak.

- [x] Sahkan cwd, inventori, versions, extensions, MySQL/servis/port tanpa memadam apa-apa.
- [x] Rekod kelulusan bantuan dan nama demo; izin klien kekal PENDING.
- [x] Tambah sepuluh docs wajib, pelan ini dan audit; semua fail baharu sahaja.
- [x] Pasang MySQL 8.4 melalui pakej rasmi; konfigurasi setempat tanpa memaparkan rahsia. Ruling: servis Windows ditolak, gunakan proses pengguna; perlu startup selepas reboot.

## Task 2: Bootstrap dan placeholder

**Files:** fail standard Laravel root, resources/views/home.blade.php, resources/css/app.css, routes/web.php, .env.example, .gitignore, tests/Feature/HomeTest.php, README.md.
**Consumes:** PHP/extensions aktif, skeleton rasmi Laravel 13 dan docs Task 1.
**Produces:** GET / dengan nama demo; build Vite; local configuration.

- [x] Download skeleton rasmi dalam workspace, preflight konflik/path traversal, tambah hanya fail yang belum wujud.
- [x] Composer install tanpa auto-migrate; lock dependencies dan semak platform requirements.
- [x] .env MySQL dengan APP_KEY setempat; file session/cache, sync queue. Nilai rahsia tidak dioutput.
- [x] Tulis HomeTest: 200 + nama demo + notis demo + tiada EFORGE; gagal kerana welcome sebelum view baharu.
- [x] Tambah view/route placeholder asal, Tailwind entry dan ilustrasi setempat berlabel placeholder; modul Fasa 2 tidak dibina.
- [x] npm install dan build, kemudian ulang tests. Ruling: ujian awal sebelum build gagal kerana manifest tiada; setelah build, suite lulus.
- [x] Git init dalam folder sama dan pastikan .env/.local diabaikan; tiada auto-commit.

## Task 3: Verifikasi dan laporan

**Files:** docs/ENVIRONMENT.md, README.md, docs/TEST_PLAN.md; keputusan sebenar sahaja.
**Consumes:** app/build/config dari Task 2.
**Produces:** bukti smoke test, hasil ujian dan senarai blocker.

- [x] php artisan test: 4/4, 8 assertions; platform requirements, build, Pint dan Composer validate lulus. Ruling: PHP cache writable hanya di luar sandbox.
- [x] HTTP localhost dan CSS/JS/SVG 200; secret paths 404.
- [x] Browser 360/768/1280px, links dan keyboard disemak; Firefox/peranti fizikal/audit penuh tidak diuji.
- [x] MySQL pada DB kosong: tiga migrations standard lulus; tiada commerce tables/seeding. db:show memerlukan -d extension=intl.
- [x] Master hash dan Git ignored secrets disemak; tiada overwrite fail asal. Docs links disemak sebelum laporan akhir.
- [x] Semakan bebas: DB_URL diwarisi boleh mengatasi konfigurasi ujian. Ruling: paksa env dan server sources; reproducer fail-then-pass dan suite penuh lulus.
- [x] Laporan Bahasa Melayu disediakan bersama README dan ENVIRONMENT.md: fail, hasil commands, keputusan, pending dan cadangan UI shell/authentication. Fasa 2 kekal menunggu pengesahan pengguna.
