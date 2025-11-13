<?php
session_start();
if (!isset($_SESSION['customer_id'])) {
  header("Location: login.php");
  exit();
}

include 'db_connect.php';

$customer_id = $_SESSION['customer_id'];

// Fetch user's reservations
$stmt = $conn->prepare("
  SELECT r.reservation_id, r.reservation_date, r.reservation_time, r.number_of_people, r.dietary_needs, r.parking_required, r.discount_type,
         res.name AS restaurant_name, res.location, res.phone_number,
         o.order_id, p.total_amount, p.method_of_payment
  FROM reservation r
  JOIN restaurant res ON r.restaurant_id = res.restaurant_id
  LEFT JOIN orders o ON r.reservation_id = o.reservation_id
  LEFT JOIN payment p ON o.order_id = p.order_id
  WHERE r.customer_id = ?
  ORDER BY r.reservation_date DESC, r.reservation_time DESC
");
$stmt->bind_param("i", $customer_id);
$stmt->execute();
$result = $stmt->get_result();
$reservations = $result->fetch_all(MYSQLI_ASSOC);
$stmt->close();
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>My Reservations - Eat To Go</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500&display=swap" rel="stylesheet">
  <style>
    body {
      margin: 0;
      font-family: "Poppins", sans-serif;
      height: 100vh;
      color: #fff;
      position: relative;
      overflow: hidden;
      padding-top: 80px;
    }

    body::before {
      content: "";
      position: absolute;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background: url("images/bg1.jpg") no-repeat center center fixed;
      background-size: cover;
      filter: blur(8px);
      z-index: -1;
    }

    body::after {
      content: "";
      position: absolute;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background-color: rgba(0, 0, 0, 0.39);
      z-index: -1;
    }

    .navbar {
      position: fixed;
      top: 0;
      left: 0;
      right: 0;
      height: 72px;
      display: flex;
      align-items: center;
      justify-content: space-between;
      padding: 0 32px;
      z-index: 1000;
      background: linear-gradient(180deg, rgba(255,255,255,0.06), rgba(255,255,255,0.02));
      backdrop-filter: blur(18px) saturate(140%);
      border-bottom: 1px solid rgba(255, 255, 255, 0.12);
      box-shadow: 0 4px 12px rgba(0,0,0,0.3);
    }

    .navbar .logo img {
      width: 300px;
      height: 200px;
      object-fit: contain;
    }

    .navbar .nav-links {
      display: flex;
      gap: 25px;
    }

    .navbar a {
      color: white;
      text-decoration: none;
      font-weight: 500;
      font-size: 1rem;
      padding: 8px 16px;
      border-radius: 30px;
      transition: background 0.3s ease;
    }

    .navbar a:hover {
      background: rgba(255, 255, 255, 0.2);
    }

    .container {
      max-width: 1200px;
      margin: 40px auto;
      padding: 20px;
    }

    h1 {
      text-align: center;
      color: #FFCE1B;
      margin-bottom: 30px;
    }

    .reservation-card {
      background: linear-gradient(135deg, rgba(255,255,255,0.08), rgba(255,255,255,0.03));
      border: 1px solid rgba(255,255,255,0.16);
      border-radius: 16px;
      padding: 20px;
      margin-bottom: 20px;
      backdrop-filter: blur(18px) saturate(140%);
      box-shadow: 0 8px 24px rgba(0,0,0,0.4);
    }

    .reservation-card h3 {
      color: #FFCE1B;
      margin-bottom: 10px;
    }

    .reservation-card p {
      margin: 5px 0;
      color: rgba(255,255,255,0.9);
    }

    .no-reservations {
      text-align: center;
      color: rgba(255,255,255,0.7);
      font-size: 1.2rem;
    }
  </style>
</head>
<body>
  <div class="navbar">
    <div class="logo">
      <img src="images/logo.png" alt="logo">
    </div>
    <div class="nav-links">
      <a href="home.php">Home</a>
      <a href="logout.php">Logout</a>
    </div>
  </div>

  <div class="container">
    <h1>My Reservations</h1>
    <?php if (empty($reservations)): ?>
      <p class="no-reservations">You have no reservations yet.</p>
    <?php else: ?>
      <?php foreach ($reservations as $reservation): ?>
        <div class="reservation-card">
          <h3><?php echo htmlspecialchars($reservation['restaurant_name']); ?></h3>
          <p><strong>Location:</strong> <?php echo htmlspecialchars($reservation['location']); ?></p>
          <p><strong>Phone:</strong> <?php echo htmlspecialchars($reservation['phone_number']); ?></p>
          <p><strong>Date:</strong> <?php echo htmlspecialchars($reservation['reservation_date']); ?></p>
          <p><strong>Time:</strong> <?php echo htmlspecialchars($reservation['reservation_time']); ?></p>
          <p><strong>Number of People:</strong> <?php echo htmlspecialchars($reservation['number_of_people']); ?></p>
          <p><strong>Dietary Needs:</strong> <?php echo htmlspecialchars($reservation['dietary_needs']); ?></p>
          <p><strong>Parking Required:</strong> <?php echo $reservation['parking_required'] ? 'Yes' : 'No'; ?></p>
          <p><strong>Discount Type:</strong> <?php echo htmlspecialchars($reservation['discount_type']); ?></p>
          <?php if ($reservation['total_amount']): ?>
            <p><strong>Total Amount:</strong> ₱<?php echo number_format($reservation['total_amount'], 2); ?></p>
            <p><strong>Payment Method:</strong> <?php echo htmlspecialchars($reservation['method_of_payment']); ?></p>
          <?php endif; ?>
        </div>
      <?php endforeach; ?>
    <?php endif; ?>
  </div>
</body>
</html>
