<?php
// facultydashboard.php - Protected page for faculty only
require 'auth_check.php';

// Check if user is faculty
if ($_SESSION['role'] !== 'faculty') {
    header('Location: login.php');
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="design.css">
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <title>Faculty Dashboard</title>
</head>
<body>
    <h1>Faculty Dashboard</h1>
    <h2>Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?>!</h2>

    <nav class="unistyle">
        <a href="#course-management">Course Management</a>
        <a href="#session-overview">Session Overview</a>
        <a href="#attendance-reports">Attendance Reports</a>
        <a href="#student-performance">Student Performance</a>
        <a href="#" class="logout-btn">Logout</a>
    </nav>

    <section id="course-management">
        <h3>Course Management</h3>
        <button onclick="showCreateCourseModal()">Create New Course</button>
        <button onclick="viewCourseRequests()">View Join Requests</button>
        <div class="courselist" id="courseList">
            <!-- Courses will be loaded here via AJAX -->
        </div>
    </section>

    <section id="session-overview">
        <h3>Session Overview</h3>
        <div class="session-list">
            <div>Monday 2:00 PM - Web Tech Lab</div>
        </div>
    </section>

    <section id="attendance-reports">
        <h3>Attendance Reports</h3>
        <div class="report-options">
            <div>Weekly Report</div>
            <div>View Monthly Summary</div>
        </div>
    </section>

    <section id="student-performance">
        <h3>Student Performance</h3>
        <div class="performance-stats">
            <div>Average Grade: C+</div>
            <div>Completion Rate: 85%</div>
        </div>
    </section>

    <!-- Modal for creating course -->
    <div id="createCourseModal" style="display:none;">
        <!-- Modal content for course creation -->
    </div>

    <script src="logout.js"></script>
    <script src="faculty_courses.js"></script>
</body>
</html>