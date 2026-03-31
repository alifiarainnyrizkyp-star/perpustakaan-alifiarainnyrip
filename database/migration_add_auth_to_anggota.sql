-- Migration: Add authentication fields to anggota table
-- Date: 2026-03-30

ALTER TABLE `anggota` ADD COLUMN `USERNAME` varchar(128) DEFAULT NULL AFTER `ID_ANGGOTA`;
ALTER TABLE `anggota` ADD COLUMN `PASSWORD` mediumtext DEFAULT NULL AFTER `USERNAME`;
ALTER TABLE `anggota` ADD UNIQUE KEY `UNIQUE_USERNAME` (`USERNAME`);

-- Add default credentials to existing anggota data
UPDATE `anggota` SET `USERNAME` = LOWER(REPLACE(REPLACE(FULL_NAME, ' ', '.'), 'ä', 'a')), 
                      `PASSWORD` = MD5('12345678') 
WHERE `USERNAME` IS NULL;

-- Note: Existing members can login with their system-generated username and default password '12345678'
-- They should change their password after first login
