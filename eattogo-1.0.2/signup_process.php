<?php
session_start();
include 'db_connect.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: signup.php');
    exit();
}

$first_name = trim($_POST['first_name']);
$last_name = trim($_POST['last_name']);
$email = trim($_POST['email']);
$password = $_POST['password'];
$contact_number = trim($_POST['contact_number']);
$special_status = trim($_POST['special_status']);
$year = trim($_POST['year']);
$month = trim($_POST['month']);
$day = trim($_POST['day']);

$birthday = $year . "-" . $month . "-" . $day;

$stmt = $conn->prepare("SELECT customer_id FROM customer WHERE email = ?");
$stmt->bind_param("s", $email);
$stmt->execute();
$stmt->store_result();
if ($stmt->num_rows > 0) {
    $_SESSION['toast'] = ['type'=>'warning','message'=>'Email already exists. Please use a different email.','duration'=>5000];
    header('Location: signup.php');
    exit();
}
$stmt->close();

$hash_password = password_hash($password, PASSWORD_DEFAULT);

$stmt = $conn->prepare("INSERT INTO customer (first_name, last_name, email, password, contact_number, special_status, birthday) VALUES (?, ?, ?, ?, ?, ?, ?)");
$stmt->bind_param("sssssss", $first_name, $last_name, $email, $hash_password, $contact_number, $special_status, $birthday);

if ($stmt->execute()) {
    $_SESSION['toast'] = ['type'=>'success','message'=>'Signup successful! Please login now.','duration'=>4000];
    header('Location: login.php');
} else {
    $_SESSION['toast'] = ['type'=>'error','message'=>'Error occurred. Please try again.','duration'=>5000];
    header('Location: signup.php');
}

$stmt->close();
$conn->close();
?>
