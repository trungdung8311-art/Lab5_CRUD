<?php
ob_start();
?>

<h3 class="mb-3">📄 Chi tiết sản phẩm</h3>

<div class="card p-4">
    <p><strong>ID:</strong> <?= $product['id'] ?></p>
    <p><strong>Tên:</strong> <?= $product['name'] ?></p>
    <p><strong>Giá:</strong> <?= number_format($product['price']) ?> đ</p>

    <a href="index.php?page=product-list" class="btn btn-secondary">Quay lại</a>
</div>

<?php
$content = ob_get_clean();
$title = "Chi tiết sản phẩm";
require 'views/layout.php';
