-- Disaster Response, part 2: evacuees who are not residents in BMIS, and damage and
-- casualties per event. New tables and one new column; no existing data is changed.
--
--   drr_outsider  a non-resident evacuee (from another barangay, or not yet profiled),
--                 grouped by family (the head's name) within an event
--   drr_damage    a damaged house (totally / partially) or a casualty (dead, injured,
--                 missing) in an event; points to a household or resident when known,
--                 else carries the name
--   drr_relief.outsider_family  relief given to a non-resident family (its head's name)
--
-- To undo:
--   DROP TABLE `drr_damage`; DROP TABLE `drr_outsider`;
--   ALTER TABLE `drr_relief` DROP COLUMN `outsider_family`;
CREATE TABLE IF NOT EXISTS `drr_outsider` (
  `outsider_id` int(11) NOT NULL AUTO_INCREMENT,
  `event_id` int(11) NOT NULL,
  `center_id` int(11) NOT NULL,
  `family` varchar(150) NOT NULL COMMENT 'name of the head of the family',
  `name` varchar(150) NOT NULL,
  `sex` varchar(6) NOT NULL DEFAULT '',
  `age` smallint(6) DEFAULT NULL,
  `pwd` tinyint(1) NOT NULL DEFAULT 0,
  `pregnant` tinyint(1) NOT NULL DEFAULT 0,
  `origin` varchar(255) NOT NULL DEFAULT '' COMMENT 'where they came from',
  `arrived_on` date NOT NULL,
  `left_on` date DEFAULT NULL,
  PRIMARY KEY (`outsider_id`),
  KEY `event_family` (`event_id`, `family`),
  KEY `center_id` (`center_id`),
  CONSTRAINT `drr_outsider_event` FOREIGN KEY (`event_id`) REFERENCES `drr_event` (`event_id`) ON DELETE CASCADE,
  CONSTRAINT `drr_outsider_center` FOREIGN KEY (`center_id`) REFERENCES `drr_center` (`center_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE IF NOT EXISTS `drr_damage` (
  `damage_id` int(11) NOT NULL AUTO_INCREMENT,
  `event_id` int(11) NOT NULL,
  `kind` varchar(30) NOT NULL COMMENT 'Totally damaged house, Partially damaged house, Dead, Injured, Missing',
  `household_id` int(10) unsigned DEFAULT NULL,
  `res_ID` int(11) unsigned DEFAULT NULL,
  `name` varchar(150) NOT NULL DEFAULT '' COMMENT 'who or whose house, as recorded',
  `notes` varchar(255) NOT NULL DEFAULT '',
  `recorded_on` date NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`damage_id`),
  KEY `event_kind` (`event_id`, `kind`),
  CONSTRAINT `drr_damage_event` FOREIGN KEY (`event_id`) REFERENCES `drr_event` (`event_id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

ALTER TABLE `drr_relief` ADD COLUMN `outsider_family` varchar(150) DEFAULT NULL COMMENT 'a non-resident family (head''s name)' AFTER `res_ID`;
