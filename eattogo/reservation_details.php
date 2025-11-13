<?php
session_start();
if (!isset($_SESSION['customer_id'])) {
  header("Location: login.php");
  exit();
}

include 'db_connect.php';

// Check if viewing existing reservation details
$reservation_id = isset($_GET['id']) ? intval($_GET['id']) : null;
$reservation = null;

if ($reservation_id) {
  // Fetch existing reservation details
  $stmt = $conn->prepare("
    SELECT r.*, res.name AS restaurant_name, res.location, res.phone_number, res.description, res.cuisine_type,
           o.order_id, p.total_amount, p.method_of_payment
    FROM reservation r
    JOIN restaurant res ON r.restaurant_id = res.restaurant_id
    LEFT JOIN orders o ON r.reservation_id = o.reservation_id
    LEFT JOIN payment p ON o.order_id = p.order_id
    WHERE r.reservation_id = ? AND r.customer_id = ?
  ");
  $stmt->bind_param("ii", $reservation_id, $_SESSION['customer_id']);
  $stmt->execute();
  $result = $stmt->get_result();
  if ($result->num_rows > 0) {
    $reservation = $result->fetch_assoc();
  } else {
    header("Location: my_reservations.php");
    exit();
  }
  $stmt->close();
} else {
  // Get restaurant info from URL (e.g. home.php?res_id=1)
  if (isset($_GET['res_id'])) {
      $_SESSION['restaurant_id'] = $_GET['res_id'];
  }

  // Get reservation form data from POST
  if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $_SESSION['reservation_date'] = $_POST['date'];
    $_SESSION['reservation_time'] = $_POST['time'];
    $_SESSION['number_of_people'] = $_POST['people'];
    $_SESSION['parking_required'] = $_POST['parking'];
    $dietary = isset($_POST['dietary']) ? trim($_POST['dietary']) : '';
    if ($dietary === '') {
      $dietary = 'None';
    }
    $_SESSION['dietary_needs'] = $dietary;
    $_SESSION['discount_type'] = $_POST['discount'];
  }

  // Fetch restaurant details from DB
  $restaurant_id = $_SESSION['restaurant_id'] ?? null;
  $restaurant = null;

  if ($restaurant_id) {
      $stmt = $conn->prepare("SELECT * FROM restaurant WHERE restaurant_id = ?");
      $stmt->bind_param("i", $restaurant_id);
      $stmt->execute();
      $result = $stmt->get_result();
      $restaurant = $result->fetch_assoc();
      $stmt->close();
  }
}

