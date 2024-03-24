ALTER TABLE `#__js_schedules` CHANGE COLUMN `hour` `hour_old` tinyint; 
ALTER TABLE `#__js_schedules` ADD `hour` VARCHAR(5) NOT NULL AFTER `hour_old`;

UPDATE `#__js_schedules` SET `hour` = convert(`hour_old`, CHAR);

ALTER TABLE `#__js_schedules` DROP COLUMN `hour_old`;
