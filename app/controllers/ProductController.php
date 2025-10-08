<?php
require_once 'app/core/Controller.php';
require_once 'app/models/Product.php';

class ProductController extends Controller {
    private $productModel;

    public function __construct() {
        $this->productModel = new Product(); // Khởi tạo Product Model
    }

    // Lấy sản phẩm Flash Sale
    public function flashSale() {
        $flashSaleProducts = $this->productModel->getFlashSaleProducts();
        $this->view('flash_sale', ['products' => $flashSaleProducts]);
    }

    // Lấy sản phẩm Bestselling
    public function bestselling() {
        $bestsellingProducts = $this->productModel->getBestsellingProducts();
        $this->view('bestselling', ['products' => $bestsellingProducts]);
    }

    // Lấy sản phẩm New Arrival
    public function newArrival() {
        $newArrivalProducts = $this->productModel->getNewArrivalProducts();
        $this->view('new_arrival', ['products' => $newArrivalProducts]);
    }

    
}
?>
