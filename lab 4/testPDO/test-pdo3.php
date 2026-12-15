<?php
require_once __DIR__ . "/../models/Student.php";

$host = "localhost";
$port = 3306;
$database = "truongminhtri_mydb1";
$username = "root";
$password = "";

$keyword = trim($_GET["keyword"] ?? "");
$students = [];
$error = "";
$conn = null;
$stmt = null;

try {
    $dsn = "mysql:host=$host;port=$port;dbname=$database;charset=utf8mb4";
    $conn = new PDO($dsn, $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    if ($keyword !== "") {
        $sql = "SELECT * FROM students WHERE fullname LIKE :keyword ORDER BY id DESC";
        $stmt = $conn->prepare($sql);
        $stmt->execute([":keyword" => "%" . $keyword . "%"]);
    } else {
        $sql = "SELECT * FROM students ORDER BY id DESC";
        $stmt = $conn->query($sql);
    }

    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        $student = new Student($row["studentcode"], $row["fullname"], $row["phone"], $row["gender"]);
        $student->id = (int)$row["id"];
        $student->createdAt = $row["created_at"];
        $students[] = $student;
    }
} catch (PDOException $e) {
    $error = "Lỗi: " . $e->getMessage();
} finally {
    $stmt = null;
    $conn = null;
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Tìm kiếm sinh viên - PDO</title>
    <style>
        * { box-sizing: border-box; }
        body {
            font-family: system-ui, -apple-system, "Segoe UI", Roboto, Arial, sans-serif;
            background: linear-gradient(135deg, #e0eafc 0%, #cfdef3 100%);
            margin: 0;
            padding: 35px 15px;
            min-height: 100vh;
            color: #212529;
        }
        .container { max-width: 960px; margin: 0 auto; }
        .card {
            background: #ffffff;
            border-radius: 12px;
            padding: 28px;
            box-shadow: 0 8px 24px rgba(13, 110, 253, 0.12);
            border: 2px solid #0d6efd;
        }
        .card-header-custom {
            border-bottom: 2px solid #e9ecef;
            padding-bottom: 14px;
            margin-bottom: 20px;
        }
        .card-header-custom h3 { margin: 0; color: #0d6efd; font-size: 22px; }
        .search-box { display: flex; gap: 10px; margin-bottom: 16px; }
        .form-control {
            flex: 1;
            padding: 10px 14px;
            border: 1px solid #ced4da;
            border-radius: 6px;
            font-size: 15px;
            outline: none;
        }
        .form-control:focus {
            border-color: #0d6efd;
            box-shadow: 0 0 0 3px rgba(13, 110, 253, 0.2);
        }
        .btn-primary {
            background-color: #0d6efd;
            color: #ffffff;
            border: none;
            padding: 10px 22px;
            border-radius: 6px;
            font-size: 15px;
            font-weight: 600;
            cursor: pointer;
        }
        .btn-primary:hover { background-color: #0b5ed7; }
        .badge-count {
            display: inline-block;
            background: #e7f1ff;
            color: #0d6efd;
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 14px;
            margin-bottom: 15px;
            border: 1px solid #b6d4fe;
        }
        .table {
            width: 100%;
            border-collapse: collapse;
            border-radius: 8px;
            overflow: hidden;
        }
        .table th, .table td {
            border: 1px solid #dee2e6;
            padding: 12px 14px;
            text-align: left;
            vertical-align: middle;
        }
        .table thead th {
            background-color: #212529;
            color: #ffffff;
            border-color: #32383e;
        }
        .table tbody tr:nth-child(even) { background-color: #f8f9fa; }
        .table tbody tr:hover { background-color: #eef5ff; }
        .alert-danger {
            background: #f8d7da;
            color: #842029;
            padding: 12px;
            border-radius: 6px;
            border: 1px solid #f5c2c7;
            margin-bottom: 15px;
        }
    </style>
</head>
<body>
<div class="container">
    <div class="card">
        <div class="card-header-custom">
            <h3>DANH SÁCH SINH VIÊN (PDO SEARCH)</h3>
        </div>

        <?php if ($error): ?>
            <div class="alert-danger"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <form method="GET" class="search-box">
            <input type="text" name="keyword" class="form-control" placeholder="Nhập họ tên sinh viên cần tìm..." value="<?= htmlspecialchars($keyword) ?>">
            <button type="submit" class="btn-primary">Tìm kiếm</button>
        </form>

        <div class="badge-count">
            Tìm thấy <strong><?= count($students) ?></strong> sinh viên
        </div>

        <table class="table">
            <thead>
                <tr>
                    <th width="60">STT</th>
                    <th>Mã SV</th>
                    <th>Họ tên</th>
                    <th>Điện thoại</th>
                    <th>Giới tính</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($students as $index => $sv): ?>
                <tr>
                    <td><?= $index + 1 ?></td>
                    <td><strong><?= htmlspecialchars($sv->studentCode) ?></strong></td>
                    <td><?= htmlspecialchars($sv->fullName) ?></td>
                    <td><?= htmlspecialchars($sv->phone ?? "") ?></td>
                    <td><?= htmlspecialchars($sv->gender) ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
</body>
</html>
