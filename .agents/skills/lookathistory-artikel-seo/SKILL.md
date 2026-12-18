---
name: lookathistory-artikel-seo
description: >-
  Panduan end-to-end penulisan, riset, dan optimasi SEO artikel sejarah untuk
  Look at History (lookathistory.web.id). Gunakan skill ini saat diminta menulis
  draf artikel baru, meriset topik sejarah, memperbarui konten lama berbasis data
  GSC, menyusun metadata SEO, FAQPage, referensi akademik, atau memperkuat
  internal linking kluster topik di CMS Laravel Look at History.
---

# Look at History — Editorial & SEO Article Workflow

Skill ini memastikan setiap artikel yang ditulis atau dioptimasi untuk `lookathistory.web.id` memiliki kualitas editorial sejarah yang akurat, enak dibaca, bebas gaya AI generik, serta lulus penuh 15 pemeriksaan `App\Services\SeoAudit`.

---

## 1. Riset Sumber & Analisis SERP

Sebelum menulis atau memperbarui artikel:

1. **Riset web & kompetitor SERP:** Gunakan MCP `parallel_parallel-search` (`web_search`, `web_fetch`) atau `keenable_keenable` (`search_web_pages`, `fetch_page_content`) untuk:
   - Memetakan sudut pandang dan poin wajib dari hasil halaman 1 Google.
   - Memverifikasi tanggal, nama tokoh, angka, dan konteks peristiwa sejarah dari sumber tepercaya.
2. **Riset sumber akademik (untuk kolom `references`):** Bila topik membutuhkan rujukan buku atau jurnal ber-DOI, gunakan skill `literature-search-openalex` agar daftar referensi kredibel (buku sejarawan, jurnal universitas, arsip resmi).
3. **Jika mengoptimasi artikel lama:** Periksa kueri nyata dari Google Search Console terlebih dahulu agar `meta_title`, `meta_description`, H2 pembuka, dan FAQ langsung menjawab frasa pencarian dengan tayangan tertinggi.

---

## 2. Standar Metadata CMS (Target 15/15 `SeoAudit`)

Isi seluruh kolom metadata artikel dengan aturan ketat berikut:

- **`focus_keyword`:** Frasa utama huruf kecil **tanpa diakritik** (contoh: `perjanjian sevres`, bukan `perjanjian sèvres`) agar selaras dengan ketikan pengguna Indonesia dan pengecekan literal `SeoAudit`.
- **`judul` (`<h1>`):** Informatif, spesifik, mencerminkan sudut pandang artikel. Jangan mengubah `slug` artikel lama yang sudah terindeks kecuali memang direncanakan dengan redirect 301.
- **`meta_title`:** **30–60 karakter**, wajib memuat `focus_keyword` secara persis. (`App\Support\Seo::title()` otomatis menambahkan ` | Look at History` hanya jika panjang total tetap ≤ 60 karakter.)
- **`meta_description`:** **120–160 karakter** (ideal 135–155 karakter), wajib memuat `focus_keyword` secara persis, merangkum isi konkret, dan memicu klik tanpa clickbait murahan.
- **`slug`:** Ringkas, huruf kecil dengan tanda hubung, mengandung versi slug dari `focus_keyword`.
- **`ringkasan`:** 1–2 kalimat padat (140–240 karakter) yang merangkum konflik/pertanyaan utama artikel.
- **`noindex`:** Pastikan tidak dicentang untuk artikel publik (artikel `noindex` otomatis dikecualikan dari `/sitemap.xml` dan IndexNow).

---

## 3. Gaya Penulisan & Struktur Konten

- **Bahasa & nada:** Bahasa Indonesia baku yang mengalir, analitis, berimbang, dan langsung ke inti.
- **Anti-AI slop:**
  - Hindari pembuka klise seperti *"Dalam perjalanan sejarah manusia..."*, *"Di era modern ini..."*, *"Artikel ini akan membahas..."*, atau *"Mari kita telusuri..."*.
  - Hindari daftar panjang yang mengulang poin yang sama dan kesimpulan yang terlalu dramatis/generik.
  - Gunakan fakta konkret: tahun pasti, nama perjanjian/tokoh, jumlah pasukan, batas wilayah, dan sebab-akibat historis.
