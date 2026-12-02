<?php
// 1. 
$menus = ["Trang chủ", "Tin tức", "Liên hệ", "Giới thiệu"];

// 2. 
$subjects = ["HTML", "CSS", "JavaScript", "PHP", "MySQL"];

// 3.
$students = [
    [
        "id"     => "SV001",
        "name"   => "truong minh tri",
        "gender" => "Nam",
        "class"  => "CNTT1"
    ],
    [
        "id"     => "SV002",
        "name"   => "Trần Thị Bình",
        "gender" => "Nữ",
        "class"  => "CNTT2"
    ],
    [
        "id"     => "SV003",
        "name"   => "Lê Văn Cường",
        "gender" => "Nam",
        "class"  => "CNTT1"
    ],
    [
        "id"     => "SV004",
        "name"   => "Phạm Thị Dung",
        "gender" => "Nữ",
        "class"  => "CNTT3"
    ]
];

// 4. Các mảng dữ liệu cho Form đăng ký sinh viên
$faculties = [
    "Công nghệ thông tin",
    "Quản trị kinh doanh",
    "Kế toán",
    "Ngôn ngữ Anh"
];

$classes = [
    "A1" => "CNTT1",
    "A2" => "CNTT2",
    "A3" => "CNTT3",
    "A4" => "CNTT4"
];

$genders = ["Nam", "Nữ", "Khác"];

$hobbies = [
    "LT" => "Lập trình",
    "DS" => "Đọc sách",
    "AN" => "Âm nhạc",
    "DL" => "Du lịch",
    "TT" => "Thể thao"
];
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lab 2 - Test 1</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background-color: #f0f4f8;
            padding-bottom: 40px;
        }

        /* 1. Menu */
        nav {
            background: rgb(4, 40, 94);
        }

        nav ul {
            list-style: none;
            display: flex;
        }

        nav li {
            flex: 1;
        }

        nav a {
            color: #ffffff;
            text-decoration: none;
            font-weight: bold;
            display: block;
            padding: 15px;
            text-align: center;
            transition: background-color 0.25s ease;
        }

        nav ul li:hover {
            background: #084298;
        }

        /* 2. Danh sách môn học (.s1) */
        .s1 {
            max-width: 500px;
            margin: 28px auto;
            background: #ffffff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.15);
        }

        .s1 h3 {
            text-align: center;
            color: #0d6efd;
            margin-bottom: 10px;
        }

        .s1 .total-count {
            text-align: center;
            font-size: 14px;
            color: #495057;
            margin-bottom: 18px;
        }

        .s1 ul,
        .s1 ol {
            list-style: none; /* Đổi thành decimal nếu muốn hiện số thứ tự của <ol> */
        }

        .s1 li {
            padding: 12px;
            margin-bottom: 10px;
            background: #e7f1ff;
            border-left: 5px solid #0d6efd;
            border-radius: 5px;
            transition: 0.3s;
        }

        .s1 li:hover {
            background: #cfe2ff;
            transform: translateX(5px);
        }

        /* 3. Bảng danh sách sinh viên (.s2) */
        .s2 {
            max-width: 820px;
            margin: 28px auto;
            background: #ffffff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.15);
        }

        .s2 h3 {
            text-align: center;
            color: #0d6efd;
            margin-bottom: 16px;
        }

        .s2 table {
            width: 100%;
            border-collapse: collapse;
        }

        .s2 th,
        .s2 td {
            border: 1px solid #ddd;
            padding: 10px;
            text-align: center;
        }

        .s2 th {
            background-color: #0d6efd;
            color: #ffffff;
        }

        .s2 tbody tr:nth-child(odd) {
            background-color: #f5f6f7;
        }

        .s2 tbody tr:hover {
            background-color: #d9e7fa;
        }

        /* 4. Form đăng ký thông tin sinh viên (.s3) */
        .s3 {
            max-width: 600px;
            margin: 28px auto;
            background: #ffffff;
            padding: 24px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.15);
        }

        .s3 h3 {
            text-align: center;
            color: #0d6efd;
            margin-bottom: 20px;
        }

        .form-group {
            margin-bottom: 16px;
        }

        .form-group > label.field-label {
            display: block;
            font-weight: bold;
            margin-bottom: 6px;
            color: #212529;
        }

        .form-control {
            width: 100%;
            padding: 9px 12px;
            border: 1px solid #ced4da;
            border-radius: 5px;
            font-size: 14px;
        }

        .form-control:focus {
            outline: none;
            border-color: #0d6efd;
        }

        .inline-options {
            display: flex;
            flex-wrap: wrap;
            gap: 14px;
        }

        .inline-options label {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            cursor: pointer;
            font-size: 14px;
        }

        .form-actions {
            display: flex;
            gap: 12px;
            margin-top: 20px;
        }

        .btn {
            padding: 10px 18px;
            border: none;
            border-radius: 5px;
            font-size: 14px;
            font-weight: bold;
            cursor: pointer;
        }

        .btn-submit {
            background-color: #0d6efd;
            color: #ffffff;
        }

        .btn-submit:hover {
            background-color: #0b5ed7;
        }

        .btn-reset {
            background-color: #6c757d;
            color: #ffffff;
        }

        .btn-reset:hover {
            background-color: #5c636a;
        }
    </style>
</head>
<body>

   
    <nav>
        <ul>
            <?php foreach ($menus as$menu): ?>
                <li><a href="#"><?= htmlspecialchars($menu) ?></a></li>
            <?php endforeach; ?>
        </ul>
    </nav>

    <!-- ===== 2. Danh sách ngôn ngữ / môn học ===== -->
    <section class="s1">
        <h3>Danh sách ngôn ngữ sử dụng trong môn học</h3>
        <p class="total-count">Tổng số môn học: <strong><?= count($subjects) ?></strong></p>
        <ul>
            <?php foreach ($subjects as$subject): ?>
                <li><?= htmlspecialchars($subject) ?></li>
            <?php endforeach; ?>
        </ul>
    </section>

    <!-- ===== 3. Danh sách sinh viên ===== -->
    <section class="s2">
        <h3>Danh sách sinh viên</h3>
        <table>
            <thead>
                <tr>
                    <th>STT</th>
                    <th>Mã sinh viên</th>
                    <th>Họ và tên</th>
                    <th>Giới tính</th>
                    <th>Lớp</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($students as $index =>$student): ?>
                    <tr>
                        <td><?= $index + 1 ?></td>
                        <td><?= htmlspecialchars($student["id"]) ?></td>
                        <td><?= htmlspecialchars($student["name"]) ?></td>
                        <td><?= htmlspecialchars($student["gender