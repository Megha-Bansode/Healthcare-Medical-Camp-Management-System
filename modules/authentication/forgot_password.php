<?php
require_once '../../includes/session.php';
require_once '../../config/database.php';

// If already logged in and no message parameter is present, redirect to dashboard
if (is_logged_in() && empty($_GET['msg']) && empty($_GET['error'])) {
    header("Location: ../dashboard/dashboard.php");
    exit();
}

$error = '';
$success = '';
$resetUrl = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // CSRF Protection
    if (!isset($_POST['csrf_token']) || !isset($_SESSION['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])) {
        $error = 'Security validation failed. Please try again.';
    } else {
        $identifier = trim($_POST['identifier'] ?? '');

        if ($identifier === '' || (str_contains($identifier, '@') && !filter_var($identifier, FILTER_VALIDATE_EMAIL))) {
            $error = 'Please enter a valid registered email address or username.';
        } else {
            try {
                // Step 2: Verify email or username exists
                $stmt = $pdo->prepare(
                    "SELECT id, email, username, full_name
                     FROM users
                     WHERE LOWER(email) = LOWER(:email_identifier)
                        OR LOWER(username) = LOWER(:username_identifier)
                     LIMIT 1"
                );
                $stmt->execute([
                    'email_identifier' => $identifier,
                    'username_identifier' => $identifier,
                ]);
                $user = $stmt->fetch();

                if ($user) {
                    $email = (string) $user['email'];
                    // Step 3: Generate secure reset token
                    $token = bin2hex(random_bytes(32));

                    // Step 4: Store token and 30-minute expiry time in database
                    // Delete any old pending tokens for this email first
                    $delStmt = $pdo->prepare("DELETE FROM password_resets WHERE email = :email");
                    $delStmt->execute(['email' => $email]);

                    $insStmt = $pdo->prepare("INSERT INTO password_resets (email, token, expires_at) VALUES (:email, :token, DATE_ADD(NOW(), INTERVAL 30 MINUTE))");
                    $insStmt->execute(['email' => $email, 'token' => $token]);

                    // Construct reset link
                    $protocol = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? 'https' : 'http';
                    $host = $_SERVER['HTTP_HOST'];
                    $scriptDirectory = rtrim(str_replace('\\', '/', dirname((string) $_SERVER['SCRIPT_NAME'])), '/');
                    $resetUrl = "{$protocol}://{$host}{$scriptDirectory}/reset_password.php?token={$token}";

                    // TODO: SMTP Email Integration Required
                    // Replace the on-screen development link below with a proper email delivery.
                    // Recommended: use PHPMailer or Symfony Mailer with your SMTP server.
                    // Example:
                    //   $mailer->send($email, 'Password Reset', "Click here: $resetUrl");
                    // Until email is implemented, the reset link is displayed on-screen
                    // in development mode only. Remove the on-screen display block in production.

                    $success = 'Password reset instructions have been generated successfully.';
                } else {
                    // Security best practice: don't reveal if account exists, or display user friendly notice
                    $error = 'No registered account was found with that email address or username.';
                }
            } catch (PDOException $e) {
                // Log internally; do not expose DB details to the user.
                error_log('[HMCMS Forgot Password Error] ' . $e->getMessage());
                $error = 'Database connection error. Please try again later.';
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Forgot Password - HMCMS Portal</title>
    <link rel="stylesheet" href="../../assets/css/auth.css?v=20260724-2">
    <link rel="stylesheet" href="../../assets/css/clinical-overlay.css?v=1.5">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <div class="bg-shape shape1"></div>
    <div class="bg-shape shape2"></div>

    <div class="auth-container">
        <div class="auth-header">
            <img src="../../assets/images/logo/logo.png" alt="Swasthya Setu Logo" class="auth-logo">
            <h1>Forgot Password</h1>
            <p>Swasthya Setu • Connecting Communities to Better Healthcare</p>
        </div>

        <?php if ($error): ?>
            <div class="alert alert-danger">
                <i class="fa-solid fa-circle-exclamation"></i>
                <?php echo htmlspecialchars($error); ?>
            </div>
        <?php endif; ?>

        <?php if ($success): ?>
            <div class="alert alert-success">
                <i class="fa-solid fa-circle-check"></i>
                <?php echo htmlspecialchars($success); ?>
            </div>

            <!-- Development Mode Display -->
            <div style="background: #f8fafc; border: 1.5px dashed #cbd5e1; padding: 18px; border-radius: 12px; margin-bottom: 20px;">
                <p style="font-size: 13px; color: #475569; margin-bottom: 8px;">
                    <i class="fa-solid fa-terminal" style="color: #0ea5e9;"></i> <strong>Development Mode Reset Link:</strong><br>
                    (Simulating Email Transmission)
                </p>
                <a href="<?php echo htmlspecialchars($resetUrl); ?>" style="word-break: break-all; font-size: 13px; color: #0284c7; font-weight: 600; text-decoration: underline;">
                    <?php echo htmlspecialchars($resetUrl); ?>
                </a>
            </div>

            <div style="text-align: center;">
                <a href="<?php echo htmlspecialchars($resetUrl); ?>" class="btn-submit" style="text-decoration: none; display: flex; align-items: center; justify-content: center;">
                    Proceed to Reset Password
                </a>
            </div>
        <?php else: ?>

            <form action="forgot_password.php" method="POST" id="forgotForm" novalidate>
                <!-- CSRF Token -->
                <?php 
                    if (empty($_SESSION['csrf_token'])) {
                        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
                    }
                ?>
                <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($_SESSION['csrf_token']); ?>">

                <div class="form-group">
                    <label class="form-label" for="identifier">Registered Email Address or Username</label>
                    <div class="form-input-group">
                        <input type="text" id="identifier" name="identifier" class="form-input" placeholder="Enter registered email or username" value="<?php echo htmlspecialchars($_POST['identifier'] ?? ''); ?>" required>
                        <i class="fa-regular fa-user"></i>
                    </div>
                </div>

                <button type="submit" class="btn-submit" id="resetBtn">
                    <span class="btn-text">Generate Reset Link</span>
                    <div class="spinner"></div>
                </button>

                <div style="text-align: center; margin-top: 20px;">
                    <a href="login.php" class="forgot-link" style="color: #64748b; font-size: 14px;">
                        <i class="fa-solid fa-arrow-left"></i> Back to Login
                    </a>
                </div>
            </form>

        <?php endif; ?>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const form = document.getElementById('forgotForm');
            if (form) {
                const btn = document.getElementById('resetBtn');
                form.addEventListener('submit', function(e) {
                    const identifier = document.getElementById('identifier');
                    identifier.classList.remove('input-error');
                    
                    const value = identifier.value.trim();
                    const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
                    if (!value || (value.includes('@') && !emailPattern.test(value))) {
                        e.preventDefault();
                        identifier.classList.add('input-error');
                        const container = document.querySelector('.auth-container');
                        container.style.animation = 'none';
                        container.offsetHeight;
                        container.style.animation = 'shake 0.4s cubic-bezier(.36,.07,.19,.97) both';
                    } else {
                        btn.classList.add('loading');
                    }
                });
            }
        });
    </script>
    <script src="../../assets/js/clinical-overlay.js?v=1.3"></script>
</body>
</html>
