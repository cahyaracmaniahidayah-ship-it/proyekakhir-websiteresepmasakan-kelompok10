-- Migrasi khusus fitur komentar & saran detail resep
-- Jalankan file ini di database `resepkita` jika muncul error:
-- Table 'resepkita.komentar' doesn't exist

USE resepkita;

CREATE TABLE IF NOT EXISTS komentar (
    id_komentar INT AUTO_INCREMENT PRIMARY KEY,
    id_user INT NOT NULL,
    id_resep INT NOT NULL,
    isi_komentar TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_komentar_user (id_user),
    INDEX idx_komentar_resep (id_resep),
    CONSTRAINT fk_komentar_user
        FOREIGN KEY (id_user) REFERENCES users(id_user)
        ON DELETE CASCADE
        ON UPDATE CASCADE,
    CONSTRAINT fk_komentar_resep
        FOREIGN KEY (id_resep) REFERENCES resep(id_resep)
        ON DELETE CASCADE
        ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO komentar (id_user, id_resep, isi_komentar)
SELECT 2, 1, 'Resepnya mudah diikuti, mungkin bisa ditambahkan tips agar nasi tidak menggumpal.'
WHERE EXISTS (SELECT 1 FROM users WHERE id_user = 2)
  AND EXISTS (SELECT 1 FROM resep WHERE id_resep = 1)
  AND NOT EXISTS (SELECT 1 FROM komentar WHERE id_user = 2 AND id_resep = 1);

INSERT INTO komentar (id_user, id_resep, isi_komentar)
SELECT 3, 1, 'Rasanya enak. Saya coba tambahkan sedikit cabai supaya lebih pedas.'
WHERE EXISTS (SELECT 1 FROM users WHERE id_user = 3)
  AND EXISTS (SELECT 1 FROM resep WHERE id_resep = 1)
  AND NOT EXISTS (SELECT 1 FROM komentar WHERE id_user = 3 AND id_resep = 1);

INSERT INTO komentar (id_user, id_resep, isi_komentar)
SELECT 4, 2, 'Langkahnya sudah jelas, cocok untuk pemula.'
WHERE EXISTS (SELECT 1 FROM users WHERE id_user = 4)
  AND EXISTS (SELECT 1 FROM resep WHERE id_resep = 2)
  AND NOT EXISTS (SELECT 1 FROM komentar WHERE id_user = 4 AND id_resep = 2);
