<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start(); // Bắt đầu session nếu chưa bắt đầu
}
?>


<div class="top-banner">
    <p>Back To School Sale For All Laptop And Free Express Delivery - OFF 10%! <a href="#">ShopNow</a></p>
</div>

<div class="navbar">
    <a href="/webstore" class="logo">Exclusive</a>
    
    <div class="search-box">
        <input type="text" placeholder="What are you looking for?">
        <button><i class="fas fa-search"></i></button>
    </div>

    <div class="icons">
        <?php if (isset($_SESSION['logged_in']) && $_SESSION['logged_in']): ?>
            <!-- Hiển thị Cart và User Menu cho user đã đăng nhập -->
            <a href="/webstore/cart">
                <i class="fas fa-shopping-cart"></i>
            </a>
            <div class="user-menu">
                <a href="#"><i class="fas fa-user"></i> <?php echo htmlspecialchars($_SESSION['user_name']); ?></a>
                <div class="dropdown">
                    <a href="/webstore/usermanager"><i class="fas fa-user"></i> My Account</a>
                    <a href="/webstore/order"><i class="fas fa-box"></i> Orders</a>
                    <a href="/webstore/login/logout"><i class="fas fa-sign-out-alt"></i> Logout</a>
                </div>
            </div>
        <?php else: ?>
            <!-- Hiển thị Sign In khi chưa đăng nhập -->
            <a href="/webstore/login" class="btn-signin">Sign In</a>
        <?php endif; ?>
    </div>
</div>
