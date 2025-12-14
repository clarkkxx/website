<?php
session_start();

    // Database credentials
    $servername = "localhost";
    $username = "root";
    $password = ""; // Database password (if any)
    $dbname = "enrollment"; // Database name

    // Open a new connection to the MySQL server
    $conn = mysqli_connect($servername, $username, $password, $dbname);

    // Check if the connection is successful
    if (!$conn) {
        die("Connection failed: " . mysqli_connect_error());
    }

// Check if the user is logged in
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



    // Check if the form was submitted
    if (isset($_POST['submit'])) {
        // Get user input and sanitize
        $oldpass = mysqli_real_escape_string($conn, $_POST['oldpass']);
        $password = mysqli_real_escape_string($conn, $_POST['password']);
        $re_pass = mysqli_real_escape_string($conn, $_POST['re_pass']);
        $email = $_SESSION["email"];

        // Check for empty fields
        $errors = array();
        if (empty($oldpass)) {
            $errors[] = "Old Password field is empty.";
        }
        if (empty($password)) {
            $errors[] = "Password field is empty.";
        }
        if (empty($re_pass)) {
            $errors[] = "Confirm Password field is empty.";
        }

        // If there are any errors, display them
        if (!empty($errors)) {
            foreach ($errors as $error) {
                echo '<script>alert("' . $error . '"); window.location.href = "change-p.php";</script>';
            }
        } else {
            // Fetch the hashed password from the database for the user
            $query = "SELECT password FROM admin WHERE email = '$email'";
            $result = mysqli_query($conn, $query);

            if ($result && mysqli_num_rows($result) == 1) {
                $row = mysqli_fetch_assoc($result);
                $hashed_password = $row['password'];

                // Compare the old password entered by the user with the hashed password stored in the database
                if (password_verify($oldpass, $hashed_password)) {
                    // Hash the new password
                    $new_hashed_password = password_hash($password, PASSWORD_DEFAULT);

                    // Update the database table with the new password
                    $update_query = "UPDATE admin SET password = '$new_hashed_password' WHERE email = '$email'";
                    $update_result = mysqli_query($conn, $update_query);

                    // Display success or error message
                    if ($update_result) {
                        echo '<script>alert("Password Updated Successfully"); window.location.href = "change-p.php";</script>';
                    } else {
                        echo '<script>alert("Error Updating Password."); window.location.href = "change-p.php";</script>';
                    }
                } else {
                    echo '<script>alert("Old Password Does Not Match."); window.location.href = "change-p.php";</script>';
                }
            } else {
                echo '<script>alert("Error fetching password from database."); window.location.href = "change-p.php";</script>';
            }
        }
    }

    // Close the database connection
    mysqli_close($conn);
} else {
    // Redirect if the user is not logged in
    header("Location: index.php");
    exit();
}
?>
