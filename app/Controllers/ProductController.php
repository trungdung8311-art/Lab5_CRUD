<?php
namespace App\Controllers;

use App\Models\Product;

class ProductController {

    public function index() {
        $products = (new Product())->all();
        include __DIR__ . '/../../views/product_list.php';
    }

    public function detail() {
        $id = $_GET['id'];
        $product = (new Product())->find($id);
        include __DIR__ . '/../../views/product_detail.php';
    }

    public function delete() {
        $id = $_GET['id'];
        (new Product())->delete($id);
        header("Location: index.php?page=product-list");
    }

    public function create() {
        include __DIR__ . '/../../views/product_add.php';
    }

    public function store() {
        if (empty($_POST['name']) || empty($_POST['price'])) {
            echo "Không được để trống!";
            return;
        }
        (new Product())->insert($_POST);
        header("Location: index.php?page=product-list");
    }

    public function edit() {
        $id = $_GET['id'];
        $product = (new Product())->find($id);
        include __DIR__ . '/../../views/product_edit.php';
    }

    public function update() {
        $id = $_POST['id'];
        (new Product())->update($id, $_POST);
        header("Location: index.php?page=product-list");
    }
}
