<?php
// Code cũ Lab 04 (MySQLi) - Comment lại theo yêu cầu
// require_once __DIR__ . "/dao/StudentDAO.php";
// $studentDAO = new StudentDAO();
// $students = $studentDAO->getAll();

// Code mới Lab 05 (PDO)
require_once __DIR__ . "/dao/StudentDAOPDO.php";
$students = [];
try {
    $studentDAO = new StudentDAOPDO();
    $students = $studentDAO->getAll();
} catch (PDOException $e) {
    echo "Lỗi: " . $e->getMessage();
}
require_once __DIR__ . "/includes/header.php";
?>

<main class="container" style="margin-bottom: 40px;">
    <section class="card">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h3 class="m-0">Danh sách sinh viên</h3>
            <a href="student_add.php" class="btn btn-primary">+ Thêm sinh viên</a>
        </div>
        <table class="table table-hover">
            <thead class="table-dark">
                <tr>
                    <th width="60">STT</th>
                    <th>Mã SV</th>
                    <th>Họ và tên</th>
                    <th>Điện thoại</th>
                    <th>Giới tính</th>
                    <th width="210">Thao tác</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($students as $key => $student) { ?>
                <tr>
                    <td><?= ($key + 1); ?></td>
                    <td><strong><?= htmlspecialchars($student->studentCode); ?></strong></td>
                    <td><?= htmlspecialchars($student->fullName); ?></td>
                    <td><?= htmlspecialchars($student->phone ?? ""); ?></td>
                    <td><?= htmlspecialchars($student->gender); ?></td>
                    <td>
                        <a href="student_detail.php?id=<?= $student->id; ?>" class="btn btn-info btn-sm">Chi tiết</a>
                        <a href="student_edit.php?id=<?= $student->id; ?>" class="btn btn-warning btn-sm">Sửa</a>
                        <form action="student_delete.php" method="POST" class="d-inline" onsubmit="return confirm('Bạn có chắc chắn muốn xóa sinh viên này?');">
                            <input type="hidden" name="id" value="<?= $student->id; ?>">
                            <button type="submit" class="btn btn-danger btn-sm">Xóa</button>
                        </form>
                    </td>
                </tr>
                <?php } ?>
            </tbody>
        </table>
    </section>
</main>
<?php require_once __DIR__ . "/includes/footer.php"; ?>
