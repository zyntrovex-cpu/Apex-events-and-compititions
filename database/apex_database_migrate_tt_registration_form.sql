-- APEX — Table Tennis League 2026 registration form support
-- Safe, idempotent, additive. No existing data is modified.
--
-- Adds a NULLable column to store the uploaded payment screenshot path.
-- Also adds a partner_free_entry flag so admin can filter sponsored entries.
--
-- MySQL / MariaDB
SET NAMES utf8mb4;

-- payment_screenshot: relative path under uploads/payments/ (max 255 chars, NULL if partner-free entry)
ALTER TABLE `event_registrations`
  ADD COLUMN IF NOT EXISTS `payment_screenshot` VARCHAR(255) NULL DEFAULT NULL AFTER `notes`;

-- partner_free_entry: 1 if the partner-institute waiver is applied
ALTER TABLE `event_registrations`
  ADD COLUMN IF NOT EXISTS `partner_free_entry` TINYINT(1) NOT NULL DEFAULT 0 AFTER `payment_screenshot`;

-- Keep lookups for TT League listings fast
ALTER TABLE `event_registrations`
  ADD INDEX IF NOT EXISTS `idx_event_regs_competition_status` (`competition_id`, `status`);
