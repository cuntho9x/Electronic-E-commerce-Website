<?php
require_once 'config/database.php';

class Product {
    private $conn;

    public function __construct() {
        $database = new Database();
        $this->conn = $database->connect(); // Kết nối database
    }

    // Lấy sản phẩm Flash Sale
    public function getFlashSaleProducts() {
        $query = "
            SELECT 
                id, 
                name, 
                category, 
                price, 
                reviews, 
                discount_percent, 
                (price * (1 - discount_percent / 100)) AS discount_price, 
                description, 
                image_url 
            FROM products 
            WHERE is_flash_sale = 1
        ";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    

    // Lấy sản phẩm Bestselling
    public function getBestsellingProducts() {
        $query = "SELECT * FROM products WHERE is_bestselling = 1";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Lấy sản phẩm New Arrival
    public function getNewArrivalProducts() {
        $query = "SELECT * FROM products WHERE is_new_arrival = 1";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getProductById($id) {
        $query = "
            SELECT 
                id, 
                name, 
                category, 
                quantity,
                price, 
                discount_percent, 
                (price * (1 - discount_percent / 100)) AS discount_price, 
                description, 
                image_url, 
                reviews 
            FROM products 
            WHERE id = :id
        ";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    
    
}
?>
