<?php 
session_start(); // Start the PHP session
include "../config/db.php"; // Include the database connection file

// Check if the user is logged in as an admin or main admin
if (isset($_SESSION['id']) && isset($_SESSION['email']) && $_SESSION['role'] === 'main admin'){
    // Check if the user is a main admin
    $isAdmin = false; // Assume the user is not a main admin by default

 ?>

<!DOCTYPE html>
<html>
<head>
    <title>Settings</title>
    <link rel="stylesheet" type="text/css" href="../style.css">
    <link rel="icon" href="../icon.jpeg" type="image/x-icon">
    <style>
        .password-toggle {
            width: 20px;
            float: right;
            margin-right: 10px;
            position: relative;
            top: -35px;
            right: 10px;
            cursor: pointer;
        }
    </style>
</head>
<body>
    <header id="main-header">
        <a href="indexadmin.php">
            <h2 class="logo"></h2>
        </a>
        <nav class="navigation">
            <a href="../indexadmin.php">Home</a> 
            <a href="../dashboard.php">Dashboard</a>
            <a href="../logs.php">Activity</a>
            <a href="setting.php">Setting</a>
            <a href="../logout.php">Log Out</a>
        </nav>
    </header>
    <div class="changepass">
        <form id="container" action="pass-check.php" method="post">
            <h2>Change Password</h2>
            <?php if (isset($_GET['error'])) { ?>
                <!-- Display error message if there's an error -->
                <p class="error"><?php echo htmlspecialchars($_GET['error']); ?></p>
            <?php } ?>
            <?php if (isset($_GET['success'])) { ?>
                <!-- Display success message if password change is successful -->
                <p class="success"><?php echo htmlspecialchars($_GET['success']); ?></p>
            <?php } ?>

            <?php if (isset($_SESSION['email'])) { ?>
                <!-- Hidden input field to securely pass the email address through the form -->
                <input type="hidden" name="email" value="<?php echo htmlspecialchars($_SESSION['email']); ?>">
            <?php } else {
                // If email is not set in the session, display a message
                echo "Email is not set in the session.";
            } ?>
            <br>
            <label>Current Password</label>
            <input type="password" name="oldpass" id="oldpass" placeholder="Current Password" onpaste="return false;">
            <!-- Show/hide password icon for Current Password -->
            <img src="open.png" id="showOldPassword" alt="Show Password" class="password-toggle" onclick="togglePasswordVisibility('oldpass');" style="display: inline;">
            <br>

            <label>New Password</label>
            <input type="password" name="password" id="newpass" placeholder="New Password" onpaste="return false;">
            <!-- Show/hide password icon for New Password -->
            <img src="open.png" id="showNewPassword" alt="Show Password" class="password-toggle" onclick="togglePasswordVisibility('newpass');" style="display: inline;">
            <br>

            <label>Re-enter New Password</label>
            <input type="password" name="re_pass" id="re_pass" placeholder="Re-enter New Password" onpaste="return false;">
            <!-- Show/hide password icon for Re-enter New Password -->
            <img src="open.png" id="showReNewPassword" alt="Show Password" class="password-toggle" onclick="togglePasswordVisibility('re_pass');" style="display: inline;">
            <br>

            <br>
            <button type="submit" name="submit">Change Password</button>
            <a href="setting.php">Add admin account?</a>
        </form>
    </div>

    <!-- JavaScript function for toggling password visibility -->
    <script>
        function togglePasswordVisibility(fieldId) {
            var passwordField = document.getElementById(fieldId);
            var showIcon = document.getElementById('show' + fieldId);

            if (passwordField.type === "password") {
                passwordField.type = "text";
                showIcon.style.display = "none";
            } else {
                passwordField.type = "password";
                showIcon.style.display = "inline";
            }
        }
    </script>
</body>
</html>

<?php 
} else {
    header('Location: ../../index.php');
}
?>
