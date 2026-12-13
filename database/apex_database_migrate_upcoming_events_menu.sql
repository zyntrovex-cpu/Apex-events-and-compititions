-- APEX — Upcoming Events menu item
-- Inserts a new top-level "Upcoming Events" entry in the header nav
-- between "Competition" (sort_order 2) and "About" (sort_order 3) by
-- bumping About to 4, then adding the new item at 3. Idempotent: the
-- INSERT is a WHERE-NOT-EXISTS guard, and the About bump only fires
-- when About still sits at 3.
SET NAMES utf8mb4;

-- Make room: push About from 3 to 4 only if it hasn't been moved yet.
UPDATE `navigation_items`
   SET `sort_order` = 4
 WHERE `location` = 'header'
   AND `label`    = 'About'
   AND `sort_order` = 3;

-- Insert "Upcoming Events" at sort_order 3 if not already present.
INSERT INTO `navigation_items` (`label`, `url`, `location`, `sort_order`, `is_active`, `is_cta`)
SELECT 'Upcoming Events', 'upcoming-events.php', 'header', 3, 1, 0
  FROM DUAL
 WHERE NOT EXISTS (
   SELECT 1 FROM `navigation_items`
    WHERE `location` = 'header' AND `label` = 'Upcoming Events'
 );
