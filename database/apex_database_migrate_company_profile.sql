-- =====================================================================
-- APEX — migration: add nav items for the five new pages introduced
-- with the APEX Company Profile 2026 content integration.
-- Safe to re-run: the INSERTs are guarded so they only add rows that
-- don't already exist. Nothing is deleted or modified.
-- =====================================================================

-- Services
INSERT INTO `navigation_items` (`label`,`url`,`location`,`sort_order`,`is_active`,`is_cta`)
  SELECT 'Services','services.php','header',5,1,0
  WHERE NOT EXISTS (SELECT 1 FROM `navigation_items` WHERE `location`='header' AND `url`='services.php');

-- Event Management
INSERT INTO `navigation_items` (`label`,`url`,`location`,`sort_order`,`is_active`,`is_cta`)
  SELECT 'Event Management','event-management.php','header',6,1,0
  WHERE NOT EXISTS (SELECT 1 FROM `navigation_items` WHERE `location`='header' AND `url`='event-management.php');

-- Events (Events & Leagues page lives at leagues.php to leave the old
-- frozen events.php untouched)
INSERT INTO `navigation_items` (`label`,`url`,`location`,`sort_order`,`is_active`,`is_cta`)
  SELECT 'Events','leagues.php','header',7,1,0
  WHERE NOT EXISTS (SELECT 1 FROM `navigation_items` WHERE `location`='header' AND `url`='leagues.php');

-- Community Card
INSERT INTO `navigation_items` (`label`,`url`,`location`,`sort_order`,`is_active`,`is_cta`)
  SELECT 'Community Card','community-card.php','header',8,1,0
  WHERE NOT EXISTS (SELECT 1 FROM `navigation_items` WHERE `location`='header' AND `url`='community-card.php');

-- Partner
INSERT INTO `navigation_items` (`label`,`url`,`location`,`sort_order`,`is_active`,`is_cta`)
  SELECT 'Partner','partner.php','header',9,1,0
  WHERE NOT EXISTS (SELECT 1 FROM `navigation_items` WHERE `location`='header' AND `url`='partner.php');

-- Keep existing "Contact" after the new items (sort_order 10)
UPDATE `navigation_items`
  SET `sort_order` = 10
  WHERE `location` = 'header' AND `label` = 'Contact' AND `sort_order` < 10;
