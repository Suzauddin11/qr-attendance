-- ============================================================
-- QR Attendance System – Full Database Schema + Seed Data
-- MySQL 5.7+ / MariaDB 10+
-- ============================================================

CREATE DATABASE IF NOT EXISTS attendance_system
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE attendance_system;

SET FOREIGN_KEY_CHECKS = 0;
DROP TABLE IF EXISTS attendance;
DROP TABLE IF EXISTS students;
DROP TABLE IF EXISTS subjects;
DROP TABLE IF EXISTS teachers;
DROP TABLE IF EXISTS classes;
DROP TABLE IF EXISTS departments;
DROP TABLE IF EXISTS admins;
SET FOREIGN_KEY_CHECKS = 1;

-- ---------- ADMINS ----------
CREATE TABLE admins (
  id         INT AUTO_INCREMENT PRIMARY KEY,
  username   VARCHAR(50)  NOT NULL UNIQUE,
  password   VARCHAR(255) NOT NULL,
  name       VARCHAR(100) NOT NULL,
  email      VARCHAR(120) UNIQUE,
  created_at TIMESTAMP    DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ---------- DEPARTMENTS ----------
CREATE TABLE departments (
  id              INT AUTO_INCREMENT PRIMARY KEY,
  department_name VARCHAR(120) NOT NULL UNIQUE,
  created_at      TIMESTAMP    DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ---------- CLASSES ----------
CREATE TABLE classes (
  id            INT AUTO_INCREMENT PRIMARY KEY,
  class_name    VARCHAR(80)  NOT NULL,
  department_id INT          NULL,
  created_at    TIMESTAMP    DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (department_id) REFERENCES departments(id) ON DELETE SET NULL
) ENGINE=InnoDB;

-- ---------- TEACHERS ----------
CREATE TABLE teachers (
  id            INT AUTO_INCREMENT PRIMARY KEY,
  teacher_id    VARCHAR(30)  NOT NULL UNIQUE,
  name          VARCHAR(120) NOT NULL,
  email         VARCHAR(120) NOT NULL UNIQUE,
  phone         VARCHAR(20),
  department_id INT          NULL,
  password      VARCHAR(255) NOT NULL,
  created_at    TIMESTAMP    DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (department_id) REFERENCES departments(id) ON DELETE SET NULL
) ENGINE=InnoDB;

-- ---------- SUBJECTS ----------
CREATE TABLE subjects (
  id            INT AUTO_INCREMENT PRIMARY KEY,
  subject_code  VARCHAR(30)  NOT NULL UNIQUE,
  subject_name  VARCHAR(150) NOT NULL,
  department_id INT          NULL,
  teacher_id    INT          NULL,
  created_at    TIMESTAMP    DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (department_id) REFERENCES departments(id) ON DELETE SET NULL,
  FOREIGN KEY (teacher_id)    REFERENCES teachers(id)    ON DELETE SET NULL
) ENGINE=InnoDB;

-- ---------- STUDENTS ----------
CREATE TABLE students (
  id            INT AUTO_INCREMENT PRIMARY KEY,
  student_id    VARCHAR(30)  NOT NULL UNIQUE,
  name          VARCHAR(120) NOT NULL,
  email         VARCHAR(120) NOT NULL UNIQUE,
  phone         VARCHAR(20),
  department_id INT          NULL,
  class_id      INT          NULL,
  semester      INT          NULL,
  qr_code       TEXT,
  password      VARCHAR(255) NOT NULL,
  created_at    TIMESTAMP    DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (department_id) REFERENCES departments(id) ON DELETE SET NULL,
  FOREIGN KEY (class_id)      REFERENCES classes(id)     ON DELETE SET NULL
) ENGINE=InnoDB;

-- ---------- ATTENDANCE ----------
CREATE TABLE attendance (
  id          INT AUTO_INCREMENT PRIMARY KEY,
  student_id  INT NOT NULL,
  teacher_id  INT NULL,
  subject_id  INT NULL,
  date        DATE NOT NULL,
  time        TIME NOT NULL,
  status      ENUM('Present','Absent','Late') NOT NULL DEFAULT 'Present',
  created_at  TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  UNIQUE KEY uniq_att (student_id, subject_id, date),
  FOREIGN KEY (student_id) REFERENCES students(id) ON DELETE CASCADE,
  FOREIGN KEY (teacher_id) REFERENCES teachers(id) ON DELETE SET NULL,
  FOREIGN KEY (subject_id) REFERENCES subjects(id) ON DELETE SET NULL
) ENGINE=InnoDB;

-- ============================================================
--  SEED DATA
--  All passwords below are the plain word `admin123`, `teacher123`, `student123`
--  hashed with PHP password_hash(..., PASSWORD_BCRYPT). Feel free to regenerate
--  hashes via install.php.
-- ============================================================

-- Admin (password: admin123)
INSERT INTO admins (username, password, name, email) VALUES
('admin', '$2y$10$w1LzcQIVfrPKt5J14lVzQeVQxvXfB0YuKMvE6VYy2rvT9Sxq3rjuG', 'Administrator', 'admin@example.com');

-- Departments
INSERT INTO departments (department_name) VALUES
('Computer Science'), ('Information Technology'), ('Electronics'), ('Mechanical Engineering');

-- Classes
INSERT INTO classes (class_name, department_id) VALUES
('CS-A', 1), ('CS-B', 1), ('IT-A', 2), ('EC-A', 3), ('ME-A', 4);

-- Teachers (password: teacher123)
INSERT INTO teachers (teacher_id, name, email, phone, department_id, password) VALUES
('T1001', 'Dr. Ramesh Kumar',   'ramesh@example.com',   '9876543210', 1, '$2y$10$YqUwB6zTx4KcQVoyu4o.QOB7v3aZxq06lRJ9Q4dq6nSlYyQoQ7xa2'),
('T1002', 'Prof. Anita Sharma', 'anita@example.com',    '9876543211', 2, '$2y$10$YqUwB6zTx4KcQVoyu4o.QOB7v3aZxq06lRJ9Q4dq6nSlYyQoQ7xa2');

-- Subjects
INSERT INTO subjects (subject_code, subject_name, department_id, teacher_id) VALUES
('CS101', 'Data Structures',       1, 1),
('CS102', 'Database Systems',      1, 1),
('IT201', 'Web Development',       2, 2),
('EC301', 'Digital Electronics',   3, NULL);

-- Students (password: student123)
INSERT INTO students (student_id, name, email, phone, department_id, class_id, semester, password) VALUES
('S2001', 'Aarav Singh',   'aarav@example.com',   '9000000001', 1, 1, 3, '$2y$10$Y1DjMFuU/dGmoTQfB2h8YOhk8UP2xM8x7hj3nD/T3aQGh8QfB9pl.'),
('S2002', 'Diya Patel',    'diya@example.com',    '9000000002', 1, 1, 3, '$2y$10$Y1DjMFuU/dGmoTQfB2h8YOhk8UP2xM8x7hj3nD/T3aQGh8QfB9pl.'),
('S2003', 'Ishaan Verma',  'ishaan@example.com',  '9000000003', 2, 3, 5, '$2y$10$Y1DjMFuU/dGmoTQfB2h8YOhk8UP2xM8x7hj3nD/T3aQGh8QfB9pl.'),
('S2004', 'Kavya Iyer',    'kavya@example.com',   '9000000004', 3, 4, 5, '$2y$10$Y1DjMFuU/dGmoTQfB2h8YOhk8UP2xM8x7hj3nD/T3aQGh8QfB9pl.');

-- ============================================================
-- IMPORTANT:
--   The bcrypt hashes above are placeholders. After importing this
--   file, please run   install.php   from your browser once:
--       http://localhost/attendance-system/install.php
--   It will (re)hash the default passwords using this server's PHP,
--   generate signed QR tokens for the seeded students, and lock itself.
-- ============================================================