// Prepare a display-friendly time (convert 24-hour "HH:MM" to 12-hour with AM/PM)
$display_time = '';
$time_str = $reservation ? $reservation['reservation_time'] : ($_SESSION['reservation_time'] ?? '');
if (!empty($time_str)) {
  // Try parsing as 24-hour time first
  $dt = DateTime::createFromFormat('H:i', $time_str);
  if ($dt && $dt->format('H:i') === $time_str) {
    $display_time = $dt->format('g:i A');
  } else {
    // Fallback: try strtotime for other formats
    $ts = strtotime($time_str);
    if ($ts !== false) {
      $display_time = date('g:i A', $ts);
    } else {
      // If parsing fails, show the raw value
      $display_time = $time_str;
    }
  }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Reservation Details - Eat To Go</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500&display=swap" rel="stylesheet">
  <style>
    body {
      margin: 0;
      font-family: "Poppins", sans-serif;
      min-height: 100vh;
      color: #fff;
      position: relative;
      overflow: auto;
      padding-top: 80px;
    }

    body::before {
      content: "";
      position: absolute;
      top: 0;
      left: 0;
      width: 100%;
      height: 100vh;
      background: url("images/bg1.jpg") no-repeat center center;
      background-size: cover;
      background-attachment: fixed;
      filter: blur(8px);
      z-index: -1;
    }

    body::after {
      content: "";
      position: absolute;
      top: 0;
      left: 0;
      width: 100%;
      height: 100vh;
      background-color: rgba(0, 0, 0, 0.39);
      z-index: -1;
    }

    .details-container {
      width: clamp(340px, 44%, 520px);
      max-width: 520px;
      padding: 26px 28px;
      border-radius: 16px;
      color: #fff;
      background: linear-gradient(135deg, rgba(255,255,255,0.06), #520d0c9d);
      border: 1px solid rgba(255,255,255,0.12);
      -webkit-backdrop-filter: blur(18px) saturate(140%);
      backdrop-filter: blur(18px) saturate(140%);
      box-shadow: 0 14px 36px rgba(0,0,0,0.45), inset 0 1px 0 rgba(255,255,255,0.02);
      box-sizing: border-box;
      position: fixed;
      left: 50%;
      top: 50%;
      transform: translate(-50%, -50%);
      margin-top: -10px;
      isolation: isolate;
    }

    .details-container::before {
      content: "";
      position: absolute;
      left: -30%;
      top: -40%;
      width: 160%;
      height: 120%;
      background: radial-gradient(600px 300px at 20% 20%, rgba(255,255,255,0.12), rgba(255,255,255,0) 30%);
      transform: rotate(-12deg);
      pointer-events: none;
      mix-blend-mode: overlay;
      opacity: 0.9;
    }

    .details-container::after {
      content: "";
      position: absolute;
      left: 0;
      right: 0;
      bottom: 0;
      height: 16%;
      background: linear-gradient(180deg, rgba(255,255,255,0.02), rgba(0,0,0,0.12));
      pointer-events: none;
    }

    h2 {
      text-align: center;
      margin: 0 0 14px 0;
      font-size: 1.6rem;
      color: #ffd166;
      text-shadow: 0 1px 0 rgba(0,0,0,0.4);
      letter-spacing: 0.2px;
    }

    .info {
      margin-bottom: 20px;
      position: relative;
      z-index: 1;
    }

    .info p {
      margin: 8px 0;
      font-size: 0.96rem;
      color: rgba(255,255,255,0.92);
    }

    .info p strong {
      color: #fff;
      text-shadow: 0 1px 0 rgba(0,0,0,0.2);
    }

    .buttons {
      display: flex;
      justify-content: space-between;
      gap: 10px;
      margin-top: 16px;
      position: relative;
      z-index: 1;
    }

    .buttons button {
      flex: 1;
      padding: 12px 14px;
      border-radius: 999px;
      font-size: 0.95rem;
      font-weight: 700;
      cursor: pointer;
      border: none;
      background: linear-gradient(90deg, rgba(255,209,102,0.98), rgba(255,180,55,0.95));
      color: #2a2a2a;
      box-shadow: 0 8px 20px rgba(255,160,30,0.15), 0 2px 6px rgba(0,0,0,0.25) inset;
      transition: transform 0.16s ease, box-shadow 0.16s ease;
    }

    .buttons button:hover {
      transform: translateY(-2px);
      box-shadow: 0 12px 30px rgba(255,160,30,0.2), 0 2px 6px rgba(0,0,0,0.28) inset;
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
  </style>
</head>
<body>
  <div class="details-container">
    <h2>Reservation</h2>

    <div class="info">
      <?php if ($reservation): ?>
        <p><strong>Reservation ID:</strong> RES-<?php echo str_pad($reservation['reservation_id'], 3, '0', STR_PAD_LEFT); ?></p>
        <p><strong>Status:</strong> <span class="status <?php echo strtolower($reservation['status']); ?>"><?php echo htmlspecialchars(ucfirst($reservation['status'])); ?></span></p>
      <?php endif; ?>
      <p><strong>Restaurant:</strong> <?php echo htmlspecialchars(($reservation ? $reservation['restaurant_name'] : $restaurant['name']) ?? 'Unknown'); ?></p>
      <p><strong>Location:</strong> <?php echo htmlspecialchars(($reservation ? $reservation['location'] : $restaurant['location']) ?? 'N/A'); ?></p>
      <p><strong>Phone:</strong> <?php echo htmlspecialchars(($reservation ? $reservation['phone_number'] : $restaurant['phone_number']) ?? 'N/A'); ?></p>
      <?php if ($reservation): ?>
        <p><strong>Description:</strong> <?php echo htmlspecialchars($reservation['description'] ?? 'N/A'); ?></p>
        <p><strong>Cuisine Type:</strong> <?php echo htmlspecialchars($reservation['cuisine_type'] ?? 'N/A'); ?></p>
      <?php endif; ?>
      <p><strong>Date:</strong> <?php echo htmlspecialchars($reservation ? $reservation['reservation_date'] : $_SESSION['reservation_date']); ?></p>
      <p><strong>Time:</strong> <?php echo htmlspecialchars($display_time); ?></p>
      <p><strong>Number of People:</strong> <?php echo htmlspecialchars($reservation ? $reservation['number_of_people'] : $_SESSION['number_of_people']); ?></p>
      <p><strong>Dietary Needs:</strong> <?php echo htmlspecialchars($reservation ? $reservation['dietary_needs'] : $_SESSION['dietary_needs']); ?></p>
      <p><strong>Parking Required:</strong> <?php echo ($reservation ? $reservation['parking_required'] : $_SESSION['parking_required']) ? 'Yes' : 'No'; ?></p>
      <p><strong>Discount Type:</strong> <?php echo htmlspecialchars($reservation ? $reservation['discount_type'] : $_SESSION['discount_type']); ?></p>
      <?php if ($reservation && $reservation['total_amount']): ?>
        <p><strong>Total Amount:</strong> ₱<?php echo number_format($reservation['total_amount'], 2); ?></p>
        <p><strong>Payment Method:</strong> <?php echo htmlspecialchars($reservation['method_of_payment']); ?></p>
      <?php endif; ?>
    </div>

    <?php if ($reservation): ?>
      <div class="buttons">
        <button type="button" onclick="window.location.href='my_reservations.php'">Back to My Reservations</button>
      </div>
    <?php else: ?>
      <form action="menu.php" method="POST">
        <div class="buttons">
          <button type="button" onclick="window.location.href='reservation.php'">Back</button>
          <button type="submit">Next</button>
        </div>
      </form>
    <?php endif; ?>
  </div>
</body>
</html>
