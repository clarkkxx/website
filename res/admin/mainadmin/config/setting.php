<?php 
session_start();

include ('db.php');

if (isset($_SESSION['id']) && isset($_SESSION['email']) && $_SESSION['role'] === 'main admin'){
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

?>

<!DOCTYPE html>
<html>
<head>
    <title>Settings</title>
    <link rel="stylesheet" type="text/css" href="../style.css">
    <link rel="icon" href="icon.jpeg" type="image/x-icon">
    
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
<div class="addacc">
    <!-- Form to add a new admin account -->
    <form id="container" action="../signup-check.php" method="post">
        <h2>ADD AN ADMIN ACCOUNT</h2>
        <!-- Display error message if present -->
        <?php if (isset($_GET['error'])) { ?>
            <p class="error"><?php echo $_GET['error']; ?></p>
        <?php } ?>

        <!-- Display success message if present -->
        <?php if (isset($_GET['success'])) { ?>
            <p class="success"><?php echo $_GET['success']; ?></p>
        <?php } ?>

        <!-- Input field for full name -->
        <label>Full Name</label>
        <input type="text" name="name" placeholder="Name" required><br>

        <!-- Input field for email -->
        <label>Email</label>
        <input type="email" name="email" placeholder="Email" required onpaste="return false;"><br>

        <!-- Input field for password -->
        <label>Password</label>
        <input type="password" name="password" id="passwordField" placeholder="Password" onpaste="return false;" required><br>
        <!-- Toggle password visibility -->
        <img src="open.png" id="showPassword" onclick="togglePasswordVisibility('passwordField', 'showPassword', 'hidePassword')" alt="Show Password" style="width: 20px; float: right; margin-right:10px; position:relative; top: -55px; right:15px; cursor:pointer;">
        <img src="close.png" id="hidePassword" onclick="togglePasswordVisibility('passwordField', 'showPassword', 'hidePassword')" alt="Hide Password" style="display: none; width: 20px; float: right; margin-right:10px; position:relative; top: -55px; right:15px; cursor:pointer;">
        <br>

        <!-- Input field to re-enter password -->
        <label>Re-enter Password</label>
        <input type="password" name="re_password" id="rePasswordField" placeholder="Re-enter Password" onpaste="return false;" required><br>
        <!-- Toggle password visibility -->
        <img src="open.png" id="showRePassword" onclick="togglePasswordVisibility('rePasswordField', 'showRePassword', 'hideRePassword')" alt="Show Password" style="width: 20px; float: right; margin-right:10px; position:relative; top: -55px; right:15px; cursor:pointer;">
        <img src="close.png" id="hideRePassword" onclick="togglePasswordVisibility('rePasswordField', 'showRePassword', 'hideRePassword')" alt="Hide Password" style="display: none; width: 20px; float: right; margin-right:10px; position:relative; top: -55px; right:15px; cursor:pointer;">
        <br>
        
        <!-- Input field to re-enter password -->
        <label>Role</label>
        <select name="role" id="role" required>
            <option value="" disabled>-Select-</option>
            <option value="admin">Admin</option>
            <option value="main admin">Main admin</option>
        </select><br>
        <br><br><br>

        <!-- Button to submit the form -->
        <button type="submit">Add</button>
        
        <!-- Link to change password -->
        <a href="change-p.php">Change Password?</a>
    </form>
    <br>
    <br>
    <br>
</div>

</body>
</html>

<?php 
} else {
    // Redirect to the login page if the user is not logged in
    header("Location: ../../index.php");
    exit();
}
?>
