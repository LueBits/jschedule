CREATE TABLE IF NOT EXISTS `#__lx_time` (
	`id` int NOT NULL AUTO_INCREMENT,
	`week_day` tinyint NOT NULL,
	`lesson_number` tinyint NOT NULL,
	`block_number` tinyint NOT NULL,
	`begin` time NULL,
    `end` time NULL,
  PRIMARY KEY (`id`)
) ENGINE=INNODB DEFAULT CHARSET=utf8 AUTO_INCREMENT=1;

/* week data */
CREATE TABLE IF NOT EXISTS `#__lx_week` (
	`id` int NOT NULL AUTO_INCREMENT,
	`week` tinyint NOT NULL,
	`first_day` date NOT NULL,
    `school_week` tinyint NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=INNODB DEFAULT CHARSET=utf8 AUTO_INCREMENT=1;

/* classes */
CREATE TABLE IF NOT EXISTS `#__lx_class` (
	`id` int NOT NULL AUTO_INCREMENT,
	`short_name` varchar(10) NOT NULL,
	`long_name` varchar(100),
  PRIMARY KEY (`id`)
) ENGINE=INNODB DEFAULT CHARSET=utf8 AUTO_INCREMENT=1;

/* room names */
CREATE TABLE IF NOT EXISTS `#__lx_room` (
	`id` int NOT NULL AUTO_INCREMENT,
	`short_name` varchar(10) NOT NULL,
	`long_name` varchar(100),
  PRIMARY KEY (`id`)
) ENGINE=INNODB DEFAULT CHARSET=utf8 AUTO_INCREMENT=1;

/* subjects */
CREATE TABLE IF NOT EXISTS `#__lx_subject` (
	`id` int NOT NULL AUTO_INCREMENT,
	`short_name` varchar(10) NOT NULL,
	`long_name` varchar(100),
  PRIMARY KEY (`id`)
) ENGINE=INNODB DEFAULT CHARSET=utf8 AUTO_INCREMENT=1;

/* teachers */
CREATE TABLE IF NOT EXISTS `#__lx_teacher` (
	`id` int NOT NULL AUTO_INCREMENT,
	`short_name` varchar(10) NOT NULL,
	`long_name` varchar(100),
  PRIMARY KEY (`id`)
) ENGINE=INNODB DEFAULT CHARSET=utf8 AUTO_INCREMENT=1;

/* substitution table (from UNTIS import) */
CREATE TABLE IF NOT EXISTS `#__lx_lesson` (
	`id` int NOT NULL AUTO_INCREMENT,
    `teacher_id` int NOT NULL,
    `weekday` tinyint NOT NULL,
    `lesson_number` tinyint NOT NULL,
    `subject_id` int NOT NULL,
    `room_id` int NOT NULL,
	`class_id` int NOT NULL,
	`time_id` int NOT NULL,
	`untis_key` tinyint NOT NULL,	
    `week_key` char(53) NOT NULL,
  PRIMARY KEY (`id`),
  FOREIGN KEY (teacher_id)
    REFERENCES `#__lx_teacher`(id),
  FOREIGN KEY (subject_id)
    REFERENCES `#__lx_subject`(id),
  FOREIGN KEY (room_id)
    REFERENCES `#__lx_room`(id),	
  FOREIGN KEY (class_id)
    REFERENCES `#__lx_class`(id),	
  FOREIGN KEY (time_id)
    REFERENCES `#__lx_time`(id)
) ENGINE=INNODB DEFAULT CHARSET=utf8 AUTO_INCREMENT=1;

/* additional hints per substitution */
CREATE TABLE IF NOT EXISTS `#__lx_addition` (
	`id` int NOT NULL AUTO_INCREMENT,
	`lession_id` int NOT NULL,
	`hints` varchar(250) NOT NULL,
  PRIMARY KEY (`id`),
  FOREIGN KEY (lession_id)
    REFERENCES `#__lx_lesson`(id)
) ENGINE=INNODB DEFAULT CHARSET=utf8 AUTO_INCREMENT=1;

/* the readmodel */
CREATE TABLE IF NOT EXISTS `#__lx_substitution_plan` (
	`id` int NOT NULL AUTO_INCREMENT,
	`highlight` bit NOT NULL,
    `date` date NOT NULL,
    `teacher_short` varchar(10) NOT NULL,
    `teacher_long` varchar(100),
    `lesson_number` tinyint NOT NULL,
    `block_number` tinyint NOT NULL,
    `subject_short` varchar(10) NOT NULL,
    `subject_long` varchar(100) NOT NULL,
	`class_short` varchar(10) NOT NULL,
	`class_long` varchar(100) NOT NULL,
    `room_short` varchar(10) NOT NULL,
    `room_long` varchar(100) NOT NULL,
    `substitution_teacher_short` varchar(10) NULL,
    `substitution_teacher_long` varchar(100) NULL,
	`substitution_hint` varchar(200) NULL,
	`created` timestamp NOT NULL,
	`created_by` varchar(50) NOT NULL,
	`changed` timestamp NOT NULL,
	`changed_by` varchar(50) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=INNODB DEFAULT CHARSET=utf8 AUTO_INCREMENT=1;
