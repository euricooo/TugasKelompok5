-- SIKBD Database Backup
-- Dibuat: 2026-11-29 19:25:13
SET FOREIGN_KEY_CHECKS=0;

-- Struktur tabel: `audit_findings`
DROP TABLE IF EXISTS `audit_findings`;
CREATE TABLE `audit_findings` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `auditor_id` int(11) DEFAULT NULL,
  `title` varchar(150) NOT NULL,
  `description` text DEFAULT NULL,
  `risk_level` enum('low','medium','high','critical') DEFAULT 'low',
  `status` enum('open','in_progress','resolved') DEFAULT 'open',
  `recommendation` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `auditor_id` (`auditor_id`),
  CONSTRAINT `audit_findings_ibfk_1` FOREIGN KEY (`auditor_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `audit_findings` (`id`, `auditor_id`, `title`, `description`, `risk_level`, `status`, `recommendation`, `created_at`, `updated_at`) VALUES ('5', '13', 'janggal', 'aaaaa', 'critical', 'open', 'aaaaa', '2026-11-30 01:22:17', '2026-11-30 01:22:17');

-- Struktur tabel: `audit_logs`
DROP TABLE IF EXISTS `audit_logs`;
CREATE TABLE `audit_logs` (
  `id` bigint(20) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) DEFAULT NULL,
  `action` varchar(100) NOT NULL,
  `module` varchar(100) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_audit_user` (`user_id`),
  KEY `idx_audit_date` (`created_at`),
  CONSTRAINT `audit_logs_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=111 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('1', '1', 'LOGIN', 'Authentication', 'Pengguna berhasil login', '::1', '2026-11-29 21:20:33');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('2', '1', 'LOGOUT', 'Authentication', 'Pengguna keluar dari sistem', '::1', '2026-11-29 21:28:04');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('3', '1', 'LOGIN', 'Authentication', 'Pengguna berhasil login', '::1', '2026-11-29 21:28:33');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('4', '1', 'LOGOUT', 'Authentication', 'Pengguna keluar dari sistem', '::1', '2026-11-29 21:36:16');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('5', '1', 'LOGIN', 'Authentication', 'Pengguna berhasil login', '::1', '2026-11-29 21:37:05');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('6', '1', 'LOGOUT', 'Authentication', 'Pengguna keluar dari sistem', '::1', '2026-11-29 21:48:53');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('7', NULL, 'LOGIN', 'Authentication', 'Pengguna berhasil login', '::1', '2026-11-29 21:49:11');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('8', NULL, 'LOGOUT', 'Authentication', 'Pengguna keluar dari sistem', '::1', '2026-11-29 21:49:26');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('9', '1', 'LOGIN', 'Authentication', 'Pengguna berhasil login', '::1', '2026-11-29 21:49:45');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('10', '1', 'LOGOUT', 'Authentication', 'Pengguna keluar dari sistem', '::1', '2026-11-29 21:50:03');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('11', '1', 'LOGIN', 'Authentication', 'Pengguna berhasil login', '::1', '2026-11-29 21:50:42');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('12', '1', 'LOGOUT', 'Authentication', 'Pengguna keluar dari sistem', '::1', '2026-11-29 21:51:31');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('13', NULL, 'LOGIN', 'Authentication', 'Pengguna berhasil login', '::1', '2026-11-29 21:51:44');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('14', NULL, 'LOGOUT', 'Authentication', 'Pengguna keluar dari sistem', '::1', '2026-11-29 21:51:58');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('15', '1', 'LOGIN', 'Authentication', 'Pengguna berhasil login', '::1', '2026-11-29 21:52:11');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('16', '1', 'LOGOUT', 'Authentication', 'Pengguna keluar dari sistem', '::1', '2026-11-29 21:53:27');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('17', NULL, 'LOGIN', 'Authentication', 'Pengguna berhasil login', '::1', '2026-11-29 21:53:56');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('18', NULL, 'LOGOUT', 'Authentication', 'Pengguna keluar dari sistem', '::1', '2026-11-29 21:54:09');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('19', '1', 'LOGIN', 'Authentication', 'Pengguna berhasil login', '::1', '2026-11-29 21:54:19');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('20', '1', 'CREATE', 'Audit Findings', 'Menambahkan temuan audit: hak akses pengguna', '::1', '2026-11-29 22:44:48');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('21', '1', 'UPDATE', 'Audit Findings', 'Memperbarui temuan audit: hak akses pengguna', '::1', '2026-11-29 22:45:19');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('22', '1', 'DELETE', 'Audit Findings', 'Menghapus temuan audit: hak akses pengguna', '::1', '2026-11-29 22:45:27');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('23', '1', 'LOGOUT', 'Authentication', 'Pengguna keluar dari sistem', '::1', '2026-11-29 22:53:45');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('24', NULL, 'LOGIN', 'Authentication', 'Pengguna berhasil login', '::1', '2026-11-29 22:53:59');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('25', NULL, 'LOGOUT', 'Authentication', 'Pengguna keluar dari sistem', '::1', '2026-11-29 22:57:37');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('26', '1', 'LOGIN', 'Authentication', 'Pengguna berhasil login', '::1', '2026-11-29 22:58:02');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('27', '1', 'LOGOUT', 'Authentication', 'Pengguna keluar dari sistem', '::1', '2026-11-29 22:58:08');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('28', '1', 'LOGIN', 'Authentication', 'Pengguna berhasil login', '::1', '2026-11-29 22:58:34');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('29', '1', 'LOGOUT', 'Authentication', 'Pengguna keluar dari sistem', '::1', '2026-11-29 22:59:41');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('30', NULL, 'LOGIN', 'Authentication', 'Pengguna berhasil login', '::1', '2026-11-29 22:59:48');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('31', NULL, 'LOGOUT', 'Authentication', 'Pengguna keluar dari sistem', '::1', '2026-11-29 22:59:52');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('32', '1', 'LOGIN', 'Authentication', 'Pengguna berhasil login', '::1', '2026-11-29 23:00:00');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('33', '1', 'LOGOUT', 'Authentication', 'Pengguna keluar dari sistem', '::1', '2026-11-29 23:00:43');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('34', NULL, 'LOGIN', 'Authentication', 'Pengguna berhasil login', '::1', '2026-11-29 23:00:50');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('35', NULL, 'LOGOUT', 'Authentication', 'Pengguna keluar dari sistem', '::1', '2026-11-29 23:01:55');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('36', NULL, 'LOGIN', 'Authentication', 'Pengguna berhasil login', '::1', '2026-11-29 23:02:57');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('37', NULL, 'CREATE', 'Audit Findings', 'Menambahkan temuan audit: adg', '::1', '2026-11-29 23:04:32');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('38', NULL, 'LOGOUT', 'Authentication', 'Pengguna keluar dari sistem', '::1', '2026-11-29 23:06:26');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('39', NULL, 'LOGIN', 'Authentication', 'Pengguna berhasil login', '::1', '2026-11-29 23:06:32');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('40', NULL, 'CREATE', 'Security Incidents', 'Melaporkan insiden keamanan: saya aneh', '::1', '2026-11-29 23:07:01');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('41', NULL, 'UPDATE', 'Account', 'Pengguna mengubah password akun sendiri.', '::1', '2026-11-29 23:11:03');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('42', NULL, 'LOGOUT', 'Authentication', 'Pengguna keluar dari sistem', '::1', '2026-11-29 23:11:10');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('43', NULL, 'LOGIN', 'Authentication', 'Pengguna berhasil login', '::1', '2026-11-29 23:11:19');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('44', NULL, 'LOGOUT', 'Authentication', 'Pengguna keluar dari sistem', '::1', '2026-11-29 23:11:30');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('45', '1', 'LOGIN', 'Authentication', 'Pengguna berhasil login', '::1', '2026-11-29 23:11:50');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('46', '1', 'CREATE', 'USERS', 'Administrator menambahkan akun pengguna ID 11', '::1', '2026-11-29 23:41:10');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('47', '1', 'UPDATE', 'USERS', 'Administrator memperbarui akun pengguna ID 11', '::1', '2026-11-29 23:41:17');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('48', '1', 'UPDATE', 'USERS', 'Administrator memperbarui akun pengguna ID 11', '::1', '2026-11-29 23:41:25');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('49', '1', 'CREATE', 'USERS', 'Administrator menambahkan akun pengguna ID 12', '::1', '2026-11-29 23:43:13');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('50', '1', 'UPDATE', 'USERS', 'Administrator memperbarui akun pengguna ID 12', '::1', '2026-11-29 23:43:20');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('51', '1', 'DELETE', 'USERS', 'Administrator menghapus akun qwerty', '::1', '2026-11-29 23:43:23');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('52', '1', 'CREATE', 'EMPLOYEES', 'Administrator menambahkan karyawan EMP-001', '::1', '2026-11-29 23:43:50');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('53', '1', 'UPDATE', 'EMPLOYEES', 'Administrator memperbarui data karyawan EMP-001', '::1', '2026-11-29 23:44:00');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('54', '1', 'DELETE', 'EMPLOYEES', 'Administrator menghapus data karyawan EMP-001', '::1', '2026-11-29 23:44:04');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('55', '1', 'DELETE', 'CUSTOMERS', 'Administrator menghapus pelanggan FFRF', '::1', '2026-11-29 23:44:10');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('56', '1', 'CREATE', 'CUSTOMERS', 'Administrator menambahkan pelanggan CUS-001', '::1', '2026-11-29 23:44:31');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('57', '1', 'UPDATE', 'CUSTOMERS', 'Administrator memperbarui pelanggan CUS-001', '::1', '2026-11-29 23:44:38');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('58', '1', 'DELETE', 'CUSTOMERS', 'Administrator menghapus pelanggan CUS-001', '::1', '2026-11-29 23:44:43');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('59', '1', 'DELETE', 'SECURITY_INCIDENTS', 'Administrator menghapus laporan insiden: fefe', '::1', '2026-11-29 23:44:46');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('60', '1', 'DELETE', 'SECURITY_INCIDENTS', 'Administrator menghapus laporan insiden: saya fef', '::1', '2026-11-29 23:44:48');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('61', '1', 'CREATE', 'SECURITY_INCIDENTS', 'Insiden keamanan baru dilaporkan dengan ID 5', '::1', '2026-11-29 23:45:00');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('62', '1', 'UPDATE', 'SECURITY_INCIDENTS', 'Administrator memperbarui penanganan insiden ID 5 menjadi open', '::1', '2026-11-29 23:45:06');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('63', '1', 'UPDATE', 'SECURITY_INCIDENTS', 'Administrator memperbarui penanganan insiden ID 5 menjadi investigating', '::1', '2026-11-29 23:45:15');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('64', '1', 'UPDATE', 'SECURITY_INCIDENTS', 'Administrator memperbarui penanganan insiden ID 5 menjadi resolved', '::1', '2026-11-29 23:45:21');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('65', '1', 'UPDATE', 'SECURITY_INCIDENTS', 'Administrator memperbarui penanganan insiden ID 5 menjadi closed', '::1', '2026-11-29 23:45:28');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('66', '1', 'DELETE', 'SECURITY_INCIDENTS', 'Administrator menghapus laporan insiden: errererererer', '::1', '2026-11-29 23:45:32');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('67', '1', 'DELETE', 'Audit Findings', 'Menghapus temuan audit: adg', '::1', '2026-11-29 23:46:32');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('68', '1', 'CREATE', 'Audit Findings', 'Menambahkan temuan audit: rwrwerr', '::1', '2026-11-29 23:51:16');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('69', '1', 'UPDATE', 'Audit Findings', 'Memperbarui temuan audit: qwerty', '::1', '2026-11-29 23:51:24');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('70', '1', 'DELETE', 'Audit Findings', 'Menghapus temuan audit: qwerty', '::1', '2026-11-29 23:51:36');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('71', '1', 'CREATE', 'USERS', 'Administrator menambahkan akun pengguna ID 13', '::1', '2026-11-29 23:52:18');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('72', '1', 'LOGOUT', 'Authentication', 'Pengguna keluar dari sistem', '::1', '2026-11-29 23:52:20');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('73', '13', 'LOGIN', 'Authentication', 'Pengguna berhasil login', '::1', '2026-11-29 23:52:28');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('74', '13', 'LOGOUT', 'Authentication', 'Pengguna keluar dari sistem', '::1', '2026-11-29 23:52:39');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('75', '1', 'LOGIN', 'Authentication', 'Pengguna berhasil login', '::1', '2026-11-29 23:52:47');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('76', '1', 'CREATE', 'USERS', 'Administrator menambahkan akun pengguna ID 14', '::1', '2026-11-29 23:53:19');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('77', '1', 'CREATE', 'BACKUPS', 'Membuat backup database: sikbd_backup_20261129_180815_efd2d1.sql', '::1', '2026-11-30 00:08:15');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('78', '1', 'DELETE', 'BACKUPS', 'Menghapus backup: sikbd_backup_20261129_180815_efd2d1.sql', '::1', '2026-11-30 00:09:17');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('79', '1', 'CREATE', 'EMPLOYEES', 'Administrator menambahkan karyawan EMP-001', '::1', '2026-11-30 00:32:38');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('80', '1', 'UPDATE', 'EMPLOYEES', 'Administrator memperbarui data karyawan EMP-001', '::1', '2026-11-30 00:32:49');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('81', '1', 'LOGOUT', 'Authentication', 'Pengguna keluar dari sistem', '::1', '2026-11-30 01:12:36');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('82', '1', 'LOGIN', 'Authentication', 'Pengguna berhasil login', '::1', '2026-11-30 01:12:48');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('83', '1', 'LOGOUT', 'Authentication', 'Pengguna keluar dari sistem', '::1', '2026-11-30 01:13:03');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('84', '13', 'LOGIN', 'Authentication', 'Pengguna berhasil login', '::1', '2026-11-30 01:13:11');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('85', '13', 'LOGOUT', 'Authentication', 'Pengguna keluar dari sistem', '::1', '2026-11-30 01:13:17');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('86', '14', 'LOGIN', 'Authentication', 'Pengguna berhasil login', '::1', '2026-11-30 01:13:25');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('87', '14', 'LOGOUT', 'Authentication', 'Pengguna keluar dari sistem', '::1', '2026-11-30 01:13:34');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('88', '1', 'LOGIN', 'Authentication', 'Pengguna berhasil login', '::1', '2026-11-30 01:15:16');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('89', '1', 'CREATE', 'USERS', 'Administrator menambahkan akun pengguna ID 15', '::1', '2026-11-30 01:15:51');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('90', '1', 'UPDATE', 'USERS', 'Administrator memperbarui akun pengguna ID 15', '::1', '2026-11-30 01:16:02');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('91', '1', 'DELETE', 'USERS', 'Administrator menghapus akun arsil', '::1', '2026-11-30 01:16:10');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('92', '1', 'CREATE', 'EMPLOYEES', 'Administrator menambahkan karyawan EMP-002', '::1', '2026-11-30 01:16:42');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('93', '1', 'UPDATE', 'EMPLOYEES', 'Administrator memperbarui data karyawan EMP-002', '::1', '2026-11-30 01:16:53');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('94', '1', 'CREATE', 'SECURITY_INCIDENTS', 'Insiden keamanan baru dilaporkan dengan ID 6', '::1', '2026-11-30 01:17:30');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('95', '1', 'UPDATE', 'SECURITY_INCIDENTS', 'Administrator memperbarui penanganan insiden ID 6 menjadi investigating', '::1', '2026-11-30 01:17:41');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('96', '1', 'UPDATE', 'SECURITY_INCIDENTS', 'Administrator memperbarui penanganan insiden ID 6 menjadi resolved', '::1', '2026-11-30 01:18:02');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('97', '1', 'UPDATE', 'SECURITY_INCIDENTS', 'Administrator memperbarui penanganan insiden ID 6 menjadi closed', '::1', '2026-11-30 01:18:07');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('98', '1', 'CREATE', 'Audit Findings', 'Menambahkan temuan audit: hak akese', '::1', '2026-11-30 01:18:44');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('99', '1', 'UPDATE', 'Audit Findings', 'Memperbarui temuan audit: annnnnn', '::1', '2026-11-30 01:19:02');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('100', '1', 'DELETE', 'Audit Findings', 'Menghapus temuan audit: annnnnn', '::1', '2026-11-30 01:19:05');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('101', '1', 'CREATE', 'BACKUPS', 'Membuat backup database: sikbd_backup_20261129_192003_338d5f.sql', '::1', '2026-11-30 01:20:03');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('102', '1', 'DELETE', 'BACKUPS', 'Menghapus backup: sikbd_backup_20261129_192003_338d5f.sql', '::1', '2026-11-30 01:20:21');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('103', '1', 'LOGOUT', 'Authentication', 'Pengguna keluar dari sistem', '::1', '2026-11-30 01:21:58');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('104', '13', 'LOGIN', 'Authentication', 'Pengguna berhasil login', '::1', '2026-11-30 01:22:04');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('105', '13', 'CREATE', 'Audit Findings', 'Menambahkan temuan audit: janggal', '::1', '2026-11-30 01:22:17');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('106', '13', 'LOGOUT', 'Authentication', 'Pengguna keluar dari sistem', '::1', '2026-11-30 01:22:24');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('107', '14', 'LOGIN', 'Authentication', 'Pengguna berhasil login', '::1', '2026-11-30 01:22:33');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('108', '14', 'CREATE', 'Security Incidents', 'Melaporkan insiden keamanan: asikkkkkk', '::1', '2026-11-30 01:22:50');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('109', '14', 'LOGOUT', 'Authentication', 'Pengguna keluar dari sistem', '::1', '2026-11-30 01:22:53');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('110', '1', 'LOGIN', 'Authentication', 'Pengguna berhasil login', '::1', '2026-11-30 01:23:18');

-- Struktur tabel: `backups`
DROP TABLE IF EXISTS `backups`;
CREATE TABLE `backups` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `created_by` int(11) DEFAULT NULL,
  `filename` varchar(255) NOT NULL,
  `file_size` bigint(20) DEFAULT 0,
  `backup_type` enum('full','partial') DEFAULT 'full',
  `status` enum('success','failed') DEFAULT 'success',
  `notes` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `created_by` (`created_by`),
  CONSTRAINT `backups_ibfk_1` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


-- Struktur tabel: `customers`
DROP TABLE IF EXISTS `customers`;
CREATE TABLE `customers` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `customer_code` varchar(30) NOT NULL,
  `name` varchar(120) NOT NULL,
  `email` varchar(120) DEFAULT NULL,
  `phone` varchar(25) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `status` enum('active','inactive') DEFAULT 'active',
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `customer_code` (`customer_code`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


-- Struktur tabel: `employees`
DROP TABLE IF EXISTS `employees`;
CREATE TABLE `employees` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) DEFAULT NULL,
  `employee_code` varchar(30) NOT NULL,
  `name` varchar(120) NOT NULL,
  `department` varchar(100) DEFAULT NULL,
  `position` varchar(100) DEFAULT NULL,
  `phone` varchar(25) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `employee_code` (`employee_code`),
  UNIQUE KEY `user_id` (`user_id`),
  CONSTRAINT `employees_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `employees` (`id`, `user_id`, `employee_code`, `name`, `department`, `position`, `phone`, `address`, `created_at`) VALUES ('4', NULL, 'EMP-001', 'fais muhamad', 'teknologi', 'staf', '0873737336', 'bandung', '2026-11-30 00:32:38');
INSERT INTO `employees` (`id`, `user_id`, `employee_code`, `name`, `department`, `position`, `phone`, `address`, `created_at`) VALUES ('5', NULL, 'EMP-002', 'syalwi', 'seni', 'spv', '42432443', 'sonoan', '2026-11-30 01:16:42');

-- Struktur tabel: `login_attempts`
DROP TABLE IF EXISTS `login_attempts`;
CREATE TABLE `login_attempts` (
  `id` bigint(20) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) DEFAULT NULL,
  `username` varchar(50) NOT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `status` enum('success','failed','blocked') NOT NULL,
  `attempted_at` timestamp NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_login_username` (`username`),
  KEY `idx_login_date` (`attempted_at`),
  KEY `user_id` (`user_id`),
  CONSTRAINT `login_attempts_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=36 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `login_attempts` (`id`, `user_id`, `username`, `ip_address`, `status`, `attempted_at`) VALUES ('1', '1', 'elricodaru@gmail.com', '::1', 'success', '2026-11-29 21:20:33');
INSERT INTO `login_attempts` (`id`, `user_id`, `username`, `ip_address`, `status`, `attempted_at`) VALUES ('2', NULL, 'eurico', '::1', 'failed', '2026-11-29 21:28:19');
INSERT INTO `login_attempts` (`id`, `user_id`, `username`, `ip_address`, `status`, `attempted_at`) VALUES ('3', '1', 'elricodaru@gmail.com', '::1', 'success', '2026-11-29 21:28:33');
INSERT INTO `login_attempts` (`id`, `user_id`, `username`, `ip_address`, `status`, `attempted_at`) VALUES ('4', '1', 'elricodaru@gmail.com', '::1', 'success', '2026-11-29 21:37:05');
INSERT INTO `login_attempts` (`id`, `user_id`, `username`, `ip_address`, `status`, `attempted_at`) VALUES ('5', NULL, 'faismuhamad@gmail.com', '::1', 'success', '2026-11-29 21:49:11');
INSERT INTO `login_attempts` (`id`, `user_id`, `username`, `ip_address`, `status`, `attempted_at`) VALUES ('6', '1', 'elricodaru@gmail.com', '::1', 'success', '2026-11-29 21:49:45');
INSERT INTO `login_attempts` (`id`, `user_id`, `username`, `ip_address`, `status`, `attempted_at`) VALUES ('7', NULL, 'faismuhamad@gmail.com', '::1', 'failed', '2026-11-29 21:50:25');
INSERT INTO `login_attempts` (`id`, `user_id`, `username`, `ip_address`, `status`, `attempted_at`) VALUES ('8', '1', 'elricodaru@gmail.com', '::1', 'success', '2026-11-29 21:50:42');
INSERT INTO `login_attempts` (`id`, `user_id`, `username`, `ip_address`, `status`, `attempted_at`) VALUES ('9', NULL, 'faismuhamad@gmail.com', '::1', 'success', '2026-11-29 21:51:44');
INSERT INTO `login_attempts` (`id`, `user_id`, `username`, `ip_address`, `status`, `attempted_at`) VALUES ('10', '1', 'elricodaru@gmail.com', '::1', 'success', '2026-11-29 21:52:11');
INSERT INTO `login_attempts` (`id`, `user_id`, `username`, `ip_address`, `status`, `attempted_at`) VALUES ('11', NULL, 'ubed@gmail.com', '::1', 'success', '2026-11-29 21:53:56');
INSERT INTO `login_attempts` (`id`, `user_id`, `username`, `ip_address`, `status`, `attempted_at`) VALUES ('12', '1', 'elricodaru@gmail.com', '::1', 'success', '2026-11-29 21:54:19');
INSERT INTO `login_attempts` (`id`, `user_id`, `username`, `ip_address`, `status`, `attempted_at`) VALUES ('13', NULL, 'ubedilah', '::1', 'success', '2026-11-29 22:53:59');
INSERT INTO `login_attempts` (`id`, `user_id`, `username`, `ip_address`, `status`, `attempted_at`) VALUES ('14', '1', 'elricodaru@gmail.com', '::1', 'success', '2026-11-29 22:58:02');
INSERT INTO `login_attempts` (`id`, `user_id`, `username`, `ip_address`, `status`, `attempted_at`) VALUES ('15', '1', 'elricodaru@gmail.com', '::1', 'failed', '2026-11-29 22:58:22');
INSERT INTO `login_attempts` (`id`, `user_id`, `username`, `ip_address`, `status`, `attempted_at`) VALUES ('16', '1', 'elricodaru@gmail.com', '::1', 'success', '2026-11-29 22:58:34');
INSERT INTO `login_attempts` (`id`, `user_id`, `username`, `ip_address`, `status`, `attempted_at`) VALUES ('17', NULL, 'fais', '::1', 'success', '2026-11-29 22:59:48');
INSERT INTO `login_attempts` (`id`, `user_id`, `username`, `ip_address`, `status`, `attempted_at`) VALUES ('18', '1', 'elricodaru@gmail.com', '::1', 'success', '2026-11-29 23:00:00');
INSERT INTO `login_attempts` (`id`, `user_id`, `username`, `ip_address`, `status`, `attempted_at`) VALUES ('19', NULL, 'ubed', '::1', 'success', '2026-11-29 23:00:50');
INSERT INTO `login_attempts` (`id`, `user_id`, `username`, `ip_address`, `status`, `attempted_at`) VALUES ('20', NULL, 'fais', '::1', 'success', '2026-11-29 23:02:57');
INSERT INTO `login_attempts` (`id`, `user_id`, `username`, `ip_address`, `status`, `attempted_at`) VALUES ('21', NULL, 'ubed', '::1', 'success', '2026-11-29 23:06:32');
INSERT INTO `login_attempts` (`id`, `user_id`, `username`, `ip_address`, `status`, `attempted_at`) VALUES ('22', NULL, 'ubed', '::1', 'success', '2026-11-29 23:11:19');
INSERT INTO `login_attempts` (`id`, `user_id`, `username`, `ip_address`, `status`, `attempted_at`) VALUES ('23', '1', 'elricodaru@gmail.com', '::1', 'success', '2026-11-29 23:11:50');
INSERT INTO `login_attempts` (`id`, `user_id`, `username`, `ip_address`, `status`, `attempted_at`) VALUES ('24', '13', 'fais', '::1', 'success', '2026-11-29 23:52:28');
INSERT INTO `login_attempts` (`id`, `user_id`, `username`, `ip_address`, `status`, `attempted_at`) VALUES ('25', '1', 'elricodaru@gmail.com', '::1', 'success', '2026-11-29 23:52:47');
INSERT INTO `login_attempts` (`id`, `user_id`, `username`, `ip_address`, `status`, `attempted_at`) VALUES ('26', '1', 'elricodaru@gmail.com', '::1', 'success', '2026-11-30 01:12:48');
INSERT INTO `login_attempts` (`id`, `user_id`, `username`, `ip_address`, `status`, `attempted_at`) VALUES ('27', '13', 'fais', '::1', 'success', '2026-11-30 01:13:11');
INSERT INTO `login_attempts` (`id`, `user_id`, `username`, `ip_address`, `status`, `attempted_at`) VALUES ('28', '14', 'ubed', '::1', 'success', '2026-11-30 01:13:25');
INSERT INTO `login_attempts` (`id`, `user_id`, `username`, `ip_address`, `status`, `attempted_at`) VALUES ('29', '1', 'elricodaru@gmail.com', '::1', 'failed', '2026-11-30 01:13:42');
INSERT INTO `login_attempts` (`id`, `user_id`, `username`, `ip_address`, `status`, `attempted_at`) VALUES ('30', NULL, 'eurico', '::1', 'failed', '2026-11-30 01:15:04');
INSERT INTO `login_attempts` (`id`, `user_id`, `username`, `ip_address`, `status`, `attempted_at`) VALUES ('31', '1', 'elricodaru@gmail.com', '::1', 'success', '2026-11-30 01:15:16');
INSERT INTO `login_attempts` (`id`, `user_id`, `username`, `ip_address`, `status`, `attempted_at`) VALUES ('32', '13', 'fais', '::1', 'success', '2026-11-30 01:22:04');
INSERT INTO `login_attempts` (`id`, `user_id`, `username`, `ip_address`, `status`, `attempted_at`) VALUES ('33', '14', 'ubed', '::1', 'success', '2026-11-30 01:22:33');
INSERT INTO `login_attempts` (`id`, `user_id`, `username`, `ip_address`, `status`, `attempted_at`) VALUES ('34', '1', 'elricodaru@gmail.com', '::1', 'failed', '2026-11-30 01:23:03');
INSERT INTO `login_attempts` (`id`, `user_id`, `username`, `ip_address`, `status`, `attempted_at`) VALUES ('35', '1', 'elricodaru@gmail.com', '::1', 'success', '2026-11-30 01:23:18');

-- Struktur tabel: `permissions`
DROP TABLE IF EXISTS `permissions`;
CREATE TABLE `permissions` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `permission_key` varchar(100) NOT NULL,
  `description` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `permission_key` (`permission_key`)
) ENGINE=InnoDB AUTO_INCREMENT=42 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `permissions` (`id`, `permission_key`, `description`) VALUES ('1', 'dashboard.view', 'Melihat dashboard');
INSERT INTO `permissions` (`id`, `permission_key`, `description`) VALUES ('2', 'users.view', 'Melihat data pengguna');
INSERT INTO `permissions` (`id`, `permission_key`, `description`) VALUES ('3', 'users.create', 'Menambahkan pengguna');
INSERT INTO `permissions` (`id`, `permission_key`, `description`) VALUES ('4', 'users.update', 'Mengubah data pengguna');
INSERT INTO `permissions` (`id`, `permission_key`, `description`) VALUES ('5', 'users.delete', 'Menghapus pengguna');
INSERT INTO `permissions` (`id`, `permission_key`, `description`) VALUES ('6', 'employees.view', 'Melihat data karyawan');
INSERT INTO `permissions` (`id`, `permission_key`, `description`) VALUES ('7', 'employees.create', 'Menambahkan data karyawan');
INSERT INTO `permissions` (`id`, `permission_key`, `description`) VALUES ('8', 'employees.update', 'Mengubah data karyawan');
INSERT INTO `permissions` (`id`, `permission_key`, `description`) VALUES ('9', 'employees.delete', 'Menghapus data karyawan');
INSERT INTO `permissions` (`id`, `permission_key`, `description`) VALUES ('10', 'customers.view', 'Melihat data pelanggan');
INSERT INTO `permissions` (`id`, `permission_key`, `description`) VALUES ('11', 'customers.create', 'Menambahkan data pelanggan');
INSERT INTO `permissions` (`id`, `permission_key`, `description`) VALUES ('12', 'customers.update', 'Mengubah data pelanggan');
INSERT INTO `permissions` (`id`, `permission_key`, `description`) VALUES ('13', 'customers.delete', 'Menghapus data pelanggan');
INSERT INTO `permissions` (`id`, `permission_key`, `description`) VALUES ('14', 'incidents.view', 'Melihat insiden keamanan');
INSERT INTO `permissions` (`id`, `permission_key`, `description`) VALUES ('15', 'incidents.create', 'Melaporkan insiden keamanan');
INSERT INTO `permissions` (`id`, `permission_key`, `description`) VALUES ('16', 'incidents.update', 'Mengubah insiden keamanan');
INSERT INTO `permissions` (`id`, `permission_key`, `description`) VALUES ('17', 'incidents.delete', 'Menghapus insiden keamanan');
INSERT INTO `permissions` (`id`, `permission_key`, `description`) VALUES ('18', 'audit_logs.view', 'Melihat log aktivitas sistem');
INSERT INTO `permissions` (`id`, `permission_key`, `description`) VALUES ('19', 'audit_findings.view', 'Melihat temuan audit');
INSERT INTO `permissions` (`id`, `permission_key`, `description`) VALUES ('20', 'audit_findings.create', 'Menambahkan temuan audit');
INSERT INTO `permissions` (`id`, `permission_key`, `description`) VALUES ('21', 'audit_findings.update', 'Mengubah temuan audit');
INSERT INTO `permissions` (`id`, `permission_key`, `description`) VALUES ('22', 'audit_findings.delete', 'Menghapus temuan audit');
INSERT INTO `permissions` (`id`, `permission_key`, `description`) VALUES ('23', 'backups.view', 'Melihat data backup');
INSERT INTO `permissions` (`id`, `permission_key`, `description`) VALUES ('24', 'backups.create', 'Membuat backup database');
INSERT INTO `permissions` (`id`, `permission_key`, `description`) VALUES ('25', 'backups.restore', 'Memulihkan backup database');
INSERT INTO `permissions` (`id`, `permission_key`, `description`) VALUES ('26', 'reports.view', 'Melihat laporan');
INSERT INTO `permissions` (`id`, `permission_key`, `description`) VALUES ('27', 'reports.export', 'Mengekspor laporan');
INSERT INTO `permissions` (`id`, `permission_key`, `description`) VALUES ('28', 'backups.delete', 'Menghapus file backup database');

