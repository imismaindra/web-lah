# Rencana Optimasi SEO — lookathistory.web.id

> Dibuat 23 Nov 2026 dari laporan **Seobility** (PDF + screenshot) dan **SEO Optimer** untuk artikel uji *Perjanjian Sèvres*.
>
> **Asumsi stack:** Laravel + MySQL, primary key UUID, gambar di storage lokal, hosting shared. Contoh kode memakai Blade. Kalau halaman publik kamu Inertia/React, lihat catatan di §5.2.
> Nama model, kolom, dan route (`Article`, `content`, `articles.show`) hanya contoh. Sesuaikan dengan kodemu.

---

## 1. Ringkasan temuan

| Area | Skor | Catatan |
|---|---|---|
| On-Page SEO (Optimer) | **A** | Sudah bagus |
| GEO (Optimer) | **B-** | Bisa naik dengan ringkasan, penulis jelas, referensi tertaut, schema |
| Links (Optimer) | **F** | Detail tidak terlihat di screenshot. Kemungkinan besar backlink hampir nol + link eksternal |
| Usability (Optimer) | **D+** | Detail belum terlihat, lihat §7 |
| Performance (Optimer) | **B+** | Tapi Seobility menilai performa 0/2 |
| Page quality (Seobility) | 73% | Konten 8/9 |
| Meta data (Seobility) | 80% | Title 1/3, meta description 2/2 |
| Link structure (Seobility) | 82% | Internal links 2/5 |
| Server configuration (Seobility) | 54% | HTTP header 2/2, Performance 0/2 |
| External factors (Seobility) | **3%** | Backlink 0/4, hanya 1 referring domain |

**Sudah baik, jangan diubah:** meta description 146 karakter, satu H1, canonical self-referencing, semua gambar punya alt, schema markup ada, sitemap + robots.txt valid, HTTPS benar, kompresi aktif, tidak ada konten duplikat, 1315 kata, 43 paragraf, panjang kalimat rata-rata 14 kata.

**Masalah utama, urut dampak:**

1. HTML halaman **4.362 kB (±4,3 MB)**. Normalnya ratusan kB.
2. Waktu respons **4,98 detik** (target < 0,4 detik menurut Seobility).
3. Title ganda: `... | Look at History | Look at History` (80 karakter, 716 px; batas 580 px).
4. Struktur heading: "Isi Perjanjian Sèvres" jadi **h3**, "Referensi" jadi h3, dan heading "Mustafa Kemal: Tokoh yang Menolak..." tidak muncul di outline.
5. Anchor internal link: terlalu panjang, terduplikasi, dan 2 link tanpa anchor text.
6. Link share (WhatsApp, Facebook, Instagram) tanpa `nofollow`. Referensi tidak ditautkan. Link Instagram hanya ke `instagram.com/` generik.
7. Backlink hampir nol.
8. Penulis tertulis "Admin". Schema perlu diverifikasi.

---

## 2. Prioritas dan urutan kerja

| ID | Tugas | Dampak | Usaha | Prioritas |
|---|---|---|---|---|
| T1 | Title ganda | Tinggi | 5 menit | **P0** |
| T2 | HTML 4,3 MB | Sangat tinggi | 1–3 jam | **P0** |
| T3 | Waktu respons 4,98 s | Sangat tinggi | 2–4 jam | **P0** |
| T4 | Hierarki heading | Sedang | 15 menit | **P0** |
| T5 | Anchor text internal link | Sedang | 20 menit | **P0** |
| T6 | `nofollow` share link, referensi jadi link, link IG | Sedang | 30 menit | **P1** |
| T7 | Field SEO di form artikel + panel audit | Tinggi (jangka panjang) | 1 hari | **P1** |
| T8 | Komponen SEO head (OG, Twitter, schema) | Tinggi | 3–4 jam | **P1** |
| T9 | noindex `/login`, `/cari` + robots.txt | Sedang | 30 menit | **P1** |
| T10 | Breadcrumb + BreadcrumbList | Sedang | 1–2 jam | **P1** |
| T11 | Profil penulis (ganti "Admin") | Sedang | 2 jam | **P2** |
| T12 | Related articles berbasis topik | Sedang | 1–2 jam | **P2** |
| T13 | Halaman topik/era: isi intro, sembunyikan yang kosong | Sedang | 2 jam | **P2** |
| T14 | Pipeline gambar (WebP, srcset, width/height) | Tinggi | 3–4 jam | **P2** |
| T15 | Sitemap dengan `lastmod` benar | Rendah–sedang | 1 jam | **P2** |
| T16 | GEO: ringkasan, FAQ, tabel | Sedang | per artikel | **P2** |
| T17 | Backlink + cluster konten | Tinggi (lambat) | berkelanjutan | **P3** |

**Mulai dari sini (±1 jam):** T1, T4, T5, T6, lalu perbaikan konten artikel di §4.

---

## 3. P0 — perbaikan cepat

### T1. Title ganda

**Temuan:** `Perjanjian Sèvres 1920: Isi dan Kegagalannya | Look at History | Look at History` (80 karakter).
**Penyebab:** title yang diisi sudah memuat `| Look at History`, lalu layout menambahkan suffix brand lagi.

**Perbaikan tercepat:** hapus `| Look at History` dari title yang kamu isi, biarkan layout yang menambahkannya.

**Perbaikan permanen (helper):**

```php
// app/Support/Seo.php
namespace App\Support;

class Seo
{
    public const BRAND = 'Look at History';

    /** Tambah brand hanya jika belum ada dan hasilnya masih <= 60 karakter. */
    public static function title(string $title): string
    {
        $title = trim($title);
        if (str_ends_with($title, self::BRAND)) {
            return $title;
        }
        $withBrand = $title . ' | ' . self::BRAND;
        return mb_strlen($withBrand) <= 60 ? $withBrand : $title;
    }
}
```

