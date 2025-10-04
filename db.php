<?php
/**
 * ============================================
 * DATABASE CONNECTION FILE (db.php)
 * Hostel Management System
 * ============================================
 */

// Database configuration
define('DB_HOST', 'localhost');           // Database host
define('DB_USER', 'root');                // Database username
define('DB_PASS', '');                    // Database password
define('DB_NAME', 'hostel_management');   // Database name
define('DB_CHARSET', 'utf8mb4');          // Character set

// Create connection class
class Database {
    private $host = DB_HOST;
    private $user = DB_USER;
    private $pass = DB_PASS;
    private $dbname = DB_NAME;
    private $charset = DB_CHARSET;
    
    public $conn;
    public $error;
    
    /**
     * Constructor - Establish database connection
     */
    public function __construct() {
        $this->connect();
    }
    
    /**
     * Connect to database
     */
    private function connect() {
        $this->conn = null;
        
        try {
            // Create PDO connection
            $dsn = "mysql:host={$this->host};dbname={$this->dbname};charset={$this->charset}";
            $options = [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
                PDO::ATTR_PERSISTENT         => true
            ];
            
            $this->conn = new PDO($dsn, $this->user, $this->pass, $options);
            
        } catch(PDOException $e) {
            $this->error = $e->getMessage();
            error_log("Database Connection Error: " . $this->error);
            die(json_encode([
                'success' => false,
                'message' => 'Database connection failed. Please check your configuration.',
                'error' => $this->error
            ]));
        }
    }
    
    /**
     * Get connection object
     */
    public function getConnection() {
        return $this->conn;
    }
    
    /**
     * Close connection
     */
    public function closeConnection() {
        $this->conn = null;
    }
    
    /**
     * Execute a query and return results
     */
    public function query($sql, $params = []) {
        try {
            $stmt = $this->conn->prepare($sql);
            $stmt->execute($params);
            return $stmt;
        } catch(PDOException $e) {
            error_log("Query Error: " . $e->getMessage());
            throw $e;
        }
    }
    
    /**
     * Fetch all records
     */
    public function fetchAll($sql, $params = []) {
        try {
            $stmt = $this->query($sql, $params);
            return $stmt->fetchAll();
        } catch(PDOException $e) {
            error_log("Fetch All Error: " . $e->getMessage());
            return [];
        }
    }
    
    /**
     * Fetch single record
     */
    public function fetchOne($sql, $params = []) {
        try {
            $stmt = $this->query($sql, $params);
            return $stmt->fetch();
        } catch(PDOException $e) {
            error_log("Fetch One Error: " . $e->getMessage());
            return null;
        }
    }
    
    /**
     * Insert record
     */
    public function insert($table, $data) {
        try {
            $keys = array_keys($data);
            $fields = implode(', ', $keys);
            $placeholders = ':' . implode(', :', $keys);
            
            $sql = "INSERT INTO {$table} ({$fields}) VALUES ({$placeholders})";
            $stmt = $this->conn->prepare($sql);
            
            foreach($data as $key => $value) {
                $stmt->bindValue(":{$key}", $value);
            }
            
            $stmt->execute();
            return $this->conn->lastInsertId();
            
        } catch(PDOException $e) {
            error_log("Insert Error: " . $e->getMessage());
            throw $e;
        }
    }
    
    /**
     * Update record
     */
    public function update($table, $data, $where, $whereParams = []) {
        try {
            $set = [];
            foreach(array_keys($data) as $key) {
                $set[] = "{$key} = :{$key}";
            }
            $setString = implode(', ', $set);
            
            $sql = "UPDATE {$table} SET {$setString} WHERE {$where}";
            $stmt = $this->conn->prepare($sql);
            
            // Bind data values
            foreach($data as $key => $value) {
                $stmt->bindValue(":{$key}", $value);
            }
            
            // Bind where parameters
            foreach($whereParams as $key => $value) {
                $stmt->bindValue($key, $value);
            }
            
            return $stmt->execute();
            
        } catch(PDOException $e) {
            error_log("Update Error: " . $e->getMessage());
            throw $e;
        }
    }
    
