-- Ordinances & Resolutions: the Sangguniang Barangay's record of its sessions and of
-- the measures it passes. New tables only; no existing data is changed.
--
--   sb_session             one row per session (regular or special) with its minutes
--   sb_session_attendance  who was present or absent at a session. The name is stored
--                          as it was then, so the record stays right after officials change.
--   sb_measure             an ordinance or resolution: number, title, author, committee,
--                          the session that took it up, date approved and status
--
-- To undo:
--   DROP TABLE `sb_measure`; DROP TABLE `sb_session_attendance`; DROP TABLE `sb_session`;
CREATE TABLE IF NOT EXISTS `sb_session` (
  `session_id` int(11) NOT NULL AUTO_INCREMENT,
  `session_date` date NOT NULL,
  `kind` varchar(10) NOT NULL DEFAULT 'Regular' COMMENT 'Regular or Special',
  `minutes` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`session_id`),
  KEY `session_date` (`session_date`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE IF NOT EXISTS `sb_session_attendance` (
  `session_id` int(11) NOT NULL,
  `name` varchar(150) NOT NULL,
  `role` varchar(100) NOT NULL DEFAULT '',
  `present` tinyint(1) NOT NULL DEFAULT 1,
  PRIMARY KEY (`session_id`, `name`),
  CONSTRAINT `sb_attendance_session` FOREIGN KEY (`session_id`) REFERENCES `sb_session` (`session_id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE IF NOT EXISTS `sb_measure` (
  `measure_id` int(11) NOT NULL AUTO_INCREMENT,
  `kind` varchar(10) NOT NULL COMMENT 'Ordinance or Resolution',
  `number` varchar(30) NOT NULL COMMENT 'e.g. 2026-03',
  `title` varchar(255) NOT NULL,
  `summary` text NOT NULL,
  `author` varchar(150) NOT NULL DEFAULT '',
  `committee` varchar(100) NOT NULL DEFAULT '',
  `session_id` int(11) DEFAULT NULL,
  `status` varchar(10) NOT NULL DEFAULT 'Draft' COMMENT 'Draft, Approved, Amended, Repealed',
  `date_approved` date DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`measure_id`),
  UNIQUE KEY `kind_number` (`kind`, `number`),
  KEY `session_id` (`session_id`),
  CONSTRAINT `sb_measure_session` FOREIGN KEY (`session_id`) REFERENCES `sb_session` (`session_id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