```blade
<title>{{ \App\Support\Seo::title($seo['title'] ?? config('app.name')) }}</title>
```

**Catatan Inertia/React:** jangan isi suffix brand di `<Head><title>` kalau `createInertiaApp` sudah punya `title: (t) => t ? `${t} | Look at History` : 'Look at History'`. Pilih salah satu tempat.

**Verifikasi:** `view-source:` → `<title>` hanya memuat brand sekali dan ≤ 60 karakter. Jalankan ulang Seobility.

---

### T2. HTML 4,3 MB

Halaman artikel normal berukuran 50–200 kB. Angka 4.362 kB hampir pasti karena ada data besar yang tertanam di HTML.

**Penyebab yang paling mungkin (cek berurutan):**

1. **Gambar base64 di dalam isi artikel** (`<img src="data:image/...">`). Ini biasa terjadi kalau editor teks (Quill/Tiptap/TinyMCE/Trix) menyimpan gambar hasil paste/upload langsung sebagai base64.
2. Data JSON besar yang ikut tertanam (mis. `data-page` Inertia berisi semua artikel, atau props yang terlalu lebar).
3. SVG, CSS, atau JS inline berukuran besar.
4. Query yang memuat terlalu banyak data (semua artikel untuk "Baca Juga", timeline, dan sebagainya).

**Diagnosis:**

```bash
# ukuran HTML mentah
curl -s https://lookathistory.web.id/artikel/perjanjian-sevres-pembagian-kekaisaran-ottoman | wc -c

# berapa banyak gambar base64
curl -s https://lookathistory.web.id/artikel/perjanjian-sevres-pembagian-kekaisaran-ottoman | grep -o 'data:image' | wc -l
```

```sql
-- artikel dengan isi terbesar (sesuaikan nama tabel/kolom)
SELECT id, slug, LENGTH(content) AS bytes
FROM articles ORDER BY bytes DESC LIMIT 10;

SELECT id, slug FROM articles WHERE content LIKE '%data:image/%';
```

**Perbaikan A — pindahkan base64 ke file (backup database dulu):**

```php
// app/Services/ExtractBase64Images.php
namespace App\Services;

use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ExtractBase64Images
{
    public function handle(string $html): string
    {
        return preg_replace_callback(
            '#<img([^>]*?)src="data:image/(png|jpe?g|webp|gif);base64,([^"]+)"#i',
            function ($m) {
                $ext  = strtolower($m[2]) === 'jpeg' ? 'jpg' : strtolower($m[2]);
                $path = 'articles/body/' . Str::uuid() . '.' . $ext;
                Storage::disk('public')->put($path, base64_decode($m[3]));
                return '<img' . $m[1] . 'src="' . Storage::url($path) . '"';
            },
            $html
        );
    }
}
```

```php
// php artisan make:command ExtractArticleImages
public function handle(\App\Services\ExtractBase64Images $svc): void
{
    \App\Models\Article::where('content', 'like', '%data:image/%')
        ->each(function ($article) use ($svc) {
            $article->content = $svc->handle($article->content);
            $article->saveQuietly(); // jangan ubah updated_at / observer
            $this->info("OK: {$article->slug}");
        });
}
```

**Perbaikan B — cegah terulang:**
- Atur editor agar gambar di-*upload* ke server dan disisipkan sebagai URL (TinyMCE: `images_upload_handler`; Quill/Tiptap: image handler custom). Jangan simpan base64.
- Pasang pengaman di model observer (lihat §5.1) supaya `data:image/` otomatis dikonversi saat simpan.

**Perbaikan C — kalau penyebabnya props/data:**
- Kirim hanya kolom yang dipakai (`select`), batasi jumlah (`take(4)` untuk "Baca Juga"), jangan kirim `content` penuh artikel lain.
- Paginasi daftar artikel.

**Target:** HTML ≤ ±200 kB sebelum kompresi. Jalankan ulang Seobility, item "file size of the HTML document" harus hijau.

---

### T3. Waktu respons 4,98 detik

Seobility mengukur dari server di luar negeri, jadi sebagian angka itu latensi. Meski begitu 4,98 detik terlalu lambat untuk dijelaskan latensi saja. Ukur sendiri dulu:

```bash
curl -o /dev/null -s -w "TTFB: %{time_starttransfer}s | Total: %{time_total}s | Size: %{size_download} B\n" \
  https://lookathistory.web.id/artikel/perjanjian-sevres-pembagian-kekaisaran-ottoman
```

