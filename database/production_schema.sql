-- Schema for a brand-new Railway MySQL database.
-- Does NOT create students or an administrator with a known public password.
-- Import this into the selected MySQL database; it does not create a database name.
CREATE TABLE IF NOT EXISTS categories (
 category_id INT AUTO_INCREMENT PRIMARY KEY,
 category_name VARCHAR(80) NOT NULL UNIQUE,
 description VARCHAR(255)
) ENGINE=InnoDB;
CREATE TABLE IF NOT EXISTS instructors (
 instructor_id INT AUTO_INCREMENT PRIMARY KEY,
 full_name VARCHAR(100) NOT NULL,
 email VARCHAR(120) NOT NULL UNIQUE,
 specialty VARCHAR(100) NOT NULL,
 password_hash VARCHAR(255) NULL
) ENGINE=InnoDB;
CREATE TABLE IF NOT EXISTS students (
 student_id INT AUTO_INCREMENT PRIMARY KEY,
 university_id VARCHAR(20) NOT NULL UNIQUE,
 full_name VARCHAR(100) NOT NULL,
 university_email VARCHAR(120) NOT NULL UNIQUE,
 major VARCHAR(80) NOT NULL,
 password_hash VARCHAR(255) NULL
) ENGINE=InnoDB;
CREATE TABLE IF NOT EXISTS workshops (
 workshop_id INT AUTO_INCREMENT PRIMARY KEY,
 category_id INT NOT NULL,
 instructor_id INT NOT NULL,
 title VARCHAR(120) NOT NULL,
 description VARCHAR(255) NOT NULL,
 workshop_date DATE NOT NULL,
 location VARCHAR(100) NOT NULL,
 capacity INT NOT NULL,
 CONSTRAINT chk_workshop_capacity CHECK (capacity > 0),
 CONSTRAINT fk_workshop_category FOREIGN KEY (category_id) REFERENCES categories(category_id)
   ON UPDATE CASCADE ON DELETE RESTRICT,
 CONSTRAINT fk_workshop_instructor FOREIGN KEY (instructor_id) REFERENCES instructors(instructor_id)
   ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB;
CREATE TABLE IF NOT EXISTS registrations (
 registration_id INT AUTO_INCREMENT PRIMARY KEY,
 student_id INT NOT NULL,
 workshop_id INT NOT NULL,
 registration_date TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
 status ENUM('Registered','Cancelled') NOT NULL DEFAULT 'Registered',
 CONSTRAINT uq_student_workshop UNIQUE(student_id,workshop_id),
 CONSTRAINT fk_registration_student FOREIGN KEY (student_id) REFERENCES students(student_id)
   ON UPDATE CASCADE ON DELETE CASCADE,
 CONSTRAINT fk_registration_workshop FOREIGN KEY (workshop_id) REFERENCES workshops(workshop_id)
   ON UPDATE CASCADE ON DELETE CASCADE
) ENGINE=InnoDB;
INSERT IGNORE INTO categories (category_name, description) VALUES
 ('Programming','Workshops on programming languages and logic'),
 ('Web Development','Workshops on building websites'),
 ('Artificial Intelligence','Workshops on AI concepts and applications');
