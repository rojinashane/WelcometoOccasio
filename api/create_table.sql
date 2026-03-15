-- ── OCCASIO SUGGESTIONS TABLE ──
-- Run this once in your MySQL database (occasio_db)

CREATE DATABASE IF NOT EXISTS occasio_db
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE occasio_db;

CREATE TABLE IF NOT EXISTS suggestions (
  id           INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  category     ENUM('Feature', 'Bug', 'Venue', 'General') NOT NULL DEFAULT 'General',
  message      TEXT NOT NULL,
  submitted_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,

  -- Indexes for filtering by category or date in admin panel
  INDEX idx_category     (category),
  INDEX idx_submitted_at (submitted_at)
) ENGINE=InnoDB
  DEFAULT CHARSET=utf8mb4
  COLLATE=utf8mb4_unicode_ci;

-- No user_id, no IP address, no name — fully anonymous by design.