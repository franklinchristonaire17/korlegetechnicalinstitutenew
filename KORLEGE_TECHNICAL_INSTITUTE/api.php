<?php
/**
 * KORLEGE TECHNICAL INSTITUTE - Backend API
 * Handles form submissions, database operations, and email notifications
 * 
 * @author KTI Development Team
 * @version 1.0.0
 */

// Enable error reporting for development
error_reporting(E_ALL);
ini_set('display_errors', 0);
ini_set('log_errors', 1);
ini_set('error_log', 'error.log');

// Set JSON header
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, GET, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

// ============================================
// DATABASE CONFIGURATION
// ============================================

class Database {
    private $host = 'localhost';
    private $db_name = 'korlege_institute';
    private $db_user = 'root';
    private $db_pass = '';
    private $conn;

    public function connect() {
        $this->conn = null;

        try {
            $this->conn = new mysqli($this->host, $this->db_user, $this->db_pass, $this->db_name);
            
            if ($this->conn->connect_error) {
                throw new Exception('Database Connection Failed: ' . $this->conn->connect_error);
            }
            
            $this->conn->set_charset('utf8');
            return $this->conn;
        } catch (Exception $e) {
            error_log($e->getMessage());
            return null;
        }
    }

    public function disconnect() {
        if ($this->conn) {
            $this->conn->close();
        }
    }

    public function createTables() {
        $conn = $this->connect();
        if (!$conn) return false;

        // Inquiries table
        $inquiries_sql = "CREATE TABLE IF NOT EXISTS inquiries (
            id INT AUTO_INCREMENT PRIMARY KEY,
            name VARCHAR(100) NOT NULL,
            email VARCHAR(100) NOT NULL,
            phone VARCHAR(20),
            course VARCHAR(100) NOT NULL,
            message TEXT NOT NULL,
            status ENUM('new', 'reviewed', 'responded') DEFAULT 'new',
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
        )";

        // Announcements table
        $announcements_sql = "CREATE TABLE IF NOT EXISTS announcements (
            id INT AUTO_INCREMENT PRIMARY KEY,
            title VARCHAR(255) NOT NULL,
            content TEXT NOT NULL,
            status ENUM('active', 'inactive') DEFAULT 'active',
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
        )";

        // Timetable table
        $timetable_sql = "CREATE TABLE IF NOT EXISTS timetable (
            id INT AUTO_INCREMENT PRIMARY KEY,
            day_of_week VARCHAR(20) NOT NULL,
            start_time TIME NOT NULL,
            end_time TIME NOT NULL,
            course_name VARCHAR(100) NOT NULL,
            room_number VARCHAR(50) NOT NULL,
            instructor VARCHAR(100),
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        )";

        // Email logs table
        $email_logs_sql = "CREATE TABLE IF NOT EXISTS email_logs (
            id INT AUTO_INCREMENT PRIMARY KEY,
            recipient_email VARCHAR(100) NOT NULL,
            subject VARCHAR(255) NOT NULL,
            status ENUM('sent', 'failed', 'pending') DEFAULT 'pending',
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        )";

        $tables = [
            'inquiries' => $inquiries_sql,
            'announcements' => $announcements_sql,
            'timetable' => $timetable_sql,
            'email_logs' => $email_logs_sql
        ];

        foreach ($tables as $table => $sql) {
            if (!$conn->query($sql)) {
                error_log("Error creating $table table: " . $conn->error);
                return false;
            }
        }

        $this->disconnect();
        return true;
    }
}

// ============================================
// VALIDATION CLASS
// ============================================

class Validator {
    private $errors = [];

