-- Peace_and_Order edit person / update incident write a birthday for
-- non-resident complainants; the column was missing so those updates failed.
ALTER TABLE `ms_reporting_person` ADD COLUMN IF NOT EXISTS `birthday` date NULL DEFAULT NULL AFTER `phone_number`;