-- Struktur tabel: `role_permissions`
DROP TABLE IF EXISTS `role_permissions`;
CREATE TABLE `role_permissions` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `role_id` int(11) NOT NULL,
  `permission_id` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `unique_role_permission` (`role_id`,`permission_id`),
  KEY `permission_id` (`permission_id`),
  CONSTRAINT `role_permissions_ibfk_1` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`),
  CONSTRAINT `role_permissions_ibfk_2` FOREIGN KEY (`permission_id`) REFERENCES `permissions` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=44 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `role_permissions` (`id`, `role_id`, `permission_id`) VALUES ('13', '1', '1');
INSERT INTO `role_permissions` (`id`, `role_id`, `permission_id`) VALUES ('27', '1', '2');
INSERT INTO `role_permissions` (`id`, `role_id`, `permission_id`) VALUES ('24', '1', '3');
INSERT INTO `role_permissions` (`id`, `role_id`, `permission_id`) VALUES ('26', '1', '4');
INSERT INTO `role_permissions` (`id`, `role_id`, `permission_id`) VALUES ('25', '1', '5');
INSERT INTO `role_permissions` (`id`, `role_id`, `permission_id`) VALUES ('17', '1', '6');
INSERT INTO `role_permissions` (`id`, `role_id`, `permission_id`) VALUES ('14', '1', '7');
INSERT INTO `role_permissions` (`id`, `role_id`, `permission_id`) VALUES ('16', '1', '8');
INSERT INTO `role_permissions` (`id`, `role_id`, `permission_id`) VALUES ('15', '1', '9');
INSERT INTO `role_permissions` (`id`, `role_id`, `permission_id`) VALUES ('12', '1', '10');
INSERT INTO `role_permissions` (`id`, `role_id`, `permission_id`) VALUES ('9', '1', '11');
INSERT INTO `role_permissions` (`id`, `role_id`, `permission_id`) VALUES ('11', '1', '12');
INSERT INTO `role_permissions` (`id`, `role_id`, `permission_id`) VALUES ('10', '1', '13');
INSERT INTO `role_permissions` (`id`, `role_id`, `permission_id`) VALUES ('21', '1', '14');
INSERT INTO `role_permissions` (`id`, `role_id`, `permission_id`) VALUES ('18', '1', '15');
INSERT INTO `role_permissions` (`id`, `role_id`, `permission_id`) VALUES ('20', '1', '16');
INSERT INTO `role_permissions` (`id`, `role_id`, `permission_id`) VALUES ('19', '1', '17');
INSERT INTO `role_permissions` (`id`, `role_id`, `permission_id`) VALUES ('5', '1', '18');
INSERT INTO `role_permissions` (`id`, `role_id`, `permission_id`) VALUES ('4', '1', '19');
INSERT INTO `role_permissions` (`id`, `role_id`, `permission_id`) VALUES ('1', '1', '20');
INSERT INTO `role_permissions` (`id`, `role_id`, `permission_id`) VALUES ('3', '1', '21');
INSERT INTO `role_permissions` (`id`, `role_id`, `permission_id`) VALUES ('2', '1', '22');
INSERT INTO `role_permissions` (`id`, `role_id`, `permission_id`) VALUES ('8', '1', '23');
INSERT INTO `role_permissions` (`id`, `role_id`, `permission_id`) VALUES ('6', '1', '24');
INSERT INTO `role_permissions` (`id`, `role_id`, `permission_id`) VALUES ('7', '1', '25');
INSERT INTO `role_permissions` (`id`, `role_id`, `permission_id`) VALUES ('23', '1', '26');
INSERT INTO `role_permissions` (`id`, `role_id`, `permission_id`) VALUES ('22', '1', '27');
INSERT INTO `role_permissions` (`id`, `role_id`, `permission_id`) VALUES ('40', '1', '28');
INSERT INTO `role_permissions` (`id`, `role_id`, `permission_id`) VALUES ('36', '2', '1');
INSERT INTO `role_permissions` (`id`, `role_id`, `permission_id`) VALUES ('35', '2', '18');
INSERT INTO `role_permissions` (`id`, `role_id`, `permission_id`) VALUES ('34', '2', '19');
INSERT INTO `role_permissions` (`id`, `role_id`, `permission_id`) VALUES ('32', '2', '20');
INSERT INTO `role_permissions` (`id`, `role_id`, `permission_id`) VALUES ('33', '2', '21');
INSERT INTO `role_permissions` (`id`, `role_id`, `permission_id`) VALUES ('38', '2', '26');
INSERT INTO `role_permissions` (`id`, `role_id`, `permission_id`) VALUES ('37', '2', '27');
INSERT INTO `role_permissions` (`id`, `role_id`, `permission_id`) VALUES ('39', '3', '1');

-- Struktur tabel: `roles`
DROP TABLE IF EXISTS `roles`;
CREATE TABLE `roles` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(50) NOT NULL,
  `description` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `name` (`name`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `roles` (`id`, `name`, `description`, `created_at`) VALUES ('1', 'admin', 'Administrator sistem', '2026-11-29 21:02:21');
INSERT INTO `roles` (`id`, `name`, `description`, `created_at`) VALUES ('2', 'auditor', 'Pemeriksa keamanan database', '2026-11-29 21:02:21');
INSERT INTO `roles` (`id`, `name`, `description`, `created_at`) VALUES ('3', 'user', 'Pengguna umum', '2026-11-29 21:02:21');

-- Struktur tabel: `security_incidents`
DROP TABLE IF EXISTS `security_incidents`;
CREATE TABLE `security_incidents` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `reported_by` int(11) DEFAULT NULL,
  `title` varchar(150) NOT NULL,
  `description` text DEFAULT NULL,
  `severity` enum('low','medium','high','critical') DEFAULT 'low',
  `status` enum('open','investigating','resolved','closed') DEFAULT 'open',
  `resolution` text DEFAULT NULL,
  `reported_at` timestamp NULL DEFAULT current_timestamp(),
  `resolved_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `reported_by` (`reported_by`),
  CONSTRAINT `security_incidents_ibfk_1` FOREIGN KEY (`reported_by`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `security_incidents` (`id`, `reported_by`, `title`, `description`, `severity`, `status`, `resolution`, `reported_at`, `resolved_at`) VALUES ('6', NULL, 'percobaan login mencurigakan', 'tadi malam ada aktivitas mencurigakan', 'critical', 'closed', 'ternyata ada orang iseng', '2026-11-30 01:17:30', '2026-11-29 19:18:02');
INSERT INTO `security_incidents` (`id`, `reported_by`, `title`, `description`, `severity`, `status`, `resolution`, `reported_at`, `resolved_at`) VALUES ('7', '14', 'asikkkkkk', 'asikkkkk', 'critical', 'open', NULL, '2026-11-30 01:22:50', NULL);

-- Struktur tabel: `system_settings`
DROP TABLE IF EXISTS `system_settings`;
CREATE TABLE `system_settings` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `setting_key` varchar(100) NOT NULL,
  `setting_value` text DEFAULT NULL,
  `description` varchar(255) DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `setting_key` (`setting_key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


-- Struktur tabel: `users`
DROP TABLE IF EXISTS `users`;
CREATE TABLE `users` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `role_id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `email` varchar(120) NOT NULL,
  `password` varchar(255) NOT NULL,
  `full_name` varchar(120) NOT NULL,
  `status` enum('active','inactive','locked') DEFAULT 'active',
  `last_login` datetime DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `username` (`username`),
  UNIQUE KEY `email` (`email`),
  KEY `role_id` (`role_id`),
  CONSTRAINT `users_ibfk_1` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=16 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `users` (`id`, `role_id`, `username`, `email`, `password`, `full_name`, `status`, `last_login`, `created_at`, `updated_at`) VALUES ('1', '1', 'admin_sikbd', 'elricodaru@gmail.com', '$2y$12$hv7/ECnc.xjsjmQjiI7f0uemuxu7x8pwgfSdjN5QnmY3LNwBnBqYi', 'eurico', 'active', '2026-11-30 01:23:18', '2026-11-29 21:19:55', '2026-11-30 01:23:18');
INSERT INTO `users` (`id`, `role_id`, `username`, `email`, `password`, `full_name`, `status`, `last_login`, `created_at`, `updated_at`) VALUES ('13', '2', 'fais', 'fais@gmail.com', '$2y$12$HcgKbjc3cpD3lLuFyLAFVeTJVMbnK8dMA.RzuKzIOmA.savld0EeO', 'fais', 'active', '2026-11-30 01:22:04', '2026-11-29 23:52:18', '2026-11-30 01:22:04');
INSERT INTO `users` (`id`, `role_id`, `username`, `email`, `password`, `full_name`, `status`, `last_login`, `created_at`, `updated_at`) VALUES ('14', '3', 'ubed', 'ubed@gmail.com', '$2y$12$fnxa05kh7Oo3aNTySmVvSuRABy85AXhjVzk1WChIOdJlIE.OF2Vdi', 'ubed', 'active', '2026-11-30 01:22:33', '2026-11-29 23:53:19', '2026-11-30 01:22:33');

SET FOREIGN_KEY_CHECKS=1;
