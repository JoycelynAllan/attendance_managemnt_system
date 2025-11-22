<?php
// create_course.php - Faculty creates new courses
session_start();
require 'main.php';

header('Content-Type: application/json');

// Check if user is logged in and is faculty
if (!isset($_SESSION['loggedin']) || $_SESSION['role'] !== 'faculty') {
    echo json_encode(['success' => false, 'message' => 'Unauthorized access']);
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $input = json_decode(file_get_contents('php://input'), true);
    
    $course_code = $input['course_code'] ?? '';
    $course_name = $input['course_name'] ?? '';
    $description = $input['description'] ?? '';
    $faculty_id = $_SESSION['user_id'];

    // Validate inputs
    if (empty($course_code) || empty($course_name)) {
        echo json_encode(['success' => false, 'message' => 'Course code and name are required']);
        exit();
    }

    // Check if course code already exists
    $check_sql = "SELECT course_id FROM courses WHERE course_code = ?";
    $check_stmt = $conn->prepare($check_sql);
    $check_stmt->bind_param("s", $course_code);
    $check_stmt->execute();
    $result = $check_stmt->get_result();
    
    if ($result->num_rows > 0) {
        echo json_encode(['success' => false, 'message' => 'Course code already exists']);
        $check_stmt->close();
        exit();
    }
    $check_stmt->close();

    // Insert course
    $sql = "INSERT INTO courses (course_code, course_name, description, faculty_id, created_at) VALUES (?, ?, ?, ?, NOW())";
    $stmt = $conn->prepare($sql);

    if ($stmt === false) {
        echo json_encode(['success' => false, 'message' => 'Database error']);
        exit();
    }

    $stmt->bind_param("ssss", $course_code, $course_name, $description, $faculty_id);

    if ($stmt->execute()) {
        echo json_encode([
            'success' => true, 
            'message' => 'Course created successfully',
            'course_id' => $stmt->insert_id
        ]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Failed to create course']);
    }

    $stmt->close();
    $conn->close();
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
}
?>