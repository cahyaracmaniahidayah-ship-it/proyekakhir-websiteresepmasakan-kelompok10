FITUR YANG SUDAH DITAMBAHKAN

1. Folder gambar
   - Folder assets/img sudah dibuat.
   - Sudah ada default.jpg dan placeholder untuk data resep awal.

2. Password hashing dan migrasi data user
   - Register memakai password_hash().
   - Login memakai password_verify().
   - Password lama yang masih plaintext akan otomatis di-hash saat user berhasil login.
   - Admin juga bisa menjalankan migrasi_password.php untuk migrasi semua password lama.
   - database.sql sudah memakai password hash untuk data awal.

3. Tombol tambah/hapus favorit di UI
   - Tersedia di index.php, resep.php, detail_resep.php, dan user/favorit.php.
   - Endpoint: user/toggle_favorit.php.

4. Statistik dashboard admin
   - admin/dashboard.php menampilkan total user, resep, kategori, favorit, resep populer, dan aktivitas pengguna.

5. Proteksi role admin
   - Semua halaman admin memakai require_admin().
   - User biasa yang membuka admin akan diarahkan ke index.php.

6. Validasi upload gambar
   - Upload hanya menerima JPG, PNG, GIF, WEBP.
   - Maksimal 2MB.
   - File dicek dengan getimagesize().
   - Nama file dibuat unik otomatis.

7. Aktivitas pengguna
   - Tabel aktivitas ditambahkan.
   - Aktivitas login, tambah/edit/hapus resep, favorit, dan migrasi password dicatat.
   - Halaman aktivitas.php dan bagian aktivitas di dashboard tersedia.

8. Resep populer
   - Ditampilkan di index.php, user/dashboard.php, dan admin/dashboard.php berdasarkan jumlah favorit.

9. Dashboard user
   - user/dashboard.php menampilkan statistik resep saya, favorit, aktivitas, resep saya, dan rekomendasi populer.

10. Notifikasi sukses/gagal
    - Flash message tersedia di halaman login, register, index, dashboard, resep, kategori, favorit, dan lain-lain.

CARA UPDATE DATABASE LAMA

Jika database lama sudah ada, jalankan:
1. migrasi_database.sql di phpMyAdmin.
2. Login sebagai admin.
3. Buka migrasi_password.php sekali untuk hash password lama.

Jika database baru, cukup import database.sql.

AKUN DATA AWAL
- Admin: admin@gmail.com / admin123
- User: budi@gmail.com / 123456
- User: siti@gmail.com / 123456

UPDATE DESAIN VISUAL
====================
- Ditambahkan file assets/css/app.css untuk tampilan global yang lebih modern.
- Dashboard admin diperbarui dengan sidebar glassmorphism, hero section, kartu statistik, progress bar resep populer, aktivitas timeline, distribusi kategori, dan aksi cepat.
- Dashboard user diperbarui dengan sidebar, hero section, kartu statistik, resep terbaru, aktivitas timeline, dan rekomendasi resep populer.
- Halaman utama diperbarui dengan hero visual, grid gambar lokal, statistik ringkas, card resep modern, dan tombol favorit yang lebih rapi.
- Halaman login dan register diperbarui menjadi auth card modern.
- Tombol, form input, tabel, alert sukses/gagal, card resep, dan layout umum sudah dipoles agar konsisten di seluruh halaman.

Update desain & perbaikan detail resep:
- Tampilan dibuat lebih sederhana: warna netral, card putih, tombol lebih tenang, sidebar lebih clean.
- Logo/ikon emoji yang terlalu mencolok diganti dengan logo teks sederhana "RK".
- Gambar default resep diganti menjadi placeholder minimalis agar tidak terlihat seperti gambar AI.
- Halaman detail_resep.php diperbaiki menggunakan prepared statement, validasi ID, LEFT JOIN kategori, fallback gambar default, dan pesan error yang lebih aman jika query database gagal.
- Seluruh file PHP sudah dicek menggunakan php -l dan tidak ada error syntax.

UPDATE FINAL DESAIN GAMBAR MAKANAN
- Card resep kini memakai gambar makanan sesuai data resep, bukan placeholder/logo.
- Gambar bawaan diperbarui: nasigoreng.jpg, ayambakar.jpg, brownies.jpg, esteh.jpg, keripikpisang.jpg, dan default.jpg.
- Semua halaman yang menampilkan resep memakai helper recipe_image() agar gambar hilang/rusak otomatis memakai default.jpg.
- Detail resep, dashboard admin/user, tabel resep, favorit, dan pencarian memakai ukuran/crop gambar yang konsisten.

UPDATE FITUR KOMENTAR DETAIL RESEP
==================================
- Ditambahkan tabel komentar untuk komentar dan saran pada detail resep.
- Pengguna yang sudah login dapat mengirim komentar/saran di detail_resep.php.
- Komentar divalidasi di server-side PHP:
  - komentar wajib diisi,
  - minimal 5 karakter,
  - maksimal 700 karakter.
- Komentar ditampilkan di bawah bagian bahan dan langkah resep.
- User dapat menghapus komentar miliknya sendiri.
- Admin dapat menghapus komentar siapa pun jika diperlukan.
- Aktivitas komentar dicatat ke tabel aktivitas.
- Dashboard admin menampilkan total komentar.
- Ditambahkan data dummy komentar pada database.sql.
- Untuk database lama, jalankan migrasi_database.sql agar tabel komentar dibuat.



PERBAIKAN ERROR KOMENTAR
========================
Jika muncul error:
Table 'resepkita.komentar' doesn't exist

Penyebab:
Database lama belum memiliki tabel komentar, sedangkan source code sudah memakai fitur komentar di detail resep.

Cara memperbaiki:
1. Buka phpMyAdmin.
2. Pilih database `resepkita`.
3. Import file `migrasi_komentar.sql`.

Alternatif cepat di XAMPP:
Buka browser:
http://localhost/projek6pbwd/setup_komentar.php

Setelah tabel berhasil dibuat, buka kembali halaman detail resep.
