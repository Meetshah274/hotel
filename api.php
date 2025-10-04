<?php
/**
 * Hostel Management System - API Backend
 * Modern PHP API with proper error handling and security
 */

// Enable error reporting for development (disable in production)
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Set headers for JSON response and CORS
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE');
header('Access-Control-Allow-Headers: Content-Type');

// Database configuration
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'hostel_management');

// Database connection class
class Database {
    private $conn;
    
    public function __construct() {
        try {
            $this->conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
            
            if ($this->conn->connect_error) {
                throw new Exception("Connection failed: " . $this->conn->connect_error);
            }
            
            $this->conn->set_charset("utf8mb4");
            
            // Create tables if they don't exist
            $this->initializeTables();
            
        } catch (Exception $e) {
            $this->sendResponse(['error' => 'Database connection failed: ' . $e->getMessage()], 500);
            exit;
        }
    }
    
    public function getConnection() {
        return $this->conn;
    }
    
    private function initializeTables() {
        // Students table
        $sql = "CREATE TABLE IF NOT EXISTS students (
            id INT AUTO_INCREMENT PRIMARY KEY,
            name VARCHAR(255) NOT NULL,
            roll VARCHAR(100) NOT NULL UNIQUE,
            email VARCHAR(255) NOT NULL UNIQUE,
            phone VARCHAR(20) NOT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";
        $this->conn->query($sql);
        
        // Rooms table
        $sql = "CREATE TABLE IF NOT EXISTS rooms (
            id INT AUTO_INCREMENT PRIMARY KEY,
            block VARCHAR(50) NOT NULL,
            room_no VARCHAR(50) NOT NULL,
            capacity INT NOT NULL DEFAULT 4,
            occupied INT NOT NULL DEFAULT 0,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            UNIQUE KEY unique_room (block, room_no)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";
        $this->conn->query($sql);
        
        // Room change requests table
        $sql = "CREATE TABLE IF NOT EXISTS room_requests (
            id INT AUTO_INCREMENT PRIMARY KEY,
            student_id INT NOT NULL,
            from_room VARCHAR(100) NOT NULL,
            to_room VARCHAR(100) NOT NULL,
            status ENUM('pending', 'approved', 'rejected') DEFAULT 'pending',
            requested_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            processed_at TIMESTAMP NULL,
            FOREIGN KEY (student_id) REFERENCES students(id) ON DELETE CASCADE
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";
        $this->conn->query($sql);
        
        // Room allocations table
        $sql = "CREATE TABLE IF NOT EXISTS room_allocations (
            id INT AUTO_INCREMENT PRIMARY KEY,
            student_id INT NOT NULL,
            room_id INT NOT NULL,
            allocated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            deallocated_at TIMESTAMP NULL,
            is_active BOOLEAN DEFAULT TRUE,
            FOREIGN KEY (student_id) REFERENCES students(id) ON DELETE CASCADE,
            FOREIGN KEY (room_id) REFERENCES rooms(id) ON DELETE CASCADE
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";
        $this->conn->query($sql);
    }
    
    private function sendResponse($data, $status = 200) {
        http_response_code($status);
        echo json_encode($data);
        exit;
    }
}

// Main API Handler
class HostelAPI {
    private $db;
    private $conn;
    
    public function __construct() {
        $this->db = new Database();
        $this->conn = $this->db->getConnection();
    }
    
    public function handleRequest() {
        $action = $_GET['action'] ?? '';
        
        switch ($action) {
            // Student endpoints
            case 'get_students':
                $this->getStudents();
                break;
            case 'add_student':
                $this->addStudent();
                break;
            case 'update_student':
                $this->updateStudent();
                break;
            case 'delete_student':
                $this->deleteStudent();
                break;
                
            // Room endpoints
            case 'get_rooms':
                $this->getRooms();
                break;
            case 'add_room':
                $this->addRoom();
                break;
            case 'update_room':
                $this->updateRoom();
                break;
            case 'delete_room':
                $this->deleteRoom();
                break;
                
            // Request endpoints
            case 'get_requests':
                $this->getRequests();
                break;
            case 'add_request':
                $this->addRequest();
                break;
            case 'update_request':
                $this->updateRequest();
                break;
                
            // Allocation endpoints
            case 'allocate_room':
                $this->allocateRoom();
                break;
            case 'deallocate_room':
                $this->deallocateRoom();
                break;
            case 'get_allocations':
                $this->getAllocations();
                break;
                
            // Report endpoints
            case 'get_report':
                $this->getReport();
                break;
                
            default:
                $this->sendResponse(['error' => 'Invalid action'], 400);
        }
    }
    
