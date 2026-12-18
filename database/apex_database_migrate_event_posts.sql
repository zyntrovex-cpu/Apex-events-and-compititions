-- APEX — "Make Your Post" (I Will Be Attending) end-to-end
--
-- Adds:
--   1. event_posts table storing every submission.
--   2. Make Your Post nav item (sort_order 6, between Downloads and Contact).
--
-- Safe, idempotent, additive. No rows are deleted. Running the script
-- twice leaves the DB in the same final state.
SET NAMES utf8mb4;

/* ---------- 1. Submissions table ---------- */
CREATE TABLE IF NOT EXISTS `event_posts` (
  `id`            INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name`          VARCHAR(80)  NOT NULL,
  `role`          VARCHAR(80)       DEFAULT NULL,
  `institute`     VARCHAR(120) NOT NULL,
  `contact`       VARCHAR(40)  NOT NULL,
  `poster_path`   VARCHAR(255)      DEFAULT NULL,
  `status`        ENUM('new','contacted','confirmed','rejected','cancelled') NOT NULL DEFAULT 'new',
  `admin_notes`   TEXT              DEFAULT NULL,
  `ip_address`    VARCHAR(45)       DEFAULT NULL,
  `user_agent`    VARCHAR(255)      DEFAULT NULL,
  `created_at`    DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_event_posts_created` (`created_at`),
  KEY `idx_event_posts_status`  (`status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

/* ---------- 2. Header navigation entry ---------- */
-- Make room: push Contact from 6 to 7 if it currently sits at 6.
UPDATE `navigation_items`
   SET `sort_order` = 7
 WHERE `location` = 'header'
   AND `label`    = 'Contact'
   AND `sort_order` = 6;

INSERT INTO `navigation_items` (`label`, `url`, `location`, `sort_order`, `is_active`, `is_cta`)
SELECT 'Make Your Post', 'make-your-post.php', 'header', 6, 1, 0
  FROM DUAL
 WHERE NOT EXISTS (
   SELECT 1 FROM `navigation_items`
    WHERE `location` = 'header' AND `label` = 'Make Your Post'
 );
