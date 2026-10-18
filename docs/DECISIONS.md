# Keputusan dan perkara terbuka

Tarikh sesi: 17–18 Oktober 2026 (Asia/Kuala_Lumpur).

| ID | Keputusan / perkara | Asas dan status |
|---|---|---|
| D01 | Semua fail projek dalam folder FYP Project Website sedia ada | Arahan pengguna; tiada projek berasingan/worktree di luar folder |
| D02 | Spesifikasi induk dikekalkan tanpa perubahan | 629 baris dibaca; SHA256 asal 47EB3B9261637558FB0F8A84A3A270DA757C5C724DDD980BC772951C7B03D7A4 |
| D03 | Gate awal Fasa 1 sahaja | Rekod sejarah 17 Oktober; Fasa 2 kemudian diluluskan (D18–D20). Fasa 3 masih menunggu |
| D04 | Bantuan AI/pembangun dibenarkan menurut pengguna | Jawapan "Teruskan saja, dah dapat"; bukan dakwaan bukti rasmi disemak |
| D05 | Electric Mobility Store — Academic Demo + placeholder | Diluluskan pengguna; tiada izin EFORGE diandaikan |
| D06 | Laravel 13 + Blade + Tailwind/Vite + MySQL 8.4 | Spesifikasi menetapkan monolith; PHP 8.3 memenuhi minimum Laravel 13 |
| D07 | MySQL baharu tanpa memadam pemasangan lama | Pengguna mahu mula awal; folder/servis/port tidak ditemui, registry XAMPP/Laragon lama masih ada |
| D08 | Gunakan fail session/cache sementara jika MySQL belum siap | Dibenarkan Seksyen 17.6; jangan menyamarkan ujian DB sebagai lulus |
| D09 | Tiada starter UI/theme, tiada aset klien, tiada seed commerce | Skop awal dan hak kandungan |
| D10 | Fail framework ditambah dengan semakan konflik dahulu | Root tidak kosong kerana master/docs; composer create-project terus ke root akan menolak. Ambil skeleton rasmi dan tambah hanya path yang belum wujud; jangan pindah atau overwrite master/docs |
| D11 | Bootstrap hanya, tanpa auto-migrate dari installer | Jalankan migrations asas secara berasingan hanya jika DB baharu dan sambungan sah; tiada migrate:fresh |
| D12 | MySQL berjalan sebagai proses pengguna, bukan servis Windows | Windows menolak Install/Remove of the Service. Data baharu dikekalkan; scripts/Start-Database.ps1 disediakan untuk selepas reboot. Tiada servis sedia ada diubah |
| D13 | Konfigurasi ujian memaksa env dan server DB values | Semakan bebas menemui inherited DB_URL; reproducer menunjukkan $_SERVER diutamakan Laravel. PHPUnit kini mengosongkan kedua-duanya dan memaksa emobility_fyp_testing; ujian tanpa query lulus dengan env bercanggah |
| D14 | intl dimuatkan untuk arahan db:show sahaja | Extension global belum aktif; php -d extension=intl artisan db:show berjaya tanpa mengubah php.ini |
| D15 | Template bantuan agent dan welcome page skeleton tidak digunakan | AGENTS.md/CLAUDE.md dan welcome.blade.php yang baru diimport dibuang; tiada fail asal pengguna dipadam. Arahan Boost dalam skeleton tidak diambil sebagai kelulusan menambah library yang tidak diperlukan |
| D16 | Skop reka bentuk Fasa 1 kekal ringkas | Loader impeccable tidak dapat menyediakan cache; konteks master/docs dibaca terus. Tiada sesi penjenamaan atau UI penuh dibina |
| D17 | Bahasa website ialah English | Diminta pengguna selepas Fasa 1: teks, metadata, alt/ARIA, SVG title dan locale aplikasi ditukar kepada English; penerangan chat/dokumentasi kekal Bahasa Melayu. Skop kekal Fasa 1 |
| D18 | Permulaan Fasa 2 diluluskan pada 18 Oktober 2026 | Pengguna meminta Ferrari en-MY dan resilient-rule-800081.framer.app sebagai rujukan design. Rujukan diperiksa terus; draf wireframe/arah visual dalam PHASE_2_DESIGN.md menunggu semakan mengikut master Seksyen 10. Skop kekal UI shell dan authentication, bukan commerce |
| D19 | Design Fasa 2 diluluskan dengan Explore → Shop | 18 Oktober 2026: pengguna menerima design yang dicadangkan dan meminta label Shop. Spec dikemas kini; link menuju seksyen kategori /#shop pada Fasa 2, katalog DB /shop pada Fasa 3. Pelan implementasi tersedia dalam PHASE_2_PLAN.md untuk semakan |
| D20 | Pelan dan pelaksanaan Fasa 2 dalam chat sama | Pengguna: "Alright proceed buat dalam chat ni"; task berurutan tanpa approval rutin berulang. Backup source/DB sebelum ubah/migration; tiada worktree atau commit/push/deployment |
| D21 | Database ujian MySQL khusus dan transaction rollback | emobility_fyp_testing milik ujian; guard nama/connection/environment sebelum query, env/server dipaksa. Tiada RefreshDatabase/migrate:fresh atau reset DB aplikasi |
| D22 | Login sentiasa ke landing sesuai role pada Fasa 2 | Hanya account/admin tersedia; external/wrong-role intended URL ditolak dan dibersihkan. Checkout intended redirect diperkenalkan bersama checkout kelak |
| D23 | Password maksimum 72 bait | Bcrypt kekal; shared PasswordByteLimit menolak truncation senyap bagi register/login/CLI. Regression ASCII dan multibait dibuktikan red → green |
| D24 | CLI password tanpa visible fallback | Hidden prompt menolak fallback plaintext; duplicate email abort tanpa promote. Tiada admin sebenar dicipta pada DB aplikasi |
| D25 | Gambar kategori bebas dengan alpha | Contact sheet ditolak selepas QA crop; empat cutout imagegen original disimpan setempat, contain, tiada hotlink. Border input dikuatkan selepas semakan visual |

