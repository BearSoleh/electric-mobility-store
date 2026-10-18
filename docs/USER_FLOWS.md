# Aliran pengguna

Status: katalog/CRUD Fasa 3 siap, 18 Oktober 2026. Aliran checkout/orders di bawah masih cadangan. Home → Shop atau kategori → search/filter/sort → product detail → Back to shop. Home featured mengambil produk aktif daripada DB. Register/login → account → logout; Remember me tersedia. Admin ciptaan pengguna melalui CLI hidden prompt → /admin/login → overview → Categories/Products → create/read/edit → Save → success. Guest admin route → admin login; customer →403.

Kategori kosong: show → named confirmation → delete. Kategori berproduk termasuk archived ditolak; deactivate menyembunyikan seluruh kategori tanpa mengubah flag setiap produk. Produk: create defaultinactive → edit/aktifkan → public jika kategori aktif; deactivate boleh diaktifkan semula; named confirmation → archive soft-delete. Produk archived tidak boleh restore/reassign melalui UI fasa ini. Media baru dipilih semula selepas validation error; optional fields boleh kosong, nilai edit dikekalkan. Tiada langkah pembelian tersedia.

## Pelanggan

Home -> Shop/kategori -> carian/penapis -> detail -> quantity -> cart -> kemas kini/buang -> checkout -> login/register jika perlu -> kembali checkout -> alamat dan semakan manual/demo -> validasi server/transaction/stock lock -> pengesahan pending_payment -> My Orders.

Cadangan cart: session 120 minit; ID session dijana semula ketika login sambil mengekalkan cart sesi yang sama. Tiada cart persistent lain untuk digabung dalam MVP. Harga/stok disemak semula sebelum checkout. Session tamat menyebabkan cart baharu dan mesej jelas, bukan pesanan palsu.

Produk inactive/hilang, stok rendah, harga berubah, quantity tidak sah, sesi tamat dan penghantaran berganda perlu gagal dengan mesej boleh diambil tindakan; order separa tidak dibenarkan.

## Pentadbir

Login -> auth/role check -> dashboard -> CRUD kategori/produk -> upload media berizin -> review pesanan -> transisi status dibenarkan -> inventori konsisten -> logout.

Pentadbir tidak boleh mengubah snapshot harga sejarah. Cancellation berulang tidak memulangkan stok berulang. Maklumat pelanggan hanya minimum yang diperlukan.

## Kelulusan kandungan dan akademik

Pelajar mendapatkan pengesahan klien -> iFYP rasmi bertandatangan/bercop -> aset dan dataset berizin -> pelajar menghasilkan/menyemak wireframe/storyboard -> penyelia menyemak -> kandungan diluluskan dimasukkan -> UAT dan bukti sebenar oleh pelajar.

Pengguna melaporkan kelulusan bantuan AI/pembangun sudah diperoleh. EFORGE masih calon klien; kebenaran jenama/aset belum diterima. Narasi, jika digunakan, direkod oleh pelajar sendiri tanpa suara AI.
