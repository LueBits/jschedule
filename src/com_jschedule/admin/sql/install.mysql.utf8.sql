-- schedules
CREATE TABLE `#__js_schedules` (
	`id`        		INT(11)     NOT NULL AUTO_INCREMENT,
	`h_key`				CHAR(32) 	NOT NULL,
	`date`				DATE 		NOT NULL,
	`important` 		TINYINT(1)	NOT NULL DEFAULT '0',
	`teacher_token` 	VARCHAR(10) NOT NULL,
	`teacher_surname`  	VARCHAR(100),
	`teacher_forename` 	VARCHAR(100),
	`sub_teacher_token`	VARCHAR(10),
	`sub_teacher_surname` 	VARCHAR(100),
	`sub_teacher_forename` 	VARCHAR(100),
	`hour` 				VARCHAR(5)	NOT NULL,
	`block` 			TINYINT 	NOT NULL,
	`subject_token`		VARCHAR(10) NOT NULL,
	`subject_long`		VARCHAR(100),
	`sub_subject_token`	VARCHAR(10) NOT NULL,
	`sub_subject_long`	VARCHAR(100),
	`class_token`       VARCHAR(10) NOT NULL,
	`class_long`		VARCHAR(100),
	`hints`				VARCHAR(500),
	`room_token`		VARCHAR(10),
	`room_long`			VARCHAR(100),
	`sub_room_token`	VARCHAR(10),
	`sub_room_long`		VARCHAR(100),
	`source` ENUM('import','manual') NOT NULL DEFAULT 'import',
	`school_year` VARCHAR(9) NOT NULL,
	`published` 	    TINYINT(4) 	NOT NULL DEFAULT '1',
	`created_at` 	    TIMESTAMP	NOT NULL DEFAULT CURRENT_TIMESTAMP,
	`changed_at` 	    TIMESTAMP	NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
	PRIMARY KEY (`id`),
	INDEX idx_date(`date`, `published`),
	INDEX idx_teacher_token(`teacher_token`),
	INDEX idx_sub_teacher_token(`sub_teacher_token`),
	INDEX idx_room(`room_token`, `sub_room_token`),
	INDEX idx_school_year(`school_year`),
	UNIQUE KEY uc_hkey (`h_key`),
	CONSTRAINT uc_date_hour_teacher_class UNIQUE (`date`, `hour`, `teacher_token`, `class_token`)
) ENGINE=INNODB DEFAULT DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci AUTO_INCREMENT=0;

CREATE TABLE `#__js_tmp_schedules` (
	`id`        		INT(11)     NOT NULL AUTO_INCREMENT,
	`date`				DATE 		NOT NULL,
	`important` 		TINYINT(1)	NOT NULL DEFAULT '0',
	`teacher_token` 	VARCHAR(10) NOT NULL,
	`teacher_surname`  	VARCHAR(100),
	`teacher_forename` 	VARCHAR(100),
	`sub_teacher_token`	VARCHAR(10),
	`sub_teacher_surname` 	VARCHAR(100),
	`sub_teacher_forename` 	VARCHAR(100),
	`hour` 				VARCHAR(5)	NOT NULL,
	`block` 			TINYINT 	NOT NULL,
	`subject_token`		VARCHAR(10) NOT NULL,
	`subject_long`		VARCHAR(100),
	`sub_subject_token`	VARCHAR(10) NOT NULL,
	`sub_subject_long`	VARCHAR(100),
	`class_token`       VARCHAR(10) NOT NULL,
	`class_long`		VARCHAR(100),
	`hints`				VARCHAR(500),
	`room_token`		VARCHAR(10),
	`room_long`			VARCHAR(100),
	`sub_room_token`	VARCHAR(10),
	`sub_room_long`		VARCHAR(100),
	`h_key` CHAR(32) NOT NULL,
	`school_year` VARCHAR(9) NOT NULL,
	INDEX idx_tmp_hkey (`h_key`),
	PRIMARY KEY (`id`)
) ENGINE=INNODB DEFAULT DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci AUTO_INCREMENT=0;

