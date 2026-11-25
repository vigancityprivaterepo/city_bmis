-- Community tax certificates (CTC, cedula) issued by the barangay, as a transaction of
-- their own: the CTC number (from the CTC booklet in OR & CTC numbering, or typed), the
-- taxpayer, the income the additional tax is based on, and the tax paid (basic,
-- additional, interest). Issue clearance then offers this CTC as the one on record.
-- Managed from Clearance & Forms > Community tax (Clearance_and_Forms/ctc.php).
-- New table only; no existing data is changed.
--
-- To undo:
--   DROP TABLE `ctc_issue`;
CREATE TABLE IF NOT EXISTS `ctc_issue` (
  `ctc_id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `ctc_number` varchar(30) NOT NULL,
  `res_ID` int(11) unsigned DEFAULT NULL,
  `name` varchar(150) NOT NULL COMMENT 'taxpayer name as written on the CTC',
  `tax_year` smallint(6) NOT NULL,
  `issued_at` datetime NOT NULL,
  `business_income` decimal(14,2) NOT NULL DEFAULT 0.00 COMMENT 'gross receipts from business or profession',
  `salary_income` decimal(14,2) NOT NULL DEFAULT 0.00 COMMENT 'salaries or wages',
  `property_income` decimal(14,2) NOT NULL DEFAULT 0.00 COMMENT 'income from real property',
  `basic_tax` decimal(10,2) NOT NULL,
  `additional_tax` decimal(10,2) NOT NULL DEFAULT 0.00,
  `interest` decimal(10,2) NOT NULL DEFAULT 0.00,
  `total` decimal(10,2) NOT NULL,
  `issued_by` varchar(100) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`ctc_id`),
  UNIQUE KEY `ctc_number` (`ctc_number`),
  KEY `res_ID` (`res_ID`),
  KEY `tax_year` (`tax_year`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
