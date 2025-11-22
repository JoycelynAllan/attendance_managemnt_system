<?php
// login_process.php - Backend processing for login
session_start();

// If user already logged in, redirect to appropriate dashboard
if (isset($_SESSION['loggedin']) && $_SESSION['loggedin'] === true) {
    $redirect = 'facultydashboard.php';
    if ($_SESSION['role'] === 'student') {
        $redirect = 'studentdashboard.php';
    } elseif ($_SESSION['role'] === 'intern') {
        $redirect = 'fi_dashboard.php';
    }
    
    echo json_encode([
        'success' => true, 
        'message' => 'Already logged in',
        'username' => $_SESSION['username'],
        'user_id' => $_SESSION['user_id'],
        'role' => $_SESSION['role']
    ]);
    exit();
}

require 'main.php'; 

// Set header for JSON response
header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Get JSON input
    $input = json_decode(file_get_contents('php://input'), true);
    
    $username = $input['username'] ?? '';
    $password = $input['password'] ?? '';

    // Validate input
    if (empty($username) || empty($password)) {
        echo json_encode(['success' => false, 'message' => 'Username and password are required']);
        exit();
    }

    // Query to get user by username
    $sql = "SELECT user_id, username, password_hash, role, first_name, last_name FROM users WHERE username = ?";
    $stmt = $conn->prepare($sql);

    if ($stmt === false) {
        error_log("Prepare failed: " . $conn->error);
        echo json_encode(['success' => false, 'message' => 'Database error']);
        exit();
    }
    
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $user = $result->fetch_assoc();
        
        // Verify password
        if (password_verify($password, $user['password_hash'])) {
            // Create session variables
            $_SESSION['loggedin'] = true;
            $_SESSION['username'] = $user['username'];
            $_SESSION['user_id'] = $user['user_id'];
            $_SESSION['role'] = $user['role'];
            $_SESSION['first_name'] = $user['first_name'];
            $_SESSION['last_name'] = $user['last_name'];
            
            // Return success with user data
            echo json_encode([
                'success' => true,
                'username' => $user['username'],
                'user_id' => $user['user_id'],
                'role' => $user['role'],
                'message' => 'Login successful'
            ]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Invalid password']);
        }
    } else {
        echo json_encode(['success' => false, 'message' => 'User not found']);
    }

    $stmt->close();
    $conn->close();
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
}
?>