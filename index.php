<?php
require 'vendor/autoload.php';

use App\Controllers\HomeController;
use App\Controllers\ProductController;

$page = $_GET['page'] ?? 'home';

switch ($page) {

    /* ========= HOME ========= */
    case 'home':
        (new HomeController())->index();
        break;

    /* ========= PRODUCT LIST ========= */
    case 'product-list':
        (new ProductController())->index();
        break;

    /* ========= PRODUCT DETAIL ========= */
    case 'product-detail':
        (new ProductController())->detail();
        break;

    /* ========= ADD ========= */
    case 'product-add':
        (new ProductController())->create();
        break;

    case 'product-store':
        (new ProductController())->store();
        break;

    /* ========= EDIT ========= */
    case 'product-edit':
        (new ProductController())->edit();
        break;

    case 'product-update':
        (new ProductController())->update();
        break;

    /* ========= DELETE ========= */
    case 'product-delete':
        (new ProductController())->delete();
        break;

    /* ========= 404 ========= */
    default:
        echo "<h3>404 - Page Not Found</h3>";
        break;
}
