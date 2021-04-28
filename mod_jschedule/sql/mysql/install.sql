CREATE TABLE IF NOT EXISTS '#__lx_class' (
	'id' int NOT NULL AUTO_INCREMENT,
	'short_name' varchar(10) NOT NULL,
	'long_name' varchar(100),
  PRIMARY KEY ('id')
) ENGINE=INNODB DEFAULT CHARSET=utf8 AUTO_INCREMENT=1;

CREATE TABLE IF NOT EXISTS '#__lx_date' (
	'id' int NOT NULL AUTO_INCREMENT,
	'week' tinyint NOT NULL,
	'first_day' date NOT NULL,
    'school_week' tinyint NOT NULL,
  PRIMARY KEY ('id')
) ENGINE=INNODB DEFAULT CHARSET=utf8 AUTO_INCREMENT=1;

CREATE TABLE IF NOT EXISTS '#__lx_lesson' (
	'id' int NOT NULL AUTO_INCREMENT,
    'teacher_id' int NOT NULL,
    'weekday' tinyint NOT NULL,
    'lesson_no' tinyint NOT NULL,
    'subject_id' int NOT NULL,
    'room_id' int NOT NULL,
	'untis_key' tinyint NOT NULL,

    'week_key' char(53) NOT NULL,   --TODO sollte doch besser gehen

  PRIMARY KEY ('id')
) ENGINE=INNODB DEFAULT CHARSET=utf8 AUTO_INCREMENT=1;

CREATE TABLE IF NOT EXISTS '#__lx_room' (
	'id' int NOT NULL AUTO_INCREMENT,
	'short_name' varchar(10) NOT NULL,
	'long_name' varchar(100),
  PRIMARY KEY ('id')
) ENGINE=INNODB DEFAULT CHARSET=utf8 AUTO_INCREMENT=1;

CREATE TABLE IF NOT EXISTS '#__lx_subject' (
	'id' int NOT NULL AUTO_INCREMENT,
	'short_name' varchar(10) NOT NULL,
	'long_name' varchar(100),
  PRIMARY KEY ('id')
) ENGINE=INNODB DEFAULT CHARSET=utf8 AUTO_INCREMENT=1;

CREATE TABLE IF NOT EXISTS '#__lx_teacher' (
	'id' int NOT NULL AUTO_INCREMENT,
	'short_name' varchar(10) NOT NULL,
	'long_name' varchar(100),
  PRIMARY KEY ('id')
) ENGINE=INNODB DEFAULT CHARSET=utf8 AUTO_INCREMENT=1;
