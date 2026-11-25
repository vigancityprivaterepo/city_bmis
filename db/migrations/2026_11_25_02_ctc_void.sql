-- A spoiled or wrongly issued community tax certificate is voided, not deleted: it stays
-- in the register (an accountable form) with when, by whom and why, and no longer counts
-- in the totals, the Finance posting or as the resident's CTC on record.
-- Additive and nullable: existing CTCs stay valid.
--
-- To undo:
--   ALTER TABLE `ctc_issue` DROP COLUMN `voided_at`, DROP COLUMN `voided_by`, DROP COLUMN `void_reason`;
ALTER TABLE `ctc_issue`
  ADD COLUMN IF NOT EXISTS `voided_at` datetime NULL DEFAULT NULL AFTER `issued_by`,
  ADD COLUMN IF NOT EXISTS `voided_by` varchar(100) NULL DEFAULT NULL AFTER `voided_at`,
  ADD COLUMN IF NOT EXISTS `void_reason` varchar(255) NULL DEFAULT NULL AFTER `voided_by`;
