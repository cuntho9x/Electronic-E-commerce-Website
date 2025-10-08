<?php
require_once 'config/database.php';

class Controller {
    protected $db;

    public function __construct() {
        // Sử dụng phương thức connect() thay vì getConnection()
        $database = new Database();
        $this->db = $database->connect();
    }

    // Hàm load view
    public function view($view, $data = []) {
        $viewPath = "app/views/$view.php";
        if (file_exists($viewPath)) {
            extract($data);
            require_once $viewPath;
        } else {
            echo "View not found!";
        }
    }
    
}
?>
