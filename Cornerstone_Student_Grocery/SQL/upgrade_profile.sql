-- Run ONCE in phpMyAdmin (SQL tab) on the database cornerstone_student_grocery.

-- 1) Student Points (+0.5 for the first sign-in of each day)
ALTER TABLE users
  ADD COLUMN points DECIMAL(8,1) NOT NULL DEFAULT 0,
  ADD COLUMN points_day DATE NULL;

-- 2) Lets a student change their Student ID: the linked rows follow the new ID automatically.
--    (If a name below is not found, run  SHOW CREATE TABLE security_answers;  and use the constraint name it shows.)
ALTER TABLE security_answers DROP FOREIGN KEY security_answers_ibfk_1,
  ADD FOREIGN KEY (id_number) REFERENCES users(id_number) ON DELETE CASCADE ON UPDATE CASCADE;
ALTER TABLE password_history DROP FOREIGN KEY password_history_ibfk_1,
  ADD FOREIGN KEY (id_number) REFERENCES users(id_number) ON DELETE CASCADE ON UPDATE CASCADE;
ALTER TABLE otps DROP FOREIGN KEY otps_ibfk_1,
  ADD FOREIGN KEY (id_number) REFERENCES users(id_number) ON DELETE CASCADE ON UPDATE CASCADE;
