<?php
session_start();
include 'db_connect.php';

// Only accept POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: login.php');
    exit();
}

$email = trim($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';

if ($email === '' || $password === '') {
    $_SESSION['toast'] = ['type'=>'warning','message'=>'Please enter email and password.','duration'=>5000];
    header('Location: login.php');
    exit();
}

// Select user by email
$stmt = $conn->prepare("SELECT customer_id, first_name, last_name, password, special_status, birthday FROM customer WHERE email = ?");
if (!$stmt) {
    $_SESSION['toast'] = ['type'=>'error','message'=>'Server error. Please try again later.','duration'=>5000];
    header('Location: login.php');
    exit();
}
$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();

// Email not found
if ($result->num_rows === 0) {
    $_SESSION['toast'] = ['type'=>'error','message'=>'This account does not exist yet.','duration'=>5000];
    header('Location: login.php');
    exit();
}

$row = $result->fetch_assoc();

// Check password
if (!password_verify($password, $row['password'])) {
    $_SESSION['toast'] = ['type'=>'error','message'=>'Incorrect password.','duration'=>5000];
    header('Location: login.php');
    exit();
}

// Successful login
session_regenerate_id(true);
$_SESSION['customer_id'] = $row['customer_id'];
$_SESSION['customer_name'] = $row['first_name'] . ' ' . $row['last_name'];
$_SESSION['special_status'] = $row['special_status'];
$_SESSION['birthday'] = $row['birthday'];

$_SESSION['toast'] = ['type'=>'success','message'=>'Login successful!','duration'=>3000];
header('Location: home.php');
exit();
?>
