<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($data['product']['name']); ?> - Product Detail</title>
    <link rel="stylesheet" href="public/styles/header.css">
    <link rel="stylesheet" href="public/styles/footer.css">
    <link rel="stylesheet" href="public/styles/productDetail.css">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
</head>
<body>
    <?php include 'components/header.php'; ?>

    <main class="product-detail-container">
        <div class="product-detail">
            <!-- Product Images -->
            <div class="product-images">
                <div class="main-image">
                    <img src="<?php echo htmlspecialchars($data['product']['image_url']); ?>" alt="<?php echo htmlspecialchars($data['product']['name']); ?>">
                </div>
            </div>

            <!-- Product Info -->
            <div class="product-info">
                <h1><?php echo htmlspecialchars($data['product']['name']); ?></h1>
                <p class="rating">
                    <span>⭐⭐⭐⭐⭐</span>
                    <span>(<?= htmlspecialchars($product['reviews']) ?> Reviews)</span>
                </p>

                <p class="price">
                    $<?php echo number_format($product['price'], 2); ?>
                    <?php if ($product['discount_percent'] > 0): ?>
                        <span class="original-price">$<?php echo number_format($product['price'] * (1 + $product['discount_percent'] / 100), 2); ?></span>
                    <?php endif; ?>
                </p>
                <p class="description">
                    <?php echo htmlspecialchars($data['product']['description']); ?>
                </p>

                <!-- Colours -->
                <div class="options">
                    <div class="colours">
                        <p>Colours:</p>
                        <button class="colour-option red"></button>
                        <button class="colour-option blue"></button>
                    </div>


                </div>

               
                <!-- Quantity and Add to Cart -->
                <div class="cart-actions">
                    <div class="quantity">
                        <button type="button" onclick="updateQuantity(-1)">-</button>
                        <input type="number" id="quantity" value="1" min="1">
                        <button type="button" onclick="updateQuantity(1)">+</button>
                    </div>

                    <?php if ($data['product']['quantity'] > 0): ?>
                        <form action="/webstore/cart/add" method="POST">
                            <input type="hidden" name="product_id" value="<?php echo $data['product']['id']; ?>">
                            <input type="hidden" id="quantity_input" name="quantity" value="1">
                            <button type="submit" class="btn-primary">Add to cart</button>
                        </form>

                    <?php else: ?>
                        <button class="btn-primary" disabled>Sold Out</button>
                    <?php endif; ?>

                    <button class="btn-secondary"><i class="fas fa-heart"></i></button>
                </div>


                <!-- Additional Info -->
                <div class="additional-info">
                    <p><i class="fas fa-truck"></i> Free Delivery</p>
                    <p>Enter your postal code for Delivery Availability</p>
                    <p><i class="fas fa-sync-alt"></i> Return Delivery</p>
                    <p>Free 30 Days Delivery Returns. <a href="#">Details</a></p>
                </div>
            </div>
        </div>
    </main>

    <?php include 'components/footer.php'; ?>

    <script>
        // Update quantity
        function updateQuantity(value) {
            const quantityInput = document.getElementById('quantity');
            const hiddenInput = document.getElementById('quantity_input');
            let currentQuantity = parseInt(quantityInput.value);

            currentQuantity = isNaN(currentQuantity) ? 1 : currentQuantity;
            currentQuantity += value;

            if (currentQuantity < 1) currentQuantity = 1;

            quantityInput.value = currentQuantity;
            hiddenInput.value = currentQuantity;
        }
    </script>
</body>
</html>
