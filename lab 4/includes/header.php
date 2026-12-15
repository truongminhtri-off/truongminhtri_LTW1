<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lab 04 - Quản lý Sinh viên (PHP & MySQL)</title>
    <style>
        * { box-sizing: border-box; }
        body {
            font-family: system-ui, -apple-system, "Segoe UI", Roboto, Arial, sans-serif;
            background-color: #f4f6f9;
            margin: 0;
            padding: 0;
            color: #212529;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }
        .container {
            width: 100%;
            max-width: 1100px;
            margin: 0 auto;
            padding: 0 15px;
        }
        /* Thanh menu đen chuẩn Bootstrap */
        .navbar {
            background-color: #212529;
            padding: 14px 0;
            margin-bottom: 25px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        .navbar .container {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .navbar-brand {
            color: #ffffff;
            font-size: 20px;
            font-weight: 700;
            text-decoration: none;
        }
        .navbar-toggler { display: none; }
        .navbar-nav {
            list-style: none;
            display: flex;
            gap: 20px;
            margin: 0;
            padding: 0;
        }
        .nav-link {
            color: rgba(255,255,255,0.85);
            text-decoration: none;
            font-size: 15px;
        }
        .nav-link:hover, .nav-link.active { color: #ffffff; font-weight: 600; }

        /* Khung Card trắng bọc ngoài */
        .card {
            background: #ffffff;
            border-radius: 8px;
            padding: 24px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.08);
            border: 1px solid #e0e0e0;
        }
        .d-flex { display: flex; }
        .justify-content-between { justify-content: space-between; }
        .align-items-center { align-items: center; }
        .mb-3 { margin-bottom: 16px; }
        .mb-4 { margin-bottom: 24px; }
        .m-0 { margin: 0; }
        .d-inline { display: inline; }
        .text-center { text-align: center; }

        /* Khung Bảng kẻ viền chuẩn Bootstrap */
        .table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }
        .table th, .table td {
            border: 1px solid #dee2e6;
            padding: 12px 14px;
            text-align: left;
            vertical-align: middle;
        }
        .table-dark th {
            background-color: #212529;
            color: #ffffff;
            border-color: #32383e;
            font-weight: 600;
        }
        .table-hover tbody tr:hover { background-color: #f8f9fa; }

        /* Khung ảnh đại diện tròn */
        .avatar-frame {
            width: 44px;
            height: 44px;
            border-radius: 50%;
            border: 2px solid #0d6efd;
            padding: 2px;
            background: #e9ecef;
            display: inline-block;
        }
        .detail-avatar-frame {
            width: 130px;
            height: 130px;
            border-radius: 12px;
            border: 3px solid #0d6efd;
            padding: 5px;
            background: #f8f9fa;
        }

        /* Hệ thống Nút màu Bootstrap */
        .btn {
            display: inline-block;
            padding: 7px 14px;
            font-size: 14px;
            font-weight: 500;
            text-decoration: none;
            border-radius: 5px;
            border: none;
            cursor: pointer;
            transition: opacity 0.2s;
        }
        .btn:hover { opacity: 0.88; }
        .btn-sm { padding: 5px 10px; font-size: 13px; }
        .btn-primary { background-color: #0d6efd; color: #fff; }
        .btn-info { background-color: #0dcaf0; color: #000; }
        .btn-warning { background-color: #ffc107; color: #000; }
        .btn-danger { background-color: #dc3545; color: #fff; }
        .btn-secondary { background-color: #6c757d; color: #fff; }

        /* Form & Alert */
        .form-control {
            width: 100%;
            padding: 9px 12px;
            border: 1px solid #ced4da;
            border-radius: 5px;
            margin-top: 6px;
            font-size: 15px;
        }
        .alert {
            padding: 12px 16px;
            border-radius: 5px;
            margin-bottom: 16px;
        }
        .alert-danger { background-color: #f8d7da; color: #842029; border: 1px solid #f5c2c7; }
        .alert-warning { background-color: #fff3cd; color: #664d03; border: 1px solid #ffecb5; }

        /* Footer */
        footer {
            background-color: #212529;
            color: #ffffff;
            text-align: center;
            padding: 16px 0;
            margin-top: auto;
        }
    </style>
</head>
<body>
<nav class="navbar">
    <div class="container">
        <a class="navbar-brand" href="student_index.php">LTW1 - Lab 04</a>
        <ul class="navbar-nav">
            <li><a class="nav-link active" href="student_index.php">Danh sách sinh viên</a></li>
            <li><a class="nav-link" href="student_add.php">Thêm sinh viên</a></li>
        </ul>
    </div>
</nav>
