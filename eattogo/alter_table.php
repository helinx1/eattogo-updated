<?php
include 'db_connect.php';

$sql = "ALTER TABLE customer ADD COLUMN verification_code VARCHAR(6) DEFAULT NULL, ADD COLUMN is_verified TINYINT(1) DEFAULT 0";

if ($conn->query($sql) === TRUE) {
    echo "Table altered successfully";
} else {
    echo "Error altering table: " . $conn->error;
}

$conn->close();
?>