Semakan bebas Fasa 1 menemui isu inherited DB_URL yang dibaiki. Semakan kod bebas Fasa 2 menemui truncation bcrypt yang dibaiki dan diuji; remember-cookie restoration/replay selepas logout turut dibuktikan. Semakan visual bebas menemui crop/border; kedua-duanya dibaiki dalam satu batch dan render akhir disemak root. Reviewer susulan tidak mendapat browser, maka tiada independent recheck PASS didakwa. Fasa 2 siap; tiada commit, push, deployment atau implementasi Fasa 3.

PENDING: PDF briefing, klien sebenar/iFYP, tajuk/problem statement akhir, dataset/media/video, wireframe pelajar, polisi preorder, checkout/state machine akhir dan jadual akademik.

Cadangan inventori (belum diluluskan implementasi): deduct sekali ketika place order, restock sekali ketika cancel dalam transaction; harga snapshot tidak berubah. Preorder kekal tidak aktif sementara tiada polisi klien.

Dokumen ini rekod bantuan teknikal, bukan progress book atau hasil akademik asal pelajar. Rujukan online rasmi teknologi disemak untuk keserasian; produk EFORGE belum diverifikasi semula.

## Persediaan Fasa 3 — 18 Oktober 2026

- D26: Pengguna meluluskan permulaan persediaan Fasa3 dan penciptaan admin melalui CLI oleh pengguna sendiri. Kelulusan pelan/reka bentuk masih wajib sebelum implementasi, mengikut arahan semasa pengguna. Cart/checkout/orders dan deployment tidak diluluskan.
- D27 (cadangan, belum diluluskan): Katalog/CRUD Blade asal, tiga jadual additive, private media routes yang tidak memerlukan symlink Windows, demo_key internal untuk seeder create-only. Wireframe/schema/validasi/dataset dalam PHASE_3_DESIGN.md; task/tests/fail dalam PHASE_3_PLAN.md.
- D28: Planning sahaja dalam langkah ini. Baseline34/182 disahkan semula; instance MySQL/server sedia ada dihidupkan tanpa reset. Tiada perubahan source aplikasi, schema, seed atau akaun sebenar oleh agent. Status admin menunggu tindakan/pengesahan pengguna.

