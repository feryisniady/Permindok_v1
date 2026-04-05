-- DROP existing tables if needed (order matters due to FK constraints)
DROP TABLE IF EXISTS `mcsp_verifikasi`;
DROP TABLE IF EXISTS `mcsp_upload`;
DROP TABLE IF EXISTS `mcsp_dokumen`;
DROP TABLE IF EXISTS `mcsp_penilaian`;
DROP TABLE IF EXISTS `mcsp_indikator`;
DROP TABLE IF EXISTS `mcsp_sasaran`;
DROP TABLE IF EXISTS `mcsp_aspek`;
DROP TABLE IF EXISTS `mcsp_area`;

-- Table: mcsp_area
CREATE TABLE IF NOT EXISTS `mcsp_area` (
    `id_area` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `kode_area` varchar(20) NOT NULL,
    `nama_area` text NOT NULL,
    `tahun` year NOT NULL,
    `urutan` int unsigned NOT NULL DEFAULT '1',
    `status` enum('Aktif','Nonaktif') NOT NULL DEFAULT 'Aktif',
    `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at` datetime DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Table: mcsp_aspek
CREATE TABLE IF NOT EXISTS `mcsp_aspek` (
    `id_aspek` int unsigned NOT NULL AUTO_INCREMENT,
    `id_area` int unsigned NOT NULL,
    `tahun` year DEFAULT NULL,
    `kode_aspek` varchar(20) NOT NULL,
    `nama_aspek` text NOT NULL,
    `urutan` int unsigned NOT NULL DEFAULT '1',
    `status` enum('Aktif','Nonaktif') NOT NULL DEFAULT 'Aktif',
    `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at` datetime DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (`id_area`) REFERENCES `mcsp_area`(`id_area`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Table: mcsp_sasaran
CREATE TABLE IF NOT EXISTS `mcsp_sasaran` (
    `id_sasaran` int unsigned NOT NULL AUTO_INCREMENT,
    `id_aspek` int unsigned NOT NULL,
    `tahun` year DEFAULT NULL,
    `kode_sasaran` varchar(20) NOT NULL,
    `nama_sasaran` text NOT NULL,
    `urutan` int unsigned NOT NULL DEFAULT '1',
    `status` enum('Aktif','Nonaktif') NOT NULL DEFAULT 'Aktif',
    `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at` datetime DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Table: mcsp_indikator
CREATE TABLE IF NOT EXISTS `mcsp_indikator` (
    `id_indikator` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `id_aspek` INT UNSIGNED NOT NULL,
    `id_sasaran` int unsigned NOT NULL,
    `nama_indikator` VARCHAR(200) NOT NULL,
    `tahun` year DEFAULT NULL,
    `kode_indikator` varchar(20) NOT NULL,
    `nama_indikator` text NOT NULL,
    `satuan` varchar(50) DEFAULT NULL,
    `bobot` decimal(5,2) NOT NULL DEFAULT '0.00',
    `target_default` decimal(10,2) DEFAULT NULL,
    `urutan` int unsigned NOT NULL DEFAULT '1',
    `status` enum('Aktif','Nonaktif') NOT NULL DEFAULT 'Aktif',
    `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at` datetime DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (`id_aspek`) REFERENCES `mcsp_aspek`(`id_aspek`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Table: mcsp_penilaian
CREATE TABLE IF NOT EXISTS `mcsp_penilaian` (
    `id_penilaian` BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `id_indikator` INT UNSIGNED NOT NULL,
    `id_sasaran` INT UNSIGNED NOT NULL,
    `nilai` INT DEFAULT NULL,
    `catatan` TEXT,
    `timestamp` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (`id_indikator`) REFERENCES `mcsp_indikator`(`id_indikator`) ON DELETE CASCADE,
    FOREIGN KEY (`id_sasaran`) REFERENCES `mcsp_sasaran`(`id_sasaran`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Table: mcsp_dokumen
CREATE TABLE IF NOT EXISTS `mcsp_dokumen` (
    `id_dokumen` BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `id_penilaian` BIGINT UNSIGNED NOT NULL,
    `nama_dokumen` VARCHAR(150) NOT NULL,
    `file_path` VARCHAR(255) NOT NULL,
    `id_status` TINYINT UNSIGNED NOT NULL DEFAULT 1,
    FOREIGN KEY (`id_penilaian`) REFERENCES `mcsp_penilaian`(`id_penilaian`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Table: mcsp_upload
CREATE TABLE IF NOT EXISTS `mcsp_upload` (
    `id_upload` BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `nama_file` VARCHAR(150) NOT NULL,
    `uploaded_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Table: mcsp_verifikasi
CREATE TABLE IF NOT EXISTS `mcsp_verifikasi` (
    `id_verifikasi` BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `id_dokumen` BIGINT UNSIGNED NOT NULL,
    `status_verifikasi` ENUM('valid', 'tidak_valid', 'revisi') DEFAULT 'valid',
    `verifikator` VARCHAR(100),
    `verified_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (`id_dokumen`) REFERENCES `mcsp_dokumen`(`id_dokumen`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Optional: Session Table (jika digunakan oleh CI)
CREATE TABLE IF NOT EXISTS `ci_sessions` (
    `id` VARCHAR(128) NOT NULL,
    `ip_address` VARCHAR(45) NOT NULL,
    `timestamp` INT(10) UNSIGNED DEFAULT 0 NOT NULL,
    `data` BLOB NOT NULL,
    PRIMARY KEY (`id`),
    KEY `ci_sessions_timestamp` (`timestamp`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
