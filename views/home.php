<?php
ob_start();
?>

<div class="row align-items-center">
    <div class="col-md-6">
        <h1 class="fw-bold mb-3">🚀 Mini MVC Project</h1>
        <p class="text-muted">
            Đây là project thực hành mô hình <strong>MVC với Composer</strong>,
            sử dụng <strong>PDO</strong>, <strong>Bootstrap 5</strong>
            và tổ chức code giống Laravel.
        </p>

        <div class="mt-4">
            <a href="index.php?page=product-list" class="btn btn-primary me-2">
                📦 Xem danh sách sản phẩm
            </a>
            <a href="index.php?page=product-add" class="btn btn-success">
                ➕ Thêm sản phẩm
            </a>
        </div>
    </div>

    <div class="col-md-6 text-center">
        <img src="https://cdn-icons-png.flaticon.com/512/2721/2721293.png"
             class="img-fluid"
             style="max-height:300px"
             alt="MVC">
    </div>
</div>

<hr class="my-5">

<div class="row text-center">
    <div class="col-md-4">
        <div class="card shadow-sm">
            <div class="card-body">
                <h5 class="card-title">MVC</h5>
                <p class="card-text">Tách Model – View – Controller rõ ràng</p>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card shadow-sm">
            <div class="card-body">
                <h5 class="card-title">CRUD</h5>
                <p class="card-text">Thêm – Sửa – Xóa – Xem chi tiết</p>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card shadow-sm">
            <div class="card-body">
                <h5 class="card-title">PDO</h5>
                <p class="card-text">Prepared Statement – Chống SQL Injection</p>
            </div>
        </div>
    </div>
</div>

<?php
$content = ob_get_clean();
$title = "Trang chủ";
require 'views/layout.php';
