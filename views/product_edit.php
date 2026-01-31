<?php
ob_start();
?>

<h3 class="mb-3">✏️ Cập nhật sản phẩm</h3>

<form method="post" action="index.php?page=product-update" class="card p-4">
    <input type="hidden" name="id" value="<?= $product['id'] ?>">

    <div class="mb-3">
        <label class="form-label">Tên sản phẩm</label>
        <input type="text" name="name" class="form-control"
               value="<?= $product['name'] ?>" required>
    </div>

    <div class="mb-3">
        <label class="form-label">Giá</label>
        <input type="number" name="price" class="form-control"
               value="<?= $product['price'] ?>" required>
    </div>

    <button class="btn btn-warning">Cập nhật</button>
    <a href="index.php?page=product-list" class="btn btn-secondary">Quay lại</a>
</form>

<?php
$content = ob_get_clean();
$title = "Cập nhật sản phẩm";
require 'views/layout.php';
