<?php
require_once 'app/models/Order.php';

class OrderController extends Controller {
    public function viewOrders() {
        if (!isset($_SESSION['user_id'])) {
            header("Location: /webstore/login");
            exit();
        }
        $userId = $_SESSION['user_id'];
        $orderModel = new Order();
        $orders = $orderModel->getOrdersByUserId($userId);

        foreach ($orders as &$order) {
            $order['items'] = $orderModel->getOrderDetails($order['id']);
        }

        $this->view('order', ['orders' => $orders]);
    }

    public function placeOrder() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!isset($_SESSION['user_id'])) {
                header("Location: /webstore/login");
                exit();
            }
            $userId = $_SESSION['user_id'];
            $cartModel = new Cart();
            $items = $cartModel->getCartItemsByUserId($userId);
            $totalPrice = array_reduce($items, function ($sum, $item) {
                return $sum + $item['price'] * $item['quantity'];
            }, 0);

            if (empty($items)) {
                echo "Cart is empty!";
                exit();
            }

            $orderModel = new Order();
            $orderModel->createOrder($userId, $items, $totalPrice);

            $cartModel->clearCart($userId);

            header("Location: /webstore/order");
            exit();
        } else {
            echo "Invalid request method!";
        }
    }
}
?>
