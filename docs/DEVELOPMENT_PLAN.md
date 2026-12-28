# Pelan pembangunan

Kemas kini 28 Disember 2026 — [Katalog dan ujian](qa/CATALOG.md) · [Persediaan UAT](UAT.md). Catatan bertarikh sebelum ini ialah rekod sejarah.

Tarikh: 17 Oktober 2026. Anggaran enam minggu; tarikh akademik sebenar mengatasi anggaran ini. Ini perancangan, bukan rekod kerja pelajar yang telah dilakukan.

| Minggu | Fokus | Hasil yang perlu dibuktikan |
|---|---|---|
| 1 / Fasa 1 | Audit, keperluan, dokumentasi, setup Laravel/MySQL/Vite/Tailwind | Homepage placeholder, ujian asas/build, blocker sebenar direkod |
| 2 / Fasa 2 siap, 18 Oktober 2026 | UI shell asal + authentication | Design/pelan diluluskan; register/login/logout, Remember me, admin role protection/CLI dan 34 ujian lulus |
| 3 / Fasa 3 siap, 18 Oktober 2026 | Katalog dan CRUD admin | Design/pelan diluluskan, kategori/produk/private media, carian/penapis/sort/detail; 66 tests/494 assertions PASS, code/visual review |
| 4 / Fasa 4 siap teknikal, 18 Oktober 2026 | Cart, checkout dan orders | Transaksi MySQL, idempotency, snapshot, inventory, history/admin; 112 tests/1122 assertions PASS,12 kes proses sebenar |
| 5 / QA dan kemasan siap, 2 November 2026; multimedia pending | Media berizin dan QA | Navigasi no-JS dibaiki; checkout JS/no-JS dan upload JPEG diperiksa. Dua minor ditutup; suite 112/1122 serta 3 browser tests PASS pada lima lebar. Video berizin dan bukti pelajar masih pending; lihat qa/PHASE_5_RESULTS.md |
| 6 | UAT dan handover | Bug utama selesai, dokumentasi/demonstrasi; deployment hanya jika diluluskan |

Gate setiap fasa: jelaskan fail dan keputusan, jalankan ujian relevan, rekod hasil sebenar dan tunggu pengesahan sebelum fasa berikutnya. Tidak membina semua modul sekali gus.

Definition of done modul: fungsi sebenar/DB apabila berkaitan, semua route/action berfungsi, authorization dan validasi server-side, ujian positif/negatif lulus, responsif/keyboard, feedback sesuai, dokumentasi boleh diterangkan pelajar dan kandungan berizin atau dilabel demo.

Fasa 1 belum lengkap jika app tidak boleh boot atau build belum dibuktikan. Jika servis MySQL tidak tersedia, migrations dan ujian DB kekal BLOCKED secara jelas; homepage boleh menggunakan file sessions/cache sementara mengikut Seksyen 17.6.

Milestone pelajar: iFYP bertandatangan dan bercop pada Minggu 3 Jumaat; tarikh kalendar perlu pengesahan jadual universiti. Pelajar menyimpan progress book, reka bentuk asal dan bukti ujian sebenar sendiri.

Langkah setup: [PHASE_1_PLAN.md](PHASE_1_PLAN.md); Fasa2/3: PHASE_2_PLAN.md dan PHASE_3_PLAN.md; Fasa4: [PHASE_4_PLAN.md](PHASE_4_PLAN.md). Hasil sebenar [ENVIRONMENT.md](ENVIRONMENT.md) dan [QA Fasa4](qa/PHASE_4_RESULTS.md). Pengguna meluluskan Fasa4 dengan "Alright proceed". Skop QA/kemasan Fasa5 diluluskan dengan "Proceed" pada 2 November 2026; [hasil dan baki](qa/PHASE_5_RESULTS.md). Multimedia kekal pending; Fasa6 belum dimulakan.

Lima increment Fasa4 dilaksanakan selepas approval: schema/Money → cart/session → checkout/auth → order/admin/concurrency → QA/review/docs. Shipping demo RM0/Malaysia, quote20min, session120min dan status/stok dilaksanakan. Review lease120s menemui gap request panjang; OS lock hingga session save menggantikannya, regression RED→GREEN. Semua perubahan local/backup sahaja; tiada Phase4commit/push/deploy.
