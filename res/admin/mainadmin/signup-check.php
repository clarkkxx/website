<?php
session_start(); // Start the PHP session
include "config/db.php"; // Include the database connection file

// Check if all required fields are submitted
if (
    isset($_POST['email']) && isset($_POST['password']) &&
    isset($_POST['name']) && isset($_POST['re_password']) && isset($_POST['role'])
) {

    // Function to validate and sanitize user input
    function validate($data)
    {
        $data = trim($data); // Remove whitespace from the beginning and end of a string
        $data = stripslashes($data); // Remove backslashes (\) from a string
        $data = htmlspecialchars($data); // Convert special characters to HTML entities
        return $data;
    }

    // Validate and sanitize inputs
    $email = validate($_POST['email']);
    $password = validate($_POST['password']);
    $re_password = validate($_POST['re_password']);
    $name = validate($_POST['name']);
    $role = validate(($_POST['role']));

    // Validate inputs
    if (empty($email) || empty($password) || empty($re_password) || empty($name) || empty($role)){
        header("Location: config/setting.php?error=All fields are required"); // Redirect with error message if any field is empty
        exit();
    } elseif ($password !== $re_password) {
        header("Location: config/setting.php?error=Passwords do not match"); // Redirect with error message if passwords do not match
        exit();
    }

    // Hash the password securely
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    // Check if email already exists in the database
    $stmt = $conn->prepare("SELECT * FROM admin WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        header("Location: config/setting.php?error=The email is already taken"); // Redirect with error message if email already exists
        exit();
    } else {
        // Insert new user into the database
        $stmt = $conn->prepare("INSERT INTO admin (email, password, name, role) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssss", $email, $hashed_password, $name, $role);
        $stmt->execute();

        if ($stmt->affected_rows > 0) {
            header("Location: config/setting.php?success=Your account has been created successfully"); // Redirect with success message if registration is successful
            exit();
        } else {
            header("Location: config/setting.php?error=Unknown error occurred"); // Redirect with error message if an unknown error occurred
            exit();
        }
    }
} else {
    header("Location: config/setting.php"); // Redirect to the registration page if all fields are not submitted
    exit();
}