-- daily infos
CREATE TABLE `#__js_hints` (
	`id`        		INT(11)     NOT NULL AUTO_INCREMENT,
	`date`				DATE		NOT NULL,
	`hints`				VARCHAR(3000),
	`published` 	    TINYINT(4) 	NOT NULL DEFAULT '1',
	`created_at` 	    TIMESTAMP	NOT NULL DEFAULT CURRENT_TIMESTAMP,
	`changed_at` 	    TIMESTAMP	NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
	PRIMARY KEY (`id`),
	INDEX idx_date(`date`, `published`),
	CONSTRAINT uc_date UNIQUE (`date`)
) ENGINE=INNODB DEFAULT DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci AUTO_INCREMENT=0;

-- daily infos
CREATE TABLE `#__js_supervisions` (
	`id`        		INT(11)     NOT NULL AUTO_INCREMENT,
	`h_key`				CHAR(32) 	NOT NULL,
	`date`				DATE 		NOT NULL,
	`teacher_token` 	VARCHAR(10) NOT NULL,
	`teacher_surname`  	VARCHAR(100),
	`teacher_forename` 	VARCHAR(100),
	`sub_teacher_token`	VARCHAR(10),
	`sub_teacher_surname` 	VARCHAR(100),
	`sub_teacher_forename` 	VARCHAR(100),
	`hour` 				TINYINT 	NOT NULL,
	`hour_label` 		VARCHAR(100),
	`corridor_token`	VARCHAR(10),
	`corridor_long`		VARCHAR(100),
	`mode` 				TINYINT 	NOT NULL,
	`published` 	    TINYINT(4) 	NOT NULL DEFAULT '1',
	`created_at` 	    TIMESTAMP	NOT NULL DEFAULT CURRENT_TIMESTAMP,
	`changed_at` 	    TIMESTAMP	NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
	PRIMARY KEY (`id`),
	INDEX idx_date(`date`, `published`)
) ENGINE=INNODB DEFAULT DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci AUTO_INCREMENT=0;

CREATE VIEW `#__js_teachers` AS ( 
	SELECT DISTINCT 
		teacher_token AS value, 
		(CASE WHEN teacher_forename IS NULL OR teacher_forename = '' THEN teacher_surname ELSE concat(substring(teacher_forename,1,1), '. ', teacher_surname) end) AS text, teacher_surname AS surname
	FROM 
		`#__js_schedules`
	WHERE
		published = 1
);

CREATE VIEW `#__js_sub_teachers` AS ( 
	SELECT DISTINCT 
		sub_teacher_token AS value, 
		(CASE WHEN sub_teacher_forename IS NULL OR sub_teacher_forename = '' THEN sub_teacher_surname ELSE concat(substring(sub_teacher_forename,1,1),'. ', sub_teacher_surname) end) AS text, sub_teacher_surname AS surname
	FROM 
		`#__js_schedules`
	WHERE
		published = 1
);

CREATE VIEW `#__js_rooms` AS (
	SELECT 
		`hour`, block, class_token, room_token, sub_room_token
	FROM 
		`#__js_schedules`
	WHERE 
		published = 1
		AND room_token <> sub_room_token
	ORDER BY 
		`hour`, class_token, room_token
);

-- imports overview
CREATE TABLE `#__js_imports` (
	`id`        		INT(11)     NOT NULL AUTO_INCREMENT,
	`date`				DATE		NOT NULL,
	`user`				VARCHAR(100),
	`message`			VARCHAR(500),
	`created_at` 	    TIMESTAMP	NOT NULL DEFAULT CURRENT_TIMESTAMP,
	PRIMARY KEY (`id`),
	INDEX idx_date(`date`)
) ENGINE=INNODB DEFAULT DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci AUTO_INCREMENT=0;
