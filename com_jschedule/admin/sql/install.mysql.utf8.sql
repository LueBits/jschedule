CREATE TABLE `#__js_schedules` (
	`id`        				INT(11)     NOT NULL AUTO_INCREMENT,
	`important` 				TINYINT(1)	NOT NULL DEFAULT '0',
	`teacher_token` 		VARCHAR(10) NOT NULL,
	`teacher_long`  		VARCHAR(50),
	`substitute_token` 	VARCHAR(10),
	`substitute_long` 	VARCHAR(50),
	`hour` 							TINYINT 		NOT NULL,
	`block` 						TINYINT 		NOT NULL,
	`lesson_token` 			VARCHAR(10) NOT NULL,
	`lesson_long`				VARCHAR(30),
	`class_token`       VARCHAR(10) NOT NULL,
	`class_long`				VARCHAR(30),
	`hints`							VARCHAR(500),
	`room_token`				VARCHAR(10),
	`room_long`					VARCHAR(30),
	`date`							DATE 				NOT NULL,
	`published` 	    	TINYINT(4) 	NOT NULL DEFAULT '1',
	PRIMARY KEY (`id`)
) ENGINE=INNODB DEFAULT CHARSET=utf8 AUTO_INCREMENT=0;

CREATE TABLE `#__js_uploads` (
	`id`   INT(11)     NOT NULL AUTO_INCREMENT,
	`file` VARCHAR(255) NOT NULL,
	`date` DATE				 NOT NULL,
	`user` VARCHAR(50) NOT NULL,
	PRIMARY KEY (`id`)
) ENGINE=INNODB DEFAULT CHARSET=utf8 AUTO_INCREMENT=0;

-- debug code
INSERT INTO `#__js_helloworld` (`greeting`) VALUES
('Hello World!'),
('Goodbye World!');

INSERT INTO `#__js_schedules` (`important`,`teacher_token`,`teacher_long`,`substitute_token`,`substitute_long`,`hour`,`block`,`lesson_token`,`lesson_long`,`class_token`,`class_long`,`hints`,`room_token`,`room_long`,`date`)
VALUES
(0,'Böh','Böhne','Lor','Lorenz',3,2,'FR','Französisch','8FR','8FR','DE','0.12','0.12','2020-09-01'),
(0,'Böh','Böhne','Lor','Lorenz',4,2,'FR','Französisch','8FR','8FR','DE','0.12','0.12','2020-09-01'),
(1,'Böh','Böhne','Aus','Ausfall',5,3,'','','12FR','',NULL,NULL,NULL,'2020-09-01');
