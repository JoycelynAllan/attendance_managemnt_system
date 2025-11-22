// student_courses.js - Student course management functionality

// Load courses on page load
document.addEventListener('DOMContentLoaded', function() {
    loadStudentCourses();
});

// Fetch and display available courses
async function loadStudentCourses() {
    try {
        const response = await fetch('get_courses.php');
        const data = await response.json();
        
        if (data.success) {
            displayStudentCourses(data.courses);
        } else {
            console.error('Failed to load courses');
        }
    } catch (error) {
        console.error('Error loading courses:', error);
    }
}

// Display courses with enrollment status
function displayStudentCourses(courses) {
    const enrolledCourses = document.getElementById('enrolledCourses');
    
    if (courses.length === 0) {
        enrolledCourses.innerHTML = '<p>No courses available at this time.</p>';
        return;
    }
    
    const enrolled = courses.filter(c => c.enrollment_status === 'approved');
    const pending = courses.filter(c => c.enrollment_status === 'pending');
    const available = courses.filter(c => !c.enrollment_status);
    
    let html = '<h4>My Enrolled Courses</h4>';
    if (enrolled.length === 0) {
        html += '<p>You are not enrolled in any courses yet.</p>';
    } else {
        html += enrolled.map(course => `
            <div class="course-item" style="border: 1px solid green; padding: 15px; margin: 10px 0; border-radius: 5px; background: #f0fff0;">
                <h4>${course.course_code} - ${course.course_name}</h4>
                <p>${course.description || 'No description'}</p>
                <p><strong>Instructor:</strong> ${course.faculty_first_name} ${course.faculty_last_name}</p>
                <span style="color: green; font-weight: bold;">✓ Enrolled</span>
            </div>
        `).join('');
    }
    
    if (pending.length > 0) {
        html += '<h4>Pending Requests</h4>';
        html += pending.map(course => `
            <div class="course-item" style="border: 1px solid orange; padding: 15px; margin: 10px 0; border-radius: 5px; background: #fff8f0;">
                <h4>${course.course_code} - ${course.course_name}</h4>
                <p>${course.description || 'No description'}</p>
                <p><strong>Instructor:</strong> ${course.faculty_first_name} ${course.faculty_last_name}</p>
                <span style="color: orange; font-weight: bold;">⏳ Pending Approval</span>
            </div>
        `).join('');
    }
    
    enrolledCourses.innerHTML = html;
}

// Show join course modal
function showJoinCourseModal() {
    loadAvailableCoursesForJoin();
}

// Load available courses for joining
async function loadAvailableCoursesForJoin() {
    try {
        const response = await fetch('get_courses.php');
        const data = await response.json();
        
        if (data.success) {
            const available = data.courses.filter(c => !c.enrollment_status);
            
            if (available.length === 0) {
                Swal.fire({
                    icon: 'info',
                    title: 'No Courses Available',
                    text: 'All courses have been requested or you are already enrolled.'
                });
                return;
            }
            
            const coursesHtml = available.map(course => `
                <div style="border: 1px solid #ddd; padding: 10px; margin: 10px 0; border-radius: 5px; text-align: left;">
                    <h4>${course.course_code} - ${course.course_name}</h4>
                    <p>${course.description || 'No description'}</p>
                    <p><strong>Instructor:</strong> ${course.faculty_first_name} ${course.faculty_last_name}</p>
                    <button onclick="requestJoinCourse(${course.course_id})" style="background: blue; color: white; padding: 5px 15px; border: none; border-radius: 3px; cursor: pointer;">Request to Join</button>
                </div>
            `).join('');
            
            Swal.fire({
                title: 'Available Courses',
                html: coursesHtml,
                width: '700px',
                showConfirmButton: false,
                showCloseButton: true
            });
        }
    } catch (error) {
        Swal.fire({
            icon: 'error',
            title: 'Error',
            text: 'Failed to load courses'
        });
    }
}

// Request to join a course
async function requestJoinCourse(courseId) {
    try {
        const response = await fetch('join_course.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify({ course_id: courseId })
        });
        
        const data = await response.json();
        
        if (data.success) {
            await Swal.fire({
                icon: 'success',
                title: 'Request Submitted!',
                text: data.message,
                timer: 2000
            });
            loadStudentCourses(); // Reload courses
            Swal.close(); // Close the courses modal
        } else {
            Swal.fire({
                icon: 'error',
                title: 'Failed',
                text: data.message
            });
        }
    } catch (error) {
        Swal.fire({
            icon: 'error',
            title: 'Error',
            text: 'An error occurred'
        });
    }
}