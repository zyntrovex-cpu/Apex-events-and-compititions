-- APEX — Full header-nav sync (Dec 2026)
--
-- Safe, idempotent, and consolidates every nav change made since the
-- original seed. Run this ONCE on Hostinger (phpMyAdmin → Import, or
-- the MySQL console) and the header menu will show:
--
--   Home | Competition | Upcoming Events | About | Services |
--   Event Management | Events | Community Card | Downloads |
--   Partner | Contact
--
-- Re-running is harmless. Existing items are activated and re-sorted;
-- missing items are inserted; nothing is deleted.
SET NAMES utf8mb4;

/* -----------------------------------------------------------------
 * 1. Insert any missing header items. Each row is guarded by a
 *    WHERE-NOT-EXISTS so re-running the script is a no-op.
 * ----------------------------------------------------------------- */
INSERT INTO `navigation_items` (`label`,`url`,`location`,`sort_order`,`is_active`,`is_cta`)
SELECT 'Home','index.php','header',1,1,0 FROM DUAL
 WHERE NOT EXISTS (SELECT 1 FROM `navigation_items` WHERE `location`='header' AND `label`='Home');

INSERT INTO `navigation_items` (`label`,`url`,`location`,`sort_order`,`is_active`,`is_cta`)
SELECT 'Competition','competitions.php','header',2,1,0 FROM DUAL
 WHERE NOT EXISTS (SELECT 1 FROM `navigation_items` WHERE `location`='header' AND `label`='Competition');

INSERT INTO `navigation_items` (`label`,`url`,`location`,`sort_order`,`is_active`,`is_cta`)
SELECT 'Upcoming Events','upcoming-events.php','header',3,1,0 FROM DUAL
 WHERE NOT EXISTS (SELECT 1 FROM `navigation_items` WHERE `location`='header' AND `label`='Upcoming Events');

INSERT INTO `navigation_items` (`label`,`url`,`location`,`sort_order`,`is_active`,`is_cta`)
SELECT 'About','about.php','header',4,1,0 FROM DUAL
 WHERE NOT EXISTS (SELECT 1 FROM `navigation_items` WHERE `location`='header' AND `label`='About');

INSERT INTO `navigation_items` (`label`,`url`,`location`,`sort_order`,`is_active`,`is_cta`)
SELECT 'Services','services.php','header',5,1,0 FROM DUAL
 WHERE NOT EXISTS (SELECT 1 FROM `navigation_items` WHERE `location`='header' AND `label`='Services');

INSERT INTO `navigation_items` (`label`,`url`,`location`,`sort_order`,`is_active`,`is_cta`)
SELECT 'Event Management','event-management.php','header',6,1,0 FROM DUAL
 WHERE NOT EXISTS (SELECT 1 FROM `navigation_items` WHERE `location`='header' AND `label`='Event Management');

INSERT INTO `navigation_items` (`label`,`url`,`location`,`sort_order`,`is_active`,`is_cta`)
SELECT 'Events','leagues.php','header',7,1,0 FROM DUAL
 WHERE NOT EXISTS (SELECT 1 FROM `navigation_items` WHERE `location`='header' AND `label`='Events');

INSERT INTO `navigation_items` (`label`,`url`,`location`,`sort_order`,`is_active`,`is_cta`)
SELECT 'Community Card','community-card.php','header',8,1,0 FROM DUAL
 WHERE NOT EXISTS (SELECT 1 FROM `navigation_items` WHERE `location`='header' AND `label`='Community Card');

INSERT INTO `navigation_items` (`label`,`url`,`location`,`sort_order`,`is_active`,`is_cta`)
SELECT 'Downloads','downloads.php','header',9,1,0 FROM DUAL
 WHERE NOT EXISTS (SELECT 1 FROM `navigation_items` WHERE `location`='header' AND `label`='Downloads');

INSERT INTO `navigation_items` (`label`,`url`,`location`,`sort_order`,`is_active`,`is_cta`)
SELECT 'Partner','partner.php','header',10,1,0 FROM DUAL
 WHERE NOT EXISTS (SELECT 1 FROM `navigation_items` WHERE `location`='header' AND `label`='Partner');

INSERT INTO `navigation_items` (`label`,`url`,`location`,`sort_order`,`is_active`,`is_cta`)
SELECT 'Contact','contact.php','header',11,1,0 FROM DUAL
 WHERE NOT EXISTS (SELECT 1 FROM `navigation_items` WHERE `location`='header' AND `label`='Contact');

/* -----------------------------------------------------------------
 * 2. Re-activate and re-sort every header row that should be visible,
 *    overriding any earlier migration that may have left one inactive
 *    or on the wrong URL / slot.
 * ----------------------------------------------------------------- */
UPDATE `navigation_items` SET `sort_order` = 1,  `url` = 'index.php',             `is_active` = 1, `is_cta` = 0 WHERE `location`='header' AND `label`='Home';
UPDATE `navigation_items` SET `sort_order` = 2,  `url` = 'competitions.php',      `is_active` = 1, `is_cta` = 0 WHERE `location`='header' AND `label`='Competition';
UPDATE `navigation_items` SET `sort_order` = 3,  `url` = 'upcoming-events.php',   `is_active` = 1, `is_cta` = 0 WHERE `location`='header' AND `label`='Upcoming Events';
UPDATE `navigation_items` SET `sort_order` = 4,  `url` = 'about.php',             `is_active` = 1, `is_cta` = 0 WHERE `location`='header' AND `label`='About';
UPDATE `navigation_items` SET `sort_order` = 5,  `url` = 'services.php',          `is_active` = 1, `is_cta` = 0 WHERE `location`='header' AND `label`='Services';
UPDATE `navigation_items` SET `sort_order` = 6,  `url` = 'event-management.php',  `is_active` = 1, `is_cta` = 0 WHERE `location`='header' AND `label`='Event Management';
UPDATE `navigation_items` SET `sort_order` = 7,  `url` = 'leagues.php',           `is_active` = 1, `is_cta` = 0 WHERE `location`='header' AND `label`='Events';
UPDATE `navigation_items` SET `sort_order` = 8,  `url` = 'community-card.php',    `is_active` = 1, `is_cta` = 0 WHERE `location`='header' AND `label`='Community Card';
UPDATE `navigation_items` SET `sort_order` = 9,  `url` = 'downloads.php',         `is_active` = 1, `is_cta` = 0 WHERE `location`='header' AND `label`='Downloads';
UPDATE `navigation_items` SET `sort_order` = 10, `url` = 'partner.php',           `is_active` = 1, `is_cta` = 0 WHERE `location`='header' AND `label`='Partner';
UPDATE `navigation_items` SET `sort_order` = 11, `url` = 'contact.php',           `is_active` = 1, `is_cta` = 0 WHERE `location`='header' AND `label`='Contact';

/* -----------------------------------------------------------------
 * 3. Make sure site_mode is 'full' so the new pages are reachable.
 * ----------------------------------------------------------------- */
INSERT INTO `site_settings` (`setting_key`,`setting_value`)
SELECT 'site_mode','full' FROM DUAL
 WHERE NOT EXISTS (SELECT 1 FROM `site_settings` WHERE `setting_key`='site_mode');

UPDATE `site_settings` SET `setting_value` = 'full' WHERE `setting_key` = 'site_mode';
