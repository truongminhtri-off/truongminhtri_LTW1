<?php
require_once __DIR__ . "/../models/Student.php";

$host = "localhost";
$port = 3306;
$database = "truongminhtri_mydb1";
$username = "root";
$password = "";

$message = "";
$msgType = "success";
$editStudent = null;
$students = [];
$keyword = trim($_GET["keyword"] ?? "");

try {
    $dsn = "mysql:host=$host;port=$port;dbname=$database;charset=utf8mb4";
    $conn = new PDO($dsn, $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    if ($_SERVER["REQUEST_METHOD"] === "POST" && ($_POST["action"] ?? "") === "delete") {
        $stmt = $conn->prepare("DELETE FROM students WHERE id = :id");
        $stmt->execute([":id" => (int)$_POST["id"]]);
        $message = "Đã xóa sinh viên thành công!";
    }

    if ($_SERVER["REQUEST_METHOD"] === "POST" && ($_POST["action"] ?? "") === "save") {
        $id = (int)($_POST["id"] ?? 0);
        $code = trim($_POST["studentCode"] ?? "");
        $name = trim($_POST["fullName"] ?? "");
        $phone = trim($_POST["phone"] ?? "");
        $gender = $_POST["gender"] ?? "Nam";

        if ($code === "" || $name === "") {
            $message = "Vui lòng nhập đầy đủ Mã SV và Họ tên!";
            $msgType = "danger";
        } else {
            if ($id > 0) {
                $sql = "UPDATE students SET studentcode = :code, fullname = :name, phone = :phone, gender = :gender WHERE id = :id";
                $stmt = $conn->prepare($sql);
                $stmt->execute([":code" => $code, ":name" => $name, ":phone" => $phone, ":gender" => $gender, ":id" => $id]);
                $message = "Cập nhật thông tin sinh viên thành công!";
            } else {
                $sql = "INSERT INTO students (studentcode, fullname, phone, gender) VALUES (:code, :name, :phone, :gender)";
                $stmt = $conn->prepare($sql);
                $stmt->execute([":code" => $code, ":name" => $name, ":phone" => $phone, ":gender" => $gender]);
                $message = "Thêm sinh viên mới thành công!";
            }
        }
    }

    if (isset($_GET["edit_id"])) {
        $stmt = $conn->prepare("SELECT * FROM students WHERE id = :id");
        $stmt->execute([":id" => (int)$_GET["edit_id"]]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($row) {
            $editStudent = new Student($row["studentcode"], $row["fullname"], $row["phone"], $row["gender"]);
            $editStudent->id = (int)$row["id"];
        }
    }

    if ($keyword !== "") {
        $stmt = $conn->prepare("SELECT * FROM students WHERE fullname LIKE :keyword ORDER BY id DESC");
        $stmt->execute([":keyword" => "%" . $keyword . "%"]);
    } else {
        $stmt = $conn->query("SELECT * FROM students ORDER BY id DESC");
    }

    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        $sv = new Student($row["studentcode"], $row["fullname"], $row["phone"], $row["gender"]);
        $sv->id = (int)$row["id"];
        $students[] = $sv;
    }
} catch (PDOException $e) {
    $message = "Lỗi: " . $e->getMessage();
    $msgType = "danger";
} finally {
    $stmt = null;
    $conn = null;
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Quản Lý Sinh Viên - PDO</title>
    <style>
        * { box-sizing: border-box; }
        body {
            font-family: 'Segoe UI', Roboto, Arial, sans-serif;
            background: linear-gradient(135deg, #0f172a 0%, #1e3a8a 50%, #0284c7 100%);
            margin: 0;
            padding: 40px 15px;
            min-height: 100vh;
            color: #1e293b;
        }
        .container { max-width: 1000px; margin: 0 auto; }
        .card {
            background: #ffffff;
            border-radius: 16px;
            padding: 32px;
            box-shadow: 0 25px 50px rgba(0, 0, 0, 0.35);
        }
        .header-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 2px solid #e2e8f0;
            padding-bottom: 16px;
            margin-bottom: 22px;
        }
        .header-row h3 {
            margin: 0;
            font-size: 23px;
            font-weight: 800;
            color: #0369a1;
            letter-spacing: 0.5px;
        }
        .btn {
            display: inline-block;
            padding: 9px 18px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            text-decoration: none;
            font-size: 14px;
            font-weight: 600;
            color: #fff;
            transition: opacity 0.2s;
        }
        .btn:hover { opacity: 0.9; }
        .btn-success { background: linear-gradient(135deg, #059669, #10b981); }
        .btn-primary { background: linear-gradient(135deg, #0284c7, #2563eb); }
        .btn-warning { background: linear-gradient(135deg, #d97706, #f59e0b); }
        .btn-danger  { background: linear-gradient(135deg, #dc2626, #ef4444); }
        .btn-secondary { background: #64748b; }
        .btn-sm { padding: 6px 13px; font-size: 13px; }
        .search-box { display: flex; gap: 10px; margin-bottom: 18px; }
        .form-control {
            padding: 10px 14px;
            border: 2px solid #cbd5e1;
            border-radius: 8px;
            font-size: 14px;
            width: 100%;
            outline: none;
        }
        .form-control:focus { border-color: #0284c7; }
        .form-box {
            background: #f0f9ff;
            padding: 20px;
            border-radius: 12px;
            margin-bottom: 22px;
            border: 2px dashed #7dd3fc;
        }
        .form-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 10px;
            margin-bottom: 12px;
        }
        .alert { padding: 12px 16px; border-radius: 8px; margin-bottom: 16px; font-weight: 600; }
        .alert-success { background: #dcfce7; color: #166534; border-left: 5px solid #22c55e; }
        .alert-danger  { background: #fee2e2; color: #991b1b; border-left: 5px solid #ef4444; }
        .badge-count {
            display: inline-block;
            background: #e0f2fe;
            color: #0369a1;
            padding: 7px 14px;
            border-radius: 20px;
            font-size: 14px;
            font-weight: 600;
            margin-bottom: 16px;
        }
        .table { width: 100%; border-collapse: collapse; border-radius: 10px; overflow: hidden; }
        .table th, .table td { border-bottom: 1px solid #e2e8f0; padding: 13px 15px; text-align: left; }
        .table thead th { background: linear-gradient(135deg, #0f172a, #1e3a8a); color: #fff; font-size: 13px; text-transform: uppercase; }
        .table tbody tr:nth-child(even) { background: #f8fafc; }
        .table tbody tr:hover { background: #e0f2fe; }
    </style>
</head>
<body>
<div class="container">
    <div class="card">
        <div class="header-row">
            <h3>QUẢN LÝ SINH VIÊN (PDO CRUD)</h3>
            <a href="test-pdo4.php?add=1" class="btn btn-success">+ Thêm sinh viên</a>
        </div>

        <?php if ($message !== ""): ?>
            <div class="alert alert-<?= $msgType ?>"><?= htmlspecialchars($message) ?></div>
        <?php endif; ?>

        <?php if (isset($_GET["add"]) || $editStudent !== null): ?>
        <div class="form-box">
            <h4 style="margin:0 0 12px 0; color:#0369a1;"><?= $editStudent ? "Cập nhật sinh viên" : "Thêm sinh viên mới" ?></h4>
            <form method="POST" action="test-pdo4.php">
                <input type="hidden" name="action" value="save">
                <input type="hidden" name="id" value="<?= $editStudent ? $editStudent->id : 0 ?>">
                <div class="form-grid">
                    <input type="text" name="studentCode" class="form-control" placeholder="Mã SV" value="<?= htmlspecialchars($editStudent->studentCode ?? "") ?>" required>
                    <input type="text" name="fullName" class="form-control" placeholder="Họ và tên" value="<?= htmlspecialchars($editStudent->fullName ?? "") ?>" required>
                    <input type="text" name="phone" class="form-control" placeholder="Điện thoại" value="<?= htmlspecialchars($editStudent->phone ?? "") ?>">
                    <select name="gender" class="form-control">
                        <option value="Nam" <?= (($editStudent->gender ?? "Nam") === "Nam") ? "selected" : "" ?>>Nam</option>
                        <option value="Nữ" <?= (($editStudent->gender ?? "") === "Nữ") ? "selected" : "" ?>>Nữ</option>
                    </select>
                </div>
                <input type="submit" class="btn btn-primary btn-sm" value="Lưu lại">
                <a href="test-pdo4.php" class="btn btn-secondary btn-sm">Hủy</a>
            </form>
        </div>
        <?php endif; ?>

        <form method="GET" class="search-box">
            <input type="text" name="keyword" class="form-control" placeholder="Nhập họ tên cần tìm..." value="<?= htmlspecialchars($keyword) ?>">
            <input type="submit" class="btn btn-primary" style="width:auto;" value="Tìm kiếm">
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
                    <th width="160">Thao tác</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($students as $index => $sv): ?>
                <tr>
                    <td><?= $index + 1 ?></td>
                    <td><strong style="color:#0284c7;"><?= htmlspecialchars($sv->studentCode) ?></strong></td>
                    <td><?= htmlspecialchars($sv->fullName) ?></td>
                    <td><?= htmlspecialchars($sv->phone ?? "") ?></td>
                    <td><?= htmlspecialchars($sv->gender) ?></td>
                    <td>
                        <a href="test-pdo4.php?edit_id=<?= $sv->id ?>" class="btn btn-warning btn-sm">Sửa</a>
                        <form method="POST" action="test-pdo4.php" style="display:inline;" onsubmit="return confirm('Xóa sinh viên này?');">
                            <input type="hidden" name="action" value="delete">
                            <input type="hidden" name="id" value="<?= $sv->id ?>">
                            <input type="submit" class="btn btn-danger btn-sm" value="Xóa">
                        </form>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
</body>
</html>
