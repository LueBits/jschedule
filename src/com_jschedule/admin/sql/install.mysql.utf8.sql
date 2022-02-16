-- schedules
CREATE TABLE `#__js_schedules` (
	`id`        		INT(11)     NOT NULL AUTO_INCREMENT,
	`h_key`				CHAR(32) 	NOT NULL,
	`date`				DATE 		NOT NULL,
	`important` 		TINYINT(1)	NOT NULL DEFAULT '0',
	`teacher_token` 	VARCHAR(10) NOT NULL,
	`teacher_long`  	VARCHAR(50),
	`substitute_token` 	VARCHAR(10),
	`substitute_long` 	VARCHAR(50),
	`hour` 				TINYINT 	NOT NULL,
	`block` 			TINYINT 	NOT NULL,
	`lesson_token` 		VARCHAR(10) NOT NULL,
	`lesson_long`		VARCHAR(30),
	`class_token`       VARCHAR(10) NOT NULL,
	`class_long`		VARCHAR(30),
	`hints`				VARCHAR(500),
	`room_token`		VARCHAR(10),
	`room_long`			VARCHAR(30),
	`published` 	    TINYINT(4) 	NOT NULL DEFAULT '1',
	`created_at` 	    TIMESTAMP	NOT NULL DEFAULT CURRENT_TIMESTAMP,
	`changed_at` 	    TIMESTAMP	NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
	PRIMARY KEY (`id`),
	INDEX idx_date(`date`, `published`),
	CONSTRAINT uc_date_hour_class UNIQUE (`date`, `hour`, `class_token`)
) ENGINE=INNODB DEFAULT CHARSET=utf8 AUTO_INCREMENT=0;

-- daily infos
CREATE TABLE `#__js_daily_hints` (
	`id`        		INT(11)     NOT NULL AUTO_INCREMENT,
	`date`				DATE 		NOT NULL,
	`hints`				VARCHAR(max),
	`published` 	    TINYINT(4) 	NOT NULL DEFAULT '1',
	`created_at` 	    TIMESTAMP	NOT NULL DEFAULT CURRENT_TIMESTAMP,
	`changed_at` 	    TIMESTAMP	NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
	PRIMARY KEY (`id`),
	INDEX idx_date(`date`, `published`),
	CONSTRAINT uc_date UNIQUE (`date`)
) ENGINE=INNODB DEFAULT CHARSET=utf8 AUTO_INCREMENT=0;