<?php
// login.php - Frontend page
session_start();

// If user already logged in, redirect
if (isset($_SESSION['loggedin']) && $_SESSION['loggedin'] === true) {
    if ($_SESSION['role'] === 'faculty') {
        header('Location: facultydashboard.php');
    } elseif ($_SESSION['role'] === 'student') {
        header('Location: studentdashboard.php');
    } elseif ($_SESSION['role'] === 'intern') {
        header('Location: fi_dashboard.php');
    }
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
  <title>Login</title>
</head>
<body>
    <h1>LOGIN TO BEGIN</h1>
    <form class="myform" id="loginForm">        
        <label for="username">Username:</label>
        <input type="text" id="username" name="username" placeholder="Username" required>
        <br>
        <label for="password">Password:</label>
        <input type="password" id="password" name="password" placeholder="Password" required>
        <br>
        <button type="submit">Login</button>
        <a href="Register.php">Don't have an account? Register here</a>
    </form>

    <script>
        document.getElementById('loginForm').addEventListener('submit', async function(e) {
            e.preventDefault();
            
            const username = document.getElementById('username').value;
            const password = document.getElementById('password').value;
            
            try {
                const response = await fetch('login_process.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({ username, password })
                });
                
                const data = await response.json();
                
                if (data.success) {
                    await Swal.fire({
                        icon: 'success',
                        title: 'Login Successful!',
                        text: `Welcome back, ${data.username}!`,
                        timer: 2000
                    });
                    
                    // Redirect based on role
                    if (data.role === 'faculty') {
                        window.location.href = 'facultydashboard.php';
                    } else if (data.role === 'student') {
                        window.location.href = 'studentdashboard.php';
                    } else if (data.role === 'intern') {
                        window.location.href = 'fi_dashboard.php';
                    } else {
                        window.location.href = 'facultydashboard.php';
                    }
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Login Failed',
                        text: data.message || 'Invalid credentials'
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