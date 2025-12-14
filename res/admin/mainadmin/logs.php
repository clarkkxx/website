<?php
session_start(); // Start the PHP session
include "../config/db.php"; // Include the database connection file

// Check if the user is logged in as a main admin
if (isset($_SESSION['id'], $_SESSION['email'], $_SESSION['role']) && $_SESSION['role'] === 'main admin') {
    // Fetch user role from the database
    $userId = $_SESSION['id'];
    $roleQuery = "SELECT role FROM admin WHERE id = ?";
    $stmt = $conn->prepare($roleQuery);
    $stmt->bind_param("i", $userId);
    $stmt->execute();
    $result = $stmt->get_result();

    // Verify if the user is a main admin
    $isAdmin = $result->num_rows === 1 && $result->fetch_assoc()['role'] === 'main admin';

    if ($isAdmin) {
        // Fetch log entries from the database
        $query = "SELECT * FROM admin_logs ORDER BY timestamp DESC"; // Corrected ORDER BY clause
        $result = mysqli_query($conn, $query);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Logs</title>
    <link rel="icon" href="../icon.jpeg" type="image/x-icon">
    <link rel="stylesheet" href="../style.css">

    <!-- Include Bootstrap CSS -->
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
</head>

<body>
<header id="main-header">
    <a href="indexadmin.php">
        <h2 class="logo"></h2>
    </a>
    <nav class="navigation">
        <a href="indexadmin.php">Home</a> 
        <a href="dashboard.php">Dashboard</a>
        <a href="logs.php">Activity</a>
        <a href="config/setting.php">Setting</a>
        <a href="../logout.php">Log Out</a>
    </nav>
</header>
<div class="container mt-5" name="card-body">
    <h2 class="mb-4">Admin Logs</h2>
    <table class="table table-bordered" style="background-color: white"; >
        <thead>
            <tr>
                <th>Date/Time</th>
                <th>Admin User</th>
                <th>Admin Name</th>
                <th>Action</th>
                <!-- Add more columns if needed -->
            </tr>
        </thead>
        <tbody id="logTableBody">
            <!-- Log entries will be populated here -->
            <?php
            // Check if there are any log entries
            if (mysqli_num_rows($result) > 0) {
                // Fetch log data and add it to the table
                while ($row = mysqli_fetch_assoc($result)) {
                    echo "<tr>";
                    echo "<td>" . $row['timestamp'] . "</td>";
                    echo "<td>" . $row['admin_id'] . "</td>";
                    echo "<td>" . $row['admin_name'] . "</td>";
                    echo "<td>" . $row['action'] . "</td>";
                    // Add more columns if needed
                    echo "</tr>";
                }
            } else {
                // No log entries found
                echo "<tr><td colspan='3'>No log entries found.</td></tr>";
            }
            ?>
        </tbody>
    </table>
</div>
</body>
</html>
<?php
    } else {
        // Redirect unauthorized users to the login page
        header("Location: ../index.php");
        exit();
    }
} else {
    // Redirect users who are not logged in or not main admins to the login page
    header("Location: ../index.php");
    exit();
}
?>
