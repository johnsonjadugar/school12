-- School Management System Database Schema
-- Version 1.0.0
-- MySQL 8.0+ Compatible

-- Create database
CREATE DATABASE IF NOT EXISTS school_management
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;

USE school_management;

-- ===========================================
-- CORE TABLES
-- ===========================================

-- User roles table
CREATE TABLE user_roles (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(50) NOT NULL UNIQUE,
    description TEXT,
    permissions JSON,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Users table (authentication and basic user info)
CREATE TABLE users (
    id INT PRIMARY KEY AUTO_INCREMENT,
    username VARCHAR(50) NOT NULL UNIQUE,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role_id INT NOT NULL,
    is_active BOOLEAN DEFAULT TRUE,
    last_login TIMESTAMP NULL,
    password_reset_token VARCHAR(255) NULL,
    password_reset_expires TIMESTAMP NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (role_id) REFERENCES user_roles(id) ON DELETE CASCADE
);

-- Students table
CREATE TABLE students (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NULL,
    scholar_number VARCHAR(20) UNIQUE,
    admission_number VARCHAR(20) UNIQUE,
    admission_date DATE,
    first_name VARCHAR(50) NOT NULL,
    middle_name VARCHAR(50),
    last_name VARCHAR(50) NOT NULL,
    class_id INT,
    section VARCHAR(10),
    date_of_birth DATE,
    gender ENUM('Male', 'Female', 'Other'),
    caste_category VARCHAR(50),
    nationality VARCHAR(50) DEFAULT 'Indian',
    religion VARCHAR(50),
    blood_group VARCHAR(10),
    village VARCHAR(100),
    address TEXT,
    permanent_address TEXT,
    mobile VARCHAR(15),
    email VARCHAR(100),
    aadhar_number VARCHAR(20),
    samagra_number VARCHAR(20),
    apaar_id VARCHAR(20),
    pan_number VARCHAR(20),
    previous_school VARCHAR(100),
    father_name VARCHAR(100),
    mother_name VARCHAR(100),
    guardian_name VARCHAR(100),
    guardian_contact VARCHAR(15),
    medical_conditions TEXT,
    photo_path VARCHAR(255),
    is_active BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_scholar_number (scholar_number),
    INDEX idx_admission_number (admission_number),
    INDEX idx_class_section (class_id, section),
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
);

-- Teachers table
CREATE TABLE teachers (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NULL,
    employee_id VARCHAR(20) UNIQUE,
    first_name VARCHAR(50) NOT NULL,
    middle_name VARCHAR(50),
    last_name VARCHAR(50) NOT NULL,
    date_of_birth DATE,
    gender ENUM('Male', 'Female', 'Other'),
    marital_status ENUM('Single', 'Married', 'Divorced', 'Widowed'),
    blood_group VARCHAR(10),
    qualification VARCHAR(100),
    specialization TEXT,
    designation VARCHAR(100),
    department VARCHAR(100),
    date_of_joining DATE,
    experience_years INT,
    permanent_address TEXT,
    temporary_address TEXT,
    mobile VARCHAR(15),
    email VARCHAR(100),
    aadhar_number VARCHAR(20),
    pan_number VARCHAR(20),
    samagra_id VARCHAR(20),
    medical_conditions TEXT,
    photo_path VARCHAR(255),
    is_active BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_employee_id (employee_id),
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
);

-- Classes table
CREATE TABLE classes (
    id INT PRIMARY KEY AUTO_INCREMENT,
    class_name VARCHAR(50) NOT NULL,
    class_number INT NOT NULL,
    sections JSON, -- Store sections as JSON array
    is_active BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    UNIQUE KEY unique_class (class_name)
);

-- Subjects table
CREATE TABLE subjects (
    id INT PRIMARY KEY AUTO_INCREMENT,
    subject_name VARCHAR(100) NOT NULL,
    subject_code VARCHAR(20) UNIQUE,
    description TEXT,
    is_active BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Class subjects mapping
CREATE TABLE class_subjects (
    id INT PRIMARY KEY AUTO_INCREMENT,
    class_id INT NOT NULL,
    subject_id INT NOT NULL,
    teacher_id INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (class_id) REFERENCES classes(id) ON DELETE CASCADE,
    FOREIGN KEY (subject_id) REFERENCES subjects(id) ON DELETE CASCADE,
    FOREIGN KEY (teacher_id) REFERENCES teachers(id) ON DELETE SET NULL,
    UNIQUE KEY unique_class_subject (class_id, subject_id)
);

-- ===========================================
-- TRANSACTION TABLES
-- ===========================================

-- Attendance table
CREATE TABLE attendance (
    id INT PRIMARY KEY AUTO_INCREMENT,
    student_id INT NOT NULL,
    class_id INT NOT NULL,
    subject_id INT,
    teacher_id INT NOT NULL,
    attendance_date DATE NOT NULL,
    status ENUM('Present', 'Absent', 'Late') NOT NULL,
    remarks TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (student_id) REFERENCES students(id) ON DELETE CASCADE,
    FOREIGN KEY (class_id) REFERENCES classes(id) ON DELETE CASCADE,
    FOREIGN KEY (subject_id) REFERENCES subjects(id) ON DELETE SET NULL,
    FOREIGN KEY (teacher_id) REFERENCES teachers(id) ON DELETE CASCADE,
    UNIQUE KEY unique_attendance (student_id, attendance_date, subject_id),
    INDEX idx_date_class (attendance_date, class_id),
    INDEX idx_student_date (student_id, attendance_date)
);

-- Exams table
CREATE TABLE exams (
    id INT PRIMARY KEY AUTO_INCREMENT,
    exam_name VARCHAR(100) NOT NULL,
    exam_type ENUM('Mid-term', 'Final', 'Custom') DEFAULT 'Custom',
    class_id INT NOT NULL,
    academic_year VARCHAR(20),
    start_date DATE,
    end_date DATE,
    is_active BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (class_id) REFERENCES classes(id) ON DELETE CASCADE,
    INDEX idx_class_year (class_id, academic_year)
);

-- Exam results table
CREATE TABLE exam_results (
    id INT PRIMARY KEY AUTO_INCREMENT,
    exam_id INT NOT NULL,
    student_id INT NOT NULL,
    subject_id INT NOT NULL,
    marks_obtained DECIMAL(5,2),
    max_marks DECIMAL(5,2),
    grade VARCHAR(5),
    remarks TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (exam_id) REFERENCES exams(id) ON DELETE CASCADE,
    FOREIGN KEY (student_id) REFERENCES students(id) ON DELETE CASCADE,
    FOREIGN KEY (subject_id) REFERENCES subjects(id) ON DELETE CASCADE,
    UNIQUE KEY unique_result (exam_id, student_id, subject_id)
);

-- Fees structure table
CREATE TABLE fees (
    id INT PRIMARY KEY AUTO_INCREMENT,
    class_id INT NOT NULL,
    fee_type VARCHAR(100) NOT NULL,
    amount DECIMAL(10,2) NOT NULL,
    frequency ENUM('Monthly', 'Quarterly', 'Half-yearly', 'Yearly', 'One-time') DEFAULT 'Yearly',
    academic_year VARCHAR(20),
    is_active BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (class_id) REFERENCES classes(id) ON DELETE CASCADE,
    INDEX idx_class_year (class_id, academic_year)
);

-- Fee payments table
CREATE TABLE fee_payments (
    id INT PRIMARY KEY AUTO_INCREMENT,
    student_id INT NOT NULL,
    fee_id INT NOT NULL,
    amount_paid DECIMAL(10,2) NOT NULL,
    payment_date DATE NOT NULL,
    payment_mode ENUM('Cash', 'Online', 'Cheque', 'UPI') DEFAULT 'Cash',
    transaction_id VARCHAR(100),
    cheque_number VARCHAR(50),
    receipt_number VARCHAR(50) UNIQUE,
    remarks TEXT,
    collected_by INT, -- User ID of cashier/admin
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (student_id) REFERENCES students(id) ON DELETE CASCADE,
    FOREIGN KEY (fee_id) REFERENCES fees(id) ON DELETE CASCADE,
    FOREIGN KEY (collected_by) REFERENCES users(id) ON DELETE SET NULL,
    INDEX idx_student_date (student_id, payment_date),
    INDEX idx_receipt (receipt_number)
);

-- Expenses table
CREATE TABLE expenses (
    id INT PRIMARY KEY AUTO_INCREMENT,
    expense_date DATE NOT NULL,
    category ENUM('Diesel', 'Staff', 'Bus', 'Maintenance', 'Miscellaneous') DEFAULT 'Miscellaneous',
    reason VARCHAR(255) NOT NULL,
    amount DECIMAL(10,2) NOT NULL,
    payment_mode ENUM('Cash', 'Cheque', 'Online') DEFAULT 'Cash',
    receipt_number VARCHAR(50),
    recorded_by INT, -- User ID
    remarks TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (recorded_by) REFERENCES users(id) ON DELETE SET NULL,
    INDEX idx_date_category (expense_date, category),
    INDEX idx_receipt (receipt_number)
);

-- ===========================================
-- CONTENT TABLES
-- ===========================================

-- Events table
CREATE TABLE events (
    id INT PRIMARY KEY AUTO_INCREMENT,
    title VARCHAR(255) NOT NULL,
    description TEXT,
    event_date DATE,
    event_time TIME,
    venue VARCHAR(255),
    organizer VARCHAR(100),
    contact_info VARCHAR(255),
    image_path VARCHAR(255),
    is_active BOOLEAN DEFAULT TRUE,
    created_by INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE SET NULL,
    INDEX idx_event_date (event_date),
    INDEX idx_active (is_active)
);

-- Gallery table
CREATE TABLE gallery (
    id INT PRIMARY KEY AUTO_INCREMENT,
    title VARCHAR(255),
    description TEXT,
    image_path VARCHAR(255) NOT NULL,
    category VARCHAR(100),
    album_name VARCHAR(100),
    upload_date DATE DEFAULT (CURRENT_DATE),
    is_active BOOLEAN DEFAULT TRUE,
    uploaded_by INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (uploaded_by) REFERENCES users(id) ON DELETE SET NULL,
    INDEX idx_category (category),
    INDEX idx_album (album_name),
    INDEX idx_active (is_active)
);

-- News/Announcements table
CREATE TABLE news (
    id INT PRIMARY KEY AUTO_INCREMENT,
    title VARCHAR(255) NOT NULL,
    content TEXT NOT NULL,
    summary TEXT,
    image_path VARCHAR(255),
    publish_date DATE DEFAULT (CURRENT_DATE),
    expiry_date DATE,
    is_active BOOLEAN DEFAULT TRUE,
    created_by INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE SET NULL,
    INDEX idx_publish_date (publish_date),
    INDEX idx_active (is_active)
);

-- Homepage content table
CREATE TABLE homepage_content (
    id INT PRIMARY KEY AUTO_INCREMENT,
    section VARCHAR(50) NOT NULL, -- hero, about, courses, events, gallery, testimonials, cta
    title VARCHAR(255),
    content TEXT,
    image_path VARCHAR(255),
    link_url VARCHAR(255),
    link_text VARCHAR(100),
    display_order INT DEFAULT 0,
    is_active BOOLEAN DEFAULT TRUE,
    created_by INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE SET NULL,
    UNIQUE KEY unique_section_order (section, display_order),
    INDEX idx_section_active (section, is_active)
);

-- ===========================================
-- SYSTEM TABLES
-- ===========================================

-- Audit logs table
CREATE TABLE audit_logs (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT,
    action VARCHAR(100) NOT NULL,
    table_name VARCHAR(50),
    record_id INT,
    old_values JSON,
    new_values JSON,
    ip_address VARCHAR(45),
    user_agent TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL,
    INDEX idx_user_action (user_id, action),
    INDEX idx_table_record (table_name, record_id),
    INDEX idx_created_at (created_at)
);

-- Settings table
CREATE TABLE settings (
    id INT PRIMARY KEY AUTO_INCREMENT,
    setting_key VARCHAR(100) NOT NULL UNIQUE,
    setting_value TEXT,
    setting_type ENUM('string', 'integer', 'boolean', 'json') DEFAULT 'string',
    description TEXT,
    is_system BOOLEAN DEFAULT FALSE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_key (setting_key)
);

-- Permissions table
CREATE TABLE permissions (
    id INT PRIMARY KEY AUTO_INCREMENT,
    role_id INT NOT NULL,
    module VARCHAR(50) NOT NULL,
    action VARCHAR(50) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (role_id) REFERENCES user_roles(id) ON DELETE CASCADE,
    UNIQUE KEY unique_permission (role_id, module, action),
    INDEX idx_role_module (role_id, module)
);

-- ===========================================
-- INSERT DEFAULT DATA
-- ===========================================

-- Insert default user roles
INSERT INTO user_roles (name, description, permissions) VALUES
('Admin', 'Full system access', '{"all": true}'),
('Teacher', 'Teaching and student management access', '{"attendance": true, "marks": true, "classes": true}'),
('Student', 'Personal academic access', '{"profile": true, "results": true, "attendance": true, "fees": true}'),
('Cashier', 'Financial management access', '{"fees": true, "payments": true, "reports": true}'),
('Parent', 'Child monitoring access', '{"children": true, "attendance": true, "results": true, "fees": true}');

-- Insert default admin user (password: admin123)
INSERT INTO users (username, email, password, role_id) VALUES
('admin', 'admin@school.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 1);

-- Insert sample classes
INSERT INTO classes (class_name, class_number, sections) VALUES
('Nursery', 0, '["A"]'),
('LKG', 0, '["A"]'),
('UKG', 0, '["A"]'),
('Class 1', 1, '["A", "B", "C"]'),
('Class 2', 2, '["A", "B", "C"]'),
('Class 3', 3, '["A", "B", "C"]'),
('Class 4', 4, '["A", "B", "C"]'),
('Class 5', 5, '["A", "B", "C"]'),
('Class 6', 6, '["A", "B", "C"]'),
('Class 7', 7, '["A", "B", "C"]'),
('Class 8', 8, '["A", "B", "C"]'),
('Class 9', 9, '["A", "B", "C"]'),
('Class 10', 10, '["A", "B", "C"]'),
('Class 11', 11, '["A", "B", "C"]'),
('Class 12', 12, '["A", "B", "C"]');

-- Insert sample subjects
INSERT INTO subjects (subject_name, subject_code) VALUES
('English', 'ENG'),
('Hindi', 'HIN'),
('Mathematics', 'MATH'),
('Science', 'SCI'),
('Social Science', 'SST'),
('Computer Science', 'CS'),
('Physical Education', 'PE'),
('Art Education', 'ART'),
('Moral Science', 'MS'),
('Environmental Science', 'EVS');

-- Insert default settings
INSERT INTO settings (setting_key, setting_value, setting_type, description) VALUES
('school_name', 'School Management System', 'string', 'Name of the school'),
('school_address', 'School Address, City, State - PIN', 'string', 'Complete school address'),
('school_phone', '+91-1234567890', 'string', 'School contact number'),
('school_email', 'info@school.com', 'string', 'School email address'),
('academic_year', '2024-2025', 'string', 'Current academic year'),
('currency', 'INR', 'string', 'Currency for financial transactions'),
('timezone', 'Asia/Kolkata', 'string', 'System timezone'),
('date_format', 'd/m/Y', 'string', 'Date display format'),
('session_timeout', '3600', 'integer', 'Session timeout in seconds'),
('max_file_size', '10485760', 'integer', 'Maximum file upload size in bytes');

-- Insert default permissions
INSERT INTO permissions (role_id, module, action) VALUES
-- Admin permissions (all modules)
(1, 'users', 'create'),
(1, 'users', 'read'),
(1, 'users', 'update'),
(1, 'users', 'delete'),
(1, 'students', 'create'),
(1, 'students', 'read'),
(1, 'students', 'update'),
(1, 'students', 'delete'),
(1, 'teachers', 'create'),
(1, 'teachers', 'read'),
(1, 'teachers', 'update'),
(1, 'teachers', 'delete'),
(1, 'classes', 'create'),
(1, 'classes', 'read'),
(1, 'classes', 'update'),
(1, 'classes', 'delete'),
(1, 'attendance', 'create'),
(1, 'attendance', 'read'),
(1, 'attendance', 'update'),
(1, 'attendance', 'delete'),
(1, 'exams', 'create'),
(1, 'exams', 'read'),
(1, 'exams', 'update'),
(1, 'exams', 'delete'),
(1, 'fees', 'create'),
(1, 'fees', 'read'),
(1, 'fees', 'update'),
(1, 'fees', 'delete'),
(1, 'events', 'create'),
(1, 'events', 'read'),
(1, 'events', 'update'),
(1, 'events', 'delete'),
(1, 'gallery', 'create'),
(1, 'gallery', 'read'),
(1, 'gallery', 'update'),
(1, 'gallery', 'delete'),
(1, 'reports', 'read'),
(1, 'settings', 'read'),
(1, 'settings', 'update'),

-- Teacher permissions
(2, 'attendance', 'create'),
(2, 'attendance', 'read'),
(2, 'attendance', 'update'),
(2, 'marks', 'create'),
(2, 'marks', 'read'),
(2, 'marks', 'update'),
(2, 'classes', 'read'),
(2, 'students', 'read'),

-- Student permissions
(3, 'profile', 'read'),
(3, 'profile', 'update'),
(3, 'attendance', 'read'),
(3, 'results', 'read'),
(3, 'fees', 'read'),

-- Cashier permissions
(4, 'fees', 'create'),
(4, 'fees', 'read'),
(4, 'fees', 'update'),
(4, 'payments', 'create'),
(4, 'payments', 'read'),
(4, 'payments', 'update'),
(4, 'reports', 'read'),

-- Parent permissions
(5, 'children', 'read'),
(5, 'attendance', 'read'),
(5, 'results', 'read'),
(5, 'fees', 'read');

-- ===========================================
-- CREATE INDEXES FOR PERFORMANCE
-- ===========================================

-- Additional indexes for better performance
CREATE INDEX idx_students_active ON students(is_active);
CREATE INDEX idx_teachers_active ON teachers(is_active);
CREATE INDEX idx_classes_active ON classes(is_active);
CREATE INDEX idx_subjects_active ON subjects(is_active);
CREATE INDEX idx_exams_active ON exams(is_active);
CREATE INDEX idx_fees_active ON fees(is_active);
CREATE INDEX idx_events_active_date ON events(is_active, event_date);
CREATE INDEX idx_gallery_active_category ON gallery(is_active, category);
CREATE INDEX idx_news_active_publish ON news(is_active, publish_date);
CREATE INDEX idx_homepage_active_section ON homepage_content(is_active, section);
CREATE INDEX idx_audit_logs_created ON audit_logs(created_at);
CREATE INDEX idx_fee_payments_date_amount ON fee_payments(payment_date, amount_paid);
CREATE INDEX idx_expenses_date_amount ON expenses(expense_date, amount);