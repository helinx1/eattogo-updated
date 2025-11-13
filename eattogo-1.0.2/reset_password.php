<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Reset Password - Eat To Go</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500&display=swap" rel="stylesheet">
  <style>
    html, body {
      margin: 0;
      padding: 0;
      height: 100%;
      font-family: "Poppins", sans-serif;
      color: #fff;
      overflow: hidden;
    }

    body {
      background: url("images/bg2.jpg") no-repeat center center fixed;
      background-size: cover;
      display: flex;
      justify-content: center;
      align-items: center;
    }

    .reset-container {
      position: relative;
      width: clamp(320px, 86%, 420px);
      padding: 36px;
      border-radius: 16px;
      text-align: center;
      background: linear-gradient(135deg, rgba(255,255,255,0.08), rgba(255,255,255,0.03));
      border: 1px solid rgba(255,255,255,0.16);
      backdrop-filter: blur(18px) saturate(140%);
      box-shadow: 0 8px 24px rgba(0,0,0,0.4);
    }

    .back-button {
      position: absolute;
      top: 20px;
      left: 20px;
      background: none;
      border: none;
      color: #ffd166;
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

    .icon-container {
      margin-bottom: 20px;
    }

    .icon-container img {
      width: 80px;
      height: 80px;
    }

    h2 {
      margin-bottom: 18px;
      font-size: 1.6rem;
      color: #ffd166;
    }

    .description {
      text-align: center;
      color: rgba(255,255,255,0.8);
      font-size: 0.95rem;
      margin-bottom: 20px;
      line-height: 1.5;
    }

    label {
      display: block;
      text-align: left;
      margin-bottom: 8px;
      font-size: 0.95rem;
      color: rgba(255,255,255,0.9);
      font-weight: 500;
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
      border-color: rgba(255,209,102,0.6);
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
      background: linear-gradient(90deg, rgba(255,209,102,0.98), rgba(255,180,55,0.95));
      color: #2a2a2a;
      transition: transform 0.2s ease;
    }

    button:hover {
      transform: translateY(-2px);
    }
  </style>
</head>
<body>
  <div class="reset-container">
    <button type="button" class="back-button" onclick="window.history.back()">
      <svg width="24" height="24" viewBox="0 0 24 24" fill="none"
        stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
        <line x1="19" y1="12" x2="5" y2="12"></line>
        <polyline points="12 19 5 12 12 5"></polyline>
      </svg>
    </button>

    <form action="send_reset_email.php" method="POST">
      <div class="icon-container">
        <img src="images/mail.png" alt="Email icon">
      </div>
      <h2>Reset your password</h2>
      <p class="description">
        Please enter your email address. We’ll send you a verification code to reset your password.
      </p>
      <input type="email" id="email" name="email" placeholder="Enter your email address" required>
      <button type="submit">Send Verification Code</button>
    </form>
  </div>

  <?php include 'toast.php'; ?>
</body>
</html>
