# Add Email Verification in Forget Password

## Steps to Complete

- [x] Modify send_reset_email.php: Add check for is_verified=1 before sending reset email. If not verified, show error and redirect to reset_password.php.
- [x] Test the forget password flow to ensure unverified users cannot reset password.
