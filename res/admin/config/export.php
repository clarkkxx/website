<?php 
session_start();
if (isset($_SESSION['id']) && isset($_SESSION['email']) && $_SESSION['role'] === 'admin'){
if (isset($_GET['action']) && $_GET['action'] === 'export') {
    // Set the flag in the session to allow download
    $_SESSION['allow_download'] = true;
} else { 
    // If action is not export, redirect to the index page
    header('Location: ../../index.html');
    exit();
}

// Start buffering to capture HTML output
ob_start();

// Include database connection file
include('db.php');

// Database connection parameters
$sname = "localhost"; // Server name (usually "localhost")
$username = "root"; // Database username
$password = ""; // Database password (if any)
$db_name = "enrollment"; // Database name

// Open a new connection to the MySQL server
$conn = mysqli_connect($sname, $username, $password, $db_name);

// Check if the connection is successful
if (!$conn) {
    echo "Connection failed!"; // Output an error message if connection fails
    exit(); // Exit the script if connection fails
}

// Construct the SQL query with filters
$sql = "SELECT oe.student_id, oe.lrn, oe.ln, oe.fn, oe.mn, oe.cs, oe.mobilenum, oe.email, 
                oe.gen, oe.gradeLevel, oe.ny, oe.rn, oe.pb, oe.resadd, oe.bd, 
                oe.fathername, oe.fatheroccu, oe.mothername, oe.motheroccu, oe.ng, 
                oe.contactnum, oe.admission_date, c.course_name, oe.submission_time, oe.status, oe.schadd, oe.image_url
        FROM official_enrolled oe 
        INNER JOIN courses c ON c.course_id = oe.course_id";

// Apply search filter
if (isset($_GET['search'])) {
    $filter = $_GET['search'];
    $sql .= " WHERE CONCAT(oe.lrn, oe.email, oe.fn, oe.mn, oe.ln, c.course_name) LIKE '%$filter%' ";
}

// If strand filter is selected, modify the query accordingly
if(isset($_GET['fetchval'])){
    $strandFilter = $_GET['fetchval'];
    $sql .= " AND c.course_id = $strandFilter";
}
// If sex filter is selected, modify the query accordingly
if(isset($_GET['sexFilter'])){
    $sexFilter = $_GET['sexFilter'];
    // Add condition to filter by sex
    $sql .= " AND oe.gen = '$sexFilter'";
}
// If grade level filter is selected, modify the query accordingly
if(isset($_GET['gradeLevelFilter'])){
    $gradeLevelFilter = $_GET['gradeLevelFilter'];
    // Add condition to filter by grade level
    $sql .= " AND oe.gradeLevel = '$gradeLevelFilter'";
}

$result = mysqli_query($conn, $sql); // Execute the query

// Check if query execution was successful
if (!$result) {
    die('Error: ' . mysqli_error($conn)); // Use mysqli_error($conn)
}

// Create HTML table headers
$html = "<table>
<thead>
    <tr>
        <th>Student Id</th>
        <th>LRN</th>
        <th>Last Name</th>
        <th>First Name</th>
        <th>Middle Name</th>
        <th>Civil Status</th>
        <th>Mobile Number</th>
        <th>Email</th>
        <th>Sex</th>
        <th>Grade Levels</th>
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
        <th>Course Name</th>
        <th>Submission Time</th>
        <th>Status</th>
        <th>School Address</th>
        <th>Image</th>
    </tr>
</thead>
<tbody>";

// Add a row specifying the formatting instructions
$html .= "<tr><td colspan='26'>Make the birth date and admission date value specific to date, the submission time to time, and LRN to numbers with 2 decimals to the right.</td></tr>";

// Fetch and display data rows
while ($row = mysqli_fetch_assoc($result)) { // Use mysqli_fetch_assoc() instead of $result->fetch_assoc()
    $html .= "<tr>";
    // Iterate through each column in the row
    foreach ($row as $key => $value) {
        // Escape special characters to prevent XSS attacks
        $value = htmlspecialchars($value);
        // Check if the column is "course_name"
        if ($key === 'course_name') {
            // Display only the course name
            $html .= "<td>" . $value . "</td>";
        } else {
            // For other columns, display as usual
            $html .= "<td>" . $value . "</td>";
        }
    }
    $html .= "</tr>";
}

$html .= "</tbody></table>";

// Output the HTML table
echo $html;

// End buffering and capture output
$table_content = ob_get_clean();

// Content type header for Excel file
header("Content-Type: application/vnd.ms-excel");
// Add Content-Disposition header to force download
header("Content-Disposition: attachment; filename=official_enrolled.xls");

// Output Excel file
echo "<html><body>" . $table_content . "</body></html>";

// Stop further execution
exit();
}else{
    header("Location: ../../index.html");
    exit();
}
