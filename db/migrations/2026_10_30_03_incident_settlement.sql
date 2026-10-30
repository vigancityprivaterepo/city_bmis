-- Cases can now be marked settled. Status 0 is new: "Open", and it becomes the default
-- for new reports (before, new reports were saved as 1 "Mediated 4a" without anyone
-- mediating). Statuses 1-5 (mediated, conciliated, arbitrated, dismissed) count as
-- settled and no longer block a clearance; 0 (open) and 6 (certified to file action)
-- still do. settled_on and settlement_remarks record when and how a case was settled.
--
-- Data change: existing cases still at the old default 1 with no settlement date are
-- set back to 0 (Open), since nobody recorded a mediation for them.
--
-- To undo:
--   UPDATE `ms_incident` SET `status` = 1 WHERE `status` = 0;
--   ALTER TABLE `ms_incident` DROP COLUMN `settled_on`, DROP COLUMN `settlement_remarks`,
--     MODIFY `status` int(11) DEFAULT 1;
ALTER TABLE `ms_incident`
  ADD COLUMN `settled_on` date DEFAULT NULL AFTER `status`,
  ADD COLUMN `settlement_remarks` text DEFAULT NULL AFTER `settled_on`,
  MODIFY `status` int(11) DEFAULT 0;

UPDATE `ms_incident` SET `status` = 0 WHERE `status` = 1 AND `settled_on` IS NULL;
