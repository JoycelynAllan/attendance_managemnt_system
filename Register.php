<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="design.css">
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <title>Register</title>
</head>
<body>
    <h1>Register</h1>
    <h2>SIGN UP HERE!</h2>
    <form class="myform" id="registerForm">     
        <label for="user_id">ID:</label>
        <input type="text" id="user_id" name="user_id" placeholder="User_id" required>     
        <br>

        <label for="email">Email:</label>
        <input type="email" id="email" name="email" placeholder="Email" required>
        <br>

        <label for="first_name">First Name:</label>
        <input type="text" id="first_name" name="first_name" placeholder="First_name" required>
        <br>

        <label for="last_name">Last Name:</label>
        <input type="text" id="last_name" name="last_name" placeholder="Last_name" required>
        <br>

        <label for="username">Username:</label>
        <input type="text" id="username" name="username" placeholder="Username" required>
        <br>

        <label for="password">Password:</label>
        <input type="password" id="password" name="password" placeholder="Password" required>
        <div id="password-feedback" style="color: red; font-size: 0.9em;"></div>
        <br>

        <p><b>Role</b></p>
        <input type="radio" id="student" name="role" value="student" required>
        <label for="student">Student</label><br>
        <input type="radio" id="faculty" name="role" value="faculty">
        <label for="faculty">Faculty</label><br>
        <input type="radio" id="intern" name="role" value="intern">
        <label for="intern">Intern</label><br>
        <input type="radio" id="admin" name="role" value="admin">
        <label for="admin">Admin</label><br><br>

        <label for="dob">Date of Birth (YYYY-MM-DD):</label>
        <input type="date" id="dob" name="dob" required>
        <br>

        <button type="submit">Register</button>
        <a href="login.php">Already have an account? Login here</a>
    </form>

    <script>
        // Password validation feedback
        const passwordInput = document.getElementById('password');
        const feedback = document.getElementById('password-feedback');

        passwordInput.addEventListener('input', function() {
            const password = passwordInput.value;
            const hasUpperCase = /[A-Z]/.test(password);
            const hasLowerCase = /[a-z]/.test(password);
            const hasNumbers = /[0-9]/.test(password);
            const hasSpecialChars = /[^A-Za-z0-9]/.test(password);
            const hasMinLength = password.length >= 8;

            let message = 'Password must contain: ';
            let missing = [];
            
            if (!hasMinLength) missing.push('at least 8 characters');
            if (!hasUpperCase) missing.push('an uppercase letter');
            if (!hasLowerCase) missing.push('a lowercase letter');
            if (!hasNumbers) missing.push('a number');
            if (!hasSpecialChars) missing.push('a special character');

            if (missing.length === 0) {
                feedback.textContent = 'Strong password ✓';
                feedback.style.color = 'green';
            } else {
                feedback.textContent = message + missing.join(', ');
                feedback.style.color = 'red';
            }
        });

        // Form submission with AJAX
        document.getElementById('registerForm').addEventListener('submit', async function(e) {
            e.preventDefault();
            
            const formData = {
                user_id: document.getElementById('user_id').value,
                email: document.getElementById('email').value,
                first_name: document.getElementById('first_name').value,
                last_name: document.getElementById('last_name').value,
                username: document.getElementById('username').value,
                password: document.getElementById('password').value,
                role: document.querySelector('input[name="role"]:checked')?.value,
                dob: document.getElementById('dob').value
            };
            
            if (!formData.role) {
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'Please select a role'
                });
                return;
            }
            
            try {
                const response = await fetch('signup.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify(formData)
                });
                
                const data = await response.json();
                
                if (data.success) {
                    await Swal.fire({
                        icon: 'success',
                        title: 'Registration Successful!',
                        text: 'You will be redirected to login page',
                        timer: 3000
                    });
                    window.location.href = 'login.php';
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Registration Failed',
                        text: data.message || 'An error occurred'
                    });
                }
            } catch (error) {
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'An error occurred. Please try again.'
                });
            }
        });
    </script>
</body>
</html>