- **Paragraf pertama:** Wajib langsung menjawab pertanyaan utama pembaca dan memuat `focus_keyword` secara natural.
- **Hierarki heading:**
  - DILARANG memakai `<h1>` di dalam isi `konten` (`<h1>` sudah dipakai oleh judul halaman).
  - Gunakan tag `<h2>` dan `<h3>` asli. JANGAN gunakan paragraf bold besar (`<p><strong class="ql-size-large">`) sebagai pengganti subjudul.
  - Minimal satu `<h2>` (idealnya H2 pembuka) wajib memuat `focus_keyword`.
- **Kedalaman artikel:** Targetkan **900–1.400 kata** (batas minimal `SeoAudit` adalah 800 kata).
- **Tabel perbandingan (bila relevan):** Saat membandingkan dua perjanjian, tokoh, atau era, gunakan `<table>` dengan jumlah kolom `<td>` yang konsisten di setiap baris `<tr>` (termasuk baris header agar tidak menyatu ke dalam satu sel di editor Quill).
- **Gambar & media:**
  - DILARANG menyisipkan gambar base64 (`data:image/`).
  - Setiap `<img>` dalam konten dan gambar `cover` wajib memiliki `alt` text yang deskriptif serta `<figcaption>` yang relevan dengan konteks sejarahnya.

---

## 4. Arsitektur Kluster & Internal Linking

Periksa peta kluster di `/admin/kluster` atau `/admin/kluster/graph-data` sebelum memublikasikan:

1. **Tentukan peran kluster:** `Pilar Hub` (`is_pillar = true`) untuk topik payung luas, atau `Turunan` (`pillar_id`) untuk subtopik spesifik.
2. **Tautan keluar (outgoing links):**
   - Minimal **3 internal link** di dalam `konten`.
   - Artikel turunan **wajib** menautkan balik ke artikel pilar induknya.
   - **Panjang anchor text wajib ≤ 6 kata** (ideal 2–5 kata) dan menyatu alami dalam kalimat, bukan kalimat panjang penuh.
3. **Tautan masuk (incoming links):**
   - Setelah artikel diterbitkan atau dioptimasi, tambahkan minimal **2–3 internal link masuk** dari artikel lain dalam kluster yang sama (atau lintas kluster yang relevan) menuju artikel ini agar tidak menjadi halaman minim perujuk (*referring page*) di GSC.

---

## 5. Blok FAQ (`FAQPage` JSON-LD) & Referensi

- **FAQ (3–5 item):**
  - Pilih pertanyaan yang paling mungkin dicari pembaca (termasuk variasi pertanyaan dari tab Kueri GSC).
  - Jawab langsung di kalimat pertama secara ringkas dan faktual (30–60 kata per jawaban).
- **Referensi (`references`, minimal 3 sumber):**
  - Prioritaskan buku sejarawan akademis, artikel jurnal dengan tautan DOI, arsip resmi, atau ensiklopedia kredibel (mis. Britannica).
  - Format konsisten: `Penulis (Tahun). Judul Buku/Artikel. Penerbit/Jurnal.` disertai URL resmi yang valid.

---

## 6. Daftar Verifikasi Sebelum Selesai

Sebelum menandai penulisan atau optimasi selesai, pastikan seluruh poin ini terpenuhi:

1. Panel **Audit SEO** di `/admin/artikel/{slug}/edit` menunjukkan **15/15 lolos (0 warning)**.
2. Seluruh heading menggunakan `<h2>`/`<h3>` asli, tabel (jika ada) memiliki kolom seimbang per baris, dan seluruh `<figure>`/`alt` utuh.
3. Internal link masuk dan keluar terverifikasi di `/admin/kluster/graph-data`.
4. Halaman publik live merender HTTP `200`, `<title>`, `<meta name="description">`, dan schema `FAQPage` JSON-LD dengan bersih.
5. Catatan sistem: menyimpan perubahan pada `judul`, `konten`, `meta_*`, `ringkasan`, `faq`, atau `references` otomatis memperbarui `content_updated_at` (`lastmod` di `/sitemap.xml` dan `dateModified` schema) serta mengirim ping ke `IndexNowService`.
