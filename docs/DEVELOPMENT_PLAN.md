# Pelan pembangunan

Tarikh: 17 Oktober 2026. Anggaran enam minggu; tarikh akademik sebenar mengatasi anggaran ini. Ini perancangan, bukan rekod kerja pelajar yang telah dilakukan.

| Minggu | Fokus | Hasil yang perlu dibuktikan |
|---|---|---|
| 1 / Fasa 1 | Audit, keperluan, dokumentasi, setup Laravel/MySQL/Vite/Tailwind | Homepage placeholder, ujian asas/build, blocker sebenar direkod |
| 2 / Fasa 2 siap, 18 Oktober 2026 | UI shell asal + authentication | Design/pelan diluluskan; register/login/logout, Remember me, admin role protection/CLI dan 34 ujian lulus |
| 3 / Fasa 3 siap, 18 Oktober 2026 | Katalog dan CRUD admin | Design/pelan diluluskan, kategori/produk/private media, carian/penapis/sort/detail; 66 tests/494 assertions PASS, code/visual review |
| 4 | Cart, checkout dan orders | Transaksi MySQL, idempotency, snapshot, inventory, history dan transisi admin |
| 5 | Media berizin dan QA | Video, responsif, accessibility, validation/empty/error states; bukti pelajar |
| 6 | UAT dan handover | Bug utama selesai, dokumentasi/demonstrasi; deployment hanya jika diluluskan |

Gate setiap fasa: jelaskan fail dan keputusan, jalankan ujian relevan, rekod hasil sebenar dan tunggu pengesahan sebelum fasa berikutnya. Tidak membina semua modul sekali gus.

Definition of done modul: fungsi sebenar/DB apabila berkaitan, semua route/action berfungsi, authorization dan validasi server-side, ujian positif/negatif lulus, responsif/keyboard, feedback sesuai, dokumentasi boleh diterangkan pelajar dan kandungan berizin atau dilabel demo.

Fasa 1 belum lengkap jika app tidak boleh boot atau build belum dibuktikan. Jika servis MySQL tidak tersedia, migrations dan ujian DB kekal BLOCKED secara jelas; homepage boleh menggunakan file sessions/cache sementara mengikut Seksyen 17.6.

Milestone pelajar: iFYP bertandatangan dan bercop pada Minggu 3 Jumaat; tarikh kalendar perlu pengesahan jadual universiti. Pelajar menyimpan progress book, reka bentuk asal dan bukti ujian sebenar sendiri.

Langkah setup: [PHASE_1_PLAN.md](PHASE_1_PLAN.md); Fasa 2: [PHASE_2_PLAN.md](PHASE_2_PLAN.md); Fasa 3: [PHASE_3_PLAN.md](PHASE_3_PLAN.md), hasil sebenar [ENVIRONMENT.md](ENVIRONMENT.md) dan [QA](qa/PHASE_3_RESULTS.md). Fasa 4 belum diluluskan/dimulakan. Pelan cart/checkout/orders mesti direview dan diluluskan sebelum implementasi.
