<?php
session_start();
ob_start(); // Prevent header issues

// Check if restaurant ID exists in URL
if (!isset($_GET['id'])) {
    header("Location: home.php");
    exit();
}

$restaurant_id = (int) $_GET['id'];

// If not logged in, set a toast message and redirect to login
if (!isset($_SESSION['customer_id'])) {
    $_SESSION['toast'] = ['type'=>'warning','message'=>'Please login first to make a reservation.','duration'=>5000];
    header('Location: login.php');
    exit();
}

// Save chosen restaurant in session
$_SESSION['restaurant_id'] = $restaurant_id;

// Redirect to reservation page
header("Location: reservation.php");
exit();
?>
