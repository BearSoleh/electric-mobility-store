# Audit persekitaran Fasa 1

Tarikh sesi: 17 Oktober 2026, Asia/Kuala_Lumpur. Hanya pemerhatian sebenar direkod.

| Pemeriksaan | Hasil |
|---|---|
| Cwd | C:\Users\USER\Desktop\FYP Project Website |
| Inventori awal | EFORGE_FYP_CODEX_MASTER_PROMPT.md sahaja, 39,276 bytes |
| Master | 629 baris; SHA256 47EB3B9261637558FB0F8A84A3A270DA757C5C724DDD980BC772951C7B03D7A4 |
| OS / shell | Windows build 26200; PowerShell 7.6.5 dalam tool; screenshot pengguna menunjukkan 7.6.7 |
| PHP | 8.3.8, C:\Users\USER\php\php.exe |
| php.ini | C:\Users\USER\php\php.ini |
| Extensions | fileinfo/pdo_mysql/zip kini LOADED selepas pengguna mengubah php.ini |
| PDO | mysql tersedia |
| Composer | 2.7.7 |
| Node / npm | 24.14.1 / 11.11.0 |
| Git | 2.45.2.windows.1; belum repository ketika audit awal |
| VS Code CLI | 1.137.0 dilaporkan bersama ralat sandbox EPERM; bukan pengesahan GUI |
| MySQL awal | mysql/mysqld tiada dalam PATH; folder MySQL/XAMPP/Laragon/Wamp lazim tiada |
| Registry lama | Rekod XAMPP 8.2.12-0 dan Laragon 6.0.0 wujud, folder sasaran tiada; tidak dipadam |
| Servis / port | Semakan luar sandbox tidak menemui servis MySQL/MariaDB atau listener 3306 |
| winget | Tidak boleh dilancarkan dalam sandbox; semakan luar sandbox berjaya |
| Pakej MySQL | Oracle.MySQL 8.4.9, MSI rasmi cdn.mysql.com; hash disahkan winget; INSTALLED |
| Instance baharu | C:\ProgramData\MySQL\EMobilityFYP; database emobility_fyp, akaun emobility_app |
| Startup MySQL | Pendaftaran servis Windows ditolak: Install/Remove of the Service Denied. Berjalan sebagai proses pengguna tersembunyi, bind 127.0.0.1:3306; jalankan scripts/Start-Database.ps1 selepas reboot |
| Kelayakan | Dijana rawak setempat; .env dan rekod pemulihan .local/mysql/admin.json diabaikan Git. Nilai tidak dicetak |
| Skeleton | laravel/laravel v13.11.0; 56 fail baharu diimport dengan preflight konflik; SHA256 archive 544EE1A789B7F6BEFF50ACD7B331511E61B85E1C24EC89A6386B58508E5DF961 |
| Dependency terkunci | Laravel Framework 13.37.0, PHPUnit 12.5.40, Vite 8.3.4; lihat composer.lock/package-lock.json |
| Git | Repository tempatan pada branch setup/phase-1; tiada commit/push/remote dibuat |

Arahan audit: Get-Location; rg --files; Get-ChildItem; Get-Command; php --version/--ini/-m; PDO::getAvailableDrivers(); composer --version; node --version; npm.cmd --version; git --version/rev-parse; registry uninstall read; Get-Service; Get-NetTCPConnection; winget show/install.

Sumber teknologi rasmi disemak:

- https://laravel.com/framework/docs/deployment — minimum PHP 8.3 dan extensions Laravel 13.
- https://github.com/laravel/laravel/tree/13.x — skeleton, Vite/Tailwind dan dependency constraints.
- https://www.php.net/install.pecl.windows.php — pengaktifan extension Windows.
- https://dev.mysql.com/doc/refman/8.4/en/windows-installation.html — pemasangan dan konfigurasi MySQL.

## Verifikasi yang telah dijalankan

