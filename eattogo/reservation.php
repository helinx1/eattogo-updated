<?php
session_start();
if (!isset($_SESSION['customer_id'])) {
  // User is not logged in
  header("Location: login.php");
  exit();
}

include 'db_connect.php';

// Determine Discount Type based on special_status and birthday
$discountType = "None";
$specialStatus = $_SESSION['special_status'];
$birthday = $_SESSION['birthday'];

if ($specialStatus !== "None") {
  $discountType = $specialStatus;
} else {
  // Check if today is birthday
  $today = date("m-d");
  $birth_md = date("m-d", strtotime($birthday));
  if ($today === $birth_md) {
    $discountType = "Birthday";
  }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Reservation - Eat To Go</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500&display=swap" rel="stylesheet">
  <style>
    body {
      margin: 0;
      font-family: "Poppins", sans-serif;
      background: url("images/bg4.jpg") no-repeat center center fixed;
      background-size: cover;
      height: 100vh;
      overflow-x: hidden;
      color: #fff;
      position: relative;
    }

    .reservation-container {
      width: clamp(340px, 44%, 520px);
      max-width: 520px;
      padding: 26px 28px;
      border-radius: 16px;
      color: #fff;
      background: linear-gradient(135deg, rgba(255,255,255,0.08), rgba(255,255,255,0.03));
      border: 1px solid rgba(255,255,255,0.16);
      backdrop-filter: blur(18px) saturate(140%);
      box-shadow: 0 8px 24px rgba(0,0,0,0.4);
      box-sizing: border-box;
      position: fixed;
      left: 50%;
      top: 50%;
      transform: translate(-50%, -50%);
    }

    h2 {
      text-align: center;
      margin-bottom: 18px;
      font-size: 1.6rem;
      color: #FFCE1B;
    }

    form {
      display: flex;
      flex-direction: column;
      gap: 5px;
    }

    input, select, textarea {
      width: 100%;
      padding: 12px;
      border-radius: 10px;
      border: 1px solid rgba(255,255,255,0.08);
      background: rgba(0,0,0,0.18);
      color: #fff;
      font-size: 1rem;
      box-sizing: border-box;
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
      font-size: 0.9rem;
      color: #fff;
      margin-top: 8px;
    }

    .parking-row {
      display: flex;
      align-items: center;
      gap: 12px;
      flex-wrap: wrap;
      margin-top: 8px;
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
  <div class="reservation-container">
    <h2>Reservation</h2>
    <form action="reservation_details.php" method="POST">
      <label for="date">Date:</label>
      <input type="date" name="date" id="date" required>

      <label for="time">Time:</label>
      <input type="time" name="time" id="time" required>

      <label for="people">Number of People:</label>
      <input type="number" name="people" id="people" min="1" required>

      <div class="parking-row">
        <label>Parking Required:</label>
        <div class="parking-options">
          <label><input type="radio" name="parking" value="1" required> Yes</label>
          <label><input type="radio" name="parking" value="0"> No</label>
        </div>
      </div>

      <label for="dietary">Dietary Needs:</label>
      <textarea name="dietary" id="dietary" rows="1" placeholder="Optional"></textarea>

      <label for="discount">Discount Type:</label>
      <input type="text" name="discount" id="discount" value="<?php echo $discountType; ?>" readonly>

      <div class="buttons">
        <button type="button" onclick="window.location.href='home.php'">Cancel</button>
        <button type="submit">Next</button>
      </div>
    </form>
  </div>
</body>
</html>