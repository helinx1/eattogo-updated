<?php
session_start();
ob_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Eat To Go</title>
  <link
    href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500&family=Playfair+Display:wght@600&display=swap"
    rel="stylesheet">

  <style>
    /* ✅ General Reset */
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    html, body {
      width: 100%;
      min-height: 100%;
      overflow-x: hidden;
      scroll-behavior: smooth;
      scrollbar-width: none; /* Firefox */
      -ms-overflow-style: none; /* IE */
    }

    body::-webkit-scrollbar {
      display: none; /* Chrome, Safari */
    }

    /* ✅ Background Setup */
    body {
      font-family: "Poppins", sans-serif;
      color: #fff;
      padding-top: 80px;
      background: 
        linear-gradient(rgba(0,0,0,0.46), rgba(0,0,0,0.46)),
        url("images/bg1.jpg") no-repeat center center fixed;
      background-size: cover;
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
      background: linear-gradient(180deg, rgba(255,255,255,0.06), rgba(255,255,255,0.02));
      backdrop-filter: blur(18px) saturate(140%);
      border-bottom: 1px solid rgba(255, 255, 255, 0.12);
      box-shadow: 0 4px 12px rgba(0,0,0,0.3);
    }

    .navbar .logo img {
      width: 220px;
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

    /* ✅ Restaurant Grid */
    .restaurant-container {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
      gap: 28px;
      max-width: 1100px;
      margin: 60px auto 120px;
      padding: 18px;
    }

    .restaurant-card {
      display: flex;
      flex-direction: column;
      align-items: center;
      text-align: center;
      padding: 14px;
      cursor: pointer;
      text-decoration: none;
      color: inherit;
      border-radius: 14px;
      border: 1px solid rgba(255,255,255,0.2);
      background: rgba(255,255,255,0.05);
      backdrop-filter: blur(12px) saturate(140%);
      transition: border-color 0.3s ease, box-shadow 0.3s ease, transform 0.3s ease;
    }

    .restaurant-card:hover {
      border-color: rgba(255,255,255,0.35);
      box-shadow: 0 12px 35px rgba(0,0,0,0.5);
      transform: scale(1.05) translateY(-8px);
    }

    .restaurant-card img {
      width: 100%;
      height: 220px;
      object-fit: cover;
      border-radius: 12px;
      margin-bottom: 12px;
      display: block;
    }

    .restaurant-card h3 {
      margin: 5px 0;
      font-family: "Playfair Display", serif;
      font-size: 1.6rem;
      color: #FFCE1B;
    }

    .restaurant-card p {
      margin: 4px 0;
      color: #f0f0f0;
      font-size: 0.95rem;
    }

    /* ✅ Footer */
    footer {
      padding: 10px 0;
      text-align: center;
      color: rgba(255,255,255,0.7);
      font-size: 0.9rem;
    }
  </style>
</head>

<body>
  <div class="navbar">
    <div class="logo">
      <img src="images/logo.png" alt="Eat To Go logo">
    </div>
    <div class="nav-links">
      <?php if (isset($_SESSION['customer_id'])): ?>
        <a href="my_reservations.php">My Reservations</a>
        <a href="logout.php">Logout</a>
      <?php else: ?>
        <a href="login.php">Login</a>
        <a href="signup.php">Sign Up</a>
      <?php endif; ?>
    </div>
  </div>

  <div class="restaurant-container">
    <a href="restaurant_click.php?id=1" class="restaurant-card">
      <img src="images/res1.jpg" alt="Restaurant 1">
      <h3>Café Ilang-Ilang</h3>
      <p>Ermita, Manila</p>
      <p>09175500511</p>
    </a>

    <a href="restaurant_click.php?id=2" class="restaurant-card">
      <img src="images/res2.jpg" alt="Restaurant 2">
      <h3>Uma Nota Manila</h3>
      <p>BGC, Taguig</p>
      <p>09173072766</p>
    </a>

    <a href="restaurant_click.php?id=3" class="restaurant-card">
      <img src="images/res3.jpg" alt="Restaurant 3">
      <h3>The Aristocrat Restaurant</h3>
      <p>Malate, Manila</p>
      <p>09778940000</p>
    </a>

    <a href="restaurant_click.php?id=4" class="restaurant-card">
      <img src="images/res4.jpg" alt="Restaurant 4">
      <h3>Harbor View Restaurant</h3>
      <p>Ermita, Manila</p>
      <p>09177100060</p>
    </a>

    <a href="restaurant_click.php?id=5" class="restaurant-card">
      <img src="images/res5.jpg" alt="Restaurant 5">
      <h3>Restaurant Uno</h3>
      <p>Tomas Morato, Quezon City</p>
      <p>09173740774</p>
    </a>

    <a href="restaurant_click.php?id=6" class="restaurant-card">
      <img src="images/res6.jpg" alt="Restaurant 6">
      <h3>Las Flores</h3>
      <p>BGC, Taguig</p>
      <p>09175245058</p>
    </a>
  </div>

  <footer>
    &copy; <?php echo date('Y'); ?> Eat To Go. All rights reserved.
  </footer>
</body>
<?php include 'toast.php'; ?>
</html>
