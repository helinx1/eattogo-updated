<?php
include 'db_connect.php';

// Add status column to reservation table
$sql1 = "ALTER TABLE reservation ADD COLUMN status ENUM('pending', 'confirmed', 'cancelled') DEFAULT 'pending'";

if ($conn->query($sql1) === TRUE) {
    echo "Reservation table altered successfully - added status column\n";
} else {
    echo "Error altering reservation table: " . $conn->error . "\n";
}

// Add description and cuisine_type columns to restaurant table
$sql2 = "ALTER TABLE restaurant ADD COLUMN description TEXT DEFAULT NULL, ADD COLUMN cuisine_type VARCHAR(100) DEFAULT NULL";

if ($conn->query($sql2) === TRUE) {
    echo "Restaurant table altered successfully - added description and cuisine_type columns\n";
} else {
    echo "Error altering restaurant table: " . $conn->error . "\n";
}

$conn->close();
?>
