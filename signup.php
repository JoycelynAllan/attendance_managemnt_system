<?php
// signup.php - Backend processing for registration
require 'main.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Get JSON input
    $input = json_decode(file_get_contents('php://input'), true);
    
    $id = $input['user_id'] ?? '';
    $fname = $input['first_name'] ?? '';
    $lname = $input['last_name'] ?? '';
    $email = $input['email'] ?? '';
    $password = $input['password'] ?? '';
    $role = $input['role'] ?? '';
    $username = $input['username'] ?? '';
    $dob = $input['dob'] ?? '';

    // Server-side validation
    if (empty($id) || empty($fname) || empty($lname) || empty($email) || 
        empty($password) || empty($role) || empty($username) || empty($dob)) {
        echo json_encode(['success' => false, 'message' => 'All fields are required']);
        exit();
    }

    // Validate email format
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo json_encode(['success' => false, 'message' => 'Invalid email format']);
        exit();
    }

    // Validate password strength
    if (strlen($password) < 8) {
        echo json_encode(['success' => false, 'message' => 'Password must be at least 8 characters long']);
        exit();
    }
    
    if (!preg_match('/[A-Z]/', $password)) {
        echo json_encode(['success' => false, 'message' => 'Password must contain at least one uppercase letter']);
        exit();
    }
    
    if (!preg_match('/[a-z]/', $password)) {
        echo json_encode(['success' => false, 'message' => 'Password must contain at least one lowercase letter']);
        exit();
    }
    
    if (!preg_match('/[0-9]/', $password)) {
        echo json_encode(['success' => false, 'message' => 'Password must contain at least one number']);
        exit();
    }
    
    if (!preg_match('/[^A-Za-z0-9]/', $password)) {
        echo json_encode(['success' => false, 'message' => 'Password must contain at least one special character']);
        exit();
    }

    // Validate role
    $allowed_roles = ['student', 'faculty', 'intern', 'admin'];
    if (!in_array($role, $allowed_roles)) {
        echo json_encode(['success' => false, 'message' => 'Invalid role selected']);
        exit();
    }

    // Check if user_id already exists
    $check_id = "SELECT user_id FROM users WHERE user_id = ?";
    $stmt_id = $conn->prepare($check_id);
    $stmt_id->bind_param("s", $id);
    $stmt_id->execute();
    $result_id = $stmt_id->get_result();
    
    if ($result_id->num_rows > 0) {
        echo json_encode(['success' => false, 'message' => 'User ID already exists']);
        $stmt_id->close();
        exit();
    }
    $stmt_id->close();

    // Check if username or email already exists
    $check_sql = "SELECT user_id FROM users WHERE username = ? OR email = ?";
    $check_stmt = $conn->prepare($check_sql);
    $check_stmt->bind_param("ss", $username, $email);
    $check_stmt->execute();
    $check_result = $check_stmt->get_result();
    
    if ($check_result->num_rows > 0) {
        echo json_encode(['success' => false, 'message' => 'Username or email already exists']);
        $check_stmt->close();
        exit();
    }
    $check_stmt->close();

    // Hash password securely using bcrypt
    $password_hash = password_hash($password, PASSWORD_DEFAULT);

    // Insert user data
    $sql = "INSERT INTO users (user_id, first_name, last_name, email, password_hash, role, username, dob, created_at) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, NOW())";
    $stmt = $conn->prepare($sql);

    if ($stmt === false) {
        error_log("Prepare failed: " . $conn->error);
        echo json_encode(['success' => false, 'message' => 'Database error occurred']);
        exit();
    }

    $stmt->bind_param("ssssssss", $id, $fname, $lname, $email, $password_hash, $role, $username, $dob);

    if ($stmt->execute()) {
        echo json_encode([
            'success' => true, 
            'message' => 'Registration successful! Redirecting to login...'
        ]);
    } else {
        error_log("Execute failed: " . $stmt->error);
        echo json_encode(['success' => false, 'message' => 'Registration failed. Please try again.']);
    }
      
    $stmt->close();
    $conn->close();
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
}
?>