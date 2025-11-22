<?php
// manage_requests.php - Faculty manages student join requests
session_start();
require 'main.php';

header('Content-Type: application/json');

// Check if user is logged in and is faculty
if (!isset($_SESSION['loggedin']) || $_SESSION['role'] !== 'faculty') {
    echo json_encode(['success' => false, 'message' => 'Unauthorized access']);
    exit();
}

$faculty_id = $_SESSION['user_id'];

// GET request - Fetch pending requests
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $sql = "SELECT 
                ce.enrollment_id,
                ce.course_id,
                ce.student_id,
                ce.requested_at,
                c.course_code,
                c.course_name,
                u.username,
                u.first_name,
                u.last_name,
                u.email
            FROM course_enrollments ce
            JOIN courses c ON ce.course_id = c.course_id
            JOIN users u ON ce.student_id = u.user_id
            WHERE c.faculty_id = ? AND ce.status = 'pending'
            ORDER BY ce.requested_at ASC";
    
    $stmt = $conn->prepare($sql);
    
    if ($stmt === false) {
        echo json_encode(['success' => false, 'message' => 'Database error']);
        exit();
    }
    
    $stmt->bind_param("s", $faculty_id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    $requests = [];
    while ($row = $result->fetch_assoc()) {
        $requests[] = $row;
    }
    
    echo json_encode(['success' => true, 'requests' => $requests]);
    
    $stmt->close();
}
// POST request - Approve or reject request
elseif ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $input = json_decode(file_get_contents('php://input'), true);
    
    $enrollment_id = $input['enrollment_id'] ?? '';
    $action = $input['action'] ?? ''; // 'approve' or 'reject'
    
    // Validate input
    if (empty($enrollment_id) || empty($action)) {
        echo json_encode(['success' => false, 'message' => 'Invalid input']);
        exit();
    }
    
    if (!in_array($action, ['approve', 'reject'])) {
        echo json_encode(['success' => false, 'message' => 'Invalid action']);
        exit();
    }
    
    // Verify that this enrollment belongs to faculty's course
    $verify_sql = "SELECT ce.enrollment_id 
                   FROM course_enrollments ce
                   JOIN courses c ON ce.course_id = c.course_id
                   WHERE ce.enrollment_id = ? AND c.faculty_id = ? AND ce.status = 'pending'";
    
    $verify_stmt = $conn->prepare($verify_sql);
    $verify_stmt->bind_param("is", $enrollment_id, $faculty_id);
    $verify_stmt->execute();
    $verify_result = $verify_stmt->get_result();
    
    if ($verify_result->num_rows === 0) {
        echo json_encode(['success' => false, 'message' => 'Request not found or already processed']);
        $verify_stmt->close();
        exit();
    }
    $verify_stmt->close();
    
    // Update enrollment status
    $new_status = ($action === 'approve') ? 'approved' : 'rejected';
    $approved_at_field = ($action === 'approve') ? ', approved_at = NOW()' : '';
    
    $update_sql = "UPDATE course_enrollments 
                   SET status = ?" . $approved_at_field . " 
                   WHERE enrollment_id = ?";
    
    $update_stmt = $conn->prepare($update_sql);
    $update_stmt->bind_param("si", $new_status, $enrollment_id);
    
    if ($update_stmt->execute()) {
        $message = ($action === 'approve') ? 'Student request approved' : 'Student request rejected';
        echo json_encode(['success' => true, 'message' => $message]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Failed to update request']);
    }
    
    $update_stmt->close();
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
}

$conn->close();
?>