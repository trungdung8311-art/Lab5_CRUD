<?php
ob_start();
?>

<h3 class="mb-3">📦 Danh sách sản phẩm</h3>

<table class="table table-bordered table-hover align-middle">
    <thead class="table-dark">
        <tr>
            <th>ID</th>
            <th>Tên</th>
            <th>Giá</th>
            <th width="180">Hành động</th>
        </tr>
    </thead>

    <tbody>
        <?php foreach ($products as $p): ?>
        <tr>
            <td><?= $p['id'] ?></td>
            <td><?= $p['name'] ?></td>
            <td><?= number_format($p['price']) ?> đ</td>
            <td>
                <a href="index.php?page=product-detail&id=<?= $p['id'] ?>" class="btn btn-info btn-sm">Xem</a>
                <a href="index.php?page=product-edit&id=<?= $p['id'] ?>" class="btn btn-warning btn-sm">Sửa</a>
                <a href="index.php?page=product-delete&id=<?= $p['id'] ?>"
                   class="btn btn-danger btn-sm"
                   onclick="return confirm('Xóa sản phẩm này?')">Xóa</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<?php
$content = ob_get_clean();
$title = "Danh sách sản phẩm";
require 'views/layout.php';