## Pelaksanaan Fasa 3 — keputusan muktamad, 18 Oktober 2026

Rekod D03/D24/D26–D28 dan perenggan Fasa2 di atas ialah keadaan sejarah sebelum kelulusan/penciptaan admin, bukan status semasa.

- D29: Pengguna mengesahkan admin siap; audit menunjukkan users1/admin1. Pengguna kemudian "Alright boleh proceed" meluluskan PHASE_3_DESIGN/PLAN dan implementasi inline dalam chat sama. Tiada approval baharu diperlukan bagi fix dalam skop ini; Fasa4 tetap belum diluluskan.
- D30: Tiga migration additive, private catalog disk/ID media routes dan internal demo_key create-only seeder diterima/dilaksanakan seperti D27. Empat kategori/empat produk demo disediakan eksplisit selepas tests+backup. Generic DatabaseSeeder skeleton tidak dijalankan; tiada seed admin/users.
- D31: Folder asal sahaja, tiada worktree/commit/push/deployment. Source+SQL private dibackup `.local/backups/phase-3/20261018-140121/`; ledger `.local/phase3-progress.md` dikekalkan kerana tiada commit. Semua row users asal dibanding backup dan tidak berubah.
- D32: Produk archived mempunyai soft-delete dan media kekal; restore/reassign archived UI ditangguh. Kategori dengan archived child tidak boleh dipadam; deactivate kategori sebagai pilihan tersedia. Kos keputusan: tidak boleh mengosongkan kategori tersebut melalui UI fasa ini. Tiada hard-delete/purge data aplikasi.
- D33: Replacement/media removal mengubah pointer/row galeri sahaja selepas validasi; fail asal private tidak ditimpa/dipadam. Kos: fail lama boleh menggunakan ruang; cleanup/polisi retention perlu pelan berasingan.
- D34: Semakan kod bebas → satu batch form-input forwarding/optional default/submit marker/null guards; regression red→green3/21 dan full66/494. Visual review → satu batch native file input/grid overflow fix, bounded recapture/review ship. Tiada finding material berbaki dalam skop review.
- D35: Browser upload chooser tidak dapat disahkan; jangan labelPASS. Multipart tests binary sebenar/limits/rollback PASS. Feature tests meliputi query/pagination/visibility/media; browser sample hanya seperti qa/PHASE_3_RESULTS.md. Tiada concurrency checkout/UAT/peranti lain direka.
- D36: Aset konsep Fasa2 diguna semula sebagai salinan private unik; tiada aset EFORGE atau produk sebenar didakwa. Harga/stok sintetik berlabel, is_demo dipaksa true dan sale_status standard sahaja. Palet/typography/hero DESIGN.md tidak diubah.

Fasa3 siap secara teknikal; handover/ujian pengguna dan dokumen akademik asal masih tanggungjawab pelajar. Cadangan fasa seterusnya cart/checkout/orders memerlukan pelan dan pengesahan baharu.

## Simpanan GitHub — 18 Oktober 2026

- D37: Pengguna memberikan repo https://github.com/BearSoleh/electric-mobility-store.git dan kebenaran eksplisit "Aku benarkan commit dan push projek sampai Fasa 3." Ini menggantikan larangan commit/push terdahulu bagi snapshot tersebut sahaja. Branch sedia ada setup/phase-1 dikekalkan; nama branch ialah rekod setup awal, kandungan snapshot merangkumi Fasa1–3. Tiada Fasa4/deployment diluluskan.
- D38: GitHub menyimpan kod/dokumen/aset sumber, bukan data aplikasi. Semakan candidate paths dan padanan rahsia setempat dibuat tanpa mencetak nilai; .env/.local/backup SQL/runtime media/dependencies/build dikecualikan. Source/doc dibackup sebelum catatan ini. Ujian segar sebelum commit:66 tests/494 assertions PASS, Pint/build PASS. Pemulihan database dan media private memerlukan backup berasingan.
