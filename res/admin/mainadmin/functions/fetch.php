<?php 
session_start();

// Check if the user is logged in
if (isset($_SESSION['id']) && isset($_SESSION['email']) && $_SESSION['role'] === 'main admin'){
    // Database configuration
    $sname = "localhost";
    $uname = "root";
    $password = "";
    $db_name = "enrollment";

    // Establish database connection
    $mysqli = mysqli_connect($sname, $uname, $password, $db_name);

    // Check if the connection is successful
    if (!$mysqli) {
        echo "Connection failed!";
    }

    // Check if a course ID is provided via POST
    if (isset($_POST['request'])) {
        $request = $_POST['request'];
        // Prepare SQL query to retrieve data based on the provided course ID
        $query = "SELECT * FROM official_enrolled oe INNER JOIN courses ON oe.course_id = courses.course_id WHERE oe.course_id = '$request'";

        // Execute the query
        $result = mysqli_query($mysqli, $query);

        // Check if the query was successful
        if ($result) {
            // Check if there are any rows returned by the query
            if (mysqli_num_rows($result) > 0) {
                echo '<thead>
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
                            <th>Gender</th>
                            <th>Nationality</th>
                            <th>Religion</th>
                            <th>Place of Birth</th>
                            <th>Residence Address</th>
                            <th>Birth Date</th>
                            <th>Father Name</th>
                            <th>Father Occupation</th>
                            <th>Mother Name</th>
                            <th>Mother Occupation</th>
                            <th>Guardian Name</th>
                            <th>Guardian Contact Number</th>
                            <th>Admission Date</th>
                            <th>Course</th>
                            <th>Image</th>
                            <th>Preferreed Modality</th>
                            <th>Status</th>
                        </tr>
                      </thead>
                      <tbody>';

                // Loop through the results and display data in table rows
                while ($row = mysqli_fetch_assoc($result)) {
                    // Generate HTML for table rows
                    echo '<tr>';
                    // Output table data
                    echo '<td>' . $row['submission_time'] . '</td>';
                    echo '<td>' . $row['lrn'] . '</td>';
                    echo '<td>' . $row['student_id'] . '</td>';
                    echo '<td>' . $row['ln'] . ', ' . $row['fn'] . ' ' . $row['mn'] . '</td>';
                    echo '<td>' . $row['fn'] . '</td>';
                    echo '<td>' . $row['mn'] . '</td>';
                    echo '<td>' . $row['ln'] . '</td>';
                    echo '<td>' . $row['cs'] . '</td>';
                    echo '<td>' . $row['mobilenum'] . '</td>';
                    echo '<td>' . $row['email'] . '</td>';
                    echo '<td>' . $row['gen'] . '</td>';
                    echo '<td>' . $row['ny'] . '</td>';
                    echo '<td>' . $row['rn'] . '</td>';
                    echo '<td>' . $row['pb'] . '</td>';
                    echo '<td>' . $row['resadd'] . '</td>';
                    echo '<td>' . $row['bd'] . '</td>';
                    echo '<td>' . $row['fathername'] . '</td>';
                    echo '<td>' . $row['fatheroccu'] . '</td>';
                    echo '<td>' . $row['mothername'] . '</td>';
                    echo '<td>' . $row['motheroccu'] . '</td>';
                    echo '<td>' . $row['ng'] . '</td>';
                    echo '<td>' . $row['contactnum'] . '</td>';
                    echo '<td>' . $row['admission_date'] . '</td>';
                    echo '<td>' . $row['course_name'] . '</td>';
                    echo '<td><img width="100px" src="./uploads/' . $row['image_url'] . '"></td>';
                    echo '<td>' . $row['mfe'] . '</td>';
                    echo '<td>' . $row['status'] . '</td>';
                    echo '</tr>';
                }

                echo '</tbody>'; // Close the tbody tag
            } else {
                // If no rows are returned by the query
                echo '<tr><td colspan="28">No records found.</td></tr>';
            }
        } else {
            // If the query fails, display an error message
            echo "Query failed: " . mysqli_error($mysqli);
        }
    }

    // Close the database connection
    mysqli_close($mysqli);
} else {
    // Redirect unauthorized users to the login page
    header("Location: ../index.php");
    exit();
}
?>
