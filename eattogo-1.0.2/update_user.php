<?php
include 'db_connect.php';

$conn->query("UPDATE customer SET is_verified=1 WHERE email='helinxrait@gmail.com'");
echo 'Updated';
$conn->close();
?>
