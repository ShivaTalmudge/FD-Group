<?php
// SMTP Credentials Configuration
// Note: Plaintext credentials have been moved here from contact-form.php and contact_mail.php
define('SMTP_HOST', 'smtp.gmail.com');
define('SMTP_USER', 'designernetcom@gmail.com');
define('SMTP_PASS', 'zorekeuwtjyuqhdg');
define('SMTP_PORT', 465);
define('SMTP_SECURE', 'ssl');
define('SMTP_FROM', 'director@fdgroup.co.in');
define('SMTP_FROM_NAME', 'FD Group');
define('CONTACT_RECEIVER_EMAIL', 'director@fdgroup.co.in');

// Database Configuration
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', 'Shiva@_123');
define('DB_NAME', 'fdgroup_blog'); // Modify this to the actual database name

try {
    $pdo = new PDO("mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4", DB_USER, DB_PASS);
    // Set PDO error mode to exception
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    // Set default fetch mode to associative array
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    // Fail gracefully — log error and show user-friendly message
    error_log("Database connection failed: " . $e->getMessage());
    die("We are experiencing technical difficulties. Please try again later.");
}
?>