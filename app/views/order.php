<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Orders</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link rel="stylesheet" href="public/styles/header.css">
    <link rel="stylesheet" href="public/styles/footer.css">
    <link rel="stylesheet" href="public/styles/order.css">
</head>
<body>
    <?php include 'components/header.php'; ?>
    <main class="order-container">
        <h2>Your Orders</h2>
        <?php if (empty($data['orders'])): ?>
            <p>You have no orders.</p>
        <?php else: ?>
            <?php foreach ($data['orders'] as $order): ?>
                <div class="order">
                    <div class="order-header">
                        <span>Order #<?= htmlspecialchars($order['id']) ?></span>
                        <span><?= htmlspecialchars($order['created_at']) ?></span>
                    </div>
                    <div class="order-items">
                        <?php foreach ($order['items'] as $item): ?>
                            <div class="item">
                                <img src="<?= htmlspecialchars($item['image_url']) ?>" alt="<?= htmlspecialchars($item['name']) ?>">
                                <div class="item-info">
                                    <p class="item-name"><?= htmlspecialchars($item['name']) ?></p>
                                    <p>Quantity: <?= htmlspecialchars($item['quantity']) ?></p>
                                    <p>Price: <?= number_format($item['price'], 2) ?>₫</p>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                    <div class="order-footer">
                        <p>Total: <?= number_format($order['total_price'], 2) ?>₫</p>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </main>
    <?php include 'components/footer.php'; ?>
</body>
</html>
