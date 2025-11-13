<?php
include 'db_connect.php';

$email = 'helinxrait@gmail.com'; // Change to the email you want to check
$result = $conn->query("SELECT customer_id, is_verified, verification_code FROM customer WHERE email='$email'");
if($result->num_rows > 0) {
    $row = $result->fetch_assoc();
    echo 'User exists: customer_id=' . $row['customer_id'] . ', is_verified=' . $row['is_verified'] . ', verification_code=' . $row['verification_code'] . PHP_EOL;
} else {
    echo 'User does not exist' . PHP_EOL;
}
$conn->close();
?>
