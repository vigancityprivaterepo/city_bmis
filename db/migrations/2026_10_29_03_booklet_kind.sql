-- The barangay issues community tax certificates (CTC, cedula) from its own booklets too.
-- `kind` tells official receipt (OR) booklets from CTC booklets; existing rows are OR.
--
-- To undo:
--   ALTER TABLE `or_booklet` DROP INDEX `kind`, DROP COLUMN `kind`;
ALTER TABLE `or_booklet`
  ADD COLUMN IF NOT EXISTS `kind` varchar(3) NOT NULL DEFAULT 'OR' COMMENT 'OR or CTC' AFTER `id`,
  ADD INDEX IF NOT EXISTS `kind` (`kind`);
