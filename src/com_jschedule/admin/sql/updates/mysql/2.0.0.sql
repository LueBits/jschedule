-- imports overview
CREATE TABLE `#__js_imports` (
	`id`        		INT(11)     NOT NULL AUTO_INCREMENT,
	`date`				DATE		NOT NULL,
	`user`				VARCHAR(100),
	`message`			VARCHAR(500),
	`created_at` 	    TIMESTAMP	NOT NULL DEFAULT CURRENT_TIMESTAMP,
	PRIMARY KEY (`id`),
	INDEX idx_date(`date`)
) ENGINE=INNODB DEFAULT CHARSET=latin2 AUTO_INCREMENT=0;