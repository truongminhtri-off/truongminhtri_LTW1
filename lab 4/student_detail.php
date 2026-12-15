<?php
// Code cũ Lab 04 (MySQLi) - Comment lại
// require_once __DIR__ . "/dao/StudentDAO.php";
// $studentDAO = new StudentDAO();

// Code mới Lab 05 (PDO)
require_once __DIR__ . "/dao/StudentDAOPDO.php";

if (!isset($_GET["id"])) {
    header("Location: student_index.php");
    exit;
}

$id = (int)$_GET["id"];
$student = null;
try {
    $studentDAO = new StudentDAOPDO();
    $student = $studentDAO->getById($id);
} catch (PDOException $e) {
    echo "Lỗi: " . $e->getMessage();
}
require_once __DIR__ . "/includes/header.php";
?>
<main class="container" style="margin-bottom: 40px;">
    <section class="card">
        <?php if ($student == null) { ?>
            <div class="alert alert-warning">Không tìm thấy thông tin sinh viên!</div>
        <?php } else { ?>
            <h3 class="mb-4">Chi tiết sinh viên</h3>
            <table class="table table-bordered mb-3">
                <tr>
                    <th width="200">Mã sinh viên</th>
                    <td><?= htmlspecialchars($student->studentCode) ?></td>
                </tr>
                <tr>
                    <th>Họ và tên</th>
                    <td><?= htmlspecialchars($student->fullName) ?></td>
                </tr>
                <tr>
                    <th>Số điện thoại</th>
                    <td><?= htmlspecialchars($student->phone ?? "") ?></td>
                </tr>
                <tr>
                    <th>Giới tính</th>
                    <td><?= htmlspecialchars($student->gender) ?></td>
                </tr>
                <tr>
                    <th>Ngày tạo</th>
                    <td><?= htmlspecialchars($student->createdAt ?? "") ?></td>
                </tr>
            </table>
        <?php } ?>
        <div>
            <a href="student_index.php" class="btn btn-secondary">Quay lại</a>
        </div>
    </section>
</main>
<?php require_once __DIR__ . "/includes/footer.php"; ?>
