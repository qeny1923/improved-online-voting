<?php
require_once "session_config.php";
if (isset($_SESSION['user_id'])) {
    header("Location: voter/dashboard.php"); exit();
}
require_once "User.php";
$userObj = new User();

$student_id = $_GET['student_id'] ?? '';
$error = '';
$success = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $code = trim($_POST['code'] ?? '');
    $student_id_post = trim($_POST['student_id'] ?? '');

    if (empty($code) || empty($student_id_post)) {
        $error = "Verification code is required.";
        $student_id = $student_id_post;
    } else {
        if ($userObj->verifyUser($student_id_post, $code)) {
            $success = "Account verified successfully! You can now login.";
        } else {
            $error = "Invalid verification code or account already verified.";
            $student_id = $student_id_post;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verify Account — WMSU Voting System</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        :root { --primary: #7B1113; --primary-dark: #5a0c0e; --gold: #D4A843; --gold-dark: #b8912a; }
        body {
            font-family: 'Inter', 'Segoe UI', Arial, sans-serif;
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
            min-height: 100vh; display: flex; align-items: center; justify-content: center; padding: 20px;
        }
        .container {
            background: white; border-radius: 20px; padding: 40px;
            width: 100%; max-width: 450px;
            box-shadow: 0 25px 60px rgba(0,0,0,0.4); text-align: center;
        }
        .logo { width: 60px; height: 60px; border-radius: 50%; overflow: hidden; margin: 0 auto 20px; border: 3px solid var(--gold); }
        .logo img { width: 100%; height: 100%; object-fit: cover; }
        h1 { font-size: 24px; font-weight: 800; color: var(--primary); margin-bottom: 8px; }
        p.subtitle { color: #718096; font-size: 14px; margin-bottom: 25px; line-height: 1.5; }
        
        .form-group { margin-bottom: 20px; text-align: left; }
        label { display: block; font-weight: 600; color: #2d3748; font-size: 13px; margin-bottom: 8px; }
        input {
            width: 100%; padding: 14px; text-align: center; letter-spacing: 4px;
            border: 2px solid #e2e8f0; border-radius: 10px;
            font-size: 20px; font-weight: 700; transition: all 0.3s; background: #f8fafc; font-family: 'Inter', sans-serif;
        }
        input:focus { border-color: var(--primary); outline: none; background: white; }
        
        .btn { width: 100%; padding: 14px; background: var(--primary); color: white; border: none; border-radius: 10px; font-size: 16px; font-weight: 700; cursor: pointer; transition: all 0.3s; font-family: 'Inter', sans-serif; }
        .btn:hover { background: var(--primary-dark); transform: translateY(-1px); }
        
        .success-box {
            background: #f0fff4; color: #276749; border: 1px solid #9ae6b4;
            border-radius: 10px; padding: 15px; margin-bottom: 20px; font-weight: 600; font-size: 14px;
        }
        .error-box {
            background: #fff5f5; color: #c53030; border: 1px solid #feb2b2;
            border-radius: 10px; padding: 12px 16px; margin-bottom: 20px; font-size: 14px;
        }
        
        .footer-links { margin-top: 25px; font-size: 14px; color: #718096; }
        .footer-links a { color: var(--primary); font-weight: 600; text-decoration: none; }
        
        .alert-info { background: #ebf8ff; border-left: 4px solid #3182ce; padding: 12px; border-radius: 6px; margin-bottom: 20px; font-size: 13px; color: #2b6cb0; text-align: left; }
    </style>
</head>
<body>
<div class="container">
    <div class="logo"><img src="uploads/wmsu_logo.png" alt="WMSU Logo"></div>
    <h1>Verify Your Account</h1>
    <p class="subtitle">We've sent a 6-digit verification code to your WMSU email address.</p>

    <?php if ($success): ?>
        <div class="success-box"><?php echo $success; ?></div>
        <a href="login.php" class="btn" style="display:inline-block; text-decoration:none;">Go to Login</a>
    <?php else: ?>
        <?php if ($error): ?>
            <div class="error-box"><?php echo $error; ?></div>
        <?php endif; ?>

        <div class="alert-info">
            Please check your spam or junk folder if you don't see the email in your inbox.
        </div>

        <form method="POST">
            <input type="hidden" name="student_id" value="<?php echo htmlspecialchars($student_id); ?>">
            <div class="form-group">
                <label>Verification Code</label>
                <input type="text" name="code" placeholder="000000" maxlength="6" autocomplete="off" required autofocus>
            </div>
            <button type="submit" class="btn">Verify Account</button>
        </form>
    <?php endif; ?>

    <div class="footer-links">
        <a href="login.php">Back to Login</a>
    </div>
</div>
</body>
</html>
