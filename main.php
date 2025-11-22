<?php
// main.php - Database connection for remote server

// Load environment variables from .env file
function loadEnv($path) {
    if (!file_exists($path)) {
        die("Environment file not found: $path");
    }
    
    $lines = file($path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    foreach ($lines as $line) {
        // Skip comments
        if (strpos(trim($line), '#') === 0) {
            continue;
        }
        
        // Parse KEY=VALUE format
        if (strpos($line, '=') !== false) {
            list($key, $value) = explode('=', $line, 2);
            $key = trim($key);
            $value = trim($value);
            
            // Remove quotes if present
            $value = trim($value, '"\'');
            
            // Set as environment variable
            putenv("$key=$value");
            $_ENV[$key] = $value;
        }
    }
}

// Load environment variables
loadEnv(__DIR__ . '/.env');

// Get database credentials from environment variables
$host = getenv('DB_HOST') ?: getenv('host') ?: 'localhost';
$user = getenv('DB_USER') ?: getenv('user');
$password = getenv('DB_PASSWORD') ?: getenv('password');
$database = getenv('DB_NAME') ?: getenv('database') ?: 'webtech_2025A_joycelyn_allan';
$port = getenv('DB_PORT') ?: 3306;

// Validate that credentials exist
if (empty($user) || empty($password)) {
    error_log("Database credentials missing in .env file");
    die("Database configuration error. Please contact administrator.");
}

// Create connection
$conn = new mysqli($host, $user, $password, $database, $port);

// Check connection
if ($conn->connect_error) {
    error_log("Database connection failed: " . $conn->connect_error);
    die("Connection failed. Please try again later.");
}

// Set charset to utf8mb4 for full Unicode support
$conn->set_charset("utf8mb4");

// Helper function for prepared statements
function executeQuery($sql, $params = [], $types = "") {
    global $conn;
    
    $stmt = $conn->prepare($sql);
    if ($stmt === false) {
        error_log("Prepare failed: " . $conn->error . " - SQL: " . $sql);
        return false;
    }
    
    if (!empty($params) && !empty($types)) {
        $stmt->bind_param($types, ...$params);
    }
    
    if (!$stmt->execute()) {
        error_log("Execute failed: " . $stmt->error);
        return false;
    }
    
    return $stmt;
}
?>