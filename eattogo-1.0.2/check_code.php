<?php
include 'db_connect.php';

$email = 'qwe12345@gmail.com';
$result = $conn->query("SELECT verification_code FROM customer WHERE email='$email'");
if($result->num_rows > 0) {
    $row = $result->fetch_assoc();
    echo 'Verification code: ' . $row['verification_code'] . PHP_EOL;
} else {
    echo 'No code found' . PHP_EOL;
}
$conn->close();
?>
