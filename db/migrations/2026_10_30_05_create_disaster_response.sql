-- Disaster Response (BDRRM): evacuation centers, disaster events, who was evacuated
-- where, and relief given. New tables only; no existing data is changed. Residents
-- and households are referenced by id (resident_detail, household).
--
--   drr_center   evacuation centers with their capacity (persons)
--   drr_event    a typhoon, flood, fire, ... with its dates
--   drr_evacuee  one resident in one event: which center, when they came, when they left
--   drr_relief   one item given to one family in one event (family = a household, or a
--                resident who is not in a household)
--
-- To undo:
--   DROP TABLE `drr_relief`; DROP TABLE `drr_evacuee`; DROP TABLE `drr_event`; DROP TABLE `drr_center`;
CREATE TABLE IF NOT EXISTS `drr_center` (
  `center_id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(120) NOT NULL,
  `location` varchar(255) NOT NULL DEFAULT '',
  `capacity` int(11) NOT NULL DEFAULT 0 COMMENT 'persons',
  `contact` varchar(150) NOT NULL DEFAULT '',
  PRIMARY KEY (`center_id`),
  UNIQUE KEY `name` (`name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE IF NOT EXISTS `drr_event` (
  `event_id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(120) NOT NULL COMMENT 'e.g. Typhoon Kristine',
  `kind` varchar(30) NOT NULL,
  `started_on` date NOT NULL,
  `ended_on` date DEFAULT NULL COMMENT 'empty while the event is ongoing',
  `notes` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`event_id`),
  KEY `started_on` (`started_on`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE IF NOT EXISTS `drr_evacuee` (
  `event_id` int(11) NOT NULL,
  `res_ID` int(11) unsigned NOT NULL,
  `center_id` int(11) NOT NULL,
  `household_id` int(10) unsigned DEFAULT NULL,
  `arrived_on` date NOT NULL,
  `left_on` date DEFAULT NULL COMMENT 'empty while still in the center',
  PRIMARY KEY (`event_id`, `res_ID`),
  KEY `center_id` (`center_id`),
  CONSTRAINT `drr_evacuee_event` FOREIGN KEY (`event_id`) REFERENCES `drr_event` (`event_id`) ON DELETE CASCADE,
  CONSTRAINT `drr_evacuee_center` FOREIGN KEY (`center_id`) REFERENCES `drr_center` (`center_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE IF NOT EXISTS `drr_relief` (
  `relief_id` int(11) NOT NULL AUTO_INCREMENT,
  `event_id` int(11) NOT NULL,
  `household_id` int(10) unsigned DEFAULT NULL,
  `res_ID` int(11) unsigned DEFAULT NULL COMMENT 'the family when it has no household',
  `item` varchar(80) NOT NULL,
  `quantity` decimal(10,2) NOT NULL,
  `unit` varchar(20) NOT NULL DEFAULT '',
  `given_on` date NOT NULL,
  `received_by` varchar(150) NOT NULL DEFAULT '',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`relief_id`),
  KEY `event_family` (`event_id`, `household_id`, `res_ID`),
  CONSTRAINT `drr_relief_event` FOREIGN KEY (`event_id`) REFERENCES `drr_event` (`event_id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
