<?php
ob_start();
?>

<h3 class="mb-3">➕ Thêm sản phẩm</h3>

<form method="post" action="index.php?page=product-store" class="card p-4">
    <div class="mb-3">
        <label class="form-label">Tên sản phẩm</label>
        <input type="text" name="name" class="form-control" required>
    </div>

    <div class="mb-3">
        <label class="form-label">Giá</label>
        <input type="number" name="price" class="form-control" required>
    </div>

    <button class="btn btn-primary">Lưu</button>
    <a href="index.php?page=product-list" class="btn btn-secondary">Quay lại</a>
</form>

<?php
$content = ob_get_clean();
$title = "Thêm sản phẩm";
require 'views/layout.php';
