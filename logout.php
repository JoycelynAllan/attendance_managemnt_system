<?php
// logout.php - Destroys session and returns JSON response
session_start();

header('Content-Type: application/json');

try {
    // Clear all session variables
    session_unset();
    
    // Destroy the session
    session_destroy();
    
    // Return success response
    echo json_encode(['logout' => true, 'message' => 'Successfully logged out']);
} catch (Exception $e) {
    // Return failure response
    echo json_encode(['logout' => false, 'message' => 'Logout failed']);
}
?>