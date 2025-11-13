<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Check your email - Eat To Go</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500&display=swap" rel="stylesheet">
    <style>
        body {
            margin: 0;
            font-family: "Poppins", sans-serif;
            background: url("images/bg2.jpg") no-repeat center center fixed;
            background-size: cover;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            color: #fff;
        }
        .container {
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
            text-align: center;
            margin-bottom: 15px;
        }

        .icon-container img {
            width: 80px;
            height: 80px;
        }

        h2 {
            margin-bottom: 15px;
            font-size: 1.8rem;
            color: #ffd166;
            font-weight: 600;
            letter-spacing: -0.5px;
        }

        p {
            margin-bottom: 25px;
            color: rgba(255,255,255,0.85);
            font-size: 0.95rem;
            line-height: 1.6;
            font-weight: 400;
        }

        .button-group {
            display: flex;
            flex-direction: column;
            gap: 12px;
        }

        .btn {
            width: 100%;
            padding: 12px;
            border-radius: 999px;
            font-size: 1rem;
            font-weight: 400;
            cursor: pointer;
            border: none;
            background: linear-gradient(90deg, rgba(255,209,102,0.98), rgba(255,180,55,0.95));
            color: #2a2a2a;
            text-decoration: none;
            display: inline-block;
            transition: transform 0.2s ease;
        }

        .btn:hover {
            transform: translateY(-2px);
        }

        .link {
            display: block;
            color: #ffd166;
            text-decoration: none;
            font-size: 0.95rem;
            font-weight: 500;
            padding: 8px 0;
        }
    </style>
</head>
<body>
    <div class="container">
        <button type="button" class="back-button" onclick="window.history.back()">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <line x1="19" y1="12" x2="5" y2="12"></line>
                <polyline points="12 19 5 12 12 5"></polyline>
            </svg>
        </button>
        <div class="icon-container">
            <img src="images/mail.png" alt="Email icon">
        </div>
        <h2>Check Your Email</h2>
        <p>Thanks! An email was sent that will ask you to click on a link to reset your password. If you don't get the email, please contact support.</p>
        <div class="button-group">
            <a href="reset_password.php" class="btn">Resend Email</a>
        </div>
    </div>
</body>
</html>
