# PWNU NTB WordPress Theme (pwntb-theme)

Versi ini telah diperluas untuk mencerminkan struktur dan fungsi situs referensi nuntb.or.id.

Perubahan utama:
- Tambah Custom Post Types: Berita, Artikel, Agenda, Galeri, Pesantren, Pengurus
- Tambah taxonomies: kategori_berita, wilayah, lembaga
- Template dasar: single-berita.php, archive-berita.php, page template Profil dan Muktamar
- theme setup: image sizes, editor palette, widget areas
- enqueue: conditional Google Maps script (silakan tambahkan API key di inc/enqueue.php)

Langkah selanjutnya:
- Tambahkan ACF (atau register_meta) untuk field event date, lokasi, koordinat, social links untuk pengurus.
- Tambahkan pola blok (block patterns) untuk hero, featured news, program cards.
- Buat contoh konten (XML/JSON) untuk demo pada instalasi WordPress.

Instalasi:
- Aktifkan theme dari wp-content/themes/pwntb-theme.
- Pastikan plugins: Advanced Custom Fields (rekomendasi), SEO, Contact Form tersedia.
