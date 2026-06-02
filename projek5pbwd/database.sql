CREATE DATABASE IF NOT EXISTS resepkita CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE resepkita;

DROP VIEW IF EXISTS v_resep;
DROP TABLE IF EXISTS komentar;
DROP TABLE IF EXISTS aktivitas;
DROP TABLE IF EXISTS favorit;
DROP TABLE IF EXISTS resep;
DROP TABLE IF EXISTS kategori;
DROP TABLE IF EXISTS users;

CREATE TABLE users (
    id_user INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin','user') DEFAULT 'user',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE kategori (
    id_kategori INT AUTO_INCREMENT PRIMARY KEY,
    nama_kategori VARCHAR(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE resep (
    id_resep INT AUTO_INCREMENT PRIMARY KEY,
    id_user INT NOT NULL,
    id_kategori INT NOT NULL,
    judul_resep VARCHAR(200) NOT NULL,
    foto VARCHAR(255) DEFAULT 'default.jpg',
    bahan TEXT NOT NULL,
    langkah TEXT NOT NULL,
    tanggal_upload TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    INDEX idx_resep_user (id_user),
    INDEX idx_resep_kategori (id_kategori),
    CONSTRAINT fk_resep_user
        FOREIGN KEY (id_user)
        REFERENCES users(id_user)
        ON UPDATE CASCADE
        ON DELETE CASCADE,
    CONSTRAINT fk_resep_kategori
        FOREIGN KEY (id_kategori)
        REFERENCES kategori(id_kategori)
        ON UPDATE CASCADE
        ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE favorit (
    id_favorit INT AUTO_INCREMENT PRIMARY KEY,
    id_user INT NOT NULL,
    id_resep INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    UNIQUE KEY unik_favorit_user_resep (id_user, id_resep),
    INDEX idx_favorit_user (id_user),
    INDEX idx_favorit_resep (id_resep),
    CONSTRAINT fk_favorit_user
        FOREIGN KEY (id_user)
        REFERENCES users(id_user)
        ON UPDATE CASCADE
        ON DELETE CASCADE,
    CONSTRAINT fk_favorit_resep
        FOREIGN KEY (id_resep)
        REFERENCES resep(id_resep)
        ON UPDATE CASCADE
        ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE aktivitas (
    id_aktivitas INT AUTO_INCREMENT PRIMARY KEY,
    id_user INT NOT NULL,
    id_resep INT NULL,
    aktivitas VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    INDEX idx_aktivitas_user (id_user),
    INDEX idx_aktivitas_resep (id_resep),
    CONSTRAINT fk_aktivitas_user
        FOREIGN KEY (id_user)
        REFERENCES users(id_user)
        ON UPDATE CASCADE
        ON DELETE CASCADE,
    CONSTRAINT fk_aktivitas_resep
        FOREIGN KEY (id_resep)
        REFERENCES resep(id_resep)
        ON UPDATE CASCADE
        ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE komentar (
    id_komentar INT AUTO_INCREMENT PRIMARY KEY,
    id_user INT NOT NULL,
    id_resep INT NOT NULL,
    isi_komentar TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    INDEX idx_komentar_user (id_user),
    INDEX idx_komentar_resep (id_resep),
    CONSTRAINT fk_komentar_user
        FOREIGN KEY (id_user)
        REFERENCES users(id_user)
        ON UPDATE CASCADE
        ON DELETE CASCADE,
    CONSTRAINT fk_komentar_resep
        FOREIGN KEY (id_resep)
        REFERENCES resep(id_resep)
        ON UPDATE CASCADE
        ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =====================
-- KATEGORI
-- =====================
INSERT INTO kategori (nama_kategori) VALUES
('Nasi & Bubur'),
('Lauk Pauk'),
('Sayur & Sup'),
('Mie & Pasta'),
('Cemilan & Gorengan'),
('Kue & Roti'),
('Minuman'),
('Sambal & Saus'),
('Seafood'),
('Daging & Unggas'),
('Masakan Padang'),
('Masakan Jawa'),
('Masakan Sunda'),
('Dessert'),
('Sarapan');

-- =====================
-- USERS
-- =====================
INSERT INTO users (nama, email, password, role) VALUES
('Administrator',   'admin@gmail.com',   '$2y$12$d64Q1QmAHrjyx0zony0bxOYlyaQGZ73PcrOgPgWXft.ZJcFIvlon6', 'admin'),
('Budi Santoso',    'budi@gmail.com',    '$2y$12$K8pN2mLqR5vXtYwZaB3cOe1dFgHjIkLmNoPqRsTuVwXyZaB4cDeF6', 'user'),
('Siti Rahayu',     'siti@gmail.com',    '$2y$12$K8pN2mLqR5vXtYwZaB3cOe1dFgHjIkLmNoPqRsTuVwXyZaB4cDeF6', 'user'),
('Dewi Kusuma',     'dewi@gmail.com',    '$2y$12$K8pN2mLqR5vXtYwZaB3cOe1dFgHjIkLmNoPqRsTuVwXyZaB4cDeF6', 'user'),
('Andi Prasetyo',   'andi@gmail.com',    '$2y$12$K8pN2mLqR5vXtYwZaB3cOe1dFgHjIkLmNoPqRsTuVwXyZaB4cDeF6', 'user'),
('Rina Wulandari',  'rina@gmail.com',    '$2y$12$K8pN2mLqR5vXtYwZaB3cOe1dFgHjIkLmNoPqRsTuVwXyZaB4cDeF6', 'user'),
('Hendra Wijaya',   'hendra@gmail.com',  '$2y$12$K8pN2mLqR5vXtYwZaB3cOe1dFgHjIkLmNoPqRsTuVwXyZaB4cDeF6', 'user'),
('Yuni Astuti',     'yuni@gmail.com',    '$2y$12$K8pN2mLqR5vXtYwZaB3cOe1dFgHjIkLmNoPqRsTuVwXyZaB4cDeF6', 'user'),
('Fajar Nugroho',   'fajar@gmail.com',   '$2y$12$K8pN2mLqR5vXtYwZaB3cOe1dFgHjIkLmNoPqRsTuVwXyZaB4cDeF6', 'user'),
('Lestari Putri',   'lestari@gmail.com', '$2y$12$K8pN2mLqR5vXtYwZaB3cOe1dFgHjIkLmNoPqRsTuVwXyZaB4cDeF6', 'user'),
('Agus Setiawan',   'agus@gmail.com',    '$2y$12$K8pN2mLqR5vXtYwZaB3cOe1dFgHjIkLmNoPqRsTuVwXyZaB4cDeF6', 'user'),
('Maya Indah',      'maya@gmail.com',    '$2y$12$K8pN2mLqR5vXtYwZaB3cOe1dFgHjIkLmNoPqRsTuVwXyZaB4cDeF6', 'user'),
('Rudi Hartono',    'rudi@gmail.com',    '$2y$12$K8pN2mLqR5vXtYwZaB3cOe1dFgHjIkLmNoPqRsTuVwXyZaB4cDeF6', 'user'),
('Nila Sari',       'nila@gmail.com',    '$2y$12$K8pN2mLqR5vXtYwZaB3cOe1dFgHjIkLmNoPqRsTuVwXyZaB4cDeF6', 'user'),
('Wahyu Hidayat',   'wahyu@gmail.com',   '$2y$12$K8pN2mLqR5vXtYwZaB3cOe1dFgHjIkLmNoPqRsTuVwXyZaB4cDeF6', 'user');

-- =====================
-- RESEP (15 resep lengkap)
-- =====================
INSERT INTO resep (id_user, id_kategori, judul_resep, foto, bahan, langkah) VALUES

-- 1. Nasi Goreng Spesial (kategori: Nasi & Bubur)
(1, 1, 'Nasi Goreng Spesial',
 'nasigoreng.jpg',
 '- 3 piring nasi putih (dingin/sisa kemarin)\n- 2 butir telur ayam\n- 100 g ayam fillet, potong dadu kecil\n- 5 siung bawang merah, iris tipis\n- 3 siung bawang putih, cincang halus\n- 2 buah cabai merah keriting, iris serong\n- 2 sdm kecap manis\n- 1 sdm saus tiram\n- 1 sdt garam\n- 1/2 sdt merica bubuk\n- 1/2 sdt kaldu ayam bubuk\n- 3 sdm minyak goreng\n- 2 batang daun bawang, iris halus\n- Bawang goreng secukupnya untuk taburan\n- Kerupuk dan acar sebagai pelengkap',
 '1. Panaskan minyak goreng dalam wajan besar di atas api sedang-tinggi.\n2. Tumis bawang merah dan bawang putih hingga harum dan kekuningan, sekitar 2 menit.\n3. Masukkan potongan ayam, aduk rata hingga ayam berubah warna dan matang, sekitar 3–4 menit.\n4. Dorong bahan ke pinggir wajan, masukkan telur, orak-arik hingga setengah matang, lalu aduk rata bersama bahan lainnya.\n5. Masukkan nasi putih dingin, aduk dan tekan agar nasi tidak menggumpal.\n6. Tambahkan kecap manis, saus tiram, garam, merica, dan kaldu bubuk. Aduk rata.\n7. Masukkan cabai merah dan daun bawang, aduk kembali selama 2 menit hingga semua bahan tercampur rata dan nasi sedikit kering.\n8. Koreksi rasa, angkat dan sajikan di piring.\n9. Taburi bawang goreng, lengkapi dengan kerupuk dan acar timun.'),

-- 2. Ayam Bakar Kecap (kategori: Daging & Unggas)
(2, 10, 'Ayam Bakar Kecap',
 'ayambakar.jpg',
 '- 1 ekor ayam kampung, potong 8 bagian\n- 5 sdm kecap manis\n- 2 sdm minyak goreng untuk olesan\n\nBumbu halus:\n- 6 siung bawang merah\n- 4 siung bawang putih\n- 3 butir kemiri, sangrai\n- 2 cm jahe\n- 2 cm kunyit\n- 1 sdt ketumbar bubuk\n- 1 sdt garam\n- 1/2 sdt gula merah serut\n- 1/2 sdt merica bubuk',
 '1. Haluskan semua bumbu halus menggunakan blender atau ulekan hingga benar-benar lembut.\n2. Lumuri potongan ayam dengan bumbu halus, diamkan minimal 1 jam agar bumbu meresap (lebih baik semalaman di kulkas).\n3. Panaskan panci, tambahkan sedikit air (±100 ml), masak ayam berbumbu dengan api kecil hingga air menyusut dan ayam setengah matang, sekitar 20 menit. Balik sesekali.\n4. Campurkan kecap manis dengan 1 sdm minyak goreng sebagai olesan.\n5. Panaskan panggangan/grill di atas api sedang. Bakar ayam sambil diolesi campuran kecap manis secara berkala.\n6. Bakar tiap sisi selama 5–7 menit hingga permukaan kecokelatan dan sedikit gosong di bagian tepinya.\n7. Angkat dan sajikan dengan nasi putih hangat, lalapan mentimun, tomat, dan sambal terasi.'),

-- 3. Brownies Kukus Coklat (kategori: Kue & Roti)
(3, 6, 'Brownies Kukus Coklat',
 'brownies.jpg',
 '- 200 g dark cooking chocolate, cincang kasar\n- 150 g margarin\n- 200 g gula pasir\n- 4 butir telur ayam\n- 1 sdt vanila ekstrak\n- 150 g tepung terigu protein sedang\n- 30 g coklat bubuk (cocoa powder)\n- 1/2 sdt baking powder\n- 1/4 sdt garam\n- 100 g choco chips (opsional)\n- Kertas roti untuk loyang',
 '1. Siapkan kukusan, panaskan air hingga mendidih. Bungkus tutup kukusan dengan kain bersih agar air tidak menetes ke adonan.\n2. Siapkan loyang persegi 22x22 cm, alasi kertas roti dan olesi margarin.\n3. Lelehkan dark chocolate dan margarin dengan cara ditim (bain-marie) atau microwave 30 detik sekali sambil diaduk hingga meleleh dan halus. Sisihkan hingga agak dingin.\n4. Kocok telur dan gula pasir dengan mixer kecepatan tinggi selama 5–7 menit hingga mengembang, pucat, dan kental berjejak (ribbon stage).\n5. Tuangkan lelehan coklat ke adonan telur sedikit demi sedikit sambil dilipat perlahan menggunakan spatula.\n6. Tambahkan vanila ekstrak, aduk rata.\n7. Ayak tepung terigu, coklat bubuk, baking powder, dan garam ke dalam adonan. Lipat perlahan hingga tidak ada tepung kering yang tersisa. Jangan overmix.\n8. Masukkan choco chips jika menggunakan, aduk sebentar.\n9. Tuang adonan ke loyang, ratakan permukaannya.\n10. Kukus selama 30–35 menit dengan api sedang hingga matang (tusuk lidi keluar bersih).\n11. Angkat, dinginkan 15 menit sebelum dipotong-potong dan disajikan.'),

-- 4. Es Teh Manis (kategori: Minuman)
(4, 7, 'Es Teh Manis',
 'esteh.jpg',
 '- 3 kantong teh celup (teh hitam)\n- 600 ml air mendidih\n- 5–6 sdm gula pasir (sesuai selera)\n- Es batu secukupnya\n- Irisan lemon atau jeruk nipis (opsional)\n- Daun mint segar (opsional untuk garnish)',
 '1. Didihkan air hingga benar-benar mendidih (100°C).\n2. Masukkan 3 kantong teh celup ke dalam teko atau gelas tahan panas.\n3. Tuang air mendidih, seduh teh selama 3–5 menit. Jangan terlalu lama agar tidak pahit.\n4. Angkat dan buang kantong teh, jangan diperas agar teh tidak menjadi pahit.\n5. Tambahkan gula pasir selagi teh masih panas, aduk hingga gula larut sempurna.\n6. Biarkan teh hingga mencapai suhu ruang, lalu masukkan ke kulkas agar lebih dingin (opsional).\n7. Siapkan gelas saji, isi dengan es batu hingga 3/4 penuh.\n8. Tuang teh manis ke atas es batu.\n9. Hiasi dengan irisan lemon dan daun mint. Sajikan segera.'),

-- 5. Keripik Pisang Manis (kategori: Cemilan & Gorengan)
(5, 5, 'Keripik Pisang Manis',
 'keripikpisang.jpg',
 '- 5 buah pisang kepok tua (kulit sudah menguning)\n- 3 sdm gula pasir halus\n- 1/2 sdt garam\n- 1/4 sdt vanila bubuk\n- Minyak goreng secukupnya untuk deep frying\n- Air kapur sirih: 1/2 sdt kapur sirih + 500 ml air (rendam 10 menit, ambil air jernihnya)',
 '1. Kupas pisang kepok, potong tipis melintang setebal ±2–3 mm menggunakan pisau tajam atau mandolin slicer agar ketebalan seragam.\n2. Rendam irisan pisang dalam air kapur sirih selama 15–20 menit. Tiriskan dan bilas dengan air bersih. Proses ini membuat keripik lebih renyah.\n3. Keringkan irisan pisang dengan lap bersih atau tisu dapur, pastikan tidak ada sisa air agar tidak meletup saat digoreng.\n4. Panaskan minyak goreng dalam wajan yang dalam hingga suhu ±160–170°C (tes dengan memasukkan satu irisan pisang, jika langsung bergelembung berarti siap).\n5. Goreng pisang dalam jumlah sedikit-sedikit agar suhu minyak stabil. Goreng selama 5–7 menit sambil diaduk perlahan hingga kekuningan dan renyah.\n6. Angkat, tiriskan di atas kertas penyerap minyak.\n7. Selagi masih hangat, taburkan campuran gula halus, garam, dan vanila bubuk. Aduk rata agar bumbu menempel merata.\n8. Dinginkan hingga suhu ruang sebelum disimpan dalam wadah kedap udara.'),

-- 6. Soto Ayam Bening (kategori: Sayur & Sup)
(6, 3, 'Soto Ayam Bening',
 'sotoayam.jpg',
 '- 1/2 ekor ayam kampung\n- 2 liter air\n- 2 batang serai, memarkan\n- 3 lembar daun salam\n- 3 lembar daun jeruk\n- 2 cm lengkuas, memarkan\n- 2 cm jahe, memarkan\n- 2 sdt garam\n- 1 sdt kaldu ayam bubuk\n- 1/2 sdt merica bubuk\n\nBumbu halus:\n- 6 siung bawang merah\n- 4 siung bawang putih\n- 3 butir kemiri, sangrai\n- 1 cm kunyit\n\nPelengkap:\n- 100 g soun/bihun, seduh air panas\n- 2 butir telur rebus, belah dua\n- 100 g tauge pendek, seduh sebentar\n- Daun bawang dan seledri, iris halus\n- Bawang goreng\n- Perasan jeruk nipis\n- Sambal rawit',
 '1. Rebus ayam dalam 2 liter air bersama serai, daun salam, daun jeruk, lengkuas, dan jahe. Didihkan lalu kecilkan api, rebus selama 30–40 menit hingga ayam empuk.\n2. Angkat ayam, suwir-suwir dagingnya saat sudah agak dingin. Saring kaldu, buang ampas rempah.\n3. Panaskan 2 sdm minyak, tumis bumbu halus hingga harum dan matang (±5 menit). Masukkan ke dalam kaldu.\n4. Panaskan kembali kaldu, tambahkan garam, kaldu bubuk, dan merica. Koreksi rasa.\n5. Siapkan mangkuk saji: taruh bihun, suwiran ayam, tauge, dan telur rebus.\n6. Siram dengan kuah soto panas.\n7. Taburi daun bawang, seledri, dan bawang goreng.\n8. Sajikan dengan perasan jeruk nipis dan sambal rawit di sisi mangkuk.'),

-- 7. Mie Goreng Jawa (kategori: Mie & Pasta)
(7, 4, 'Mie Goreng Jawa',
 'miegoreng.jpg',
 '- 200 g mie kuning basah\n- 2 butir telur ayam\n- 100 g dada ayam, rebus dan suwir\n- 5 buah bakso sapi, iris tipis\n- 3 siung bawang merah, iris tipis\n- 3 siung bawang putih, cincang\n- 2 buah cabai merah, iris serong\n- 1 buah tomat, potong dadu\n- 2 sdm kecap manis\n- 1 sdm saus tiram\n- 1 sdt kecap asin\n- 1/2 sdt garam\n- 1/2 sdt merica\n- 2 sdm minyak goreng\n- 50 g sawi hijau, potong-potong\n- Bawang goreng dan acar untuk penyajian',
 '1. Siram mie kuning dengan air panas, tiriskan agar tidak saling menempel. Sisihkan.\n2. Panaskan minyak dalam wajan besar, tumis bawang merah dan bawang putih hingga harum.\n3. Masukkan cabai merah, aduk sebentar.\n4. Masukkan suwiran ayam dan irisan bakso, tumis hingga agak kecokelatan.\n5. Dorong bahan ke pinggir, masukkan telur, orak-arik hingga setengah matang, lalu aduk rata.\n6. Masukkan mie kuning, aduk rata dengan semua bahan.\n7. Tambahkan kecap manis, saus tiram, kecap asin, garam, dan merica. Aduk rata hingga mie berwarna cokelat merata.\n8. Masukkan sawi hijau dan tomat, aduk sebentar hingga layu (±2 menit).\n9. Koreksi rasa. Angkat dan sajikan dengan taburan bawang goreng dan acar di sisi piring.'),

-- 8. Rendang Daging Sapi (kategori: Masakan Padang)
(8, 11, 'Rendang Daging Sapi',
 'rendang.jpg',
 '- 1 kg daging sapi (sandung lamur/paha), potong dadu 4 cm\n- 800 ml santan kental dari 2 butir kelapa\n- 400 ml santan encer\n- 3 batang serai, memarkan\n- 5 lembar daun jeruk\n- 2 lembar daun kunyit\n- 2 cm lengkuas, memarkan\n\nBumbu halus:\n- 10 siung bawang merah\n- 6 siung bawang putih\n- 5 buah cabai merah besar (buang biji untuk kurang pedas)\n- 10 buah cabai merah keriting\n- 5 butir kemiri, sangrai\n- 2 cm jahe\n- 2 cm kunyit\n- 2 cm galangal\n- 1 sdt ketumbar, sangrai\n- 1/2 sdt jintan\n- Garam dan gula secukupnya',
 '1. Haluskan semua bumbu halus, sisihkan.\n2. Dalam wajan besar atau kuali, masukkan santan encer bersama bumbu halus, serai, daun jeruk, daun kunyit, dan lengkuas. Aduk rata.\n3. Masukkan potongan daging sapi, nyalakan api sedang.\n4. Masak sambil sesekali diaduk hingga santan mendidih.\n5. Setelah mendidih, kecilkan api. Masukkan santan kental, aduk perlahan agar santan tidak pecah.\n6. Masak terus dengan api kecil sambil sesekali diaduk, selama 1,5–2 jam hingga kuah mulai menyusut.\n7. Saat kuah hampir habis, aduk lebih sering agar tidak gosong di bagian bawah.\n8. Teruskan memasak hingga rendang berwarna cokelat tua dan berminyak (rendang kering) atau hentikan saat kuah masih ada (kalio). Proses total ±3 jam.\n9. Koreksi rasa garam dan gula. Angkat dan sajikan bersama nasi putih.'),

-- 9. Gado-Gado Surabaya (kategori: Masakan Jawa)
(9, 12, 'Gado-Gado Surabaya',
 'gadogado.jpg',
 'Sayuran:\n- 100 g kangkung, petik daunnya, rebus sebentar\n- 100 g tauge, seduh air panas\n- 100 g kacang panjang, potong 3 cm, rebus\n- 100 g kubis/kol, iris, rebus sebentar\n- 2 buah kentang, rebus dan kupas, iris\n- 2 butir telur rebus, belah\n- 100 g tahu putih, goreng\n- 100 g tempe, goreng\n- 1 buah timun, iris tipis\n\nSaus kacang:\n- 200 g kacang tanah, goreng\n- 3 buah cabai merah keriting (sesuai selera)\n- 2 siung bawang putih\n- 2 sdm gula merah, serut\n- 1 sdm kecap manis\n- 1 sdt garam\n- 1/2 sdt terasi bakar\n- Air hangat secukupnya (±150 ml)\n- 1 sdm air jeruk nipis\n\nPelengkap:\n- Kerupuk udang\n- Bawang goreng',
 '1. Buat saus kacang: haluskan kacang tanah goreng dalam blender atau ulekan hingga agak halus.\n2. Tambahkan cabai, bawang putih, terasi, gula merah, garam, dan kecap manis. Haluskan bersama.\n3. Tambahkan air hangat sedikit demi sedikit sambil diaduk hingga saus mencapai kekentalan yang diinginkan (tidak terlalu kental, tidak terlalu encer).\n4. Masak saus kacang di atas api kecil sambil terus diaduk hingga matang dan aromanya harum (±5 menit). Tambahkan air jeruk nipis, aduk rata. Koreksi rasa.\n5. Siapkan sayuran yang sudah direbus dan bahan pelengkap di piring saji.\n6. Tata kangkung, tauge, kacang panjang, kubis, kentang, tahu, tempe, dan timun.\n7. Letakkan telur rebus di atasnya.\n8. Siram dengan saus kacang hangat secara merata.\n9. Taburi bawang goreng dan lengkapi dengan kerupuk udang. Sajikan segera.'),

-- 10. Pepes Ikan Mas (kategori: Masakan Sunda)
(10, 13, 'Pepes Ikan Mas',
 'pepesikan.jpg',
 '- 2 ekor ikan mas ukuran sedang (±500 g), bersihkan dan buat sayatan\n- 2 buah tomat hijau, iris\n- 3 batang daun bawang, potong 3 cm\n- 2 buah cabai merah besar, iris serong\n- 5 buah cabai rawit (opsional)\n- Daun kemangi 1 genggam\n- Daun pisang secukupnya untuk membungkus\n- Tusuk gigi/lidi untuk menyemat\n\nBumbu halus:\n- 6 siung bawang merah\n- 4 siung bawang putih\n- 3 butir kemiri, sangrai\n- 2 cm kunyit\n- 2 cm jahe\n- 2 cm lengkuas\n- 1 batang serai, ambil bagian putihnya\n- 1 sdt garam\n- 1/2 sdt gula pasir\n- 1/4 sdt merica',
 '1. Haluskan semua bumbu halus, balurkan ke seluruh permukaan ikan dan isi ke dalam bagian perutnya. Diamkan 20 menit.\n2. Layukan daun pisang dengan cara diangin-anginkan di atas api kecil sebentar agar mudah dilipat tanpa sobek.\n3. Gelar daun pisang di atas meja, taruh beberapa irisan tomat, daun bawang, dan cabai di atas daun.\n4. Letakkan ikan yang sudah dibumbui di atasnya.\n5. Tambahkan tomat, cabai, dan daun kemangi di atas ikan.\n6. Bungkus rapat seperti lontong, semat kedua ujungnya dengan tusuk gigi/lidi.\n7. Kukus pepes selama 30 menit dengan api sedang.\n8. Setelah dikukus, bakar pepes di atas bara arang atau grill selama 5–10 menit hingga daun pisang sedikit hangus dan aroma harum keluar.\n9. Sajikan pepes ikan bersama nasi putih panas.'),

-- 11. Tempe Mendoan (kategori: Cemilan & Gorengan)
(11, 5, 'Tempe Mendoan',
 'tempemendoan.jpg',
 '- 300 g tempe mendoan (tempe tipis khusus mendoan)\n\nAdonan tepung:\n- 150 g tepung terigu\n- 1 sdm tepung beras (agar lebih renyah)\n- 1/2 sdt ketumbar bubuk\n- 1/4 sdt kunyit bubuk\n- 1/2 sdt garam\n- 1/4 sdt kaldu bubuk\n- Air secukupnya (±150 ml, adonan semi kental)\n\nBumbu:\n- 3 siung bawang putih, haluskan\n- 2 batang daun bawang, iris tipis\n- 1 buah cabai merah, iris tipis\n\nSambal kecap:\n- 3 sdm kecap manis\n- 5 buah cabai rawit, iris\n- 1 siung bawang merah, iris tipis\n- 1 sdm air jeruk nipis\n- Minyak goreng secukupnya',
 '1. Potong tempe mendoan menjadi ukuran yang pas (atau biarkan utuh jika sudah sesuai ukuran).\n2. Campur semua bahan adonan tepung: terigu, tepung beras, ketumbar, kunyit, garam, kaldu bubuk, bawang putih halus, daun bawang, dan cabai merah. Aduk rata.\n3. Tambahkan air sedikit demi sedikit sambil diaduk hingga adonan kental seperti adonan pisang goreng (tidak terlalu cair, tidak terlalu kental).\n4. Panaskan minyak goreng yang cukup banyak dalam wajan, gunakan api sedang.\n5. Celupkan tempe ke dalam adonan tepung hingga terbalut rata.\n6. Goreng tempe dalam minyak panas. PENTING: untuk mendoan yang lembut di dalam, angkat saat adonan luar mulai set dan berwarna kuning pucat, sekitar 2–3 menit (jangan sampai renyah/matang sempurna).\n7. Tiriskan di atas kertas penyerap minyak.\n8. Buat sambal kecap: campur kecap manis, cabai rawit, bawang merah, dan air jeruk nipis dalam mangkuk kecil.\n9. Sajikan tempe mendoan hangat bersama sambal kecap.'),

-- 12. Rawon Surabaya (kategori: Masakan Jawa)
(12, 12, 'Rawon Surabaya',
 'rawon.jpg',
 '- 500 g daging sapi sandung lamur, potong dadu 3 cm\n- 1,5 liter air\n- 3 batang serai, memarkan\n- 3 lembar daun salam\n- 3 lembar daun jeruk\n- 2 cm lengkuas, memarkan\n- 2 sdm minyak goreng\n- Garam dan kaldu bubuk secukupnya\n\nBumbu halus:\n- 6 siung bawang merah\n- 4 siung bawang putih\n- 5 buah kluwek (kepayang), ambil isinya, seduh air panas\n- 3 butir kemiri, sangrai\n- 2 cm kunyit\n- 2 cm jahe\n- 1 sdt ketumbar\n- 1/2 sdt jintan\n\nPelengkap:\n- Tauge pendek, seduh air panas\n- Daun bawang dan seledri, iris\n- Bawang goreng\n- Telur asin, belah\n- Sambal terasi\n- Kerupuk udang',
 '1. Rebus daging sapi dalam air bersama serai, daun salam, daun jeruk, dan lengkuas. Masak hingga daging empuk, sekitar 45–60 menit. Angkat daging, saring kaldu.\n2. Haluskan semua bumbu halus termasuk isi kluwek yang sudah diseduh (kluwek memberi warna hitam khas rawon).\n3. Tumis bumbu halus dengan minyak goreng hingga harum dan matang (±7 menit, sampai bumbu tidak langu).\n4. Masukkan tumisan bumbu ke dalam kaldu, masak dengan api sedang.\n5. Masukkan kembali daging sapi ke dalam kuah, tambahkan garam dan kaldu bubuk.\n6. Masak dengan api kecil selama 20–30 menit hingga kuah berwarna hitam pekat dan aroma khas rawon keluar.\n7. Koreksi rasa (rawon yang baik rasanya gurih, sedikit earthy dari kluwek).\n8. Sajikan dalam mangkuk: taruh nasi putih di satu sisi atau terpisah, siram dengan kuah rawon beserta potongan daging.\n9. Tambahkan tauge, daun bawang, seledri, bawang goreng. Lengkapi dengan telur asin, sambal, dan kerupuk.'),

-- 13. Pisang Goreng Crispy (kategori: Cemilan & Gorengan)
(13, 5, 'Pisang Goreng Crispy',
 'pisanggoreng.jpg',
 '- 5 buah pisang raja/kepok, kupas dan belah dua memanjang\n\nAdonan tepung:\n- 150 g tepung terigu\n- 50 g tepung beras\n- 1 sdm gula pasir\n- 1/4 sdt garam\n- 1/4 sdt vanila bubuk\n- 1/2 sdt baking powder\n- 150 ml air dingin (atau air sparkling untuk lebih crispy)\n- 1 sdm margarin, lelehkan\n\nTopping (opsional pilih salah satu):\n- Keju parut + susu kental manis\n- Coklat meses + susu kental manis\n- Gula halus + kayu manis\n\nMinyak goreng secukupnya',
 '1. Campur tepung terigu, tepung beras, gula, garam, vanila, dan baking powder dalam mangkuk. Aduk rata.\n2. Tambahkan air dingin sedikit demi sedikit sambil diaduk hingga adonan halus dan tidak bergerindil. Masukkan margarin leleh, aduk rata.\n3. Konsistensi adonan harus semi-kental: saat pisang dicelup, adonan menempel tipis tapi rata. Jika terlalu kental, tambah air sedikit.\n4. Panaskan minyak goreng yang cukup banyak (deep fry) dengan api sedang-tinggi (±175°C).\n5. Celupkan pisang ke dalam adonan tepung, pastikan terbalut merata. Angkat, tiriskan sebentar.\n6. Goreng pisang dalam minyak panas hingga berwarna kuning keemasan dan kulit tepung terlihat berbintil-bintil (tanda crispy), sekitar 3–4 menit. Balik sekali agar matang merata.\n7. Angkat, tiriskan di atas kertas penyerap minyak.\n8. Sajikan hangat dengan topping pilihan: taburi keju parut dan siram susu kental manis, atau beri coklat meses dan susu kental manis, atau taburkan gula halus.'),

-- 14. Tumis Kangkung Belacan (kategori: Sayur & Sup)
(14, 3, 'Tumis Kangkung Belacan',
 'tumiskangkung.jpg',
 '- 2 ikat kangkung segar, petik daun dan batang mudanya\n- 1 sdt terasi/belacan, bakar sebentar\n- 5 siung bawang merah, iris tipis\n- 4 siung bawang putih, iris tipis atau geprek\n- 5 buah cabai merah keriting, iris serong\n- 3 buah cabai rawit (sesuai selera)\n- 1 sdm saus tiram\n- 1 sdt kecap ikan\n- 1/2 sdt gula pasir\n- 1/4 sdt garam (secukupnya)\n- 3 sdm minyak goreng\n- 50 ml air',
 '1. Cuci kangkung bersih, tiriskan. Petik daun dan batang muda, buang bagian batang yang tua/keras.\n2. Bakar terasi di atas api langsung atau di teflon kering selama 1–2 menit hingga aromanya keluar dan warnanya sedikit menggelap. Haluskan.\n3. Panaskan minyak dalam wajan besar atau wok di atas api besar (api harus besar untuk tumisan yang wangi).\n4. Tumis bawang merah dan bawang putih hingga harum dan transparan, sekitar 1 menit.\n5. Masukkan cabai merah dan cabai rawit, tumis sebentar hingga layu.\n6. Masukkan terasi bakar yang sudah dihaluskan, aduk rata bersama bumbu.\n7. Masukkan kangkung, aduk cepat dengan api besar.\n8. Tambahkan saus tiram, kecap ikan, gula, dan garam. Tambahkan sedikit air jika kangkung terlihat kering.\n9. Tumis selama 2–3 menit sambil terus diaduk. Kangkung yang baik masih sedikit renyah, jangan terlalu lama.\n10. Koreksi rasa. Angkat dan sajikan segera bersama nasi putih.'),

-- 15. Kolak Pisang Ubi (kategori: Dessert)
(15, 14, 'Kolak Pisang Ubi',
 'kolak.jpg',
 '- 3 buah pisang kepok matang, kupas, potong serong 2 cm\n- 200 g ubi jalar kuning/oranye, kupas, potong dadu\n- 100 g kolang-kaling, belah dua (opsional)\n- 800 ml santan encer (dari 1 butir kelapa)\n- 200 ml santan kental\n- 150 g gula merah, serut halus\n- 3 sdm gula pasir\n- 2 lembar daun pandan, simpulkan\n- 1/4 sdt garam\n- 500 ml air',
 '1. Rebus ubi jalar dalam air hingga setengah empuk (±10 menit). Tiriskan.\n2. Dalam panci, masak santan encer bersama air, gula merah, gula pasir, daun pandan, dan garam. Aduk terus dengan api sedang agar santan tidak pecah.\n3. Setelah mendidih dan gula larut, masukkan ubi jalar yang sudah direbus.\n4. Masak dengan api kecil-sedang hingga ubi empuk, sekitar 10–15 menit.\n5. Masukkan pisang kepok dan kolang-kaling (jika menggunakan). Masak selama 5 menit.\n6. Tambahkan santan kental, aduk perlahan. Jangan sampai mendidih kencang setelah santan kental dimasukkan agar tidak pecah.\n7. Masak sambil sesekali diaduk selama 3–5 menit hingga semua bahan matang dan kuah kolak sedikit mengental.\n8. Koreksi rasa: jika kurang manis tambah gula, jika kurang gurih tambah sedikit garam.\n9. Angkat, sajikan hangat atau dingin sesuai selera. Kolak juga enak disantap bersama es batu di cuaca panas.');

-- =====================
-- FAVORIT (lebih variatif)
-- =====================
INSERT INTO favorit (id_user, id_resep) VALUES
(1,1),(1,2),(1,8),
(2,1),(2,3),(2,9),
(3,2),(3,4),(3,10),
(4,3),(4,5),(4,11),
(5,1),(5,6),(5,12),
(6,2),(6,7),(6,13),
(7,3),(7,8),(7,14),
(8,4),(8,9),(8,15),
(9,5),(9,10),(9,1),
(10,6),(10,11),(10,2),
(11,7),(11,12),(11,3),
(12,8),(12,13),(12,4),
(13,9),(13,14),(13,5),
(14,10),(14,15),(14,6),
(15,11),(15,1),(15,7);

-- =====================
-- AKTIVITAS
-- =====================
INSERT INTO aktivitas (id_user, id_resep, aktivitas) VALUES
(1, 1,  'Menambahkan resep Nasi Goreng Spesial'),
(2, 2,  'Menambahkan resep Ayam Bakar Kecap'),
(3, 3,  'Menambahkan resep Brownies Kukus Coklat'),
(4, 4,  'Menambahkan resep Es Teh Manis'),
(5, 5,  'Menambahkan resep Keripik Pisang Manis'),
(6, 6,  'Menambahkan resep Soto Ayam Bening'),
(7, 7,  'Menambahkan resep Mie Goreng Jawa'),
(8, 8,  'Menambahkan resep Rendang Daging Sapi'),
(9, 9,  'Menambahkan resep Gado-Gado Surabaya'),
(10,10, 'Menambahkan resep Pepes Ikan Mas'),
(11,11, 'Menambahkan resep Tempe Mendoan'),
(12,12, 'Menambahkan resep Rawon Surabaya'),
(13,13, 'Menambahkan resep Pisang Goreng Crispy'),
(14,14, 'Menambahkan resep Tumis Kangkung Belacan'),
(15,15, 'Menambahkan resep Kolak Pisang Ubi'),
(1, 2,  'Menambahkan Ayam Bakar ke favorit'),
(2, 1,  'Menambahkan Nasi Goreng ke favorit'),
(3, 4,  'Menambahkan Es Teh ke favorit'),
(4, 5,  'Menambahkan Keripik Pisang ke favorit'),
(5, 6,  'Menambahkan Soto Ayam ke favorit');

-- =====================
-- KOMENTAR & SARAN
-- =====================
INSERT INTO komentar (id_user, id_resep, isi_komentar) VALUES
(2, 1, 'Resep nasi gorengnya mudah diikuti. Saran saya kecapnya bisa dikurangi sedikit kalau tidak suka terlalu manis.'),
(3, 1, 'Saya sudah coba, hasilnya enak. Akan lebih wangi kalau ditambah sedikit minyak wijen.'),
(4, 2, 'Ayam bakarnya terlihat menarik. Tips marinasi semalaman sangat membantu agar bumbu lebih meresap.'),
(5, 3, 'Browniesnya lembut. Saran: tambahkan topping almond supaya teksturnya lebih renyah.'),
(6, 4, 'Es tehnya segar. Untuk rasa yang lebih harum bisa pakai teh melati.'),
(7, 5, 'Keripik pisang cocok untuk camilan. Irisannya sebaiknya dibuat sangat tipis agar renyah merata.'),
(8, 6, 'Soto ayamnya lengkap. Mungkin bisa ditambahkan koya agar rasanya lebih gurih.'),
(9, 7, 'Mie gorengnya praktis untuk makan malam. Saya suka bagian langkahnya yang detail.'),
(10, 8, 'Rendangnya terlihat premium. Saran: masak dengan api kecil lebih lama agar bumbunya lebih pekat.'),
(11, 9, 'Gado-gadonya cocok untuk menu sehat. Saus kacangnya bisa dibuat lebih pedas sesuai selera.');

