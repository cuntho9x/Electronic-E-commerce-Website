<?php
require_once 'config/database.php';

class Cart {
    private $conn;

    public function __construct() {
        // Kết nối đến CSDL thông qua Database class
        $database = new Database();
        $this->conn = $database->connect();
    }

    // Thêm sản phẩm vào giỏ hàng
    public function addToCart($userId, $productId, $quantity) {
        $query = "INSERT INTO cart (user_id, product_id, quantity)
                  VALUES (:user_id, :product_id, :quantity)
                  ON DUPLICATE KEY UPDATE quantity = quantity + VALUES(quantity)";
    
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':user_id', $userId, PDO::PARAM_INT);
        $stmt->bindParam(':product_id', $productId, PDO::PARAM_INT);
        $stmt->bindParam(':quantity', $quantity, PDO::PARAM_INT);
        $stmt->execute();
    }
    

    // Lấy sản phẩm trong giỏ hàng của user
    public function getCartItemsByUserId($userId) {
        $query = "SELECT p.name, p.price, p.image_url, c.quantity, c.product_id, p.quantity AS quantity_available 
                  FROM cart c
                  JOIN products p ON c.product_id = p.id
                  WHERE c.user_id = :user_id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':user_id', $userId, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Cập nhật số lượng sản phẩm trong giỏ hàng
    public function updateProductQuantity($userId, $productId, $quantity) {
        $query = "UPDATE cart SET quantity = :quantity 
                  WHERE user_id = :user_id AND product_id = :product_id";
    
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':user_id', $userId, PDO::PARAM_INT);
        $stmt->bindParam(':product_id', $productId, PDO::PARAM_INT);
        $stmt->bindParam(':quantity', $quantity, PDO::PARAM_INT);
        $stmt->execute();
    }
    
    
    // Xóa sản phẩm trong giỏ hàng
    public function removeProductFromCart($userId, $productId) {
        $query = "DELETE FROM cart WHERE user_id = :user_id AND product_id = :product_id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':user_id', $userId, PDO::PARAM_INT);
        $stmt->bindParam(':product_id', $productId, PDO::PARAM_INT);
        $stmt->execute();
    }

    public function clearCart($userId) {
        $query = "DELETE FROM cart WHERE user_id = :user_id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':user_id', $userId, PDO::PARAM_INT);
        $stmt->execute();
    }
    
    
    

    
   
    
}
?>
