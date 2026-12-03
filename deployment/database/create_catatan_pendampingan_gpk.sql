-- Jalankan satu kali di phpMyAdmin production sebelum mengunggah versi aplikasi ini.
CREATE TABLE `catatan_pendampingan_gpk` (
  `id_catatan_pendampingan_gpk` int unsigned NOT NULL AUTO_INCREMENT,
  `id_siswa` int unsigned NOT NULL,
  `id_gpk` int unsigned NOT NULL,
  `tanggal_catatan` date NOT NULL,
  `catatan` text NOT NULL,
  `tindak_lanjut` text DEFAULT NULL,
  PRIMARY KEY (`id_catatan_pendampingan_gpk`),
  KEY `idx_catatan_gpk_siswa_tanggal` (`id_siswa`, `tanggal_catatan`),
  CONSTRAINT `fk_catatan_gpk_siswa` FOREIGN KEY (`id_siswa`) REFERENCES `siswa` (`id_siswa`) ON DELETE RESTRICT,
  CONSTRAINT `fk_catatan_gpk_pengguna` FOREIGN KEY (`id_gpk`) REFERENCES `pengguna` (`id_pengguna`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
