/*
 Navicat Premium Dump SQL

 Source Server         : localhost
 Source Server Type    : MySQL
 Source Server Version : 80030 (8.0.30)
 Source Host           : 127.0.0.1:3306
 Source Schema         : kampus_pos

 Target Server Type    : MySQL
 Target Server Version : 80030 (8.0.30)
 File Encoding         : 65001

 Date: 15/01/2026 15:24:59
*/

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

-- ----------------------------
-- Table structure for migrations
-- ----------------------------
DROP TABLE IF EXISTS `migrations`;
CREATE TABLE `migrations`  (
  `id` int UNSIGNED NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE = InnoDB AUTO_INCREMENT = 7 CHARACTER SET = utf8mb4 COLLATE = utf8mb4_unicode_ci ROW_FORMAT = Dynamic;

-- ----------------------------
-- Records of migrations
-- ----------------------------
INSERT INTO `migrations` VALUES (1, '2014_10_12_000000_create_user_table', 1);
INSERT INTO `migrations` VALUES (2, '2019_12_14_000001_create_personal_access_tokens_table', 1);
INSERT INTO `migrations` VALUES (3, '2024_01_01_000001_create_tbl_produk_table', 1);
INSERT INTO `migrations` VALUES (4, '2024_01_01_000003_create_tbl_jual_head_table', 1);
INSERT INTO `migrations` VALUES (5, '2024_01_01_000004_create_tbl_jual_detail_table', 1);
INSERT INTO `migrations` VALUES (6, '2026_01_13_165241_modify_harga_beli_in_tbl_produk_table', 1);

-- ----------------------------
-- Table structure for personal_access_tokens
-- ----------------------------
DROP TABLE IF EXISTS `personal_access_tokens`;
CREATE TABLE `personal_access_tokens`  (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `tokenable_type` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `tokenable_id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(64) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `abilities` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NULL,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `expires_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE,
  UNIQUE INDEX `personal_access_tokens_token_unique`(`token` ASC) USING BTREE,
  INDEX `personal_access_tokens_tokenable_type_tokenable_id_index`(`tokenable_type` ASC, `tokenable_id` ASC) USING BTREE
) ENGINE = InnoDB AUTO_INCREMENT = 1 CHARACTER SET = utf8mb4 COLLATE = utf8mb4_unicode_ci ROW_FORMAT = Dynamic;

-- ----------------------------
-- Records of personal_access_tokens
-- ----------------------------

-- ----------------------------
-- Table structure for tbl_jual_detail
-- ----------------------------
DROP TABLE IF EXISTS `tbl_jual_detail`;
CREATE TABLE `tbl_jual_detail`  (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `no_jual` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NULL DEFAULT NULL,
  `id_produk` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NULL DEFAULT NULL,
  `nama_produk` varchar(128) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NULL DEFAULT NULL,
  `qty` int NOT NULL,
  `harga_jual` int NOT NULL,
  `jml_harga` int NOT NULL,
  PRIMARY KEY (`id`) USING BTREE,
  INDEX `tbl_jual_detail_no_jual_foreign`(`no_jual` ASC) USING BTREE,
  INDEX `tbl_jual_detail_id_produk_foreign`(`id_produk` ASC) USING BTREE,
  CONSTRAINT `tbl_jual_detail_id_produk_foreign` FOREIGN KEY (`id_produk`) REFERENCES `tbl_produk` (`id_produk`) ON DELETE RESTRICT ON UPDATE RESTRICT,
  CONSTRAINT `tbl_jual_detail_no_jual_foreign` FOREIGN KEY (`no_jual`) REFERENCES `tbl_jual_head` (`no_jual`) ON DELETE RESTRICT ON UPDATE RESTRICT
) ENGINE = InnoDB AUTO_INCREMENT = 6 CHARACTER SET = utf8mb4 COLLATE = utf8mb4_unicode_ci ROW_FORMAT = Dynamic;

-- ----------------------------
-- Records of tbl_jual_detail
-- ----------------------------
INSERT INTO `tbl_jual_detail` VALUES (1, 'PJ0001', 'PR0005', 'Keripik Ikan Bilih', 1, 18000, 18000);
INSERT INTO `tbl_jual_detail` VALUES (2, 'PJ0001', 'PR0001', 'Keripik Kembang Goyang', 2, 16000, 32000);
INSERT INTO `tbl_jual_detail` VALUES (3, 'PJ0001', 'PR0004', 'Keripik Jamur', 3, 15000, 45000);
INSERT INTO `tbl_jual_detail` VALUES (4, 'PJ0002', 'PR0005', 'Keripik Ikan Bilih', 1, 18000, 18000);
INSERT INTO `tbl_jual_detail` VALUES (5, 'PJ0002', 'PR0004', 'Keripik Jamur', 5, 15000, 75000);

-- ----------------------------
-- Table structure for tbl_jual_head
-- ----------------------------
DROP TABLE IF EXISTS `tbl_jual_head`;
CREATE TABLE `tbl_jual_head`  (
  `no_jual` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `tgl_jual` date NOT NULL,
  `total` int NOT NULL,
  `keterangan` varchar(128) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NULL DEFAULT NULL,
  `jml_bayar` int NOT NULL,
  `kembali` int NOT NULL,
  `id_user` int NULL DEFAULT NULL,
  PRIMARY KEY (`no_jual`) USING BTREE,
  INDEX `tbl_jual_head_id_user_foreign`(`id_user` ASC) USING BTREE,
  CONSTRAINT `tbl_jual_head_id_user_foreign` FOREIGN KEY (`id_user`) REFERENCES `tbl_user` (`userid`) ON DELETE RESTRICT ON UPDATE RESTRICT
) ENGINE = InnoDB CHARACTER SET = utf8mb4 COLLATE = utf8mb4_unicode_ci ROW_FORMAT = Dynamic;

-- ----------------------------
-- Records of tbl_jual_head
-- ----------------------------
INSERT INTO `tbl_jual_head` VALUES ('PJ0001', '2026-01-15', 95000, NULL, 100000, 5000, 2);
INSERT INTO `tbl_jual_head` VALUES ('PJ0002', '2026-01-15', 93000, NULL, 100000, 7000, 3);

-- ----------------------------
-- Table structure for tbl_produk
-- ----------------------------
DROP TABLE IF EXISTS `tbl_produk`;
CREATE TABLE `tbl_produk`  (
  `id_produk` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `barcode` varchar(25) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NULL DEFAULT NULL,
  `nama_produk` varchar(128) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NULL DEFAULT NULL,
  `harga_beli` int NULL DEFAULT NULL,
  `harga_jual` int NOT NULL,
  `stock` int NOT NULL,
  `satuan` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NULL DEFAULT NULL,
  `stock_min` int NOT NULL,
  `gambar` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NULL DEFAULT NULL,
  PRIMARY KEY (`id_produk`) USING BTREE
) ENGINE = InnoDB CHARACTER SET = utf8mb4 COLLATE = utf8mb4_unicode_ci ROW_FORMAT = Dynamic;

-- ----------------------------
-- Records of tbl_produk
-- ----------------------------
INSERT INTO `tbl_produk` VALUES ('PR0001', NULL, 'Keripik Kembang Goyang', 0, 16000, 98, 'pcs', 10, '20260115151315_6968a19b276ed.jpg');
INSERT INTO `tbl_produk` VALUES ('PR0002', NULL, 'Keripik Jantung Pisang', 0, 10000, 100, 'pcs', 10, '20260115151341_6968a1b5038ea.jpeg');
INSERT INTO `tbl_produk` VALUES ('PR0003', NULL, 'Keripik Lidah Buaya', 0, 12000, 100, 'pcs', 10, '20260115151404_6968a1cc609d3.jpg');
INSERT INTO `tbl_produk` VALUES ('PR0004', NULL, 'Keripik Jamur', 0, 15000, 92, 'pcs', 10, '20260115151425_6968a1e1e5ea4.jpg');
INSERT INTO `tbl_produk` VALUES ('PR0005', NULL, 'Keripik Ikan Bilih', 0, 18000, 98, 'pcs', 10, '20260115151450_6968a1fa98246.jpg');

-- ----------------------------
-- Table structure for tbl_user
-- ----------------------------
DROP TABLE IF EXISTS `tbl_user`;
CREATE TABLE `tbl_user`  (
  `userid` int NOT NULL,
  `username` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NULL DEFAULT NULL,
  `fullname` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NULL DEFAULT NULL,
  `password` varchar(256) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NULL DEFAULT NULL,
  `address` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NULL DEFAULT NULL,
  `level` int NULL DEFAULT NULL,
  `foto` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NULL DEFAULT NULL,
  `nohp` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NULL DEFAULT NULL,
  PRIMARY KEY (`userid`) USING BTREE
) ENGINE = InnoDB CHARACTER SET = utf8mb4 COLLATE = utf8mb4_unicode_ci ROW_FORMAT = Dynamic;

-- ----------------------------
-- Records of tbl_user
-- ----------------------------
INSERT INTO `tbl_user` VALUES (1, 'admin', 'Administrator', '$2y$10$LofdGjqWqCK0DiWD.FmHzeOXUdKs25z1YoleTpwxP9vzx0v2OhPMe', 'Jalan Baru', 1, NULL, NULL);
INSERT INTO `tbl_user` VALUES (2, 'kasir', 'Aditi FR', '$2y$10$.BlJwaP7OUh2r1ytkKF5beuRN3p60/KAeM.MgkjF6qW9Jfpb9R5um', 'Jalan Lama', 0, NULL, NULL);
INSERT INTO `tbl_user` VALUES (3, 'kasir2', 'Ramadhan', '$2y$10$NKJSkcuOLv3XyQhPeKc98uy0fF5sfkIFF9xKfl3/kfw.TxqXiRj8S', '-', 0, NULL, '0899999');

SET FOREIGN_KEY_CHECKS = 1;
