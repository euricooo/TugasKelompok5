-- SIKBD Database Backup
-- Dibuat: 2026-12-02 13:30:14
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
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `audit_findings` (`id`, `auditor_id`, `title`, `description`, `risk_level`, `status`, `recommendation`, `created_at`, `updated_at`) VALUES ('5', '13', 'janggal', 'aaaaa', 'critical', 'open', 'aaaaa', '2026-11-29 10:22:17', '2026-11-29 10:22:17');
INSERT INTO `audit_findings` (`id`, `auditor_id`, `title`, `description`, `risk_level`, `status`, `recommendation`, `created_at`, `updated_at`) VALUES ('6', '17', 'backup database tidak rutin', 'backup database tidak rutin akan mengakibatkan kehilangan data tiba tiba pada saat server eror', 'high', 'open', 'memberi alarm setiap hari untuk membackup database agar tidak lupa', '2026-12-02 07:54:50', '2026-12-02 07:54:50');
INSERT INTO `audit_findings` (`id`, `auditor_id`, `title`, `description`, `risk_level`, `status`, `recommendation`, `created_at`, `updated_at`) VALUES ('7', '17', 'akun pegawai lama masih aktif', 'akun pegawai lama yang sudah tidak bekerja di pt arunika masih aktif', 'high', 'open', 'melakukan prosedur penonaktifkan setelah pegawai sudah tidak kerja lagi', '2026-12-02 09:45:10', '2026-12-02 09:45:10');
INSERT INTO `audit_findings` (`id`, `auditor_id`, `title`, `description`, `risk_level`, `status`, `recommendation`, `created_at`, `updated_at`) VALUES ('8', '18', 'percobaan login berulang ke database', 'ada sebuah ip yang melakukan percobaan berulang untuk masuk ke databse', 'critical', 'open', 'melakukan upgrade kemanan pada sistem database', '2026-12-02 09:49:01', '2026-12-02 09:49:01');
INSERT INTO `audit_findings` (`id`, `auditor_id`, `title`, `description`, `risk_level`, `status`, `recommendation`, `created_at`, `updated_at`) VALUES ('9', '18', 'email mencurigakan', 'mendapatkan email mencurigakan yang meminta password internal database', 'critical', 'open', 'jangan asal mencet link dari sumber tidak dikenal dan blokir email yang mencurigakan', '2026-12-02 10:28:40', '2026-12-02 10:28:40');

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
) ENGINE=InnoDB AUTO_INCREMENT=283 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('1', '1', 'LOGIN', 'Authentication', 'Pengguna berhasil login', '::1', '2026-11-29 06:20:33');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('2', '1', 'LOGOUT', 'Authentication', 'Pengguna keluar dari sistem', '::1', '2026-11-29 06:28:04');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('3', '1', 'LOGIN', 'Authentication', 'Pengguna berhasil login', '::1', '2026-11-29 06:28:33');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('4', '1', 'LOGOUT', 'Authentication', 'Pengguna keluar dari sistem', '::1', '2026-11-29 06:36:16');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('5', '1', 'LOGIN', 'Authentication', 'Pengguna berhasil login', '::1', '2026-11-29 06:37:05');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('6', '1', 'LOGOUT', 'Authentication', 'Pengguna keluar dari sistem', '::1', '2026-11-29 06:48:53');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('7', NULL, 'LOGIN', 'Authentication', 'Pengguna berhasil login', '::1', '2026-11-29 06:49:11');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('8', NULL, 'LOGOUT', 'Authentication', 'Pengguna keluar dari sistem', '::1', '2026-11-29 06:49:26');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('9', '1', 'LOGIN', 'Authentication', 'Pengguna berhasil login', '::1', '2026-11-29 06:49:45');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('10', '1', 'LOGOUT', 'Authentication', 'Pengguna keluar dari sistem', '::1', '2026-11-29 06:50:03');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('11', '1', 'LOGIN', 'Authentication', 'Pengguna berhasil login', '::1', '2026-11-29 06:50:42');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('12', '1', 'LOGOUT', 'Authentication', 'Pengguna keluar dari sistem', '::1', '2026-11-29 06:51:31');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('13', NULL, 'LOGIN', 'Authentication', 'Pengguna berhasil login', '::1', '2026-11-29 06:51:44');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('14', NULL, 'LOGOUT', 'Authentication', 'Pengguna keluar dari sistem', '::1', '2026-11-29 06:51:58');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('15', '1', 'LOGIN', 'Authentication', 'Pengguna berhasil login', '::1', '2026-11-29 06:52:11');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('16', '1', 'LOGOUT', 'Authentication', 'Pengguna keluar dari sistem', '::1', '2026-11-29 06:53:27');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('17', NULL, 'LOGIN', 'Authentication', 'Pengguna berhasil login', '::1', '2026-11-29 06:53:56');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('18', NULL, 'LOGOUT', 'Authentication', 'Pengguna keluar dari sistem', '::1', '2026-11-29 06:54:09');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('19', '1', 'LOGIN', 'Authentication', 'Pengguna berhasil login', '::1', '2026-11-29 06:54:19');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('20', '1', 'CREATE', 'Audit Findings', 'Menambahkan temuan audit: hak akses pengguna', '::1', '2026-11-29 07:44:48');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('21', '1', 'UPDATE', 'Audit Findings', 'Memperbarui temuan audit: hak akses pengguna', '::1', '2026-11-29 07:45:19');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('22', '1', 'DELETE', 'Audit Findings', 'Menghapus temuan audit: hak akses pengguna', '::1', '2026-11-29 07:45:27');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('23', '1', 'LOGOUT', 'Authentication', 'Pengguna keluar dari sistem', '::1', '2026-11-29 07:53:45');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('24', NULL, 'LOGIN', 'Authentication', 'Pengguna berhasil login', '::1', '2026-11-29 07:53:59');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('25', NULL, 'LOGOUT', 'Authentication', 'Pengguna keluar dari sistem', '::1', '2026-11-29 07:57:37');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('26', '1', 'LOGIN', 'Authentication', 'Pengguna berhasil login', '::1', '2026-11-29 07:58:02');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('27', '1', 'LOGOUT', 'Authentication', 'Pengguna keluar dari sistem', '::1', '2026-11-29 07:58:08');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('28', '1', 'LOGIN', 'Authentication', 'Pengguna berhasil login', '::1', '2026-11-29 07:58:34');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('29', '1', 'LOGOUT', 'Authentication', 'Pengguna keluar dari sistem', '::1', '2026-11-29 07:59:41');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('30', NULL, 'LOGIN', 'Authentication', 'Pengguna berhasil login', '::1', '2026-11-29 07:59:48');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('31', NULL, 'LOGOUT', 'Authentication', 'Pengguna keluar dari sistem', '::1', '2026-11-29 07:59:52');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('32', '1', 'LOGIN', 'Authentication', 'Pengguna berhasil login', '::1', '2026-11-29 08:00:00');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('33', '1', 'LOGOUT', 'Authentication', 'Pengguna keluar dari sistem', '::1', '2026-11-29 08:00:43');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('34', NULL, 'LOGIN', 'Authentication', 'Pengguna berhasil login', '::1', '2026-11-29 08:00:50');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('35', NULL, 'LOGOUT', 'Authentication', 'Pengguna keluar dari sistem', '::1', '2026-11-29 08:01:55');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('36', NULL, 'LOGIN', 'Authentication', 'Pengguna berhasil login', '::1', '2026-11-29 08:02:57');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('37', NULL, 'CREATE', 'Audit Findings', 'Menambahkan temuan audit: adg', '::1', '2026-11-29 08:04:32');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('38', NULL, 'LOGOUT', 'Authentication', 'Pengguna keluar dari sistem', '::1', '2026-11-29 08:06:26');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('39', NULL, 'LOGIN', 'Authentication', 'Pengguna berhasil login', '::1', '2026-11-29 08:06:32');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('40', NULL, 'CREATE', 'Security Incidents', 'Melaporkan insiden keamanan: saya aneh', '::1', '2026-11-29 08:07:01');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('41', NULL, 'UPDATE', 'Account', 'Pengguna mengubah password akun sendiri.', '::1', '2026-11-29 08:11:03');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('42', NULL, 'LOGOUT', 'Authentication', 'Pengguna keluar dari sistem', '::1', '2026-11-29 08:11:10');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('43', NULL, 'LOGIN', 'Authentication', 'Pengguna berhasil login', '::1', '2026-11-29 08:11:19');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('44', NULL, 'LOGOUT', 'Authentication', 'Pengguna keluar dari sistem', '::1', '2026-11-29 08:11:30');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('45', '1', 'LOGIN', 'Authentication', 'Pengguna berhasil login', '::1', '2026-11-29 08:11:50');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('46', '1', 'CREATE', 'USERS', 'Administrator menambahkan akun pengguna ID 11', '::1', '2026-11-29 08:41:10');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('47', '1', 'UPDATE', 'USERS', 'Administrator memperbarui akun pengguna ID 11', '::1', '2026-11-29 08:41:17');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('48', '1', 'UPDATE', 'USERS', 'Administrator memperbarui akun pengguna ID 11', '::1', '2026-11-29 08:41:25');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('49', '1', 'CREATE', 'USERS', 'Administrator menambahkan akun pengguna ID 12', '::1', '2026-11-29 08:43:13');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('50', '1', 'UPDATE', 'USERS', 'Administrator memperbarui akun pengguna ID 12', '::1', '2026-11-29 08:43:20');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('51', '1', 'DELETE', 'USERS', 'Administrator menghapus akun qwerty', '::1', '2026-11-29 08:43:23');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('52', '1', 'CREATE', 'EMPLOYEES', 'Administrator menambahkan karyawan EMP-001', '::1', '2026-11-29 08:43:50');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('53', '1', 'UPDATE', 'EMPLOYEES', 'Administrator memperbarui data karyawan EMP-001', '::1', '2026-11-29 08:44:00');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('54', '1', 'DELETE', 'EMPLOYEES', 'Administrator menghapus data karyawan EMP-001', '::1', '2026-11-29 08:44:04');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('55', '1', 'DELETE', 'CUSTOMERS', 'Administrator menghapus pelanggan FFRF', '::1', '2026-11-29 08:44:10');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('56', '1', 'CREATE', 'CUSTOMERS', 'Administrator menambahkan pelanggan CUS-001', '::1', '2026-11-29 08:44:31');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('57', '1', 'UPDATE', 'CUSTOMERS', 'Administrator memperbarui pelanggan CUS-001', '::1', '2026-11-29 08:44:38');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('58', '1', 'DELETE', 'CUSTOMERS', 'Administrator menghapus pelanggan CUS-001', '::1', '2026-11-29 08:44:43');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('59', '1', 'DELETE', 'SECURITY_INCIDENTS', 'Administrator menghapus laporan insiden: fefe', '::1', '2026-11-29 08:44:46');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('60', '1', 'DELETE', 'SECURITY_INCIDENTS', 'Administrator menghapus laporan insiden: saya fef', '::1', '2026-11-29 08:44:48');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('61', '1', 'CREATE', 'SECURITY_INCIDENTS', 'Insiden keamanan baru dilaporkan dengan ID 5', '::1', '2026-11-29 08:45:00');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('62', '1', 'UPDATE', 'SECURITY_INCIDENTS', 'Administrator memperbarui penanganan insiden ID 5 menjadi open', '::1', '2026-11-29 08:45:06');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('63', '1', 'UPDATE', 'SECURITY_INCIDENTS', 'Administrator memperbarui penanganan insiden ID 5 menjadi investigating', '::1', '2026-11-29 08:45:15');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('64', '1', 'UPDATE', 'SECURITY_INCIDENTS', 'Administrator memperbarui penanganan insiden ID 5 menjadi resolved', '::1', '2026-11-29 08:45:21');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('65', '1', 'UPDATE', 'SECURITY_INCIDENTS', 'Administrator memperbarui penanganan insiden ID 5 menjadi closed', '::1', '2026-11-29 08:45:28');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('66', '1', 'DELETE', 'SECURITY_INCIDENTS', 'Administrator menghapus laporan insiden: errererererer', '::1', '2026-11-29 08:45:32');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('67', '1', 'DELETE', 'Audit Findings', 'Menghapus temuan audit: adg', '::1', '2026-11-29 08:46:32');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('68', '1', 'CREATE', 'Audit Findings', 'Menambahkan temuan audit: rwrwerr', '::1', '2026-11-29 08:51:16');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('69', '1', 'UPDATE', 'Audit Findings', 'Memperbarui temuan audit: qwerty', '::1', '2026-11-29 08:51:24');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('70', '1', 'DELETE', 'Audit Findings', 'Menghapus temuan audit: qwerty', '::1', '2026-11-29 08:51:36');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('71', '1', 'CREATE', 'USERS', 'Administrator menambahkan akun pengguna ID 13', '::1', '2026-11-29 08:52:18');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('72', '1', 'LOGOUT', 'Authentication', 'Pengguna keluar dari sistem', '::1', '2026-11-29 08:52:20');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('73', '13', 'LOGIN', 'Authentication', 'Pengguna berhasil login', '::1', '2026-11-29 08:52:28');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('74', '13', 'LOGOUT', 'Authentication', 'Pengguna keluar dari sistem', '::1', '2026-11-29 08:52:39');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('75', '1', 'LOGIN', 'Authentication', 'Pengguna berhasil login', '::1', '2026-11-29 08:52:47');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('76', '1', 'CREATE', 'USERS', 'Administrator menambahkan akun pengguna ID 14', '::1', '2026-11-29 08:53:19');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('77', '1', 'CREATE', 'BACKUPS', 'Membuat backup database: sikbd_backup_20261129_180815_efd2d1.sql', '::1', '2026-11-29 09:08:15');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('78', '1', 'DELETE', 'BACKUPS', 'Menghapus backup: sikbd_backup_20261129_180815_efd2d1.sql', '::1', '2026-11-29 09:09:17');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('79', '1', 'CREATE', 'EMPLOYEES', 'Administrator menambahkan karyawan EMP-001', '::1', '2026-11-29 09:32:38');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('80', '1', 'UPDATE', 'EMPLOYEES', 'Administrator memperbarui data karyawan EMP-001', '::1', '2026-11-29 09:32:49');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('81', '1', 'LOGOUT', 'Authentication', 'Pengguna keluar dari sistem', '::1', '2026-11-29 10:12:36');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('82', '1', 'LOGIN', 'Authentication', 'Pengguna berhasil login', '::1', '2026-11-29 10:12:48');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('83', '1', 'LOGOUT', 'Authentication', 'Pengguna keluar dari sistem', '::1', '2026-11-29 10:13:03');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('84', '13', 'LOGIN', 'Authentication', 'Pengguna berhasil login', '::1', '2026-11-29 10:13:11');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('85', '13', 'LOGOUT', 'Authentication', 'Pengguna keluar dari sistem', '::1', '2026-11-29 10:13:17');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('86', '14', 'LOGIN', 'Authentication', 'Pengguna berhasil login', '::1', '2026-11-29 10:13:25');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('87', '14', 'LOGOUT', 'Authentication', 'Pengguna keluar dari sistem', '::1', '2026-11-29 10:13:34');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('88', '1', 'LOGIN', 'Authentication', 'Pengguna berhasil login', '::1', '2026-11-29 10:15:16');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('89', '1', 'CREATE', 'USERS', 'Administrator menambahkan akun pengguna ID 15', '::1', '2026-11-29 10:15:51');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('90', '1', 'UPDATE', 'USERS', 'Administrator memperbarui akun pengguna ID 15', '::1', '2026-11-29 10:16:02');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('91', '1', 'DELETE', 'USERS', 'Administrator menghapus akun arsil', '::1', '2026-11-29 10:16:10');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('92', '1', 'CREATE', 'EMPLOYEES', 'Administrator menambahkan karyawan EMP-002', '::1', '2026-11-29 10:16:42');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('93', '1', 'UPDATE', 'EMPLOYEES', 'Administrator memperbarui data karyawan EMP-002', '::1', '2026-11-29 10:16:53');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('94', '1', 'CREATE', 'SECURITY_INCIDENTS', 'Insiden keamanan baru dilaporkan dengan ID 6', '::1', '2026-11-29 10:17:30');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('95', '1', 'UPDATE', 'SECURITY_INCIDENTS', 'Administrator memperbarui penanganan insiden ID 6 menjadi investigating', '::1', '2026-11-29 10:17:41');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('96', '1', 'UPDATE', 'SECURITY_INCIDENTS', 'Administrator memperbarui penanganan insiden ID 6 menjadi resolved', '::1', '2026-11-29 10:18:02');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('97', '1', 'UPDATE', 'SECURITY_INCIDENTS', 'Administrator memperbarui penanganan insiden ID 6 menjadi closed', '::1', '2026-11-29 10:18:07');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('98', '1', 'CREATE', 'Audit Findings', 'Menambahkan temuan audit: hak akese', '::1', '2026-11-29 10:18:44');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('99', '1', 'UPDATE', 'Audit Findings', 'Memperbarui temuan audit: annnnnn', '::1', '2026-11-29 10:19:02');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('100', '1', 'DELETE', 'Audit Findings', 'Menghapus temuan audit: annnnnn', '::1', '2026-11-29 10:19:05');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('101', '1', 'CREATE', 'BACKUPS', 'Membuat backup database: sikbd_backup_20261129_192003_338d5f.sql', '::1', '2026-11-29 10:20:03');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('102', '1', 'DELETE', 'BACKUPS', 'Menghapus backup: sikbd_backup_20261129_192003_338d5f.sql', '::1', '2026-11-29 10:20:21');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('103', '1', 'LOGOUT', 'Authentication', 'Pengguna keluar dari sistem', '::1', '2026-11-29 10:21:58');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('104', '13', 'LOGIN', 'Authentication', 'Pengguna berhasil login', '::1', '2026-11-29 10:22:04');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('105', '13', 'CREATE', 'Audit Findings', 'Menambahkan temuan audit: janggal', '::1', '2026-11-29 10:22:17');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('106', '13', 'LOGOUT', 'Authentication', 'Pengguna keluar dari sistem', '::1', '2026-11-29 10:22:24');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('107', '14', 'LOGIN', 'Authentication', 'Pengguna berhasil login', '::1', '2026-11-29 10:22:33');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('108', '14', 'CREATE', 'Security Incidents', 'Melaporkan insiden keamanan: asikkkkkk', '::1', '2026-11-29 10:22:50');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('109', '14', 'LOGOUT', 'Authentication', 'Pengguna keluar dari sistem', '::1', '2026-11-29 10:22:53');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('110', '1', 'LOGIN', 'Authentication', 'Pengguna berhasil login', '::1', '2026-11-29 10:23:18');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('111', '1', 'CREATE', 'BACKUPS', 'Membuat backup database: sikbd_backup_20261129_192513_7bc1a7.sql', '::1', '2026-11-29 10:25:13');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('112', '1', 'LOGIN', 'Authentication', 'Pengguna berhasil login', '112.215.45.55', '2026-11-29 12:05:30');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('113', '1', 'LOGIN', 'Authentication', 'Pengguna berhasil login', '103.130.18.73', '2026-11-29 15:20:17');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('114', '1', 'LOGIN', 'Authentication', 'Pengguna berhasil login', '103.130.18.73', '2026-11-29 15:20:55');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('115', '1', 'LOGIN', 'Authentication', 'Pengguna berhasil login', '119.10.182.182', '2026-11-29 15:29:37');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('116', '1', 'LOGIN', 'Authentication', 'Pengguna berhasil login', '140.213.37.2', '2026-11-29 15:31:12');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('117', '1', 'CREATE', 'CUSTOMERS', 'Administrator menambahkan pelanggan CUS-001', '112.215.151.62', '2026-11-29 15:31:38');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('118', '1', 'UPDATE', 'CUSTOMERS', 'Administrator memperbarui pelanggan CUS-001', '112.215.151.62', '2026-11-29 15:31:50');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('119', '1', 'CREATE', 'SECURITY_INCIDENTS', 'Insiden keamanan baru dilaporkan dengan ID 8', '112.215.151.62', '2026-11-29 15:35:54');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('120', '1', 'CREATE', 'EMPLOYEES', 'Administrator menambahkan karyawan EMP-003', '112.215.65.191', '2026-11-29 15:40:15');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('121', '1', 'CREATE', 'USERS', 'Administrator menambahkan akun pengguna ID 16', '112.215.151.62', '2026-11-29 15:47:08');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('122', '1', 'UPDATE', 'USERS', 'Administrator memperbarui akun pengguna ID 16', '112.215.151.62', '2026-11-29 15:48:12');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('123', '1', 'LOGOUT', 'Authentication', 'Pengguna keluar dari sistem', '112.215.151.62', '2026-11-29 15:48:46');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('124', '16', 'LOGIN', 'Authentication', 'Pengguna berhasil login', '112.215.151.62', '2026-11-29 15:50:19');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('125', '1', 'LOGIN', 'Authentication', 'Pengguna berhasil login', '103.130.18.73', '2026-11-29 15:57:38');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('126', '1', 'UPDATE', 'USERS', 'Administrator memperbarui akun pengguna ID 14', '103.130.18.73', '2026-11-29 15:58:48');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('127', '1', 'LOGOUT', 'Authentication', 'Pengguna keluar dari sistem', '103.130.18.73', '2026-11-29 16:00:23');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('128', '14', 'LOGIN', 'Authentication', 'Pengguna berhasil login', '103.130.18.73', '2026-11-29 16:01:22');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('129', '14', 'LOGOUT', 'Authentication', 'Pengguna keluar dari sistem', '103.130.18.73', '2026-11-29 16:03:25');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('130', '1', 'LOGIN', 'Authentication', 'Pengguna berhasil login', '103.130.18.73', '2026-11-29 16:04:17');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('131', '1', 'UPDATE', 'USERS', 'Administrator memperbarui akun pengguna ID 14', '103.130.18.73', '2026-11-29 16:04:42');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('132', '1', 'LOGOUT', 'Authentication', 'Pengguna keluar dari sistem', '103.130.18.73', '2026-11-29 16:05:51');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('133', '14', 'LOGIN', 'Authentication', 'Pengguna berhasil login', '103.130.18.73', '2026-11-29 16:06:18');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('134', '14', 'LOGOUT', 'Authentication', 'Pengguna keluar dari sistem', '103.130.18.73', '2026-11-29 16:07:14');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('135', '14', 'LOGIN', 'Authentication', 'Pengguna berhasil login', '103.130.18.73', '2026-11-29 16:09:48');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('136', '14', 'LOGOUT', 'Authentication', 'Pengguna keluar dari sistem', '103.130.18.73', '2026-11-29 16:20:55');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('137', '14', 'LOGIN', 'Authentication', 'Pengguna berhasil login', '103.130.18.73', '2026-11-29 16:42:43');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('138', '1', 'LOGIN', 'Authentication', 'Pengguna berhasil login', '119.10.182.182', '2026-11-30 09:13:08');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('139', '1', 'LOGOUT', 'Authentication', 'Pengguna keluar dari sistem', '119.10.182.182', '2026-11-30 09:13:39');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('140', '1', 'LOGIN', 'Authentication', 'Pengguna berhasil login', '119.10.182.182', '2026-11-30 09:15:00');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('141', '1', 'LOGOUT', 'Authentication', 'Pengguna keluar dari sistem', '119.10.182.182', '2026-11-30 09:23:22');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('142', '1', 'LOGIN', 'Authentication', 'Pengguna berhasil login', '119.10.182.182', '2026-11-30 09:23:44');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('143', '1', 'LOGOUT', 'Authentication', 'Pengguna keluar dari sistem', '119.10.182.182', '2026-11-30 09:24:19');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('144', '1', 'LOGIN', 'Authentication', 'Pengguna berhasil login', '119.10.182.182', '2026-11-30 09:26:41');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('145', '1', 'LOGOUT', 'Authentication', 'Pengguna keluar dari sistem', '119.10.182.182', '2026-11-30 09:32:28');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('146', '1', 'LOGIN', 'Authentication', 'Pengguna berhasil login', '119.10.182.100', '2026-12-01 02:13:22');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('147', '1', 'LOGIN', 'Authentication', 'Pengguna berhasil login', '119.10.182.100', '2026-12-01 21:35:33');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('148', '1', 'LOGOUT', 'Authentication', 'Pengguna keluar dari sistem', '119.10.182.100', '2026-12-01 21:35:38');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('149', '1', 'LOGOUT', 'Authentication', 'Pengguna keluar dari sistem', '119.10.182.182', '2026-12-02 06:04:04');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('150', '17', 'LOGIN', 'Authentication', 'Pengguna berhasil login', '119.10.182.182', '2026-12-02 06:06:57');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('151', '17', 'CREATE', 'USERS', 'Administrator menambahkan akun pengguna ID 20', '119.10.182.182', '2026-12-02 06:09:31');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('152', '17', 'LOGOUT', 'Authentication', 'Pengguna keluar dari sistem', '119.10.182.182', '2026-12-02 06:09:49');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('153', '19', 'LOGIN', 'Authentication', 'Pengguna berhasil login', '119.10.182.182', '2026-12-02 06:15:04');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('154', '19', 'LOGOUT', 'Authentication', 'Pengguna keluar dari sistem', '119.10.182.182', '2026-12-02 06:15:33');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('155', '18', 'LOGIN', 'Authentication', 'Pengguna berhasil login', '119.10.182.182', '2026-12-02 06:15:36');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('156', '18', 'LOGOUT', 'Authentication', 'Pengguna keluar dari sistem', '119.10.182.182', '2026-12-02 06:22:07');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('157', '17', 'LOGIN', 'Authentication', 'Pengguna berhasil login', '119.10.182.182', '2026-12-02 06:27:20');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('158', '17', 'LOGOUT', 'Authentication', 'Pengguna keluar dari sistem', '119.10.182.182', '2026-12-02 06:29:57');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('159', '19', 'LOGIN', 'Authentication', 'Pengguna berhasil login', '119.10.182.182', '2026-12-02 06:30:04');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('160', '19', 'LOGOUT', 'Authentication', 'Pengguna keluar dari sistem', '119.10.182.182', '2026-12-02 06:30:12');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('161', '17', 'LOGIN', 'Authentication', 'Pengguna berhasil login', '119.10.182.182', '2026-12-02 06:30:44');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('162', '18', 'LOGIN', 'Authentication', 'Pengguna berhasil login', '114.79.49.163', '2026-12-02 07:24:14');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('163', '17', 'LOGOUT', 'Authentication', 'Pengguna keluar dari sistem', '119.10.182.182', '2026-12-02 07:24:17');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('164', '17', 'LOGIN', 'Authentication', 'Pengguna berhasil login', '119.10.182.182', '2026-12-02 07:24:25');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('165', '14', 'LOGIN', 'Authentication', 'Pengguna berhasil login', '103.130.18.73', '2026-12-02 07:24:59');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('166', '14', 'LOGOUT', 'Authentication', 'Pengguna keluar dari sistem', '103.130.18.73', '2026-12-02 07:27:49');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('167', '19', 'LOGIN', 'Authentication', 'Pengguna berhasil login', '103.130.18.73', '2026-12-02 07:27:58');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('168', '19', 'CREATE', 'Security Incidents', 'Melaporkan insiden keamanan: ada yg manjat gedung', '103.130.18.73', '2026-12-02 07:31:00');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('169', '19', 'CREATE', 'Security Incidents', 'Melaporkan insiden keamanan: ada yg manjat gedung', '103.130.18.73', '2026-12-02 07:31:00');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('170', '17', 'LOGOUT', 'Authentication', 'Pengguna keluar dari sistem', '119.10.182.182', '2026-12-02 07:31:07');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('171', '18', 'LOGIN', 'Authentication', 'Pengguna berhasil login', '119.10.182.182', '2026-12-02 07:31:33');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('172', '18', 'LOGOUT', 'Authentication', 'Pengguna keluar dari sistem', '119.10.182.182', '2026-12-02 07:31:46');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('173', '19', 'LOGIN', 'Authentication', 'Pengguna berhasil login', '119.10.182.182', '2026-12-02 07:31:50');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('174', '19', 'CREATE', 'Security Incidents', 'Melaporkan insiden keamanan: percobaan login 10 kali', '119.10.182.182', '2026-12-02 07:40:13');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('175', '19', 'LOGOUT', 'Authentication', 'Pengguna keluar dari sistem', '119.10.182.182', '2026-12-02 07:40:17');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('176', '17', 'LOGIN', 'Authentication', 'Pengguna berhasil login', '119.10.182.182', '2026-12-02 07:40:22');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('177', '17', 'UPDATE', 'SECURITY_INCIDENTS', 'Administrator memperbarui penanganan insiden ID 11 menjadi investigating', '119.10.182.182', '2026-12-02 07:41:12');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('178', '17', 'LOGOUT', 'Authentication', 'Pengguna keluar dari sistem', '119.10.182.182', '2026-12-02 07:42:03');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('179', '17', 'LOGIN', 'Authentication', 'Pengguna berhasil login', '119.10.182.182', '2026-12-02 07:42:10');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('180', '17', 'LOGOUT', 'Authentication', 'Pengguna keluar dari sistem', '119.10.182.182', '2026-12-02 07:44:19');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('181', '17', 'LOGIN', 'Authentication', 'Pengguna berhasil login', '119.10.182.182', '2026-12-02 07:44:24');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('182', '17', 'CREATE', 'USERS', 'Administrator menambahkan akun pengguna ID 21', '119.10.182.182', '2026-12-02 07:45:26');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('183', '17', 'CREATE', 'USERS', 'Administrator menambahkan akun pengguna ID 22', '119.10.182.182', '2026-12-02 07:45:58');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('184', '17', 'UPDATE', 'USERS', 'Administrator memperbarui akun pengguna ID 22', '119.10.182.182', '2026-12-02 07:46:24');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('185', '17', 'UPDATE', 'USERS', 'Administrator memperbarui akun pengguna ID 22', '119.10.182.182', '2026-12-02 07:46:31');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('186', '17', 'LOGIN', 'Authentication', 'Pengguna berhasil login', '140.213.0.213', '2026-12-02 07:46:32');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('187', '17', 'LOGOUT', 'Authentication', 'Pengguna keluar dari sistem', '119.10.182.182', '2026-12-02 07:46:34');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('188', '17', 'LOGIN', 'Authentication', 'Pengguna berhasil login', '119.10.182.182', '2026-12-02 07:46:53');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('189', '17', 'UPDATE', 'USERS', 'Administrator memperbarui akun pengguna ID 22', '119.10.182.182', '2026-12-02 07:47:04');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('190', '17', 'LOGOUT', 'Authentication', 'Pengguna keluar dari sistem', '119.10.182.182', '2026-12-02 07:47:06');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('191', '17', 'LOGOUT', 'Authentication', 'Pengguna keluar dari sistem', '140.213.0.213', '2026-12-02 07:47:07');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('192', '17', 'LOGIN', 'Authentication', 'Pengguna berhasil login', '140.213.0.213', '2026-12-02 07:47:13');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('193', NULL, 'LOGIN', 'Authentication', 'Pengguna berhasil login', '119.10.182.182', '2026-12-02 07:47:15');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('194', NULL, 'LOGOUT', 'Authentication', 'Pengguna keluar dari sistem', '119.10.182.182', '2026-12-02 07:47:21');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('195', '17', 'LOGIN', 'Authentication', 'Pengguna berhasil login', '119.10.182.182', '2026-12-02 07:47:28');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('196', '17', 'DELETE', 'USERS', 'Administrator menghapus akun test_nama', '119.10.182.182', '2026-12-02 07:47:35');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('197', '17', 'CREATE', 'EMPLOYEES', 'Administrator menambahkan karyawan EMP-004', '119.10.182.182', '2026-12-02 07:48:37');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('198', '17', 'CREATE', 'CUSTOMERS', 'Administrator menambahkan pelanggan CUS-002', '119.10.182.182', '2026-12-02 07:49:24');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('199', '17', 'CREATE', 'SECURITY_INCIDENTS', 'Insiden keamanan baru dilaporkan dengan ID 12', '119.10.182.182', '2026-12-02 07:52:05');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('200', '17', 'UPDATE', 'SECURITY_INCIDENTS', 'Administrator memperbarui penanganan insiden ID 12 menjadi investigating', '119.10.182.182', '2026-12-02 07:52:24');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('201', '17', 'CREATE', 'Audit Findings', 'Menambahkan temuan audit: backup database tidak rutin', '119.10.182.182', '2026-12-02 07:54:50');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('202', '17', 'CREATE', 'BACKUPS', 'Membuat backup database: sikbd_backup_20261202_105609_65d985.sql', '119.10.182.182', '2026-12-02 07:56:10');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('203', '19', 'LOGOUT', 'Authentication', 'Pengguna keluar dari sistem', '103.130.18.73', '2026-12-02 07:56:33');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('204', '18', 'LOGIN', 'Authentication', 'Pengguna berhasil login', '103.130.18.73', '2026-12-02 07:56:44');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('205', '17', 'LOGIN', 'Authentication', 'Pengguna berhasil login', '119.10.182.182', '2026-12-02 08:13:52');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('206', '18', 'LOGOUT', 'Authentication', 'Pengguna keluar dari sistem', '103.130.18.73', '2026-12-02 08:15:05');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('207', '17', 'LOGIN', 'Authentication', 'Pengguna berhasil login', '103.130.18.73', '2026-12-02 08:15:09');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('208', '19', 'LOGIN', 'Authentication', 'Pengguna berhasil login', '103.130.18.115', '2026-12-02 08:20:03');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('209', '17', 'UPDATE', 'SECURITY_INCIDENTS', 'Administrator memperbarui penanganan insiden ID 9 menjadi open', '103.130.18.73', '2026-12-02 08:34:30');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('210', '17', 'UPDATE', 'SECURITY_INCIDENTS', 'Administrator memperbarui penanganan insiden ID 9 menjadi open', '103.130.18.73', '2026-12-02 08:34:59');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('211', '17', 'CREATE', 'EMPLOYEES', 'Administrator menambahkan karyawan EMP-005', '103.130.18.73', '2026-12-02 08:38:22');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('212', '17', 'CREATE', 'CUSTOMERS', 'Administrator menambahkan pelanggan CUSS-003', '103.130.18.73', '2026-12-02 08:48:28');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('213', '19', 'LOGIN', 'Authentication', 'Pengguna berhasil login', '113.211.140.210', '2026-12-02 09:17:04');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('214', '17', 'CREATE', 'USERS', 'Administrator menambahkan akun pengguna ID 23', '119.10.182.182', '2026-12-02 09:23:07');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('215', '17', 'CREATE', 'USERS', 'Administrator menambahkan akun pengguna ID 24', '119.10.182.182', '2026-12-02 09:23:44');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('216', '17', 'LOGOUT', 'Authentication', 'Pengguna keluar dari sistem', '119.10.182.182', '2026-12-02 09:23:49');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('217', NULL, 'LOGIN', 'Authentication', 'Pengguna berhasil login', '119.10.182.182', '2026-12-02 09:24:05');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('218', NULL, 'LOGOUT', 'Authentication', 'Pengguna keluar dari sistem', '119.10.182.182', '2026-12-02 09:24:08');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('219', '17', 'LOGIN', 'Authentication', 'Pengguna berhasil login', '119.10.182.182', '2026-12-02 09:27:49');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('220', '17', 'UPDATE', 'USERS', 'Administrator memperbarui akun pengguna ID 24', '119.10.182.182', '2026-12-02 09:27:58');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('221', '17', 'LOGOUT', 'Authentication', 'Pengguna keluar dari sistem', '119.10.182.182', '2026-12-02 09:28:00');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('222', '17', 'LOGIN', 'Authentication', 'Pengguna berhasil login', '119.10.182.182', '2026-12-02 09:28:15');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('223', '17', 'DELETE', 'USERS', 'Administrator menghapus akun testt.name', '119.10.182.182', '2026-12-02 09:28:21');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('224', '17', 'UPDATE', 'EMPLOYEES', 'Administrator memperbarui data karyawan EMP-004', '119.10.182.182', '2026-12-02 09:31:32');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('225', '17', 'CREATE', 'EMPLOYEES', 'Administrator menambahkan karyawan EMP-006', '119.10.182.182', '2026-12-02 09:33:07');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('226', '17', 'CREATE', 'CUSTOMERS', 'Administrator menambahkan pelanggan CUS-003', '119.10.182.182', '2026-12-02 09:36:16');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('227', '17', 'CREATE', 'SECURITY_INCIDENTS', 'Insiden keamanan baru dilaporkan dengan ID 13', '119.10.182.182', '2026-12-02 09:39:44');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('228', '17', 'UPDATE', 'SECURITY_INCIDENTS', 'Administrator memperbarui penanganan insiden ID 13 menjadi investigating', '119.10.182.182', '2026-12-02 09:40:01');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('229', '17', 'UPDATE', 'SECURITY_INCIDENTS', 'Administrator memperbarui penanganan insiden ID 13 menjadi resolved', '119.10.182.182', '2026-12-02 09:40:27');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('230', '17', 'UPDATE', 'SECURITY_INCIDENTS', 'Administrator memperbarui penanganan insiden ID 13 menjadi closed', '119.10.182.182', '2026-12-02 09:41:02');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('231', '17', 'CREATE', 'Audit Findings', 'Menambahkan temuan audit: akun pegawai lama masih aktif', '119.10.182.182', '2026-12-02 09:45:10');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('232', '17', 'CREATE', 'BACKUPS', 'Membuat backup database: sikbd_backup_20261202_124537_f344a6.sql', '119.10.182.182', '2026-12-02 09:45:37');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('233', '17', 'LOGOUT', 'Authentication', 'Pengguna keluar dari sistem', '119.10.182.182', '2026-12-02 09:45:43');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('234', '18', 'LOGIN', 'Authentication', 'Pengguna berhasil login', '119.10.182.182', '2026-12-02 09:45:45');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('235', '18', 'CREATE', 'Audit Findings', 'Menambahkan temuan audit: percobaan login berulang ke database', '119.10.182.182', '2026-12-02 09:49:01');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('236', '18', 'LOGOUT', 'Authentication', 'Pengguna keluar dari sistem', '119.10.182.182', '2026-12-02 09:49:03');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('237', '17', 'LOGIN', 'Authentication', 'Pengguna berhasil login', '119.10.182.182', '2026-12-02 09:49:06');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('238', '17', 'LOGOUT', 'Authentication', 'Pengguna keluar dari sistem', '119.10.182.182', '2026-12-02 09:50:21');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('239', '19', 'LOGIN', 'Authentication', 'Pengguna berhasil login', '119.10.182.182', '2026-12-02 09:50:25');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('240', '19', 'LOGOUT', 'Authentication', 'Pengguna keluar dari sistem', '119.10.182.182', '2026-12-02 09:50:36');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('241', '17', 'LOGIN', 'Authentication', 'Pengguna berhasil login', '119.10.182.182', '2026-12-02 09:50:38');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('242', '17', 'LOGIN', 'Authentication', 'Pengguna berhasil login', '119.10.182.182', '2026-12-02 09:50:39');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('243', '17', 'LOGOUT', 'Authentication', 'Pengguna keluar dari sistem', '119.10.182.182', '2026-12-02 09:50:56');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('244', '19', 'LOGIN', 'Authentication', 'Pengguna berhasil login', '119.10.182.182', '2026-12-02 09:51:03');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('245', '19', 'CREATE', 'Security Incidents', 'Melaporkan insiden keamanan: flashdisk mencurigakan', '119.10.182.182', '2026-12-02 09:57:46');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('246', '19', 'LOGOUT', 'Authentication', 'Pengguna keluar dari sistem', '119.10.182.182', '2026-12-02 09:57:51');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('247', '17', 'LOGIN', 'Authentication', 'Pengguna berhasil login', '119.10.182.182', '2026-12-02 09:57:56');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('248', '17', 'LOGIN', 'Authentication', 'Pengguna berhasil login', '119.10.182.182', '2026-12-02 09:57:57');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('249', '17', 'LOGOUT', 'Authentication', 'Pengguna keluar dari sistem', '119.10.182.182', '2026-12-02 10:00:02');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('250', '17', 'LOGIN', 'Authentication', 'Pengguna berhasil login', '119.10.182.182', '2026-12-02 10:08:49');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('251', '17', 'LOGOUT', 'Authentication', 'Pengguna keluar dari sistem', '119.10.182.182', '2026-12-02 10:08:57');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('252', '17', 'LOGIN', 'Authentication', 'Pengguna berhasil login', '119.10.182.182', '2026-12-02 10:14:10');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('253', '17', 'CREATE', 'USERS', 'Administrator menambahkan akun pengguna ID 25', '119.10.182.182', '2026-12-02 10:15:24');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('254', '17', 'CREATE', 'EMPLOYEES', 'Administrator menambahkan karyawan EMP-008', '119.10.182.182', '2026-12-02 10:17:00');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('255', '17', 'UPDATE', 'USERS', 'Administrator memperbarui akun pengguna ID 25', '119.10.182.182', '2026-12-02 10:17:24');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('256', '17', 'DELETE', 'USERS', 'Administrator menghapus akun ismail_tech', '119.10.182.182', '2026-12-02 10:17:39');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('257', '17', 'UPDATE', 'EMPLOYEES', 'Administrator memperbarui data karyawan EMP-008', '119.10.182.182', '2026-12-02 10:17:57');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('258', '17', 'UPDATE', 'EMPLOYEES', 'Administrator memperbarui data karyawan EMP-008', '119.10.182.182', '2026-12-02 10:18:16');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('259', '17', 'DELETE', 'EMPLOYEES', 'Administrator menghapus data karyawan EMP-004', '119.10.182.182', '2026-12-02 10:18:35');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('260', '17', 'CREATE', 'CUSTOMERS', 'Administrator menambahkan pelanggan CUS-009', '119.10.182.182', '2026-12-02 10:19:36');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('261', '17', 'LOGOUT', 'Authentication', 'Pengguna keluar dari sistem', '119.10.182.182', '2026-12-02 10:19:56');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('262', '25', 'LOGIN', 'Authentication', 'Pengguna berhasil login', '119.10.182.182', '2026-12-02 10:20:13');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('263', '25', 'LOGOUT', 'Authentication', 'Pengguna keluar dari sistem', '119.10.182.182', '2026-12-02 10:20:25');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('264', '17', 'LOGIN', 'Authentication', 'Pengguna berhasil login', '119.10.182.182', '2026-12-02 10:20:30');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('265', '17', 'UPDATE', 'USERS', 'Administrator memperbarui akun pengguna ID 25', '119.10.182.182', '2026-12-02 10:20:39');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('266', '17', 'LOGOUT', 'Authentication', 'Pengguna keluar dari sistem', '119.10.182.182', '2026-12-02 10:20:42');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('267', '17', 'LOGIN', 'Authentication', 'Pengguna berhasil login', '119.10.182.182', '2026-12-02 10:20:58');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('268', '17', 'UPDATE', 'USERS', 'Administrator memperbarui akun pengguna ID 25', '119.10.182.182', '2026-12-02 10:21:04');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('269', '17', 'CREATE', 'SECURITY_INCIDENTS', 'Insiden keamanan baru dilaporkan dengan ID 15', '119.10.182.182', '2026-12-02 10:22:19');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('270', '17', 'LOGOUT', 'Authentication', 'Pengguna keluar dari sistem', '119.10.182.182', '2026-12-02 10:23:24');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('271', '19', 'LOGIN', 'Authentication', 'Pengguna berhasil login', '119.10.182.182', '2026-12-02 10:23:27');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('272', '19', 'CREATE', 'Security Incidents', 'Melaporkan insiden keamanan: mendapat email mencurigakan yang meminta password database', '119.10.182.182', '2026-12-02 10:24:26');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('273', '19', 'LOGOUT', 'Authentication', 'Pengguna keluar dari sistem', '119.10.182.182', '2026-12-02 10:24:36');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('274', '17', 'LOGIN', 'Authentication', 'Pengguna berhasil login', '119.10.182.182', '2026-12-02 10:24:39');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('275', '17', 'UPDATE', 'SECURITY_INCIDENTS', 'Administrator memperbarui penanganan insiden ID 16 menjadi investigating', '119.10.182.182', '2026-12-02 10:25:27');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('276', '17', 'UPDATE', 'SECURITY_INCIDENTS', 'Administrator memperbarui penanganan insiden ID 16 menjadi resolved', '119.10.182.182', '2026-12-02 10:25:54');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('277', '17', 'UPDATE', 'SECURITY_INCIDENTS', 'Administrator memperbarui penanganan insiden ID 16 menjadi closed', '119.10.182.182', '2026-12-02 10:26:03');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('278', '17', 'LOGOUT', 'Authentication', 'Pengguna keluar dari sistem', '119.10.182.182', '2026-12-02 10:26:10');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('279', '18', 'LOGIN', 'Authentication', 'Pengguna berhasil login', '119.10.182.182', '2026-12-02 10:26:13');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('280', '18', 'CREATE', 'Audit Findings', 'Menambahkan temuan audit: email mencurigakan', '119.10.182.182', '2026-12-02 10:28:40');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('281', '18', 'LOGOUT', 'Authentication', 'Pengguna keluar dari sistem', '119.10.182.182', '2026-12-02 10:28:49');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES ('282', '17', 'LOGIN', 'Authentication', 'Pengguna berhasil login', '119.10.182.182', '2026-12-02 10:28:52');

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
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `backups` (`id`, `created_by`, `filename`, `file_size`, `backup_type`, `status`, `notes`, `created_at`) VALUES ('3', '1', 'sikbd_backup_20261129_192513_7bc1a7.sql', '48018', 'full', 'success', 'Backup database SIKBD berhasil dibuat.', '2026-11-29 10:25:13');
INSERT INTO `backups` (`id`, `created_by`, `filename`, `file_size`, `backup_type`, `status`, `notes`, `created_at`) VALUES ('4', '17', 'sikbd_backup_20261202_105609_65d985.sql', '84519', 'full', 'success', 'Backup database SIKBD berhasil dibuat.', '2026-12-02 07:56:10');
INSERT INTO `backups` (`id`, `created_by`, `filename`, `file_size`, `backup_type`, `status`, `notes`, `created_at`) VALUES ('5', '17', 'sikbd_backup_20261202_124537_f344a6.sql', '95974', 'full', 'success', 'Backup database SIKBD berhasil dibuat.', '2026-12-02 09:45:37');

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
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `customers` (`id`, `customer_code`, `name`, `email`, `phone`, `address`, `status`, `created_at`) VALUES ('4', 'CUS-001', 'Andi', 'andi@gmail.com', '019376372', 'depok', 'active', '2026-11-29 15:31:38');
INSERT INTO `customers` (`id`, `customer_code`, `name`, `email`, `phone`, `address`, `status`, `created_at`) VALUES ('5', 'CUS-002', 'agus setiawa', 'agus@gmail.com', '0837387282733', 'jl.swadaya 1c', 'active', '2026-12-02 07:49:24');
INSERT INTO `customers` (`id`, `customer_code`, `name`, `email`, `phone`, `address`, `status`, `created_at`) VALUES ('6', 'CUSS-003', 'Ambatukam', 'amba@gmail.com', '0097765665', 'ngawi', 'active', '2026-12-02 08:48:28');
INSERT INTO `customers` (`id`, `customer_code`, `name`, `email`, `phone`, `address`, `status`, `created_at`) VALUES ('7', 'CUS-003', 'andika pratama', 'andika@gmail.com', '0943838838748474', 'Jl.kita maju', 'active', '2026-12-02 09:36:16');
INSERT INTO `customers` (`id`, `customer_code`, `name`, `email`, `phone`, `address`, `status`, `created_at`) VALUES ('8', 'CUS-009', 'rafi', 'rafi@gmail.com', '09443983493473', 'Jl.selamat no 78', 'active', '2026-12-02 10:19:36');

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
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `employees` (`id`, `user_id`, `employee_code`, `name`, `department`, `position`, `phone`, `address`, `created_at`) VALUES ('4', NULL, 'EMP-001', 'fais muhamad', 'teknologi', 'staf', '0873737336', 'bandung', '2026-11-29 09:32:38');
INSERT INTO `employees` (`id`, `user_id`, `employee_code`, `name`, `department`, `position`, `phone`, `address`, `created_at`) VALUES ('5', NULL, 'EMP-002', 'syalwi', 'seni', 'spv', '42432443', 'sonoan', '2026-11-29 10:16:42');
INSERT INTO `employees` (`id`, `user_id`, `employee_code`, `name`, `department`, `position`, `phone`, `address`, `created_at`) VALUES ('6', NULL, 'EMP-003', 'Erin winata', 'Teknisi', 'Staf', '20387362727', 'jakarya', '2026-11-29 15:40:15');
INSERT INTO `employees` (`id`, `user_id`, `employee_code`, `name`, `department`, `position`, `phone`, `address`, `created_at`) VALUES ('8', NULL, 'EMP-005', 'TAKESHI UBEY', 'Teknologi informasi', 'Staf it', '90865646464', 'MANUFAKTUR OSAKA', '2026-12-02 08:38:22');
INSERT INTO `employees` (`id`, `user_id`, `employee_code`, `name`, `department`, `position`, `phone`, `address`, `created_at`) VALUES ('9', '23', 'EMP-006', 'eldrin yoga', 'teknologi informasi', 'staf it', '0848474635342674', 'jl.buah no 4', '2026-12-02 09:33:07');
INSERT INTO `employees` (`id`, `user_id`, `employee_code`, `name`, `department`, `position`, `phone`, `address`, `created_at`) VALUES ('10', '25', 'EMP-008', 'rini_runu', 'Human Recrutments', 'hr', '0984093488348973', 'jl.jambu no 87', '2026-12-02 10:17:00');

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
) ENGINE=InnoDB AUTO_INCREMENT=119 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `login_attempts` (`id`, `user_id`, `username`, `ip_address`, `status`, `attempted_at`) VALUES ('1', '1', 'elricodaru@gmail.com', '::1', 'success', '2026-11-29 06:20:33');
INSERT INTO `login_attempts` (`id`, `user_id`, `username`, `ip_address`, `status`, `attempted_at`) VALUES ('2', NULL, 'eurico', '::1', 'failed', '2026-11-29 06:28:19');
INSERT INTO `login_attempts` (`id`, `user_id`, `username`, `ip_address`, `status`, `attempted_at`) VALUES ('3', '1', 'elricodaru@gmail.com', '::1', 'success', '2026-11-29 06:28:33');
INSERT INTO `login_attempts` (`id`, `user_id`, `username`, `ip_address`, `status`, `attempted_at`) VALUES ('4', '1', 'elricodaru@gmail.com', '::1', 'success', '2026-11-29 06:37:05');
INSERT INTO `login_attempts` (`id`, `user_id`, `username`, `ip_address`, `status`, `attempted_at`) VALUES ('5', NULL, 'faismuhamad@gmail.com', '::1', 'success', '2026-11-29 06:49:11');
INSERT INTO `login_attempts` (`id`, `user_id`, `username`, `ip_address`, `status`, `attempted_at`) VALUES ('6', '1', 'elricodaru@gmail.com', '::1', 'success', '2026-11-29 06:49:45');
INSERT INTO `login_attempts` (`id`, `user_id`, `username`, `ip_address`, `status`, `attempted_at`) VALUES ('7', NULL, 'faismuhamad@gmail.com', '::1', 'failed', '2026-11-29 06:50:25');
INSERT INTO `login_attempts` (`id`, `user_id`, `username`, `ip_address`, `status`, `attempted_at`) VALUES ('8', '1', 'elricodaru@gmail.com', '::1', 'success', '2026-11-29 06:50:42');
INSERT INTO `login_attempts` (`id`, `user_id`, `username`, `ip_address`, `status`, `attempted_at`) VALUES ('9', NULL, 'faismuhamad@gmail.com', '::1', 'success', '2026-11-29 06:51:44');
INSERT INTO `login_attempts` (`id`, `user_id`, `username`, `ip_address`, `status`, `attempted_at`) VALUES ('10', '1', 'elricodaru@gmail.com', '::1', 'success', '2026-11-29 06:52:11');
INSERT INTO `login_attempts` (`id`, `user_id`, `username`, `ip_address`, `status`, `attempted_at`) VALUES ('11', NULL, 'ubed@gmail.com', '::1', 'success', '2026-11-29 06:53:56');
INSERT INTO `login_attempts` (`id`, `user_id`, `username`, `ip_address`, `status`, `attempted_at`) VALUES ('12', '1', 'elricodaru@gmail.com', '::1', 'success', '2026-11-29 06:54:19');
INSERT INTO `login_attempts` (`id`, `user_id`, `username`, `ip_address`, `status`, `attempted_at`) VALUES ('13', NULL, 'ubedilah', '::1', 'success', '2026-11-29 07:53:59');
INSERT INTO `login_attempts` (`id`, `user_id`, `username`, `ip_address`, `status`, `attempted_at`) VALUES ('14', '1', 'elricodaru@gmail.com', '::1', 'success', '2026-11-29 07:58:02');
INSERT INTO `login_attempts` (`id`, `user_id`, `username`, `ip_address`, `status`, `attempted_at`) VALUES ('15', '1', 'elricodaru@gmail.com', '::1', 'failed', '2026-11-29 07:58:22');
INSERT INTO `login_attempts` (`id`, `user_id`, `username`, `ip_address`, `status`, `attempted_at`) VALUES ('16', '1', 'elricodaru@gmail.com', '::1', 'success', '2026-11-29 07:58:34');
INSERT INTO `login_attempts` (`id`, `user_id`, `username`, `ip_address`, `status`, `attempted_at`) VALUES ('17', NULL, 'fais', '::1', 'success', '2026-11-29 07:59:48');
INSERT INTO `login_attempts` (`id`, `user_id`, `username`, `ip_address`, `status`, `attempted_at`) VALUES ('18', '1', 'elricodaru@gmail.com', '::1', 'success', '2026-11-29 08:00:00');
INSERT INTO `login_attempts` (`id`, `user_id`, `username`, `ip_address`, `status`, `attempted_at`) VALUES ('19', NULL, 'ubed', '::1', 'success', '2026-11-29 08:00:50');
INSERT INTO `login_attempts` (`id`, `user_id`, `username`, `ip_address`, `status`, `attempted_at`) VALUES ('20', NULL, 'fais', '::1', 'success', '2026-11-29 08:02:57');
INSERT INTO `login_attempts` (`id`, `user_id`, `username`, `ip_address`, `status`, `attempted_at`) VALUES ('21', NULL, 'ubed', '::1', 'success', '2026-11-29 08:06:32');
INSERT INTO `login_attempts` (`id`, `user_id`, `username`, `ip_address`, `status`, `attempted_at`) VALUES ('22', NULL, 'ubed', '::1', 'success', '2026-11-29 08:11:19');
INSERT INTO `login_attempts` (`id`, `user_id`, `username`, `ip_address`, `status`, `attempted_at`) VALUES ('23', '1', 'elricodaru@gmail.com', '::1', 'success', '2026-11-29 08:11:50');
INSERT INTO `login_attempts` (`id`, `user_id`, `username`, `ip_address`, `status`, `attempted_at`) VALUES ('24', '13', 'fais', '::1', 'success', '2026-11-29 08:52:28');
INSERT INTO `login_attempts` (`id`, `user_id`, `username`, `ip_address`, `status`, `attempted_at`) VALUES ('25', '1', 'elricodaru@gmail.com', '::1', 'success', '2026-11-29 08:52:47');
INSERT INTO `login_attempts` (`id`, `user_id`, `username`, `ip_address`, `status`, `attempted_at`) VALUES ('26', '1', 'elricodaru@gmail.com', '::1', 'success', '2026-11-29 10:12:48');
INSERT INTO `login_attempts` (`id`, `user_id`, `username`, `ip_address`, `status`, `attempted_at`) VALUES ('27', '13', 'fais', '::1', 'success', '2026-11-29 10:13:11');
INSERT INTO `login_attempts` (`id`, `user_id`, `username`, `ip_address`, `status`, `attempted_at`) VALUES ('28', '14', 'ubed', '::1', 'success', '2026-11-29 10:13:25');
INSERT INTO `login_attempts` (`id`, `user_id`, `username`, `ip_address`, `status`, `attempted_at`) VALUES ('29', '1', 'elricodaru@gmail.com', '::1', 'failed', '2026-11-29 10:13:42');
INSERT INTO `login_attempts` (`id`, `user_id`, `username`, `ip_address`, `status`, `attempted_at`) VALUES ('30', NULL, 'eurico', '::1', 'failed', '2026-11-29 10:15:04');
INSERT INTO `login_attempts` (`id`, `user_id`, `username`, `ip_address`, `status`, `attempted_at`) VALUES ('31', '1', 'elricodaru@gmail.com', '::1', 'success', '2026-11-29 10:15:16');
INSERT INTO `login_attempts` (`id`, `user_id`, `username`, `ip_address`, `status`, `attempted_at`) VALUES ('32', '13', 'fais', '::1', 'success', '2026-11-29 10:22:04');
INSERT INTO `login_attempts` (`id`, `user_id`, `username`, `ip_address`, `status`, `attempted_at`) VALUES ('33', '14', 'ubed', '::1', 'success', '2026-11-29 10:22:33');
INSERT INTO `login_attempts` (`id`, `user_id`, `username`, `ip_address`, `status`, `attempted_at`) VALUES ('34', '1', 'elricodaru@gmail.com', '::1', 'failed', '2026-11-29 10:23:03');
INSERT INTO `login_attempts` (`id`, `user_id`, `username`, `ip_address`, `status`, `attempted_at`) VALUES ('35', '1', 'elricodaru@gmail.com', '::1', 'success', '2026-11-29 10:23:18');
INSERT INTO `login_attempts` (`id`, `user_id`, `username`, `ip_address`, `status`, `attempted_at`) VALUES ('36', '1', 'elricodaru@gmail.com', '112.215.45.55', 'success', '2026-11-29 12:05:30');
INSERT INTO `login_attempts` (`id`, `user_id`, `username`, `ip_address`, `status`, `attempted_at`) VALUES ('37', '1', 'elricodaru@gmail.com', '103.130.18.73', 'failed', '2026-11-29 15:19:29');
INSERT INTO `login_attempts` (`id`, `user_id`, `username`, `ip_address`, `status`, `attempted_at`) VALUES ('38', '1', 'elricodaru@gmail.com', '103.130.18.73', 'success', '2026-11-29 15:20:17');
INSERT INTO `login_attempts` (`id`, `user_id`, `username`, `ip_address`, `status`, `attempted_at`) VALUES ('39', '1', 'elricodaru@gmail.com', '103.130.18.73', 'success', '2026-11-29 15:20:55');
INSERT INTO `login_attempts` (`id`, `user_id`, `username`, `ip_address`, `status`, `attempted_at`) VALUES ('40', '1', 'elricodaru@gmail.com', '119.10.182.182', 'success', '2026-11-29 15:29:37');
INSERT INTO `login_attempts` (`id`, `user_id`, `username`, `ip_address`, `status`, `attempted_at`) VALUES ('41', NULL, 'edojomok1@gmail.com', '140.213.49.215', 'failed', '2026-11-29 15:30:08');
INSERT INTO `login_attempts` (`id`, `user_id`, `username`, `ip_address`, `status`, `attempted_at`) VALUES ('42', '1', 'elricodaru@gmail.com', '140.213.37.2', 'success', '2026-11-29 15:31:12');
INSERT INTO `login_attempts` (`id`, `user_id`, `username`, `ip_address`, `status`, `attempted_at`) VALUES ('43', '16', 'Andy', '112.215.151.62', 'failed', '2026-11-29 15:49:18');
INSERT INTO `login_attempts` (`id`, `user_id`, `username`, `ip_address`, `status`, `attempted_at`) VALUES ('44', '16', 'Andy', '112.215.151.62', 'failed', '2026-11-29 15:49:24');
INSERT INTO `login_attempts` (`id`, `user_id`, `username`, `ip_address`, `status`, `attempted_at`) VALUES ('45', NULL, 'Andy Pamungkas', '112.215.151.62', 'failed', '2026-11-29 15:49:54');
INSERT INTO `login_attempts` (`id`, `user_id`, `username`, `ip_address`, `status`, `attempted_at`) VALUES ('46', '16', 'Andy', '112.215.151.62', 'success', '2026-11-29 15:50:19');
INSERT INTO `login_attempts` (`id`, `user_id`, `username`, `ip_address`, `status`, `attempted_at`) VALUES ('47', '1', 'elricodaru@gmail.com', '103.130.18.73', 'success', '2026-11-29 15:57:38');
INSERT INTO `login_attempts` (`id`, `user_id`, `username`, `ip_address`, `status`, `attempted_at`) VALUES ('48', '14', 'ubed', '103.130.18.73', 'success', '2026-11-29 16:01:22');
INSERT INTO `login_attempts` (`id`, `user_id`, `username`, `ip_address`, `status`, `attempted_at`) VALUES ('49', '1', 'elricodaru@gmail.com', '103.130.18.73', 'success', '2026-11-29 16:04:17');
INSERT INTO `login_attempts` (`id`, `user_id`, `username`, `ip_address`, `status`, `attempted_at`) VALUES ('50', '14', 'ubed', '103.130.18.73', 'success', '2026-11-29 16:06:18');
INSERT INTO `login_attempts` (`id`, `user_id`, `username`, `ip_address`, `status`, `attempted_at`) VALUES ('51', '14', 'ubed', '103.130.18.73', 'failed', '2026-11-29 16:09:31');
INSERT INTO `login_attempts` (`id`, `user_id`, `username`, `ip_address`, `status`, `attempted_at`) VALUES ('52', '14', 'ubed', '103.130.18.73', 'success', '2026-11-29 16:09:48');
INSERT INTO `login_attempts` (`id`, `user_id`, `username`, `ip_address`, `status`, `attempted_at`) VALUES ('53', '14', 'ubed', '103.130.18.73', 'success', '2026-11-29 16:42:43');
INSERT INTO `login_attempts` (`id`, `user_id`, `username`, `ip_address`, `status`, `attempted_at`) VALUES ('54', '1', 'elricodaru@gmail.com', '119.10.182.182', 'success', '2026-11-30 09:13:08');
INSERT INTO `login_attempts` (`id`, `user_id`, `username`, `ip_address`, `status`, `attempted_at`) VALUES ('55', NULL, 'eurico', '119.10.182.182', 'failed', '2026-11-30 09:14:39');
INSERT INTO `login_attempts` (`id`, `user_id`, `username`, `ip_address`, `status`, `attempted_at`) VALUES ('56', '1', 'elricodaru@gmail.com', '119.10.182.182', 'failed', '2026-11-30 09:14:49');
INSERT INTO `login_attempts` (`id`, `user_id`, `username`, `ip_address`, `status`, `attempted_at`) VALUES ('57', '1', 'elricodaru@gmail.com', '119.10.182.182', 'success', '2026-11-30 09:15:00');
INSERT INTO `login_attempts` (`id`, `user_id`, `username`, `ip_address`, `status`, `attempted_at`) VALUES ('58', '1', 'elricodaru@gmail.com', '119.10.182.182', 'failed', '2026-11-30 09:23:36');
INSERT INTO `login_attempts` (`id`, `user_id`, `username`, `ip_address`, `status`, `attempted_at`) VALUES ('59', '1', 'elricodaru@gmail.com', '119.10.182.182', 'success', '2026-11-30 09:23:44');
INSERT INTO `login_attempts` (`id`, `user_id`, `username`, `ip_address`, `status`, `attempted_at`) VALUES ('60', '1', 'admin_sikbd', '119.10.182.182', 'success', '2026-11-30 09:26:41');
INSERT INTO `login_attempts` (`id`, `user_id`, `username`, `ip_address`, `status`, `attempted_at`) VALUES ('61', '1', 'admin_sikbd', '119.10.182.100', 'success', '2026-12-01 02:13:22');
INSERT INTO `login_attempts` (`id`, `user_id`, `username`, `ip_address`, `status`, `attempted_at`) VALUES ('62', '1', 'admin_sikbd', '119.10.182.100', 'success', '2026-12-01 21:35:33');
INSERT INTO `login_attempts` (`id`, `user_id`, `username`, `ip_address`, `status`, `attempted_at`) VALUES ('63', '1', 'admin_sikbd', '119.10.182.100', 'failed', '2026-12-01 21:35:47');
INSERT INTO `login_attempts` (`id`, `user_id`, `username`, `ip_address`, `status`, `attempted_at`) VALUES ('64', '1', 'admin_sikbd', '119.10.182.100', 'failed', '2026-12-01 21:35:55');
INSERT INTO `login_attempts` (`id`, `user_id`, `username`, `ip_address`, `status`, `attempted_at`) VALUES ('65', '1', 'admin_sikbd', '119.10.182.100', 'failed', '2026-12-01 21:36:02');
INSERT INTO `login_attempts` (`id`, `user_id`, `username`, `ip_address`, `status`, `attempted_at`) VALUES ('66', '1', 'admin_sikbd', '119.10.182.100', 'failed', '2026-12-01 21:36:09');
INSERT INTO `login_attempts` (`id`, `user_id`, `username`, `ip_address`, `status`, `attempted_at`) VALUES ('67', '1', 'admin_sikbd', '119.10.182.100', 'failed', '2026-12-01 21:36:15');
INSERT INTO `login_attempts` (`id`, `user_id`, `username`, `ip_address`, `status`, `attempted_at`) VALUES ('68', NULL, 'admin_sikbd', '119.10.182.100', 'blocked', '2026-12-01 21:36:24');
INSERT INTO `login_attempts` (`id`, `user_id`, `username`, `ip_address`, `status`, `attempted_at`) VALUES ('69', '14', 'ubed@gmail.com', '112.215.238.50', 'failed', '2026-12-01 21:39:07');
INSERT INTO `login_attempts` (`id`, `user_id`, `username`, `ip_address`, `status`, `attempted_at`) VALUES ('70', '17', 'demo_admin', '119.10.182.182', 'success', '2026-12-02 06:06:57');
INSERT INTO `login_attempts` (`id`, `user_id`, `username`, `ip_address`, `status`, `attempted_at`) VALUES ('71', '19', 'demo_user', '119.10.182.182', 'success', '2026-12-02 06:15:04');
INSERT INTO `login_attempts` (`id`, `user_id`, `username`, `ip_address`, `status`, `attempted_at`) VALUES ('72', '18', 'demo_auditor', '119.10.182.182', 'success', '2026-12-02 06:15:36');
INSERT INTO `login_attempts` (`id`, `user_id`, `username`, `ip_address`, `status`, `attempted_at`) VALUES ('73', '17', 'demo_admin', '119.10.182.182', 'success', '2026-12-02 06:27:20');
INSERT INTO `login_attempts` (`id`, `user_id`, `username`, `ip_address`, `status`, `attempted_at`) VALUES ('74', '19', 'demo_user', '119.10.182.182', 'success', '2026-12-02 06:30:04');
INSERT INTO `login_attempts` (`id`, `user_id`, `username`, `ip_address`, `status`, `attempted_at`) VALUES ('75', '17', 'demo_admin', '119.10.182.182', 'success', '2026-12-02 06:30:44');
INSERT INTO `login_attempts` (`id`, `user_id`, `username`, `ip_address`, `status`, `attempted_at`) VALUES ('76', '18', 'demo_auditor', '114.79.49.163', 'success', '2026-12-02 07:24:14');
INSERT INTO `login_attempts` (`id`, `user_id`, `username`, `ip_address`, `status`, `attempted_at`) VALUES ('77', '17', 'demo_admin', '119.10.182.182', 'success', '2026-12-02 07:24:25');
INSERT INTO `login_attempts` (`id`, `user_id`, `username`, `ip_address`, `status`, `attempted_at`) VALUES ('78', '14', 'ubed', '103.130.18.73', 'success', '2026-12-02 07:24:59');
INSERT INTO `login_attempts` (`id`, `user_id`, `username`, `ip_address`, `status`, `attempted_at`) VALUES ('79', '19', 'demo_user', '103.130.18.73', 'success', '2026-12-02 07:27:58');
INSERT INTO `login_attempts` (`id`, `user_id`, `username`, `ip_address`, `status`, `attempted_at`) VALUES ('80', '18', 'demo_auditor', '119.10.182.182', 'success', '2026-12-02 07:31:33');
INSERT INTO `login_attempts` (`id`, `user_id`, `username`, `ip_address`, `status`, `attempted_at`) VALUES ('81', '19', 'demo_user', '119.10.182.182', 'success', '2026-12-02 07:31:50');
INSERT INTO `login_attempts` (`id`, `user_id`, `username`, `ip_address`, `status`, `attempted_at`) VALUES ('82', '17', 'demo_admin', '119.10.182.182', 'success', '2026-12-02 07:40:22');
INSERT INTO `login_attempts` (`id`, `user_id`, `username`, `ip_address`, `status`, `attempted_at`) VALUES ('83', '17', 'demo_admin', '119.10.182.182', 'success', '2026-12-02 07:42:10');
INSERT INTO `login_attempts` (`id`, `user_id`, `username`, `ip_address`, `status`, `attempted_at`) VALUES ('84', '17', 'demo_admin', '119.10.182.182', 'success', '2026-12-02 07:44:24');
INSERT INTO `login_attempts` (`id`, `user_id`, `username`, `ip_address`, `status`, `attempted_at`) VALUES ('85', '17', 'demo_admin', '140.213.0.213', 'success', '2026-12-02 07:46:32');
INSERT INTO `login_attempts` (`id`, `user_id`, `username`, `ip_address`, `status`, `attempted_at`) VALUES ('86', NULL, 'test_nama', '119.10.182.182', 'failed', '2026-12-02 07:46:47');
INSERT INTO `login_attempts` (`id`, `user_id`, `username`, `ip_address`, `status`, `attempted_at`) VALUES ('87', '17', 'demo_admin', '119.10.182.182', 'success', '2026-12-02 07:46:53');
INSERT INTO `login_attempts` (`id`, `user_id`, `username`, `ip_address`, `status`, `attempted_at`) VALUES ('88', '17', 'demo_admin', '140.213.0.213', 'success', '2026-12-02 07:47:13');
INSERT INTO `login_attempts` (`id`, `user_id`, `username`, `ip_address`, `status`, `attempted_at`) VALUES ('89', NULL, 'test_nama', '119.10.182.182', 'success', '2026-12-02 07:47:15');
INSERT INTO `login_attempts` (`id`, `user_id`, `username`, `ip_address`, `status`, `attempted_at`) VALUES ('90', '17', 'demo_admin', '119.10.182.182', 'success', '2026-12-02 07:47:28');
INSERT INTO `login_attempts` (`id`, `user_id`, `username`, `ip_address`, `status`, `attempted_at`) VALUES ('91', '18', 'demo_auditor', '103.130.18.73', 'success', '2026-12-02 07:56:44');
INSERT INTO `login_attempts` (`id`, `user_id`, `username`, `ip_address`, `status`, `attempted_at`) VALUES ('92', '17', 'demo_admin', '119.10.182.182', 'success', '2026-12-02 08:13:52');
INSERT INTO `login_attempts` (`id`, `user_id`, `username`, `ip_address`, `status`, `attempted_at`) VALUES ('93', '17', 'demo_admin', '103.130.18.73', 'success', '2026-12-02 08:15:09');
INSERT INTO `login_attempts` (`id`, `user_id`, `username`, `ip_address`, `status`, `attempted_at`) VALUES ('94', '19', 'demo_user', '103.130.18.115', 'success', '2026-12-02 08:20:03');
INSERT INTO `login_attempts` (`id`, `user_id`, `username`, `ip_address`, `status`, `attempted_at`) VALUES ('95', '19', 'demo_user', '113.211.140.210', 'success', '2026-12-02 09:17:04');
INSERT INTO `login_attempts` (`id`, `user_id`, `username`, `ip_address`, `status`, `attempted_at`) VALUES ('96', NULL, 'testt@gmail.com', '119.10.182.182', 'success', '2026-12-02 09:24:05');
INSERT INTO `login_attempts` (`id`, `user_id`, `username`, `ip_address`, `status`, `attempted_at`) VALUES ('97', '17', 'demo_admin', '119.10.182.182', 'success', '2026-12-02 09:27:49');
INSERT INTO `login_attempts` (`id`, `user_id`, `username`, `ip_address`, `status`, `attempted_at`) VALUES ('98', NULL, 'testt@gmail.com', '119.10.182.182', 'failed', '2026-12-02 09:28:11');
INSERT INTO `login_attempts` (`id`, `user_id`, `username`, `ip_address`, `status`, `attempted_at`) VALUES ('99', NULL, 'testt@gmail.com', '119.10.182.182', 'failed', '2026-12-02 09:28:11');
INSERT INTO `login_attempts` (`id`, `user_id`, `username`, `ip_address`, `status`, `attempted_at`) VALUES ('100', '17', 'demo_admin', '119.10.182.182', 'success', '2026-12-02 09:28:15');
INSERT INTO `login_attempts` (`id`, `user_id`, `username`, `ip_address`, `status`, `attempted_at`) VALUES ('101', '18', 'demo_auditor', '119.10.182.182', 'success', '2026-12-02 09:45:45');
INSERT INTO `login_attempts` (`id`, `user_id`, `username`, `ip_address`, `status`, `attempted_at`) VALUES ('102', '17', 'demo_admin', '119.10.182.182', 'success', '2026-12-02 09:49:06');
INSERT INTO `login_attempts` (`id`, `user_id`, `username`, `ip_address`, `status`, `attempted_at`) VALUES ('103', '19', 'demo_user', '119.10.182.182', 'success', '2026-12-02 09:50:25');
INSERT INTO `login_attempts` (`id`, `user_id`, `username`, `ip_address`, `status`, `attempted_at`) VALUES ('104', '17', 'demo_admin', '119.10.182.182', 'success', '2026-12-02 09:50:38');
INSERT INTO `login_attempts` (`id`, `user_id`, `username`, `ip_address`, `status`, `attempted_at`) VALUES ('105', '17', 'demo_admin', '119.10.182.182', 'success', '2026-12-02 09:50:39');
INSERT INTO `login_attempts` (`id`, `user_id`, `username`, `ip_address`, `status`, `attempted_at`) VALUES ('106', '19', 'demo_user', '119.10.182.182', 'success', '2026-12-02 09:51:03');
INSERT INTO `login_attempts` (`id`, `user_id`, `username`, `ip_address`, `status`, `attempted_at`) VALUES ('107', '17', 'demo_admin', '119.10.182.182', 'success', '2026-12-02 09:57:56');
INSERT INTO `login_attempts` (`id`, `user_id`, `username`, `ip_address`, `status`, `attempted_at`) VALUES ('108', '17', 'demo_admin', '119.10.182.182', 'success', '2026-12-02 09:57:57');
INSERT INTO `login_attempts` (`id`, `user_id`, `username`, `ip_address`, `status`, `attempted_at`) VALUES ('109', '17', 'demo_admin', '119.10.182.182', 'success', '2026-12-02 10:08:49');
INSERT INTO `login_attempts` (`id`, `user_id`, `username`, `ip_address`, `status`, `attempted_at`) VALUES ('110', '17', 'demo_admin', '119.10.182.182', 'success', '2026-12-02 10:14:10');
INSERT INTO `login_attempts` (`id`, `user_id`, `username`, `ip_address`, `status`, `attempted_at`) VALUES ('111', '25', 'rini_hr', '119.10.182.182', 'success', '2026-12-02 10:20:13');
INSERT INTO `login_attempts` (`id`, `user_id`, `username`, `ip_address`, `status`, `attempted_at`) VALUES ('112', '17', 'demo_admin', '119.10.182.182', 'success', '2026-12-02 10:20:30');
INSERT INTO `login_attempts` (`id`, `user_id`, `username`, `ip_address`, `status`, `attempted_at`) VALUES ('113', '25', 'rini_hr', '119.10.182.182', 'failed', '2026-12-02 10:20:52');
INSERT INTO `login_attempts` (`id`, `user_id`, `username`, `ip_address`, `status`, `attempted_at`) VALUES ('114', '17', 'demo_admin', '119.10.182.182', 'success', '2026-12-02 10:20:58');
INSERT INTO `login_attempts` (`id`, `user_id`, `username`, `ip_address`, `status`, `attempted_at`) VALUES ('115', '19', 'demo_user', '119.10.182.182', 'success', '2026-12-02 10:23:27');
INSERT INTO `login_attempts` (`id`, `user_id`, `username`, `ip_address`, `status`, `attempted_at`) VALUES ('116', '17', 'demo_admin', '119.10.182.182', 'success', '2026-12-02 10:24:39');
INSERT INTO `login_attempts` (`id`, `user_id`, `username`, `ip_address`, `status`, `attempted_at`) VALUES ('117', '18', 'demo_auditor', '119.10.182.182', 'success', '2026-12-02 10:26:13');
INSERT INTO `login_attempts` (`id`, `user_id`, `username`, `ip_address`, `status`, `attempted_at`) VALUES ('118', '17', 'demo_admin', '119.10.182.182', 'success', '2026-12-02 10:28:52');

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

