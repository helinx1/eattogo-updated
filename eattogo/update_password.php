<?php
require_once 'db_connect.php';
if (session_status() === PHP_SESSION_NONE) session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $new_password = $_POST['new_password'];
    $confirm_password = $_POST['confirm_password'];

    if (!isset($_SESSION['email_verified_for_reset'])) {
        $_SESSION['toast'] = ['type'=>'error','message'=>'Unauthorized access. Please go through the password reset process.','duration'=>5000];
        header("Location: reset_password.php");
        exit();
    }

    $email = $_SESSION['email_verified_for_reset'];

    // Validate passwords match
    if ($new_password !== $confirm_password) {
        $_SESSION['toast'] = ['type'=>'warning','message'=>'New password and confirmation do not match.','duration'=>5000];
        header("Location: update_password.php"); // Redirect back to update_password.php
        exit();
    }

    // Check if email exists
    $stmt = $conn->prepare("SELECT customer_id, password FROM customer WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();
        
        // Check if new password is same as old password
        if (password_verify($new_password, $user['password'])) {
            $_SESSION['toast'] = ['type'=>'warning','message'=>'New password must be different from your current password.','duration'=>5000];
            header("Location: update_password.php"); // Redirect back to update_password.php
            exit();
        }
        
        $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
        $stmt = $conn->prepare("UPDATE customer SET password = ? WHERE customer_id = ?");
        $stmt->bind_param("si", $hashed_password, $user['customer_id']);
        $stmt->execute();
        $stmt->close();

        unset($_SESSION['email_verified_for_reset']); // Clear the session variable
        $_SESSION['toast'] = ['type'=>'success','message'=>'Password updated successfully! Please login.','duration'=>4000];
        header('Location: login.php');
        exit();
    } else {
        $_SESSION['toast'] = ['type'=>'error','message'=>'Email address not found for reset.','duration'=>5000];
        header("Location: reset_password.php");
        exit();
    }
} else {
    // If accessed directly without POST, check if email is verified for reset
    if (!isset($_SESSION['email_verified_for_reset'])) {
        $_SESSION['toast'] = ['type'=>'error','message'=>'Unauthorized access. Please go through the password reset process.','duration'=>5000];
        header("Location: reset_password.php");
        exit();
    }
    // If email is verified, display the form to update password
    // The form itself will be in update_password.php, which I will modify next.
    // For now, just ensure the script doesn't proceed without verification.
}
$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update Password - Eat To Go</title>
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

        .update-container {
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
            color: #ffd166;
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

        label {
            display: block;
            text-align: left;
            margin-bottom: 8px;
            font-size: 0.95rem;
            color: rgba(255,255,255,0.9);
            font-weight: 500;
        }

        .icon-container {
            text-align: center;
            margin-bottom: 20px;
        }

        .icon-container img {
            width: 80px;
            height: 80px;
        }

        .description {
            text-align: center;
            color: rgba(255,255,255,0.8);
            font-size: 0.95rem;
            margin-bottom: 20px;
            line-height: 1.5;
        }
    </style>
</head>
<body>
    <div class="update-container">
        <form action="update_password.php" method="POST">
            <div class="icon-container">
                <img src="images/mail.png" alt="Password icon">
            </div>
            <h2>Set New Password</h2>
            <p class="description">Please enter your new password.</p>
            <input type="password" id="new_password" name="new_password" placeholder="New Password" required>
            <input type="password" id="confirm_password" name="confirm_password" placeholder="Confirm New Password" required>
            <button type="submit">Update Password</button>
        </form>
    </div>
    <?php include 'toast.php'; ?>
</body>
</html>
?>
