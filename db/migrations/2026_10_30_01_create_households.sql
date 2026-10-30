-- Household registry (Residents > Households), for the Registry of Barangay Inhabitants.
-- A household has a number, an address and purok, and its housing arrangement; its members
-- are residents, each with their relationship to the head (exactly one member is 'Head').
-- A resident belongs to at most one household. No existing data is changed.
--
-- To undo:
--   DROP TABLE `household_member`; DROP TABLE `household`;
CREATE TABLE IF NOT EXISTS `household` (
  `household_id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `household_no` varchar(20) NOT NULL,
  `purok_ID` int(11) unsigned DEFAULT NULL,
  `address` varchar(255) NOT NULL DEFAULT '',
  `housing` varchar(40) NOT NULL DEFAULT '' COMMENT 'Owned, Rented, Rent-free with consent of owner, Rent-free without consent of owner',
  `notes` varchar(255) NOT NULL DEFAULT '',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`household_id`),
  UNIQUE KEY `household_no` (`household_no`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE IF NOT EXISTS `household_member` (
  `household_id` int(10) unsigned NOT NULL,
  `res_ID` int(11) unsigned NOT NULL,
  `relationship` varchar(30) NOT NULL DEFAULT 'Head',
  PRIMARY KEY (`res_ID`),
  KEY `household_id` (`household_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
