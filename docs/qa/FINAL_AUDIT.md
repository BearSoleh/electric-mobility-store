# Audit EFORGE sebelum UAT

Asas semakan ialah [spesifikasi asal](../../EFORGE_FYP_CODEX_MASTER_PROMPT.md) seksyen 2, 6, 11, 12, 14 dan 16, kod staging pada 0ea5be3 dan perubahan favicon tempatan. PDF taklimat asal tidak ditemui dalam repositori. Status ini menilai bukti teknikal dan tidak menentukan markah 80% universiti.

## Kemas kini selepas audit, 31 Disember 2026

Status tempatan ini menggantikan keputusan asal untuk modul 03, 08 dan 09 di bawah. Railway belum dikemas kini.

- Borang menghantar POST /enquiries dengan CSRF, validasi dan had lima permintaan seminit. Mesej masuk ke jadual enquiries sahaja. Tiada e-mel dihantar. Admin membuka /admin/enquiries, memilih mesej dan menyimpan status New, Read atau Resolved. Membuka mesej sahaja tidak mengubah status.
- /admin/customers menyediakan carian nama atau e-mel dan sejarah pesanan baca sahaja. Admin tidak disenaraikan sebagai pelanggan.
- Hero menggunakan video pengguna dengan kawalan main dan jeda. Semak izin media sebelum penerbitan.
- Katalog Canva membekalkan spesifikasi tambahan melalui config/ride.php untuk EFORGE V1, LĀTOR X, HILEY Maxspeed X9S dan SUPERLUX EB1. Motor, jarak dan bateri masih dibaca dari DB. Tiga draf daripada CanvaDraftSeeder kekal tidak aktif dengan harga sementara sifar dan stok sifar. Lengkapkan harga, gambar dan stok sebelum mengaktifkannya.
- MySQL tempatan dan ujian sudah dimigrasi. Untuk pemasangan baharu jalankan php artisan migrate dan php artisan db:seed --class=CanvaDraftSeeder selepas kategori demo tersedia. Startup staging mengimport draf sekali sahaja.
- Build lulus. Laravel 123/123 dengan 1,263 assertions termasuk simpanan DB, Mail fake, kawalan akses, status dan draf. Chrome 6/6 termasuk main dan jeda video. Ujian Chrome memintas POST sebelum DB. Ujian Laravel mengesahkan simpanan sebenar dalam transaksi ujian.
- Baki kerja meliputi UAT, semakan izin, dokumentasi akademik dan penerbitan staging.

## Rekod asal sebelum perubahan

### Semakan modul

| Modul | Bukti dan batasan |
|---|---|
| 01 Layout | Header, footer, pautan Compare dan menu responsif diuji dalam Chrome. Favicon SVG dan ICO baharu boleh dibaca. Pautan sosial pihak luar belum disahkan oleh klien. |
| 02 Akaun | AuthenticationTest, AdminAccessTest dan AdminProvisioningTest lulus. Dua peranan dan sekatan admin tersedia. Reset kata laluan melalui e-mel ialah pilihan. |
| 03 Home | Hero, kategori, produk pilihan dan perbandingan tersedia. Video wajib belum ada. |
| 04 Shop | CatalogBrowsingTest dan ProductMediaTest lulus. Carian, kategori, susunan harga, pagination dan butiran produk tersedia. Semak harga dan spesifikasi dengan klien. |
| 05 Cart | CartTest dan SessionCartStateTest lulus untuk operasi troli dan keadaan sesi. |
| 06 Checkout | CheckoutTest, CheckoutAuthTest dan CheckoutConcurrencyTest lulus. Caj penghantaran boleh dikonfigurasi. Pesanan simulasi kekal unpaid. Gateway sebenar di luar MVP. |
| 07 Pelanggan | AccountNameTest dan OrderAccessTest lulus. Nama sendiri boleh diedit, sejarah dan butiran pesanan dihadkan ikut pemilik. Sahkan jika klien perlukan suntingan maklumat lain. |
| 08 Admin | Dashboard, CRUD kategori dan produk, pengurusan pesanan dan pemulangan stok tersedia. Tiada senarai atau halaman butiran pelanggan baca sahaja dalam routes/web.php. |
| 09 About dan Contact | Maklumat cawangan dan peta tersedia. Borang hanya membuka draf e-mel. Tiada storan pertanyaan atau inbox admin. |
| 10 Media | Imej produk tersedia. Sahkan izin logo, foto, teks, bukti reka bentuk pelajar dan video. Narasi jika ada mesti suara pelajar sendiri. |

### Cara borang berfungsi sebelum perubahan

[Komponen](../../resources/views/components/enquiry.blade.php) dipaparkan apabila JavaScript aktif. [Skrip](../../resources/js/showrooms.js) membina pautan mailto menggunakan [konfigurasi cawangan](../../config/showrooms.php). Petaling Jaya menggunakan eforgemy@gmail.com dan Kota Kemuning menggunakan eforgekk@gmail.com.

Pengunjung perlu tekan Send dalam aplikasi e-mel. Alamat yang ditaip dimasukkan ke badan mesej. Akaun yang dipilih dalam aplikasi menjadi pengirim sebenar. Tanpa aplikasi yang dikonfigurasi, draf mungkin tidak dibuka. Tanpa JavaScript, pautan e-mel dan telefon kekal tersedia. Tiada rekod dalam MySQL tempatan atau SQLite Railway. Selepas penghantaran, semak Sent pengirim atau Inbox/Spam penerima dengan akses sah.

### Keutamaan asal sebelum penyerahan

1. Lengkapkan Modul 09 dengan POST, CSRF, validasi server, had kadar, pilihan cawangan sah, simpanan DB dan maklum balas berjaya/gagal. Uji rekod kekal selepas refresh dan hanya admin boleh membaca serta menanda selesai. Gunakan data rekaan di staging.
2. Lengkapkan Modul 08 dengan senarai dan butiran pelanggan baca sahaja. Uji akses tetamu dan pelanggan ditolak, sembunyikan maklumat sensitif.
3. Dapatkan izin media dan masukkan video promosi atau tutorial dengan kawalan, kapsyen dan poster. Uji playback telefon dan desktop.
4. Selaraskan README, sitemap, ERD dan pelan pembangunan dengan staging, suntingan nama serta modul baharu selepas siap. Semak storyboard, flowchart, iFYP bercop dan bertandatangan, progress book dan bukti sumbangan pelajar. Jalankan [UAT](../UAT.md) bersama klien dan rekod keputusan sebenar.

### Bukti ujian asal

- Build Vite lulus. Laravel lulus 119 ujian dengan 1,220 assertions pada MySQL ujian.
- Chrome tempatan lulus enam ujian dalam footer.cjs, navigation.cjs dan showrooms.cjs. Ujian footer memintas destinasi sebelum aplikasi e-mel dibuka. Kedua-dua penerima, nama, e-mel, subjek, mesej, validasi kosong dan decoding ikon disemak. Tiada penghantaran sebenar. Ujian peta tidak bergantung pada jubin luar.
- Railway staging memberi respons berjaya untuk Home, Shop, About, Contact, Cart, Register dan kedua-dua login. Sepuluh halaman produk serta sepuluh foto utama dari Shop memberi HTTP 200. Tiada transaksi atau perubahan data live dibuat.
- Ujian ini tidak meliputi setiap butang pada peranti fizikal, keseluruhan aksesibiliti, penghantaran e-mel, atau pengesahan klien. Semak semula risiko sesi serentak yang direkod dalam [QA Fasa 5](PHASE_5_RESULTS.md). Favicon baharu belum diterbitkan ke Railway.
