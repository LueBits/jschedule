CREATE TABLE IF NOT EXISTS `#__jschedule_schedule_entries` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `import_id` INT UNSIGNED NOT NULL,
  `entry_date` DATE NOT NULL,

  `lesson_start` SMALLINT NOT NULL,
  `lesson_end` SMALLINT NOT NULL,

  `teacher_id` INT UNSIGNED NULL,
  `room_id` INT UNSIGNED NULL,
  `subject_id` INT UNSIGNED NULL,
  `class_id` INT UNSIGNED NULL,

  `type` VARCHAR(50) NOT NULL,
  `text` TEXT NULL,

  `source_hash` CHAR(64) NOT NULL,

  `created_at` DATETIME NOT NULL,
  `updated_at` DATETIME NOT NULL,

  PRIMARY KEY (`id`),
  KEY `idx_date` (`entry_date`),
  KEY `idx_import` (`import_id`),
  KEY `idx_hash` (`source_hash`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `#__jschedule_supervision_entries` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `import_id` INT UNSIGNED NOT NULL,
  `entry_date` DATE NOT NULL,

  `teacher_id` INT UNSIGNED NOT NULL,
  `area` VARCHAR(100) NOT NULL,
  `period` SMALLINT NOT NULL,

  `source_hash` CHAR(64) NOT NULL,

  `created_at` DATETIME NOT NULL,
  `updated_at` DATETIME NOT NULL,

  PRIMARY KEY (`id`),
  KEY `idx_date` (`entry_date`),
  KEY `idx_import` (`import_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `#__jschedule_daily_hints` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `entry_date` DATE NOT NULL,

  `title` VARCHAR(255) NOT NULL,
  `content` TEXT NOT NULL,

  `is_pinned` TINYINT(1) DEFAULT 0,

  `created_by` INT UNSIGNED NULL,
  `created_at` DATETIME NOT NULL,

  PRIMARY KEY (`id`),
  KEY `idx_date` (`entry_date`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `#__jschedule_import_log` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,

  `import_hash` CHAR(64) NOT NULL,
  `import_date` DATETIME NOT NULL,

  `source_file` VARCHAR(255) NOT NULL,
  `status` VARCHAR(50) NOT NULL,

  `entries_count` INT NOT NULL DEFAULT 0,

  PRIMARY KEY (`id`),
  KEY `idx_hash` (`import_hash`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `#__jschedule_teachers` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `short_name` VARCHAR(50) NOT NULL,
  `long_name` VARCHAR(255) NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY (`short_name`)
);
