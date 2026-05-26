<?php
/**
 * Database Initialization Script
 * Run this script once to set up the database
 */

require_once 'config.php';

echo "========================================\n";
echo "Korlege Technical Institute - Database Setup\n";
echo "========================================\n\n";

// Connect to MySQL
$conn = new mysqli(DB_HOST, DB_USER, DB_PASS);

if ($conn->connect_error) {
    echo "❌ Connection failed: " . $conn->connect_error . "\n";
    exit(1);
}

echo "✅ Connected to MySQL Server\n\n";

// Create Database
$create_db = "CREATE DATABASE IF NOT EXISTS " . DB_NAME;
if ($conn->query($create_db) === TRUE) {
    echo "✅ Database '" . DB_NAME . "' created/verified\n";
} else {
    echo "❌ Error creating database: " . $conn->error . "\n";
    exit(1);
}

// Select Database
if (!$conn->select_db(DB_NAME)) {
    echo "❌ Error selecting database: " . $conn->error . "\n";
    exit(1);
}

echo "✅ Database selected\n\n";

// Create Tables
$tables = [
    'inquiries' => "
        CREATE TABLE IF NOT EXISTS inquiries (
            id INT AUTO_INCREMENT PRIMARY KEY,
            name VARCHAR(100) NOT NULL,
            email VARCHAR(100) NOT NULL,
            phone VARCHAR(20),
            course VARCHAR(100) NOT NULL,
            message TEXT NOT NULL,
            status ENUM('new', 'reviewed', 'responded') DEFAULT 'new',
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
        )
    ",
    
    'announcements' => "
        CREATE TABLE IF NOT EXISTS announcements (
            id INT AUTO_INCREMENT PRIMARY KEY,
            title VARCHAR(255) NOT NULL,
            content TEXT NOT NULL,
            status ENUM('active', 'inactive') DEFAULT 'active',
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
        )
    ",
    
    'timetable' => "
        CREATE TABLE IF NOT EXISTS timetable (
            id INT AUTO_INCREMENT PRIMARY KEY,
            day_of_week VARCHAR(20) NOT NULL,
            start_time TIME NOT NULL,
            end_time TIME NOT NULL,
            course_name VARCHAR(100) NOT NULL,
            room_number VARCHAR(50) NOT NULL,
            instructor VARCHAR(100),
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        )
    ",
    
    'email_logs' => "
        CREATE TABLE IF NOT EXISTS email_logs (
            id INT AUTO_INCREMENT PRIMARY KEY,
            recipient_email VARCHAR(100) NOT NULL,
            subject VARCHAR(255) NOT NULL,
            status ENUM('sent', 'failed', 'pending') DEFAULT 'pending',
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        )
    "
];

echo "Creating tables...\n";
foreach ($tables as $table_name => $sql) {
    if ($conn->query($sql) === TRUE) {
        echo "✅ Table '" . $table_name . "' created/verified\n";
    } else {
        echo "❌ Error creating table '" . $table_name . "': " . $conn->error . "\n";
    }
}

echo "\n";

// Insert Sample Data
echo "Inserting sample data...\n";

// Sample Announcements
$announcements = [
    ["New courses available! Enroll now", "We are excited to announce new course offerings for this semester. Register today!"],
    ["Scholarship applications open", "Applications for our merit-based scholarships are now open. Visit our office for details."],
    ["Campus event on Saturday", "Join us for an exciting campus event this Saturday at 2 PM. Free refreshments!"],
    ["Library extended hours", "Our library will have extended hours during exam week. Open until 9 PM."]
];

foreach ($announcements as $ann) {
    $title = $conn->real_escape_string($ann[0]);
    $content = $conn->real_escape_string($ann[1]);
    
    $sql = "INSERT IGNORE INTO announcements (title, content) VALUES ('$title', '$content')";
    $conn->query($sql);
}

echo "✅ Sample announcements inserted\n";

// Sample Timetable
$timetable = [
    ['Monday', '09:00:00', '10:30:00', 'Building & Construction', 'Lab 1', 'Mr. John'],
    ['Monday', '10:30:00', '12:00:00', 'Electrical Engineering', 'Lab 2', 'Ms. Sarah'],
    ['Monday', '13:00:00', '14:30:00', 'Fashion & Design', 'Studio A', 'Mr. Ahmed'],
    ['Tuesday', '09:00:00', '10:30:00', 'Mechanical Engineering', 'Lab 3', 'Dr. Kumar'],
    ['Tuesday', '10:30:00', '12:00:00', 'Automobile Engineering', 'Lab 4', 'Mr. David'],
    ['Wednesday', '09:00:00', '10:30:00', 'Electrical Engineering', 'Lab 2', 'Ms. Sarah'],
    ['Thursday', '09:00:00', '10:30:00', 'Welding & Fabrication', 'Workshop', 'Mr. Hassan'],
    ['Friday', '09:00:00', '10:30:00', 'Automobile Engineering', 'Lab 4', 'Mr. David'],
];

foreach ($timetable as $class) {
    $day = $conn->real_escape_string($class[0]);
    $start_time = $class[1];
    $end_time = $class[2];
    $course = $conn->real_escape_string($class[3]);
    $room = $conn->real_escape_string($class[4]);
    $instructor = $conn->real_escape_string($class[5]);
    
    $sql = "INSERT INTO timetable (day_of_week, start_time, end_time, course_name, room_number, instructor) 
            VALUES ('$day', '$start_time', '$end_time', '$course', '$room', '$instructor')
            ON DUPLICATE KEY UPDATE instructor='$instructor'";
    $conn->query($sql);
}

echo "✅ Sample timetable inserted\n";

// Verify Tables
echo "\n========================================\n";
echo "Database Summary\n";
echo "========================================\n\n";

$tables_to_check = ['inquiries', 'announcements', 'timetable', 'email_logs'];

foreach ($tables_to_check as $table) {
    $result = $conn->query("SELECT COUNT(*) as count FROM $table");
    $row = $result->fetch_assoc();
    echo "📊 " . ucfirst($table) . ": " . $row['count'] . " records\n";
}

$conn->close();

echo "\n========================================\n";
echo "✅ Database Setup Complete!\n";
echo "========================================\n\n";

echo "Next Steps:\n";
echo "1. Configure 'config.php' with your settings\n";
echo "2. Update 'api.php' with your database credentials\n";
echo "3. Configure email settings in 'api.php'\n";
echo "4. Place files on your web server\n";
echo "5. Access 'index-with-php.html' in your browser\n\n";

echo "System Information:\n";
echo "PHP Version: " . phpversion() . "\n";
echo "MySQL Version: " . mysqli_get_server_info($conn) . "\n";
echo "Database: " . DB_NAME . "\n";
echo "Host: " . DB_HOST . "\n";

?>
