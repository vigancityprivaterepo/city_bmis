-- Official receipt (OR) booklets, so Issue clearance can number receipts automatically.
-- Each row is one pre-printed booklet: its first and last OR number and the next one to use.
-- Booklets are used in the order they were added; when one runs out the next takes over.
-- Managed from Clearance & Forms > OR numbering (Clearance_and_Forms/ORSettings.php).
--
-- To undo:
--   DROP TABLE `or_booklet`;
CREATE TABLE IF NOT EXISTS `or_booklet` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `first_no` bigint(20) unsigned NOT NULL,
  `last_no` bigint(20) unsigned NOT NULL,
  `next_no` bigint(20) unsigned NOT NULL,
  `digits` tinyint(3) unsigned NOT NULL DEFAULT 0 COMMENT 'zero-padded width, e.g. 7 prints 12345 as 0012345',
  `created_by` varchar(100) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
