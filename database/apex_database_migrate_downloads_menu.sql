-- APEX — Downloads menu item
-- Adds a header menu entry for the new Downloads page and shifts the
-- "Partner" and "Contact" items one slot right so Downloads sits just
-- before Contact. Safe and idempotent: re-running the migration leaves
-- the nav in the same final state.
SET NAMES utf8mb4;

-- Shift Partner (prev 9) and Contact (prev 10) to make room.
UPDATE `navigation_items` SET `sort_order` = 11
  WHERE `location` = 'header' AND `label` = 'Contact'  AND `sort_order` < 11;
UPDATE `navigation_items` SET `sort_order` = 10
  WHERE `location` = 'header' AND `label` = 'Partner'  AND `sort_order` < 10;

-- Insert Downloads at position 9 (idempotent — INSERT ... SELECT WHERE NOT EXISTS).
INSERT INTO `navigation_items` (`label`, `url`, `location`, `sort_order`, `is_active`, `is_cta`)
SELECT 'Downloads', 'downloads.php', 'header', 9, 1, 0
  FROM DUAL
 WHERE NOT EXISTS (
   SELECT 1 FROM `navigation_items`
    WHERE `location` = 'header' AND `label` = 'Downloads'
 );
