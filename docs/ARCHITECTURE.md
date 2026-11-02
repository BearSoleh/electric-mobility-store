# Seni bina

Status: Fasa 4 diimplementasikan, 18 Oktober 2026. Rujukan: spesifikasi induk Seksyen 4–5, 8 dan 11; PHASE_4_DESIGN.md dan qa/PHASE_4_RESULTS.md.

Laravel 13 monolith menggunakan PHP 8.3+, Eloquent, Blade tersuai, Tailwind CSS 4 melalui Vite dan MySQL 8.4. Versi pakej sebenar akan dikunci dalam lockfiles selepas pemasangan; tiada servis React/Node backend atau starter UI/theme digunakan.

```mermaid
flowchart TD
    Browser[Browser: guest/customer/admin] --> Routes[Laravel web routes]
    Routes --> Middleware[Session, CSRF, auth dan role]
    Middleware --> Controller[Controller + Form Request]
    Controller --> Policy[Authorization policy]
    Policy --> Service[Catalog / SessionCart / CheckoutService / OrderStatusService]
    Service --> ORM[Eloquent]
    ORM --> DB[(MySQL / InnoDB)]
    Controller --> Blade[Blade + Tailwind + JavaScript]
    Blade --> Browser
```

- Controller mengurus HTTP; Form Request memvalidasi input; policies menghadkan akses rekod.
- Checkout menggunakan transaction lima attempts, category shared locks dan product row locks tersusun, recheck katalog/quote, harga DB dan unique checkout key. Replay yang berjaya menggunakan order asal; item/alamat ialah snapshot. Post/redirect/get sahaja bukan perlindungan concurrency.
- `customer` dan `admin` sudah tersedia; EnsureUserIsAdmin memeriksa role server-side. Tiada pendaftaran admin awam. Command app:create-admin interaktif menggunakan hidden password dan transaction, tanpa kata laluan dalam repo.
- Wang disimpan sebagai decimal string dan dikira sebagai integer sen, bukan float. Product12,2 kekal; total order14,2 diformat dengan had eksplisit12 digit integer.
- Media setempat yang dibenarkan sahaja; validasi jenis/saiz dan nama fail unik. URL video menggunakan senarai domain yang diluluskan kelak.
- CSRF, escaped Blade output, password hashing, session regeneration, throttling dan ownership checks diwajibkan bagi modul berkenaan.
- `.env` dan sebarang direktori `.local/` diabaikan Git; `.env.example` tidak mengandungi rahsia. Web server hanya menghidangkan `public/`.

Fasa 2: 11 routes app untuk home/about/auth/account/admin. RegisterRequest/LoginRequest memvalidasi input dan lowercase email; Laravel session guard dengan regenerasi sesi, CSRF/POST logout, shared failed-login limiter email+IP dan registration limiter per IP. Role tidak fillable awam. PasswordByteLimit mengelakkan truncation bcrypt >72 bait. Redirect berjaya ke landing sesuai role sahaja; intended checkout menunggu fasa checkout. Remember-cookie restoration dan invalidation selepas logout diuji.

Session/cache aplikasi kekal fail, queue sync; MySQL menyimpan users, katalog, orders dan order_items. PHPUnit memaksa DB MySQL emobility_fyp_testing dengan env/server override/guard. Browser QA sintetik menggunakan DB ujian pada server sementara, bukan akaun sebenar. Tiada SQLite atau reset schema. Lihat ENVIRONMENT.md untuk bukti.

Fasa 3: CatalogQuery membina bound search/filter/sort pada scope visible (active product + active category + bukan soft-deleted). Form Requests dan Category/ProductPolicy melindungi resource admin. ProductWriter menggunakan transaction dan row lock untuk update, gallery ownership/count dan compensation bagi fail baharu jika write gagal. FK restrict/unique menjadi lapisan integriti DB. Money memvalidasi decimal string dan menggunakan integer sen, tanpa aritmetik wang float.

Disk catalog private di storage/app/private/catalog. ProductMediaStorage menghasilkan nama UUID di products/{id}/ dan mengesahkan path/MIME semasa response. Route berasaskan ID memeriksa visibility/admin dan gallery ownership; tiada raw-path endpoint/symlink. Replacement mengekalkan fail lama private; archive ialah soft-delete. Cleanup/restore UI ditangguh. DemoCatalogSeeder eksplisit/create-only menggunakan demo_key internal; tidak mencipta users atau menimpa edit.

Kandungan dan UI penuh perlu semakan pelajar. Brand sementara yang dipersetujui: **Electric Mobility Store — Academic Demo**.

Fasa4: StartLockedSession mewarisi lifecycle StartSession Laravel dan mengganti blocking sahaja. OS flock pada private stable hashed session-ID file melindungi read → request/controller → save tanpa lease tamat; acquisition10s timeout503. finally/fclose melepaskan lock, termasuk OS apabila proses ditamatkan. Semua PHP request mesti memakai middleware sama pada filesystem setempat yang menyokong flock. Ini skop satu host, bukan jaminan deployment berbilang host/thread. Fail lock kosong tidak diunlink ketika aktif untuk mengelakkan dua inode berbeza; maintenance hanya dengan semua request berhenti.

SessionCart menyimpan ID/quantity/nonce/version sahaja; CheckoutReview mengikat quote server20min kepada customer dan versi cart. CheckoutDestination ialah marker checkout sahaja, tidak mempercayai redirect URL. CheckoutService mengurus transaksi dan snapshots, controller mengosongkan cart selepas commit hanya jika identiti/versi masih sama. OrderStatusService lock order dan sorted products, semak transition/expected status serta restock sekali kepada stok semasa. Customer policy404 bagi order asing; admin/customer middleware menghadkan route mengikut peranan.

Race harness ialah exception outer rollback: owned committed test fixtures, dua proses PHP/connection MySQL dan HttpKernel sebenar, barriers/timeout/cleanup tepat. Fixture/output/run/session/credentials private di .local, tiada hook test dalam service produksi. Kematian proses lock dan checkout yang menunggu melepasi lease lama diuji secara sebenar. Rujukan semantik [PHP flock](https://www.php.net/manual/en/function.flock.php); bukti runtime dalam QA Fasa4.
