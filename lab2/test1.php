<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Danh sách môn học</title>
    <!-- Sử dụng Internal CSS để định dạng giao diện -->
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: Arial, Helvetica, sans-serif;
        }

        body {
            background-color: #f8f9fa;
        }

        /* Định dạng thanh menu trên cùng */
        .navbar {
            background-color: #051c48;
            display: flex;
            justify-content: space-around;
            align-items: center;
            padding: 15px 0;
        }

        .navbar a {
            color: #ffffff;
            text-decoration: none;
            font-weight: bold;
            font-size: 15px;
        }

        .navbar a:hover {
            text-decoration: underline;
        }

        /* Định dạng thẻ section.s1 bao bọc nội dung */
        section.s1 {
            max-width: 550px;
            margin: 30px auto;
            background-color: #ffffff;
            padding: 25px 30px;
            border-radius: 10px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
        }

        section.s1 h2 {
            text-align: center;
            color: #0d5cb6;
            font-size: 18px;
            margin-bottom: 20px;
        }

        /* Định dạng danh sách ul và li */
        section.s1 ul {
            list-style-type: none;
        }

        section.s1 ul li {
            background-color: #f0f6ff;
            border-left: 4px solid #0d5cb6;
            padding: 12px 15px;
            margin-bottom: 10px;
            border-radius: 4px;
            color: #222222;
            font-size: 14px;
            cursor: pointer;
            /* Tạo chuyển động mượt mà */
            transition: all 0.3s ease;
        }

        section.s1 ul li:last-child {
            margin-bottom: 0;
        }

        /* Hiệu ứng đổi màu nền và dịch chuyển khi di chuột qua từng mục */
        section.s1 ul li:hover {
            background-color: #d2e4ff;
            transform: translateX(8px);
        }
    </style>
</head>
<body>

    <!-- Thanh điều hướng -->
    <nav class="navbar">
        <a href="#">Trang chủ</a>
        <a href="#">Tin tức</a>
        <a href="#">Liên hệ</a>
        <a href="#">Giới thiệu</a>
    </nav>

    <!-- Đặt toàn bộ nội dung trong thẻ <section class="s1"> -->
    <section class="s1">
        <h2>Danh sách ngôn ngữ sử dụng trong môn học</h2>

        <?php
            // Khởi tạo mảng $subjects chứa danh sách môn học
            $subjects = ["HTML", "CSS", "JavaScript", "PHP", "MySQL"];
        ?>

        <ul>
            <?php
                // Sử dụng vòng lặp foreach để duyệt và hiển thị các phần tử
                foreach ($subjects as $subject) {
                    echo "<li>$subject</li>";
                }
            ?>
        </ul>
    </section>

</body>
</html>
