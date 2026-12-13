-- APEX — Trim header navigation to the six user-facing pages (Dec 2026)
--
-- Keeps:
--   Home | Competition | Upcoming Events | About | Downloads | Contact
--
-- Hides from the header menu AND freezes the page itself (direct URL
-- redirects to Home) for:
--   Services, Event Management, Events (leagues.php), Community Card,
--   Partner.
--
-- Safe, idempotent, additive. No rows are deleted — the five hidden
-- items are kept with is_active = 0 so they can be re-enabled later by
-- flipping the flag back to 1.
SET NAMES utf8mb4;

/* ---------- 1. Hide the five header items from the menu ---------- */
UPDATE `navigation_items` SET `is_active` = 0
 WHERE `location` = 'header'
   AND `label` IN ('Services','Event Management','Events','Community Card','Partner');

/* ---------- 2. Re-order the six visible items 1..6 (tidy) ---------- */
UPDATE `navigation_items` SET `sort_order` = 1 WHERE `location`='header' AND `label`='Home';
UPDATE `navigation_items` SET `sort_order` = 2 WHERE `location`='header' AND `label`='Competition';
UPDATE `navigation_items` SET `sort_order` = 3 WHERE `location`='header' AND `label`='Upcoming Events';
UPDATE `navigation_items` SET `sort_order` = 4 WHERE `location`='header' AND `label`='About';
UPDATE `navigation_items` SET `sort_order` = 5 WHERE `location`='header' AND `label`='Downloads';
UPDATE `navigation_items` SET `sort_order` = 6 WHERE `location`='header' AND `label`='Contact';

/* ---------- 3. Flip site_mode to 'minimal' so freeze.php kicks in
                   and redirects the frozen pages to Home. ---------- */
INSERT INTO `site_settings` (`setting_key`,`setting_value`)
SELECT 'site_mode','minimal' FROM DUAL
 WHERE NOT EXISTS (SELECT 1 FROM `site_settings` WHERE `setting_key`='site_mode');

UPDATE `site_settings` SET `setting_value` = 'minimal' WHERE `setting_key` = 'site_mode';