    public function validateEmail($email) {
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $this->errors[] = 'Invalid email address';
            return false;
        }
        return true;
    }

    public function validateName($name) {
        if (strlen($name) < 2 || strlen($name) > 100) {
            $this->errors[] = 'Name must be between 2 and 100 characters';
            return false;
        }
        if (!preg_match('/^[a-zA-Z\s]+$/', $name)) {
            $this->errors[] = 'Name can only contain letters and spaces';
            return false;
        }
        return true;
    }

    public function validatePhone($phone) {
        if (empty($phone)) return true; // Phone is optional
        if (!preg_match('/^[\d\s\-\+\(\)]+$/', $phone) || strlen(preg_replace('/\D/', '', $phone)) < 10) {
            $this->errors[] = 'Invalid phone number';
            return false;
        }
        return true;
    }

    public function validateMessage($message) {
        if (strlen($message) < 10 || strlen($message) > 5000) {
            $this->errors[] = 'Message must be between 10 and 5000 characters';
            return false;
        }
        return true;
    }

    public function validateCourse($course) {
        $valid_courses = [
            'building-construction',
            'electrical',
            'fashion',
            'catering',
            'welding',
            'mechanical',
            'automobile'
        ];
        if (!in_array($course, $valid_courses)) {
            $this->errors[] = 'Invalid course selection';
            return false;
        }
        return true;
    }

    public function getErrors() {
        return $this->errors;
    }

    public function hasErrors() {
        return count($this->errors) > 0;
    }
}

// ============================================
// EMAIL NOTIFICATION CLASS
// ============================================

class EmailNotifier {
    private $from_email = 'noreply@korlege.edu';
    private $from_name = 'Korlege Technical Institute';

    public function sendInquiryConfirmation($to_email, $name, $course) {
        $subject = 'Inquiry Received - Korlege Technical Institute';
        $message = $this->getInquiryTemplate($name, $course);
        return $this->send($to_email, $subject, $message);
    }

    public function sendAdminNotification($admin_email, $inquiry_data) {
        $subject = 'New Inquiry Received - ' . $inquiry_data['name'];
        $message = $this->getAdminTemplate($inquiry_data);
        return $this->send($admin_email, $subject, $message);
    }

    public function sendAnnouncementEmail($to_email, $announcement) {
        $subject = 'Announcement - ' . $announcement['title'];
        $message = $this->getAnnouncementTemplate($announcement);
        return $this->send($to_email, $subject, $message);
    }

    private function send($to_email, $subject, $message) {
        $headers = "MIME-Version: 1.0\r\n";
        $headers .= "Content-type: text/html; charset=UTF-8\r\n";
        $headers .= "From: " . $this->from_name . " <" . $this->from_email . ">\r\n";
        $headers .= "Reply-To: " . $this->from_email . "\r\n";

        if (mail($to_email, $subject, $message, $headers)) {
            return true;
        } else {
            error_log("Email send failed to: $to_email");
            return false;
        }
    }

