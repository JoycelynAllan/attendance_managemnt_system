// logout.js - Handles logout functionality

async function logout() {
    try {
        const response = await fetch('logout.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json'
            }
        });
        
        const data = await response.json();
        
        if (data.logout) {
            await Swal.fire({
                icon: 'success',
                title: 'Logged Out',
                text: 'You have been successfully logged out',
                timer: 2000
            });
            
            // Redirect to login page
            window.location.href = 'login.php';
        } else {
            Swal.fire({
                icon: 'error',
                title: 'Logout Failed',
                text: data.message || 'An error occurred'
            });
        }
    } catch (error) {
        Swal.fire({
            icon: 'error',
            title: 'Error',
            text: 'An error occurred during logout'
        });
    }
}

// Attach event listener to all logout buttons
document.addEventListener('DOMContentLoaded', function() {
    const logoutButtons = document.querySelectorAll('.logout-btn, [data-logout], a[href*="logout"]');
    
    logoutButtons.forEach(button => {
        button.addEventListener('click', function(e) {
            e.preventDefault();
            logout();
        });
    });
});