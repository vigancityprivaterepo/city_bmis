-- Lupon / Katarungang Pambarangay: the hearings of a blotter case (ms_incident).
-- Mediation by the Punong Barangay, then conciliation by the Pangkat, or arbitration.
-- New table only; no existing data is changed. A settled hearing also marks its case
-- settled in ms_incident (status, settled_on), done by the page, not by this script.
--
-- To undo:
--   DROP TABLE `kp_hearing`;
CREATE TABLE IF NOT EXISTS `kp_hearing` (
  `hearing_id` int(11) NOT NULL AUTO_INCREMENT,
  `incident_id` int(11) NOT NULL,
  `stage` varchar(15) NOT NULL COMMENT 'Mediation, Conciliation or Arbitration',
  `hearing_at` datetime NOT NULL,
  `venue` varchar(150) NOT NULL DEFAULT '',
  `presiding` varchar(150) NOT NULL DEFAULT '' COMMENT 'Punong Barangay, or the Pangkat chairperson',
  `summons_served_on` date DEFAULT NULL COMMENT 'when the respondents were served the summons (KP Form 9)',
  `outcome` varchar(30) NOT NULL DEFAULT 'Scheduled',
  `notes` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`hearing_id`),
  KEY `incident_id` (`incident_id`),
  KEY `hearing_at` (`hearing_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
