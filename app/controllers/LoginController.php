<?php
require_once 'app/core/Controller.php';
require_once 'app/models/User.php';

class LoginController extends Controller {
    public function index($error = '') {
        // Hiển thị trang login với thông báo lỗi nếu có
        $this->view('login', ['error' => $error]);
    }

    public function login() {
        session_start();
    
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $email = trim($_POST['email']);
            $password = trim($_POST['password']);
    
            if (empty($email) || empty($password)) {
                $this->view('login', ['error' => 'Email and Password are required.']);
                return;
            }
    
            $userModel = new User();
            $user = $userModel->checkLogin($email, $password);
    
            if ($user) {
                // Đăng nhập thành công, lưu session
                $_SESSION['logged_in'] = true;
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['user_name'] = $user['name'];
                header('Location: /webstore/home');
                exit();
            } else {
                $this->view('login', ['error' => 'Invalid email or password.']);
            }
        } else {
            $this->index();
        }
    }
    

    public function logout() {
        session_start();
        session_unset(); // Xóa tất cả các biến session
        session_destroy(); // Hủy session
        header('Location: /webstore/login'); // Điều hướng về trang login
        exit();
    }
    
}


class SignUpController extends Controller {
    public function index($error = '') {
        // Hiển thị trang signup với thông báo lỗi nếu có
        $this->view('signup', ['error' => $error]);
    }

    public function register() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $email = trim($_POST['email']);
            $password = trim($_POST['password']);
            $confirmPassword = trim($_POST['confirm_password']);

            // Kiểm tra dữ liệu đầu vào
            if (empty($email) || empty($password) || empty($confirmPassword)) {
                $this->view('signup', ['error' => 'All fields are required.']);
                return;
            }

            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $this->view('signup', ['error' => 'Invalid email format.']);
                return;
            }

            if ($password !== $confirmPassword) {
                $this->view('signup', ['error' => 'Passwords do not match.']);
                return;
            }

            // Gọi model User để đăng ký
            $userModel = new User();
            if ($userModel->emailExists($email)) {
                $this->view('signup', ['error' => 'Email already exists.']);
                return;
            }

            // Hash mật khẩu và lưu vào database
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
            $success = $userModel->register($email, $hashedPassword);

            if ($success) {
                header('Location: /webstore/login'); // Chuyển về trang login
                exit();
            } else {
                $this->view('signup', ['error' => 'Failed to create account. Please try again.']);
            }
        } else {
            $this->index();
        }
    }
}
?>
