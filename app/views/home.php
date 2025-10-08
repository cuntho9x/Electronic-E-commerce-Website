<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link rel="stylesheet" href="public/styles/header.css">
    <link rel="stylesheet" href="public/styles/sidebar.css">
    <link rel="stylesheet" href="public/styles/footer.css">
    <link rel="stylesheet" href="public/styles/home.css">
</head>
<body>
    <!-- Header -->
    <?php include 'components/header.php'; ?>

    <!-- Main Content -->
    <div class="main-container">
        <!-- Sidebar -->
        <?php include 'components/sidebar.php'; ?>

        <!-- Slider -->
        <section class="slider">
            <div class="slide">
                <img src="public/images/maxresdefault.jpg" alt="Slider Image">
                <div class="slide-text">
                    <h2>iPhone 15 Series</h2>
                    <p>Up to 10% off Voucher</p>
                    <a href="#">ShopNow</a>
                </div>
            </div>
        </section>
    </div>

   <!-- Flash Sales -->
    <section class="flash-sales">
        <h2>Flash Sales</h2>
        <div class="products-wrapper">
            <div class="products">
                <?php 
                $flashSaleProducts = array_slice($data['flashSaleProducts'], 0, 8); // Hiển thị tối đa 8 sản phẩm
                foreach ($flashSaleProducts as $product): ?>
                    <div class="product">
                        <img src="<?php echo htmlspecialchars($product['image_url']); ?>" alt="<?php echo htmlspecialchars($product['name']); ?>">
                        <div class="discount-badge">
                            <?php echo $product['discount_percent']; ?>%
                        </div>
                        <div class="product-info">
                            <p><?php echo htmlspecialchars($product['name']); ?></p>
                            <p class="price">
                                $<?php echo number_format($product['discount_price'], 2); ?>
                                <span class="original-price">$<?php echo number_format($product['price'], 2); ?></span>
                            </p>
                            <div class="ratings">
                                <span>⭐⭐⭐⭐⭐</span> <span>(<?= htmlspecialchars($product['reviews']) ?>)</span>
                            </div>

                            <a href="/webstore/detail?id=<?php echo $product['id']; ?>" class="add-to-cart">Add To Cart</a>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>


    </section>


    <!-- Best Selling Product -->
    <!-- Best Selling Product -->
    <section class="best-selling">
        <div class="section-header">
            <h2>Best Selling Products</h2>
            <button class="view-all">View All</button>
        </div>
        <div class="products-wrapper">
            <div class="products">
                <?php 
                $bestsellingProducts = array_slice($data['bestsellingProducts'], 0, 8); // Hiển thị tối đa 8 sản phẩm
                foreach ($bestsellingProducts as $product): ?>
                    <div class="product">
                        <img src="<?php echo htmlspecialchars($product['image_url']); ?>" alt="<?php echo htmlspecialchars($product['name']); ?>">
                        <div class="product-info">
                            <p><?php echo htmlspecialchars($product['name']); ?></p>
                            <p class="price">$<?php echo $product['price']; ?></p>
                            <div class="ratings">
                                <span>⭐⭐⭐⭐⭐</span> <span>(<?= htmlspecialchars($product['reviews']) ?>)</span>
                            </div>
                            <a href="/webstore/detail?id=<?php echo $product['id']; ?>" class="add-to-cart">Add To Cart</a>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>


    <!-- New Arrival -->
    <section class="new-arrival">
        <h2>New Arrival</h2>
        <div class="arrival-grid">
            <?php foreach ($data['newArrivalProducts'] as $product): ?>
                <div class="arrival-item small">
                    <img src="<?php echo htmlspecialchars($product['image_url']); ?>" alt="<?php echo htmlspecialchars($product['name']); ?>">
                    <div class="arrival-content">
                        <h3><?php echo htmlspecialchars($product['name']); ?></h3>
                        <p><?php echo htmlspecialchars($product['description']); ?></p>
                        <a href="/webstore/detail?id=<?php echo $product['id']; ?>" class="shop-now">Shop Now</a>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </section>

    <!-- Services -->
    <section class="services">
        <div class="service">
            <div class="icon">
                <i class="fas fa-shipping-fast"></i>
            </div>
            <h3>FREE AND FAST DELIVERY</h3>
            <p>Free delivery for all orders over $140</p>
        </div>
        <div class="service">
            <div class="icon">
                <i class="fas fa-headset"></i>
            </div>
            <h3>24/7 CUSTOMER SERVICE</h3>
            <p>Friendly 24/7 customer support</p>
        </div>
        <div class="service">
            <div class="icon">
                <i class="fas fa-undo-alt"></i>
            </div>
            <h3>MONEY BACK GUARANTEE</h3>
            <p>We return money within 30 days</p>
        </div>
    </section>

    <!-- Footer -->
    <?php include 'components/footer.php'; ?>
</body>
</html>
