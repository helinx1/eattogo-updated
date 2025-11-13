<?php
session_start();
if (!isset($_SESSION['customer_id'])) {
  header("Location: login.php");
  exit();
}

include 'db_connect.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['reservation_id'])) {
  $reservation_id = intval($_POST['reservation_id']);
  $customer_id = $_SESSION['customer_id'];

  // Verify the reservation belongs to the user and is not already cancelled
  $stmt = $conn->prepare("SELECT status FROM reservation WHERE reservation_id = ? AND customer_id = ?");
  $stmt->bind_param("ii", $reservation_id, $customer_id);
  $stmt->execute();
  $result = $stmt->get_result();

  if ($result->num_rows > 0) {
    $reservation = $result->fetch_assoc();
    if ($reservation['status'] !== 'cancelled') {
      // Update status to cancelled
      $stmt = $conn->prepare("UPDATE reservation SET status = 'cancelled' WHERE reservation_id = ?");
      $stmt->bind_param("i", $reservation_id);
      $stmt->execute();
      $stmt->close();

      $_SESSION['toast'] = ['type'=>'success','message'=>'Reservation cancelled successfully.','duration'=>4000];
    } else {
      $_SESSION['toast'] = ['type'=>'warning','message'=>'Reservation is already cancelled.','duration'=>4000];
    }
  } else {
    $_SESSION['toast'] = ['type'=>'error','message'=>'Reservation not found.','duration'=>5000];
  }

  header("Location: my_reservations.php");
  exit();
} else {
  header("Location: my_reservations.php");
  exit();
}

$conn->close();
?>
