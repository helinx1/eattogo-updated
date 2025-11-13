<?php
include 'db_connect.php';

$sql = "ALTER TABLE customer ADD COLUMN verification_code VARCHAR(6) DEFAULT NULL";
if($conn->query($sql) === TRUE) {
    echo "Column verification_code added successfully";
} else {
    echo "Error adding column: " . $conn->error;
}
$conn->close();
?>
