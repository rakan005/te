-- For users who ALREADY ran the PREVIOUS Hybrid Grayscale website's upgrade_existing.sql.
-- That version added students.password_hash, but not instructors.password_hash.
-- Run this only if students.password_hash exists already.
USE campus_workshop_db;
ALTER TABLE instructors ADD COLUMN password_hash VARCHAR(255) NULL;
-- Enable the three original instructor demo accounts only.
UPDATE instructors SET password_hash='$2y$12$yWxVmRBC7JTMnWdNhJ.NvOZWST81ZNjdmO0gguvKjxTBS44BA2Ec6'
WHERE email IN ('ahmad.instructor@example.com','sara.instructor@example.com','omar.instructor@example.com') AND password_hash IS NULL;
