-- 1. Live-Tabellen mit Foreign Keys zuerst löschen
DROP TABLE IF EXISTS `#__jschedule_lessons`;
DROP TABLE IF EXISTS `#__jschedule_supervisions`;

-- 2. Staging-Tabellen löschen (haben keine FKs, Reihenfolge egal)
DROP TABLE IF EXISTS `#__jschedule_stage_lessons`;
DROP TABLE IF EXISTS `#__jschedule_stage_supervisions`;

-- 3. Unabhängige Tabellen löschen
DROP TABLE IF EXISTS `#__jschedule_daily_hints`;
DROP TABLE IF EXISTS `#__jschedule_import_log`;

-- 4. Stammdaten-Tabellen zuletzt löschen (jetzt, wo keine Fremdschlüssel mehr auf sie verweisen)
DROP TABLE IF EXISTS `#__jschedule_teachers`;
DROP TABLE IF EXISTS `#__jschedule_rooms`;
DROP TABLE IF EXISTS `#__jschedule_subjects`;
DROP TABLE IF EXISTS `#__jschedule_classes`;
DROP TABLE IF EXISTS `#__jschedule_corridors`;