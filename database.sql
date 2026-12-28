CREATE DATABASE IF NOT EXISTS gcb_santa CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE gcb_santa;

-- every time the link is opened = 1 row (this is your "clicks")
CREATE TABLE IF NOT EXISTS visits (
  id         INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  visitor_id VARCHAR(40) NOT NULL,
  ip         VARCHAR(45) NULL,
  user_agent VARCHAR(255) NULL,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  INDEX (visitor_id), INDEX (created_at)
) ENGINE=InnoDB;

-- every game started = 1 row; score is filled when the game finishes
CREATE TABLE IF NOT EXISTS plays (
  id          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  visitor_id  VARCHAR(40) NOT NULL,
  player_name VARCHAR(40) NOT NULL,
  score       SMALLINT UNSIGNED NULL,
  token       CHAR(32) NOT NULL,
  started_at  DATETIME DEFAULT CURRENT_TIMESTAMP,
  finished_at DATETIME NULL,
  INDEX (visitor_id), INDEX (score), INDEX (finished_at)
) ENGINE=InnoDB;