    /**
     * Delete record
     */
    public function delete($table, $where, $params = []) {
        try {
            $sql = "DELETE FROM {$table} WHERE {$where}";
            $stmt = $this->conn->prepare($sql);
            
            foreach($params as $key => $value) {
                $stmt->bindValue($key, $value);
            }
            
            return $stmt->execute();
            
        } catch(PDOException $e) {
            error_log("Delete Error: " . $e->getMessage());
            throw $e;
        }
    }
    
    /**
     * Count records
     */
    public function count($table, $where = '1=1', $params = []) {
        try {
            $sql = "SELECT COUNT(*) as total FROM {$table} WHERE {$where}";
            $result = $this->fetchOne($sql, $params);
            return $result['total'] ?? 0;
        } catch(PDOException $e) {
            error_log("Count Error: " . $e->getMessage());
            return 0;
        }
    }
    
    /**
     * Check if record exists
     */
    public function exists($table, $where, $params = []) {
        return $this->count($table, $where, $params) > 0;
    }
    
    /**
     * Begin transaction
     */
    public function beginTransaction() {
        return $this->conn->beginTransaction();
    }
    
    /**
     * Commit transaction
     */
    public function commit() {
        return $this->conn->commit();
    }
    
    /**
     * Rollback transaction
     */
    public function rollback() {
        return $this->conn->rollBack();
    }
    
    /**
     * Sanitize input
     */
    public function sanitize($data) {
        return htmlspecialchars(strip_tags(trim($data)));
    }
    
    /**
     * Validate email
     */
    public function validateEmail($email) {
        return filter_var($email, FILTER_VALIDATE_EMAIL);
    }
    
    /**
     * Generate unique ID
     */
    public function generateUniqueId($prefix = '') {
        return $prefix . uniqid() . rand(1000, 9999);
    }
}

// Create global database instance
try {
    $db = new Database();
    $conn = $db->getConnection();
} catch(Exception $e) {
    error_log("Failed to initialize database: " . $e->getMessage());
    die(json_encode([
        'success' => false,
        'message' => 'Database initialization failed'
    ]));
}

/**
 * ============================================
 * HELPER FUNCTIONS
 * ============================================
 */

/**
 * Send JSON response
 */
function sendResponse($success, $message, $data = null, $code = 200) {
    http_response_code($code);
    header('Content-Type: application/json');
    
    $response = [
        'success' => $success,
        'message' => $message
    ];
    
    if ($data !== null) {
        $response['data'] = $data;
    }
    
    echo json_encode($response);
    exit;
}

/**
 * Validate required fields
 */
function validateRequired($fields, $data) {
    $missing = [];
    
    foreach($fields as $field) {
        if (!isset($data[$field]) || empty(trim($data[$field]))) {
            $missing[] = $field;
        }
    }
    
    return $missing;
}

/**
 * Log activity
 */
function logActivity($action, $details = '') {
    global $db;
    
    try {
        $db->insert('activity_logs', [
            'action' => $action,
            'details' => $details,
            'ip_address' => $_SERVER['REMOTE_ADDR'] ?? 'Unknown',
            'user_agent' => $_SERVER['HTTP_USER_AGENT'] ?? 'Unknown',
            'created_at' => date('Y-m-d H:i:s')
        ]);
    } catch(Exception $e) {
        error_log("Failed to log activity: " . $e->getMessage());
    }
}

/**
 * Format date
 */
function formatDate($date, $format = 'Y-m-d') {
    if (empty($date)) return null;
    
    try {
        $dt = new DateTime($date);
        return $dt->format($format);
    } catch(Exception $e) {
        return null;
    }
}

/**
 * Format currency
 */
function formatCurrency($amount, $currency = '₹') {
    return $currency . number_format($amount, 2);
}

/**
 * Get client IP
 */
