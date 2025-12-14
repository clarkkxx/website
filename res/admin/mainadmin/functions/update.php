<?php
// Start the session to check if the user is logged in
session_start();

// Check if the user is logged in
if (isset($_SESSION['id']) && isset($_SESSION['email']) && $_SESSION['role'] === 'main admin') {
    // If user is not logged in, redirect to the login page
 

// Database connection parameters
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "enrollment";

// Create connection
$mysqli = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($mysqli->connect_error) {
    die("Connection failed: " . $mysqli->connect_error);
}

// Function to escape special characters in the form data
function escape($mysqli, $data) {
    return $mysqli->real_escape_string($data);
}

// Check if the form for updating data has been submitted
if (isset($_POST['update'])) {
    // Escape form data
    $student_id = escape($mysqli, $_POST['student_id']);
    $lrn = escape($mysqli, $_POST['lrn']);
    $ln = escape($mysqli, $_POST['ln']);
    $fn = escape($mysqli, $_POST['fn']);
    $mn = escape($mysqli, $_POST['mn']);
    $cs = escape($mysqli, $_POST['cs']);
    $mobilenum = escape($mysqli, $_POST['mobilenum']);
    $email = escape($mysqli, $_POST['email']);
    $gen = escape($mysqli, $_POST['gen']);
    $ny = escape($mysqli, $_POST['ny']);
    $rn = escape($mysqli, $_POST['rn']);
    $pb = escape($mysqli, $_POST['pb']);
    $bd = escape($mysqli, $_POST['bd']);
    $fathername = escape($mysqli, $_POST['fathername']);
    $fatheroccu = escape($mysqli, $_POST['fatheroccu']);
    $mothername = escape($mysqli, $_POST['mothername']);
    $motheroccu = escape($mysqli, $_POST['motheroccu']);
    $ng = escape($mysqli, $_POST['ng']);
    $contactnum = escape($mysqli, $_POST['contactnum']);
    $resadd = escape($mysqli, $_POST['resadd']);
    $schadd = escape($mysqli, $_POST['schadd']);
    $gradeLevel = escape($mysqli, $_POST['gradeLevel']);
    $mfe = escape($mysqli, $_POST['mfe']);

    // Check for empty fields
    $required_fields = array($lrn, $mfe, $ln, $fn, $cs, $mobilenum, $email, $gen, $ny, $rn, $pb, $bd, $fathername, $fatheroccu, $mothername, $motheroccu, $ng, $contactnum);
    if (in_array('', $required_fields)) {
        $errors[] = "Please fill in all required fields.";
    }

    // Process uploaded image if available
    if (isset($_FILES['pic'])) {
        $img_name = $_FILES['pic']['name'];
        $img_size = $_FILES['pic']['size'];
        $img_tmp = $_FILES['pic']['tmp_name'];
        $img_error = $_FILES['pic']['error'];

        if ($img_error === 0) {
            $img_ext = strtolower(pathinfo($img_name, PATHINFO_EXTENSION));
            $allowed_extensions = array("jpg", "jpeg", "png");

            if (in_array($img_ext, $allowed_extensions)) {
                $new_img_name = uniqid("IMG-", true) . '.' . $img_ext;
                $img_upload_path = '../../uploads/' . $new_img_name;

                if (move_uploaded_file($img_tmp, $img_upload_path)) {
                    // File uploaded successfully
                } else {
                    $errors[] = "Failed to upload image.";
                }
            } else {
                $errors[] = "You can't upload files of this type.";
            }
        }
    }

    // If there are no errors, proceed with updating data in the database
    if (empty($errors)) {
        // Get admin name from database based on admin ID
        $admin_id = $_SESSION['id'];
        $admin_name_query = "SELECT name FROM admin WHERE id = '$admin_id'";
        $admin_name_result = $mysqli->query($admin_name_query);

        if ($admin_name_result->num_rows > 0) {
            $admin_row = $admin_name_result->fetch_assoc();
            $admin_name = $admin_row['name'];

            // Construct and execute SQL query to update student data
            $sql = "UPDATE official_enrolled SET 
                    ln = '$ln', 
                    fn = '$fn', 
                    mn = '$mn', 
                    bd = '$bd', 
                    gen = '$gen', 
                    cs = '$cs', 
                    pb = '$pb', 
                    ny = '$ny', 
                    rn = '$rn', 
                    mobilenum = '$mobilenum', 
                    email = '$email', 
                    resadd = '$resadd', 
                    schadd = '$schadd', 
                    fathername = '$fathername', 
                    fatheroccu = '$fatheroccu', 
                    mothername = '$mothername', 
                    motheroccu = '$motheroccu', 
                    ng = '$ng', 
                    mfe = '$mfe', 
                    gradeLevel = '$gradeLevel', 
                    contactnum = '$contactnum'";

            // Include image URL in the SQL query if an image was uploaded
            if (isset($new_img_name)) {
                $sql .= ", image_url = '$new_img_name'";
            }

            $sql .= " WHERE student_id = '$student_id'";

            // Execute SQL query
            if ($mysqli->query($sql) === TRUE) {
                // Log the admin action
                $action = "Updated student record with ID: $student_id";
                $log_sql = "INSERT INTO admin_logs (admin_id, admin_name, action) VALUES (?, ?, ?)";
                $log_stmt = $mysqli->prepare($log_sql);
                $log_stmt->bind_param("iss", $admin_id, $admin_name, $action);
                $log_stmt->execute();

                // Success message
                echo "<script>alert('Data Updated Successfully'); window.location.href = '../indexadmin.php';</script>";
            } else {
                // Error message
                echo "Error updating data: " . $mysqli->error;
            }
        } else {
            // Error getting admin name
            $errors[] = "Error retrieving admin information.";
        }
    } else {
        // Output errors
        foreach ($errors as $error) {
            echo $error . "<br>";
        }
    }
}

// Close the database connection
$mysqli->close();
?>
<?php
  } else{ header("Location: ../../../index.html");
   exit();
}
?>
