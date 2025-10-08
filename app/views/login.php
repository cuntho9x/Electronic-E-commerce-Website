<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start(); // Bắt đầu session nếu chưa bắt đầu
}

if (isset($_SESSION['logged_in']) && $_SESSION['logged_in']) {
    header('Location: /webstore/home'); // Nếu đã đăng nhập, điều hướng về trang Home
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Log In</title>
    <link rel="stylesheet" href="public/styles/login.css">
    <link rel="stylesheet" href="public/styles/footer.css">
    <link rel="stylesheet" href="public/styles/header.css">
</head>
<body>
    <!-- Header -->
    <?php include 'components/header.php'; ?>

    <!-- Main Content -->
    <div class="login-container">
        <div class="login-image">
            <img src="public/images/login.png" alt="Shopping Image">
        </div>
        <div class="login-form">
            <h2>Log in to Exclusive</h2>

            <!-- Hiển thị thông báo lỗi nếu có -->
            <?php if (!empty($data['error'])): ?>
                <div class="error-message" style="color: red; margin-bottom: 10px;">
                    <?php echo htmlspecialchars($data['error']); ?>
                </div>
            <?php endif; ?>

            <form action="/webstore/login/verify" method="POST">
                <div class="form-group">
                    <label for="email">Email </label>
                    <input type="email" id="email" name="email" placeholder="Email " required>
                </div>
                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" placeholder="Password" required>
                </div>
                <button type="submit" class="btn-primary">Log In</button>
                <p class="create-account">
                    <a href="/webstore/signup">Create Account</a>
                </p>
            </form>
        </div>
    </div>

    <!-- Footer -->
    <?php include 'components/footer.php'; ?>
</body>
</html>
