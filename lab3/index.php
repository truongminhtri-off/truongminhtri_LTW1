<?php
require_once __DIR__ . "/functions/common.php";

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
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }
        body {
            background: linear-gradient(135deg, #e0eafc 0%, #cfdef3 100%);
            min-height: 100vh;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            display: flex;
            flex-direction: column;
        }

        /* THANH MENU NẰM NGANG ĐẸP MẮT */
        .top-header {
            background: linear-gradient(90deg, #0d6efd 0%, #084298 100%);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
            padding: 15px 0;
        }
        .nav-wrapper {
            max-width: 1140px;
            margin: 0 auto;
            padding: 0 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .logo {
            color: #ffffff;
            font-size: 22px;
            font-weight: bold;
            text-decoration: none;
        }
        .menu-list {
            list-style: none;
            display: flex;
            gap: 12px;
        }
        .menu-list a {
            color: #e2e8f0;
            text-decoration: none;
            padding: 8px 16px;
            border-radius: 8px;
            font-weight: 500;
            transition: 0.25s;
            display: block;
        }
        .menu-list a:hover, .menu-list a.active {
            background-color: rgba(255, 255, 255, 0.22);
            color: #ffffff;
        }

        /* KHUNG NỘI DUNG CHÍNH */
        .main-box {
            max-width: 1140px;
            width: 95%;
            margin: 30px auto;
            background-color: #ffffff;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        }
        section {
            margin-bottom: 35px;
        }
        h3 {
            margin-bottom: 15px;
            color: #1e293b;
            font-size: 20px;
        }

        /* BẢNG KẺ KHUNG */
        table {
            width: 100%;
            border-collapse: collapse;
        }
        table, th, td {
            border: 1px solid #dee2e6;
        }
        th, td {
            padding: 12px 15px;
        }
        thead {
            background-color: #212529;
            color: #ffffff;
        }
        tbody tr:nth-child(even) {
            background-color: #f8fafc;
        }
        tbody tr:hover {
            background-color: #eef2ff;
        }
        tfoot {
            background-color: #fff3cd;
            font-weight: bold;
        }
        .text-center { text-align: center; }
        .text-end { text-align: right; }

        /* HỘP GIỚI THIỆU */
        .intro-box {
            background-color: #f8fafc;
            border: 1px solid #e2e8f0;
            border-left: 5px solid #0d6efd;
            padding: 20px;
            border-radius: 8px;
            margin-bottom: 0;
        }
        .intro-box h2 {
            color: #0d6efd;
            font-size: 18px;
            margin-bottom: 8px;
        }
        .intro-box p {
            color: #475569;
            font-size: 15px;
        }

        /* CHÂN TRANG FOOTER */
        .bottom-footer {
            background-color: #1e293b;
            color: #cbd5e1;
            text-align: center;
            padding: 22px 15px;
            margin-top: auto;
        }
        .bottom-footer p {
            color: #ffffff;
            font-weight: 600;
            margin-bottom: 5px;
        }
    </style>
</head>
<body>

    <!-- Thanh Menu ngang -->
    <header class="top-header">
        <div class="nav-wrapper">
            <a href="index.php" class="logo">Website PHP</a>
            <ul class="menu-list">
                <li><a href="index.php" class="active">Sản phẩm</a></li>
                <li><a href="index2.php">Sinh viên (OOP)</a></li>
                <li><a href="form-get.php">Form GET</a></li>
                <li><a href="form-post.php">Form POST</a></li>
                <li><a href="about.php">Giới thiệu</a></li>
            </ul>
        </div>
    </header>

    <!-- Khung nội dung chính -->
    <main class="main-box">
        <section>
            <?php showProductTable($products_C1, "Danh sách Laptop"); ?>
        </section>

        <section>
            <?php showProductTable($products_C2, "Danh sách Phụ kiện máy tính", "VNĐ", 2); ?>
        </section>

        <section class="intro-box">
            <h2>Giới thiệu hệ thống</h2>
            <p>Trang web thực hành tổ chức mã nguồn PHP, tách giao diện Header/Footer và sử dụng các hàm xử lý mảng dữ liệu.</p>
        </section>
    </main>

    <!-- Chân trang -->
    <footer class="bottom-footer">
        <p>Website PHP - Lab 03 | Sinh viên: Trương Minh Trí</p>
        <small>&copy; 2026 Website PHP. All Rights Reserved.</small>
    </footer>

</body>
</html>
