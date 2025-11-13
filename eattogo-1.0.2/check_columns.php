<?php
include 'db_connect.php';

$tables = ['customer', 'restaurant', 'reservation', 'orders', 'payment'];

foreach ($tables as $table) {
    $result = $conn->query("DESCRIBE $table");
    if($result) {
        echo "$table table columns:\n";
        while($row = $result->fetch_assoc()) {
            echo $row['Field'] . " - " . $row['Type'] . "\n";
        }
        echo "\n";
    } else {
        echo "Error describing $table: " . $conn->error . "\n\n";
    }
}
$conn->close();
?>
