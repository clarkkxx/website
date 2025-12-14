<?php 
session_start(); // Start the PHP session
include "config/db.php"; // Include the database connection file

// Check if email and password are submitted through the login form
if (isset($_SESSION['id']) && isset($_SESSION['email']) && $_SESSION['role'] === 'main admin'){

    // Function to validate user input
    function validate($data){
        $data = trim($data); // Remove whitespace from the beginning and end of a string
        $data = stripslashes($data); // Remove backslashes (\) from a string
        $data = htmlspecialchars($data); // Convert special characters to HTML entities
        return $data;
    }

    // Validate and sanitize email and password
    $email = validate($_POST['email']);
    $password = validate($_POST['password']);

    // Check if email or password is empty
    if (empty($email)) {
        header("Location: index.php?error=User Name is required"); // Redirect with error message if email is empty
        exit();
    } elseif(empty($password)){
        header("Location: index.php?error=Password is required"); // Redirect with error message if password is empty
        exit();
    } else {
        // Hash the password securely
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);

        // Prepare and execute SQL statement to select user from database
        $sql = "SELECT * FROM admin WHERE email=?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();

            // Check if user exists
            if ($result->num_rows === 1) {
                $row = $result->fetch_assoc();
                // Verify password
                if (password_verify($password, $row['password'])) {
                    // Check user's role
                    if ($row['role'] === 'admin') {
                        // Set session variables for the user
                        $_SESSION['email'] = $row['email'];
                        $_SESSION['name'] = $row['name'];
                        $_SESSION['id'] = $row['id'];
                        // Redirect to the admin dashboard for regular admins
                        header("Location: indexadmin.php");
                        exit();
                    } elseif ($row['role'] === 'main admin') {
                        // Set session variables for the user
                        $_SESSION['email'] = $row['email'];
                        $_SESSION['name'] = $row['name'];
                        $_SESSION['id'] = $row['id'];
                        // Redirect to the admin dashboard for main admins
                        header("Location: mainadmin/indexadmin.php");
                        exit();
                    } else {
                        // Redirect with error message if user's role is invalid
                        header("Location: index.php?error=Invalid role");
                        exit();
                    }
                } else {
                    header("Location: index.php?error=Incorrect password"); // Redirect with error message if password is incorrect
                    exit();
                }
            } else {
                header("Location: index.php?error=User not found"); // Redirect with error message if user is not found
                exit();
            }

    }
} else {
    header("Location: index.php"); // Redirect to the login page if email and password are not submitted
    exit();
}
