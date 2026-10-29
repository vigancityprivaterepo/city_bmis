-- Keep the official receipt (OR) and community tax certificate (CTC) numbers and the
-- amount paid with each clearance or form released, for the OR listing in
-- Clearance & Forms > Clearance report (City Treasury reporting). Until now these
-- numbers were only printed on the clearance and then lost.
-- Additive and nullable: existing releases keep their data with these fields empty.
--
-- To undo:
--   ALTER TABLE `form_release` DROP INDEX `or_number`,
--     DROP COLUMN `or_number`, DROP COLUMN `ctc_number`, DROP COLUMN `amount_paid`;
ALTER TABLE `form_release`
  ADD COLUMN IF NOT EXISTS `or_number` varchar(30) NULL DEFAULT NULL AFTER `purpose_ID`,
  ADD COLUMN IF NOT EXISTS `ctc_number` varchar(30) NULL DEFAULT NULL AFTER `or_number`,
  ADD COLUMN IF NOT EXISTS `amount_paid` decimal(12,2) NULL DEFAULT NULL AFTER `ctc_number`,
  ADD INDEX IF NOT EXISTS `or_number` (`or_number`);
