ALTER TABLE `#__js_schedules` MODIFY teacher_surname VARCHAR(100);
ALTER TABLE `#__js_schedules` MODIFY teacher_forename VARCHAR(100);
ALTER TABLE `#__js_schedules` MODIFY sub_teacher_surname VARCHAR(100);
ALTER TABLE `#__js_schedules` MODIFY sub_teacher_forename VARCHAR(100);
ALTER TABLE `#__js_schedules` MODIFY subject_long VARCHAR(100);
ALTER TABLE `#__js_schedules` MODIFY sub_subject_long VARCHAR(100);
ALTER TABLE `#__js_schedules` MODIFY class_long VARCHAR(100);
ALTER TABLE `#__js_schedules` MODIFY room_long VARCHAR(100);
ALTER TABLE `#__js_schedules` MODIFY sub_room_long VARCHAR(100);

ALTER TABLE `#__js_tmp_schedules` MODIFY teacher_surname VARCHAR(100);
ALTER TABLE `#__js_tmp_schedules` MODIFY teacher_forename VARCHAR(100);
ALTER TABLE `#__js_tmp_schedules` MODIFY sub_teacher_surname VARCHAR(100);
ALTER TABLE `#__js_tmp_schedules` MODIFY sub_teacher_forename VARCHAR(100);
ALTER TABLE `#__js_tmp_schedules` MODIFY subject_long VARCHAR(100);
ALTER TABLE `#__js_tmp_schedules` MODIFY sub_subject_long VARCHAR(100);
ALTER TABLE `#__js_tmp_schedules` MODIFY class_long VARCHAR(100);
ALTER TABLE `#__js_tmp_schedules` MODIFY room_long VARCHAR(100);
ALTER TABLE `#__js_tmp_schedules` MODIFY sub_room_long VARCHAR(100);

ALTER TABLE `#__js_supervisions` MODIFY teacher_surname VARCHAR(100);
ALTER TABLE `#__js_supervisions` MODIFY teacher_forename VARCHAR(100);
ALTER TABLE `#__js_supervisions` MODIFY sub_teacher_surname VARCHAR(100);
ALTER TABLE `#__js_supervisions` MODIFY sub_teacher_forename VARCHAR(100);
ALTER TABLE `#__js_supervisions` MODIFY hour_label VARCHAR(100);
ALTER TABLE `#__js_supervisions` MODIFY corridor_long VARCHAR(100);