| Arahan / semakan | Hasil sebenar |
|---|---|
| composer install --no-scripts | PASS; 100 pakej PHP, auto-migration tidak dijalankan |
| composer dump-autoload | PASS di luar sandbox; sandbox melaporkan bootstrap/cache tidak writable walaupun folder wujud |
| composer update --lock --no-install --no-scripts | PASS; hanya metadata lock disegerakkan selepas penyesuaian composer.json, tiada versi pakej berubah |
| composer validate --no-check-publish | PASS |
| composer check-platform-reqs | PASS untuk dependency terpasang |
| npm.cmd install --ignore-scripts | PASS; 56 pakej ditambah, 0 vulnerabilities dilaporkan pada pemasangan |
| npm.cmd run build | PASS; Vite 8.3.4, manifest dan CSS/JS terhasil |
| HomeTest sebelum implementasi | FAIL dijangka: view welcome, bukan home |
| Test sebelum build pertama | FAIL: Vite manifest belum wujud. Build dijalankan, kemudian suite diulang |
| Ujian pengasingan DB dengan DB_URL dummy | FAIL sebelum pembetulan: URL shell mengatasi database ujian; force env sahaja masih gagal kerana adapter $_SERVER |
| Ujian pengasingan selepas pembetulan | PASS dengan inherited DB_URL/DB_DATABASE/DB_CONNECTION bercanggah; kedua-dua sumber env/server dipaksa. Tiada sambungan atau query DB dibuat oleh ujian ini |
| php artisan test, suite akhir | PASS: 4 tests, 8 assertions. Dua ujian asas skeleton + HomeTest + TestDatabaseIsolationTest |
| php vendor/bin/pint --test | PASS |
| MySQL PDO SELECT VERSION()/DATABASE() | PASS: 8.4.9 / emobility_fyp; 0 jadual disahkan sebelum migrate |
| php artisan migrate --no-interaction | PASS: tiga migrations standard users/cache/jobs; 9 jadual termasuk migrations. Tiada migration commerce, seed, pengguna demo atau data klien |
| php artisan migrate:status | PASS: ketiga-tiga migrations Ran |
| php artisan db:show --counts | FAIL kerana intl tidak aktif secara global; ini had arahan ringkasan, bukan sambungan DB |
| php -d extension=intl artisan db:show --counts | PASS: 9 jadual; users 0, migrations 3, jadual lain kosong. php.ini tidak diubah |
| HTTP localhost:8000 / dan CSS/JS/SVG | PASS: 200 |
| HTTP /.env, /.local/mysql/admin.json, /docs/DECISIONS.md | PASS: 404; hanya public/ dihidangkan |
| git check-ignore | PASS untuk .env, .local credentials, vendor dan node_modules |
| Hash master selepas setup | PASS: sama dengan hash asal |
| Browser 360/768/1280px | Tiada horizontal overflow; document scrollWidth 345/753/1265 berbanding viewport 360/768/1280, ruang scrollbar 15px; gambar dimuatkan |
| Pautan dalaman dan keyboard | PASS: CTA ke #tentang-demo, Tab memfokuskan skip link dengan outline; Enter memindahkan fokus ke main |
| Browser console | Tiada warning/error dalam semakan akhir |

Semakan browser hanya untuk homepage Fasa 1 pada browser Chromium dalam aplikasi. Firefox, peranti fizikal, audit accessibility menyeluruh dan ujian modul belum dibina tidak didakwa lulus. Screenshot browser ialah pemeriksaan teknikal, bukan bukti progress book pelajar.

Sekatan persekitaran diselesaikan tanpa reset data: winget/PHP cache memerlukan tool di luar sandbox; Windows tetap menolak pendaftaran servis. MySQL dan server web sekarang proses setempat, bukan deployment. Tiada konfigurasi restart automatik dibuat.

## Fasa 2 — hasil sebenar, 18 Oktober 2026

Pengguna meluluskan reka bentuk, pindaan Shop, pelan dan pelaksanaan dalam chat yang sama. Stack/dependencies asal dikekalkan. Fail source yang disentuh disalin ke .local/backups/phase-2 sebelum perubahan. Backup SQL aplikasi sebelum role migration disimpan secara private; fail asal dan master tidak ditindih.

