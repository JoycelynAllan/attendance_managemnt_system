<?php
// fi_dashboard.php - Protected page for interns
require 'auth_check.php';

// Check if user is intern
if ($_SESSION['role'] !== 'intern') {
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
  <title>Faculty Intern Dashboard</title>
</head>
<body>
    <h1>Faculty Intern Dashboard</h1>
    <h2>Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?>!</h2>
    
    <div class="unistyle">
        <a href="#course-list">Course List</a>
        <a href="#enroll-course">Enroll in Course</a>
        <a href="#view-results">View Results</a>
        <a href="#" class="logout-btn">Logout</a>
    </div>

    <section id="course-list">
        <h3>Course List</h3>
        <div class="summary-item">
            <p><a href="#">CourseList Summary</a></p>
        </div>
        <div class="course-items" id="internCourses">
            <!-- Courses will be loaded here -->
        </div>
    </section>

    <section id="enroll-course">
        <h3>Enroll in Course</h3>
        <div class="summary-item">
            <p><a href="#">Session enrollment status</a></p>
        </div>
        <div class="enrollment-options">
            <button onclick="showEnrollModal()">Apply for Course</button>
        </div>
    </section>

    <section id="view-results">
        <h3>View Results</h3>
        <div class="summary-item">
            <p><a href="#">Report availability Summary</a></p>
        </div>
        <div class="report-options">
            <div>Midterm Analysis Report - Ready</div>
        </div>
    </section>

    <script src="logout.js"></script>
</body>
</html>