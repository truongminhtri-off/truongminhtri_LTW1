<?php
require_once __DIR__ . "/functions/common.php";

// Danh sách Laptop (10 sản phẩm)
$products_C1 = [
    ["id" => "LT001", "proname" => "Dell Inspiron 15", "quantity" => 10, "price" => 16500000],
    ["id" => "LT002", "proname" => "HP Pavilion 14", "quantity" => 8, "price" => 17200000],
    ["id" => "LT003", "proname" => "Asus Vivobook 15", "quantity" => 12, "price" => 15400000],
    ["id" => "LT004", "proname" => "Lenovo IdeaPad 5", "quantity" => 7, "price" => 18000000],
    ["id" => "LT005", "proname" => "MacBook Air M1", "quantity" => 15, "price" => 19500000],
    ["id" => "LT006", "proname" => "Acer Aspire 5", "quantity" => 9, "price" => 14200000],
    ["id" => "LT007", "proname" => "MSI Modern 14", "quantity" => 6, "price" => 16000000],
    ["id" => "LT008", "proname" => "Dell Vostro 3520", "quantity" => 11, "price" => 15800000],
    ["id" => "LT009", "proname" => "HP Envy x360", "quantity" => 4, "price" => 24500000],
    ["id" => "LT010", "proname" => "Asus Zenbook 14", "quantity" => 5, "price" => 22900000]
];

// Danh sách Phụ kiện (10 sản phẩm)
$products_C2 = [
    ["id" => "PK001", "proname" => "Chuột Logitech M331", "quantity" => 30, "price" => 320000],
    ["id" => "PK002", "proname" => "Bàn phím DareU EK87", "quantity" => 20, "price" => 690000],
    ["id" => "PK003", "proname" => "Tai nghe HyperX Cloud II", "quantity" => 15, "price" => 1850000],
    ["id" => "PK004", "proname" => "Lót chuột Razer Goliathus", "quantity" => 40, "price" => 250000],
    ["id" => "PK005", "proname" => "Cáp chuyển Type-C sang HDMI", "quantity" => 25, "price" => 350000],
    ["id" => "PK006", "proname" => "Đế tản nhiệt Cooler Master", "quantity" => 18, "price" => 450000],
    ["id" => "PK007", "proname" => "Webcam Logitech C920", "quantity" => 12, "price" => 1650000],
    ["id" => "PK008", "proname" => "USB Kingston 64GB", "quantity" => 50, "price" => 180000],
    ["id" => "PK009", "proname" => "Ổ cứng di động WD 1TB", "quantity" => 14, "price" => 1450000],
    ["id" => "PK010", "proname" => "Balo Laptop Targus", "quantity" => 22, "price" => 750000]
];
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quản lý Sản phẩm - Lab 3</title>
    <!-- Nhúng Bootstrap 5 -->
    <link href="https://jsdelivr.net" rel="stylesheet">
    <style>
        /* Hình nền gradient hiện đại */
        body {
            background: linear-gradient(135deg, #e0eafc 0%, #cfdef3 100%);
            min-height: 100vh;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        /* Khung trắng chứa nội dung chính */
        .main-box {
            background-color: #ffffff;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.12);
        }
        /* Đảm bảo bảng luôn có khung viền đẹp */
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 1rem;
        }
        table, th, td {
            border: 1px solid #dee2e6 !important;
        }
        th, td {
            padding: 10px 12px !important;
        }
        thead {
            background-color: #212529 !important;
            color: #ffffff !important;
        }
        tfoot {
            background-color: #fff3cd !important;
            font-weight: bold;
        }
    </style>
</head>
<body class="d-flex flex-column min-vh-100">

    <!-- Thanh Menu Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow">
        <div class="container">
            <a class="navbar-brand fw-bold" href="index.php">Website PHP</a>
            <div class="collapse navbar-collapse">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item"><a class="nav-link active fw-semibold" href="index.php">Sản phẩm</a></li>
                    <li class="nav-item"><a class="nav-link" href="index2.php">Sinh viên (OOP)</a></li>
                    <li class="nav-item"><a class="nav-link" href="form-get.php">Form GET</a></li>
                    <li class="nav-item"><a class="nav-link" href="form-post.php">Form POST</a></li>
                    <li class="nav-item"><a class="nav-link" href="about.php">Giới thiệu</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Khung nội dung chính -->
    <main class="container my-5 main-box">
        <section class="mb-5">
            <?php showProductTable($products_C1, "Danh sách Laptop"); ?>
        </section>

        <section class="mb-5">
            <?php showProductTable($products_C2, "Danh sách Phụ kiện máy tính", "VNĐ", 2); ?>
        </section>

        <section class="p-4 bg-light rounded border">
            <h2 class="h4 fw-bold text-primary">Giới thiệu hệ thống</h2>
            <p class="mb-0 text-muted">Trang web thực hành tổ chức mã nguồn PHP, tách giao diện Header/Footer và sử dụng các hàm xử lý mảng dữ liệu.</p>
        </section>
    </main>

    <!-- Chân trang Footer -->
    <footer class="bg-dark text-white pt-4 pb-3 mt-auto">
        <div class="container text-center">
            <p class="mb-1 fw-bold">Website PHP - Lab 03 | Sinh viên: Trương Minh Trí</p>
            <small class="text-secondary">&copy; 2026 Website PHP. All Rights Reserved.</small>
        </div>
    </footer>

    <script src="https://jsdelivr.net"></script>
</body>
</html>