function getClientIP() {
    $ip = '';
    
    if (!empty($_SERVER['HTTP_CLIENT_IP'])) {
        $ip = $_SERVER['HTTP_CLIENT_IP'];
    } elseif (!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) {
        $ip = $_SERVER['HTTP_X_FORWARDED_FOR'];
    } else {
        $ip = $_SERVER['REMOTE_ADDR'] ?? 'Unknown';
    }
    
    return $ip;
}

/**
 * Generate receipt number
 */
function generateReceiptNumber($prefix = 'RCP') {
    return $prefix . date('Ymd') . rand(1000, 9999);
}

/**
 * Calculate occupancy rate
 */
function getOccupancyRate() {
    global $db;
    
    $sql = "SELECT 
                SUM(capacity) as total_capacity,
                SUM(occupied) as total_occupied
            FROM rooms
            WHERE status != 'closed'";
    
    $result = $db->fetchOne($sql);
    
    if ($result && $result['total_capacity'] > 0) {
        $rate = ($result['total_occupied'] / $result['total_capacity']) * 100;
        return round($rate, 2);
    }
    
    return 0;
}

/**
 * Get dashboard statistics
 */
function getDashboardStats() {
    global $db;
    
    $stats = [
        'total_students' => $db->count('students', 'status = :status', [':status' => 'active']),
        'total_rooms' => $db->count('rooms', 'status != :status', [':status' => 'closed']),
        'pending_requests' => $db->count('change_requests', 'status = :status', [':status' => 'pending']),
        'occupancy_rate' => getOccupancyRate(),
        'pending_complaints' => $db->count('complaints', 'status IN (:open, :progress)', [
            ':open' => 'open',
            ':progress' => 'in_progress'
        ])
    ];
    
    return $stats;
}

/**
 * Check room availability
 */
function isRoomAvailable($room_id) {
    global $db;
    
    $room = $db->fetchOne(
        "SELECT capacity, occupied FROM rooms WHERE id = :id",
        [':id' => $room_id]
    );
    
    if ($room) {
        return $room['occupied'] < $room['capacity'];
    }
    
    return false;
}

/**
 * Get student's current room
 */
function getStudentCurrentRoom($student_id) {
    global $db;
    
    $sql = "SELECT r.*, ra.bed_number, ra.allocation_date
            FROM room_allocations ra
            JOIN rooms r ON ra.room_id = r.id
            WHERE ra.student_id = :student_id 
            AND ra.allocation_status = 'active'
            LIMIT 1";
    
    return $db->fetchOne($sql, [':student_id' => $student_id]);
}

/**
 * ============================================
 * ERROR HANDLING
 * ============================================
 */

// Set error handler
set_error_handler(function($errno, $errstr, $errfile, $errline) {
    error_log("Error [{$errno}]: {$errstr} in {$errfile} on line {$errline}");
    
    if (!(error_reporting() & $errno)) {
        return false;
    }
    
    throw new ErrorException($errstr, 0, $errno, $errfile, $errline);
});

// Set exception handler
set_exception_handler(function($exception) {
    error_log("Uncaught Exception: " . $exception->getMessage());
    
    sendResponse(false, 'An error occurred. Please try again later.', null, 500);
});

/**
 * ============================================
 * SECURITY FUNCTIONS
 * ============================================
 */

/**
 * Prevent SQL injection
 */
function cleanInput($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}

/**
 * Validate phone number (Indian format)
 */
function validatePhone($phone) {
    $phone = preg_replace('/[^0-9]/', '', $phone);
    return preg_match('/^[6-9]\d{9}$/', $phone);
}

/**
 * Check CSRF token (if implemented)
 */
function validateCSRFToken($token) {
    if (!isset($_SESSION['csrf_token'])) {
        return false;
    }
    return hash_equals($_SESSION['csrf_token'], $token);
}

/**
 * Rate limiting (basic implementation)
 */
function checkRateLimit($identifier, $limit = 100, $window = 3600) {
    // Implement using cache or database
    // This is a placeholder
    return true;
}

// Enable CORS (if needed)
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization');

// Handle preflight requests
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

// Set timezone
date_default_timezone_set('Asia/Kolkata');

// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Log database connection
error_log("Database connection established successfully");

?>