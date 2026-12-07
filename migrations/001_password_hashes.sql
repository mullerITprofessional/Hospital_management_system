-- Run once on an existing myhmsdb before deploying the password-hardening code.
-- This widens the credential columns for PHP password_hash() output and removes
-- the redundant plaintext confirmation-password field from patient records.
ALTER TABLE `admintb` MODIFY `password` VARCHAR(255) NOT NULL;
ALTER TABLE `doctb` MODIFY `password` VARCHAR(255) NOT NULL;
ALTER TABLE `patreg` MODIFY `password` VARCHAR(255) NOT NULL;
ALTER TABLE `patreg` DROP COLUMN `cpassword`;
ALTER TABLE `patreg` ADD UNIQUE KEY `uq_patreg_email` (`email`);
