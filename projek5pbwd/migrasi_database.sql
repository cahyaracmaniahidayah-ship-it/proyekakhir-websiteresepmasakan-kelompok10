USE resepkita;

-- Jalankan file ini untuk database lama tanpa menghapus data.
-- Setelah itu login sebagai admin dan buka migrasi_password.php untuk hash password lama.

ALTER TABLE users MODIFY password VARCHAR(255) NOT NULL;

ALTER TABLE favorit
ADD COLUMN created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP;

ALTER TABLE favorit
ADD UNIQUE KEY unik_favorit_user_resep (id_user, id_resep);

CREATE TABLE IF NOT EXISTS aktivitas (
    id_aktivitas INT AUTO_INCREMENT PRIMARY KEY,
    id_user INT NOT NULL,
    id_resep INT NULL,
    aktivitas VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    FOREIGN KEY (id_user)
        REFERENCES users(id_user)
        ON UPDATE CASCADE
        ON DELETE CASCADE,

    FOREIGN KEY (id_resep)
        REFERENCES resep(id_resep)
        ON UPDATE CASCADE
        ON DELETE SET NULL
);

-- =====================
-- FITUR KOMENTAR & SARAN DETAIL RESEP
-- =====================
CREATE TABLE IF NOT EXISTS komentar (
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

INSERT INTO komentar (id_user, id_resep, isi_komentar)
SELECT 2, 1, 'Resep nasi gorengnya mudah diikuti. Saran saya kecapnya bisa dikurangi sedikit kalau tidak suka terlalu manis.'
WHERE NOT EXISTS (SELECT 1 FROM komentar WHERE id_user = 2 AND id_resep = 1);

INSERT INTO komentar (id_user, id_resep, isi_komentar)
SELECT 3, 1, 'Saya sudah coba, hasilnya enak. Akan lebih wangi kalau ditambah sedikit minyak wijen.'
WHERE NOT EXISTS (SELECT 1 FROM komentar WHERE id_user = 3 AND id_resep = 1);

INSERT INTO komentar (id_user, id_resep, isi_komentar)
SELECT 4, 2, 'Ayam bakarnya terlihat menarik. Tips marinasi semalaman sangat membantu agar bumbu lebih meresap.'
WHERE NOT EXISTS (SELECT 1 FROM komentar WHERE id_user = 4 AND id_resep = 2);
