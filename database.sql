-- database_schema.sql
-- Corrected version for INT user_id

-- Courses table
CREATE TABLE IF NOT EXISTS courses (
    course_id INT AUTO_INCREMENT PRIMARY KEY,
    course_code VARCHAR(20) UNIQUE NOT NULL,
    course_name VARCHAR(100) NOT NULL,
    description TEXT,
    faculty_id INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_faculty_courses (faculty_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Course enrollments table
CREATE TABLE IF NOT EXISTS course_enrollments (
    enrollment_id INT AUTO_INCREMENT PRIMARY KEY,
    course_id INT NOT NULL,
    student_id INT NOT NULL,
    status ENUM('pending', 'approved', 'rejected') DEFAULT 'pending',
    requested_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    processed_at TIMESTAMP NULL,
    INDEX idx_student_enrollments (student_id),
    INDEX idx_enrollment_status (status),
    INDEX idx_course_enrollments (course_id, status),
    UNIQUE KEY unique_enrollment (course_id, student_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Add foreign keys
ALTER TABLE courses 
ADD CONSTRAINT fk_faculty 
FOREIGN KEY (faculty_id) REFERENCES users(user_id) ON DELETE CASCADE;

ALTER TABLE course_enrollments 
ADD CONSTRAINT fk_course 
FOREIGN KEY (course_id) REFERENCES courses(course_id) ON DELETE CASCADE;

ALTER TABLE course_enrollments 
ADD CONSTRAINT fk_student 
FOREIGN KEY (student_id) REFERENCES users(user_id) ON DELETE CASCADE;