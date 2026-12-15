<?php
require_once __DIR__ . "/dao/StudentDAO.php";
$studentDAO = new StudentDAO();
$students = $studentDAO->getAll();
require_once __DIR__ . "/includes/header.php";

// Ảnh đại diện SVG tích hợp sẵn (không bao giờ lỗi mạng)
$avatarMale = "data:image/svg+xml;utf8,<svg xmlns='http://w3.org' viewBox='0 0 100 100'><circle cx='50' cy='50' r='50' fill='%230d6efd'/><circle cx='50' cy='38' r='18' fill='%23ffffff'/><path d='M20 88 C20 65, 80 65, 80 88' fill='%23ffffff'/></svg>";
$avatarFemale = "data:image/svg+xml;utf8,<svg xmlns='http://w3.org' viewBox='0 0 100 100'><circle cx='50' cy='50' r='50' fill='%23e83e8c'/><circle cx='50' cy='38' r='18' fill='%23ffffff'/><path d='M20 88 C20 65, 80 65, 80 88' fill='%23ffffff'/></svg>";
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
                    <th width="80" class="text-center">Ảnh</th>
                    <th>Mã SV</th>
                    <th>Họ và tên</th>
                    <th>Điện thoại</th>
                    <th>Giới tính</th>
                    <th width="210">Thao tác</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($students as $key => $student) { 
                    $isFemale = (mb_strtolower(trim($student->gender)) == 'nữ');
                    $avatarUrl = $isFemale ? $avatarFemale : $avatarMale;
                ?>
                <tr>
                    <td><?= ($key + 1); ?></td>
                    <td class="text-center">
                        <img src="<?= $avatarUrl ?>" alt="Avatar" class="avatar-frame">
                    </td>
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