| Pemeriksaan / arahan | Hasil sebenar |
|---|---|
| Baseline sebelum implementasi | PASS: 4 tests, build/platform dan migration status diperiksa |
| Pengasingan DB | emobility_fyp_testing baharu disediakan selepas audit; grant akaun projek pada schema itu sahaja. Guard mewajibkan environment testing + mysql + nama tepat sebelum transaction |
| Guard red → green | FAIL guard belum tersedia, kemudian 3 guard tests PASS; suite awal 7 PASS |
| Auth/admin/CLI red → green | 20 tests mula FAIL pada routes/behavior belum tersedia, kemudian PASS; public tests juga red → green |
| Migration additive | users.role string20 default customer indexed; test DB dahulu, kemudian aplikasi selepas suite30/backup. Empat migrations Ran; tiada reset/drop/seed commerce |
| Semakan kod bebas | Isu bcrypt72-byte truncation direproduksi (ASCII/multibait/CLI/login), shared rule membetulkan dan regression PASS. Hidden CLI visible fallback dimatikan; remember restoration/logout replay turut diuji |
| php artisan test --compact, akhir selepas sesi dipulihkan | PASS: 34 tests, 182 assertions, 4567ms |
| Adversarial environment test | PASS: 18 tests, 84 assertions dengan DB_URL/DB_DATABASE/DB_CONNECTION/APP_ENV/cache/session inherited bercanggah; forces kedua-dua env/server berkesan |
| npm.cmd run build, akhir selepas dokumentasi | PASS: Vite8.3.4, CSS26.11kB/JS1.78kB gzip6.84/0.72kB; Outfit dan empat category PNG fingerprinted |
| composer validate --no-check-publish | PASS |
| composer check-platform-reqs | PASS |
| php vendor/bin/pint --test | PASS |
| php -l pada app/bootstrap/routes/tests/database PHP | PASS: 34 fail |
| php artisan route:list --except-vendor | PASS: 11 app routes home/about/register/login/admin-login/logout/account/admin |
| HTTP /, /about, /register, /login, /admin/login | 200 |
| HTTP /account, /admin sebagai guest | 302; Feature tests mengesahkan destinasi login masing-masing |
| HTTP hero/font/empat cutout/CSS/JS | 200; browser font loaded, gambar lengkap |
| POST /register tanpa CSRF token | 419, tiada akaun tercipta |
| HTTP /.env, /.local/mysql/admin.json, /docs/DECISIONS.md | 404 |
| git check-ignore / git ls-files private paths | PASS: .env/.local/vendor/node_modules diabaikan; tiada private file tracked |
| SHA256 master | Sama: 47EB3B9261637558FB0F8A84A3A270DA757C5C724DDD980BC772951C7B03D7A4 |
| Database selepas QA | emobility_fyp users0, test users0, migrations4 pada setiap schema. Setiap schema 9 jadual standard; db:show turut menyenaraikan schema ujian yang diberikan grant, bukan18 jadual aplikasi |

Browser QA Chromium dalam aplikasi: home/register desktop1280, home/register/login360, about/admin tablet768. Native Shop anchor/details, menu open/Escape/focus return, password Show/Hide, validation confirmation, customer account/logout/login, customer403 dan admin login/landing/logout diperiksa. Flow tulis menggunakan server sementara8001 dengan DB ujian serta email/password sintetik; fixture tepat dibersihkan. Tiada akaun/admin sebenar dicipta pada DB aplikasi. Server QA8001 ditutup; MySQL3306 dan aplikasi8000 dikekalkan.

Independent visual pass menemui potongan contact-sheet dan border input kurang kontras. Satu batch pembetulan menggunakan empat gambar telus bebas, contain, tanpa multiply; border #7B8774 (3.34:1 atas paper, 3.74:1 atas field). Root menyemak render akhir desktop1280/mobile360: subjek lengkap, tiada serpihan atau overflow, borang jelas. Independent recheck tidak tersedia kerana browser reviewer tidak terdedah pada cubaan susulan; tiada dakwaan pass bebas kedua dibuat. Console root pada semakan akhir borang tiada warning/error.

Screenshot sebenar: [desktop](qa/phase-2-home-desktop.jpg), [telefon](qa/phase-2-home-mobile.jpg). Bukti teknikal bantuan pembangunan sahaja, bukan progress book asal pelajar. Pemeriksaan ini bukan audit accessibility penuh, Firefox, peranti fizikal, slow-network atau keseluruhan UAT.

Had/pending: Shop masih preview; tiada katalog DB/CRUD/cart/checkout/orders/video berizin/reset email/deployment. Izin klien/iFYP dan media/narasi pelajar masih pending. Fasa 3 belum dimulakan. Tiada commit/push atau pakej auth/theme baharu.

Pemulihan sesi pada tarikh sama: pengguna melaporkan Codex tertutup. Fail/ledger/screenshot/master kekal; proses MySQL dan PHP tiada. Instance sedia ada dihidupkan melalui Start-Database.ps1 dan artisan serve localhost8000 tanpa reset. Ujian34/182, Pint dan build dijalankan semula PASS; HTTP public200/private404 serta users0 kedua-dua schema disahkan semula. Tab yang dipulihkan mempunyai anchor lama #tentang-demo. Kawalan browser menolak pembacaan tab ralat kerana polisi URL; tiada workaround dicuba. Screenshot desktop/mobile sebelum gangguan kekal bukti visual, bukan screenshot baharu selepas pemulihan.

