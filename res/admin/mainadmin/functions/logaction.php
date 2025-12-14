<?php

// Include database connection
include('../config/db.php');

// Function to log admin actions
function logAction($admin_id, $admin_name, $action) {
    global $conn;
    
    // Prepare the SQL statement
    $stmt = $conn->prepare("INSERT INTO admin_logs (admin_id,admin_name,action) VALUES (?,?,?)");
    
    // Bind parameters
    $stmt->bind_param("iss", $admin_id, $admin_name, $action);
    
    // Execute the statement
    $stmt->execute();
    
    // Close statement
    $stmt->close();
}
