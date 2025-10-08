<?php
require_once 'config/database.php';
require_once 'app/core/Controller.php'; 
require_once 'app/controllers/HomeController.php';
require_once 'app/controllers/LoginController.php';
require_once 'app/controllers/CartController.php';
require_once 'app/controllers/DetailController.php';
require_once 'app/controllers/UserController.php';
require_once 'app/controllers/ProductController.php'; 
require_once 'app/controllers/OrderController.php'; 


if (session_status() === PHP_SESSION_NONE) {
    session_start(); // Bắt đầu session nếu chưa có
}
// Lấy URL từ trình duyệt
$request = $_SERVER['REQUEST_URI'];

// Xóa đường dẫn gốc (`/webstore/`) để xử lý đúng route
$base_path = '/webstore';
$request = str_replace($base_path, '', $request);

// Điều hướng đến các controller phù hợp
switch ($request) {
    case '/':
    case '/home':
        $controller = new HomeController();
        $controller->index();
        break;

    case '/login':
        $controller = new LoginController();
        $controller->index();
        break;

    case '/login/verify':
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $controller = new LoginController();
            $controller->login();
        }
        break;

    case '/login/logout':
        $controller = new LoginController();
        $controller->logout();
        break;

    // Cart Routes
    case '/cart/add':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $controller = new CartController();
            $controller->addToCart();
        }
        break;
    
    case '/cart/update':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $controller = new CartController();
            $controller->updateCart();
        }
        break;
    
    case '/cart/delete':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $controller = new CartController();
            $controller->deleteFromCart();
        } else {
            echo "Invalid request method.";
            exit();
        }
        break;
        

    // Route chính xác cho /cart
    case '/cart':
        if (isset($_SESSION['user_id'])) {
            $controller = new CartController();
            $controller->viewCart($_SESSION['user_id']);
        } else {
            echo "User ID is required.";
        }
        break;

    case '/cart/add':
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $controller = new CartController();
            $controller->addToCart();
        }
        break;
    
    case '/cart/create':
        $controller = new OrderController();
        $controller->placeOrder();
        break;
    
    // Route tách biệt bằng regex cho các trang con của cart
    case (preg_match('/^\/cart\/.*/', $request) ? true : false):
        echo "Invalid cart operation.";
        break;
    
    
    
    case '/order':
        $controller = new OrderController();
        $controller->viewOrders();
        break;
        
            
    //detail 
    case (preg_match('/\/detail\?id=\d+/', $request) ? true : false):
        $controller = new DetailController();
        $id = $_GET['id'] ?? null; // Lấy tham số id từ URL
        if ($id) {
            $controller->showDetail($id);
        } else {
            echo "Invalid product ID.";
        }
        break;
      
    // users
    case '/usermanager':
        $controller = new UserController();
        $controller->index();
        break;

    case '/signup':
        $controller = new SignUpController();
        $controller->index();
        break;

    case '/signup/register':
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $controller = new SignUpController();
            $controller->register();
        }
        break;

    // Product Routes
    case '/product/flash-sale':
        $controller = new ProductController();
        $controller->flashSale();
        break;

    case '/product/bestselling':
        $controller = new ProductController();
        $controller->bestselling();
        break;

    case '/product/new-arrival':
        $controller = new ProductController();
        $controller->newArrival();
        break;

    

    default:
        http_response_code(404);
        echo "Page not found.";
        break;
}
?>
