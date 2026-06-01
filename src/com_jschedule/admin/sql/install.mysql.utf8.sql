-- Stammdaten
CREATE TABLE IF NOT EXISTS `#__jschedule_teachers` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `short_name` VARCHAR(50) NOT NULL,
  `first_name` VARCHAR(255) NULL,
  `last_name` VARCHAR(255) NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY (`short_name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `#__jschedule_rooms` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `short_name` VARCHAR(50) NOT NULL,
  `long_name` VARCHAR(255) NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY (`short_name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `#__jschedule_subjects` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `short_name` VARCHAR(50) NOT NULL,
  `long_name` VARCHAR(255) NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY (`short_name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `#__jschedule_classes` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `short_name` VARCHAR(50) NOT NULL,
  `long_name` VARCHAR(255) NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY (`short_name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `#__jschedule_corridors` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `short_name` VARCHAR(50) NOT NULL,
  `long_name` VARCHAR(255) NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY (`short_name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


-- Lesson Substitutions (Staging)
CREATE TABLE IF NOT EXISTS `#__jschedule_stage_lessons` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `import_hash` CHAR(32) NOT NULL, 
  `identity` CHAR(64) NOT NULL, 

  `date` DATE NOT NULL,
  `period` TINYINT UNSIGNED NOT NULL,
  `lesson_number` INT NULL,
  `coupling` INT NOT NULL,

  `class_shortname` VARCHAR(50) NULL,
  `subject_shortname` VARCHAR(50) NULL,
  `sub_subject_shortname` VARCHAR(50) NULL,
  `teacher_shortname` VARCHAR(50) NULL,
  `sub_teacher_shortname` VARCHAR(50) NULL, 
  `room_shortname`  VARCHAR(50) NULL,
  `sub_room_shortname`  VARCHAR(50) NULL,

  `created_by` VARCHAR(255) NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,

  PRIMARY KEY (`id`),
  INDEX idx_batch (import_hash),
  UNIQUE KEY `idx_untis_stage_unique` (`import_hash`, `date`, `identity`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


-- Lesson Substitutions (Live)
CREATE TABLE IF NOT EXISTS `#__jschedule_lessons` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `import_hash` CHAR(32) NOT NULL, 
  `identity` CHAR(64) NULL, 
  `important` TINYINT NOT NULL DEFAULT 0,

  `date` DATE NOT NULL,
  `period` TINYINT UNSIGNED NOT NULL,
  `lesson_number` INT NULL,
  `coupling` INT NOT NULL,

  `class_id` INT UNSIGNED NULL,
  `teacher_id` INT UNSIGNED NULL,
  `sub_teacher_id` INT UNSIGNED NULL,
  `room_id` INT UNSIGNED NULL,
  `sub_room_id` INT UNSIGNED NULL,
  `subject_id` INT UNSIGNED NULL,
  `sub_subject_id` INT UNSIGNED NULL,

  `record_status` ENUM('imported', 'manual', 'edited', 'frozen') NOT NULL DEFAULT 'manual',
  `published` TINYINT NOT NULL DEFAULT 1,
  `hint` TEXT NULL,

  `updated_by` VARCHAR(255) NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,

  PRIMARY KEY (`id`),
  UNIQUE KEY `idx_untis_live_unique` (`date`, `identity`),
  
  INDEX `idx_date_published_period` (`date`, `published`, `period`),
  INDEX `idx_import_hash` (`import_hash`),
  
  -- Constraint-Namen datenbankweit eindeutig
  CONSTRAINT fk_les_teacher_id FOREIGN KEY (teacher_id) REFERENCES `#__jschedule_teachers`(id),
  CONSTRAINT fk_les_sub_teacher_id FOREIGN KEY (sub_teacher_id) REFERENCES `#__jschedule_teachers`(id),
  CONSTRAINT fk_les_class_id FOREIGN KEY (class_id) REFERENCES `#__jschedule_classes`(id),
  CONSTRAINT fk_les_room_id FOREIGN KEY (room_id) REFERENCES `#__jschedule_rooms`(id),
  CONSTRAINT fk_les_sub_room_id FOREIGN KEY (sub_room_id) REFERENCES `#__jschedule_rooms`(id),
  CONSTRAINT fk_les_subject_id FOREIGN KEY (subject_id) REFERENCES `#__jschedule_subjects`(id),
  CONSTRAINT fk_les_sub_subject_id FOREIGN KEY (sub_subject_id) REFERENCES `#__jschedule_subjects`(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


-- Supervisions (Staging)
CREATE TABLE IF NOT EXISTS `#__jschedule_stage_supervisions` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `import_hash` CHAR(32) NOT NULL, 
  `identity` CHAR(64) NOT NULL, 
  `date` DATE NOT NULL,
  `period` TINYINT UNSIGNED NOT NULL,

  `teacher_shortname` VARCHAR(50) NULL,
  `sub_teacher_shortname` VARCHAR(50) NULL, 
  `corridor_shortname` VARCHAR(50) NULL,

  `created_by` VARCHAR(255) NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,

  PRIMARY KEY (`id`),
  INDEX `idx_batch` (`import_hash`),
  UNIQUE KEY `idx_untis_stage_unique` (`import_hash`, `date`, `identity`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


-- Supervisions (Live)
CREATE TABLE IF NOT EXISTS `#__jschedule_supervisions` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `import_hash` CHAR(32) NOT NULL, 
  `identity` CHAR(64) NULL, 
  `date` DATE NOT NULL,
  `period` TINYINT UNSIGNED NOT NULL,

  `teacher_id` INT UNSIGNED NULL,
  `sub_teacher_id` INT UNSIGNED NULL,
  `corridor_id` INT UNSIGNED NULL,

  `record_status` ENUM('imported', 'manual', 'edited', 'frozen') NOT NULL DEFAULT 'manual',
  `published` TINYINT NOT NULL DEFAULT 1,

  `updated_by` VARCHAR(255) NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,

  PRIMARY KEY (`id`),
  UNIQUE KEY `idx_untis_live_unique` (`date`, `identity`),
  
  INDEX `idx_date_published_period` (`date`, `published`, `period`),
  INDEX `idx_import_hash` (`import_hash`),
  
  -- Constraints
  CONSTRAINT fk_sup_teacher_id FOREIGN KEY (teacher_id) REFERENCES `#__jschedule_teachers`(id),
  CONSTRAINT fk_sup_sub_teacher_id FOREIGN KEY (sub_teacher_id) REFERENCES `#__jschedule_teachers`(id),
  CONSTRAINT fk_sup_corridor_id FOREIGN KEY (corridor_id) REFERENCES `#__jschedule_corridors`(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


-- Daily Hints
CREATE TABLE IF NOT EXISTS `#__jschedule_daily_hints` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `date` DATE NOT NULL,
  `content` TEXT NOT NULL,

  `published` TINYINT NOT NULL DEFAULT 1,
  
  `updated_by` VARCHAR(255) NULL, 
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,

  PRIMARY KEY (`id`),
  UNIQUE INDEX `idx_unique_date` (`date`),
  INDEX `idx_date_published` (`date`, `published`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


-- Administration (Log)
CREATE TABLE IF NOT EXISTS `#__jschedule_import_log` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `import_hash` CHAR(32) NOT NULL, 
  `started_at` DATETIME NOT NULL,
  `ended_at` DATETIME NULL, 
  `source_file` VARCHAR(255) NOT NULL,
  `status` ENUM('running', 'success', 'failed', 'warning') NOT NULL DEFAULT 'running',
  `entries_count` INT UNSIGNED NOT NULL DEFAULT 0, 
  `created_by` VARCHAR(255) NULL,

  PRIMARY KEY (`id`),
  UNIQUE KEY `idx_unique_hash` (`import_hash`),
  KEY `idx_status` (`status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;