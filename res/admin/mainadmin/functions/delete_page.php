<?php
// Start the session to check if the user is logged in
session_start();

// Check if the user is logged in
if (isset($_SESSION['id']) && isset($_SESSION['email']) && $_SESSION['role'] === 'main admin') {
    // Include the database connection file
    require_once("../config/db.php");

    // Check if the 'id' parameter is set in the URL
    if(isset($_GET['id'])) {
        // Get the student ID from the URL
        $student_id = $_GET['id'];

        // Validate the student ID
        if (!is_numeric($student_id)) {
            // If the student ID is invalid, redirect to the main display page
            header("Location:../indexadmin.php");
            exit();
        }

        // Check if the user confirmed the deletion
        if(isset($_GET['confirm']) && $_GET['confirm'] === 'true') {
            // Prepare and execute the SQL statement to delete the record
            $sql = "DELETE FROM official_enrolled WHERE student_id = ?";
            $stmt = mysqli_prepare($conn, $sql);
            mysqli_stmt_bind_param($stmt, "i", $student_id);

            // Execute the prepared statement
            if(mysqli_stmt_execute($stmt)) {
                // Retrieve admin name from the database
                $admin_id = $_SESSION['id'];
                $admin_name_query = "SELECT name FROM admin WHERE id = ?";
                $admin_stmt = mysqli_prepare($conn, $admin_name_query);
                mysqli_stmt_bind_param($admin_stmt, "i", $admin_id);
                mysqli_stmt_execute($admin_stmt);
                mysqli_stmt_store_result($admin_stmt);
                mysqli_stmt_bind_result($admin_stmt, $admin_name);
                mysqli_stmt_fetch($admin_stmt);
                mysqli_stmt_close($admin_stmt);

                // Log the admin action
                $action = "Deleted student record with ID: $student_id";
                $log_sql = "INSERT INTO admin_logs (admin_id, admin_name, action) VALUES (?, ?, ?)";
                $log_stmt = mysqli_prepare($conn, $log_sql);
                mysqli_stmt_bind_param($log_stmt, "iss", $admin_id, $admin_name, $action);
                mysqli_stmt_execute($log_stmt);

                // Redirect to the main display page after successful deletion
                header("Location:../indexadmin.php?delete_success=1");
                exit();
            } else {
                // If an error occurred while deleting record, display error message
                echo "Error deleting record: ". mysqli_error($conn);
                exit();
            }
        } else {
            // Display the confirmation dialog
            echo "<script>
                    var confirmed = confirm('Are you sure you want to delete this record?');
                    if(confirmed) {
                        // If confirmed, redirect to this page with 'confirm=true' parameter
                        window.location.href = 'delete_page.php?id=$student_id&confirm=true';
                    } else {
                        // If not confirmed, redirect back to the main display page with a message
                        window.location.href = '../indexadmin.php?delete_cancel=1';
                    }
                  </script>";
        }
    } else {
        // If 'id' parameter not set, redirect to the main display page
        header("Location:../indexadmin.php");
        exit();
    }

    // Close the database connection
    mysqli_close($conn);
} else {
    // If user is not logged in, redirect to the login page
    header("Location: index.php");
    exit();
}
?>
