<?php
ob_start();
session_start();
include 'db_connect.php';

require 'vendor/autoload.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']);

    if (empty($email)) {
        $_SESSION['error'] = 'Email address is required.';
        header('Location: reset_password.php');
        exit();
    }

    // Check if email exists (no longer requires is_verified = 1)
    $stmt = $conn->prepare("SELECT customer_id FROM customer WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        // Generate a 6-digit verification code
        $verification_code = str_pad(random_int(0, 999999), 6, '0', STR_PAD_LEFT);

        // Store the verification code in the database
        $stmt = $conn->prepare("UPDATE customer SET verification_code = ? WHERE email = ?");
        $stmt->bind_param("ss", $verification_code, $email);
        $stmt->execute();
        $stmt->close();

        // Send verification email
        $mail = new PHPMailer(true);
        try {
            // Server settings
            $mail->isSMTP();
            $mail->Host       = 'smtp.gmail.com';
            $mail->SMTPAuth   = true;
            $mail->Username   = 'helinxml@gmail.com'; // Replace with your email
            $mail->Password   = 'dqsscudldmvqapay';   // App password, not normal password
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
            $mail->Port       = 587;

            // Recipients
            $mail->setFrom('helinxml@gmail.com', 'Eat To Go');
            $mail->addAddress($email);

            // Content
            $mail->isHTML(true);
            $mail->Subject = 'Password Reset Verification Code';
            $mail->Body    = '
                <p>Your password reset verification code is:</p>
                <h2 style="color:#FFCE1B; font-size:22px;">' . $verification_code . '</h2>
                <p>Please enter this code on the verification page to reset your password.</p>
            ';
            $mail->AltBody = 'Your password reset verification code is: ' . $verification_code;

            $mail->send();

            $_SESSION['email_for_reset'] = $email;
            $_SESSION['success'] = 'A verification code has been sent to your email address.';
            header('Location: verify_reset_code.php');
            exit();
        } catch (Exception $e) {
            error_log("Mailer Error: {$mail->ErrorInfo}");
            $_SESSION['error'] = 'Unable to send email. Please try again later.';
            header('Location: reset_password.php');
            exit();
        }
    } else {
        $_SESSION['error'] = 'No account found with that email address.';
        header('Location: reset_password.php');
        exit();
    }
} else {
    header('Location: reset_password.php');
    exit();
}

$conn->close();
?>