## Preflight dan perancangan Fasa 3 — 18 Oktober 2026

Pengguna membenarkan memulakan persediaan Fasa3 dan mencipta admin sendiri melalui hidden CLI; meminta pelan/reka bentuk diluluskan sebelum code. Seluruh master serta README/PRODUCT/DESIGN/ENVIRONMENT/DECISIONS dan docs Fasa2 dibaca. Cwd tepat, branch setup/phase-1, tiada AGENTS.md dalam inventori projek. Semua fail projek masih untracked seperti baseline; tiada commit/push.

Audit semasa: PHP8.3.8, Composer2.7.7, Node24.14.1, npm11.11.0, Git2.45.2.windows.1. MySQL/localserver tiada listener ketika audit; Start-Database.ps1 menghidupkan instance sedia ada dan artisan serve memulihkan localhost8000 secara hidden. HTTP home200; composer check-platform-reqs PASS. php artisan test --compact PASS34/182 (3023ms); migrate:status empat Ran. db:show mengesahkan MySQL8.4.9, users0 pada kedua-dua schema, tiada jadual commerce. Tiada migrate/reset/install atau fixture pada DB aplikasi dijalankan.

Had upload sebenar2M/file, post8M, fileinfo=yes, GD=no. Pelan menggunakan main+dua galeri maksimum2MiB setiap fail dan fixture binary tanpa GD. Konteks impeccable launcher gagal kerana cache di luar workspace tidak writable; PRODUCT/DESIGN/kod/screenshot Fasa2 dibaca terus, tiada engine dipasang. Screenshot ialah bukti visual sedia ada, bukan render Fasa3.

Dokumen baharu PHASE_3_DESIGN.md dan PHASE_3_PLAN.md masih DRAF UNTUK KELULUSAN. Backup kedua-dua dokumen sejarah ini/DECISIONS sebelum append ada di .local/backups/phase-3-preflight/<run> (private/ignored). Master SHA256 kekal asal. Arahan app:create-admin diberikan kepada pengguna untuk diisi sendiri; belum ada pengesahan kejayaan. Tiada nama/email/password/hash dimasukkan dalam laporan. Source aplikasi dan migration belum diubah untuk Fasa3.

## Fasa 3 — hasil akhir, 18 Oktober 2026

Bahagian terdahulu ialah rekod sejarah pada masa pemeriksaan. Pengguna kemudian mengesahkan "Admin siap" dan meluluskan design/pelan serta pelaksanaan inline dengan "Alright boleh proceed". Satu admin sebenar wujud sebelum perubahan; password diisi pengguna sendiri. Website English/Shop dan design Fasa2 dikekalkan.

Backup source/docs dan SQL private sebelum code/migrations: `.local/backups/phase-3/20261018-140121/`. Master tidak diubah; tiada reset/drop/fresh/RefreshDatabase, commit/push/deployment atau projek di luar folder asal. Source skeleton migrations asal dikekalkan. Tiga migration katalog additive dijalankan pada testDB dahulu dan aplikasi selepas suite hijau. DemoCatalogSeeder dipanggil eksplisit, bukan DatabaseSeeder umum.

Hasil: categories/products/product_images, private image routes, CRUD admin berpolisi, soft archive, Shop search/category/sort/pagination/detail, homepage category/featured DB dan empat produk sintetik berlabel. Harga decimal string/integer sen; stock0 masih dibaca sebagai Out of stock. Produk/kategori inactive dan archived404 kepada public/media.

| Pemeriksaan akhir | Hasil |
|---|---|
| php artisan test --compact selepas cleanup | **66 tests, 494 assertions PASS**, 4520ms |
| php vendor/bin/pint --test | PASS |
| npm.cmd run build | PASS Vite8.3.4; CSS34.18kB/JS2.04kB, gzip8.39/0.83kB |
| Composer validate/platform requirements | PASS |
| PHP syntax | PASS70 fail |
| HTTP | Public/catalog/category/product200, missing404, guest admin302, private paths404, CSRF missing419 |
| Schema | MySQL8.4.9; 7 migrations/12 jadual setiap schema, bukan24 jadual aplikasi (db:show juga menyenaraikan testDB yang diberikan grant) |
| Data aplikasi | users1/admin1, categories4/products4; users row asal dibanding dengan SQL backup tanpa mencetak nilai: UNCHANGED |
| Data ujian | Fixtures transaction rollback; fixture browser tepat dibersihkan dan private credential marker dibuang |
| Server | QA8001 dihentikan; aplikasi8000/MySQL3306 dikekalkan, loopback |
| Git/privacy/master | .env/.local/private catalog ignored; master SHA256 asal kekal; tiada commit/push |

