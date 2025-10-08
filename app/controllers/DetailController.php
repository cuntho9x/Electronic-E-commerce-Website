<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
require_once 'app/models/Product.php';

class DetailController extends Controller {
    public function showDetail($id) {
        $productModel = new Product();
        $product = $productModel->getProductById($id);

        if ($product) {
            $this->view('detail', ['product' => $product]);
        } else {
            echo "Product not found!";
        }
    }

    public function addToCart() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $productId = $_POST['product_id'];
            $quantity = $_POST['quantity'];
            $userId = $_SESSION['user_id'] ?? null;
    
            if ($userId && $productId && $quantity > 0) {
                // Tạo instance của Cart model
                $cartModel = new Cart();
                $cartModel->addToCart($userId, $productId, $quantity);
    
                // Chuyển hướng về trang giỏ hàng
                header("Location: /webstore/cart?user_id={$userId}");
                exit();
            } else {
                echo "Please log in to add products to your cart!";
                exit();
            }
        }
    }
    
}

?>
