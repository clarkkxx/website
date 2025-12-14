<?php 
session_start();
include "../config/db.php";

if(isset($_SESSION['id'])) {
    // Update admin status to offline and last online timestamp
    $updateStatusSql = "UPDATE admin SET status = 'Offline', last_online = NOW() WHERE id = ?";
    $updateStatusStmt = $conn->prepare($updateStatusSql);
    $updateStatusStmt->bind_param("i", $_SESSION['id']);
    $updateStatusStmt->execute();
}

session_unset();
session_destroy();

header("Location: ../../index.html");
?>
