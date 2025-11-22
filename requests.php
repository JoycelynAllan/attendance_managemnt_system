<?php
// get_courses.php - Fetch courses based on user role
session_start();
require 'main.php';

header('Content-Type: application/json');

if (!isset($_SESSION['loggedin'])) {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit();
}

$user_id = $_SESSION['user_id'];
$role = $_SESSION['role'];

if ($role === 'faculty') {
    // Fetch courses created by this faculty
    $sql = "SELECT 
                c.course_id,
                c.course_code,
                c.course_name,
                c.description,
                c.created_at,
                COUNT(ce.enrollment_id) as enrolled_count
            FROM courses c
            LEFT JOIN course_enrollments ce ON c.course_id = ce.course_id AND ce.status = 'approved'
            WHERE c.faculty_id = ?
            GROUP BY c.course_id
            ORDER BY c.created_at DESC";
    
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $user_id);
    
} elseif ($role === 'student') {
    // Fetch all available courses with enrollment status
    $sql = "SELECT 
                c.course_id,
                c.course_code,
                c.course_name,
                c.description,
                u.first_name as faculty_first_name,
                u.last_name as faculty_last_name,
                ce.status as enrollment_status
            FROM courses c
            JOIN users u ON c.faculty_id = u.user_id
            LEFT JOIN course_enrollments ce ON c.course_id = ce.course_id AND ce.student_id = ?
            ORDER BY c.course_name";
    
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $user_id);
    
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid role']);
    exit();
}

$stmt->execute();
$result = $stmt->get_result();

$courses = [];
while ($row = $result->fetch_assoc()) {
    $courses[] = $row;
}

echo json_encode(['success' => true, 'courses' => $courses]);

$stmt->close();
$conn->close();
?>