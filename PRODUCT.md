# Konteks produk

Electric Mobility Store — Academic Demo ialah prototaip FYP individu: Laravel monolith, Blade tersuai, Tailwind/Vite, Vanilla JavaScript dan MySQL. Autoriti utama ialah EFORGE_FYP_CODEX_MASTER_PROMPT.md; scope setiap fasa memerlukan pengesahan pengguna. Website English, penjelasan teknikal Bahasa Melayu.

Pengguna: guest/customer melayari katalog; customer mendaftar dan log masuk; admin mengurus kategori/produk dalam kawasan berperlindungan role. Fasa 3 menyambung home/about/auth Fasa 2 dengan katalog MySQL, carian/penapis/sort/pagination, detail produk, private media dan CRUD admin. Semua pautan yang ditawarkan mempunyai destinasi sebenar.

Empat kategori kekal berasingan: Electric Bicycle, Electric Bike, Electric Scooter, Electric Motorcycle. Shop menuju /shop; empat produk awal sintetik berlabel DEMO mempunyai harga dan stok rekaan untuk demonstrasi. Public visibility memerlukan produk dan kategori aktif serta produk tidak archived. Cart, checkout manual/demo, orders dan video berizin memerlukan approval baharu.

EFORGE belum klien disahkan. Harga/stok demo bukan dakwaan perniagaan; tiada partnership, spesifikasi, testimoni atau saluran klien direka. Imej AI ialah konsep sementara yang berlabel; tidak boleh dianggap fotografi asal pelajar. Pelajar masih bertanggungjawab pada izin klien/iFYP, aset/video/narasi sendiri, progress book, UAT dan pembentangan.

Keselamatan: role tidak public-fillable; endpoint admin memeriksa role server-side; password Laravel bcrypt dengan had 72 bait; sesi dijana semula selepas login, logout POST+CSRF; failed-login throttling; CLI admin interaktif tanpa password lalai. Fixtures hanya di emobility_fyp_testing dengan guard dan transaction rollback. Rahsia berada dalam .env/.local yang diabaikan Git.

Reka bentuk/pelan Fasa 2 dan Fasa 3 diluluskan pengguna pada 18 Oktober 2026, termasuk Explore → Shop dan pelaksanaan dalam chat yang sama. Fasa 3 diuji 66 tests/494 assertions PASS; admin sebenar dicipta pengguna dan dikekalkan. Tiada commit, push, deployment atau Fasa 4. Rujuk docs/ENVIRONMENT.md untuk bukti pemeriksaan dan batasannya.
