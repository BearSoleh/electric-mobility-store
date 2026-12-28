# Katalog tempatan dan semakan 28 Disember 2026

Pilihan mengikut susunan awal empat kategori di [kedai EFORGE](https://www.eforgebikes.com/store). Tiada kedudukan jualan disahkan.

| Kategori | Model |
|---|---|
| Electric Bicycle | GFR-02, EFORGE V1, EFORGE X1 |
| Electric Bike | QQ, LĀTOR X, LĀTOR G |
| Electric Motorcycle | SUPERLUX EB1, TROMOX M05 |
| Electric Scooter | EFORGE RS300, HILEY Maxspeed X9S |

[Manifest produk](../../database/seeders/eforge.json) merekod pautan asal, foto utama, harga RM, spesifikasi dan checksum. Kuantiti demo awal ialah 5 untuk produk yang boleh dibeli dan 0 untuk X1 serta X9S. Tiada penyegerakan stok. Jarak X1 menggunakan bantuan pedal dan motosikal menggunakan mod Eco.

## Pulihkan katalog pada salinan tempatan

Gunakan pangkalan data tempatan yang sudah mempunyai empat kategori DemoCatalogSeeder. Semak destinasi dan kebenaran media dahulu.

1. Jalankan `node scripts/eforge-photos.mjs` dari akar projek. Skrip menyemak database/seeders/photos dan mengambil gambar yang tiada sahaja.
2. Jalankan `php artisan db:seed --class=EforgeCatalogSeeder`. Import melangkau model yang telah dimasukkan termasuk rekod soft delete. Empat contoh asal disembunyikan berdasarkan kunci, nama dan SKU demo.
3. Semak Shop, Compare, foto dan pautan asal. Simpan backup storan katalog bersama pangkalan data.

## Bukti teknikal

- Build Vite lulus. Suite Laravel selepas import lulus 117 ujian dengan 1,200 assertion menggunakan MySQL ujian.
- Sebelum import, Chrome dan Firefox masing-masing lulus lima ujian navigasi dan peta pada SQLite sementara. Jalankan kedua-dua fail tests/Browser/navigation.cjs dan tests/Browser/showrooms.cjs melalui node --test dengan Playwright dalam NODE_PATH, QA_BASE_URL pada 127.0.0.1 dan QA_BROWSER ditetapkan kepada chrome atau firefox.
- Selepas import, permintaan melalui kernel Laravel tempatan mengesahkan 10 nama pada Home dan Shop, 10 halaman produk dengan pautan sumber, harga pangkalan data dan checksum 10 respons gambar.
- Peranti fizikal, UAT bersama klien, video dan kebenaran penggunaan awam masih belum disahkan. Railway menjalankan import sekali apabila versi ini dimulakan.
