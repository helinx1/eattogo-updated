<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Login - Eat To Go</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500&display=swap" rel="stylesheet">
  <style>
    body {
      margin: 0;
      font-family: "Poppins", sans-serif;
      height: 100vh;
      display: flex;
      justify-content: center;
      align-items: center;
      color: #fff;
      position: relative; /* Needed for pseudo-element positioning */
      overflow: hidden; /* Hide overflow from blur */
    }

    body::before {
      content: "";
      position: absolute;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background: url("images/bg2.jpg") no-repeat center center fixed;
      background-size: cover;
      filter: blur(8px); /* Adjust blur intensity as needed */
      z-index: -1; /* Place behind content */
    }

    body::after {
      content: "";
      position: absolute;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background-color: rgba(0, 0, 0, 0.4); /* Darken effect */
      z-index: -1; /* Place behind content, above blurred image */
    }

    .login-container {
      position: relative;
      z-index: 1; /* Ensure container is above the blurred background */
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

    input {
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

    input::placeholder {
      color: rgba(255,255,255,0.6);
    }

    input:focus {
      border-color: rgba(255,206,27,0.6);
      background: rgba(0,0,0,0.25);
    }

    button {
      width: 100%;
      padding: 12px;
      margin-top: 10px;
      border-radius: 999px;
      font-size: 1rem;
      font-weight: 700;
      cursor: pointer;
      border: none;
      background: linear-gradient(90deg, rgba(255,206,27,0.98), rgba(255,206,27,0.95));
      color: #2a2a2a;
      transition: transform 0.2s ease;
    }

    button:hover {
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

    a {
      display: block;
      margin-top: 12px;
      color: rgba(255,255,255,0.9);
      text-decoration: none;
      font-size: 0.9rem;
    }
  </style>
</head>
<body>
  <div class="login-container">
    <button type="button" class="back-button" onclick="window.location.href='home.php'">
      <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
        <line x1="19" y1="12" x2="5" y2="12"></line>
        <polyline points="12 19 5 12 12 5"></polyline>
      </svg>
    </button>
    <h2>Log In</h2>
    <form action="login_process.php" method="POST">
      <input type="email" name="email" placeholder="Email" required>
      <input type="password" name="password" placeholder="Password" required>
      <button type="submit">Login</button>
    </form>
  <a href="reset_password.php">Forgot Password?</a>
    <a href="signup.php">Don't have an account? Sign up</a>
  </div>
</body>
</html>
<?php include 'toast.php'; ?>