INSERT INTO `roles` (`id`, `name`, `description`, `created_at`) VALUES ('1', 'admin', 'Administrator sistem', '2026-11-29 06:02:21');
INSERT INTO `roles` (`id`, `name`, `description`, `created_at`) VALUES ('2', 'auditor', 'Pemeriksa keamanan database', '2026-11-29 06:02:21');
INSERT INTO `roles` (`id`, `name`, `description`, `created_at`) VALUES ('3', 'user', 'Pengguna umum', '2026-11-29 06:02:21');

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
) ENGINE=InnoDB AUTO_INCREMENT=17 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `security_incidents` (`id`, `reported_by`, `title`, `description`, `severity`, `status`, `resolution`, `reported_at`, `resolved_at`) VALUES ('6', NULL, 'percobaan login mencurigakan', 'tadi malam ada aktivitas mencurigakan', 'critical', 'closed', 'ternyata ada orang iseng', '2026-11-29 10:17:30', '2026-11-29 19:18:02');
INSERT INTO `security_incidents` (`id`, `reported_by`, `title`, `description`, `severity`, `status`, `resolution`, `reported_at`, `resolved_at`) VALUES ('7', '14', 'asikkkkkk', 'asikkkkk', 'critical', 'open', NULL, '2026-11-29 10:22:50', NULL);
INSERT INTO `security_incidents` (`id`, `reported_by`, `title`, `description`, `severity`, `status`, `resolution`, `reported_at`, `resolved_at`) VALUES ('8', NULL, 'pencurian sistem', 'semalam ada yg mencoba buat mencuri sistem kantor.', 'critical', 'open', NULL, '2026-11-29 15:35:54', NULL);
INSERT INTO `security_incidents` (`id`, `reported_by`, `title`, `description`, `severity`, `status`, `resolution`, `reported_at`, `resolved_at`) VALUES ('9', '19', 'ada yg manjat gedung', 'ada seseorang yg memanjat gedung aula di tengah malam.', 'medium', 'open', 'tonjok pelakunya', '2026-12-02 07:31:00', NULL);
INSERT INTO `security_incidents` (`id`, `reported_by`, `title`, `description`, `severity`, `status`, `resolution`, `reported_at`, `resolved_at`) VALUES ('10', '19', 'ada yg manjat gedung', 'ada seseorang yg memanjat gedung aula di tengah malam.', 'medium', 'open', NULL, '2026-12-02 07:31:00', NULL);
INSERT INTO `security_incidents` (`id`, `reported_by`, `title`, `description`, `severity`, `status`, `resolution`, `reported_at`, `resolved_at`) VALUES ('11', '19', 'percobaan login 10 kali', 'ada yang mencoba login ke akun saya selama 10 kali', 'medium', 'investigating', NULL, '2026-12-02 07:40:13', NULL);
INSERT INTO `security_incidents` (`id`, `reported_by`, `title`, `description`, `severity`, `status`, `resolution`, `reported_at`, `resolved_at`) VALUES ('12', NULL, 'backup database tidak rutin', 'backup database tidak rutin akan menyebabkan kehilangan semua data disaat server tiba tiba kendala', 'medium', 'investigating', 'sedang diselidiki', '2026-12-02 07:52:05', NULL);
INSERT INTO `security_incidents` (`id`, `reported_by`, `title`, `description`, `severity`, `status`, `resolution`, `reported_at`, `resolved_at`) VALUES ('13', NULL, 'akun pegawai lama masih aktif', 'akun milik pegawai lama yang sudah resign masih aktif dan dapat menyebabkan kebocoran sistem', 'high', 'closed', 'sudah menonaktifkan akun', '2026-12-02 09:39:44', '2026-12-02 12:40:27');
INSERT INTO `security_incidents` (`id`, `reported_by`, `title`, `description`, `severity`, `status`, `resolution`, `reported_at`, `resolved_at`) VALUES ('14', '19', 'flashdisk mencurigakan', 'saya menggunakan flashdik orang lain untuk memindahkan dokumen ke komputer perusahaan', 'high', 'open', NULL, '2026-12-02 09:57:46', NULL);
INSERT INTO `security_incidents` (`id`, `reported_by`, `title`, `description`, `severity`, `status`, `resolution`, `reported_at`, `resolved_at`) VALUES ('15', NULL, 'ada percobaan login ke database berkali kali', 'hari ini ada lebih dari 50 kali percobaan ke database internal perusahaan', 'critical', 'open', NULL, '2026-12-02 10:22:19', NULL);
INSERT INTO `security_incidents` (`id`, `reported_by`, `title`, `description`, `severity`, `status`, `resolution`, `reported_at`, `resolved_at`) VALUES ('16', '19', 'mendapat email mencurigakan yang meminta password database', 'muncul notifikasi di akun yang meminta password internal database', 'critical', 'closed', 'sudah selesai ditangani oleh tim it', '2026-12-02 10:24:26', '2026-12-02 13:25:53');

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
) ENGINE=InnoDB AUTO_INCREMENT=26 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `users` (`id`, `role_id`, `username`, `email`, `password`, `full_name`, `status`, `last_login`, `created_at`, `updated_at`) VALUES ('1', '1', 'admin_sikbd', 'arunika@gmail.com', '$2y$12$6FPqed6JAnBzT.oSGWlWgeDR5NrYRvLYTTsYQUKusw6xpM8QlK8d.', 'arunika', 'active', '2026-12-01 21:35:33', '2026-11-29 06:19:55', '2026-12-01 21:35:33');
INSERT INTO `users` (`id`, `role_id`, `username`, `email`, `password`, `full_name`, `status`, `last_login`, `created_at`, `updated_at`) VALUES ('13', '2', 'fais', 'fais@gmail.com', '$2y$12$HcgKbjc3cpD3lLuFyLAFVeTJVMbnK8dMA.RzuKzIOmA.savld0EeO', 'fais', 'active', '2026-11-30 01:22:04', '2026-11-29 08:52:18', '2026-11-29 10:22:04');
INSERT INTO `users` (`id`, `role_id`, `username`, `email`, `password`, `full_name`, `status`, `last_login`, `created_at`, `updated_at`) VALUES ('14', '2', 'ubed', 'ubed@gmail.com', '$2y$12$nCZTEeW7s2bhEvZLw3REauhgqX8K3JW55hAu7/qRQ93hOF/.RFbK2', 'ubed', 'active', '2026-12-02 07:24:59', '2026-11-29 08:53:19', '2026-12-02 07:24:59');
INSERT INTO `users` (`id`, `role_id`, `username`, `email`, `password`, `full_name`, `status`, `last_login`, `created_at`, `updated_at`) VALUES ('16', '3', 'Andy', 'andypamung@gmail.com', '$2y$12$Mj1fqSMAnBrmNKET9XpIrec2AmQb5Ee/15c4rsOTF2WfXDk.OPZgC', 'Andy Pamungkas', 'active', '2026-11-29 15:50:19', '2026-11-29 15:47:08', '2026-11-29 15:50:19');
INSERT INTO `users` (`id`, `role_id`, `username`, `email`, `password`, `full_name`, `status`, `last_login`, `created_at`, `updated_at`) VALUES ('17', '1', 'demo_admin', 'demo.admin@sikbd.test', '$2y$12$HI7wqNsJfDHomFaX.kOzzOiGF/4GCj0Qo1TQ8AwVy0sRMFblAzJ2a', 'Demo Administrator', 'active', '2026-12-02 10:28:52', '2026-12-02 06:03:09', '2026-12-02 10:28:52');
INSERT INTO `users` (`id`, `role_id`, `username`, `email`, `password`, `full_name`, `status`, `last_login`, `created_at`, `updated_at`) VALUES ('18', '2', 'demo_auditor', 'demo.auditor@sikbd.test', '$2y$12$HI7wqNsJfDHomFaX.kOzzOiGF/4GCj0Qo1TQ8AwVy0sRMFblAzJ2a', 'Demo Auditor', 'active', '2026-12-02 10:26:13', '2026-12-02 06:03:09', '2026-12-02 10:26:13');
INSERT INTO `users` (`id`, `role_id`, `username`, `email`, `password`, `full_name`, `status`, `last_login`, `created_at`, `updated_at`) VALUES ('19', '3', 'demo_user', 'demo.user@sikbd.test', '$2y$12$HI7wqNsJfDHomFaX.kOzzOiGF/4GCj0Qo1TQ8AwVy0sRMFblAzJ2a', 'Demo Pengguna', 'active', '2026-12-02 10:23:27', '2026-12-02 06:03:09', '2026-12-02 10:23:27');
INSERT INTO `users` (`id`, `role_id`, `username`, `email`, `password`, `full_name`, `status`, `last_login`, `created_at`, `updated_at`) VALUES ('20', '3', '123456789098', '123456789098@gmail.com', '$2y$12$LZJ8DHLcV.bUJ4rP8PGENuiKac/i50/3plYP66X6oM0JoMox5bPxu', 'ubed', 'active', NULL, '2026-12-02 06:09:31', '2026-12-02 06:09:31');
INSERT INTO `users` (`id`, `role_id`, `username`, `email`, `password`, `full_name`, `status`, `last_login`, `created_at`, `updated_at`) VALUES ('23', '3', 'eldrin_staf', 'eldrin@gmail.com', '$2y$12$lRriqnqaPBwXkr7NaJUwTu4h52.uXR.BgKS0jIpGfTmqLkgpV7wTW', 'eldrin yoga', 'active', NULL, '2026-12-02 09:23:07', '2026-12-02 09:23:07');
INSERT INTO `users` (`id`, `role_id`, `username`, `email`, `password`, `full_name`, `status`, `last_login`, `created_at`, `updated_at`) VALUES ('25', '3', 'rini_hr', 'rini@gmail.com', '$2y$12$cj.UeBr6yyybCw0yi4djzeHtPchfNoceRqFE3YSI4M/GNktVFTnQu', 'rini runu', 'active', '2026-12-02 10:20:13', '2026-12-02 10:15:24', '2026-12-02 10:21:04');

SET FOREIGN_KEY_CHECKS=1;
