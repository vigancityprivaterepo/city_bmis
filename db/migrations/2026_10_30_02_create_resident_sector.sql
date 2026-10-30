-- Sectors a resident belongs to, for DSWD / PDAO reporting: solo parents and persons with
-- disability (PWD). A resident may be in both. id_no is their Solo Parent ID or PWD ID;
-- disability is the PWD's type of disability. Other sectors (4Ps, IP) can be added as
-- new `sector` values later. No existing data is changed.
--
-- To undo:
--   DROP TABLE `resident_sector`;
CREATE TABLE IF NOT EXISTS `resident_sector` (
  `res_ID` int(11) unsigned NOT NULL,
  `sector` varchar(20) NOT NULL COMMENT 'Solo parent or PWD',
  `id_no` varchar(40) NOT NULL DEFAULT '',
  `disability` varchar(40) NOT NULL DEFAULT '',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`res_ID`, `sector`),
  KEY `sector` (`sector`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