    private function getInquiryTemplate($name, $course) {
        return "
        <html>
        <head>
            <style>
                body { font-family: Arial, sans-serif; color: #333; }
                .container { max-width: 600px; margin: 0 auto; padding: 20px; border: 1px solid #ddd; border-radius: 5px; }
                .header { background-color: #3498db; color: white; padding: 20px; text-align: center; border-radius: 5px 5px 0 0; }
                .content { padding: 20px; }
                .footer { background-color: #f4f4f4; padding: 20px; text-align: center; font-size: 12px; border-radius: 0 0 5px 5px; }
            </style>
        </head>
        <body>
            <div class='container'>
                <div class='header'>
                    <h1>Inquiry Received</h1>
                </div>
                <div class='content'>
                    <p>Dear <strong>$name</strong>,</p>
                    <p>Thank you for your interest in <strong>$course</strong> at Korlege Technical Institute!</p>
                    <p>We have received your inquiry and will review it shortly. Our admissions team will contact you within 24-48 hours with more information about the course, fees, and enrollment process.</p>
                    <p><strong>Course Information:</strong><br/>
                    Course: $course<br/>
                    Institute: Korlege Technical Institute<br/>
                    Contact: info@korlege.edu<br/>
                    Phone: +1 (555) 123-4567</p>
                    <p>Best regards,<br/>
                    <strong>Korlege Technical Institute</strong><br/>
                    Empowering Future Technology Leaders</p>
                </div>
                <div class='footer'>
                    <p>&copy; 2024 Korlege Technical Institute. All rights reserved.</p>
                    <p>This is an automated message, please do not reply to this email.</p>
                </div>
            </div>
        </body>
        </html>";
    }

    private function getAdminTemplate($data) {
        return "
        <html>
        <head>
            <style>
                body { font-family: Arial, sans-serif; color: #333; }
                .container { max-width: 600px; margin: 0 auto; padding: 20px; }
                table { width: 100%; border-collapse: collapse; }
                td { padding: 8px; border: 1px solid #ddd; }
                .label { font-weight: bold; background-color: #f4f4f4; }
            </style>
        </head>
        <body>
            <div class='container'>
                <h2>New Inquiry Received</h2>
                <table>
                    <tr>
                        <td class='label'>Name:</td>
                        <td>" . htmlspecialchars($data['name']) . "</td>
                    </tr>
                    <tr>
                        <td class='label'>Email:</td>
                        <td>" . htmlspecialchars($data['email']) . "</td>
                    </tr>
                    <tr>
                        <td class='label'>Phone:</td>
                        <td>" . htmlspecialchars($data['phone'] ?? 'N/A') . "</td>
                    </tr>
                    <tr>
                        <td class='label'>Course:</td>
                        <td>" . htmlspecialchars($data['course']) . "</td>
                    </tr>
                    <tr>
                        <td class='label'>Message:</td>
                        <td>" . nl2br(htmlspecialchars($data['message'])) . "</td>
                    </tr>
                    <tr>
                        <td class='label'>Received:</td>
                        <td>" . date('Y-m-d H:i:s') . "</td>
                    </tr>
                </table>
            </div>
        </body>
        </html>";
    }

    private function getAnnouncementTemplate($announcement) {
        return "
        <html>
        <head>
            <style>
                body { font-family: Arial, sans-serif; color: #333; }
                .container { max-width: 600px; margin: 0 auto; padding: 20px; }
                .header { background-color: #f39c12; color: white; padding: 15px; border-radius: 5px; }
            </style>
        </head>
        <body>
            <div class='container'>
                <div class='header'>
                    <h2>" . htmlspecialchars($announcement['title']) . "</h2>
                </div>
                <div style='padding: 20px;'>
                    " . nl2br(htmlspecialchars($announcement['content'])) . "
                    <p style='margin-top: 20px; color: #666;'>
                        <strong>Korlege Technical Institute</strong><br/>
                        info@korlege.edu | +1 (555) 123-4567
                    </p>
                </div>
            </div>
        </body>
        </html>";
    }
}

// ============================================
// CONTACT FORM HANDLER
// ============================================

class ContactFormHandler {
    private $db;
    private $validator;
    private $emailer;
    private $admin_email = 'admin@korlege.edu';

    public function __construct() {
        $this->db = new Database();
        $this->validator = new Validator();
        $this->emailer = new EmailNotifier();
    }

    public function handleSubmission($data) {
        // Sanitize inputs
        $name = htmlspecialchars(trim($data['name'] ?? ''));
        $email = htmlspecialchars(trim($data['email'] ?? ''));
        $phone = htmlspecialchars(trim($data['phone'] ?? ''));
        $course = htmlspecialchars(trim($data['course'] ?? ''));
        $message = htmlspecialchars(trim($data['message'] ?? ''));

        // Validate inputs
        if (!$this->validator->validateName($name)) {
            return $this->response(false, 'Invalid name', $this->validator->getErrors());
        }

        if (!$this->validator->validateEmail($email)) {
            return $this->response(false, 'Invalid email', $this->validator->getErrors());
        }

        if (!$this->validator->validatePhone($phone)) {
            return $this->response(false, 'Invalid phone', $this->validator->getErrors());
        }

        if (!$this->validator->validateCourse($course)) {
            return $this->response(false, 'Invalid course', $this->validator->getErrors());
        }

        if (!$this->validator->validateMessage($message)) {
            return $this->response(false, 'Invalid message', $this->validator->getErrors());
        }

        // Save to database
        $conn = $this->db->connect();
        if (!$conn) {
            return $this->response(false, 'Database connection failed');
        }

        $stmt = $conn->prepare("INSERT INTO inquiries (name, email, phone, course, message) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("sssss", $name, $email, $phone, $course, $message);

        if ($stmt->execute()) {
            $inquiry_id = $conn->insert_id;

            // Send confirmation email to user
            $this->emailer->sendInquiryConfirmation($email, $name, $course);

            // Send notification to admin
            $this->emailer->sendAdminNotification($this->admin_email, [
                'name' => $name,
                'email' => $email,
                'phone' => $phone,
                'course' => $course,
                'message' => $message
            ]);

            $this->db->disconnect();
            return $this->response(true, 'Inquiry submitted successfully', ['inquiry_id' => $inquiry_id]);
        } else {
            $this->db->disconnect();
            return $this->response(false, 'Failed to save inquiry: ' . $stmt->error);
        }
    }

    public function getInquiries() {
        $conn = $this->db->connect();
        if (!$conn) {
            return $this->response(false, 'Database connection failed');
        }

        $result = $conn->query("SELECT * FROM inquiries ORDER BY created_at DESC");
        
        if ($result) {
            $inquiries = [];
            while ($row = $result->fetch_assoc()) {
                $inquiries[] = $row;
            }
            $this->db->disconnect();
            return $this->response(true, 'Inquiries retrieved', $inquiries);
        } else {
            $this->db->disconnect();
            return $this->response(false, 'Failed to retrieve inquiries');
        }
    }

    public function updateInquiryStatus($inquiry_id, $status) {
        $valid_statuses = ['new', 'reviewed', 'responded'];
        if (!in_array($status, $valid_statuses)) {
            return $this->response(false, 'Invalid status');
        }

        $conn = $this->db->connect();
        if (!$conn) {
            return $this->response(false, 'Database connection failed');
        }

        $stmt = $conn->prepare("UPDATE inquiries SET status = ? WHERE id = ?");
        $stmt->bind_param("si", $status, $inquiry_id);

        if ($stmt->execute()) {
            $this->db->disconnect();
            return $this->response(true, 'Status updated successfully');
        } else {
            $this->db->disconnect();
            return $this->response(false, 'Failed to update status');
        }
    }

    private function response($success, $message, $data = null) {
        return json_encode([
            'success' => $success,
            'message' => $message,
            'data' => $data,
            'timestamp' => date('Y-m-d H:i:s')
        ]);
    }
}

// ============================================
// ANNOUNCEMENTS HANDLER
// ============================================

class AnnouncementsHandler {
    private $db;

    public function __construct() {
        $this->db = new Database();
    }

    public function getActiveAnnouncements() {
        $conn = $this->db->connect();
        if (!$conn) {
            return json_encode(['success' => false, 'message' => 'Database connection failed']);
        }

        $result = $conn->query("SELECT * FROM announcements WHERE status = 'active' ORDER BY created_at DESC");
        
        if ($result) {
            $announcements = [];
            while ($row = $result->fetch_assoc()) {
                $announcements[] = $row;
            }
            $this->db->disconnect();
            return json_encode(['success' => true, 'data' => $announcements]);
        } else {
            $this->db->disconnect();
            return json_encode(['success' => false, 'message' => 'Failed to retrieve announcements']);
        }
    }

    public function createAnnouncement($title, $content) {
        $conn = $this->db->connect();
        if (!$conn) {
            return json_encode(['success' => false, 'message' => 'Database connection failed']);
        }

        $title = htmlspecialchars($title);
        $content = htmlspecialchars($content);

        $stmt = $conn->prepare("INSERT INTO announcements (title, content) VALUES (?, ?)");
        $stmt->bind_param("ss", $title, $content);

        if ($stmt->execute()) {
            $this->db->disconnect();
            return json_encode(['success' => true, 'message' => 'Announcement created']);
        } else {
            $this->db->disconnect();
            return json_encode(['success' => false, 'message' => 'Failed to create announcement']);
        }
    }
}

// ============================================
// TIMETABLE HANDLER
// ============================================

class TimetableHandler {
    private $db;

    public function __construct() {
        $this->db = new Database();
    }

    public function getTimetableByDay($day) {
        $conn = $this->db->connect();
        if (!$conn) {
            return json_encode(['success' => false, 'message' => 'Database connection failed']);
        }

        $day = strtolower($day);
        $stmt = $conn->prepare("SELECT * FROM timetable WHERE LOWER(day_of_week) = ? ORDER BY start_time");
        $stmt->bind_param("s", $day);
        $stmt->execute();
        $result = $stmt->get_result();

        $classes = [];
        while ($row = $result->fetch_assoc()) {
            $classes[] = $row;
        }

        $this->db->disconnect();
        return json_encode(['success' => true, 'data' => $classes]);
    }

    public function getFullWeekTimetable() {
        $conn = $this->db->connect();
        if (!$conn) {
            return json_encode(['success' => false, 'message' => 'Database connection failed']);
        }

        $result = $conn->query("SELECT * FROM timetable ORDER BY FIELD(day_of_week, 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday'), start_time");
        
        $timetable = [];
        while ($row = $result->fetch_assoc()) {
            $timetable[] = $row;
        }

        $this->db->disconnect();
        return json_encode(['success' => true, 'data' => $timetable]);
    }
}

// ============================================
// MAIN ROUTING
// ============================================

$request_method = $_SERVER['REQUEST_METHOD'];
$action = $_GET['action'] ?? '';

// Handle preflight requests
if ($request_method === 'OPTIONS') {
    http_response_code(200);
    exit;
}

$response = null;

if ($request_method === 'POST') {
    $post_data = json_decode(file_get_contents('php://input'), true) ?? $_POST;

    switch ($action) {
        case 'submit_inquiry':
            $handler = new ContactFormHandler();
            $response = $handler->handleSubmission($post_data);
            break;

        case 'create_announcement':
            $handler = new AnnouncementsHandler();
            $response = $handler->createAnnouncement($post_data['title'] ?? '', $post_data['content'] ?? '');
            break;

        default:
            $response = json_encode(['success' => false, 'message' => 'Invalid action']);
    }
} elseif ($request_method === 'GET') {
    switch ($action) {
        case 'get_inquiries':
            $handler = new ContactFormHandler();
            $response = $handler->getInquiries();
            break;

        case 'get_announcements':
            $handler = new AnnouncementsHandler();
            $response = $handler->getActiveAnnouncements();
            break;

        case 'get_timetable_day':
            $handler = new TimetableHandler();
            $day = $_GET['day'] ?? 'Monday';
            $response = $handler->getTimetableByDay($day);
            break;

        case 'get_timetable_week':
            $handler = new TimetableHandler();
            $response = $handler->getFullWeekTimetable();
            break;

        case 'init_database':
            $db = new Database();
            if ($db->createTables()) {
                $response = json_encode(['success' => true, 'message' => 'Database tables created successfully']);
            } else {
                $response = json_encode(['success' => false, 'message' => 'Failed to create database tables']);
            }
            break;

        default:
            $response = json_encode(['success' => false, 'message' => 'Invalid action']);
    }
}

echo $response ?? json_encode(['success' => false, 'message' => 'No action specified']);
?>
