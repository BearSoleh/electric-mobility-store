# Sistem reka bentuk — Fasa 2

Arah yang diluluskan: cinematic hero dan kandungan editorial. Ferrari en-MY memberi rujukan skala imej/hierarki; Fellside Cycles Framer memberi rujukan krim/forest/lime dan ruang kandungan. Tiada template, kod, copy atau aset kedua-duanya digunakan. Mockup asal dalam docs/design ialah konsep AI; implementasi ialah HTML/Blade sebenar dengan pindaan Shop.

| Token | Nilai / kegunaan |
|---|---|
| Ink | #101714 — header, hero, primary text |
| Forest | #153D2E — footer, auth accents |
| Paper | #F4F1E8 — latar kandungan |
| Lime | #CEF43B — tindakan utama |
| Muted | #536057 — body sekunder |
| Field fill / border | #FFFEFA / #7B8774; boundary contrast 3.34:1 atas paper, 3.74:1 atas fill |
| Font | Outfit variable 100–900, setempat; SIL OFL disertakan |
| Radius | 6–7px borang/butang; 10–12px panel foto |

Sumber token dan aturan sebenar: resources/css/phase-two.css; diimport oleh app.css. Heading desktop hero hingga 96px, body 16px; mobile heading berskala dan tidak menindih foto. Container maksimum 1392px; margin 56px desktop, 36px tablet, 20px telefon. Grid kategori empat lajur desktop, dua pada <=900px. Auth dua panel desktop; visual disembunyikan pada <=900px untuk mengutamakan borang.

Hero statik berfoto konsep gelap, teks putih HTML dan Shop mobility. Section krim mempunyai empat native details; satu kenderaan lengkap per aset telus dengan contain. Tiada product card harga/stock palsu. Gambar/font dimuatkan setempat, tiada runtime hotlink. Prompt, fail dan lesen: docs/design/phase-2-media-provenance.md dan phase-2-category-prompts.md.

Interaksi: menu mobile aria-expanded dengan Escape/focus return dan keyboard trap ketika terbuka; Show/Hide password type=button dengan label; field label/error/hint; POST feedback/loading; skip link/focus rings; reduced motion mematikan entrance/transition. Native details kekal berfungsi tanpa JavaScript. Notis academic demo mesti kekal terbaca.

Browser QA: Chromium dalam aplikasi pada 360/768/1280px, semakan flows sintetik dan satu independent visual pass. Foto kategori/contact-sheet dan border borang dibaiki dalam satu batch, kemudian root reviewer menyemak render akhir desktop/telefon. Ini bukan audit WCAG penuh atau pengesahan Firefox/peranti fizikal. Bukti teknikal sebenar dalam docs/qa; bukan progress book pelajar.
