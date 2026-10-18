# Seni bina

Status: Fasa 3 diimplementasikan, 18 Oktober 2026; checkout/inventory orders di bawah masih cadangan. Rujukan: spesifikasi induk Seksyen 4–5, 8 dan 11.

Laravel 13 monolith menggunakan PHP 8.3+, Eloquent, Blade tersuai, Tailwind CSS 4 melalui Vite dan MySQL 8.4. Versi pakej sebenar akan dikunci dalam lockfiles selepas pemasangan; tiada servis React/Node backend atau starter UI/theme digunakan.

```mermaid
flowchart TD
    Browser[Browser: guest/customer/admin] --> Routes[Laravel web routes]
    Routes --> Middleware[Session, CSRF, auth dan role]
    Middleware --> Controller[Controller + Form Request]
    Controller --> Policy[Authorization policy]
    Policy --> Service[ProductWriter / CatalogQuery / ProductMediaStorage]
    Service --> ORM[Eloquent]
    ORM --> DB[(MySQL / InnoDB)]
    Controller --> Blade[Blade + Tailwind + JavaScript]
    Blade --> Browser
```

- Controller mengurus HTTP; Form Request memvalidasi input; policies menghadkan akses rekod.
- Checkout kelak menggunakan transaction, row locks, harga dari DB dan token idempotency unik. Post/redirect/get sahaja tidak mencukupi untuk perlumbaan permintaan serentak.
- `customer` dan `admin` sudah tersedia; EnsureUserIsAdmin memeriksa role server-side. Tiada pendaftaran admin awam. Command app:create-admin interaktif menggunakan hidden password dan transaction, tanpa kata laluan dalam repo.
- Wang disimpan sebagai decimal; pengiraan kelak menggunakan integer sen atau kaedah decimal, bukan float.
- Media setempat yang dibenarkan sahaja; validasi jenis/saiz dan nama fail unik. URL video menggunakan senarai domain yang diluluskan kelak.
- CSRF, escaped Blade output, password hashing, session regeneration, throttling dan ownership checks diwajibkan bagi modul berkenaan.
- `.env` dan sebarang direktori `.local/` diabaikan Git; `.env.example` tidak mengandungi rahsia. Web server hanya menghidangkan `public/`.

Fasa 2: 11 routes app untuk home/about/auth/account/admin. RegisterRequest/LoginRequest memvalidasi input dan lowercase email; Laravel session guard dengan regenerasi sesi, CSRF/POST logout, shared failed-login limiter email+IP dan registration limiter per IP. Role tidak fillable awam. PasswordByteLimit mengelakkan truncation bcrypt >72 bait. Redirect berjaya ke landing sesuai role sahaja; intended checkout menunggu fasa checkout. Remember-cookie restoration dan invalidation selepas logout diuji.

Session/cache aplikasi kekal fail, queue sync; MySQL menyimpan users, categories, products dan product_images. PHPUnit memaksa DB MySQL emobility_fyp_testing dengan env/server override, guard sebelum transaction dan rollback fixtures. Browser QA sintetik menggunakan DB ujian pada server sementara, bukan akaun sebenar. Tiada SQLite, reset schema atau order. Lihat ENVIRONMENT.md untuk bukti.

Fasa 3: CatalogQuery membina bound search/filter/sort pada scope visible (active product + active category + bukan soft-deleted). Form Requests dan Category/ProductPolicy melindungi resource admin. ProductWriter menggunakan transaction dan row lock untuk update, gallery ownership/count dan compensation bagi fail baharu jika write gagal. FK restrict/unique menjadi lapisan integriti DB. Money memvalidasi decimal string dan menggunakan integer sen, tanpa aritmetik wang float.

Disk catalog private di storage/app/private/catalog. ProductMediaStorage menghasilkan nama UUID di products/{id}/ dan mengesahkan path/MIME semasa response. Route berasaskan ID memeriksa visibility/admin dan gallery ownership; tiada raw-path endpoint/symlink. Replacement mengekalkan fail lama private; archive ialah soft-delete. Cleanup/restore UI ditangguh. DemoCatalogSeeder eksplisit/create-only menggunakan demo_key internal; tidak mencipta users atau menimpa edit.

Kandungan dan UI penuh perlu semakan pelajar. Brand sementara yang dipersetujui: **Electric Mobility Store — Academic Demo**.
