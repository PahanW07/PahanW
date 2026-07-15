<?php session_start(); ?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Login</title>

    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

</head>

<body class="login-body">

<div class="login-wrapper">

    <!-- LEFT VISUAL -->
    <div class="login-left">

        <div class="login-brand">
            <h1>PAHAN</h1>
            <p>Creative Admin System</p>
        </div>

        <div class="login-glow"></div>

    </div>

    <!-- RIGHT FORM -->
    <div class="login-right">

        <form method="POST" action="auth.php" class="login-card">

            <h2>Welcome Back</h2>
            <p>Login to your dashboard</p>

            <div class="input-box">
                <i class="fas fa-envelope"></i>
                <input type="email" name="email" placeholder="Email" required>
            </div>

            <div class="input-box">
                <i class="fas fa-lock"></i>
                <input type="password" name="password" placeholder="Password" required>
            </div>

            <button type="submit" class="login-btn">
                Login
            </button>

            <div class="login-footer">
                <span>© 2026 Pahan Studio</span>
            </div>

        </form>

    </div>

</div>

</body>
</html>