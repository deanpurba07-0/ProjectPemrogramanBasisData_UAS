-- --------------------------------------------------------
-- Host:                         127.0.0.1
-- Server version:               8.4.3 - MySQL Community Server - GPL
-- Server OS:                    Win64
-- HeidiSQL Version:             12.8.0.6908
-- --------------------------------------------------------

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET NAMES utf8 */;
/*!50503 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

-- Dumping database structure for uts_pbd_057
CREATE DATABASE IF NOT EXISTS `uts_pbd_057` /*!40100 DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci */;
USE `uts_pbd_057`;

-- --------------------------------------------------------
-- Dumping structure for tables
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS `role` (
	`idrole` INT NOT NULL AUTO_INCREMENT,
	`nama_role` VARCHAR(100) NOT NULL,
	PRIMARY KEY (`idrole`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

CREATE TABLE IF NOT EXISTS `user` (
	`iduser` INT NOT NULL AUTO_INCREMENT,
	`username` VARCHAR(45) NOT NULL,
	`password` VARCHAR(100) NOT NULL,
	`idrole` INT NOT NULL,
	PRIMARY KEY (`iduser`),
	KEY `idrole` (`idrole`),
	CONSTRAINT `user_ibfk_1` FOREIGN KEY (`idrole`) REFERENCES `role` (`idrole`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

CREATE TABLE IF NOT EXISTS `satuan` (
	`idsatuan` INT NOT NULL AUTO_INCREMENT,
	`nama_satuan` VARCHAR(45) NOT NULL,
	`status` TINYINT DEFAULT 1,
	PRIMARY KEY (`idsatuan`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

CREATE TABLE IF NOT EXISTS `vendor` (
	`idvendor` INT NOT NULL AUTO_INCREMENT,
	`nama_vendor` VARCHAR(100) NOT NULL,
	`badan_hukum` CHAR(1) NOT NULL,
	`status` CHAR(1) NOT NULL,
	PRIMARY KEY (`idvendor`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

CREATE TABLE IF NOT EXISTS `barang` (
	`idbarang` INT NOT NULL AUTO_INCREMENT,
	`jenis` CHAR(1) NOT NULL,
	`nama` VARCHAR(45) NOT NULL,
	`idsatuan` INT NOT NULL,
	`status` TINYINT DEFAULT 1,
	`harga` INT NOT NULL,
	`stok` INT NOT NULL DEFAULT 0,
	PRIMARY KEY (`idbarang`),
	KEY `idsatuan` (`idsatuan`),
	CONSTRAINT `barang_ibfk_1` FOREIGN KEY (`idsatuan`) REFERENCES `satuan` (`idsatuan`) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

CREATE TABLE IF NOT EXISTS `margin_penjualan` (
	`idmargin_penjualan` INT NOT NULL AUTO_INCREMENT,
	`created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
	`persen` DOUBLE NOT NULL,
	`status` TINYINT DEFAULT 1,
	`iduser` INT NOT NULL,
	`updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
	PRIMARY KEY (`idmargin_penjualan`),
	KEY `iduser` (`iduser`),
	CONSTRAINT `margin_penjualan_ibfk_1` FOREIGN KEY (`iduser`) REFERENCES `user` (`iduser`) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

CREATE TABLE IF NOT EXISTS `pengadaan` (
	`idpengadaan` BIGINT NOT NULL AUTO_INCREMENT,
	`timestamp` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
	`user_iduser` INT NOT NULL,
	`status` CHAR(1) NOT NULL,
	`vendor_idvendor` INT NOT NULL,
	`subtotal_nilai` INT DEFAULT 0,
	`ppn` INT DEFAULT 0,
	`total_nilai` INT DEFAULT 0,
	PRIMARY KEY (`idpengadaan`),
	KEY `user_iduser` (`user_iduser`),
	KEY `vendor_idvendor` (`vendor_idvendor`),
	CONSTRAINT `pengadaan_ibfk_1` FOREIGN KEY (`user_iduser`) REFERENCES `user` (`iduser`) ON DELETE RESTRICT ON UPDATE CASCADE,
	CONSTRAINT `pengadaan_ibfk_2` FOREIGN KEY (`vendor_idvendor`) REFERENCES `vendor` (`idvendor`) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

CREATE TABLE IF NOT EXISTS `detail_pengadaan` (
	`iddetail_pengadaan` BIGINT NOT NULL AUTO_INCREMENT,
	`harga_satuan` INT NOT NULL,
	`jumlah` INT NOT NULL,
	`sub_total` INT NOT NULL,
	`idbarang` INT NOT NULL,
	`idpengadaan` BIGINT NOT NULL,
	PRIMARY KEY (`iddetail_pengadaan`),
	KEY `idbarang` (`idbarang`),
	KEY `idpengadaan` (`idpengadaan`),
	CONSTRAINT `detail_pengadaan_ibfk_1` FOREIGN KEY (`idbarang`) REFERENCES `barang` (`idbarang`) ON DELETE RESTRICT ON UPDATE CASCADE,
	CONSTRAINT `detail_pengadaan_ibfk_2` FOREIGN KEY (`idpengadaan`) REFERENCES `pengadaan` (`idpengadaan`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

CREATE TABLE IF NOT EXISTS `penerimaan` (
	`idpenerimaan` BIGINT NOT NULL AUTO_INCREMENT,
	`created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
	`status` CHAR(1) NOT NULL,
	`idpengadaan` BIGINT NOT NULL,
	`iduser` INT NOT NULL,
	PRIMARY KEY (`idpenerimaan`),
	KEY `idpengadaan` (`idpengadaan`),
	KEY `iduser` (`iduser`),
	CONSTRAINT `penerimaan_ibfk_1` FOREIGN KEY (`idpengadaan`) REFERENCES `pengadaan` (`idpengadaan`) ON DELETE RESTRICT ON UPDATE CASCADE,
	CONSTRAINT `penerimaan_ibfk_2` FOREIGN KEY (`iduser`) REFERENCES `user` (`iduser`) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

CREATE TABLE IF NOT EXISTS `detail_penerimaan` (
	`iddetail_penerimaan` BIGINT NOT NULL AUTO_INCREMENT,
	`idpenerimaan` BIGINT NOT NULL,
	`barang_idbarang` INT NOT NULL,
	`jumlah_terima` INT NOT NULL,
	`harga_satuan_terima` INT NOT NULL,
	`sub_total_terima` INT NOT NULL,
	PRIMARY KEY (`iddetail_penerimaan`),
	KEY `idpenerimaan` (`idpenerimaan`),
	KEY `barang_idbarang` (`barang_idbarang`),
	CONSTRAINT `detail_penerimaan_ibfk_1` FOREIGN KEY (`idpenerimaan`) REFERENCES `penerimaan` (`idpenerimaan`) ON DELETE CASCADE ON UPDATE CASCADE,
	CONSTRAINT `detail_penerimaan_ibfk_2` FOREIGN KEY (`barang_idbarang`) REFERENCES `barang` (`idbarang`) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

CREATE TABLE IF NOT EXISTS `retur` (
	`idretur` BIGINT NOT NULL AUTO_INCREMENT,
	`created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
	`idpenerimaan` BIGINT NOT NULL,
	`iduser` INT NOT NULL,
	PRIMARY KEY (`idretur`),
	KEY `idpenerimaan` (`idpenerimaan`),
	KEY `iduser` (`iduser`),
	CONSTRAINT `retur_ibfk_1` FOREIGN KEY (`idpenerimaan`) REFERENCES `penerimaan` (`idpenerimaan`) ON DELETE RESTRICT ON UPDATE CASCADE,
	CONSTRAINT `retur_ibfk_2` FOREIGN KEY (`iduser`) REFERENCES `user` (`iduser`) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

CREATE TABLE IF NOT EXISTS `detail_retur` (
	`iddetail_retur` BIGINT NOT NULL AUTO_INCREMENT,
	`jumlah` INT NOT NULL,
	`alasan` VARCHAR(200) NOT NULL,
	`idretur` BIGINT NOT NULL,
	`iddetail_penerimaan` BIGINT NOT NULL,
	PRIMARY KEY (`iddetail_retur`),
	KEY `idretur` (`idretur`),
	KEY `iddetail_penerimaan` (`iddetail_penerimaan`),
	CONSTRAINT `detail_retur_ibfk_1` FOREIGN KEY (`idretur`) REFERENCES `retur` (`idretur`) ON DELETE CASCADE ON UPDATE CASCADE,
	CONSTRAINT `detail_retur_ibfk_2` FOREIGN KEY (`iddetail_penerimaan`) REFERENCES `detail_penerimaan` (`iddetail_penerimaan`) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

CREATE TABLE IF NOT EXISTS `penjualan` (
	`idpenjualan` INT NOT NULL AUTO_INCREMENT,
	`created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
	`subtotal_nilai` INT DEFAULT 0,
	`ppn` INT DEFAULT 0,
	`total_nilai` INT DEFAULT 0,
	`iduser` INT NOT NULL,
	`idmargin_penjualan` INT NOT NULL,
	PRIMARY KEY (`idpenjualan`),
	KEY `iduser` (`iduser`),
	KEY `idmargin_penjualan` (`idmargin_penjualan`),
	CONSTRAINT `penjualan_ibfk_1` FOREIGN KEY (`iduser`) REFERENCES `user` (`iduser`) ON DELETE RESTRICT ON UPDATE CASCADE,
	CONSTRAINT `penjualan_ibfk_2` FOREIGN KEY (`idmargin_penjualan`) REFERENCES `margin_penjualan` (`idmargin_penjualan`) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

CREATE TABLE IF NOT EXISTS `detail_penjualan` (
	`iddetail_penjualan` BIGINT NOT NULL AUTO_INCREMENT,
	`harga_satuan` INT NOT NULL,
	`jumlah` INT NOT NULL,
	`subtotal` INT NOT NULL,
	`penjualan_idpenjualan` INT NOT NULL,
	`idbarang` INT NOT NULL,
	PRIMARY KEY (`iddetail_penjualan`),
	KEY `penjualan_idpenjualan` (`penjualan_idpenjualan`),
	KEY `idbarang` (`idbarang`),
	CONSTRAINT `detail_penjualan_ibfk_1` FOREIGN KEY (`penjualan_idpenjualan`) REFERENCES `penjualan` (`idpenjualan`) ON DELETE CASCADE ON UPDATE CASCADE,
	CONSTRAINT `detail_penjualan_ibfk_2` FOREIGN KEY (`idbarang`) REFERENCES `barang` (`idbarang`) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

CREATE TABLE IF NOT EXISTS `kartu_stok` (
	`idkartu_stok` BIGINT NOT NULL AUTO_INCREMENT,
	`jenis_transaksi` CHAR(1) NOT NULL,
	`masuk` INT NOT NULL DEFAULT 0,
	`keluar` INT NOT NULL DEFAULT 0,
	`stock` INT NOT NULL,
	`created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
	`idtransaksi` INT NOT NULL,
	`idbarang` INT NOT NULL,
	PRIMARY KEY (`idkartu_stok`),
	KEY `idbarang` (`idbarang`),
	CONSTRAINT `kartu_stok_ibfk_1` FOREIGN KEY (`idbarang`) REFERENCES `barang` (`idbarang`) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------
-- Dumping data / seed master tables
-- --------------------------------------------------------
SET FOREIGN_KEY_CHECKS = 0;
TRUNCATE TABLE `barang`;
TRUNCATE TABLE `margin_penjualan`;
TRUNCATE TABLE `vendor`;
TRUNCATE TABLE `satuan`;
TRUNCATE TABLE `user`;
TRUNCATE TABLE `role`;
SET FOREIGN_KEY_CHECKS = 1;

-- Dumping data for table uts_pbd_057.role
INSERT INTO `role` (`idrole`, `nama_role`) VALUES
	(1, 'Super Admin'),
	(2, 'Kasir / Penjualan'),
	(3, 'Manajer Gudang'),
	(4, 'Staff Purchasing'),
	(5, 'Auditor Internal');

-- Dumping data for table uts_pbd_057.user
INSERT INTO `user` (`iduser`, `username`, `password`, `idrole`) VALUES
	(1, 'dean_admin', 'admin123', 1),
	(2, 'budi_kasir', 'kasir123', 2),
	(3, 'siti_gudang', 'gudang123', 3),
	(4, 'purchasing_andi', 'purch123', 4),
	(5, 'auditor_dewi', 'audit123', 5);

-- Dumping data for table uts_pbd_057.satuan
INSERT INTO `satuan` (`idsatuan`, `nama_satuan`, `status`) VALUES
	(1, 'Pcs', 1),
	(2, 'Unit', 1),
	(3, 'Set', 1),
	(4, 'Box', 1),
	(5, 'Buah', 1);

-- Dumping data for table uts_pbd_057.vendor
INSERT INTO `vendor` (`idvendor`, `nama_vendor`, `badan_hukum`, `status`) VALUES
	(1, 'PT Musik Nusantara', 'P', 'A'),
	(2, 'CV Melodi Sejahtera', 'C', 'A'),
	(3, 'UD Harmoni Musik', 'U', 'A'),
	(4, 'PT Suara Indah', 'P', 'A'),
	(5, 'CV Aksesoris Musik Surabaya', 'C', 'A');

-- Dumping data for table uts_pbd_057.margin_penjualan
INSERT INTO `margin_penjualan` (`idmargin_penjualan`, `persen`, `status`, `iduser`) VALUES
	(1, 10.0, 1, 1),
	(2, 12.5, 1, 1),
	(3, 15.0, 1, 1),
	(4, 17.5, 1, 1),
	(5, 20.0, 1, 1);

-- Dumping data for table uts_pbd_057.barang
INSERT INTO `barang` (`idbarang`, `jenis`, `nama`, `idsatuan`, `status`, `harga`, `stok`) VALUES
	(1, 'A', 'Gitar Akustik Yamaha F310', 2, 1, 1250000, 0),
	(2, 'A', 'Kabel Jack Gitar 3 Meter', 1, 1, 75000, 0),
	(3, 'A', 'Drum Stick Vic Firth 5A', 3, 1, 95000, 0),
	(4, 'B', 'Keyboard Casio CT-S200', 2, 1, 1850000, 0),
	(5, 'B', 'Ukulele Soprano Mahogany', 2, 1, 350000, 0);

-- --------------------------------------------------------
-- Dumping structure for views
-- --------------------------------------------------------
DROP VIEW IF EXISTS `v_role`;
CREATE OR REPLACE VIEW `v_role` AS
SELECT
	`idrole`,
	`nama_role`
FROM `role`;

DROP VIEW IF EXISTS `v_user`;
CREATE OR REPLACE VIEW `v_user` AS
SELECT
	`u`.`iduser`,
	`u`.`username`,
	`r`.`nama_role`
FROM `user` AS `u`
JOIN `role` AS `r`
	ON `u`.`idrole` = `r`.`idrole`;

DROP VIEW IF EXISTS `v_satuan`;
CREATE OR REPLACE VIEW `v_satuan` AS
SELECT
	`idsatuan`,
	`nama_satuan`,
	`status`
FROM `satuan`;

DROP VIEW IF EXISTS `v_vendor`;
CREATE OR REPLACE VIEW `v_vendor` AS
SELECT
	`idvendor`,
	`nama_vendor`,
	`badan_hukum`,
	`status`
FROM `vendor`;

DROP VIEW IF EXISTS `v_margin_penjualan`;
CREATE OR REPLACE VIEW `v_margin_penjualan` AS
SELECT
	`idmargin_penjualan`,
	`persen`,
	`status`
FROM `margin_penjualan`;

DROP VIEW IF EXISTS `v_barang`;
CREATE OR REPLACE VIEW `v_barang` AS
SELECT
	`b`.`idbarang`,
	`b`.`jenis`,
	`b`.`nama` AS `nama_barang`,
	`b`.`idsatuan`,
	`s`.`nama_satuan`,
	`b`.`status`,
	`b`.`harga`,
	`b`.`stok`
FROM `barang` AS `b`
LEFT JOIN `satuan` AS `s`
	ON `b`.`idsatuan` = `s`.`idsatuan`;

-- --------------------------------------------------------
-- Dumping structure for functions
-- --------------------------------------------------------
DROP FUNCTION IF EXISTS `fn_hitung_barang`;
DELIMITER //
CREATE FUNCTION `fn_hitung_barang`()
RETURNS int
DETERMINISTIC
READS SQL DATA
BEGIN
	DECLARE total_item INT DEFAULT 0;
	SELECT COUNT(*) INTO total_item FROM `barang`;
	RETURN total_item;
END//
DELIMITER ;

DROP FUNCTION IF EXISTS `hitung_total_pengadaan`;
DELIMITER //
CREATE FUNCTION `hitung_total_pengadaan`()
RETURNS decimal(15,2)
DETERMINISTIC
READS SQL DATA
BEGIN
	DECLARE v_total DECIMAL(15,2) DEFAULT 0;
	SELECT COALESCE(SUM(`total_nilai`), 0)
	INTO v_total
	FROM `pengadaan`;
	RETURN v_total;
END//
DELIMITER ;

DROP FUNCTION IF EXISTS `hitung_total_penjualan`;
DELIMITER //
CREATE FUNCTION `hitung_total_penjualan`()
RETURNS decimal(15,2)
DETERMINISTIC
READS SQL DATA
BEGIN
	DECLARE v_total DECIMAL(15,2) DEFAULT 0;
	SELECT COALESCE(SUM(`total_nilai`), 0)
	INTO v_total
	FROM `penjualan`;
	RETURN v_total;
END//
DELIMITER ;

-- --------------------------------------------------------
-- Dumping structure for procedures
-- --------------------------------------------------------
DROP PROCEDURE IF EXISTS `sp_tambah_barang`;
DELIMITER //
CREATE PROCEDURE `sp_tambah_barang`(
	IN p_jenis VARCHAR(50),
	IN p_nama VARCHAR(100),
	IN p_idsatuan INT,
	IN p_status INT,
	IN p_harga DECIMAL(12,2)
)
BEGIN
	INSERT INTO `barang` (`jenis`, `nama`, `idsatuan`, `status`, `harga`, `stok`)
	VALUES (p_jenis, p_nama, p_idsatuan, p_status, p_harga, 0);
END//
DELIMITER ;

DROP PROCEDURE IF EXISTS `sp_minat_pasar`;
DELIMITER //
CREATE PROCEDURE `sp_minat_pasar`(
	IN p_start_date DATE,
	IN p_end_date DATE
)
BEGIN
	SELECT
		b.idbarang,
		b.nama AS nama_barang,
		COALESCE(SUM(dp.jumlah), 0) AS total_terjual,
		COALESCE(SUM(dp.subtotal), 0) AS total_pendapatan
	FROM `barang` b
	LEFT JOIN `detail_penjualan` dp ON dp.idbarang = b.idbarang
	LEFT JOIN `penjualan` p ON p.idpenjualan = dp.penjualan_idpenjualan
	WHERE (p_start_date IS NULL OR DATE(p.created_at) >= p_start_date)
	  AND (p_end_date IS NULL OR DATE(p.created_at) <= p_end_date)
	GROUP BY b.idbarang, b.nama
	ORDER BY total_terjual DESC;
END//
DELIMITER ;

-- --------------------------------------------------------
-- Dumping structure for triggers
-- --------------------------------------------------------
DROP TRIGGER IF EXISTS `trg_after_insert_detail_penjualan`;
DELIMITER //
CREATE TRIGGER `trg_after_insert_detail_penjualan`
AFTER INSERT ON `detail_penjualan`
FOR EACH ROW
BEGIN
	UPDATE `barang`
	SET `stok` = `stok` - NEW.`jumlah`
	WHERE `idbarang` = NEW.`idbarang`;

	INSERT INTO `kartu_stok` (`jenis_transaksi`, `masuk`, `keluar`, `stock`, `created_at`, `idtransaksi`, `idbarang`)
	SELECT
		'J',
		0,
		NEW.`jumlah`,
		COALESCE(`stok`, 0),
		NOW(),
		NEW.`penjualan_idpenjualan`,
		NEW.`idbarang`
	FROM `barang`
	WHERE `idbarang` = NEW.`idbarang`;
END//
DELIMITER ;

DROP TRIGGER IF EXISTS `trg_after_insert_detail_penjualan_total`;
DELIMITER //
CREATE TRIGGER `trg_after_insert_detail_penjualan_total`
AFTER INSERT ON `detail_penjualan`
FOR EACH ROW
BEGIN
	DECLARE v_subtotal DECIMAL(15,2) DEFAULT 0;
	DECLARE v_ppn DECIMAL(15,2) DEFAULT 0;
	DECLARE v_total DECIMAL(15,2) DEFAULT 0;

	SELECT COALESCE(SUM(`subtotal`), 0)
	INTO v_subtotal
	FROM `detail_penjualan`
	WHERE `penjualan_idpenjualan` = NEW.`penjualan_idpenjualan`;

	SET v_ppn = ROUND(v_subtotal * 0.11);
	SET v_total = v_subtotal + v_ppn;

	UPDATE `penjualan`
	SET `subtotal_nilai` = v_subtotal,
		`ppn` = v_ppn,
		`total_nilai` = v_total
	WHERE `idpenjualan` = NEW.`penjualan_idpenjualan`;
END//
DELIMITER ;

DROP TRIGGER IF EXISTS `trg_after_update_detail_penjualan_total`;
DELIMITER //
CREATE TRIGGER `trg_after_update_detail_penjualan_total`
AFTER UPDATE ON `detail_penjualan`
FOR EACH ROW
BEGIN
	DECLARE v_subtotal DECIMAL(15,2) DEFAULT 0;
	DECLARE v_ppn DECIMAL(15,2) DEFAULT 0;
	DECLARE v_total DECIMAL(15,2) DEFAULT 0;

	SELECT COALESCE(SUM(`subtotal`), 0)
	INTO v_subtotal
	FROM `detail_penjualan`
	WHERE `penjualan_idpenjualan` = NEW.`penjualan_idpenjualan`;

	SET v_ppn = ROUND(v_subtotal * 0.11);
	SET v_total = v_subtotal + v_ppn;

	UPDATE `penjualan`
	SET `subtotal_nilai` = v_subtotal,
		`ppn` = v_ppn,
		`total_nilai` = v_total
	WHERE `idpenjualan` = NEW.`penjualan_idpenjualan`;
END//
DELIMITER ;

DROP TRIGGER IF EXISTS `trg_after_delete_detail_penjualan_total`;
DELIMITER //
CREATE TRIGGER `trg_after_delete_detail_penjualan_total`
AFTER DELETE ON `detail_penjualan`
FOR EACH ROW
BEGIN
	DECLARE v_subtotal DECIMAL(15,2) DEFAULT 0;
	DECLARE v_ppn DECIMAL(15,2) DEFAULT 0;
	DECLARE v_total DECIMAL(15,2) DEFAULT 0;

	SELECT COALESCE(SUM(`subtotal`), 0)
	INTO v_subtotal
	FROM `detail_penjualan`
	WHERE `penjualan_idpenjualan` = OLD.`penjualan_idpenjualan`;

	SET v_ppn = ROUND(v_subtotal * 0.11);
	SET v_total = v_subtotal + v_ppn;

	UPDATE `penjualan`
	SET `subtotal_nilai` = v_subtotal,
		`ppn` = v_ppn,
		`total_nilai` = v_total
	WHERE `idpenjualan` = OLD.`penjualan_idpenjualan`;
END//
DELIMITER ;

/*!40103 SET TIME_ZONE=IFNULL(@OLD_TIME_ZONE, 'system') */;
/*!40101 SET SQL_MODE=IFNULL(@OLD_SQL_MODE, '') */;
/*!40014 SET FOREIGN_KEY_CHECKS=IFNULL(@OLD_FOREIGN_KEY_CHECKS, 1) */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;