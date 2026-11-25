-- When each backup of this barangay's database was downloaded, by whom and how large,
-- so Account > Backup can show the last one. New table only; no existing data is changed.
--
-- To undo:
--   DROP TABLE `backup_log`;
CREATE TABLE IF NOT EXISTS `backup_log` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `made_at` datetime NOT NULL,
  `made_by` varchar(100) DEFAULT NULL,
  `tables` smallint(5) unsigned NOT NULL DEFAULT 0,
  `size_bytes` bigint(20) unsigned NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`),
  KEY `made_at` (`made_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
