<?php
// join_course.php - Students request to join courses
session_start();
require 'main.php';

header('Content-Type: application/json');

// Check if user is logged in and is student
if (!isset($_SESSION['loggedin']) || $_SESSION['role'] !== 'student') {
    echo json_encode(['success' => false, 'message' => 'Unauthorized access']);
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $input = json_decode(file_get_contents('php://input'), true);
    
    $course_id = $input['course_id'] ?? '';
    $student_id = $_SESSION['user_id'];

    // Validate input
    if (empty($course_id)) {
        echo json_encode(['success' => false, 'message' => 'Course ID is required']);
        exit();
    }

    // Check if course exists
    $check_course = "SELECT course_id FROM courses WHERE course_id = ?";
    $stmt_course = $conn->prepare($check_course);
    $stmt_course->bind_param("i", $course_id);
    $stmt_course->execute();
    $result = $stmt_course->get_result();
    
    if ($result->num_rows === 0) {
        echo json_encode(['success' => false, 'message' => 'Course not found']);
        $stmt_course->close();
        exit();
    }
    $stmt_course->close();

    // Check if already enrolled or requested
    $check_sql = "SELECT enrollment_id, status FROM course_enrollments WHERE course_id = ? AND student_id = ?";
    $check_stmt = $conn->prepare($check_sql);
    $check_stmt->bind_param("is", $course_id, $student_id);
    $check_stmt->execute();
    $result = $check_stmt->get_result();
    
    if ($result->num_rows > 0) {
        $enrollment = $result->fetch_assoc();
        if ($enrollment['status'] === 'approved') {
            echo json_encode(['success' => false, 'message' => 'Already enrolled in this course']);
        } else if ($enrollment['status'] === 'pending') {
            echo json_encode(['success' => false, 'message' => 'Join request already pending']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Your previous request was rejected. Please contact the faculty.']);
        }
        $check_stmt->close();
        exit();
    }
    $check_stmt->close();

    // Insert join request
    $sql = "INSERT INTO course_enrollments (course_id, student_id, status, requested_at) 
            VALUES (?, ?, 'pending', NOW())";
    $stmt = $conn->prepare($sql);

    if ($stmt === false) {
        error_log("Prepare failed: " . $conn->error);
        echo json_encode(['success' => false, 'message' => 'Database error']);
        exit();
    }

    $stmt->bind_param("is", $course_id, $student_id);

    if ($stmt->execute()) {
        echo json_encode([
            'success' => true, 
            'message' => 'Join request submitted successfully. Waiting for faculty approval.'
        ]);
    } else {
        error_log("Execute failed: " . $stmt->error);
        echo json_encode(['success' => false, 'message' => 'Failed to submit request']);
    }

    $stmt->close();
    $conn->close();
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
}
?>