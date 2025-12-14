<?php
// Include PHPMailer autoloader
require __DIR__ . '/../../vendor/autoload.php';
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

// Start the session
session_start();

// Include the logging script
include("logaction.php");

// Check if the user is logged in
if (isset($_SESSION['id']) && isset($_SESSION['email']) && $_SESSION['role'] === 'admin'){
    // Include the database configuration file
    include("../config/db.php");

    // Fetch admin's name from the database using admin's ID
    $admin_id = $_SESSION['id'];
    $select_admin_query = "SELECT name FROM admin WHERE id = '$admin_id'";
    $admin_result = mysqli_query($conn, $select_admin_query);

    // Check if the query was successful and admin data exists
    if ($admin_result && mysqli_num_rows($admin_result) > 0) {
        $admin_data = mysqli_fetch_assoc($admin_result);
        $admin_name = $admin_data['name'];
    } else {
        // Handle error if admin data is not found
        $admin_name = "Unknown"; // Set a default name or handle the error accordingly
    }

     // Process form submissions
     if ($_SERVER["REQUEST_METHOD"] == "POST") {
        // Check if the action is for approval or denial

            // Code for approval goes here
        } if(isset($_POST["deny"])) {
            // Get the student ID from the form
            $student_id = $_POST["student_id"];

            // Query to retrieve student information based on student ID
            $select_query = "SELECT * FROM student_info WHERE student_id = '$student_id';";
            $result = mysqli_query($conn, $select_query);

            // Check if the query was successful and student data exists
            if ($result && mysqli_num_rows($result) > 0) {
                // Fetch the student data
                $row = mysqli_fetch_assoc($result);

                // Sending email to the student using PHPMailer
                $mail = new PHPMailer(true);

                try {
                    //Server settings
                    $mail->isSMTP();
                    $mail->Host       = 'smtp.gmail.com';
                    $mail->SMTPAuth   = true;
                    $mail->Username   = 'your @ email . com ';       //Your email
                    $mail->Password   = 'app password';      // email app password
                    $mail->SMTPSecure = 'ssl';
                    $mail->Port       = 465;

                    //Recipients
                    $mail->setFrom('your @ email . com ', 'Admin');
                    $mail->addAddress($row['email'], $row['fn'] . ' ' . $row['ln']);

                    //Content
                    $mail->isHTML(true);
                    $mail->Subject = 'Your enrollment has been denied';
                    $mail->Body = "Dear {$row['fn']} {$row['ln']},<br><br>
                        We regret to inform you that your enrollment has been denied.<br><br>
                        If you have any questions or concerns, please feel free to contact us.<br><br>
                        Regards,<br>
                        Admin";

                    // Send email
                    $mail->send();
                    echo '<script>alert("Email notification sent to the student."); window.location.href = "approve.php";</script>';
                } catch (Exception $e) {
                    echo "Message could not be sent. Mailer Error: {$mail->ErrorInfo}";
                }
            } else {
                echo '<script>alert("Failed to retrieve student data");</script>';
            }
        
    }
    // Process form submissions
    if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["approve"])) {
        // Get the student ID from the form
        $student_id = $_POST["student_id"];
        
        // Query to retrieve student information based on student ID
        $select_query = "SELECT * FROM student_info WHERE student_id = '$student_id';";
        $result = mysqli_query($conn, $select_query);

        // Check if the query was successful and student data exists
        if ($result && mysqli_num_rows($result) > 0) {
            // Fetch the student data
            $row = mysqli_fetch_assoc($result);

            // Inserting into official_enrolled table   
            $insert_query = "INSERT INTO official_enrolled (lrn, fn, mn, ln, cs, mobilenum, email, gen, ny, rn, pb, resadd, schadd, bd, fathername, fatheroccu, mothername, motheroccu, ng, contactnum, admission_date, course_id, submission_time, status, image_url, gradeLevel, mfe)
            VALUES ('{$row['lrn']}', '{$row['fn']}', '{$row['mn']}', '{$row['ln']}', '{$row['cs']}', '{$row['mobilenum']}', '{$row['email']}', '{$row['gen']}', '{$row['ny']}', '{$row['rn']}', '{$row['pb']}', '{$row['resadd']}', '{$row['schadd']}', '{$row['bd']}', '{$row['fathername']}', '{$row['fatheroccu']}', '{$row['mothername']}', '{$row['motheroccu']}', '{$row['ng']}', '{$row['contactnum']}', '{$row['date']}', '{$row['course_id']}', '{$row['submission_time']}', 'Enrolled', '{$row['image_url']}', '{$row['grade_level']}','{$row['mfe']}')";
            $insert_result = mysqli_query($conn, $insert_query);

            // Check if insertion was successful
            if ($insert_result) {
                // Logging the action
                $action = "Approved and enrolled student with ID: $student_id";
                logAction($admin_id, $admin_name, $action);

                // Deleting from student_info table
                $delete_query = "DELETE FROM student_info WHERE student_id = '$student_id';";
                $delete_result = mysqli_query($conn, $delete_query);

                // Check if deletion was successful
                if ($delete_result) {
                    // Sending email to the student using PHPMailer
                    $mail = new PHPMailer(true);

                    try {
                        //Server settings
                        $mail->isSMTP();
                        $mail->Host       = 'smtp.gmail.com';
                        $mail->SMTPAuth   = true;
                        $mail->Username   = 'your @ email . com '; // your email
                        $mail->Password   = 'app password'; // your app password in email.
                        $mail->SMTPSecure = 'ssl';
                        $mail->Port       = 465;

                        //Recipients
                        $mail->setFrom('your @ email . com', 'Admin');
                        $mail->addAddress($row['email'], $row['fn'] . ' ' . $row['ln']);

                        //Content
                        $mail->isHTML(true);
                        $mail->Subject = 'Your enrollment has been approved';
                        $mail->Body = "Dear {$row['fn']} {$row['ln']},<br><br>
                We are pleased to inform you that your enrollment has been approved. Your Learner Reference Number (LRN) is: {$row['lrn']}.<br><br>
                Thank you for choosing Eclaro Academy. We look forward to your participation in our academic community.<br><br>
                As part of the enrollment process, please submit the following documents to the Registrar's Office:<br>
                <ul>
                    <li>Original Birth Certificate</li>
                    <li>Good Moral Character Certificate</li>
                    <li>Report Card from Grade 10 (for new students) or Grade 11 (for ongoing students)</li>
                </ul>
                Should you have any questions or need further assistance, please do not hesitate to contact us.<br><br>
                Thank you for your cooperation.<br><br>
                Regards,<br>
                Admin";

                        // Send email
                        $mail->send();
                        echo '<script>alert("Student Approved and Enrolled. An email has been sent to the student."); window.location.href = "approve.php";</script>';
                    } catch (Exception $e) {
                        echo "Message could not be sent. Mailer Error: {$mail->ErrorInfo}";
                    }
                } else {
                    echo '<script>alert("Failed to delete student record");</script>';
                }
            } else {
                echo '<script>alert("Failed to enroll student");</script>';
            }
        } else {
            echo '<script>alert("Failed to retrieve student data");</script>';
        }
    } elseif ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["deny"])) {
        // Deny action
        $student_id = $_POST["student_id"];
        
        // Delete student record from the database
        $delete_query = "DELETE FROM student_info WHERE student_id = '$student_id';";
        $delete_result = mysqli_query($conn, $delete_query);

        // Check if deletion was successful
        if ($delete_result) {
            // Logging the action
            $action = "Denied student with Name: $ln, $fn, $mn";
            logAction($admin_id, $admin_name, $action);

            echo '<script>alert("Student record denied and deleted"); window.location.href = ". ./indexadmin.php";</script>';
        } else {
            echo '<script>alert("Failed to delete student record");</script>';
        }
    }

    // Fetch and display student records
    $select_query = "SELECT si.student_id, si.*, courses.course_name
                    FROM student_info si
                    INNER JOIN courses ON si.course_id = courses.course_id";

    // If strand filter is selected, modify the query accordingly
    if (isset($_GET['fetchval']) && $_GET['fetchval'] != '0') {
        $strandFilter = $_GET['fetchval'];
        $select_query .= " WHERE si.course_id = $strandFilter";
    }

    $result = mysqli_query($conn, $select_query);

    // Check if the query is successful
    if (!$result) {
        die("Query failed: " . mysqli_error($conn));
    }
} else {
    // Redirect to login page if user is not logged in
    header("Location: ../index.html");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Approve Students</title>
    <link rel="stylesheet" href="../style.css" type="text/css">
    <link rel="icon" href="../icon.jpeg" type="image/x-icon">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.3.1/dist/css/bootstrap.min.css"
        integrity="sha384-ggOyR0iXCbMQv3Xipma34MD+dH/1fQ784/j6cY/iJTQUOhcWr7x9JvoRxT2MZw1T" crossorigin="anonymous">
</head>

<body>
    <header id="main-header">
        <a href="../indexadmin.php">
            <h2 class="logo"></h2>
        </a>
        <nav class="navigation">
            <a href="../indexadmin.php">Home</a>
            <a href="../dashboard.php">Dashboard</a>
            <a href="../config/setting.php">Setting</a>
            <a href="logout.php">Log Out</a>
        </nav>
    </header>
    <div class="container">
        <div class="row">
            <div class="col">
                <div class="card">
                    <div class="card-header">
                        <h2 class="display-6 text-center">Admit Students</h2>
                    </div>
                    <div class="card-body" id="serge">
                        <div class="filtera">
                            <p>Filter by:</p>
                            <form method="GET" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>">
                                <select class="form-select" id="fetchval" name="fetchval">
                                    <option value="0" selected disabled>Select Strand</option>
                                    <option value="1">Science, Technology, Engineering and Mathematics</option>
                                    <option value="2">Humanities and Social Science</option>
                                    <option value="3">General Academic Strand</option>
                                    <option value="4">Accountancy, Business and Management</option>
                                    <option value="5">Information Communication and Technology</option>
                                    <option value="6">Home Economics</option>
                                </select>
                                <input type="submit" value="Apply">
                            </form>
                        </div>

                        <table class="table table-bordered">
                            <thead>
                                <tr class="bg-dark text-white">
                                    <th>Submission Time</th>
                                    <th>LRN</th>
                                    <th>ID</th>
                                    <th>Full Name</th>
                                    <th>First Name</th>
                                    <th>Middle Name</th>
                                    <th>Last Name</th>
                                    <th>Civil Status</th>
                                    <th>Mobile Number</th>
                                    <th>Email</th>
                                    <th>Grade Level</th>
                                    <th>Gender</th>
                                    <th>Nationality</th>
                                    <th>Religion</th>
                                    <th>Place of Birth</th>
                                    <th>Residence Address</th>
                                    <th>Last School Address</th>
                                    <th>Birth Date</th>
                                    <th>Father Name</th>
                                    <th>Father Occupation</th>
                                    <th>Mother Name</th>
                                    <th>Mother Occupation</th>
                                    <th>Guardian Name</th>
                                    <th>Guardian Contact Number</th>
                                    <th>Admission Date</th>
                                    <th>Strand</th>
                                    <th>Image</th>
                                    <td>Preferred Modality</td>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                // Display the fetched data in table rows
                                if ($result && mysqli_num_rows($result) > 0) {
                                    // Loop through the query result
                                    while ($row = mysqli_fetch_assoc($result)) {
                                        echo '<tr>
                                            <td>' . $row['submission_time'] . '</td>
                                            <td>' . $row['lrn'] . '</td>
                                            <td>' . $row['student_id'] . '</td>
                                            <td>' . $row['ln'] . ', ' . $row['fn'] . ' ' . $row['mn'] . '</td>
                                            <td>' . $row['fn'] . '</td>
                                            <td>' . $row['mn'] . '</td>
                                            <td>' . $row['ln'] . '</td>
                                            <td>' . $row['cs'] . '</td>
                                            <td>' . $row['mobilenum'] . '</td>
                                            <td>' . $row['email'] . '</td>
                                            <td> ' . $row['grade_level'] . '</td>
                                            <td>' . $row['gen'] . '</td>
                                            <td>' . $row['ny'] . '</td>
                                            <td>' . $row['rn'] . '</td>
                                            <td>' . $row['pb'] . '</td>
                                            <td>' . $row['resadd'] . '</td>
                                            <td>' . $row['schadd'] . '</td>
                                            <td>' . $row['bd'] . '</td>
                                            <td>' . $row['fathername'] . '</td>
                                            <td>' . $row['fatheroccu'] . '</td>
                                            <td>' . $row['mothername'] . '</td>
                                            <td>' . $row['motheroccu'] . '</td>
                                            <td>' . $row['ng'] . '</td>
                                            <td>' . $row['contactnum'] . '</td>
                                            <td>' . $row['date'] . '</td>
                                            <td>' . $row['course_name'] . '</td>
                                            <td><img width="100px" src="../uploads/' . $row['image_url'] . '"></td>
                                            <td>' . $row['mfe'] . '</td>
                                            <td>
                                                <form id="approve" action="approve.php" method="post" class="approve">
                                                    <input type="hidden" name="student_id" value="' . $row["student_id"] . '"/>  
                                                    <input type="submit" name="approve" value="Admit" class="btn-approve" />
                                                    <input type="submit" name="deny" value="Deny" class="btn-deny" />
                                                </form>
                                            </td>
                                        </tr>';
                                    }
                                } else {
                                    echo '<tr><td colspan="26">No records found</td></tr>';
                                }

                                // Free the query result and close the database connection
                                mysqli_free_result($result);
                                mysqli_close($conn);
                                ?>
                            </tbody>
                        </table>

                    </div>
                </div>
            </div>
        </div>
    </div>
</body>

</html>
