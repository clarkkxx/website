<!DOCTYPE html>
<html>
<head>
    <title>Reset Password</title>
    <link rel="stylesheet" type="text/css" href="../style.css">
    <link rel="icon" href="../icon.jpeg" type="image/x-icon">
</head>
<body>
<header id="main-header">
    <a href="indexadmin.php">
        <h2 class="logo"></h2>
    </a>
    <nav class="navigation">
        <a href="../indexadmin.php">Home</a> 
        <a href="../login.php">Log In</a>
    </nav>
</header>
<div class="changepass">
    <form id="container" action="" method="post">
        <h2>Change Password</h2>
        <?php 
        // Include database connection
        include_once('db.php');
        
        // Check if the form was submitted
        if (isset($_POST['change'])) {
            $email = $_POST['email'];
            $password = $_POST['password'];
            $re_pass = $_POST['re_pass'];
            if ($password == $re_pass) {
                // Hashing the password
                $hashed_password = password_hash($password, PASSWORD_DEFAULT);
                // Updating the hashed password in the database
                $reset_pwd = mysqli_query($conn, "UPDATE admin SET password='$hashed_password' WHERE email='$email'");
                if ($reset_pwd) {
                    $msg = 'Your password updated successfully';
                    // Displaying success message and redirecting
                    echo '<p class="success">' . $msg . '</p>';
                    echo '<script>window.onload = function() { alert("Your password updated successfully"); window.location.href = "/res/admin/login.php"; }</script>';
                } else {
                    echo '<p class="error">Error updating password</p>';
                }
            } else {
                echo '<p class="error">Passwords must match.</p>';
            }
        }

        // Check if the reset password link is clicked
        if (isset($_GET['secret'])) {
            $email = base64_decode($_GET['secret']);
            $check_details = mysqli_query($conn, "SELECT email FROM admin WHERE email='$email'");
            $res = mysqli_num_rows($check_details);
            if ($res > 0) { ?>
                                    <!-- Display the form for changing password -->
                    <!-- Display the form for changing password -->
                    <input type="hidden" name="email" value="<?php echo $email; ?>">
                    <label>New Password</label>
                    <input type="password" name="password" placeholder="New Password" id="newPasswordField">
                    <img src="open.png" id="showNewPassword" onclick="togglePasswordVisibility('newPasswordField', 'showNewPassword', 'hideNewPassword')" alt="Show Password" style="width: 20px; float: right; margin-right:10px; position:relative; top: -35px; right:10px; cursor:pointer;">
                    <img src="close.png" id="hideNewPassword" onclick="togglePasswordVisibility('newPasswordField', 'showNewPassword', 'hideNewPassword')" alt="Hide Password" style="display: none; width: 20px; float: right; margin-right:10px; position:relative; top: -35px; right:10px; cursor:pointer;">
                                        
                    <label>Re-enter New Password</label>
                    <input type="password" name="re_pass" placeholder="Re-enter New Password" id="rePasswordField">
                    <img src="open.png" id="showRePassword" onclick="togglePasswordVisibility('rePasswordField', 'showRePassword', 'hideRePassword')" alt="Show Password" style="width: 20px; float: right; margin-right:10px; position:relative; top: -35px; right:10px; cursor:pointer;">
                    <img src="close.png" id="hideRePassword" onclick="togglePasswordVisibility('rePasswordField', 'showRePassword', 'hideRePassword')" alt="Hide Password" style="display: none; width: 20px; float: right; margin-right:10px; position:relative; top: -35px; right:10px; cursor:pointer;"><br>
                    <br>

                <button type="submit" name="change">Change Password</button>
                <br>
            <?php 
            } else {
                echo "Invalid email address.";
            }
        }
        ?>
    </form>
</div>

<!-- JavaScript function for toggling password visibility -->
<script>
    function togglePasswordVisibility(fieldId, showId, hideId) {
        var passwordField = document.getElementById(fieldId);
        var showPassword = document.getElementById(showId);
        var hidePassword = document.getElementById(hideId);

        if (passwordField.type === "password") {
            passwordField.type = "text";
            showPassword.style.display = "none";
            hidePassword.style.display = "inline";
        } else {
            passwordField.type = "password";
            showPassword.style.display = "inline";
            hidePassword.style.display = "none";
        }
    }
</script>

</body>
</html>