Ulangi 3 kali. Bandingkan juga dengan PageSpeed Insights (https://pagespeed.web.dev/). **Target:** TTFB < 0,8 detik.

**Checklist server (shared hosting):**

```bash
# di server, setiap deploy
composer install --no-dev --optimize-autoloader
php artisan optimize        # config + route + view + event cache
php artisan storage:link
```

- `.env`: `APP_ENV=production`, `APP_DEBUG=false`, `CACHE_STORE=file` (atau `database` kalau file lambat).
- Aktifkan **OPcache** di PHP Selector/cPanel.
- Pakai PHP 8.3+ kalau tersedia.
- **Cloudflare** (gratis) di depan domain: cache aset statis, perbaiki latensi dari luar negeri.

**Checklist aplikasi:**

```php
// AppServiceProvider::boot() — deteksi N+1 saat development
\Illuminate\Database\Eloquent\Model::preventLazyLoading(! app()->isProduction());
```

- Eager load relasi: `Article::with(['category','author','topics'])`.
- Index database: `slug` (unique), `status`/`published_at`, `category_id`, foreign key lain.
- Cache query yang berat dan jarang berubah:

```php
$popular = Cache::remember('articles.popular', 3600, fn () =>
    Article::published()->orderByDesc('views')->take(5)
        ->get(['id','title','slug','cover','views']));
```

- **Response cache** untuk halaman publik (guest): paket `spatie/laravel-responsecache` dengan driver file. Setelah aktif, tes form komentar/berlangganan karena token CSRF ikut tersimpan di HTML cache.
- Cache header aset di `public/.htaccess`:

```apache
<IfModule mod_expires.c>
  ExpiresActive On
  ExpiresByType image/webp "access plus 1 year"
  ExpiresByType image/jpeg "access plus 1 year"
  ExpiresByType image/png  "access plus 1 year"
  ExpiresByType text/css   "access plus 1 year"
  ExpiresByType application/javascript "access plus 1 year"
</IfModule>
```

- Slot "Iklan" di halaman: beri `min-height` supaya tidak menggeser layout (CLS) saat iklan nanti dimuat.

---

### T4. Hierarki heading

**Temuan (outline dari Seobility):**

```
h1  Perjanjian Sèvres: Ketika Kekaisaran Ottoman Hampir Dihapus dari Peta
h2  Kekalahan Ottoman Setelah Perang Dunia I
h3  Isi Perjanjian Sèvres 1920 dan Rencana Pembagian Ottoman     ← seharusnya h2
h2  Mengapa Perjanjian Sèvres Gagal?
h2  Dari Kekaisaran Ottoman Menjadi Republik Turki
h2  Perjanjian yang Gagal, tetapi Mengubah Sejarah
h3  Referensi                                                    ← seharusnya h2
h2  Komentar (0)
h2  Baca Juga
```

Heading "Mustafa Kemal: Tokoh yang Menolak Pembagian Anatolia" **tidak muncul** di outline. Kemungkinan di editor ia hanya dibuat tebal/paragraf, bukan tag heading. Cek di view-source.

**Outline target:**

```
h1  Perjanjian Sèvres 1920: Ketika Kekaisaran Ottoman Hampir Dihapus dari Peta
h2  Latar Belakang: Kekalahan Ottoman Setelah Perang Dunia I
h2  Isi Perjanjian Sèvres 1920 dan Rencana Pembagian Ottoman
h2  Mustafa Kemal: Tokoh yang Menolak Pembagian Anatolia
h2  Penyebab Kegagalan Perjanjian Sèvres
h2  Dari Kekaisaran Ottoman Menjadi Republik Turki
h2  Perjanjian Sèvres vs Lausanne (tabel, opsional)
h2  Kesimpulan
h2  Pertanyaan Umum (FAQ, opsional)
h2  Referensi
```

Aturan: heading dipakai untuk struktur, bukan ukuran huruf. Jangan lompat level (h2 → h4). Widget seperti "Komentar (0)", "Baca Juga", dan "Tidak Ketinggalan Cerita" sebaiknya bukan `<h2>` yang mengotori outline artikel. Pakai `<p class="widget-title">` atau `<h2>` hanya bila memang bagian konten.

---

### T5. Anchor text internal link

**Temuan Seobility:** anchor terlalu panjang, anchor sama dipakai lebih dari sekali (link ke `/artikel/mengapa-kekaisaran-ottoman-...` muncul 2× berturut-turut), dan 2 link tanpa anchor text.

**Perbaikan:**

1. **Anchor pendek (2–5 kata), deskriptif.**
   Sekarang: *"mengapa Kekaisaran Ottoman yang bertahan 600 tahun akhirnya hancur"*
   Ganti kalimatnya jadi: *"Faktor politik, ekonomi, dan militer yang melemahkannya sudah kami bahas di artikel [runtuhnya Kekaisaran Ottoman](/artikel/mengapa-kekaisaran-ottoman-yang-bertahan-600-tahun-akhirnya-hancur)."*
2. **Satu kartu = satu `<a>`.** Kalau kartu "Baca Juga" membungkus gambar dan judul dengan dua `<a>` ke URL sama, gabung jadi satu `<a>` yang membungkus seluruh kartu.
3. **Link berupa ikon/gambar wajib punya nama:**

```html
<a href="/" aria-label="Look at History — Beranda"><img src="/logo.svg" alt="Look at History" width="140" height="32"></a>
<a href="https://www.instagram.com/lookathistory/" aria-label="Instagram Look at History" rel="noopener">…</a>
```

---

## 4. Perbaikan konten artikel *Perjanjian Sèvres*

**Title tag (≤ 60 karakter, tanpa brand ganda):**

```
Perjanjian Sèvres 1920: Isi dan Penyebab Kegagalannya
```

(53 karakter. Helper T1 tidak akan menambah brand karena melebihi 60, dan itu tidak masalah.)

**Meta description (sudah baik, 146 karakter, pertahankan):**

```
Perjanjian Sèvres 1920 hampir menghapus Kekaisaran Ottoman dari peta. Pelajari isinya, perlawanan Mustafa Kemal, dan mengapa perjanjian ini gagal.
```

**Checklist:**

- [ ] **H1:** tambah "1920" → `Perjanjian Sèvres 1920: Ketika Kekaisaran Ottoman Hampir Dihapus dari Peta` (Seobility: kata di title belum ada di H1).
- [ ] **Kata "kegagalan"** belum muncul di konten (Seobility: kata di title tidak dipakai di isi). Ubah H2 "Mengapa Perjanjian Sèvres Gagal?" menjadi **"Penyebab Kegagalan Perjanjian Sèvres"**, dan pakai kata itu sekali lagi di paragraf pertama bagian tersebut.
- [ ] **Kalimat pertama paragraf pembuka** memuat "Perjanjian Sèvres" (pastikan versi live sudah begitu).
- [ ] **Tulis varian tanpa aksen satu kali:** "Perjanjian Sèvres (sering ditulis Perjanjian Sevres)".
- [ ] **Padanan istilah:** situs memakai "Ottoman" di artikel dan "Kesultanan Utsmaniyah" di topik. Pilih satu istilah utama dan sebut padanannya sekali: "Kekaisaran Ottoman (Utsmaniyah)". Orang Indonesia mencari dengan kedua istilah itu.
- [ ] **Perbaiki typo alt/caption:** *"kemenagan republik oleh mustafa kemal"* → `Mustafa Kemal memproklamasikan Republik Turki pada 29 Oktober 1923`. Alt peta: `Peta rencana pembagian wilayah Kekaisaran Ottoman menurut Perjanjian Sèvres 1920`.
- [ ] **Spasi hilang antar-paragraf** ("Perang Dunia I.Ottoman bergabung...", "Sekutu.Kekalahan tersebut...") menandakan dua paragraf tergabung. Pisahkan di editor.
- [ ] **Referensi jadikan link** ke halaman sumbernya (DOI/URL jurnal, halaman Office of the Historian, halaman Kemlu Türkiye). Cari URL resminya dan salin dari sumber, jangan ditebak. Link ke sumber otoritatif tidak perlu `nofollow`.
- [ ] **Internal link ≥ 3 (target 5/5 di Seobility):** sudah ada ke artikel keruntuhan Ottoman. Tambah ke halaman topik `/topik/kesultanan-utsmaniyah` dan, setelah terbit, ke artikel Lausanne, Mustafa Kemal, dan Perang Kemerdekaan Turki.
- [ ] **Kotak "Ringkasan singkat"** di atas (3–4 butir): apa, kapan (10 Agustus 1920), siapa, hasil (tidak diratifikasi, digantikan Lausanne 1923).
- [ ] **Tabel perbandingan Sèvres vs Lausanne** (tahun, pihak, isi utama, status).
- [ ] **FAQ 3–5 pertanyaan** di akhir, jawaban diambil dari isi artikel: *Apa isi Perjanjian Sèvres? Kapan ditandatangani? Mengapa gagal? Apa bedanya dengan Lausanne? Apakah pernah diratifikasi?*
- [ ] Tampilkan **"Diperbarui: tanggal"** dan nama penulis asli (bukan "Admin").

**Checklist sebelum publish artikel apa pun:**

```
[ ] Title 30–60 karakter, keyword di awal, tanpa brand ganda
[ ] Meta description 120–160 karakter, ada keyword + ajakan baca
[ ] Slug singkat dan memuat keyword
[ ] Kalimat pertama memuat keyword utama
[ ] 1 H1, H2 berurutan, tanpa lompat level
[ ] Semua gambar: alt deskriptif, width/height, format WebP, bukan base64
[ ] ≥ 3 internal link (anchor 2–5 kata), ≥ 1 link ke sumber eksternal
[ ] Referensi tertaut, penulis dan tanggal pembaruan tampil
[ ] Cover 1200×630 untuk OG
[ ] Uji di Rich Results Test setelah live; minta indexing di Search Console
```

---

## 5. Fitur dan field baru

### 5.1 Field SEO di form create/edit artikel

**Migration (PK UUID):**

```php
Schema::table('articles', function (Blueprint $table) {
    $table->string('meta_title', 70)->nullable()->after('title');
    $table->string('meta_description', 170)->nullable();
    $table->string('focus_keyword', 100)->nullable();
    $table->string('canonical_url')->nullable();
    $table->boolean('noindex')->default(false);
    $table->string('cover_alt', 150)->nullable();
    $table->string('cover_caption')->nullable();
    $table->string('og_image')->nullable();          // kosong = pakai cover
    $table->text('summary')->nullable();             // ringkasan singkat (TL;DR)
    $table->json('references')->nullable();          // [{title, publisher, url}]
    $table->json('faqs')->nullable();                // [{question, answer}]
    $table->timestamp('content_updated_at')->nullable(); // untuk "Diperbarui", dateModified, lastmod
    $table->foreignUuid('author_id')->nullable()->constrained('users')->nullOnDelete();
});
```

**Field di form admin:**

| Field | Tipe | Validasi | Dipakai di |
|---|---|---|---|
| Meta title | text + penghitung | max 70, saran 30–60 | `<title>`, OG |
| Meta description | textarea + penghitung | max 170, saran 120–160 | meta, OG |
| Kata kunci utama | text | max 100 | panel audit saja (tidak di-render) |
| Slug | text (bisa diedit) | unique | URL |
| Canonical URL | url, opsional | url | `<link rel=canonical>` |
| Noindex | toggle | boolean | meta robots + sitemap |
| Cover alt + caption | text | **alt wajib** jika ada cover | `<img>`, schema |
| OG image | upload 1200×630 | image, ukuran min | OG/Twitter |
| Ringkasan singkat | textarea | max 600 | kotak TL;DR, GEO |
| Referensi | repeater (judul, penerbit, url) | url valid | daftar referensi, schema `citation` |
| FAQ | repeater (tanya, jawab) | wajib berpasangan | blok FAQ |
| Penulis | select | exists:users | byline, schema |

**Request validation:**

```php
'meta_title'          => ['nullable','string','max:70'],
'meta_description'    => ['nullable','string','max:170'],
'focus_keyword'       => ['nullable','string','max:100'],
'canonical_url'       => ['nullable','url'],
'cover_alt'           => ['required_with:cover','nullable','string','max:150'],
'references.*.title'  => ['required_with:references.*.url','string','max:255'],
'references.*.url'    => ['nullable','url'],
'faqs.*.question'     => ['required_with:faqs.*.answer','string','max:200'],
'faqs.*.answer'       => ['required_with:faqs.*.question','string','max:1000'],
```

**Penghitung karakter (vanilla JS):**

```html
<script>
function counter(inputId, outId, min, max) {
  const i = document.getElementById(inputId), o = document.getElementById(outId);
  const f = () => {
    const n = i.value.length;
    o.textContent = `${n} / ${max} karakter`;
    o.style.color = n === 0 ? '' : (n < min || n > max) ? '#d97706' : '#16a34a';
  };
  i.addEventListener('input', f); f();
}
counter('meta_title', 'meta_title_count', 30, 60);
counter('meta_description', 'meta_description_count', 120, 160);
</script>
```

**Observer:** isi `content_updated_at` hanya saat konten benar-benar berubah, dan konversi base64 otomatis.

```php
// app/Observers/ArticleObserver.php  (daftarkan di AppServiceProvider)
public function saving(Article $a): void
{
    if ($a->isDirty(['title','content','meta_title','meta_description'])) {
        $a->content_updated_at = now();
    }
    if (str_contains((string) $a->content, 'data:image/')) {
        $a->content = app(\App\Services\ExtractBase64Images::class)->handle($a->content);
    }
}
```

> **Penting:** counter "dibaca" dan "suka" harus update kolom `views`/`likes` **tanpa** mengubah `content_updated_at`. Kalau tidak, tanggal "Diperbarui" dan `lastmod` sitemap berubah tiap ada pembaca, dan Google akan belajar mengabaikannya.

**Panel "Audit SEO" di halaman edit** (peringatan, tidak memblokir publish):

```php
// app/Services/SeoAudit.php
namespace App\Services;

use App\Models\Article;

class SeoAudit
{
    /** @return array<int, array{level:string,msg:string}> */
    public function run(Article $a): array
    {
        $out = [];
        $add = fn ($ok, $okMsg, $badMsg, $lvl = 'warn') =>
            $out[] = ['level' => $ok ? 'ok' : $lvl, 'msg' => $ok ? $okMsg : $badMsg];

        $title = $a->meta_title ?: $a->title;
        $desc  = (string) $a->meta_description;
        $kw    = mb_strtolower((string) $a->focus_keyword);

        $dom = new \DOMDocument();
        @$dom->loadHTML('<?xml encoding="utf-8"?><body>' . $a->content . '</body>');
        $xp   = new \DOMXPath($dom);
        $text = mb_strtolower(trim($dom->textContent));
        preg_match_all('/\p{L}[\p{L}\p{N}\'’-]*/u', $text, $w);
        $words = count($w[0]);

        $add(mb_strlen($title) >= 30 && mb_strlen($title) <= 60, 'Panjang title baik', 'Title sebaiknya 30–60 karakter');
        $add(mb_strlen($desc) >= 120 && mb_strlen($desc) <= 160, 'Panjang meta description baik', 'Meta description sebaiknya 120–160 karakter');
        $add($words >= 800, "Jumlah kata: $words", "Jumlah kata $words (< 800), pertimbangkan menambah isi", 'info');

        if ($kw !== '') {
            $first = mb_strtolower(trim($xp->evaluate('string((//p)[1])')));
            $add(str_contains(mb_strtolower($title), $kw), 'Keyword ada di title', 'Keyword belum ada di title');
            $add(str_contains(mb_strtolower($a->slug), str_replace(' ', '-', $kw)), 'Keyword ada di slug', 'Keyword belum ada di slug', 'info');
            $add(str_contains($desc ? mb_strtolower($desc) : '', $kw), 'Keyword ada di meta description', 'Keyword belum ada di meta description');
            $add(str_contains($first, $kw), 'Keyword ada di paragraf pertama', 'Keyword belum ada di paragraf pertama');
            $h2 = mb_strtolower(implode(' ', array_map(fn ($n) => $n->textContent, iterator_to_array($xp->query('//h2')))));
            $add(str_contains($h2, $kw), 'Keyword ada di minimal satu H2', 'Keyword belum ada di H2 mana pun', 'info');
        } else {
            $out[] = ['level' => 'info', 'msg' => 'Isi kata kunci utama agar pengecekan keyword aktif'];
        }

        $add(str_contains($a->content, 'data:image/') === false, 'Tidak ada gambar base64', 'Ada gambar base64 di isi artikel', 'error');
        $add($xp->query('//h1')->length === 0, 'Tidak ada H1 di dalam isi', 'Ada H1 di dalam isi artikel (H1 sudah dipakai judul)', 'error');
        $add($xp->query('//img[not(@alt) or normalize-space(@alt)=""]')->length === 0, 'Semua gambar punya alt', 'Ada gambar tanpa alt', 'error');
        $add(filled($a->cover_alt) || ! $a->cover, 'Cover punya alt', 'Cover belum punya alt', 'error');

        $internal = 0; $long = 0;
        foreach ($xp->query('//a[@href]') as $n) {
            $h = $n->getAttribute('href');
            if (str_starts_with($h, '/') || str_contains($h, parse_url(config('app.url'), PHP_URL_HOST))) {
                $internal++;
                if (str_word_count($n->textContent) > 6) $long++;
            }
        }
        $add($internal >= 3, "Internal link: $internal", "Internal link baru $internal (target ≥ 3)");
        $add($long === 0, 'Anchor internal link ringkas', "$long anchor internal terlalu panjang (> 6 kata)");
        $add(! empty($a->references), 'Referensi terisi', 'Belum ada referensi', 'info');

        return $out;
    }
}
```

Tampilkan hasilnya di sisi kanan form edit: ikon hijau (ok), kuning (warn/info), merah (error). Jalankan saat halaman edit dibuka dan setelah simpan.

---

### 5.2 Komponen SEO head (Blade partial)

```php
// app/Support/ArticleSeo.php
namespace App\Support;

use App\Models\Article;
use Illuminate\Support\Str;

class ArticleSeo
{
    public static function for(Article $a): array
    {
        $url = route('articles.show', $a->slug);
        $img = asset($a->og_image ?: $a->cover);

        $article = [
            '@context' => 'https://schema.org',
            '@type' => 'Article',
            'headline' => Str::limit($a->meta_title ?: $a->title, 110, ''),
            'description' => $a->meta_description ?: $a->excerpt,
            'image' => [$img],
            'author' => array_filter([
                '@type' => 'Person',
                'name' => $a->author?->name,
                'url' => $a->author ? route('authors.show', $a->author->slug) : null,
            ]),
            'publisher' => [
                '@type' => 'Organization',
                'name' => Seo::BRAND,
                'logo' => ['@type' => 'ImageObject', 'url' => asset('images/logo.png')],
            ],
            'datePublished' => $a->published_at->toAtomString(),
            'dateModified' => ($a->content_updated_at ?? $a->published_at)->toAtomString(),
            'mainEntityOfPage' => ['@type' => 'WebPage', '@id' => $url],
            'inLanguage' => 'id',
        ];

        $breadcrumb = [
            '@context' => 'https://schema.org',
            '@type' => 'BreadcrumbList',
            'itemListElement' => [
                ['@type' => 'ListItem', 'position' => 1, 'name' => 'Beranda', 'item' => url('/')],
                ['@type' => 'ListItem', 'position' => 2, 'name' => $a->category->name, 'item' => route('categories.show', $a->category->slug)],
                ['@type' => 'ListItem', 'position' => 3, 'name' => $a->title, 'item' => $url],
            ],
        ];

        return [
            'title' => $a->meta_title ?: $a->title,
            'description' => $a->meta_description ?: $a->excerpt,
            'canonical' => $a->canonical_url ?: $url,   // tanpa query string
            'noindex' => (bool) $a->noindex,
            'image' => $img,
            'type' => 'article',
            'published' => $a->published_at->toAtomString(),
            'modified' => ($a->content_updated_at ?? $a->published_at)->toAtomString(),
            'schema' => [$article, $breadcrumb],
        ];
    }
}
```

```blade
{{-- resources/views/partials/seo.blade.php  (di dalam <head>) --}}
<title>{{ \App\Support\Seo::title($seo['title']) }}</title>
<meta name="description" content="{{ $seo['description'] }}">
<link rel="canonical" href="{{ $seo['canonical'] }}">
<meta name="robots" content="{{ $seo['noindex'] ? 'noindex,follow' : 'index,follow,max-image-preview:large' }}">

<meta property="og:site_name" content="Look at History">
<meta property="og:locale" content="id_ID">
<meta property="og:type" content="{{ $seo['type'] ?? 'website' }}">
<meta property="og:title" content="{{ $seo['title'] }}">
<meta property="og:description" content="{{ $seo['description'] }}">
<meta property="og:url" content="{{ $seo['canonical'] }}">
<meta property="og:image" content="{{ $seo['image'] }}">
@if(($seo['type'] ?? '') === 'article')
<meta property="article:published_time" content="{{ $seo['published'] }}">
<meta property="article:modified_time" content="{{ $seo['modified'] }}">
@endif
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="{{ $seo['title'] }}">
<meta name="twitter:description" content="{{ $seo['description'] }}">
<meta name="twitter:image" content="{{ $seo['image'] }}">

@foreach(($seo['schema'] ?? []) as $schema)
<script type="application/ld+json">{!! json_encode($schema, JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES) !!}</script>
@endforeach
```

Pastikan `<html lang="id">`. Halaman beranda: tambahkan schema `WebSite` (+ `SearchAction` ke `/cari?q=`) dan `Organization` (`sameAs` → profil Instagram).

**Catatan Inertia/React:** bangun objek `seo` yang sama di controller, kirim sebagai prop, lalu render lewat `<Head>` dari `@inertiajs/react` (meta, canonical, dan `<script type="application/ld+json">{JSON.stringify(schema)}</script>`). Pastikan HTML yang dilihat crawler sudah berisi konten (SSR Inertia atau pre-render). Cek dengan `view-source:`. Kalau judul dan isi hanya muncul setelah JavaScript jalan, risiko indexing lebih tinggi.

**Verifikasi:** Rich Results Test (https://search.google.com/test/rich-results) dan Schema Validator (https://validator.schema.org/). Pastikan tipe schema yang sekarang ada tidak bentrok/duplikat dengan yang baru.

---

### 5.3 Profil penulis (ganti "Admin")

- Tabel `users`: tambah `slug`, `bio` (2–3 kalimat), `avatar`, `social_links` (json).
- Route `/penulis/{slug}`: bio, daftar artikel, link sosial. Beri `Person` schema.
- Byline artikel: nama penulis + link ke halaman profil, tanggal terbit, dan "Diperbarui".
- Ini membantu E-E-A-T dan GEO: mesin pencari dan AI bisa mengaitkan konten dengan satu entitas yang jelas.

### 5.4 Breadcrumb

Komponen `Beranda › Politik & Pemerintahan › Judul Artikel` di atas H1, dengan `BreadcrumbList` schema (sudah ada di §5.2). Anchor kategori jadi link internal alami.

### 5.5 Related articles berbasis topik

```php
public function related(Article $a, int $limit = 4)
{
    $byTopic = Article::published()->where('id', '!=', $a->id)
        ->whereHas('topics', fn ($q) => $q->whereIn('topics.id', $a->topics->pluck('id')))
        ->latest('published_at')->take($limit)->get(['id','title','slug','cover','excerpt']);

    if ($byTopic->count() >= $limit) return $byTopic;

    $fill = Article::published()->where('id', '!=', $a->id)
        ->whereNotIn('id', $byTopic->pluck('id'))
        ->where('category_id', $a->category_id)
        ->latest('published_at')->take($limit - $byTopic->count())
        ->get(['id','title','slug','cover','excerpt']);

    return $byTopic->concat($fill);
}
```

Tampilkan "Baca Juga" dari hasil ini (bukan sekadar artikel terbaru) dan pakai satu `<a>` per kartu (T5).

### 5.6 Halaman topik / era / kategori

- Halaman `/topik/...`, `/era/...`, `/kategori/...` dengan sedikit artikel dianggap konten tipis. Di beranda terlihat beberapa era dengan "0 artikel".
- Tambah **teks pengantar 150–300 kata** di tiap halaman topik/kategori (field `intro` di tabel).
- **Sembunyikan kartu/halaman yang kosong**, atau beri `noindex,follow` sampai ≥ 3 artikel.
- Halaman topik utama (mis. Kekaisaran Ottoman) bisa jadi **hub**: pengantar + daftar semua artikel terkait dalam urutan baca.

### 5.7 `noindex`, robots.txt

- Beri `<meta name="robots" content="noindex,follow">` di `/login`, `/cari` (hasil pencarian), dan halaman paginasi/parameter kalau ada.
- Jangan sekaligus `Disallow` halaman yang ingin kamu `noindex`: crawler tidak akan bisa membaca tag noindex-nya.
- `robots.txt`:

```txt
User-agent: *
Allow: /
Disallow: /admin/
Disallow: /api/

Sitemap: https://lookathistory.web.id/sitemap.xml
```

- Link "Masuk" di header boleh tetap ada, tapi pakai `rel="nofollow"`.
- Soal crawler AI (GPTBot, ClaudeBot, Google-Extended, dan sebagainya): kalau ingin konten bisa dikutip AI, jangan diblokir di robots.txt. Keputusannya ada padamu.

### 5.8 Share button, link eksternal

```html
<a href="https://api.whatsapp.com/send?text=..." target="_blank" rel="nofollow noopener noreferrer" aria-label="Bagikan ke WhatsApp">…</a>
<a href="https://www.facebook.com/sharer/sharer.php?u=..." target="_blank" rel="nofollow noopener noreferrer" aria-label="Bagikan ke Facebook">…</a>
```

Tombol Instagram sekarang menaut ke `https://www.instagram.com/` (beranda umum, tidak berguna). Instagram tidak punya URL share, jadi ganti jadi **"Ikuti kami di Instagram"** → `https://www.instagram.com/lookathistory/` (letakkan di footer atau byline). Link ke profil sendiri tidak perlu `nofollow`.

### 5.9 Sitemap dinamis

- Hanya artikel `published` dan `noindex = false`.
- `lastmod` = `content_updated_at` (bukan `updated_at` yang ikut berubah karena counter).
- Tambahkan halaman kategori/topik yang punya ≥ 3 artikel dan halaman penulis.
- Hapus `priority`/`changefreq` kalau mau, Google mengabaikannya. Yang penting `lastmod` akurat.
- Kirim ulang di Search Console setelah perubahan struktur.

### 5.10 Pipeline gambar

Sekarang gambar di storage lokal. Targetnya:

- Saat upload: ubah ke **WebP**, lebar maksimum 1600 px, kualitas ±80.
- Simpan `width` dan `height` (kolom atau metadata), render di `<img width height>`.
- Buat varian 400/800/1200 px dan pakai `srcset` + `sizes`.
- Gambar hero (LCP): **jangan** `loading="lazy"`, tambahkan `fetchpriority="high"`. Gambar lain: `loading="lazy" decoding="async"`.
- Cover dan gambar OG 1200×630.
- `alt` wajib untuk cover, dan diperiksa panel audit untuk gambar di isi.

```php
// contoh dengan Intervention Image v3 (paket intervention/image-laravel)
use Intervention\Image\Laravel\Facades\Image;

$encoded = Image::read($request->file('cover'))->scaleDown(width: 1600)->toWebp(80);
$path = 'articles/' . Str::uuid() . '.webp';
Storage::disk('public')->put($path, (string) $encoded);
```

Kalau memakai Intervention v2, sintaks berbeda (`Image::make(...)->resize(...)->encode('webp', 80)`).

---

## 6. GEO (Optimer: B-)

Tujuannya agar konten mudah dipahami dan dikutip mesin pencari dan asisten AI.

- [ ] **Paragraf definisi langsung** di awal ("Perjanjian Sèvres adalah ... yang ditandatangani pada ...").
- [ ] **Kotak ringkasan** di atas artikel (field `summary`).
- [ ] **Heading berbentuk pertanyaan** untuk bagian yang memang menjawab pertanyaan ("Mengapa Perjanjian Sèvres gagal?"), selain heading deskriptif.
- [ ] **Tabel** untuk perbandingan, **daftar** untuk ketentuan.
- [ ] **Penulis, tanggal terbit, tanggal diperbarui** tampil dan ada di schema.
- [ ] **Referensi tertaut** + schema `citation`.
- [ ] **Entitas konsisten:** nama, tahun, dan istilah sama di seluruh situs.
- [ ] **FAQ** terlihat di halaman. Tampilan rich result FAQ di Google kini sangat dibatasi, jadi anggap ini untuk struktur konten dan GEO, bukan untuk tampilan SERP.
- [ ] `llms.txt` bersifat opsional. Belum ada bukti kuat mesin besar memakainya, jadi prioritas rendah.

---

## 7. Usability D+ (Optimer)

Screenshot hanya menampilkan nilai, bukan rincian. Buka rincian **Usability** di Optimer dan kirim ke aku kalau mau dibantu. Sementara itu cek hal yang paling sering menurunkan nilai:

- [ ] `<meta name="viewport" content="width=device-width, initial-scale=1">`
- [ ] Tap target tombol/link ≥ 48×48 px di mobile (ikon share, ikon header)
- [ ] Ukuran font isi ≥ 16 px
- [ ] Kontras warna emas di atas latar charcoal ≥ 4,5:1 (cek di https://webaim.org/resources/contrastchecker/), terutama teks kecil dan label
- [ ] Tidak ada scroll horizontal di layar 360 px
- [ ] `<html lang="id">`
- [ ] Favicon + `apple-touch-icon`
- [ ] Halaman 404 kustom dengan link ke beranda dan pencarian
- [ ] Input pencarian dan form berlangganan punya `<label>` atau `aria-label`
- [ ] Core Web Vitals: LCP < 2,5 s, INP < 200 ms, CLS < 0,1 (PageSpeed Insights)

---

## 8. Backlink (External factors 3%) dan cluster konten

Situs baru dengan 1 referring domain itu wajar. Ini kerja berkelanjutan, jangan membeli link. Langkah realistis:

1. **Link dari properti milikmu sendiri:** portfolio `ismaindra.xyz`, README/profil GitHub, LinkedIn, bio Instagram `@lookathistory` (link di bio ke situs).
2. **Setiap carousel/video Instagram dan YouTube** memuat ajakan "baca versi lengkap" dengan link artikel (beri parameter `?utm_source=instagram`).
3. **Pinterest:** satu pin per artikel (infografis/timeline) yang menaut ke artikelnya.
4. **Komunitas sejarah:** grup Facebook/Telegram, Reddit, Quora Indonesia. Jawab pertanyaan dengan substansi dulu, tautkan artikel hanya jika relevan. Hindari spam.
5. **Kolaborasi:** akun sejarah lain, guru atau dosen sejarah, mahasiswa sejarah, blog pendidikan. Tawarkan tukar konten atau kutipan.
6. **Daftarkan** ke Google Search Console dan **Bing Webmaster Tools**, kirim sitemap.

**Cluster konten Kekaisaran Ottoman** (satu hub, banyak artikel saling taut):

| Artikel | Keyword utama |
|---|---|
| (Hub) Kekaisaran Ottoman | kekaisaran ottoman |
| Keruntuhan Ottoman (sudah ada) | kenapa kekaisaran ottoman runtuh |
| Perjanjian Sèvres (sudah ada) | perjanjian sevres |
| Gencatan Senjata Mudros 1918 | gencatan senjata mudros |
| Perang Kemerdekaan Turki | perang kemerdekaan turki |
| Mustafa Kemal Atatürk | mustafa kemal ataturk |
| Perjanjian Lausanne 1923 | perjanjian lausanne |
| Penghapusan Kesultanan dan Kekhalifahan Ottoman | penghapusan kekhalifahan ottoman |

Tiap artikel baru menaut ke hub dan ke minimal dua artikel sebelumnya. Hub menaut balik ke semuanya. Riset keyword tiap artikel di Search Console (Performance → Queries) setelah ada data.

---

## 9. Monitoring dan target

**Target setelah perbaikan:**

| Metrik | Sekarang | Target |
|---|---|---|
| Panjang title | 80 karakter / 716 px | ≤ 60 karakter / ≤ 580 px |
| Ukuran HTML | 4.362 kB | ≤ ±200 kB |
| Waktu respons (TTFB) | 4,98 s | < 0,8 s |
| Internal links (Seobility) | 2/5 | 5/5 |
| Performance (Seobility) | 0/2 | 2/2 |
| Heading hierarchy | h3 salah posisi | semua h2 benar |
| Backlink referring domains | 1 | bertambah bertahap |

**Rutinitas:**

- Setelah tiap deploy: `view-source:` cek title, meta, canonical, JSON-LD.
- Tiap artikel baru: ikuti checklist §4, minta indexing di Search Console.
- Setelah 2 minggu: jalankan ulang Seobility dan Optimer, bandingkan dengan tabel di atas.
- Tiap bulan: Search Console → Performance (query, CTR, posisi), Pages (halaman tidak terindeks), Core Web Vitals.
- Kalau impresi naik tapi CTR rendah, ubah title/meta description. Kalau tidak ada impresi, cek apakah halaman terindeks dan sudah punya internal link.

---

## 10. Checklist implementasi

**P0**
- [ ] T1 Title tidak ganda, ≤ 60 karakter
- [ ] T2 Penyebab HTML 4,3 MB ditemukan dan diperbaiki; base64 dipindah ke file
- [ ] T3 TTFB diukur, `php artisan optimize`, cache query/halaman, index DB
- [ ] T4 Heading: "Isi Perjanjian" jadi h2, "Referensi" jadi h2, heading Mustafa Kemal benar-benar heading
- [ ] T5 Anchor pendek, tanpa duplikat, link ikon punya `aria-label`

**P1**
- [ ] T6 `nofollow noopener` di share link, referensi tertaut, link Instagram ke profil
- [ ] T7 Migration + field SEO + penghitung karakter + `SeoAudit`
- [ ] T8 Partial SEO head + schema Article + BreadcrumbList, uji di Rich Results Test
- [ ] T9 `noindex` di `/login` dan `/cari`, robots.txt diperbarui
- [ ] T10 Breadcrumb tampil di halaman artikel

**P2**
- [ ] T11 Profil penulis
- [ ] T12 Related articles berbasis topik
- [ ] T13 Intro halaman topik, sembunyikan era/topik kosong
- [ ] T14 Pipeline gambar WebP + srcset + width/height
- [ ] T15 Sitemap dengan `lastmod` dari `content_updated_at`
- [ ] T16 Ringkasan, FAQ, tabel di artikel utama

**P3**
- [ ] T17 Link dari properti sendiri, CTA di tiap konten sosial, cluster Ottoman
