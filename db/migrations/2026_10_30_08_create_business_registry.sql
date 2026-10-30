-- Business Registry: the businesses operating in the barangay and the barangay business
-- permit (clearance) issued to each per year. New tables only; no existing data is
-- changed. Permits issued through Clearance & Forms (Business Permit) are recorded here
-- by the permit page itself, linked to their release (form_release.release_ID).
--
--   biz_business  one business: name, line of business, owner (a resident, or a name),
--                 address and purok, contact, year started, active or closed
--   biz_permit    one permit year of one business, with OR number and amount paid
--
-- To undo:
--   DROP TABLE `biz_permit`; DROP TABLE `biz_business`;
CREATE TABLE IF NOT EXISTS `biz_business` (
  `business_id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(150) NOT NULL,
  `line` varchar(100) NOT NULL DEFAULT '' COMMENT 'line of business, e.g. Sari-sari store',
  `owner_res_ID` int(11) unsigned DEFAULT NULL,
  `owner_name` varchar(150) NOT NULL DEFAULT '' COMMENT 'when the owner is not a resident in BMIS',
  `address` varchar(255) NOT NULL DEFAULT '',
  `purok_ID` int(11) unsigned DEFAULT NULL,
  `contact` varchar(50) NOT NULL DEFAULT '',
  `started_year` smallint(6) DEFAULT NULL,
  `status` varchar(10) NOT NULL DEFAULT 'Active' COMMENT 'Active or Closed',
  `closed_on` date DEFAULT NULL,
  `notes` varchar(255) NOT NULL DEFAULT '',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`business_id`),
  KEY `owner_res_ID` (`owner_res_ID`),
  KEY `status` (`status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE IF NOT EXISTS `biz_permit` (
  `permit_id` int(11) NOT NULL AUTO_INCREMENT,
  `business_id` int(11) NOT NULL,
  `year` smallint(6) NOT NULL,
  `or_number` varchar(30) NOT NULL DEFAULT '',
  `amount` decimal(12,2) DEFAULT NULL,
  `issued_on` date NOT NULL,
  `release_ID` int(11) unsigned DEFAULT NULL COMMENT 'form_release row when issued through Clearance & Forms',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`permit_id`),
  UNIQUE KEY `business_year` (`business_id`, `year`),
  CONSTRAINT `biz_permit_business` FOREIGN KEY (`business_id`) REFERENCES `biz_business` (`business_id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
