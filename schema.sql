-- ============================================
-- HOSTEL MANAGEMENT SYSTEM DATABASE
-- ============================================

-- Create database
CREATE DATABASE IF NOT EXISTS hostel_management;
USE hostel_management;

-- ============================================
-- STUDENTS TABLE
-- ============================================
CREATE TABLE students (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL,
    roll VARCHAR(50) NOT NULL UNIQUE,
    email VARCHAR(100) NOT NULL UNIQUE,
    phone VARCHAR(20) NOT NULL,
    date_of_birth DATE,
    address TEXT,
    guardian_name VARCHAR(100),
    guardian_phone VARCHAR(20),
    emergency_contact VARCHAR(20),
    course VARCHAR(100),
    year_of_study INT,
    admission_date DATE DEFAULT CURRENT_DATE,
    status ENUM('active', 'inactive', 'graduated') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_roll (roll),
    INDEX idx_email (email),
    INDEX idx_status (status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- ROOMS TABLE
-- ============================================
CREATE TABLE rooms (
    id INT PRIMARY KEY AUTO_INCREMENT,
    block VARCHAR(50) NOT NULL,
    room_no VARCHAR(20) NOT NULL,
    capacity INT NOT NULL DEFAULT 4,
    occupied INT NOT NULL DEFAULT 0,
    floor INT,
    room_type ENUM('single', 'double', 'triple', 'quad', 'dormitory') DEFAULT 'quad',
    has_ac BOOLEAN DEFAULT FALSE,
    has_attached_bathroom BOOLEAN DEFAULT TRUE,
    monthly_rent DECIMAL(10, 2),
    status ENUM('available', 'full', 'maintenance', 'closed') DEFAULT 'available',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    UNIQUE KEY unique_room (block, room_no),
    INDEX idx_status (status),
    INDEX idx_block (block),
    CHECK (occupied <= capacity),
    CHECK (occupied >= 0)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- ROOM ALLOCATIONS TABLE
-- ============================================
CREATE TABLE room_allocations (
    id INT PRIMARY KEY AUTO_INCREMENT,
    student_id INT NOT NULL,
    room_id INT NOT NULL,
    bed_number INT,
    allocation_date DATE NOT NULL DEFAULT CURRENT_DATE,
    expected_vacate_date DATE,
    actual_vacate_date DATE,
    allocation_status ENUM('active', 'vacated', 'transferred') DEFAULT 'active',
    remarks TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (student_id) REFERENCES students(id) ON DELETE CASCADE,
    FOREIGN KEY (room_id) REFERENCES rooms(id) ON DELETE CASCADE,
    INDEX idx_student (student_id),
    INDEX idx_room (room_id),
    INDEX idx_status (allocation_status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- CHANGE REQUESTS TABLE
-- ============================================
CREATE TABLE change_requests (
    id INT PRIMARY KEY AUTO_INCREMENT,
    student_id INT NOT NULL,
    from_room VARCHAR(50) NOT NULL,
    to_room VARCHAR(50) NOT NULL,
    reason TEXT,
    request_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    status ENUM('pending', 'approved', 'rejected', 'completed') DEFAULT 'pending',
    approved_by VARCHAR(100),
    approved_date TIMESTAMP NULL,
    rejection_reason TEXT,
    priority ENUM('low', 'medium', 'high', 'urgent') DEFAULT 'medium',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (student_id) REFERENCES students(id) ON DELETE CASCADE,
    INDEX idx_student (student_id),
    INDEX idx_status (status),
    INDEX idx_priority (priority)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- COMPLAINTS TABLE
-- ============================================
CREATE TABLE complaints (
    id INT PRIMARY KEY AUTO_INCREMENT,
    student_id INT NOT NULL,
    room_id INT,
    complaint_type ENUM('maintenance', 'cleanliness', 'electrical', 'plumbing', 'security', 'other') NOT NULL,
    title VARCHAR(200) NOT NULL,
    description TEXT NOT NULL,
    priority ENUM('low', 'medium', 'high', 'urgent') DEFAULT 'medium',
    status ENUM('open', 'in_progress', 'resolved', 'closed') DEFAULT 'open',
    assigned_to VARCHAR(100),
    resolution_notes TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    resolved_at TIMESTAMP NULL,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (student_id) REFERENCES students(id) ON DELETE CASCADE,
    FOREIGN KEY (room_id) REFERENCES rooms(id) ON DELETE SET NULL,
    INDEX idx_student (student_id),
    INDEX idx_status (status),
    INDEX idx_priority (priority)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- VISITORS TABLE
-- ============================================
CREATE TABLE visitors (
    id INT PRIMARY KEY AUTO_INCREMENT,
    student_id INT NOT NULL,
    visitor_name VARCHAR(100) NOT NULL,
    visitor_phone VARCHAR(20) NOT NULL,
    relation VARCHAR(50),
    purpose VARCHAR(200),
    check_in_time TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    check_out_time TIMESTAMP NULL,
    id_proof_type VARCHAR(50),
    id_proof_number VARCHAR(50),
    security_approval BOOLEAN DEFAULT FALSE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (student_id) REFERENCES students(id) ON DELETE CASCADE,
    INDEX idx_student (student_id),
    INDEX idx_checkin (check_in_time)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- PAYMENTS TABLE
-- ============================================
CREATE TABLE payments (
    id INT PRIMARY KEY AUTO_INCREMENT,
    student_id INT NOT NULL,
    payment_type ENUM('rent', 'mess', 'maintenance', 'deposit', 'fine', 'other') NOT NULL,
    amount DECIMAL(10, 2) NOT NULL,
    payment_date DATE NOT NULL DEFAULT CURRENT_DATE,
    payment_method ENUM('cash', 'card', 'upi', 'net_banking', 'cheque') NOT NULL,
    transaction_id VARCHAR(100),
    payment_status ENUM('pending', 'completed', 'failed', 'refunded') DEFAULT 'completed',
    month_year VARCHAR(7), -- Format: YYYY-MM
    receipt_number VARCHAR(50) UNIQUE,
    remarks TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (student_id) REFERENCES students(id) ON DELETE CASCADE,
    INDEX idx_student (student_id),
    INDEX idx_payment_date (payment_date),
    INDEX idx_payment_type (payment_type),
    INDEX idx_month_year (month_year)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- LEAVE RECORDS TABLE
-- ============================================
CREATE TABLE leave_records (
    id INT PRIMARY KEY AUTO_INCREMENT,
    student_id INT NOT NULL,
    leave_from DATE NOT NULL,
    leave_to DATE NOT NULL,
    reason TEXT NOT NULL,
    destination VARCHAR(200),
    contact_during_leave VARCHAR(20),
    status ENUM('pending', 'approved', 'rejected') DEFAULT 'pending',
    approved_by VARCHAR(100),
    approval_date TIMESTAMP NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (student_id) REFERENCES students(id) ON DELETE CASCADE,
    INDEX idx_student (student_id),
    INDEX idx_status (status),
    INDEX idx_dates (leave_from, leave_to)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- STAFF TABLE
-- ============================================
CREATE TABLE staff (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL,
    role ENUM('warden', 'security', 'maintenance', 'cleaner', 'admin', 'other') NOT NULL,
    phone VARCHAR(20) NOT NULL,
    email VARCHAR(100),
    shift ENUM('morning', 'evening', 'night', 'general') DEFAULT 'general',
    assigned_block VARCHAR(50),
    joining_date DATE NOT NULL,
    salary DECIMAL(10, 2),
    status ENUM('active', 'inactive', 'on_leave') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_role (role),
    INDEX idx_status (status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- MESS MENU TABLE
-- ============================================
CREATE TABLE mess_menu (
    id INT PRIMARY KEY AUTO_INCREMENT,
    day_of_week ENUM('Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday') NOT NULL,
    meal_type ENUM('breakfast', 'lunch', 'dinner', 'snacks') NOT NULL,
    menu_items TEXT NOT NULL,
    week_number INT DEFAULT 1,
    effective_from DATE,
    effective_to DATE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_day (day_of_week),
    INDEX idx_meal (meal_type)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- SAMPLE DATA INSERTION
-- ============================================

-- Insert sample students
INSERT INTO students (name, roll, email, phone, course, year_of_study) VALUES
('Rajesh Kumar', 'CS2023001', 'rajesh.kumar@university.edu', '+91 98765 43210', 'Computer Science', 2),
('Priya Sharma', 'EC2023015', 'priya.sharma@university.edu', '+91 98765 43211', 'Electronics', 1),
('Amit Patel', 'ME2022045', 'amit.patel@university.edu', '+91 98765 43212', 'Mechanical', 3),
('Sneha Reddy', 'CS2023067', 'sneha.reddy@university.edu', '+91 98765 43213', 'Computer Science', 2),
('Vikram Singh', 'CE2021089', 'vikram.singh@university.edu', '+91 98765 43214', 'Civil', 4);

-- Insert sample rooms
INSERT INTO rooms (block, room_no, capacity, occupied, floor, room_type, has_ac) VALUES
('A', '101', 4, 3, 1, 'quad', FALSE),
('A', '102', 4, 4, 1, 'quad', FALSE),
('A', '201', 2, 1, 2, 'double', TRUE),
('B', '101', 4, 2, 1, 'quad', FALSE),
('B', '102', 4, 0, 1, 'quad', FALSE),
('B', '201', 2, 2, 2, 'double', TRUE),
('C', '101', 3, 3, 1, 'triple', FALSE),
('C', '102', 3, 1, 1, 'triple', FALSE);

-- Insert sample room allocations
INSERT INTO room_allocations (student_id, room_id, bed_number, allocation_status) VALUES
(1, 1, 1, 'active'),
(2, 1, 2, 'active'),
(3, 4, 1, 'active'),
(4, 6, 1, 'active'),
(5, 7, 1, 'active');

-- Insert sample change requests
INSERT INTO change_requests (student_id, from_room, to_room, reason, status) VALUES
(1, 'A-101', 'B-102', 'Want to be closer to friends', 'pending'),
(3, 'B-101', 'A-201', 'Need quieter environment for studies', 'approved'),
(2, 'A-101', 'C-102', 'Health reasons - need ground floor', 'rejected');

-- Insert sample staff
INSERT INTO staff (name, role, phone, shift, joining_date, status) VALUES
('Dr. Ramesh Gupta', 'warden', '+91 98700 11111', 'general', '2020-01-15', 'active'),
('Suresh Kumar', 'security', '+91 98700 22222', 'night', '2021-06-01', 'active'),
('Mohan Lal', 'maintenance', '+91 98700 33333', 'morning', '2019-03-10', 'active'),
('Lakshmi Devi', 'cleaner', '+91 98700 44444', 'morning', '2020-08-20', 'active');

-- ============================================
-- USEFUL VIEWS
-- ============================================

-- View: Current Room Occupancy
CREATE VIEW current_occupancy AS
SELECT 
    r.id,
    r.block,
    r.room_no,
    r.capacity,
    r.occupied,
    (r.capacity - r.occupied) AS available_beds,
    ROUND((r.occupied / r.capacity) * 100, 2) AS occupancy_percentage,
    r.status
FROM rooms r
WHERE r.status = 'available';

-- View: Student Room Details
CREATE VIEW student_room_details AS
SELECT 
    s.id AS student_id,
    s.name AS student_name,
    s.roll,
    s.phone,
    r.block,
    r.room_no,
    CONCAT(r.block, '-', r.room_no) AS full_room_number,
    ra.bed_number,
    ra.allocation_date,
    ra.allocation_status
FROM students s
LEFT JOIN room_allocations ra ON s.id = ra.student_id AND ra.allocation_status = 'active'
LEFT JOIN rooms r ON ra.room_id = r.id;

-- View: Pending Requests Summary
CREATE VIEW pending_requests_summary AS
SELECT 
    cr.id AS request_id,
    s.name AS student_name,
    s.roll,
    cr.from_room,
    cr.to_room,
    cr.reason,
    cr.priority,
    cr.request_date
FROM change_requests cr
JOIN students s ON cr.student_id = s.id
WHERE cr.status = 'pending'
ORDER BY cr.priority DESC, cr.request_date ASC;

-- ============================================
-- USEFUL STORED PROCEDURES
-- ============================================

DELIMITER //

-- Procedure: Allocate room to student
CREATE PROCEDURE allocate_room(
    IN p_student_id INT,
    IN p_room_id INT,
    IN p_bed_number INT
)
BEGIN
    DECLARE room_capacity INT;
    DECLARE room_occupied INT;
    
    -- Get room details
    SELECT capacity, occupied INTO room_capacity, room_occupied
    FROM rooms WHERE id = p_room_id;
    
    -- Check if room has available beds
    IF room_occupied < room_capacity THEN
        -- Insert allocation
        INSERT INTO room_allocations (student_id, room_id, bed_number)
        VALUES (p_student_id, p_room_id, p_bed_number);
        
        -- Update room occupied count
        UPDATE rooms SET occupied = occupied + 1 WHERE id = p_room_id;
        
        SELECT 'Room allocated successfully' AS message;
    ELSE
        SELECT 'Room is full' AS message;
    END IF;
END //

-- Procedure: Vacate room
CREATE PROCEDURE vacate_room(IN p_allocation_id INT)
BEGIN
    DECLARE v_room_id INT;
    
    -- Get room_id
    SELECT room_id INTO v_room_id 
    FROM room_allocations 
    WHERE id = p_allocation_id;
    
    -- Update allocation status
    UPDATE room_allocations 
    SET allocation_status = 'vacated', 
        actual_vacate_date = CURRENT_DATE
    WHERE id = p_allocation_id;
    
    -- Decrease occupied count
    UPDATE rooms 
    SET occupied = occupied - 1 
    WHERE id = v_room_id AND occupied > 0;
    
    SELECT 'Room vacated successfully' AS message;
END //

DELIMITER ;

-- ============================================
-- TRIGGERS
-- ============================================

DELIMITER //

-- Trigger: Update room status based on occupancy
CREATE TRIGGER update_room_status
AFTER UPDATE ON rooms
FOR EACH ROW
BEGIN
    IF NEW.occupied >= NEW.capacity THEN
        UPDATE rooms SET status = 'full' WHERE id = NEW.id;
    ELSEIF NEW.occupied < NEW.capacity AND NEW.status = 'full' THEN
        UPDATE rooms SET status = 'available' WHERE id = NEW.id;
    END IF;
END //

DELIMITER ;

-- ============================================
-- INDEXES FOR PERFORMANCE
-- ============================================

-- Additional composite indexes
CREATE INDEX idx_student_allocation ON room_allocations(student_id, allocation_status);
CREATE INDEX idx_room_block_status ON rooms(block, status);
CREATE INDEX idx_payment_student_date ON payments(student_id, payment_date);

-- ============================================
-- END OF DATABASE SETUP
-- ============================================