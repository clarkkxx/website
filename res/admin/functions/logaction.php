<?php

// Include database connection
// Database connection parameters
$sname= "localhost"; // Server name (usually "localhost")
$unmae= "root"; // Database username
$password = ""; // Database password (if any)
$db_name = "enrollment"; // Database name

$conn   = mysqli_connect($sname, $unmae, $password, $db_name); // Establishing another connection (optional)
    
if (!$conn) {
    echo "Connection failed!"; // Output an error message if connection fails
}


// Function to log admin actions
function logAction($admin_id, $admin_name, $action) {
    global $conn;
    
    // Prepare the SQL statement
    $stmt = $conn->prepare("INSERT INTO admin_logs (admin_id,admin_name, action) VALUES (?,?,?)");
    
    // Bind parameters
    $stmt->bind_param("iss", $admin_id, $admin_name, $action);
    
    // Execute the statement
    $stmt->execute();
    
    // Close statement
    $stmt->close();
}
