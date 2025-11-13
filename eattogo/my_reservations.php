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
  SELECT r.reservation_id, r.status, r.reservation_date, r.reservation_time,
         res.name AS restaurant_name
  FROM reservation r
  JOIN restaurant res ON r.restaurant_id = res.restaurant_id
  WHERE r.customer_id = ?
  ORDER BY r.reservation_date DESC, r.reservation_time DESC
");
$stmt->bind_param("i", $customer_id);
$stmt->execute();
$result = $stmt->get_result();
$reservations = $result->fetch_all(MYSQLI_ASSOC);
$stmt->close();
$conn->close();

// Convert time to 12-hour format
function convertTo12Hour($time_str) {
  $dt = DateTime::createFromFormat('H:i:s', $time_str);
  if ($dt) return $dt->format('g:i A');
  $ts = strtotime($time_str);
  return $ts ? date('g:i A', $ts) : $time_str;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>My Reservations - Eat To Go</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500&display=swap" rel="stylesheet">
  <style>
    /* ✅ Reset and Base Setup */
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    html {
      scroll-behavior: smooth;
      overflow-x: hidden;
    }

    body {
      font-family: "Poppins", sans-serif;
      color: #fff;
      background: 
        linear-gradient(rgba(0,0,0,0.45), rgba(0,0,0,0.45)),
        url("images/bg1.jpg") no-repeat center center / cover;
      background-attachment: fixed;
      min-height: 100vh;
      overflow-x: hidden;
      margin: 0;
      padding: 80px 0 0; /* create space for navbar */
    }

    body::-webkit-scrollbar {
      display: none;
    }

    /* ✅ Navbar */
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
      background: rgba(0, 0, 0, 0.4);
      backdrop-filter: blur(12px) saturate(140%);
      border-bottom: 1px solid rgba(255, 255, 255, 0.12);
      box-shadow: 0 4px 12px rgba(0,0,0,0.3);
    }

    .navbar .logo img {
      width: 180px;
      height: auto;
      object-fit: contain;
    }

    .nav-links {
      display: flex;
      gap: 25px;
      align-items: center;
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

    /* ✅ Container */
    .container {
      max-width: 1100px;
      margin: 40px auto 80px;
      padding: 0 20px;
    }

    h1 {
      text-align: center;
      color: #FFCE1B;
      margin-bottom: 30px;
      font-size: 2rem;
    }

    /* ✅ Reservation Card */
    .reservation-card {
      background: rgba(255, 255, 255, 0.08);
      border: 1px solid rgba(255, 255, 255, 0.16);
      border-radius: 16px;
      padding: 20px;
      margin-bottom: 20px;
      backdrop-filter: blur(12px) saturate(140%);
      box-shadow: 0 8px 24px rgba(0,0,0,0.4);
    }

    .reservation-card h3 {
      color: #FFCE1B;
      margin-bottom: 10px;
      font-size: 1.3rem;
    }

    .reservation-card p {
      margin: 5px 0;
      color: rgba(255,255,255,0.9);
      font-size: 0.95rem;
    }

    .status {
      font-weight: bold;
      padding: 4px 8px;
      border-radius: 4px;
      text-transform: uppercase;
      font-size: 0.9rem;
    }

    .status.pending {
      background-color: rgba(255, 193, 7, 0.2);
      color: #FFCE1B;
    }

    .status.confirmed {
      background-color: rgba(40, 167, 69, 0.2);
      color: #28a745;
    }

    .status.cancelled {
      background-color: rgba(220, 53, 69, 0.2);
      color: #dc3545;
    }

    .actions {
      margin-top: 15px;
      display: flex;
      flex-wrap: wrap;
      gap: 10px;
    }

    .btn {
      padding: 8px 16px;
      border-radius: 6px;
      text-decoration: none;
      font-weight: 500;
      font-size: 0.9rem;
      transition: all 0.3s ease;
      display: inline-block;
      border: none;
      cursor: pointer;
    }

    .btn.view-details,
    .btn.modify,
    .btn.cancel {
      background: linear-gradient(90deg, rgba(255,209,102,0.98), rgba(255,180,55,0.95));
      color: #2a2a2a;
    }

    .btn:hover {
      transform: scale(1.05);
      background: linear-gradient(90deg, rgba(255,180,55,0.95), rgba(255,209,102,0.98));
    }

    .no-reservations {
      text-align: center;
      color: rgba(255,255,255,0.7);
      font-size: 1.2rem;
      margin-top: 60px;
    }

    /* ✅ Footer */
    footer {
      text-align: center;
      color: rgba(255,255,255,0.7);
      padding: 20px;
      font-size: 0.9rem;
      border-top: 1px solid rgba(255,255,255,0.1);
      background: rgba(0, 0, 0, 0.35);
      backdrop-filter: blur(10px);
      position: relative;
    }
  </style>
</head>

<body>
  <div class="navbar">
    <div class="logo">
      <img src="images/logo.png" alt="Eat To Go">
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
          <h3><?php echo htmlspecialchars($reservation['restaurant_name']); ?> - ID: RES-<?php echo str_pad($reservation['reservation_id'], 3, '0', STR_PAD_LEFT); ?></h3>
          <p><strong>Status:</strong> 
            <span class="status <?php echo strtolower($reservation['status']); ?>">
              <?php echo htmlspecialchars(ucfirst($reservation['status'])); ?>
            </span>
          </p>
          <p><strong>Date:</strong> <?php echo htmlspecialchars($reservation['reservation_date']); ?></p>
          <p><strong>Time:</strong> <?php echo htmlspecialchars(convertTo12Hour($reservation['reservation_time'])); ?></p>

          <div class="actions">
            <a href="reservation_details.php?id=<?php echo $reservation['reservation_id']; ?>" class="btn view-details">View Full Details</a>
            <?php if ($reservation['status'] !== 'cancelled'): ?>
              <a href="modify_reservation.php?id=<?php echo $reservation['reservation_id']; ?>" class="btn modify">Modify</a>
              <form action="cancel_reservation.php" method="POST" style="display:inline;">
                <input type="hidden" name="reservation_id" value="<?php echo $reservation['reservation_id']; ?>">
                <button type="submit" class="btn cancel" onclick="return confirm('Are you sure you want to cancel this reservation?')">Cancel</button>
              </form>
            <?php endif; ?>
          </div>
        </div>
      <?php endforeach; ?>
    <?php endif; ?>
  </div>

  <footer>
    &copy; <?php echo date('Y'); ?> Eat To Go. All Rights Reserved.
  </footer>
</body>
</html>