Semakan kod bebas membuktikan shared form input tidak memaparkan nilai edit/attributes dan mewajibkan optional field, missing submit marker menimbulkan JS error serta nullable gallery/invalid old input boleh500. Semua dibaiki satu batch. AdminFormRenderingTest mereproduksi FAIL kemudian3/21 PASS; full suite66/494 PASS. Auth fields masih required, password tidak dipaparkan, edit decimal tepat, loading/pageshow reset diperiksa browser.

Browser sintetik menggunakan server8001 pada emobility_fyp_testing dan akaun sintetik, bukan admin sebenar. Create/read/update/delete kategori kosong; create/validation/edit/deactivate/soft archive produk serta retained input disemak. Public search Urban satu hasil dan detail scooter/out-of-stock diperiksa. Screenshot sebenar viewport1280/768/360, semakan visual bebas dan bounded recheck akhir tersedia: [laporan QA](qa/PHASE_3_RESULTS.md). Overflow native upload pada360 dibaiki melalui minmax/min-width dan file input constraints; lebar akhir360/scroll349 termasuk keyboard focus. Tablet768/scroll757 dan capture sah. Reviewer visual: ship dalam skop screenshot disemak, tiada finding material berbaki.

Batasan: file chooser browser timeout, jadi upload UI NOT_VERIFIED walaupun multipart binary JPEG/PNG/WebP+rollback/limit Feature tests PASS. Semua kombinasi filter/sort/pagination/empty/missing-image tidak diperiksa browser; Feature tests meliputinya. Tiada slow-network/Firefox/peranti fizikal/full accessibility atau parallel concurrency checkout/UAT didakwa. Restore/reassign archived dan cleanup fail media lama ditangguh; kategori dengan archived child kekal dilindungi. Impeccable loader gagal cache luar workspace, tiada engine dipasang; spec/DESIGN/kod/screenshots digunakan. EFORGE/iFYP/aset pelajar masih pending. **Fasa4 belum diluluskan/dimulakan.**

## Draf Fasa 4 — 18 Oktober 2026

Selepas pengguna meluluskan simpanan GitHub sampai Fasa3, commit b73d3cd disahkan local/remote sepadan. Audit permulaan perancangan: branch setup/phase-1, working tree clean. Master629 baris/hash asal, README/PRODUCT/DESIGN/schema/Phase3 QA dan auth/routes/services/test guard dibaca. Vendor SessionManager/StartSession menyokong config global session blocking; rujukan Laravel13/MySQL8.4 rasmi disemak untuk sessions/transactions/locking/deadlocks.

Permintaan semasa ialah **design dan plan untuk semakan sebelum implementasi**. PHASE_4_DESIGN.md/PHASE_4_PLAN.md dicipta sebagai DRAF. README/PRODUCT/DEVELOPMENT_PLAN/DECISIONS/dokumen ini dibackup ke private .local/backups/phase-4-planning/<run> sebelum diubah. Hanya dokumentasi ditulis; tiada application source/config/tests/migration/seed/database/server/runtime diubah, tiada install/commit/push/deployment. Baseline66/494 ialah hasil terakhir sebelum GitHub, tidak dijalankan semula atau dianggap hasil Fasa4. Semua ujian Fasa4 masih PLANNED/NOT_RUN. Kelulusan docs diperlukan sebelum pelaksanaan.


## Fasa 4 — hasil akhir dan pemulihan, 18–19 Oktober 2026

Bahagian planning terdahulu ialah sejarah sebelum pengguna "Alright proceed" meluluskan kedua-dua dokumen dan pelaksanaan inline. Fasa4 kini siap teknikal; Fasa5/Gitcommit-push Fasa4/deployment tidak diluluskan. Master629baris dibaca, hash asal kekal. Website English/Shop dan DESIGN Fasa2/3 dikekalkan.

Source+SQL private dibackup sebelum perubahan: .local/backups/phase-4/20261018-221821/; preservation.json menyimpan hashes/counts sahaja, SQL sensitif tidak versioned. Closeoutdocs tambahan dibackup .local/backups/phase-4-closeout/<run> sebelum mengganti draf yang telah dibaca. Ledger .local/phase4-progress.md dikekalkan, branch asal setup/phase-1/HEADb73d3cd tanpa worktree/commit/push. Tiada initialize/reset/drop/fresh/RefreshDatabase atau fixture akaun sebenar.

