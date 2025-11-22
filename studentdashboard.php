<?php
// studentdashboard.php - Protected page for students only
require 'auth_check.php';

// Check if user is student
if ($_SESSION['role'] !== 'student') {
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
  <title>Student Dashboard</title>
</head>
<body>
    <h1>Student Dashboard</h1>
    <h2>Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?>!</h2>
    
    <div class="unistyle">
        <a href="#my-courses">My Courses</a>
        <a href="#session-schedule">Session Schedule</a>
        <a href="#grades-reports">Grades/Reports</a>
        <a href="#" class="logout-btn">Logout</a>
    </div>

    <section id="my-courses">
        <h3>My Courses</h3>
        <button onclick="showJoinCourseModal()">Join a Course</button>
        <div id="enrolledCourses">
            <!-- Enrolled courses will be loaded here via AJAX -->
        </div>
    </section>

    <section id="session-schedule">
        <h3>Session Schedule</h3>
        <div id="scheduleList">
            <!-- Schedule will be loaded here -->
        </div>
    </section>

    <section id="grades-reports">
        <h3>Grades & Reports</h3>
        <div id="gradesList">
            <!-- Grades will be loaded here -->
        </div>
    </section>

    <!-- Modal for joining course -->
    <div id="joinCourseModal" style="display:none;">
        <!-- Modal content for course joining -->
    </div>

    <script src="logout.js"></script>
    <script src="student_courses.js"></script>
</body>
</html>