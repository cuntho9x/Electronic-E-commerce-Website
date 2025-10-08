<?php
require_once 'config/database.php';

class User {
    private $conn; // Thuộc tính kết nối cơ sở dữ liệu

    public function __construct() {
        $database = new Database(); // Tạo một đối tượng từ lớp Database
        $this->conn = $database->connect(); // Lấy kết nối PDO từ phương thức connect()
    }

    public function checkLogin($email, $password) {
        $query = "SELECT id, name, password FROM users WHERE email = :email";
        $stmt = $this->conn->prepare($query); // Sử dụng $this->conn để truy vấn
        $stmt->bindParam(':email', $email);
        $stmt->execute();
    
        $user = $stmt->fetch(PDO::FETCH_ASSOC);
    
        if ($user && password_verify($password, $user['password'])) {
            // Mật khẩu khớp, trả về thông tin user
            return $user;
        }
    
        // Nếu không khớp
        return false;
    }

    // Kiểm tra xem email đã tồn tại chưa
    public function emailExists($email) {
        $query = "SELECT id FROM users WHERE email = :email";
        $stmt = $this->conn->prepare($query); // Sử dụng $this->conn
        $stmt->bindParam(':email', $email);
        $stmt->execute();

        return $stmt->rowCount() > 0;
    }

    // Đăng ký tài khoản mới
    public function register($email, $hashedPassword) {
        $query = "INSERT INTO users (email, password) VALUES (:email, :password)";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':email', $email);
        $stmt->bindParam(':password', $hashedPassword);

        return $stmt->execute();
    }
}
