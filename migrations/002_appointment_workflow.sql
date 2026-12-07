-- Run once on an existing myhmsdb before deploying the appointment workflow PHP files.
-- Existing rows are mapped from the legacy patient/doctor status flags. New bookings
-- are created as REQUESTED and require a doctor decision.
ALTER TABLE `appointmenttb`
  ADD COLUMN `status` VARCHAR(20) NOT NULL DEFAULT 'REQUESTED' AFTER `doctorStatus`;

UPDATE `appointmenttb`
SET `status` = CASE
  WHEN `userStatus` = 0 THEN 'CANCELLED'
  WHEN `doctorStatus` = 0 THEN 'CANCELLED'
  ELSE 'ACCEPTED'
END;

