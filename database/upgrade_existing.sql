-- ONLY for your EXISTING Stage 1 campus_workshop_db.
-- Run these ALTER statements ONCE. They preserve all five tables and all rows.
USE campus_workshop_db;
ALTER TABLE students ADD COLUMN password_hash VARCHAR(255) NULL;
ALTER TABLE instructors ADD COLUMN password_hash VARCHAR(255) NULL;

-- The following UPDATE commands enable only the ORIGINAL classroom demo profiles.
-- Remove them if you already have real accounts. Do NOT reuse demo credentials online.
UPDATE students SET password_hash='$2y$12$RZZpuUmAaYtzZI46T3zzVe/tXnWskwEKEWnF2SZuEFh.CVy76tT3K'
WHERE university_id IN ('2024001','2024002','2024003','2024004','2024005') AND password_hash IS NULL;

UPDATE instructors SET password_hash='$2y$12$yWxVmRBC7JTMnWdNhJ.NvOZWST81ZNjdmO0gguvKjxTBS44BA2Ec6'
WHERE email IN ('ahmad.instructor@example.com','sara.instructor@example.com','omar.instructor@example.com') AND password_hash IS NULL;
