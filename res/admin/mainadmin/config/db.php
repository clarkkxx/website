<?php

// Database connection parameters
$sname= "localhost"; // Server name (usually "localhost")
$unmae= "root"; // Database username
$password = ""; // Database password (if any)
$db_name = "enrollment"; // Database name

// Open a new connection to the MySQL server
$mysqli = mysqli_connect($sname, $unmae, $password, $db_name); // Establishing connection
$conn   = mysqli_connect($sname, $unmae, $password, $db_name); // Establishing another connection (optional)

// Check if the connections are successful
if (!$mysqli) {
    echo "Connection failed!"; // Output an error message if connection fails
}
if (!$conn) {
    echo "Connection failed!"; // Output an error message if connection fails
}