    // ==================== STUDENT METHODS ====================
    
    private function getStudents() {
        $sql = "SELECT * FROM students ORDER BY created_at DESC";
        $result = $this->conn->query($sql);
        
        $students = [];
        if ($result && $result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                $students[] = $row;
            }
        }
        
        $this->sendResponse($students);
    }
    
    private function addStudent() {
        $name = $this->sanitize($_POST['name'] ?? '');
        $roll = $this->sanitize($_POST['roll'] ?? '');
        $email = $this->sanitize($_POST['email'] ?? '');
        $phone = $this->sanitize($_POST['phone'] ?? '');
        
        // Validation
        if (empty($name) || empty($roll) || empty($email) || empty($phone)) {
            $this->sendResponse(['error' => 'All fields are required'], 400);
        }
        
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $this->sendResponse(['error' => 'Invalid email format'], 400);
        }
        
        $stmt = $this->conn->prepare("INSERT INTO students (name, roll, email, phone) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssss", $name, $roll, $email, $phone);
        
        if ($stmt->execute()) {
            $this->sendResponse([
                'success' => true,
                'message' => 'Student added successfully',
                'id' => $stmt->insert_id
            ]);
        } else {
            if ($this->conn->errno == 1062) {
                $this->sendResponse(['error' => 'Student with this roll number or email already exists'], 409);
            } else {
                $this->sendResponse(['error' => 'Failed to add student: ' . $this->conn->error], 500);
            }
        }
    }
    
    private function updateStudent() {
        $id = intval($_POST['id'] ?? 0);
        $name = $this->sanitize($_POST['name'] ?? '');
        $roll = $this->sanitize($_POST['roll'] ?? '');
        $email = $this->sanitize($_POST['email'] ?? '');
        $phone = $this->sanitize($_POST['phone'] ?? '');
        
        if ($id <= 0) {
            $this->sendResponse(['error' => 'Invalid student ID'], 400);
        }
        
        $stmt = $this->conn->prepare("UPDATE students SET name=?, roll=?, email=?, phone=? WHERE id=?");
        $stmt->bind_param("ssssi", $name, $roll, $email, $phone, $id);
        
        if ($stmt->execute()) {
            $this->sendResponse(['success' => true, 'message' => 'Student updated successfully']);
        } else {
            $this->sendResponse(['error' => 'Failed to update student'], 500);
        }
    }
    
    private function deleteStudent() {
        $id = intval($_POST['id'] ?? 0);
        
        if ($id <= 0) {
            $this->sendResponse(['error' => 'Invalid student ID'], 400);
        }
        
        $stmt = $this->conn->prepare("DELETE FROM students WHERE id=?");
        $stmt->bind_param("i", $id);
        
        if ($stmt->execute()) {
            $this->sendResponse(['success' => true, 'message' => 'Student deleted successfully']);
        } else {
            $this->sendResponse(['error' => 'Failed to delete student'], 500);
        }
    }
    
    // ==================== ROOM METHODS ====================
    
    private function getRooms() {
        $sql = "SELECT * FROM rooms ORDER BY block, room_no";
        $result = $this->conn->query($sql);
        
        $rooms = [];
        if ($result && $result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                $rooms[] = $row;
            }
        }
        
        $this->sendResponse($rooms);
    }
    
    private function addRoom() {
        $block = $this->sanitize($_POST['block'] ?? '');
        $room_no = $this->sanitize($_POST['room_no'] ?? '');
        $capacity = intval($_POST['capacity'] ?? 4);
        
        if (empty($block) || empty($room_no) || $capacity <= 0) {
            $this->sendResponse(['error' => 'Invalid room details'], 400);
        }
        
        $stmt = $this->conn->prepare("INSERT INTO rooms (block, room_no, capacity, occupied) VALUES (?, ?, ?, 0)");
        $stmt->bind_param("ssi", $block, $room_no, $capacity);
        
        if ($stmt->execute()) {
            $this->sendResponse([
                'success' => true,
                'message' => 'Room added successfully',
                'id' => $stmt->insert_id
            ]);
        } else {
            if ($this->conn->errno == 1062) {
                $this->sendResponse(['error' => 'Room already exists'], 409);
            } else {
                $this->sendResponse(['error' => 'Failed to add room'], 500);
            }
        }
    }
    
    private function updateRoom() {
        $id = intval($_POST['id'] ?? 0);
        $block = $this->sanitize($_POST['block'] ?? '');
        $room_no = $this->sanitize($_POST['room_no'] ?? '');
        $capacity = intval($_POST['capacity'] ?? 0);
        
        if ($id <= 0) {
            $this->sendResponse(['error' => 'Invalid room ID'], 400);
        }
        
        $stmt = $this->conn->prepare("UPDATE rooms SET block=?, room_no=?, capacity=? WHERE id=?");
        $stmt->bind_param("ssii", $block, $room_no, $capacity, $id);
        
        if ($stmt->execute()) {
            $this->sendResponse(['success' => true, 'message' => 'Room updated successfully']);
        } else {
            $this->sendResponse(['error' => 'Failed to update room'], 500);
        }
    }
    
    private function deleteRoom() {
        $id = intval($_POST['id'] ?? 0);
        
        if ($id <= 0) {
            $this->sendResponse(['error' => 'Invalid room ID'], 400);
        }
        
        // Check if room has occupants
        $check = $this->conn->query("SELECT occupied FROM rooms WHERE id=$id");
        $room = $check->fetch_assoc();
        
        if ($room && $room['occupied'] > 0) {
            $this->sendResponse(['error' => 'Cannot delete room with occupants'], 400);
        }
        
        $stmt = $this->conn->prepare("DELETE FROM rooms WHERE id=?");
        $stmt->bind_param("i", $id);
        
        if ($stmt->execute()) {
            $this->sendResponse(['success' => true, 'message' => 'Room deleted successfully']);
        } else {
            $this->sendResponse(['error' => 'Failed to delete room'], 500);
        }
    }
    
    // ==================== REQUEST METHODS ====================
    
    private function getRequests() {
        $sql = "SELECT rr.*, s.name, s.roll 
                FROM room_requests rr 
                JOIN students s ON rr.student_id = s.id 
                ORDER BY rr.requested_at DESC";
        $result = $this->conn->query($sql);
        
        $requests = [];
        if ($result && $result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                $requests[] = $row;
            }
        }
        
        $this->sendResponse($requests);
    }
    
    private function addRequest() {
        $student_id = intval($_POST['student_id'] ?? 0);
        $from_room = $this->sanitize($_POST['from_room'] ?? '');
        $to_room = $this->sanitize($_POST['to_room'] ?? '');
        
        if ($student_id <= 0 || empty($from_room) || empty($to_room)) {
            $this->sendResponse(['error' => 'Invalid request details'], 400);
        }
        
        // Check if student exists
        $check = $this->conn->query("SELECT id FROM students WHERE id=$student_id");
        if (!$check || $check->num_rows == 0) {
            $this->sendResponse(['error' => 'Student not found'], 404);
        }
        
        $stmt = $this->conn->prepare("INSERT INTO room_requests (student_id, from_room, to_room, status) VALUES (?, ?, ?, 'pending')");
        $stmt->bind_param("iss", $student_id, $from_room, $to_room);
        
        if ($stmt->execute()) {
            $this->sendResponse([
                'success' => true,
                'message' => 'Request submitted successfully',
                'id' => $stmt->insert_id
            ]);
        } else {
            $this->sendResponse(['error' => 'Failed to submit request'], 500);
        }
    }
    
    private function updateRequest() {
        $request_id = intval($_POST['request_id'] ?? 0);
        $status = $this->sanitize($_POST['status'] ?? '');
        
        if ($request_id <= 0 || !in_array($status, ['pending', 'approved', 'rejected'])) {
            $this->sendResponse(['error' => 'Invalid request data'], 400);
        }
        
        $stmt = $this->conn->prepare("UPDATE room_requests SET status=?, processed_at=NOW() WHERE id=?");
        $stmt->bind_param("si", $status, $request_id);
        
        if ($stmt->execute()) {
            $this->sendResponse(['success' => true, 'message' => 'Request updated successfully']);
        } else {
            $this->sendResponse(['error' => 'Failed to update request'], 500);
        }
    }
    
    // ==================== ALLOCATION METHODS ====================
    
    private function allocateRoom() {
        $student_id = intval($_POST['student_id'] ?? 0);
        $room_id = intval($_POST['room_id'] ?? 0);
        
        if ($student_id <= 0 || $room_id <= 0) {
            $this->sendResponse(['error' => 'Invalid allocation details'], 400);
        }
        
        // Check room capacity
        $check = $this->conn->query("SELECT capacity, occupied FROM rooms WHERE id=$room_id");
        $room = $check->fetch_assoc();
        
        if (!$room) {
            $this->sendResponse(['error' => 'Room not found'], 404);
        }
        
        if ($room['occupied'] >= $room['capacity']) {
            $this->sendResponse(['error' => 'Room is full'], 400);
        }
        
        // Start transaction
        $this->conn->begin_transaction();
        
        try {
            // Add allocation
            $stmt = $this->conn->prepare("INSERT INTO room_allocations (student_id, room_id) VALUES (?, ?)");
            $stmt->bind_param("ii", $student_id, $room_id);
            $stmt->execute();
            
            // Update room occupied count
            $this->conn->query("UPDATE rooms SET occupied = occupied + 1 WHERE id=$room_id");
            
            $this->conn->commit();
            $this->sendResponse(['success' => true, 'message' => 'Room allocated successfully']);
            
        } catch (Exception $e) {
            $this->conn->rollback();
            $this->sendResponse(['error' => 'Allocation failed: ' . $e->getMessage()], 500);
        }
    }
    
    private function deallocateRoom() {
        $allocation_id = intval($_POST['allocation_id'] ?? 0);
        
        if ($allocation_id <= 0) {
            $this->sendResponse(['error' => 'Invalid allocation ID'], 400);
        }
        
        // Get room_id before deallocation
        $check = $this->conn->query("SELECT room_id FROM room_allocations WHERE id=$allocation_id AND is_active=1");
        $allocation = $check->fetch_assoc();
        
        if (!$allocation) {
            $this->sendResponse(['error' => 'Active allocation not found'], 404);
        }
        
        $room_id = $allocation['room_id'];
        
        // Start transaction
        $this->conn->begin_transaction();
        
        try {
            // Deactivate allocation
            $this->conn->query("UPDATE room_allocations SET is_active=0, deallocated_at=NOW() WHERE id=$allocation_id");
            
            // Update room occupied count
            $this->conn->query("UPDATE rooms SET occupied = occupied - 1 WHERE id=$room_id");
            
            $this->conn->commit();
            $this->sendResponse(['success' => true, 'message' => 'Room deallocated successfully']);
            
        } catch (Exception $e) {
            $this->conn->rollback();
            $this->sendResponse(['error' => 'Deallocation failed'], 500);
        }
    }
    
    private function getAllocations() {
        $sql = "SELECT ra.*, s.name, s.roll, r.block, r.room_no 
                FROM room_allocations ra 
                JOIN students s ON ra.student_id = s.id 
                JOIN rooms r ON ra.room_id = r.id 
                WHERE ra.is_active = 1
                ORDER BY ra.allocated_at DESC";
        $result = $this->conn->query($sql);
        
        $allocations = [];
        if ($result && $result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                $allocations[] = $row;
            }
        }
        
        $this->sendResponse($allocations);
    }
    
    // ==================== REPORT METHODS ====================
    
    private function getReport() {
        $report = [];
        
        // Total students
        $result = $this->conn->query("SELECT COUNT(*) as count FROM students");
        $report['total_students'] = $result->fetch_assoc()['count'];
        
        // Total rooms
        $result = $this->conn->query("SELECT COUNT(*) as count FROM rooms");
        $report['total_rooms'] = $result->fetch_assoc()['count'];
        
        // Total capacity
        $result = $this->conn->query("SELECT SUM(capacity) as total FROM rooms");
        $report['total_capacity'] = $result->fetch_assoc()['total'] ?? 0;
        
        // Total occupied
        $result = $this->conn->query("SELECT SUM(occupied) as total FROM rooms");
        $report['total_occupied'] = $result->fetch_assoc()['total'] ?? 0;
        
        // Pending requests
        $result = $this->conn->query("SELECT COUNT(*) as count FROM room_requests WHERE status='pending'");
        $report['pending_requests'] = $result->fetch_assoc()['count'];
        
        // Occupancy rate
        if ($report['total_capacity'] > 0) {
            $report['occupancy_rate'] = round(($report['total_occupied'] / $report['total_capacity']) * 100, 2);
        } else {
            $report['occupancy_rate'] = 0;
        }
        
        // Room-wise breakdown
        $result = $this->conn->query("SELECT block, COUNT(*) as room_count, SUM(capacity) as total_capacity, SUM(occupied) as total_occupied FROM rooms GROUP BY block");
        $report['block_wise'] = [];
        while ($row = $result->fetch_assoc()) {
            $report['block_wise'][] = $row;
        }
        
        $this->sendResponse($report);
    }
    
    // ==================== UTILITY METHODS ====================
    
    private function sanitize($data) {
        return htmlspecialchars(strip_tags(trim($data)));
    }
    
    private function sendResponse($data, $status = 200) {
        http_response_code($status);
        echo json_encode($data);
        exit;
    }
}

// Initialize and handle request
$api = new HostelAPI();
$api->handleRequest();