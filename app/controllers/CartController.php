<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}


require_once 'app/models/Cart.php';

class CartController extends Controller {
    public function viewCart($user_id) {
        $cartModel = new Cart();
        $cartItems = $cartModel->getCartItemsByUserId($user_id);

        // Tính tổng giá trị giỏ hàng
        $total = 0;
        foreach ($cartItems as $item) {
            $total += $item['price'] * $item['quantity'];
        }

        // Truyền dữ liệu đến view
        $this->view('cart', ['cartItems' => $cartItems, 'total' => $total]);
    }

    public function addToCart() {
        // Kiểm tra và khởi động session
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

    
        // Kiểm tra xem user đã đăng nhập chưa
        if (!isset($_SESSION['user_id'])) {
            echo "User ID is required.";
            exit();
        }
    
        // Lấy user_id từ session
        $userId = $_SESSION['user_id'];
        $productId = $_POST['product_id'] ?? null;
        $quantity = $_POST['quantity'] ?? 1;
    
        // Kiểm tra product_id và quantity hợp lệ
        if (!$productId || $quantity <= 0) {
            echo "Product ID and quantity are required.";
            exit();
        }
    
        // Thêm sản phẩm vào giỏ hàng
        $cartModel = new Cart();
        $cartModel->addToCart($userId, $productId, $quantity);
    
        // Chuyển hướng về trang giỏ hàng
        header("Location: /webstore/home");
        exit();
    }
    
    
    public function updateCart() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    
        $userId = $_SESSION['user_id'] ?? null;
        $productId = $_POST['product_id'] ?? null;
        $quantity = $_POST['quantity'] ?? null;
    
        if (!$userId || !$productId || !$quantity || $quantity <= 0) {
            echo "Invalid data for updating cart.";
            exit();
        }
    
        // Gọi model để cập nhật số lượng
        $cartModel = new Cart();
        $cartModel->updateProductQuantity($userId, $productId, $quantity);
    
        header("Location: /webstore/cart");
        exit();
    }
    
    
    public function deleteFromCart() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    
        // Lấy user_id từ session
        $userId = $_SESSION['user_id'] ?? null;
    
        // Lấy product_id từ POST
        $productId = $_POST['product_id'] ?? null;
    
        // Kiểm tra input
        if (!$userId || !$productId) {
            echo "Invalid cart operation.";
            exit();
        }
    
        // Xóa sản phẩm
        $cartModel = new Cart();
        $cartModel->removeProductFromCart($userId, $productId);
    
        header("Location: /webstore/cart");
        exit();
        
    }
    
    public function createOrder()
{
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }

    // Check if the user is logged in
    if (!isset($_SESSION['user_id'])) {
        echo "User not logged in.";
        return;
    }

    $userId = $_SESSION['user_id'];

    // Instantiate the Cart model
    $cartModel = new Cart();
    $cartItems = $cartModel->getCartItemsByUserId($userId);

    if (empty($cartItems)) {
        echo "Cart is empty. Cannot place an order.";
        return;
    }

    // Instantiate the Order model
    $orderModel = new Order();
    $orderId = $orderModel->createOrder($userId, $cartItems);

    if ($orderId) {
        // Clear the cart after successful order creation
        $cartModel->clearCart($userId);
        header("Location: /webstore/order");
    } else {
        echo "Failed to create order.";
    }
}

    
}
?>
