# EFORGE | Borang UAT dan latihan demo

Salin borang untuk setiap sesi. Tandakan latihan dalaman atau UAT klien. Hanya penguji sebenar boleh mengesahkan keputusan.

Jenis sesi __________  Tarikh __________  Penguji / peranan __________
URL dan versi __________  Peranti / pelayar __________  Folder bukti __________

Gunakan akaun rekaan dan produk demo yang mempunyai sekurang-kurangnya dua unit. Catat stok awal S dan harga seunit P. Gunakan persekitaran ujian berasingan untuk pesanan. Pengendali admin menggunakan sesi pelayar lain. Jangan rakam kata laluan, alamat atau maklumat peribadi.

| ID | Langkah penguji | Hasil dijangka | Hasil sebenar / status / bukti |
|---|---|---|---|
| 01 | Buka Shop, pilih kategori dan satu produk | Produk sepadan dengan kategori. Harga dan stok konsisten pada halaman butiran | |
| 02 | Buka Compare dan pilih kategori | Hanya model kategori yang dipilih dipaparkan | |
| 03 | Buka Contact dan pilih dua pin berlainan | Nama lokasi dan pautan arah sepadan dengan setiap pilihan | |
| 04 | Log masuk sebagai pelanggan dan tambah produk. Tukar kuantiti kepada 2 | Jumlah baris ialah 2 × P | |
| 05 | Cuba kuantiti S + 1 kemudian kembali kepada 2 | Sistem menghalang pembelian melebihi stok | |
| 06 | Kosongkan medan wajib checkout kemudian betulkan dan hantar sekali | Ralat dipaparkan dahulu. Satu pesanan demo muncul dalam My Orders tanpa caj sebenar | |
| 07 | Pelanggan cuba buka /admin | Akses pentadbiran disekat | |
| 08 | Admin semak pesanan tadi dan stok, kemudian batalkan | Stok berubah daripada S − 2 kepada S. Muat semula dan pastikan stok kekal S | |
| 09 | Pelanggan buka semula My Orders | Pesanan yang sama menunjukkan cancelled | |
| 10 | Pada telefon sebenar, buka menu, Shop, Compare dan Contact | Kawalan boleh disentuh, teks boleh dibaca dan menu tidak menutup kandungan selepas ditutup | |

Status setiap baris menggunakan Lulus, Gagal, Terhalang atau Belum diuji. Catat sebab jika terhalang.

## Rekod isu dan keputusan

ID ujian ____ Langkah menghasilkan semula ____ Kesan ____ Bukti ____
Pemilik pembaikan ____ Versi diuji semula ____ Tarikh dan hasil ____

Apa yang paling sukar digunakan? __________________________________
Apa yang mesti diubah sebelum diterima? __________________________
Keputusan penguji (terima / bersyarat / uji semula) ______________
Nama dan pengesahan penguji __________________ Tarikh _____________

## Pelan rakaman latihan 75 saat

| Masa | Paparan | Panduan narasi pelajar |
|---|---|---|
| 0–10 s | Home → Shop | Nyatakan masalah pengguna dan tujuan prototaip akademik |
| 10–25 s | Compare, tukar satu model | Terangkan satu perbezaan spesifikasi yang kelihatan |
| 25–40 s | Produk → Cart | Tunjuk harga, kuantiti dan pengiraan jumlah |
| 40–55 s | Ringkasan pesanan → My Orders | Terangkan checkout demo tanpa bayaran. Potong bahagian borang peribadi |
| 55–70 s | Admin → pesanan demo | Tunjuk stok sebelum dan selepas pembatalan |
| 70–75 s | My Orders | Tunjuk status akhir yang dilihat pelanggan |

Gunakan suara sendiri dan bahan yang dibenarkan. Semak sari kata, audio dan kebenaran aset sebelum penerbitan. Simpan catatan kerja sebenar dengan tarikh, perubahan, bukti, halangan dan refleksi sendiri untuk progress book.
