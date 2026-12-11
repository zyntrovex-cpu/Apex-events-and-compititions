-- =====================================================================
-- APEX — migration: reactivate previously-frozen manuals
--
-- This flips site_mode from 'minimal' to 'full', which turns off the
-- freeze redirect on every page (apex-card, schools, colleges,
-- portfolio, past-events, calendar, partners, sponsorship,
-- educational-trips, faq, links, events, register-team/university/
-- college). It also reactivates the footer navigation groups so the
-- restored pages appear in the footer again.
--
-- What is NOT changed:
--   · competitions.php (TT League) — unchanged
--   · about.php / index.php / contact.php — unchanged
--   · services.php / event-management.php / leagues.php /
--     community-card.php / partner.php — unchanged (keep as they are)
--   · admins / event_registrations / contact_messages / every other
--     submission table — untouched
--
-- Safe to re-run: all statements are idempotent.
-- Import via phpMyAdmin → u599227834_apex_db → Import → this file.
-- =====================================================================

-- 1. site_mode → full  (unfreezes every page)
UPDATE `site_settings`
  SET `setting_value` = 'full'
  WHERE `setting_key` = 'site_mode';

-- In case the setting row does not exist on an older install
INSERT INTO `site_settings` (`setting_key`,`setting_value`,`setting_type`,`setting_group`,`label`,`sort_order`)
  SELECT 'site_mode','full','text','general','Site mode (minimal / full)',5
  WHERE NOT EXISTS (SELECT 1 FROM `site_settings` WHERE `setting_key`='site_mode');

-- 2. Reactivate the four footer nav groups so the manuals show again
UPDATE `navigation_items`
  SET `is_active` = 1
  WHERE `location` IN ('footer_company','footer_services','footer_for','footer_card');

-- The header nav stays as it is (Home · Competition · About · Services ·
-- Event Management · Events · Community Card · Partner · Contact).
-- Admins can toggle individual rows from Site Settings → Navigation.
