<?php
session_start();

// Database connection parameters
$sname= "localhost"; // Server name (usually "localhost")
$unmae= "root"; // Database username
$password = ""; // Database password (if any)
$db_name = "enrollment"; // Database name

// Open a new connection to the MySQL server
$conn   = mysqli_connect($sname, $unmae, $password, $db_name);
// Check if the connections are successful
if (!$conn) {
    echo "Connection failed!"; // Output an error message if connection fails
}


// Check if the user is logged in as an admin or main admin
if (isset($_SESSION['id']) && isset($_SESSION['email']) && $_SESSION['role'] === 'main admin') {
    // Check if the user is a main admin
    $isAdmin = false; // Assume the user is not a main admin by default

    // Retrieve user role from the database
    $userId = $_SESSION['id'];
    $roleQuery = "SELECT role FROM admin WHERE id = ?";
    $stmt = $conn->prepare($roleQuery);
    $stmt->bind_param("i", $userId);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $row = $result->fetch_assoc();
        // Check if the user role is 'main admin'
        if ($row['role'] === 'main admin') {
            $isAdmin = true;
        }
    }

    // Check if the user is authorized to perform database backup
    if ($isAdmin) {
        // Define the filename for the backup file
        $backupFileName = 'RES-BACKUP' . date('Y-m-d') . '.sql';
        $backupFilePath = '../../../../backups' . $backupFileName;

        // Command to create database backup using mysqldump
        $command = "mysqldump --host={$sname} --user={$unmae} --password={$password} {$db_name} > {$backupFilePath}";

        // Execute the command
        exec($command, $output, $returnValue);

        // Check if the backup was successful
        if ($returnValue === 0) {
            // Backup successful
            echo "<script>alert('Database backup successful.');</script>";
        } else {
            // Backup failed
            echo "<script>alert('Database backup failed.');</script>";
        }
    } else {
        // User is not authorized
        echo "<script>alert('You are not authorized to perform this action.');</script>";
    }

    // Redirect back to the admin page
    echo "<script>window.location.href = '../indexadmin.php';</script>";
} else {
    // Redirect to login page if session is not set
    header("Location: ../../index.php");
    exit();
}
?>