Hasil: sessioncart/quote, customercheckout/confirmation/history, adminordersearch/status, exactmoney/snapshots, atomicinventory/idempotency/restock. Tepatdua migrations additive test dahulu kemudian aplikasi: orders dan order_items. User model defaultcustomer ditambah supaya registermodel dalam memori selaras defaultDB; role tetapbukanfillable.

| Pemeriksaan penutupan | Hasil sebenar |
|---|---|
| Suite akhir selepas format/cleanup | **112 tests/1122 assertions PASS**,21,900ms |
| Race targeted | **12 tests/108 assertions PASS**,13,993ms; independentPHP/DBconnections/HttpKernel/barriers |
| Review regression | RED2fail→GREEN2/14; checkoutwaitbeyondoldlease dan ownerprocessdeath |
| Pint | Penuh membetulkan5fail whitespace, kemudian --test PASS |
| Build | PASS Vite8.3.4, CSS37.85kB/JS2.10kB, gzip9.04/0.85kB |
| Composer | validate --no-check-publish dan check-platform-reqs PASS; tiada dependency baharu |
| PHP syntax/routes | PASS117 fail app/bootstrap/routes/tests/database/config; route:list --except-vendor PASS |
| Schema |14jadual dan9migrations setiap schema, bukan28jadual aplikasi |
| Aplikasi | users1/categories4/products4/images0/orders0/order_items0; originalrowhashes semua unchanged |
| Ujian selepas cleanup | users/categories/products/images/orders/items semuanya0; migrations9 kekal |
| Rahsia/fixtures | Credentialmarker QA tiada; .env/.local/private media ignored; screenshots sintetik sahaja |
| Master |47EB3B9261637558FB0F8A84A3A270DA757C5C724DDD980BC772951C7B03D7A4 |
| DESIGN |056D9EE3149283C4A2D7AC45E527F82E140B727715F170C7735FECB6F0DA1C42; byteunchanged |

Semakan kod bebas:1Important finitelease120s boleh tamat ketika checkoutmasihmenunggu; minorconfirmationUTC/MYT. Satu batch fix menukar blocking kepada OSflock sepanjang read→handle→sessionsave, timeoutwait10/503/RetryAfter10; stablehashedlockfiles private tidakdiunlinkaktif, OSreleaseketikaprosesmati. Regressionmereproduksi keduaduaFAILsebelumfix danPASSselepasnya; fullsuiteakhirPASS. Ini mengganti finiteleaseasal tanpa melemahkan DBlocks. Skop satuhost/localfilesystem menyokongflock, bukan multi-host/multithreaddeployment.

BrowserQA8001+testDB+syntheticcustomer/admin: cart/loginpreserve→invalidphone retainedaddress/focus→checkout/confirmationrefresh/history; admincancel/stokrestored, confirm/process/complete, paymenttetapunpaid. Finalrecheckcheckout/MYT/checkboxnativecomponent berjaya. Viewports360/768/1280 sampled tanpa horizontaloverflow; consolewarn/error kosong. Visualreview **ship** pada capturematrix,1Minorcheckbox dibetulkan, boundedrecheck **resolved/ship at fixscope**. Tiada fullsecondreviewdidakwa.

Codex tertutup dua kali semasa closeout; MySQL/server ikutberhenti. Instanceexisting dihidupkan dengan scripts/Start-Database.ps1 tanpa initialize/reset; privateQAmarker membenarkan scopedcleanup tepat selepasrestart. Credentialmarker dibuang. Hanya serverQA8001 dihentikan/tiadaproses; MySQL3306 dan aplikasi8000 loopback dipulihkan. Ujian akhir selepas pemulihan/cleanup di atas. FotoearlyQAunstyleddiasingkanprivate; bukancapturefinal.

Semua reviewrulings/costs, concurrencycases, screenshots dan NOT_VERIFIED ada dalam [qa/PHASE_4_RESULTS.md](qa/PHASE_4_RESULTS.md). No-JSbrowser/Firefox/perantifizikal/fullaccessibility/slow-network/old-newauthsessionIDconcurrency bukanPASS; nativeforms/source/Feature terpisahdaribuktibrowser. EFORGE/izin/iFYP/asetpelajar/narasi/UAT tetap pending. Tiada paidflag, gateway/penghantaransebenar, autoexpirypendingstocks atauFasa5.
