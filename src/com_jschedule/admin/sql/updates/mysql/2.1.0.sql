-- =====================================================================
-- Migration auf Version 2.1.0
-- Grundlage: ADR "Speicherung und Anzeige von Zeitstempeln in Joomla"
--
-- Zweck:
--   Umstellung aller Zeitstempel-Spalten (created_at, changed_at) von
--   TIMESTAMP auf DATETIME, um die serverabhängige, implizite
--   Zeitzonen-Konvertierung von MySQL-TIMESTAMP-Spalten zu eliminieren.
--   Nach dieser Migration werden Zeitstempel ausschließlich über die
--   Joomla-Anwendungsebene (Factory::getDate()->toSql()) in UTC
--   geschrieben; DEFAULT/ON UPDATE CURRENT_TIMESTAMP bleiben als
--   Sicherheitsnetz erhalten, setzen aber eine auf UTC vereinheitlichte
--   MySQL-Session-/Global-Zeitzone auf allen Servern voraus
--   (siehe Umsetzungs-Checkliste im ADR).
--
-- Wichtig:
--   Die Konvertierung TIMESTAMP -> DATETIME übernimmt MySQL anhand der
--   AKTUELLEN Session-Zeitzone zum Zeitpunkt des ALTER TABLE. Da
--   TIMESTAMP-Werte intern in UTC gespeichert sind, wird die Session-
--   Zeitzone hier bewusst auf '+00:00' gesetzt, damit die neuen
--   DATETIME-Werte exakt die bisherigen UTC-Zeitpunkte übernehmen und
--   keine Verschiebung beim Umstellen entsteht.
--
-- Hinweis zur Laufzeit:
--   ALTER TABLE ... MODIFY COLUMN erfordert je nach MySQL-Version und
--   Storage-Engine ggf. einen Table-Rebuild (ALGORITHM=COPY). Bei
--   großen Tabellen (insb. #__js_schedules) vorab Wartungsfenster
--   einplanen und Backup sicherstellen.
-- =====================================================================

-- Aktuelle Session-Zeitzone sichern und auf UTC setzen,
-- damit die Konvertierung der bestehenden TIMESTAMP-Werte korrekt
-- (ohne Verschiebung) erfolgt.
SET @OLD_TIME_ZONE = @@session.time_zone;
SET time_zone = '+00:00';

-- ---------------------------------------------------------------------
-- #__js_schedules
-- ---------------------------------------------------------------------
ALTER TABLE `#__js_schedules`
	MODIFY COLUMN `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
	MODIFY COLUMN `changed_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP;

-- ---------------------------------------------------------------------
-- #__js_hints
-- ---------------------------------------------------------------------
ALTER TABLE `#__js_hints`
	MODIFY COLUMN `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
	MODIFY COLUMN `changed_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP;

-- ---------------------------------------------------------------------
-- #__js_supervisions
-- ---------------------------------------------------------------------
ALTER TABLE `#__js_supervisions`
	MODIFY COLUMN `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
	MODIFY COLUMN `changed_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP;

-- ---------------------------------------------------------------------
-- #__js_imports (nur created_at vorhanden, kein changed_at)
-- ---------------------------------------------------------------------
ALTER TABLE `#__js_imports`
	MODIFY COLUMN `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP;

-- #__js_tmp_schedules besitzt keine Zeitstempel-Spalten und benötigt
-- keine Änderung.

-- Session-Zeitzone wieder auf ursprünglichen Wert zurücksetzen.
SET time_zone = @OLD_TIME_ZONE;

-- =====================================================================
-- Manuell zu prüfen (nicht Teil dieses Scripts, siehe ADR-Checkliste):
--   1. MySQL Server-/Session-Zeitzone auf ALLEN Servern auf UTC/+00:00
--      vereinheitlichen (@@global.time_zone).
--   2. php.ini date.timezone auf allen Servern konsistent setzen.
--   3. Anwendungscode auf date()/strtotime()/NOW() sowie manuell
--      hartkodierte Offsets in Zeitstempel-Kontext durchsuchen und durch
--      Factory::getDate() ersetzen.
--   4. Anzeige über HTMLHelper::_('date', ...) bzw.
--      Factory::getDate($value, 'UTC')->format(..., true) sicherstellen.
-- =====================================================================
