// faculty_courses.js
document.addEventListener('DOMContentLoaded', function() {
    loadFacultyCourses();
});

// Fetch and display faculty's courses
async function loadFacultyCourses() {
    try {
        const response = await fetch('get_courses.php');
        const data = await response.json();
        
        if (data.success) {
            displayCourses(data.courses);
        } else {
            console.error('Failed to load courses');
        }
    } catch (error) {
        console.error('Error loading courses:', error);
    }
}

// Display courses in the UI
function displayCourses(courses) {
    const courseList = document.getElementById('courseList');
    
    if (courses.length === 0) {
        courseList.innerHTML = '<p>No courses created yet. Create your first course!</p>';
        return;
    }
    
    courseList.innerHTML = courses.map(course => `
        <div class="course-item" style="border: 1px solid #ddd; padding: 15px; margin: 10px 0; border-radius: 5px;">
            <h4>${course.course_code} - ${course.course_name}</h4>
            <p>${course.description || 'No description'}</p>
            <p><strong>Enrolled Students:</strong> ${course.enrolled_count}</p>
            <p><small>Created: ${new Date(course.created_at).toLocaleDateString()}</small></p>
        </div>
    `).join('');
}

// Show create course modal
function showCreateCourseModal() {
    Swal.fire({
        title: 'Create New Course',
        html: `
            <input id="course_code" class="swal2-input" placeholder="Course Code (e.g., CS341)">
            <input id="course_name" class="swal2-input" placeholder="Course Name">
            <textarea id="course_desc" class="swal2-textarea" placeholder="Course Description"></textarea>
        `,
        showCancelButton: true,
        confirmButtonText: 'Create Course',
        preConfirm: () => {
            const code = document.getElementById('course_code').value;
            const name = document.getElementById('course_name').value;
            const desc = document.getElementById('course_desc').value;
            
            if (!code || !name) {
                Swal.showValidationMessage('Course code and name are required');
                return false;
            }
            
            return { course_code: code, course_name: name, description: desc };
        }
    }).then(async (result) => {
        if (result.isConfirmed) {
            await createCourse(result.value);
        }
    });
}

// Create new course
async function createCourse(courseData) {
    try {
        const response = await fetch('create_course.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify(courseData)
        });
        
        const data = await response.json();
        
        if (data.success) {
            await Swal.fire({
                icon: 'success',
                title: 'Course Created!',
                text: data.message,
                timer: 2000
            });
            loadFacultyCourses(); // Reload courses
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
            text: 'An error occurred while creating the course'
        });
    }
}

// View join requests
async function viewCourseRequests() {
    try {
        const response = await fetch('manage_requests.php');
        const data = await response.json();
        
        if (data.success) {
            displayJoinRequests(data.requests);
        } else {
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: data.message
            });
        }
    } catch (error) {
        Swal.fire({
            icon: 'error',
            title: 'Error',
            text: 'Failed to load requests'
        });
    }
}

// Display join requests
function displayJoinRequests(requests) {
    if (requests.length === 0) {
        Swal.fire({
            icon: 'info',
            title: 'No Pending Requests',
            text: 'There are no pending join requests at this time.'
        });
        return;
    }
    
    const requestsHtml = requests.map(req => `
        <div style="border: 1px solid #ddd; padding: 10px; margin: 10px 0; border-radius: 5px;">
            <p><strong>${req.first_name} ${req.last_name}</strong> (${req.username})</p>
            <p>Course: ${req.course_code} - ${req.course_name}</p>
            <p>Email: ${req.email}</p>
            <p>Requested: ${new Date(req.requested_at).toLocaleString()}</p>
            <button onclick="handleRequest(${req.enrollment_id}, 'approve')" style="background: green; color: white; padding: 5px 10px; margin-right: 5px; border: none; border-radius: 3px; cursor: pointer;">Approve</button>
            <button onclick="handleRequest(${req.enrollment_id}, 'reject')" style="background: red; color: white; padding: 5px 10px; border: none; border-radius: 3px; cursor: pointer;">Reject</button>
        </div>
    `).join('');
    
    Swal.fire({
        title: 'Pending Join Requests',
        html: requestsHtml,
        width: '600px',
        showConfirmButton: false,
        showCloseButton: true
    });
}

// Handle approve/reject request
async function handleRequest(enrollmentId, action) {
    try {
        const response = await fetch('manage_requests.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify({
                enrollment_id: enrollmentId,
                action: action
            })
        });
        
        const data = await response.json();
        
        if (data.success) {
            await Swal.fire({
                icon: 'success',
                title: 'Success',
                text: data.message,
                timer: 1500
            });
            viewCourseRequests(); // Reload requests
        } else {
            Swal.fire({
                icon: 'error',
                title: 'Error',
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