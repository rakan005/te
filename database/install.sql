-- NEW / EMPTY database ONLY. Five original related tables.
-- Password columns are Stage 2 additions so PHP login can work.
CREATE DATABASE IF NOT EXISTS campus_workshop_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE campus_workshop_db;

CREATE TABLE categories (
 category_id INT AUTO_INCREMENT PRIMARY KEY,
 category_name VARCHAR(80) NOT NULL UNIQUE,
 description VARCHAR(255)
) ENGINE=InnoDB;

CREATE TABLE instructors (
 instructor_id INT AUTO_INCREMENT PRIMARY KEY,
 full_name VARCHAR(100) NOT NULL,
 email VARCHAR(120) NOT NULL UNIQUE,
 specialty VARCHAR(100) NOT NULL,
 password_hash VARCHAR(255) NULL
) ENGINE=InnoDB;

CREATE TABLE students (
 student_id INT AUTO_INCREMENT PRIMARY KEY,
 university_id VARCHAR(20) NOT NULL UNIQUE,
 full_name VARCHAR(100) NOT NULL,
 university_email VARCHAR(120) NOT NULL UNIQUE,
 major VARCHAR(80) NOT NULL,
 password_hash VARCHAR(255) NULL
) ENGINE=InnoDB;

CREATE TABLE workshops (
 workshop_id INT AUTO_INCREMENT PRIMARY KEY,
 category_id INT NOT NULL,
 instructor_id INT NOT NULL,
 title VARCHAR(120) NOT NULL,
 description VARCHAR(255) NOT NULL,
 workshop_date DATE NOT NULL,
 location VARCHAR(100) NOT NULL,
 capacity INT NOT NULL,
 CONSTRAINT chk_workshop_capacity CHECK (capacity > 0),
 CONSTRAINT fk_workshop_category FOREIGN KEY (category_id)
  REFERENCES categories(category_id) ON UPDATE CASCADE ON DELETE RESTRICT,
 CONSTRAINT fk_workshop_instructor FOREIGN KEY (instructor_id)
  REFERENCES instructors(instructor_id) ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB;

CREATE TABLE registrations (
 registration_id INT AUTO_INCREMENT PRIMARY KEY,
 student_id INT NOT NULL,
 workshop_id INT NOT NULL,
 registration_date TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
 status ENUM('Registered', 'Cancelled') NOT NULL DEFAULT 'Registered',
 CONSTRAINT uq_student_workshop UNIQUE(student_id,workshop_id),
 CONSTRAINT fk_registration_student FOREIGN KEY(student_id)
  REFERENCES students(student_id) ON UPDATE CASCADE ON DELETE CASCADE,
 CONSTRAINT fk_registration_workshop FOREIGN KEY(workshop_id)
  REFERENCES workshops(workshop_id) ON UPDATE CASCADE ON DELETE CASCADE
) ENGINE=InnoDB;

INSERT INTO categories (category_name,description) VALUES
('Programming','Workshops on programming languages and logic'),
('Web Development','Workshops on building websites'),
('Artificial Intelligence','Workshops on AI concepts and applications');

INSERT INTO instructors (full_name,email,specialty,password_hash) VALUES
('Ahmad Khaled','ahmad.instructor@example.com','Java Programming','$2y$12$yWxVmRBC7JTMnWdNhJ.NvOZWST81ZNjdmO0gguvKjxTBS44BA2Ec6'),
('Sara Ali','sara.instructor@example.com','Web Development','$2y$12$yWxVmRBC7JTMnWdNhJ.NvOZWST81ZNjdmO0gguvKjxTBS44BA2Ec6'),
('Omar Hassan','omar.instructor@example.com','Artificial Intelligence','$2y$12$yWxVmRBC7JTMnWdNhJ.NvOZWST81ZNjdmO0gguvKjxTBS44BA2Ec6');

INSERT INTO students (university_id,full_name,university_email,major,password_hash) VALUES
('2024001','Ali Ahmad','ali.student@example.com','Software Engineering','$2y$12$RZZpuUmAaYtzZI46T3zzVe/tXnWskwEKEWnF2SZuEFh.CVy76tT3K'),
('2024002','Lina Omar','lina.student@example.com','Computer Science','$2y$12$RZZpuUmAaYtzZI46T3zzVe/tXnWskwEKEWnF2SZuEFh.CVy76tT3K'),
('2024003','Khaled Sami','khaled.student@example.com','Software Engineering','$2y$12$RZZpuUmAaYtzZI46T3zzVe/tXnWskwEKEWnF2SZuEFh.CVy76tT3K'),
('2024004','Noor Tareq','noor.student@example.com','Cybersecurity','$2y$12$RZZpuUmAaYtzZI46T3zzVe/tXnWskwEKEWnF2SZuEFh.CVy76tT3K'),
('2024005','Yazan Adel','yazan.student@example.com','Computer Science','$2y$12$RZZpuUmAaYtzZI46T3zzVe/tXnWskwEKEWnF2SZuEFh.CVy76tT3K');

INSERT INTO workshops (category_id,instructor_id,title,description,workshop_date,location,capacity) VALUES
(1,1,'Java Basics','Introduction to Java programming','2026-12-10','Lab 1',30),
(2,2,'HTML and CSS','Building web pages with HTML and CSS','2026-12-15','Lab 2',25),
(3,3,'Introduction to AI','Artificial intelligence fundamentals','2026-12-20','Lab 3',40),
(1,1,'Problem Solving','Programming problem-solving practice','2026-12-22','Lab 1',35),
(2,2,'JavaScript Basics','Interactive web pages with JavaScript','2026-12-28','Lab 2',25);

INSERT INTO registrations (student_id,workshop_id,status) VALUES
(1,1,'Registered'),(2,1,'Registered'),(3,2,'Registered'),
(1,3,'Registered'),(4,3,'Registered'),(5,4,'Registered'),(2,5,'Cancelled');
