<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cart</title>
    <link rel="stylesheet" href="public/styles/cart.css">
    <link rel="stylesheet" href="public/styles/header.css">
    <link rel="stylesheet" href="public/styles/footer.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
</head>
<body>
    <?php include 'components/header.php'; ?>

    <main class="cart-container">
        <h2>Shopping Cart</h2>
        
        <?php if (empty($data['cartItems'])): ?>
            <p>Your cart is empty.</p>
        <?php else: ?>
        <table class="cart-table">
            <thead>
                <tr>
                    <th>Product</th>
                    <th>Price</th>
                    <th>Quantity</th>
                    <th>Subtotal</th>
                    <th>Delete</th>

                </tr>
            </thead>
            <tbody>
                <?php 
                $total = 0;
                foreach ($data['cartItems'] as $item): 
                    $subtotal = $item['price'] * $item['quantity'];
                    $total += $subtotal;
                ?>
                <tr>
                    <td>
                        <div class="product-info">
                            <img src="<?php echo isset($item['image_url']) ? htmlspecialchars($item['image_url']) : 'public/images/default.png'; ?>" 
                                alt="<?php echo isset($item['name']) ? htmlspecialchars($item['name']) : 'No name'; ?>">
                            <p><?php echo isset($item['name']) ? htmlspecialchars($item['name']) : 'No name'; ?></p>
                        </div>
                    </td>
                    <td>$<?php echo isset($item['price']) ? number_format($item['price'], 2) : '0.00'; ?></td>
                    <td>
                        <form action="/webstore/cart/update" method="POST">
                            <input type="hidden" name="product_id" value="<?php echo isset($item['product_id']) ? $item['product_id'] : ''; ?>">
                            <input type="hidden" name="user_id" value="<?php echo isset($_GET['user_id']) ? $_GET['user_id'] : ''; ?>">
                            <select name="quantity" onchange="this.form.submit()">
                                <?php 
                                $quantity = isset($item['quantity']) ? $item['quantity'] : 1;
                                $available = isset($item['quantity_available']) ? $item['quantity_available'] : 1;
                                for ($i = 1; $i <= $available; $i++): ?>
                                    <option value="<?php echo $i; ?>" <?php echo ($i == $quantity) ? 'selected' : ''; ?>>
                                        <?php echo $i; ?>
                                    </option>
                                <?php endfor; ?>
                            </select>
                        </form>
                    </td>
                    <td>$<?php echo number_format($subtotal, 2); ?></td>
                    <td>
                    <form action="/webstore/cart/delete" method="POST">
                        <input type="hidden" name="product_id" value="<?php echo isset($item['product_id']) ? $item['product_id'] : ''; ?>">
                        <button type="submit" class="btn-delete" onclick="return confirm('Are you sure you want to remove this product?');">
                            <i class="fas fa-trash-alt"></i>
                        </button>
                    </form>
                    </td>

                </tr>
                <?php endforeach; ?>
            </tbody>


        </table>
        
        <div class="cart-summary">
            <div class="shipping-info-form">
                <h3>Thông tin vận chuyển</h3>
                <form action="/webstore/cart/create" method="POST">
                    <label for="name">Họ và tên</label>
                    <input type="text" id="name" name="name" placeholder="Nhập họ và tên" required>

                    <label for="phone">Số điện thoại</label>
                    <input type="text" id="phone" name="phone" placeholder="Nhập số điện thoại" required>

                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" placeholder="Nhập địa chỉ email" required>

                    <label for="address">Địa chỉ</label>
                    <input type="text" id="address" name="address" placeholder="Nhập địa chỉ cụ thể" required>

                    <h4>Hình thức thanh toán</h4>
                    <label>
                        <input type="radio" name="payment_method" value="cod" checked>
                        COD - Thanh toán khi nhận hàng
                    </label>
                    <label>
                        <input type="radio" name="payment_method" value="bank_transfer">
                        Chuyển khoản ngân hàng
                    </label>

                    <form action="/webstore/orders/create" method="POST">
                        <button type="submit" class="btn-primary">Place Order</button>
                    </form>


                </form>
            </div>

            <div class="total">
                <h3>Cart Total</h3>
                <p>Subtotal: <span>$<?php echo number_format($total, 2); ?></span></p>
                <p>Shipping: <span>Free</span></p>
                <p>Total: <span>$<?php echo number_format($total, 2); ?></span></p>
                
            </div>
        </div>
        <?php endif; ?>
    </main>

    <?php include 'components/footer.php'; ?>
</body>
</html>
