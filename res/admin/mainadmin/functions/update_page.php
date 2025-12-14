<?php
// Start the session
session_start();

// Check if the user is logged in
if (isset($_SESSION['id']) && isset($_SESSION['email']) && $_SESSION['role'] === 'main admin'){
    // Database connection parameters
    $sname= "localhost"; // Server name (usually "localhost")
    $uname= "root"; // Database username
    $password = ""; // Database password (if any)
    $db_name = "enrollment"; // Database name

    // Open a new connection to the MySQL server
    $mysqli = mysqli_connect($sname, $uname, $password, $db_name);

    // Check if the connection is successful
    if (!$mysqli) {
        die("Connection failed: " . mysqli_connect_error()); // Die if connection fails
    }

    // Initialize variables
    $lrn = $ln = $fn = $mn = $cs = $mobilenum = $email = $gen = $ny = $rn = $pb = $resadd = $bd = $fathername = $fatheroccu = $mothername = $motheroccu = $ng = $contactnum = $schadd = $image_url= $mfe = '';

    // Get id from URL parameter
    if (isset($_GET['id'])) {
        $student_id = $_GET['id'];
    } else {
        die("Student ID not provided");
    }

    // Select data associated with this particular id
    $query = "SELECT * FROM official_enrolled WHERE student_id = ?";
    $stmt = mysqli_prepare($mysqli, $query);
    mysqli_stmt_bind_param($stmt, "i", $student_id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    if (!$result) {
        die("Error: " . mysqli_error($mysqli));
    } else {
        // Fetch the next row of a result set as an associative array
        $resultData = mysqli_fetch_assoc($result);

        // Assign fetched data to variables
        extract($resultData);
    }
?>
<!DOCTYPE html>
<html>
<head>    
    <title>Edit Data</title>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.3.1/dist/css/bootstrap.min.css" integrity="sha384-ggOyR0iXCbMQv3Xipma34MD+dH/1fQ784/j6cY/iJTQUOhcWr7x9JvoRxT2MZw1T" crossorigin="anonymous">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="../style.css" />
    <!-- Favicon -->
    <link rel="icon" href="../icon.jpeg" type="image/x-icon">
</head>
<body>
<header id="main-header">
    <a href="indexadmin.php">
        <h2 class="logo"></h2>
    </a>
    <nav class="navigation">
        <a href="../indexadmin.php">Home</a> 
        <a href="dashboard.php">Dashboard</a>
        <a href="config/setting.php">Setting</a>
        <a href="logout.php">Log Out</a>
    </nav>
</header>
<div class="containeru">
    <h1>Edit Data</h1>
    <div class="edit">
        <!-- Edit Form -->
        <form name="update" method="post" action="update.php" enctype="multipart/form-data">
            <table border="0">
                <tr> 
                    <td>1x1</td>
                    <td><img width="100px" src="../../uploads/<?php echo $image_url; ?>">
                    <img id="preview" src="#" style="width:200px; height: 150px;">
                    <input type="file" name="pic" id="pic" onchange="previewImage()" value="<?php echo $file_name;?>" ></td>
                </tr>    

                <tr> 
                    <td>LRN</td>
                    <td><input type="text" name="lrn" value="<?php echo $lrn; ?>"></td>
                </tr>
                <tr> 
                    <td>Last Name</td>
                    <td><input type="text" name="ln" value="<?php echo $ln; ?>"></td>
                </tr>
                <tr> 
                    <td>First Name</td>
                    <td><input type="text" name="fn" value="<?php echo $fn; ?>"></td>
                </tr>
                <tr> 
                    <td>Middle Name</td>
                    <td><input type="text" name="mn" value="<?php echo $mn; ?>"></td>
                </tr>
                <tr> 
                    <td>Civil Status</td>
                    <td><input type="text" name="cs" value="<?php echo $cs; ?>"></td>
                </tr>
                <tr> 
                    <td>Mobile Number</td>
                    <td><input type="text" name="mobilenum" value="<?php echo $mobilenum; ?>"></td>
                </tr>
                <tr> 
                    <td>Email</td>
                    <td><input type="text" name="email" value="<?php echo $email; ?>"></td>
                </tr>
                <tr> 
                    <td>Grade Level</td>
                    <td><input type="text" name="gradeLevel" value="<?php echo $gradeLevel; ?>"></td>
                </tr>
                <tr> 
                    <td>Sex</td>
                    <td><input type="text" name="gen" value="<?php echo $gen; ?>"></td>
                </tr>
                <tr> 
                    <td>Nationality</td>
                    <td><input type="text" name="ny" value="<?php echo $ny; ?>"></td>
                </tr>
                <tr> 
                    <td>Religion</td>
                    <td><input type="text" name="rn" value="<?php echo $rn; ?>"></td>
                </tr>
                <tr> 
                    <td>Place of Birth</td>
                    <td><input type="text" name="pb" value="<?php echo $pb; ?>"></td>
                </tr>
                <tr> 
                    <td>Residence Address</td>
                    <td><input type="text" name="resadd" value="<?php echo $resadd; ?>"></td>
                </tr>
                <tr> 
                    <td>Birth Date</td>
                    <td><input type="text" name="bd" value="<?php echo $bd; ?>"></td>
                </tr>
                <tr> 
                    <td>Father's Name</td>
                    <td><input type="text" name="fathername" value="<?php echo $fathername; ?>"></td>
                </tr>
                <tr> 
                    <td>Father's Occupation</td>
                    <td><input type="text" name="fatheroccu" value="<?php echo $fatheroccu; ?>"></td>
                </tr>
                <tr> 
                    <td>Mother Name</td>
                    <td><input type="text" name="mothername" value="<?php echo $mothername; ?>"></td>
                </tr>
                <tr> 
                    <td>Mother Occupation</td>
                    <td><input type="text" name="motheroccu" value="<?php echo $motheroccu; ?>"></td>
                </tr>
                <tr> 
                    <td>Guardian Name</td>
                    <td><input type="text" name="ng" value="<?php echo $ng; ?>"></td>
                </tr>
                <tr> 
                    <td>Guardian Contact Number</td>
                    <td><input type="text" name="contactnum" value="<?php echo $contactnum; ?>"></td>
                </tr>
                <tr> 
                    <td>Preferred Modality</td>
                    <td> <select name="mfe" id="mfe" required>
                        <option value="" disabled <?php if(empty($mfe)) echo 'selected'; ?> >-Select-</option>
                        <option value="PURE ONLINE" <?php if($mfe === 'PURE ONLINE') echo 'selected'; ?>>PURE ONLINE</option>
                        <option value="BLENDED LEARNING" <?php if($mfe === 'BLENDED LEARNING') echo 'selected'; ?>>BLENDED LEARNING</option>
                        <option value="MODULAR" <?php if($mfe === 'MODULAR') echo 'selected'; ?>>MODULAR</option>
                    </select>

                </tr>
                <tr> 
                    <td>School Address</td>
                    <td><input type="text" name="schadd" value="<?php echo $schadd; ?>"></td>
                </tr>

                <tr>
                    <!-- Hidden input field to pass student ID -->
                    <td><input type="hidden" name="student_id" value="<?php echo $student_id; ?>"></td>
                    <td><input type="submit" name="update" value="Update"></td>
                </tr>
            </table>
        </form>
    </div>
</div>
</body>
<script src="script.js"></script>
</html>
<?php
    // Close prepared statement and database connection
    mysqli_stmt_close($stmt);
    mysqli_close($mysqli);
} else {
    // Redirect to login page if user is not logged in
    header("Location: ../../index.php");
    exit();
} 
?>
