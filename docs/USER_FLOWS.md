# Aliran pengguna semasa

Fasa4 siap teknikal, 18 Oktober2026; English/Shop/design Fasa2/3 dikekalkan. Bantuan teknikal untuk semakan, bukan hasil akademik asal pelajar.

## Guest dan customer

Home→Shop/kategori→search/filter/sort→detail→quantity→Add to cart→Update/Remove→checkout. Guest diarahkan sign in/register, session dijana semula sambil cart dikekalkan, kemudian kembali ke checkout melalui marker server sahaja. Login biasa menuju account mengikut role; tiada arbitrary redirect URL. Logout membersihkan cart/quote/auth.

Cart idle120min,20 jenis,quantity1–99<=stock. Harga/visibility dibaca semasa; unavailable line berlabel generik tanpa hidden media/nama dan boleh Remove. Stocklow meminta Update/Remove, tidak clamp senyap. Empty cart menuju Shop. Stok belum ditolak sebelum order sah.

Checkout customer sahaja→recipient/address Malaysia/postcode5digit/phone7–15digit→semak totals server+shipping demo→acknowledgement→Place demo order. Quote20min terikat user/nonce/version/lines/fee. Validation errors mengekalkan butiran dan fokus summary. Quote/price/category/cart berubah atau tamat→gagal selamat dan review semula, tiada order separa.

Transaction→category/product locks tersusun→recheck current data→order+immutable items→deduct sekali→commit→clear cart hanya jika nonce/version sama→303confirmation. Refresh confirmation tidak membuat write; key+normalized details sama selepas lost response memulangkan order asal, details berbeza409. Retry lama tidak mengosongkan cart baharu. CSRF419 dan sessionlocktimeout503 memberi pautan GET pemulihan, bukan automatic POST replay.

Confirmation→My Orders→own detail/status/recipient snapshots. Foreign order404 walaupun nombor diketahui; admin customer routes403. Tiada edit/cancel customer; tiada profile editor. Semua pesanan unpaid/manual_demo/is_demo, tanpa payment atau delivery sebenar.

## Admin

CLI hidden admin ciptaan pengguna→/admin/login→overview→Categories/Products/Orders. CRUD katalog kekal seperti Fasa3: defaultinactive, aktif jika categoryaktif; categoryempty confirmed delete, categorywithchildren termasuk archived ditolak; deactivate menyembunyikan; product confirmed softarchive. Fail media lama private tidak dipurge; restore/reassign belum ada.

Orders→search literal ordernumber/recipient/email dan statusfilter→detail read-only→pilih nextstatus+named confirmation→server lockorder/recheck expectedstatus→transaction→feedback. Pending payment→Confirmed/Cancelled; Confirmed→Processing/Cancelled; Processing→Completed. Completed/Cancelled terminal. Same-target retry no-op; stale/dilarang ditolak.

Cancel→lock sorted products withTrashed→tambah quantities kepada stok semasa tepat sekali→setrestored/status/actor/timestamp. Missing reference/invalid marker/stockcap1,000,000 menggagalkan seluruh cancel. Completed tidak restock. Payment tetapunpaid, Confirmed bukan bukti bayaran. Pending stocks tiada auto-expiry; admin cancel apabila demo tidak diteruskan.

## Bukti dan sempadan

Aliran browser sintetik pada server8001/testDB: guestcart→login→invalidphone retainedfields/focus→place/refresh/history; admincancel/restock dan confirmed/processing/completed. Registerreturn, stale/expired/foreign/errors dan matrix penuh diuji Feature.12 kes proses sebenar membuktikan DB/sessionoverlap termasuk checkout panjang/ownerprocessdeath. No-JS browser/Firefox/peranti fizikal/old-new sessionID auth concurrency belum disahkan; bukan UAT. Lihat qa/PHASE_4_RESULTS.md.

Klien/iFYP/aset/narasi pelajar/UAT/progress book sebenar kekal pending. EFORGE calon sahaja. Fasa5/deployment/Gitpush Fasa4 memerlukan pengesahan baharu.
