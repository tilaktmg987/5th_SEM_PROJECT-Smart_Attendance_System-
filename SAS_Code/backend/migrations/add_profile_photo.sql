-- Run once on existing databases: adds profile photo support to users
USE smart_attendance;

ALTER TABLE users
    ADD COLUMN profile_photo VARCHAR(255) NULL DEFAULT NULL AFTER semester;
