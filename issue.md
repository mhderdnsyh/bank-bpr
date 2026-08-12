# Rancangan Peningkatan (Improvement Plan) Web Bank BPR

## 📌 Latar Belakang
Saat ini, aplikasi web Bank BPR dibangun menggunakan **PHP Native** (`beranda.php`, `config.php`, `index.php`, dsb). Meskipun menggunakan PHP, menulis kode dengan gaya *native* memiliki beberapa kelemahan untuk jangka panjang:
- **Sulit dikelola (Maintainability):** Kode HTML, logika PHP, dan *query* database bercampur dalam satu file.
- **Keamanan:** Lebih rentan terhadap celah keamanan (seperti SQL Injection) jika tidak hati-hati.
- **Kurang Reusable:** Sulit untuk menggunakan kembali kode berulang di berbagai halaman.

Namun, ekosistem PHP saat ini sangat modern dan maju. Kita bisa tetap menggunakan PHP dengan beralih ke *Framework* PHP modern yang sedang tren dan memiliki standar industri yang tinggi, sekaligus sangat ramah untuk *Junior Programmer*.

---

## 🚀 Usulan Stack Teknologi (Tetap PHP)

Kita akan menggunakan tumpukan teknologi modern di ekosistem PHP, yaitu kombinasi **Laravel + Blade + Tailwind CSS**.

### 1. Framework Backend: Laravel (PHP)
- **Apa itu?** Laravel adalah framework PHP paling populer di dunia saat ini. Laravel menyediakan banyak alat bawaan (seperti keamanan, koneksi database, sistem login) sehingga kita tidak perlu membuatnya dari nol.
- **Kenapa cocok & mudah untuk Junior Programmer?**
  - **Struktur Rapi (MVC):** Laravel memisahkan antara Model (Database), View (Tampilan HTML), dan Controller (Logika). Junior akan belajar membuat kode yang rapi dan terstruktur.
  - **Eloquent ORM:** Sama seperti Prisma di JavaScript, Laravel punya Eloquent ORM. Daripada junior pusing merangkai SQL manual (`SELECT * FROM produk`), mereka cukup menulis `Produk::all()` di PHP. Ini jauh lebih mudah dibaca dan aman dari serangan *hacker*.
  - **Dokumentasi Juara:** Dokumentasi Laravel adalah salah satu yang terbaik di dunia pemrograman. Jika ada kebingungan, komunitas dan tutorialnya sangat berlimpah.

### 2. Frontend (Tampilan): Laravel Blade + Tailwind CSS
- **Apa itu?** Blade adalah sistem *template* bawaan dari Laravel (untuk memecah HTML menjadi komponen). Sedangkan Tailwind CSS adalah framework CSS modern untuk memberikan gaya UI dengan sangat cepat.
- **Kenapa cocok & mudah untuk Junior Programmer?**
  - **Tidak Perlu Pindah Bahasa:** Junior yang terbiasa PHP native akan sangat mudah beradaptasi dengan Blade, karena ini pada dasarnya adalah HTML yang diperkuat dengan perintah PHP sederhana (seperti `@if` dan `@foreach`).
  - **Komponen Reusable:** Junior dapat memecah kode tampilan (seperti Navbar dan Footer) ke dalam *file* Blade tersendiri, sehingga halaman utama menjadi sangat bersih.
  - **Styling Cepat dengan Tailwind:** Junior tidak perlu membuat file `style.css` terpisah dan bingung memberi nama *class*. Styling dilakukan langsung di dalam elemen HTML, sangat cocok untuk pembuatan *layout* cepat.

### 3. Database: MySQL (Tetap)
- **Apa itu?** Sistem manajemen database relasional yang sama dengan yang digunakan sekarang.
- **Alasan:** Skema database (`db_bpr.sql`) yang lama dapat langsung dikonversi ke dalam sistem **Migration** milik Laravel. Dengan Migration, junior bisa membuat dan mengubah struktur tabel langsung dari kode PHP tanpa harus membuka phpMyAdmin.

---

## 🗺️ Langkah-langkah Implementasi (Roadmap)

Berikut adalah tahapan pengerjaan yang mudah diikuti oleh junior programmer:

1. **Fase 1: Setup Proyek Laravel & Database**
   - Install Laravel melalui Composer.
   - Konfigurasi file `.env` untuk koneksi ke database MySQL.
   - Terjemahkan tabel-tabel di `db_bpr.sql` menjadi file **Migration** dan **Model** di Laravel (menggunakan Eloquent ORM).

2. **Fase 2: Setup Tampilan (Frontend)**
   - Install **Tailwind CSS** ke dalam proyek Laravel.
   - Buat kerangka dasar tampilan (Master Layout) menggunakan fitur **Blade Template**. Potong bagian statis (Navbar, Footer) menjadi komponen (*partials*).

3. **Fase 3: Pembuatan Logika (Controller & Route)**
   - Buat Route dan Controller untuk halaman utama (Beranda, Produk, dll).
   - Sambungkan data dari Controller ke tampilan (View). Misalnya: Mengambil data daftar produk dari database lalu menampilkannya di halaman Produk.

4. **Fase 4: Testing & Deployment**
   - Lakukan uji coba fitur.
   - Deploy aplikasi ke *shared hosting* (CPanel) atau VPS (seperti DigitalOcean/Niagahoster) karena Laravel sangat mudah di-deploy di berbagai lingkungan hosting PHP.

---

## 🎯 Kesimpulan
Beralih dari PHP Native ke **Laravel + Tailwind CSS** adalah langkah *upgrade* yang paling masuk akal dan efisien. Tim atau junior programmer masih tetap di ekosistem **PHP**, namun dengan standar yang jauh lebih modern, aman, dan mudah dirawat. Selain itu, keterampilan menguasai Laravel saat ini sangat dicari dan populer (tren) di industri perangkat lunak.
