<?php
require_once 'app/core/Controller.php';
require_once 'app/models/Product.php';

class HomeController extends Controller {
    private $productModel;

    public function __construct() {
        $this->productModel = new Product(); // Tạo đối tượng từ model Product
    }

    public function index() {
        // Lấy dữ liệu từ model
        $flashSaleProducts = $this->productModel->getFlashSaleProducts();
        $bestsellingProducts = $this->productModel->getBestsellingProducts();
        $newArrivalProducts = $this->productModel->getNewArrivalProducts();

        // Truyền dữ liệu sang view Home
        $this->view('home', [
            'flashSaleProducts' => $flashSaleProducts,
            'bestsellingProducts' => $bestsellingProducts,
            'newArrivalProducts' => $newArrivalProducts
        ]);
    }
}
?>
