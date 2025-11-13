<?php
session_start();
if (!isset($_SESSION['customer_id'])) {
  header("Location: login.php");
  exit();
}

include 'db_connect.php';

$reservation_id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$customer_id = $_SESSION['customer_id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  // Handle form submission to update reservation
  $date = $_POST['date'];
  $time = $_POST['time'];
  $people = intval($_POST['people']);
  $parking = isset($_POST['parking']) ? 1 : 0;
  $dietary = trim($_POST['dietary']);

  // Update reservation
  $stmt = $conn->prepare("UPDATE reservation SET reservation_date = ?, reservation_time = ?, number_of_people = ?, parking_required = ?, dietary_needs = ? WHERE reservation_id = ? AND customer_id = ? AND status != 'cancelled'");
  $stmt->bind_param("ssiiisi", $date, $time, $people, $parking, $dietary, $reservation_id, $customer_id);
  $stmt->execute();
  $stmt->close();

  $_SESSION['toast'] = ['type'=>'success','message'=>'Reservation updated successfully.','duration'=>4000];
  header("Location: my_reservations.php");
  exit();
}

// Fetch reservation details
$stmt = $conn->prepare("
  SELECT r.*, res.name AS restaurant_name, res.location, res.phone_number
  FROM reservation r
  JOIN restaurant res ON r.restaurant_id = res.restaurant_id
  WHERE r.reservation_id = ? AND r.customer_id = ?
");
$stmt->bind_param("ii", $reservation_id, $customer_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
  header("Location: my_reservations.php");
  exit();
}

$reservation = $result->fetch_assoc();
$stmt->close();
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Modify Reservation - Eat To Go</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500&display=swap" rel="stylesheet">
  <style>
    body {
      margin: 0;
      font-family: "Poppins", sans-serif;
      background: url("images/bg4.jpg") no-repeat center center fixed;
      background-size: cover;
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
      color: #fff;
    }

    .modify-container {
      position: relative;
      width: clamp(320px, 86%, 420px);
      padding: 36px;
      border-radius: 16px;
      color: #fff;
      text-align: center;
      background: linear-gradient(135deg, rgba(255,255,255,0.08), rgba(255,255,255,0.03));
      border: 1px solid rgba(255,255,255,0.16);
      backdrop-filter: blur(18px) saturate(140%);
      box-shadow: 0 8px 24px rgba(0,0,0,0.4);
    }

    h2 {
      margin-bottom: 22px;
      font-size: 1.6rem;
      color: #FFCE1B;
    }

    input, select, textarea {
      width: 100%;
      padding: 12px;
      border-radius: 10px;
      border: 1px solid rgba(255,255,255,0.08);
      background: rgba(0,0,0,0.18);
      color: #fff;
      font-size: 1rem;
      margin-bottom: 14px;
      outline: none;
      transition: border-color 0.2s ease, background 0.2s ease;
    }

    input::placeholder, textarea::placeholder {
      color: rgba(255,255,255,0.6);
    }

    input:focus, select:focus, textarea:focus {
      border-color: rgba(255,209,102,0.6);
      background: rgba(0,0,0,0.25);
    }

    label {
      display: block;
      text-align: left;
      margin-bottom: 8px;
      font-size: 0.95rem;
      color: rgba(255,255,255,0.9);
      font-weight: 500;
    }

    .parking-row {
      display: flex;
      align-items: center;
      gap: 12px;
      flex-wrap: wrap;
      margin-bottom: 14px;
    }

    .parking-row > label:first-child {
      white-space: nowrap;
      margin: 0;
      font-size: 0.9rem;
    }

    .parking-options {
      display: flex;
      gap: 12px;
      align-items: center;
    }

    .parking-options label {
      display: inline-flex;
      align-items: center;
      gap: 6px;
      margin: 0;
      font-size: 0.9rem;
      cursor: pointer;
    }

    textarea {
      height: 56px;
      resize: none;
    }

    .buttons {
      display: flex;
      justify-content: space-between;
      gap: 10px;
      margin-top: 10px;
    }

    .buttons button {
      flex: 1;
      padding: 12px;
      border-radius: 999px;
      font-size: 1rem;
      font-weight: 700;
      cursor: pointer;
      border: none;
      background: linear-gradient(90deg, rgba(255,209,102,0.98), rgba(255,180,55,0.95));
      color: #2a2a2a;
      transition: transform 0.2s ease;
    }

    .buttons button:hover {
      transform: translateY(-2px);
    }

    .back-button {
      position: absolute;
      top: 20px;
      left: 20px;
      background: none;
      border: none;
      color: #FFCE1B;
      cursor: pointer;
      padding: 8px;
      width: 40px;
      height: 40px;
      display: flex;
      align-items: center;
      justify-content: center;
      transition: color 0.2s ease;
    }

    .back-button:hover {
      color: #fff;
    }
  </style>
</head>
<body>
  <div class="modify-container">
    <button type="button" class="back-button" onclick="window.history.back()">
      <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
        <line x1="19" y1="12" x2="5" y2="12"></line>
        <polyline points="12 19 5 12 12 5"></polyline>
      </svg>
    </button>
    <h2>Modify Reservation</h2>
    <p>Reservation ID: <?php echo htmlspecialchars($reservation['reservation_id']); ?> - <?php echo htmlspecialchars($reservation['restaurant_name']); ?></p>
    <form action="modify_reservation.php?id=<?php echo $reservation_id; ?>" method="POST">
      <label for="date">Date:</label>
      <input type="date" name="date" id="date" value="<?php echo htmlspecialchars($reservation['reservation_date']); ?>" required>

      <label for="time">Time:</label>
      <input type="time" name="time" id="time" value="<?php echo htmlspecialchars($reservation['reservation_time']); ?>" required>

      <label for="people">Number of People:</label>
      <input type="number" name="people" id="people" min="1" value="<?php echo htmlspecialchars($reservation['number_of_people']); ?>" required>

      <div class="parking-row">
        <label>Parking Required:</label>
        <div class="parking-options">
          <label><input type="radio" name="parking" value="1" <?php echo $reservation['parking_required'] ? 'checked' : ''; ?> required> Yes</label>
          <label><input type="radio" name="parking" value="0" <?php echo !$reservation['parking_required'] ? 'checked' : ''; ?>> No</label>
        </div>
      </div>

      <label for="dietary">Dietary Needs:</label>
      <textarea name="dietary" id="dietary" rows="1" placeholder="Optional"><?php echo htmlspecialchars($reservation['dietary_needs']); ?></textarea>

      <div class="buttons">
        <button type="button" onclick="window.location.href='my_reservations.php'">Cancel</button>
        <button type="submit">Update Reservation</button>
      </div>
    </form>
  </div>
  <?php include 'toast.php'; ?>
</body>
</html>
